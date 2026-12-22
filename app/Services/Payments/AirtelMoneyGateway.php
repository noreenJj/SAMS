<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Log;

class AirtelMoneyGateway implements PaymentGatewayInterface
{
    private array $cfg;

    public function __construct()
    {
        $this->cfg = config('payments.providers.airtel_money', []);
    }

    public function isConfigured(): bool
    {
        return !empty($this->cfg['enabled'])
            && !empty($this->cfg['client_id'])
            && !empty($this->cfg['client_secret']);
    }

    public function initiate(string $reference, int $amountTZS, string $phone, string $description = ''): PaymentResult
    {
        if (!$this->isConfigured()) {
            return PaymentResult::failed('Airtel Money is not configured. Please set AIRTEL_MONEY_* env vars or use bank transfer.');
        }

        // TODO: Implement real Airtel Money collection API
        // Endpoint: {api_url}/merchant/v1/payments/
        Log::info('[Airtel Money] initiate stub called', compact('reference', 'amountTZS', 'phone'));

        return PaymentResult::pending(
            'AIRTEL-' . $reference,
            'USSD push sent to ' . $phone . '. Please confirm on your phone.'
        );
    }

    public function handleCallback(array $payload): PaymentResult
    {
        Log::info('[Airtel Money] callback', $payload);

        $status = $payload['transaction']['status'] ?? null;
        $ref = $payload['transaction']['id'] ?? null;

        if (in_array($status, ['TS', 'SUCCESS', 'success'])) {
            return PaymentResult::success((string) $ref, 'Payment confirmed.');
        }

        return PaymentResult::failed('Payment declined by Airtel Money.');
    }
}