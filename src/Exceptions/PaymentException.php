<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Exceptions;

use Exception;

class PaymentException extends Exception
{
    public static function gatewayError(string $gateway, string $message): self
    {
        return new self("[{$gateway}] Payment failed: {$message}");
    }

    public static function invalidConfiguration(string $gateway): self
    {
        return new self("[{$gateway}] Missing or invalid configuration. Check your config/payment-gateway.php file.");
    }
}
