<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Facades;

use Illuminate\Support\Facades\Facade;
use NasrinrezaeiDev\LaravelPaymentGateway\Contracts\PaymentGatewayContract;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentResponse;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundResponse;

/**
 * @method static PaymentGatewayContract gateway(?string $name = null)
 * @method static PaymentResponse charge(PaymentRequest $request, ?string $gateway = null)
 * @method static RefundResponse refund(RefundRequest $request, ?string $gateway = null)
 *
 * @see \NasrinrezaeiDev\LaravelPaymentGateway\PaymentManager
 */
class PaymentGateway extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'payment-gateway';
    }
}
