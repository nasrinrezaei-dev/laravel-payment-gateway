<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\DTOs;

readonly class PaymentRequest
{
    public function __construct(
        public int $amount,
        public string $currency,
        public string $description,
        public ?string $customerEmail = null,
        public ?string $paymentMethodToken = null,
        public ?string $idempotencyKey = null,
        public array $metadata = [],
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            amount:              $data['amount'],
            currency:            $data['currency'] ?? 'usd',
            description:         $data['description'] ?? '',
            customerEmail:       $data['customer_email'] ?? null,
            paymentMethodToken:  $data['payment_method_token'] ?? null,
            idempotencyKey:      $data['idempotency_key'] ?? null,
            metadata:            $data['metadata'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'amount'                => $this->amount,
            'currency'              => $this->currency,
            'description'           => $this->description,
            'customer_email'        => $this->customerEmail,
            'payment_method_token'  => $this->paymentMethodToken,
            'idempotency_key'       => $this->idempotencyKey,
            'metadata'              => $this->metadata,
        ];
    }
}
