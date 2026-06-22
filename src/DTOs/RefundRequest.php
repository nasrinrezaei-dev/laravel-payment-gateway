<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\DTOs;

readonly class RefundRequest
{
    public function __construct(
        public string $transactionId,
        public ?int $amount = null,
        public ?string $reason = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            transactionId: $data['transaction_id'],
            amount:        $data['amount'] ?? null,
            reason:        $data['reason'] ?? null,
        );
    }
}
