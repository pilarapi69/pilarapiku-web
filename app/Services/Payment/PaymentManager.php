<?php

namespace App\Services\Payment;

use InvalidArgumentException;

class PaymentManager
{
    public const GATEWAYS = [
        'midtrans' => MidtransGateway::class,
        'stripe' => StripeGateway::class,
        'xendit' => XenditGateway::class,
        'paypal' => PayPalGateway::class,
    ];

    public function gateway(string $name): PaymentGatewayInterface
    {
        $name = strtolower($name);
        if (!isset(self::GATEWAYS[$name])) {
            throw new InvalidArgumentException("Unsupported gateway: {$name}");
        }
        return app(self::GATEWAYS[$name]);
    }

    public function available(): array
    {
        $available = [];
        foreach (array_keys(self::GATEWAYS) as $name) {
            $configured = match ($name) {
                'midtrans' => (bool) config('services.midtrans.server_key'),
                'stripe' => (bool) config('services.stripe.secret'),
                'xendit' => (bool) config('services.xendit.secret'),
                'paypal' => (bool) config('services.paypal.client_id'),
            };
            $available[$name] = $configured;
        }
        return $available;
    }
}
