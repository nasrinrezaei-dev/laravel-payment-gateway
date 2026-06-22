<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Tests\Feature;

use Illuminate\Support\Facades\Event;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentResponse;
use NasrinrezaeiDev\LaravelPaymentGateway\Events\PaymentFailed;
use NasrinrezaeiDev\LaravelPaymentGateway\Events\PaymentSucceeded;
use NasrinrezaeiDev\LaravelPaymentGateway\Facades\PaymentGateway;
use NasrinrezaeiDev\LaravelPaymentGateway\Tests\TestCase;

class PaymentManagerTest extends TestCase
{
    public function test_payment_succeeded_event_carries_transaction_id(): void
    {
        Event::fake();

        $response = PaymentResponse::success('pi_123', 'stripe', 1000, 'usd', 'succeeded');

        event(new PaymentSucceeded($response));

        Event::assertDispatched(PaymentSucceeded::class, function ($event) {
            return $event->response->transactionId === 'pi_123';
        });
    }

    public function test_payment_failed_event_carries_error_message(): void
    {
        Event::fake();

        $response = PaymentResponse::failure('stripe', 'Card declined');

        event(new PaymentFailed($response));

        Event::assertDispatched(PaymentFailed::class, function ($event) {
            return $event->response->errorMessage === 'Card declined';
        });
    }

    public function test_facade_resolves_default_gateway(): void
    {
        $gateway = PaymentGateway::gateway();

        $this->assertSame('stripe', $gateway->getName());
    }

    public function test_facade_resolves_specific_gateway(): void
    {
        $gateway = PaymentGateway::gateway('razorpay');

        $this->assertSame('razorpay', $gateway->getName());
    }

    public function test_facade_resolves_paypal_gateway(): void
    {
        $gateway = PaymentGateway::gateway('paypal');

        $this->assertSame('paypal', $gateway->getName());
    }
}
