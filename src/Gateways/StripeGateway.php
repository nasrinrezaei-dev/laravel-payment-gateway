<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Gateways;

use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentResponse;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundResponse;
use NasrinrezaeiDev\LaravelPaymentGateway\Exceptions\PaymentException;

class StripeGateway extends AbstractGateway
{
    protected function getBaseUri(): string
    {
        return 'https://api.stripe.com/v1/';
    }

    public function getName(): string
    {
        return 'stripe';
    }

    public function charge(PaymentRequest $request): PaymentResponse
    {
        try {
            $response = $this->request('POST', 'payment_intents', [
                'auth' => [$this->config['secret_key'], ''],
                'form_params' => [
                    'amount'              => $request->amount,
                    'currency'            => $request->currency,
                    'description'         => $request->description,
                    'payment_method'      => $request->paymentMethodToken,
                    'confirm'             => true,
                    'receipt_email'       => $request->customerEmail,
                    'metadata'            => $request->metadata,
                ],
                'headers' => array_filter([
                    'Idempotency-Key' => $request->idempotencyKey,
                ]),
            ]);

            if (isset($response['error'])) {
                return PaymentResponse::failure($this->getName(), $response['error']['message'], $response);
            }

            return PaymentResponse::success(
                transactionId: $response['id'],
                gateway:       $this->getName(),
                amount:        $response['amount'],
                currency:      $response['currency'],
                status:        $response['status'],
                rawResponse:   $response,
            );
        } catch (PaymentException $e) {
            return PaymentResponse::failure($this->getName(), $e->getMessage());
        }
    }

    public function refund(RefundRequest $request): RefundResponse
    {
        try {
            $response = $this->request('POST', 'refunds', [
                'auth' => [$this->config['secret_key'], ''],
                'form_params' => array_filter([
                    'payment_intent' => $request->transactionId,
                    'amount'         => $request->amount,
                    'reason'         => $request->reason,
                ]),
            ]);

            if (isset($response['error'])) {
                return RefundResponse::failure($request->transactionId, $response['error']['message'], $response);
            }

            return RefundResponse::success(
                refundId:      $response['id'],
                transactionId: $request->transactionId,
                amount:        $response['amount'],
                rawResponse:   $response,
            );
        } catch (PaymentException $e) {
            return RefundResponse::failure($request->transactionId, $e->getMessage());
        }
    }

    public function getTransactionStatus(string $transactionId): string
    {
        $response = $this->request('GET', "payment_intents/{$transactionId}", [
            'auth' => [$this->config['secret_key'], ''],
        ]);

        return $response['status'] ?? 'unknown';
    }

    public function verifyWebhookSignature(string $payload, string $signature): bool
    {
        $secret = $this->config['webhook_secret'] ?? '';

        $expected = hash_hmac('sha256', $payload, $secret);

        return hash_equals($expected, $signature);
    }
}
