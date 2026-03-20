<?php

namespace App\Services\Payment;

interface PaymentGatewayInterface
{
    /**
     * Initiate a payment transaction.
     * 
     * @param array $data ['amount', 'currency', 'description', 'user_email', 'callback_url']
     * @return array ['success' => bool, 'transaction_id' => string, 'redirect_url' => string, 'message' => string]
     */
    public function initiatePayment(array $data): array;

    /**
     * Verify a payment transaction.
     * 
     * @param string $transactionId
     * @return array ['success' => bool, 'status' => string, 'gateway_response' => array]
     */
    public function verifyPayment(string $transactionId): array;
}
