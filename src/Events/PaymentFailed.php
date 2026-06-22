<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Events;

use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentResponse;

class PaymentFailed
{
    public function __construct(
        public readonly PaymentResponse $response,
    ) {
    }
}
