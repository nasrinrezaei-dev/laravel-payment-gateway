<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Events;

use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundResponse;

class RefundProcessed
{
    public function __construct(
        public readonly RefundResponse $response,
    ) {
    }
}
