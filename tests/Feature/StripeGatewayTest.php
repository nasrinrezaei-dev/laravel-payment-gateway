<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Tests\Feature;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\Gateways\StripeGateway;
use NasrinrezaeiDev\LaravelPaymentGateway\Tests\TestCase;
use ReflectionProperty;

class StripeGatewayTest extends TestCase
{
    private function makeGatewayWithMockedClient(array $responses): StripeGateway
    {
        $mock = new MockHandler($responses);
        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $gateway = new StripeGateway([
            'secret_key'     => 'sk_test_fake',
            'webhook_secret' => 'whsec_test_fake',
        ]);

        $property = new ReflectionProperty($gateway, 'httpClient');
        $property->setAccessible(true);
        $property->setValue($gateway, $client);

        return $gateway;
    }

    public function test_successful_charge_returns_success_response(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([
            new Response(200, [], json_encode([
                'id'       => 'pi_123456',
                'amount'   => 5000,
                'currency' => 'usd',
                'status'   => 'succeeded',
            ])),
        ]);

        $response = $gateway->charge(new PaymentRequest(
            amount: 5000,
            currency: 'usd',
            description: 'Test charge',
        ));

        $this->assertTrue($response->successful);
        $this->assertSame('pi_123456', $response->transactionId);
        $this->assertSame('succeeded', $response->status);
    }

    public function test_failed_charge_returns_failure_response(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([
            new Response(200, [], json_encode([
                'error' => ['message' => 'Your card was declined.'],
            ])),
        ]);

        $response = $gateway->charge(new PaymentRequest(
            amount: 5000,
            currency: 'usd',
            description: 'Test charge',
        ));

        $this->assertFalse($response->successful);
        $this->assertSame('Your card was declined.', $response->errorMessage);
    }

    public function test_refund_returns_success_response(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([
            new Response(200, [], json_encode([
                'id'     => 're_123',
                'amount' => 2000,
            ])),
        ]);

        $response = $gateway->refund(new RefundRequest(
            transactionId: 'pi_123456',
            amount: 2000,
        ));

        $this->assertTrue($response->successful);
        $this->assertSame('re_123', $response->refundId);
    }

    public function test_webhook_signature_verification(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([]);

        $payload   = '{"event":"payment.succeeded"}';
        $signature = hash_hmac('sha256', $payload, 'whsec_test_fake');

        $this->assertTrue($gateway->verifyWebhookSignature($payload, $signature));
        $this->assertFalse($gateway->verifyWebhookSignature($payload, 'invalid-signature'));
    }

    public function test_gateway_name_is_stripe(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([]);

        $this->assertSame('stripe', $gateway->getName());
    }
}
