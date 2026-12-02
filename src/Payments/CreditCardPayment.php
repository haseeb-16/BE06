<?php

declare(strict_types=1);

namespace App\Payments;

use App\Abstracts\AbstractPayment;
use App\Models\PaymentResult;

final class CreditCardPayment extends AbstractPayment
{
    public function getMethodName(): string
    {
        return 'Credit Card';
    }

    public function processPayment(float $amount): PaymentResult
    {
        $this->validateAmount($amount);

        // Simulated approval only; no real card details or gateway are used.
        return $this->createResult(
            $amount,
            'Credit card payment approved in demo mode.'
        );
    }
}
