<?php

declare(strict_types=1);

use App\Exceptions\FailedPaymentException;
use App\Exceptions\InvalidPaymentAmountException;
use App\Exceptions\UnsupportedPaymentMethodException;
use App\Factories\PaymentMethodFactory;
use App\Services\PaymentService;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$message = '';
$messageType = '';
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $rawAmount = trim((string) ($_POST['amount'] ?? ''));
        $method = (string) ($_POST['payment_method'] ?? '');

        if ($rawAmount === '' || !is_numeric($rawAmount)) {
            throw new InvalidPaymentAmountException(
                'Please enter a valid numeric payment amount.'
            );
        }

        $amount = (float) $rawAmount;

        $factory = new PaymentMethodFactory();
        $paymentImplementation = $factory->create($method);

        // Dependency injection: service receives an interface implementation.
        $paymentService = new PaymentService($paymentImplementation);
        $result = $paymentService->process($amount);

        $message = $result->getMessage();
        $messageType = 'success';
    } catch (InvalidPaymentAmountException $exception) {
        $message = $exception->getMessage();
        $messageType = 'error';
    } catch (UnsupportedPaymentMethodException $exception) {
        $message = $exception->getMessage();
        $messageType = 'error';
    } catch (FailedPaymentException $exception) {
        $message = $exception->getMessage();
        $messageType = 'error';
    } catch (Throwable $exception) {
        $message = 'An unexpected application error occurred.';
        $messageType = 'error';
        error_log($exception->getMessage());
    } finally {
        // Runs whether the payment succeeds or an exception is thrown.
        $requestFinished = true;
    }
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BE06 | Payment Processing</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; padding: 40px 18px;
            display: grid; place-items: center;
            font-family: Arial, sans-serif; color: #edf1fb;
            background: #0d1220;
        }
        .container {
            width: min(100%, 620px); padding: 30px;
            background: #171f32; border: 1px solid #303b54;
            border-radius: 16px;
        }
        .eyebrow { color: #9c8bff; font-size: 12px; letter-spacing: 2px; }
        h1 { margin-bottom: 8px; }
        .muted { color: #aab5ca; line-height: 1.6; }
        label { display: block; margin: 20px 0 8px; font-weight: bold; }
        input, select {
            width: 100%; padding: 13px; border-radius: 8px;
            border: 1px solid #3b4965; background: #10182a; color: white;
        }
        button {
            width: 100%; margin-top: 22px; padding: 14px;
            border: 0; border-radius: 8px; cursor: pointer;
            color: #111827; background: #a99aff; font-weight: bold;
        }
        .notice { margin-top: 20px; padding: 15px; border-radius: 9px; line-height: 1.5; }
        .success { background: #153d35; border: 1px solid #287c68; }
        .error { background: #47232e; border: 1px solid #914355; }
        .receipt { margin-top: 15px; padding: 15px; background: #10182a; border-radius: 9px; }
        .receipt p { display: flex; justify-content: space-between; gap: 12px; }
        code { color: #b9adff; }
        .note { margin-top: 20px; font-size: 12px; color: #8f9bb2; }
    </style>
</head>
<body>
<main class="container">
    <p class="eyebrow">BE06 · ADVANCED PHP OOP</p>
    <h1>Payment Processing</h1>
    <p class="muted">A simulated payment system demonstrating interfaces, inheritance, polymorphism, dependency injection and exception handling.</p>

    <form method="POST" action="">
        <label for="amount">Payment amount</label>
        <input
            type="number"
            id="amount"
            name="amount"
            min="0.01"
            step="0.01"
            placeholder="Enter amount"
            value="<?= isset($_POST['amount']) ? escape((string) $_POST['amount']) : '' ?>"
            required
        >

        <label for="payment_method">Payment method</label>
        <select id="payment_method" name="payment_method" required>
            <option value="cash">Cash</option>
            <option value="credit_card">Credit Card</option>
            <option value="bank_transfer">Bank Transfer</option>
        </select>

        <button type="submit">Process Payment</button>
    </form>

    <?php if ($message !== ''): ?>
        <div class="notice <?= escape($messageType) ?>" role="status">
            <?= escape($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($result !== null): ?>
        <section class="receipt">
            <h2>Payment receipt</h2>
            <p><span>Transaction</span><code><?= escape($result->getTransactionReference()) ?></code></p>
            <p><span>Method</span><strong><?= escape($result->getPaymentMethod()) ?></strong></p>
            <p><span>Amount</span><strong><?= number_format($result->getAmount(), 2) ?></strong></p>
        </section>
    <?php endif; ?>

    <p class="note">Educational simulation only. No real money is transferred and no card or bank details are collected.</p>
</main>
</body>
</html>
