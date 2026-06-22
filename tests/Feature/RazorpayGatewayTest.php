<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Tests\Feature;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\Gateways\RazorpayGateway;
use NasrinrezaeiDev\LaravelPaymentGateway\Tests\TestCase;
use ReflectionProperty;

class RazorpayGatewayTest extends TestCase
{
    private function makeGatewayWithMockedClient(array $responses): RazorpayGateway
    {
        $mock = new MockHandler($responses);
        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $gateway = new RazorpayGateway([
            'key_id'         => 'rzp_test_fake',
            'key_secret'     => 'rzp_secret_fake',
            'webhook_secret' => 'rzp_webhook_fake',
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
                'id'       => 'order_ABC123',
                'amount'   => 5000,
                'currency' => 'INR',
                'status'   => 'created',
            ])),
        ]);

        $response = $gateway->charge(new PaymentRequest(
            amount: 5000,
            currency: 'inr',
            description: 'Test charge',
        ));

        $this->assertTrue($response->successful);
        $this->assertSame('order_ABC123', $response->transactionId);
        $this->assertSame('created', $response->status);
    }

    public function test_failed_charge_returns_failure_response(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([
            new Response(200, [], json_encode([
                'error' => ['description' => 'Invalid amount.'],
            ])),
        ]);

        $response = $gateway->charge(new PaymentRequest(
            amount: -100,
            currency: 'inr',
            description: 'Test charge',
        ));

        $this->assertFalse($response->successful);
        $this->assertSame('Invalid amount.', $response->errorMessage);
    }

    public function test_refund_returns_success_response(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([
            new Response(200, [], json_encode([
                'id'     => 'rfnd_123',
                'amount' => 2000,
            ])),
        ]);

        $response = $gateway->refund(new RefundRequest(
            transactionId: 'pay_123456',
            amount: 2000,
        ));

        $this->assertTrue($response->successful);
        $this->assertSame('rfnd_123', $response->refundId);
    }

    public function test_webhook_signature_verification(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([]);

        $payload   = '{"event":"payment.captured"}';
        $signature = hash_hmac('sha256', $payload, 'rzp_webhook_fake');

        $this->assertTrue($gateway->verifyWebhookSignature($payload, $signature));
    }

    public function test_gateway_name_is_razorpay(): void
    {
        $gateway = $this->makeGatewayWithMockedClient([]);

        $this->assertSame('razorpay', $gateway->getName());
    }
}
