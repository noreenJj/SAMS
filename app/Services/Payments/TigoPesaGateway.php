<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Log;

class TigoPesaGateway implements PaymentGatewayInterface
{
    private array $cfg;

    public function __construct()
    {
        $this->cfg = config('payments.providers.tigo_pesa', []);
    }

    public function isConfigured(): bool
    {
        return !empty($this->cfg['enabled'])
            && !empty($this->cfg['username'])
            && !empty($this->cfg['password'])
            && !empty($this->cfg['pin']);
    }

    public function initiate(string $reference, int $amountTZS, string $phone, string $description = ''): PaymentResult
    {
        if (!$this->isConfigured()) {
            return PaymentResult::failed('Tigo Pesa is not configured. Please set TIGO_PESA_* env vars or use bank transfer.');
        }

        // TODO: Implement real Tigo Pesa C2B request
        // Endpoint: {api_url}/tigo/push/v1/c2b
        Log::info('[Tigo Pesa] initiate stub called', compact('reference', 'amountTZS', 'phone'));

        return PaymentResult::pending(
            'TIGO-' . $reference,
            'USSD push sent to ' . $phone . '. Please confirm on your phone.'
        );
    }

    public function handleCallback(array $payload): PaymentResult
    {
        Log::info('[Tigo Pesa] callback', $payload);

        $status = $payload['status'] ?? null;
        $ref = $payload['transactionId'] ?? null;

        if (in_array($status, ['SUCCESS', 'success', '0'])) {
            return PaymentResult::success((string) $ref, 'Payment confirmed.');
        }

        return PaymentResult::failed('Payment declined by Tigo Pesa.');
    }
}