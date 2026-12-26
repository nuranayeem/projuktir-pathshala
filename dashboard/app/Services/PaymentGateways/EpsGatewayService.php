<?php

namespace App\Services\PaymentGateways;

use App\Models\User;
use App\Services\PaymentGatewayService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * EPS (Easy Payment System) Gateway Service
 *
 * Handles authentication, payment session initialization,
 * and transaction verification for EPS Payment Gateway.
 */
class EpsGatewayService
{
    protected const SANDBOX_URL = 'https://sandboxpgapi.eps.com.bd';
    protected const LIVE_URL    = 'https://pgapi.eps.com.bd';

    public function __construct(
        protected PaymentGatewayService $paymentGatewayService
    ) {}

    /**
     * Get configured credentials for EPS.
     */
    public function credentials(): array
    {
        return $this->paymentGatewayService->credentialsFor('eps');
    }

    /**
     * Determine base URL according to mode.
     */
    public function getBaseUrl(): string
    {
        $creds = $this->credentials();
        if (!empty($creds['base_url'])) {
            return rtrim($creds['base_url'], '/');
        }

        $mode = strtolower($creds['mode'] ?? 'sandbox');
        return $mode === 'live' ? self::LIVE_URL : self::SANDBOX_URL;
    }

    /**
     * Generate HMAC-SHA512 hash encoded in base64.
     */
    public function generateHash(string $payload, string $hashKey): string
    {
        $rawHmac = hash_hmac('sha512', $payload, $hashKey, true);
        return base64_encode($rawHmac);
    }

    /**
     * Acquire a JWT access token from EPS.
     */
    public function getToken(): string
    {
        $creds    = $this->credentials();
        $username = $creds['username'] ?? null;
        $password = $creds['password'] ?? null;
        $hashKey  = $creds['hash_key']  ?? null;

        if (empty($username) || empty($password) || empty($hashKey)) {
            throw new \RuntimeException('EPS credentials (username, password, hash_key) are missing or invalid.');
        }

        $baseUrl = $this->getBaseUrl();
        $xHash   = $this->generateHash($username, $hashKey);

        $response = Http::withHeaders([
            'x-hash'       => $xHash,
            'Content-Type' => 'application/json',
            'Accept'       => 'application/json',
        ])->timeout(30)->post($baseUrl . '/v1/Auth/GetToken', [
            'userName' => $username,
            'password' => $password,
        ]);

        if (!$response->successful()) {
            Log::error('EPS GetToken failed', [
                'status'   => $response->status(),
                'response' => $response->body(),
            ]);
            throw new \RuntimeException('Failed to authenticate with EPS payment gateway: HTTP ' . $response->status());
        }

        $json  = $response->json();
        $token = $json['token'] ?? null;

        if (empty($token)) {
            Log::error('EPS GetToken response missing token', ['json' => $json]);
            throw new \RuntimeException('EPS authentication response did not contain an access token.');
        }

        return $token;
    }

    /**
     * Convert given amount in site currency to BDT.
     */
    public function convertToBdt(float $amount): float
    {
        $siteCurrency = strtoupper(currency_code());
        if ($siteCurrency === 'BDT') {
            return $amount;
        }

        $creds = $this->credentials();
        if (!empty($creds['exchange_rate']) && is_numeric($creds['exchange_rate']) && (float) $creds['exchange_rate'] > 0) {
            return round($amount * (float) $creds['exchange_rate'], 2);
        }

        // Automatic benchmark fallback exchange rates against BDT
        $fallbackRates = [
            'USD' => 122.50,
            'EUR' => 131.00,
            'GBP' => 155.00,
            'INR' => 1.45,
            'CAD' => 88.00,
            'AUD' => 78.00,
            'AED' => 33.30,
            'SAR' => 32.60,
            'PKR' => 0.44,
        ];

        $rate = $fallbackRates[$siteCurrency] ?? 1.0;
        return round($amount * $rate, 2);
    }

    /**
     * Create an EPS payment session and obtain the checkout redirection URL.
     */
    public function createPaymentSession(
        float $amount,
        string $invoiceId,
        User $user,
        string $title,
        string $callbackUrl,
        ?string $cancelUrl = null,
        ?string $failUrl = null,
        array $additionalData = []
    ): array {
        $bdtAmount = $this->convertToBdt($amount);
        $creds        = $this->credentials();
        $merchantId   = $creds['merchant_id'] ?? null;
        $storeId      = $creds['store_id'] ?? null;
        $hashKey      = $creds['hash_key'] ?? null;
        $deviceTypeId = $creds['device_type_id'] ?? 1;

        if (empty($merchantId) || empty($storeId) || empty($hashKey)) {
            throw new \RuntimeException('EPS credentials (merchant_id, store_id, hash_key) are not configured.');
        }

        $token   = $this->getToken();
        $xHash   = $this->generateHash($invoiceId, $hashKey);
        $baseUrl = $this->getBaseUrl();

        $payload = array_merge([
            'deviceTypeId'          => (int) $deviceTypeId,
            'merchantId'            => $merchantId,
            'storeId'               => $storeId,
            'transactionTypeId'     => 1,
            'financialEntityId'     => 0,
            'version'               => '1',
            'transactionDate'       => date('c'),
            'transitionStatusId'    => 0,
            'valueD'                => '',
            'merchantTransactionId' => $invoiceId,
            'totalAmount'           => (float) number_format($bdtAmount, 2, '.', ''),
            'CustomerOrderId'       => $invoiceId,
            'successUrl'            => $callbackUrl,
            'failUrl'               => $failUrl ?? $callbackUrl,
            'cancelUrl'             => $cancelUrl ?? $callbackUrl,
            'customerName'          => $user->name ?: 'Customer',
            'customerEmail'         => $user->email ?: 'customer@example.com',
            'customerPhone'         => $user->phone ?: '01700000000',
            'customerAddress'       => $user->address ?: 'Bangladesh',
            'customerCity'          => 'Dhaka',
            'customerCountry'       => 'Bangladesh',
            'customerPostcode'      => '1000',
            'productName'           => mb_substr($title, 0, 100),
        ], $additionalData);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'x-hash'        => $xHash,
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
        ])->timeout(30)->post($baseUrl . '/v1/EPSEngine/InitializeEPS', $payload);

        $data = $response->json();

        if (!$response->successful() || empty($data)) {
            Log::error('EPS InitializeEPS failed', [
                'status'   => $response->status(),
                'response' => $response->body(),
            ]);
            $errorMsg = $data['message'] ?? $data['ErrorMessage'] ?? 'HTTP ' . $response->status();
            throw new \RuntimeException('Failed to initialize EPS payment: ' . $errorMsg);
        }

        $checkoutUrl = $data['RedirectURL'] ?? $data['redirectUrl'] ?? $data['paymentUrl'] ?? null;

        if (empty($checkoutUrl)) {
            Log::error('EPS response missing RedirectURL', ['data' => $data]);
            $errorMsg = $data['ErrorMessage'] ?? $data['message'] ?? 'Could not retrieve payment redirection URL.';
            throw new \RuntimeException('EPS error: ' . $errorMsg);
        }

        return [
            'order_id'     => $invoiceId,
            'checkout_url' => $checkoutUrl,
            'raw'          => $data,
        ];
    }

    /**
     * Verify payment status using EPS API.
     */
    public function checkPaymentStatus(string $invoiceId): array
    {
        $creds   = $this->credentials();
        $hashKey = $creds['hash_key'] ?? null;

        if (empty($hashKey)) {
            throw new \RuntimeException('EPS hash_key is not configured.');
        }

        $token   = $this->getToken();
        $xHash   = $this->generateHash($invoiceId, $hashKey);
        $baseUrl = $this->getBaseUrl();

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'x-hash'        => $xHash,
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
        ])->timeout(30)->get($baseUrl . '/v1/EPSEngine/CheckMerchantTransactionStatus?merchantTransactionId=' . urlencode($invoiceId));

        if (!$response->successful()) {
            Log::error('EPS CheckMerchantTransactionStatus failed', [
                'status'   => $response->status(),
                'response' => $response->body(),
            ]);
            throw new \RuntimeException('Failed to query EPS payment status: HTTP ' . $response->status());
        }

        return $response->json() ?? [];
    }
}

