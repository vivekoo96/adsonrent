<?php

namespace App\Services\Payment;

use Illuminate\Support\Str;

class MockGateway implements PaymentGatewayInterface
{
    public function initiatePayment(array $data): array
    {
        // Simulate API call
        $transactionId = 'mock_txn_' . Str::random(20);
        
        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'redirect_url' => route('payment.process', ['transaction_id' => $transactionId]), // Internal redirect for demo
            'message' => 'Mock payment initiated successfully'
        ];
    }

    public function verifyPayment(string $transactionId): array
    {
        // In a real gateway, we would call an API to check status
        // Here we assume success if transaction ID starts with 'mock_txn_'
        
        $isSuccess = str_starts_with($transactionId, 'mock_txn_');
        
        return [
            'success' => $isSuccess,
            'status' => $isSuccess ? 'completed' : 'failed',
            'gateway_response' => [
                'id' => $transactionId,
                'status' => 'succeeded',
                'amount_received' => 1000,
                'currency' => 'usd',
                'simulated_at' => now()->toIso8601String()
            ]
        ];
    }
}
