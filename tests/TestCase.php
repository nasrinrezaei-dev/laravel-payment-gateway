<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Tests;

use NasrinrezaeiDev\LaravelPaymentGateway\PaymentGatewayServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            PaymentGatewayServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('payment-gateway.gateways.stripe', [
            'secret_key'     => 'sk_test_fake',
            'webhook_secret' => 'whsec_test_fake',
            'timeout'        => 30,
        ]);

        $app['config']->set('payment-gateway.gateways.paypal', [
            'client_id'     => 'paypal_client_fake',
            'client_secret' => 'paypal_secret_fake',
            'webhook_id'    => 'webhook_fake',
            'sandbox'       => true,
            'timeout'       => 30,
        ]);

        $app['config']->set('payment-gateway.gateways.razorpay', [
            'key_id'         => 'rzp_test_fake',
            'key_secret'     => 'rzp_secret_fake',
            'webhook_secret' => 'rzp_webhook_fake',
            'timeout'        => 30,
        ]);
    }
}
