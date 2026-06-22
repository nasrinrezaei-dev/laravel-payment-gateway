<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\DTOs;

readonly class RefundResponse
{
    public function __construct(
        public bool $successful,
        public string $refundId,
        public string $transactionId,
        public int $amount,
        public array $rawResponse = [],
        public ?string $errorMessage = null,
    ) {
    }

    public static function success(
        string $refundId,
        string $transactionId,
        int $amount,
        array $rawResponse = [],
    ): self {
        return new self(
            successful:    true,
            refundId:      $refundId,
            transactionId: $transactionId,
            amount:        $amount,
            rawResponse:   $rawResponse,
        );
    }

    public static function failure(
        string $transactionId,
        string $errorMessage,
        array $rawResponse = [],
    ): self {
        return new self(
            successful:    false,
            refundId:      '',
            transactionId: $transactionId,
            amount:        0,
            rawResponse:   $rawResponse,
            errorMessage:  $errorMessage,
        );
    }
}
