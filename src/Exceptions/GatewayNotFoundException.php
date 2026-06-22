<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Exceptions;

use Exception;

class GatewayNotFoundException extends Exception
{
    public static function make(string $gateway): self
    {
        return new self("Payment gateway [{$gateway}] is not registered. Available gateways: stripe, paypal, razorpay.");
    }
}
