<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Tests\Unit;

use NasrinrezaeiDev\LaravelPaymentGateway\Exceptions\GatewayNotFoundException;
use NasrinrezaeiDev\LaravelPaymentGateway\Exceptions\PaymentException;
use NasrinrezaeiDev\LaravelPaymentGateway\Factories\PaymentGatewayFactory;
use NasrinrezaeiDev\LaravelPaymentGateway\Gateways\PayPalGateway;
use NasrinrezaeiDev\LaravelPaymentGateway\Gateways\RazorpayGateway;
use NasrinrezaeiDev\LaravelPaymentGateway\Gateways\StripeGateway;
use NasrinrezaeiDev\LaravelPaymentGateway\Tests\TestCase;

class PaymentGatewayFactoryTest extends TestCase
{
    private function makeFactory(): PaymentGatewayFactory
    {
        return new PaymentGatewayFactory([
            'gateways' => [
                'stripe' => ['secret_key' => 'sk_test_fake'],
                'paypal' => ['client_id' => 'id', 'client_secret' => 'secret'],
                'razorpay' => ['key_id' => 'id', 'key_secret' => 'secret'],
            ],
        ]);
    }

    public function test_it_creates_stripe_gateway(): void
    {
        $gateway = $this->makeFactory()->make('stripe');

        $this->assertInstanceOf(StripeGateway::class, $gateway);
        $this->assertSame('stripe', $gateway->getName());
    }

    public function test_it_creates_paypal_gateway(): void
    {
        $gateway = $this->makeFactory()->make('paypal');

        $this->assertInstanceOf(PayPalGateway::class, $gateway);
    }

    public function test_it_creates_razorpay_gateway(): void
    {
        $gateway = $this->makeFactory()->make('razorpay');

        $this->assertInstanceOf(RazorpayGateway::class, $gateway);
    }

    public function test_it_throws_exception_for_unknown_gateway(): void
    {
        $this->expectException(GatewayNotFoundException::class);

        $this->makeFactory()->make('unknown-gateway');
    }

    public function test_it_throws_exception_for_missing_configuration(): void
    {
        $factory = new PaymentGatewayFactory(['gateways' => []]);

        $this->expectException(PaymentException::class);

        $factory->make('stripe');
    }

    public function test_it_lists_available_gateways(): void
    {
        $gateways = PaymentGatewayFactory::availableGateways();

        $this->assertContains('stripe', $gateways);
        $this->assertContains('paypal', $gateways);
        $this->assertContains('razorpay', $gateways);
    }

    public function test_it_can_register_custom_gateway(): void
    {
        PaymentGatewayFactory::extend('custom', StripeGateway::class);

        $this->assertContains('custom', PaymentGatewayFactory::availableGateways());
    }
}
