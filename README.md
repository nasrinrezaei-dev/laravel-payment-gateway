# Laravel Payment Gateway

A unified, extensible payment gateway package for Laravel — supporting **Stripe**, **PayPal**, and **Razorpay** through a single, consistent API.

Built with clean architecture principles: **Strategy Pattern**, **Factory Pattern**, **DTOs**, and **Events** — designed to be easy to extend with new gateways without touching existing code.

---

## Why this package?

Most payment integrations tightly couple your app to one provider's SDK. This package abstracts that away:

```php
// Same interface, any gateway
PaymentGateway::gateway('stripe')->charge($request);
PaymentGateway::gateway('paypal')->charge($request);
PaymentGateway::gateway('razorpay')->charge($request);
```

Switching providers — or supporting multiple at once — becomes a one-line change.

---

## Installation

```bash
composer require nasrinrezaei-dev/laravel-payment-gateway
```

Publish the config file:

```bash
php artisan vendor:publish --tag=payment-gateway-config
```

Add your credentials to `.env`:

```env
PAYMENT_DEFAULT_GATEWAY=stripe

STRIPE_SECRET_KEY=sk_test_xxx
STRIPE_WEBHOOK_SECRET=whsec_xxx

PAYPAL_CLIENT_ID=xxx
PAYPAL_CLIENT_SECRET=xxx
PAYPAL_WEBHOOK_ID=xxx
PAYPAL_SANDBOX=true

RAZORPAY_KEY_ID=xxx
RAZORPAY_KEY_SECRET=xxx
RAZORPAY_WEBHOOK_SECRET=xxx
```

---

## Usage

### Charging a customer

```php
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\Facades\PaymentGateway;

$request = new PaymentRequest(
    amount: 5000, // in cents
    currency: 'usd',
    description: 'Order #1234',
    customerEmail: 'customer@example.com',
    paymentMethodToken: 'pm_card_visa',
);

$response = PaymentGateway::charge($request); // uses default gateway
// or
$response = PaymentGateway::charge($request, 'paypal');

if ($response->successful) {
    // $response->transactionId, $response->status, ...
}
```

### Refunding a payment

```php
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundRequest;

$refund = PaymentGateway::refund(new RefundRequest(
    transactionId: 'pi_123456',
    amount: 2000,
    reason: 'requested_by_customer',
), 'stripe');
```

### Checking transaction status

```php
$status = PaymentGateway::gateway('stripe')->getTransactionStatus('pi_123456');
```

### Verifying webhooks

```php
$isValid = PaymentGateway::gateway('stripe')
    ->verifyWebhookSignature($request->getContent(), $request->header('Stripe-Signature'));
```

---

## Listening to Events

The package dispatches Laravel events you can hook into:

```php
use NasrinrezaeiDev\LaravelPaymentGateway\Events\PaymentSucceeded;
use NasrinrezaeiDev\LaravelPaymentGateway\Events\PaymentFailed;
use NasrinrezaeiDev\LaravelPaymentGateway\Events\RefundProcessed;

// In EventServiceProvider
protected $listen = [
    PaymentSucceeded::class => [SendReceiptEmail::class],
    PaymentFailed::class    => [NotifyCustomerOfFailure::class],
];
```

---

## Adding a Custom Gateway

Implement the contract:

```php
use NasrinrezaeiDev\LaravelPaymentGateway\Contracts\PaymentGatewayContract;

class MyCustomGateway implements PaymentGatewayContract
{
    // implement charge(), refund(), getTransactionStatus(),
    // verifyWebhookSignature(), getName()
}
```

Register it (e.g. in a service provider's `boot()` method):

```php
use NasrinrezaeiDev\LaravelPaymentGateway\Factories\PaymentGatewayFactory;

PaymentGatewayFactory::extend('mycustom', MyCustomGateway::class);
```

No existing code needs to change — this is the Open/Closed Principle in action.

---

## Architecture

src/

├── Contracts/          # PaymentGatewayContract — the interface every gateway implements

├── DTOs/                # PaymentRequest, PaymentResponse, RefundRequest, RefundResponse

├── Events/              # PaymentSucceeded, PaymentFailed, RefundProcessed

├── Exceptions/          # PaymentException, GatewayNotFoundException, InvalidWebhookSignatureException

├── Factories/           # PaymentGatewayFactory — Factory Pattern for gateway instantiation

├── Facades/             # PaymentGateway facade

├── Gateways/            # AbstractGateway + StripeGateway, PayPalGateway, RazorpayGateway

├── PaymentManager.php   # Orchestrates gateway calls + event dispatching

└── PaymentGatewayServiceProvider.php
**Design patterns used:**

| Pattern   | Where                                                          |
|-----------|------------------------------------------------------------------|
| Strategy  | Each gateway (`StripeGateway`, `PayPalGateway`, `RazorpayGateway`) implements the same contract interchangeably |
| Factory   | `PaymentGatewayFactory` decides which concrete gateway to instantiate |
| DTO       | `PaymentRequest`/`PaymentResponse` keep data transfer between layers explicit and typed |
| Observer  | Laravel Events (`PaymentSucceeded`, `PaymentFailed`) decouple side effects from the charge flow |
| Facade    | `PaymentGateway::charge(...)` gives a clean, memorable entry point |

---

## Testing

```bash
composer install
vendor/bin/phpunit
```

All gateways are tested against mocked HTTP responses (via Guzzle's `MockHandler`) — no real API keys or network calls required.
---

## Requirements

- PHP 8.2+
- Laravel 10.x or 11.x

---

## License

MIT
EOF