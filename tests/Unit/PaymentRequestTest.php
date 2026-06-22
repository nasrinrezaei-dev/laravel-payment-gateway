<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Tests\Unit;

use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\Tests\TestCase;

class PaymentRequestTest extends TestCase
{
    public function test_it_can_be_created_from_array(): void
    {
        $request = PaymentRequest::fromArray([
            'amount'         => 5000,
            'currency'       => 'usd',
            'description'    => 'Test charge',
            'customer_email' => 'test@example.com',
        ]);

        $this->assertSame(5000, $request->amount);
        $this->assertSame('usd', $request->currency);
        $this->assertSame('test@example.com', $request->customerEmail);
    }

    public function test_it_defaults_currency_to_usd(): void
    {
        $request = PaymentRequest::fromArray([
            'amount' => 1000,
        ]);

        $this->assertSame('usd', $request->currency);
    }

    public function test_it_converts_back_to_array(): void
    {
        $request = new PaymentRequest(
            amount: 2500,
            currency: 'eur',
            description: 'Subscription',
        );

        $array = $request->toArray();

        $this->assertSame(2500, $array['amount']);
        $this->assertSame('eur', $array['currency']);
        $this->assertSame('Subscription', $array['description']);
    }
}
