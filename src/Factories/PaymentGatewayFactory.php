<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Factories;

use NasrinrezaeiDev\LaravelPaymentGateway\Contracts\PaymentGatewayContract;
use NasrinrezaeiDev\LaravelPaymentGateway\Exceptions\GatewayNotFoundException;
use NasrinrezaeiDev\LaravelPaymentGateway\Exceptions\PaymentException;
use NasrinrezaeiDev\LaravelPaymentGateway\Gateways\PayPalGateway;
use NasrinrezaeiDev\LaravelPaymentGateway\Gateways\RazorpayGateway;
use NasrinrezaeiDev\LaravelPaymentGateway\Gateways\StripeGateway;

class PaymentGatewayFactory
{
    /**
     * Map of gateway identifiers to their concrete implementation class.
     *
     * @var array<string, class-string<PaymentGatewayContract>>
     */
    protected static array $gateways = [
        'stripe'   => StripeGateway::class,
        'paypal'   => PayPalGateway::class,
        'razorpay' => RazorpayGateway::class,
    ];

    public function __construct(protected array $config)
    {
    }

    /**
     * Create a gateway instance by name.
     *
     * @throws GatewayNotFoundException
     * @throws PaymentException
     */
    public function make(string $gateway): PaymentGatewayContract
    {
        if (! isset(self::$gateways[$gateway])) {
            throw GatewayNotFoundException::make($gateway);
        }

        $gatewayConfig = $this->config['gateways'][$gateway] ?? null;

        if (empty($gatewayConfig)) {
            throw PaymentException::invalidConfiguration($gateway);
        }

        $class = self::$gateways[$gateway];

        return new $class($gatewayConfig);
    }

    /**
     * Register a custom gateway implementation at runtime.
     *
     * @param  class-string<PaymentGatewayContract>  $class
     */
    public static function extend(string $name, string $class): void
    {
        self::$gateways[$name] = $class;
    }

    /**
     * Get all registered gateway names.
     *
     * @return list<string>
     */
    public static function availableGateways(): array
    {
        return array_keys(self::$gateways);
    }
}
