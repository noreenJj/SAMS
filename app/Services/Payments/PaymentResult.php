<?php

namespace App\Services\Payments;

class PaymentResult
{
    public function __construct(
        public bool $success,
        public string $status,
        public ?string $providerReference = null,
        public ?string $message = null,
        public array $raw = [],
    ) {}

    public static function pending(string $ref, string $message = 'Request sent to your phone. Please confirm via USSD.'): self
    {
        return new self(true, 'pending', $ref, $message);
    }

    public static function success(string $ref, string $message = 'Payment confirmed.'): self
    {
        return new self(true, 'success', $ref, $message);
    }

    public static function failed(string $message): self
    {
        return new self(false, 'failed', null, $message);
    }
}