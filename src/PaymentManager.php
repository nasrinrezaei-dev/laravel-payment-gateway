<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway;

use Illuminate\Support\Facades\Event;
use NasrinrezaeiDev\LaravelPaymentGateway\Contracts\PaymentGatewayContract;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentResponse;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundResponse;
use NasrinrezaeiDev\LaravelPaymentGateway\Events\PaymentFailed;
use NasrinrezaeiDev\LaravelPaymentGateway\Events\PaymentSucceeded;
use NasrinrezaeiDev\LaravelPaymentGateway\Events\RefundProcessed;
use NasrinrezaeiDev\LaravelPaymentGateway\Factories\PaymentGatewayFactory;

class PaymentManager
{
    protected ?string $defaultGateway;

    public function __construct(protected PaymentGatewayFactory $factory, array $config)
    {
        $this->defaultGateway = $config['default'] ?? 'stripe';
    }

    /**
     * Get a specific gateway instance, or the default one.
     */
    public function gateway(?string $name = null): PaymentGatewayContract
    {
        return $this->factory->make($name ?? $this->defaultGateway);
    }

    /**
     * Charge using the given (or default) gateway and dispatch the relevant event.
     */
    public function charge(PaymentRequest $request, ?string $gateway = null): PaymentResponse
    {
        $response = $this->gateway($gateway)->charge($request);

        Event::dispatch($response->successful
            ? new PaymentSucceeded($response)
            : new PaymentFailed($response)
        );

        return $response;
    }

    /**
     * Refund using the given (or default) gateway and dispatch the relevant event.
     */
    public function refund(RefundRequest $request, ?string $gateway = null): RefundResponse
    {
        $response = $this->gateway($gateway)->refund($request);

        if ($response->successful) {
            Event::dispatch(new RefundProcessed($response));
        }

        return $response;
    }
}
