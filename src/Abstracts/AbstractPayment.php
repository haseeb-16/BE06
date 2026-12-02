<?php

declare(strict_types=1);

namespace App\Abstracts;

use App\Contracts\PaymentInterface;
use App\Exceptions\InvalidPaymentAmountException;
use App\Models\PaymentResult;
use App\Traits\GeneratesTransactionReference;

abstract class AbstractPayment implements PaymentInterface
{
    use GeneratesTransactionReference;

    protected function validateAmount(float $amount): void
    {
        if (!is_finite($amount) || $amount <= 0) {
            throw new InvalidPaymentAmountException(
                'Payment amount must be a valid number greater than zero.'
            );
        }
    }

    protected function createResult(float $amount, string $message): PaymentResult
    {
        return new PaymentResult(
            $this->generateTransactionReference(),
            $this->getMethodName(),
            $amount,
            $message
        );
    }

    abstract public function getMethodName(): string;

    abstract public function processPayment(float $amount): PaymentResult;
}
