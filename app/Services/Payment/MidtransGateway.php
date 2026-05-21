<?php

namespace App\Services\Payment;

use App\Models\Transaction;
use GuzzleHttp\Client;
use Throwable;

class MidtransGateway implements PaymentGatewayInterface
{
    private string $serverKey;

    private bool $isProduction;

    public function __construct()
    {
        $this->serverKey = (string) config('services.midtrans.server_key');
        $this->isProduction = (bool) config('services.midtrans.is_production');
    }

    private function baseUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    private function apiUrl(): string
    {
        return $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    public function createCheckout(Transaction $transaction): array
    {
        if (empty($this->serverKey)) {
            return ['redirect_url' => null, 'payload' => ['error' => 'Midtrans server key belum diatur di .env']];
        }

        $client = new Client(['timeout' => 20]);
        try {
            $res = $client->post($this->baseUrl() . '/transactions', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
                ],
                'json' => [
                    'transaction_details' => [
                        'order_id' => $transaction->code,
                        'gross_amount' => (int) $transaction->amount,
                    ],
                    'customer_details' => [
                        'first_name' => $transaction->user->name ?? 'User',
                        'email' => $transaction->user->email ?? null,
                    ],
                    'item_details' => [[
                        'id' => 'plan-' . $transaction->plan_id,
                        'name' => $transaction->plan->name ?? 'Premium',
                        'price' => (int) $transaction->amount,
                        'quantity' => 1,
                    ]],
                ],
            ]);
            $data = json_decode((string) $res->getBody(), true) ?: [];
            return ['redirect_url' => $data['redirect_url'] ?? null, 'payload' => $data];
        } catch (Throwable $e) {
            report($e);
            return ['redirect_url' => null, 'payload' => ['error' => $e->getMessage()]];
        }
    }

    public function handleCallback(array $payload, array $headers = []): ?Transaction
    {
        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signature = $payload['signature_key'] ?? null;

        if (!$orderId || !$statusCode || !$grossAmount || !$signature) {
            return null;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);
        if (!hash_equals($expected, $signature)) {
            return null;
        }

        $tx = Transaction::where('code', $orderId)->first();
        if (!$tx) return null;

        $txStatus = strtolower($payload['transaction_status'] ?? '');
        $fraud = strtolower($payload['fraud_status'] ?? '');

        if (in_array($txStatus, ['capture', 'settlement'], true) && $fraud !== 'deny') {
            $tx->update(['status' => 'paid', 'paid_at' => now(), 'payload' => $payload]);
        } elseif (in_array($txStatus, ['cancel', 'deny', 'expire'], true)) {
            $tx->update(['status' => 'failed', 'payload' => $payload]);
        } else {
            $tx->update(['payload' => $payload]);
        }
        return $tx;
    }

    public function verify(Transaction $transaction): string
    {
        try {
            $client = new Client(['timeout' => 15]);
            $res = $client->get($this->apiUrl() . '/' . $transaction->code . '/status', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
                ],
            ]);
            $data = json_decode((string) $res->getBody(), true) ?: [];
            return $data['transaction_status'] ?? 'unknown';
        } catch (Throwable $e) {
            report($e);
            return 'error';
        }
    }
}
