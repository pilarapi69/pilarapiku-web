<?php

namespace App\Services\Payment;

use App\Models\Transaction;

interface PaymentGatewayInterface
{
    /**
     * Create a checkout session/invoice and return ['redirect_url' => string, 'payload' => array].
     */
    public function createCheckout(Transaction $transaction): array;

    /**
     * Handle gateway callback / webhook. Returns the updated Transaction or null.
     */
    public function handleCallback(array $payload, array $headers = []): ?Transaction;

    /**
     * Verify a transaction status directly from the gateway.
     */
    public function verify(Transaction $transaction): string;
}
