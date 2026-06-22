<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Tests\Feature;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\Gateways\PayPalGateway;
use NasrinrezaeiDev\LaravelPaymentGateway\Tests\TestCase;
use ReflectionProperty;

class PayPalGatewayTest extends TestCase
{
    private function makeGatewayWithMockedClient(array $responses): PayPalGateway
    {
        $mock = new MockHandler($responses);
        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $gateway = new PayPalGateway([
            'client_id'     => 'paypal_client_fake',
            'client_secret' => 'paypal_secret_fake',
            'webhook_id'    => 'webhook_fake',
            'sandbox'       => true,
        ]);

        $property = new ReflectionProperty($gateway, 'httpClient');
        $property->setAccessible(true);
        $property->setValue($gateway, $client);

        return $gateway;
    }

    public function test_successful_charge_returns_success_response(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([
            new Response(200, [], json_encode(['access_token' => 'fake_token'])),
            new Response(200, [], json_encode([
                'id'     => 'ORDER123',
                'status' => 'CREATED',
            ])),
        ]);

        $response = $gateway->charge(new PaymentRequest(
            amount: 5000,
            currency: 'usd',
            description: 'Test charge',
        ));

        $this->assertTrue($response->successful);
        $this->assertSame('ORDER123', $response->transactionId);
    }

    public function test_failed_charge_returns_failure_response(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([
            new Response(200, [], json_encode(['access_token' => 'fake_token'])),
            new Response(200, [], json_encode([
                'name'    => 'INVALID_REQUEST',
                'message' => 'Invalid currency code.',
            ])),
        ]);

        $response = $gateway->charge(new PaymentRequest(
            amount: 5000,
            currency: 'xyz',
            description: 'Test charge',
        ));

        $this->assertFalse($response->successful);
        $this->assertSame('Invalid currency code.', $response->errorMessage);
    }

    public function test_webhook_signature_verification(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([]);

        $payload   = '{"event_type":"PAYMENT.CAPTURE.COMPLETED"}';
        $signature = hash_hmac('sha256', $payload, 'webhook_fake');

        $this->assertTrue($gateway->verifyWebhookSignature($payload, $signature));
    }

    public function test_gateway_name_is_paypal(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([]);

        $this->assertSame('paypal', $gateway->getName());
    }
}
