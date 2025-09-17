<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class MpesaService
{
    protected $client;
    protected $consumerKey;
    protected $consumerSecret;
    protected $passkey;
    protected $shortcode;
    protected $env;
    protected $baseUrl;
    protected $callbackUrl;

    public function __construct()
    {
        $this->client = new Client();
        $this->consumerKey = config('mpesa.consumer_key');
        $this->consumerSecret = config('mpesa.consumer_secret');
        $this->passkey = config('mpesa.passkey');
        $this->shortcode = config('mpesa.shortcode');
        $this->env = 'production'; // Changed to production
        $this->baseUrl = 'https://api.safaricom.co.ke'; // Production URL
        $this->callbackUrl = config('mpesa.callback_url');
    }

    protected function getAccessToken()
    {
        try {
            $credentials = base64_encode($this->consumerKey . ':' . $this->consumerSecret);
            
            $response = $this->client->request('GET', $this->baseUrl . '/oauth/v1/generate?grant_type=client_credentials', [
                'headers' => [
                    'Authorization' => 'Basic ' . $credentials
                ]
            ]);

            $body = json_decode($response->getBody());
            return $body->access_token;
        } catch (\Exception $e) {
            Log::error('M-Pesa access token error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function initiateSTKPush($phoneNumber, $amount, $reference)
    {
        try {
            $accessToken = $this->getAccessToken();
            $timestamp = date('YmdHis');
            $password = base64_encode($this->shortcode . $this->passkey . $timestamp);

            $response = $this->client->request('POST', $this->baseUrl . '/mpesa/stkpush/v1/processrequest', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json'
                ],
                'json' => [
                    'BusinessShortCode' => $this->shortcode,
                    'Password' => $password,
                    'Timestamp' => $timestamp,
                    'TransactionType' => 'CustomerPayBillOnline',
                    'Amount' => $amount,
                    'PartyA' => $phoneNumber,
                    'PartyB' => $this->shortcode,
                    'PhoneNumber' => $phoneNumber,
                    'CallBackURL' => $this->callbackUrl,
                    'AccountReference' => $reference,
                    'TransactionDesc' => 'Hotspot Payment'
                ]
            ]);

            $body = json_decode($response->getBody());
            Log::info('STK Push response: ' . json_encode($body));
            return $body;

        } catch (\Exception $e) {
            Log::error('M-Pesa STK Push error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function validateCallback($data)
    {
        try {
            Log::info('M-Pesa callback data: ' . json_encode($data));
            
            if (isset($data['Body']['stkCallback'])) {
                $callback = $data['Body']['stkCallback'];
                $resultCode = $callback['ResultCode'];
                $resultDesc = $callback['ResultDesc'];
                
                if ($resultCode === 0) {
                    $amount = $callback['CallbackMetadata']['Item'][0]['Value'];
                    $mpesaReceiptNumber = $callback['CallbackMetadata']['Item'][1]['Value'];
                    $phoneNumber = $callback['CallbackMetadata']['Item'][4]['Value'];
                    
                    return [
                        'success' => true,
                        'amount' => $amount,
                        'receipt' => $mpesaReceiptNumber,
                        'phone' => $phoneNumber
                    ];
                }
                
                return [
                    'success' => false,
                    'message' => $resultDesc
                ];
            }
            
            return [
                'success' => false,
                'message' => 'Invalid callback data'
            ];
            
        } catch (\Exception $e) {
            Log::error('M-Pesa callback validation error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}
