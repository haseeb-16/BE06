<?php

declare(strict_types=1);

namespace App\Payments;

use App\Abstracts\AbstractPayment;
use App\Exceptions\FailedPaymentException;
use App\Models\PaymentResult;

final class BankTransferPayment extends AbstractPayment
{
    public function getMethodName(): string
    {
        return 'Bank Transfer';
    }

    public function processPayment(float $amount): PaymentResult
    {
        $this->validateAmount($amount);

        // Artificial failure path for demonstrating exception handling.
        if ($amount > 50000) {
            throw new FailedPaymentException(
                'Demo bank transfer failed: amounts above 50000 are not accepted in this simulation.'
            );
        }

        return $this->createResult(
            $amount,
            'Bank transfer submitted successfully in demo mode.'
        );
    }
}
