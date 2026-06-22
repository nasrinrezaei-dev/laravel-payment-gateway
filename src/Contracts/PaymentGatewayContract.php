<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Contracts;

use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentResponse;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundResponse;

interface PaymentGatewayContract
{
    /**
     * Charge a customer through the gateway.
     */
    public function charge(PaymentRequest $request): PaymentResponse;

    /**
     * Refund a previously captured payment.
     */
    public function refund(RefundRequest $request): RefundResponse;

    /**
     * Retrieve the current status of a transaction from the gateway.
     */
    public function getTransactionStatus(string $transactionId): string;

    /**
     * Verify a webhook payload's signature/authenticity.
     */
    public function verifyWebhookSignature(string $payload, string $signature): bool;

    /**
     * Unique identifier for this gateway (e.g. "stripe", "paypal").
     */
    public function getName(): string;
}
