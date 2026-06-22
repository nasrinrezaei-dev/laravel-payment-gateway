<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Tests\Unit;

use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentResponse;
use NasrinrezaeiDev\LaravelPaymentGateway\Tests\TestCase;

class PaymentResponseTest extends TestCase
{
    public function test_success_factory_creates_successful_response(): void
    {
        $response = PaymentResponse::success(
            transactionId: 'pi_123',
            gateway: 'stripe',
            amount: 5000,
            currency: 'usd',
            status: 'succeeded',
        );

        $this->assertTrue($response->successful);
        $this->assertSame('pi_123', $response->transactionId);
        $this->assertNull($response->errorMessage);
    }

    public function test_failure_factory_creates_failed_response(): void
    {
        $response = PaymentResponse::failure('stripe', 'Card declined');

        $this->assertFalse($response->successful);
        $this->assertSame('', $response->transactionId);
        $this->assertSame('Card declined', $response->errorMessage);
    }

    public function test_it_converts_to_array(): void
    {
        $response = PaymentResponse::success('txn_1', 'paypal', 1000, 'usd', 'completed');

        $array = $response->toArray();

        $this->assertSame('txn_1', $array['transaction_id']);
        $this->assertSame('paypal', $array['gateway']);
        $this->assertTrue($array['successful']);
    }
}
