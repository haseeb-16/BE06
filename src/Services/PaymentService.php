<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\PaymentInterface;
use App\Models\PaymentResult;

final class PaymentService
{
    public function __construct(
        private readonly PaymentInterface $paymentMethod
    ) {
    }

    public function process(float $amount): PaymentResult
    {
        return $this->paymentMethod->processPayment($amount);
    }
}
