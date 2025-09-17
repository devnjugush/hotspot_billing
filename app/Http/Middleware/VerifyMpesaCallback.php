<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VerifyMpesaCallback
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Verify request comes from M-Pesa IP (if configured)
        $allowedIps = config('mpesa.allowed_ips', []);
        if (!empty($allowedIps) && !in_array($request->ip(), $allowedIps)) {
            Log::warning('M-Pesa callback from unauthorized IP', ['ip' => $request->ip()]);
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // 2. Verify required headers are present
        if (!$request->hasHeader('x-requested-with')) {
            Log::warning('M-Pesa callback missing required headers');
            return response()->json(['error' => 'Missing required headers'], 400);
        }

        // 3. Verify basic request structure
        if (!$request->has('Body') || !$request->has('Body.stkCallback')) {
            Log::warning('M-Pesa callback with invalid structure', ['data' => $request->all()]);
            return response()->json(['error' => 'Invalid request structure'], 400);
        }

        // 4. Add request timestamp for audit
        $request->attributes->add(['callback_received_at' => now()]);

        return $next($request);
    }
}