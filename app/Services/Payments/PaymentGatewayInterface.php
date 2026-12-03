<?php

namespace App\Services\Payments;

interface PaymentGatewayInterface
{
    public function isConfigured(): bool;
    public function initiate(string $reference, int $amountTZS, string $phone, string $description = ''): PaymentResult;
    public function handleCallback(array $payload): PaymentResult;
}