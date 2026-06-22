<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Exceptions;

use Exception;

class InvalidWebhookSignatureException extends Exception
{
    public static function make(string $gateway): self
    {
        return new self("[{$gateway}] Webhook signature verification failed.");
    }
}
