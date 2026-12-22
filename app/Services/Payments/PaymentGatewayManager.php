<?php

namespace App\Services\Payments;

use InvalidArgumentException;

class PaymentGatewayManager
{
    public static function resolve(string $provider): PaymentGatewayInterface
    {
        return match ($provider) {
            'mpesa'        => new MpesaGateway(),
            'tigo_pesa'    => new TigoPesaGateway(),
            'airtel_money' => new AirtelMoneyGateway(),
            default        => throw new InvalidArgumentException("Unknown payment provider: $provider"),
        };
    }

    public static function enabledProviders(): array
    {
        $providers = config('payments.providers', []);
        return array_filter($providers, fn($p) => !empty($p['enabled']));
    }
}