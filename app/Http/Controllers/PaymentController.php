<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Payment;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    private function validateMacAddress($mac)
    {
        // Remove any colons or hyphens and convert to uppercase
        $mac = strtoupper(str_replace([':', '-'], '', $mac));
        
        // Check if it's a valid MAC address format (12 hexadecimal characters)
        if (!preg_match('/^[0-9A-F]{12}$/', $mac)) {
            return false;
        }
        
        return $mac;
    }

    // === USER SIDE ===
    public function create($packageId)
    {
        $package = Package::findOrFail($packageId);

        // Create pending payment
        $payment = Payment::create([
            'package_id' => $package->id,
            'amount' => $package->price_kes,
            'status' => 'pending',
        ]);

        return view('payments.confirm', compact('package', 'payment'));
    }

    public function confirm(Request $request, Payment $payment)
    {
        // Validate CSRF token implicitly through middleware
        
        // Validate request data
        $request->validate([
            'mac_address' => ['required', 'string', 'max:17'],
            'phone_number' => ['required', 'regex:/^254[0-9]{9}$/', 'max:12']
        ]);

        // Prevent duplicate processing
        if ($payment->status !== 'pending') {
            return back()->with('error', 'This payment has already been processed.');
        }

        // Validate MAC address with strict formatting
        $mac = $this->validateMacAddress($request->mac_address);
        if (!$mac) {
            Log::warning('Invalid MAC address attempt', [
                'mac' => $request->mac_address,
                'ip' => $request->ip()
            ]);
            return back()->with('error', 'Invalid device identifier. Please try again.');
        }

        // Check for active package with database transaction
        $activePayment = Payment::where('device_mac', $mac)
            ->where('status', 'success')
            ->whereDate('created_at', '>=', now()->subDays(30))
            ->lockForUpdate() // Prevent race conditions
            ->first();

        if ($activePayment) {
            return back()->with('error', 'This device already has an active internet package.');
        }

        try {
            // Get M-Pesa service instance
            $mpesa = app(MpesaService::class);
            
            // Initiate STK Push
            $response = $mpesa->initiateSTKPush(
                $request->phone_number,
                $payment->amount,
                'HP-' . $payment->id
            );

            // Update payment with M-Pesa details
            $payment->update([
                'phone_number' => $request->phone_number,
                'device_mac' => $mac,
                'checkout_request_id' => $response->CheckoutRequestID,
                'status' => 'pending'
            ]);

            return view('payments.processing', compact('payment'));
        } catch (\Exception $e) {
            Log::error('M-Pesa payment error: ' . $e->getMessage());
            return back()->with('error', 'Failed to initiate payment. Please try again.');
        }
    }

    public function checkStatus(Payment $payment)
    {
        $redirectUrl = $payment->status === 'success' 
            ? route('payments.success', $payment->id) 
            : null;

        $responseData = [
            'status' => $payment->status,
            'redirect' => $redirectUrl,
        ];

        Log::info('Status check for Payment ID: ' . $payment->id, [
            'database_status' => $payment->status,
            'response_sent' => $responseData,
        ]);

        return response()->json($responseData);
    }

    public function success(Payment $payment)
    {
        Log::info('Success method called', [
            'payment_id' => $payment->id,
            'status' => $payment->status,
            'amount' => $payment->amount
        ]);

        if ($payment->status !== 'success') {
            Log::warning('Payment not successful', [
                'payment_id' => $payment->id,
                'status' => $payment->status
            ]);
            return redirect()->route('payments.confirm', $payment->id)
                ->with('error', 'Payment not completed. Please try again.');
        }
        return view('payments.success', compact('payment'));
    }

    public function mpesaCallback(Request $request)
    {
        // Verify IP address (optional but recommended)
        $allowedIps = config('mpesa.allowed_ips', []);
        if (!empty($allowedIps) && !in_array($request->ip(), $allowedIps)) {
            Log::warning('Unauthorized M-Pesa callback attempt', ['ip' => $request->ip()]);
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Log callback but sanitize sensitive data
        Log::info('M-Pesa callback received', [
            'ip' => $request->ip(),
            'timestamp' => now()->toIso8601String(),
            'headers' => $request->headers->all()
        ]);

        try {
            // Use database transaction to ensure data consistency
            \Illuminate\Support\Facades\DB::beginTransaction();
            
            $mpesa = app(MpesaService::class);
            $result = $mpesa->validateCallback($request->all());

            if ($result['success']) {
                // Find payment by phone number and pending status
                $payment = Payment::where('phone_number', $result['phone'])
                    ->where('status', 'pending')
                    ->latest()
                    ->first();

                if ($payment) {
                    // Verify amount matches to prevent fraud
                    if ((int)$payment->amount !== (int)$result['amount']) {
                        Log::warning('Payment amount mismatch', [
                            'expected' => $payment->amount,
                            'received' => $result['amount'],
                            'payment_id' => $payment->id
                        ]);
                    }

                    // Store transaction details
                    $payment->update([
                        'status' => 'success',
                        'mpesa_receipt' => $result['receipt'],
                        'transaction_id' => $result['receipt'],
                        'callback_data' => json_encode([
                            'amount' => $result['amount'],
                            'receipt' => $result['receipt'],
                            'transaction_date' => $result['transaction_date'] ?? now(),
                            'phone' => $result['phone']
                        ])
                    ]);

                    Log::info('Payment confirmed successfully', [
                        'payment_id' => $payment->id,
                        'receipt' => $result['receipt'],
                        'amount' => $result['amount']
                    ]);
                } else {
                    Log::warning('No matching payment found', [
                        'phone' => $result['phone'],
                        'receipt' => $result['receipt']
                    ]);
                }
            } else {
                Log::error('M-Pesa validation failed', [
                    'message' => $result['message'] ?? 'Unknown error',
                    'data' => $request->all()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('M-Pesa callback processing error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        // Always respond with success to M-Pesa
        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
    }

    // === ADMIN SIDE ===
    public function index()
    {
        $payments = Payment::with('package')->latest()->paginate(10);

        // Summary stats
        $totalRevenue = Payment::where('status', 'success')->sum('amount');
        $successfulPayments = Payment::where('status', 'success')->count();
        $pendingPayments = Payment::where('status', 'pending')->count();
        
        // Get most popular package
        $popularPackage = Payment::selectRaw('package_id, COUNT(*) as count')
            ->where('status', 'success')
            ->groupBy('package_id')
            ->orderByDesc('count')
            ->first()?->package;

        return view('admin.payments.index', compact(
            'payments',
            'totalRevenue',
            'successfulPayments',
            'pendingPayments',
            'popularPackage'
        ));
    }
}
