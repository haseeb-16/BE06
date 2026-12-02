# BE06 — Payment Processing System

Educational PHP simulation of interfaces, abstract classes, inheritance, polymorphism, traits, namespaces, Composer PSR-4 autoloading, dependency injection and custom exceptions.

**Not a real payment gateway.** No money is transferred and no card or bank credentials are collected.

## Requirements
- PHP 8.1+
- Composer

## Run in Windows PowerShell
```powershell
composer install
composer dump-autoload
php -S localhost:8000 -t public
```
Open http://localhost:8000.

## Structure
- `public/index.php`: browser interface and request handling.
- `src/Contracts`: payment interface contract.
- `src/Abstracts`: shared validation and result creation.
- `src/Payments`: cash, credit card and bank transfer implementations.
- `src/Services`: payment service using interface-based dependency injection.
- `src/Factories`: method registry and unsupported-method exception.
- `src/Models`: typed payment result object.
- `src/Exceptions`: custom exceptions.
- `src/Traits`: reusable transaction reference generation.
- `composer.json`: PSR-4 mapping `App\\` to `src/`.

## Concepts
`PaymentInterface` requires `processPayment()` and `getMethodName()`. `AbstractPayment` provides shared implementation and leaves method-specific behavior to child classes. `PaymentService` depends on the interface, so it can work with any implementation. `PaymentMethodFactory` maps a key to a payment object and supports registering new methods without changing the service.

## Exception demonstrations
- Amount zero or negative: `InvalidPaymentAmountException`.
- Unknown method: `UnsupportedPaymentMethodException`.
- Bank transfer above 50000: `FailedPaymentException` (an artificial demo-only failure condition).

## Add another method
Create a class in `src/Payments/` that extends `AbstractPayment`, implement its abstract methods, then register it:
```php
$factory->register('mobile_wallet', fn (): PaymentInterface => new MobileWalletPayment());
```
The existing `PaymentService` does not need to change.
