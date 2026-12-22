<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MpesaGateway implements PaymentGatewayInterface
{
    private array $cfg;

    public function __construct()
    {
        $this->cfg = config('payments.providers.mpesa', []);
    }

    public function isConfigured(): bool
    {
        return !empty($this->cfg['enabled'])
            && !empty($this->cfg['api_key'])
            && !empty($this->cfg['public_key'])
            && !empty($this->cfg['service_provider_code']);
    }

    public function initiate(string $reference, int $amountTZS, string $phone, string $description = ''): PaymentResult
    {
        if (!$this->isConfigured()) {
            return PaymentResult::failed('M-Pesa is not configured. Please set MPESA_* env vars or use bank transfer.');
        }

        // TODO: Implement real C2B API call with credentials.
        // Endpoint: {api_url}/c2bPayment/singleStage/
        // Auth: Bearer (API Key + Public Key session), then RSA public key encryption
        Log::info('[M-Pesa] initiate stub called', compact('reference', 'amountTZS', 'phone'));

        return PaymentResult::pending(
            'MPESA-' . $reference,
            'USSD push sent to ' . $phone . '. Please confirm on your phone.'
        );
    }

    public function handleCallback(array $payload): PaymentResult
    {
        // TODO: Verify signature, parse response
        Log::info('[M-Pesa] callback', $payload);

        $status = $payload['output_ResponseCode'] ?? null;
        $ref = $payload['output_TransactionID'] ?? null;

        if ($status === 'INS-0') {
            return PaymentResult::success((string) $ref, 'Payment confirmed.');
        }

        return PaymentResult::failed('Payment declined by M-Pesa.');
    }
}