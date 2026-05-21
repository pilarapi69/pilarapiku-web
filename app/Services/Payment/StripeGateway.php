<?php

namespace App\Services\Payment;

use App\Models\Transaction;
use GuzzleHttp\Client;
use Throwable;

class StripeGateway implements PaymentGatewayInterface
{
    private string $secret;

    public function __construct()
    {
        $this->secret = (string) config('services.stripe.secret');
    }

    public function createCheckout(Transaction $transaction): array
    {
        if (empty($this->secret)) {
            return ['redirect_url' => null, 'payload' => ['error' => 'Stripe secret key belum diatur di .env']];
        }

        try {
            $client = new Client(['timeout' => 20]);
            $res = $client->post('https://api.stripe.com/v1/checkout/sessions', [
                'auth' => [$this->secret, ''],
                'form_params' => [
                    'mode' => 'payment',
                    'success_url' => route('premium.success', ['code' => $transaction->code]) . '?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => route('premium.cancel', ['code' => $transaction->code]),
                    'client_reference_id' => $transaction->code,
                    'line_items[0][price_data][currency]' => strtolower($transaction->currency ?: 'usd'),
                    'line_items[0][price_data][unit_amount]' => (int) ($transaction->amount * 100),
                    'line_items[0][price_data][product_data][name]' => $transaction->plan->name ?? 'Premium',
                    'line_items[0][quantity]' => 1,
                    'metadata[transaction_code]' => $transaction->code,
                ],
            ]);
            $data = json_decode((string) $res->getBody(), true) ?: [];
            return ['redirect_url' => $data['url'] ?? null, 'payload' => $data];
        } catch (Throwable $e) {
            report($e);
            return ['redirect_url' => null, 'payload' => ['error' => $e->getMessage()]];
        }
    }

    public function handleCallback(array $payload, array $headers = []): ?Transaction
    {
        $type = $payload['type'] ?? null;
        if ($type !== 'checkout.session.completed') {
            return null;
        }
        $session = $payload['data']['object'] ?? [];
        $code = $session['client_reference_id'] ?? ($session['metadata']['transaction_code'] ?? null);
        if (!$code) return null;

        $tx = Transaction::where('code', $code)->first();
        if (!$tx) return null;

        if (($session['payment_status'] ?? '') === 'paid') {
            $tx->update(['status' => 'paid', 'paid_at' => now(), 'payload' => $session]);
        }
        return $tx;
    }

    public function verify(Transaction $transaction): string
    {
        return $transaction->status;
    }
}
