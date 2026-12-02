<?php

declare(strict_types=1);

namespace App\Payments;

use App\Abstracts\AbstractPayment;
use App\Models\PaymentResult;

final class CashPayment extends AbstractPayment
{
    public function getMethodName(): string
    {
        return 'Cash';
    }

    public function processPayment(float $amount): PaymentResult
    {
        $this->validateAmount($amount);

        return $this->createResult(
            $amount,
            'Cash payment recorded successfully.'
        );
    }
}
