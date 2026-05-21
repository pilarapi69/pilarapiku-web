<?php

namespace App\Services\Payment;

use App\Models\Transaction;
use GuzzleHttp\Client;
use Throwable;

class XenditGateway implements PaymentGatewayInterface
{
    private string $secret;
    private string $callbackToken;

    public function __construct()
    {
        $this->secret = (string) config('services.xendit.secret');
        $this->callbackToken = (string) config('services.xendit.callback_token');
    }

    public function createCheckout(Transaction $transaction): array
    {
        if (empty($this->secret)) {
            return ['redirect_url' => null, 'payload' => ['error' => 'Xendit secret key belum diatur di .env']];
        }

        try {
            $client = new Client(['timeout' => 20]);
            $res = $client->post('https://api.xendit.co/v2/invoices', [
                'auth' => [$this->secret, ''],
                'json' => [
                    'external_id' => $transaction->code,
                    'amount' => (int) $transaction->amount,
                    'currency' => $transaction->currency ?: 'IDR',
                    'payer_email' => $transaction->user->email ?? null,
                    'description' => 'Pembelian ' . ($transaction->plan->name ?? 'Premium'),
                    'success_redirect_url' => route('premium.success', ['code' => $transaction->code]),
                    'failure_redirect_url' => route('premium.cancel', ['code' => $transaction->code]),
                ],
            ]);
            $data = json_decode((string) $res->getBody(), true) ?: [];
            return ['redirect_url' => $data['invoice_url'] ?? null, 'payload' => $data];
        } catch (Throwable $e) {
            report($e);
            return ['redirect_url' => null, 'payload' => ['error' => $e->getMessage()]];
        }
    }

    public function handleCallback(array $payload, array $headers = []): ?Transaction
    {
        $token = $headers['x-callback-token'][0] ?? ($headers['X-Callback-Token'][0] ?? null);
        if ($this->callbackToken && $token !== $this->callbackToken) {
            return null;
        }

        $code = $payload['external_id'] ?? null;
        if (!$code) return null;

        $tx = Transaction::where('code', $code)->first();
        if (!$tx) return null;

        $status = strtoupper($payload['status'] ?? '');
        if ($status === 'PAID' || $status === 'SETTLED') {
            $tx->update(['status' => 'paid', 'paid_at' => now(), 'payload' => $payload]);
        } elseif (in_array($status, ['EXPIRED', 'FAILED'], true)) {
            $tx->update(['status' => strtolower($status), 'payload' => $payload]);
        }
        return $tx;
    }

    public function verify(Transaction $transaction): string
    {
        return $transaction->status;
    }
}
