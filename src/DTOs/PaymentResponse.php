<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\DTOs;

readonly class PaymentResponse
{
    public function __construct(
        public bool $successful,
        public string $transactionId,
        public string $gateway,
        public int $amount,
        public string $currency,
        public string $status,
        public array $rawResponse = [],
        public ?string $errorMessage = null,
    ) {
    }

    public static function success(
        string $transactionId,
        string $gateway,
        int $amount,
        string $currency,
        string $status,
        array $rawResponse = [],
    ): self {
        return new self(
            successful:    true,
            transactionId: $transactionId,
            gateway:       $gateway,
            amount:        $amount,
            currency:      $currency,
            status:        $status,
            rawResponse:   $rawResponse,
        );
    }

    public static function failure(
        string $gateway,
        string $errorMessage,
        array $rawResponse = [],
    ): self {
        return new self(
            successful:    false,
            transactionId: '',
            gateway:       $gateway,
            amount:        0,
            currency:      '',
            status:        'failed',
            rawResponse:   $rawResponse,
            errorMessage:  $errorMessage,
        );
    }

    public function toArray(): array
    {
        return [
            'successful'     => $this->successful,
            'transaction_id' => $this->transactionId,
            'gateway'        => $this->gateway,
            'amount'         => $this->amount,
            'currency'       => $this->currency,
            'status'         => $this->status,
            'error_message'  => $this->errorMessage,
        ];
    }
}
