<?php

declare(strict_types=1);

namespace App\Factories;

use App\Contracts\PaymentInterface;
use App\Exceptions\UnsupportedPaymentMethodException;
use App\Payments\BankTransferPayment;
use App\Payments\CashPayment;
use App\Payments\CreditCardPayment;

final class PaymentMethodFactory
{
    /** @var array<string, callable(): PaymentInterface> */
    private array $paymentMethods = [];

    public function __construct()
    {
        $this->register('cash', fn (): PaymentInterface => new CashPayment());
        $this->register('credit_card', fn (): PaymentInterface => new CreditCardPayment());
        $this->register('bank_transfer', fn (): PaymentInterface => new BankTransferPayment());
    }

    public function register(string $key, callable $creator): void
    {
        $this->paymentMethods[strtolower(trim($key))] = $creator;
    }

    public function create(string $key): PaymentInterface
    {
        $normalizedKey = strtolower(trim($key));

        if (!isset($this->paymentMethods[$normalizedKey])) {
            throw new UnsupportedPaymentMethodException(
                'Unsupported payment method: ' . $key
            );
        }

        $payment = ($this->paymentMethods[$normalizedKey])();

        if (!$payment instanceof PaymentInterface) {
            throw new UnsupportedPaymentMethodException(
                'The registered payment method is not a valid payment implementation.'
            );
        }

        return $payment;
    }
}
