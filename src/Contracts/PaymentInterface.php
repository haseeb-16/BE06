<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\PaymentResult;

interface PaymentInterface
{
    public function processPayment(float $amount): PaymentResult;

    public function getMethodName(): string;
}
