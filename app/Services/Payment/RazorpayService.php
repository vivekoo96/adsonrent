<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Http;

class RazorpayService
{
    protected string $keyId;
    protected string $keySecret;
    protected string $baseUrl = 'https://api.razorpay.com/v1';

    public function __construct()
    {
        $this->keyId     = config('services.razorpay.key');
        $this->keySecret = config('services.razorpay.secret');
    }

    public function createOrder(float $amount, string $receipt, string $currency = 'INR'): array
    {
        $response = Http::withBasicAuth($this->keyId, $this->keySecret)
            ->post("{$this->baseUrl}/orders", [
                'amount'   => (int) round($amount * 100), // paise
                'currency' => $currency,
                'receipt'  => $receipt,
            ]);

        if ($response->successful()) {
            return ['success' => true, 'order' => $response->json()];
        }

        return ['success' => false, 'error' => $response->json()['error']['description'] ?? 'Order creation failed.'];
    }

    public function verifySignature(string $orderId, string $paymentId, string $signature): bool
    {
        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $this->keySecret);
        return hash_equals($expected, $signature);
    }

    public function getKeyId(): string
    {
        return $this->keyId;
    }
}
