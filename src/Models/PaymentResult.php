<?php

declare(strict_types=1);

namespace App\Models;

final class PaymentResult
{
    public function __construct(
        private readonly string $transactionReference,
        private readonly string $paymentMethod,
        private readonly float $amount,
        private readonly string $message
    ) {
    }

    public function getTransactionReference(): string
    {
        return $this->transactionReference;
    }

    public function getPaymentMethod(): string
    {
        return $this->paymentMethod;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}
