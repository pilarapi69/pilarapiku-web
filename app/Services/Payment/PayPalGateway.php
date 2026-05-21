<?php

namespace App\Services\Payment;

use App\Models\Transaction;
use GuzzleHttp\Client;
use Throwable;

class PayPalGateway implements PaymentGatewayInterface
{
    private string $clientId;
    private string $secret;
    private bool $isLive;

    public function __construct()
    {
        $this->clientId = (string) config('services.paypal.client_id');
        $this->secret = (string) config('services.paypal.secret');
        $this->isLive = (bool) config('services.paypal.is_live');
    }

    private function baseUrl(): string
    {
        return $this->isLive ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';
    }

    private function getAccessToken(): ?string
    {
        if (!$this->clientId || !$this->secret) return null;
        try {
            $client = new Client();
            $res = $client->post($this->baseUrl() . '/v1/oauth2/token', [
                'auth' => [$this->clientId, $this->secret],
                'form_params' => ['grant_type' => 'client_credentials'],
                'timeout' => 15,
            ]);
            $data = json_decode((string) $res->getBody(), true) ?: [];
            return $data['access_token'] ?? null;
        } catch (Throwable $e) {
            report($e);
            return null;
        }
    }

    public function createCheckout(Transaction $transaction): array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            return ['redirect_url' => null, 'payload' => ['error' => 'PayPal credentials belum diatur di .env']];
        }

        try {
            $client = new Client(['timeout' => 20]);
            $res = $client->post($this->baseUrl() . '/v2/checkout/orders', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [[
                        'reference_id' => $transaction->code,
                        'description' => $transaction->plan->name ?? 'Premium',
                        'amount' => [
                            'currency_code' => strtoupper($transaction->currency ?: 'USD'),
                            'value' => number_format((float) $transaction->amount, 2, '.', ''),
                        ],
                    ]],
                    'application_context' => [
                        'return_url' => route('premium.success', ['code' => $transaction->code]),
                        'cancel_url' => route('premium.cancel', ['code' => $transaction->code]),
                        'user_action' => 'PAY_NOW',
                    ],
                ],
            ]);
            $data = json_decode((string) $res->getBody(), true) ?: [];
            $approve = null;
            foreach (($data['links'] ?? []) as $link) {
                if (($link['rel'] ?? '') === 'approve') {
                    $approve = $link['href'];
                    break;
                }
            }
            return ['redirect_url' => $approve, 'payload' => $data];
        } catch (Throwable $e) {
            report($e);
            return ['redirect_url' => null, 'payload' => ['error' => $e->getMessage()]];
        }
    }

    public function handleCallback(array $payload, array $headers = []): ?Transaction
    {
        $resource = $payload['resource'] ?? [];
        $code = $resource['purchase_units'][0]['reference_id'] ?? null;
        if (!$code) return null;

        $tx = Transaction::where('code', $code)->first();
        if (!$tx) return null;

        if (($payload['event_type'] ?? '') === 'CHECKOUT.ORDER.APPROVED' ||
            ($payload['event_type'] ?? '') === 'PAYMENT.CAPTURE.COMPLETED') {
            $tx->update(['status' => 'paid', 'paid_at' => now(), 'payload' => $payload]);
        }
        return $tx;
    }

    public function verify(Transaction $transaction): string
    {
        return $transaction->status;
    }
}
