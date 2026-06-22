<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Gateways;

use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentResponse;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundResponse;
use NasrinrezaeiDev\LaravelPaymentGateway\Exceptions\PaymentException;

class RazorpayGateway extends AbstractGateway
{
    protected function getBaseUri(): string
    {
        return 'https://api.razorpay.com/v1/';
    }

    public function getName(): string
    {
        return 'razorpay';
    }

    public function charge(PaymentRequest $request): PaymentResponse
    {
        try {
            $response = $this->request('POST', 'orders', [
                'auth' => [$this->config['key_id'], $this->config['key_secret']],
                'json' => [
                    'amount'   => $request->amount,
                    'currency' => strtoupper($request->currency),
                    'receipt'  => $request->idempotencyKey ?? uniqid('rcpt_'),
                    'notes'    => $request->metadata,
                ],
            ]);

            if (isset($response['error'])) {
                return PaymentResponse::failure($this->getName(), $response['error']['description'], $response);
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
            $response = $this->request('POST', "payments/{$request->transactionId}/refund", [
                'auth' => [$this->config['key_id'], $this->config['key_secret']],
                'json' => array_filter([
                    'amount' => $request->amount,
                    'notes'  => $request->reason ? ['reason' => $request->reason] : null,
                ]),
            ]);

            if (isset($response['error'])) {
                return RefundResponse::failure($request->transactionId, $response['error']['description'], $response);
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
        $response = $this->request('GET', "payments/{$transactionId}", [
            'auth' => [$this->config['key_id'], $this->config['key_secret']],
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
