<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Events;

use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentResponse;

class PaymentSucceeded
{
    public function __construct(
        public readonly PaymentResponse $response,
    ) {
    }
}
