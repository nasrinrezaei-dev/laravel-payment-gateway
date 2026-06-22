<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Gateways;

use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\PaymentResponse;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundRequest;
use NasrinrezaeiDev\LaravelPaymentGateway\DTOs\RefundResponse;
use NasrinrezaeiDev\LaravelPaymentGateway\Exceptions\PaymentException;

class PayPalGateway extends AbstractGateway
{
    protected function getBaseUri(): string
    {
        return $this->config['sandbox'] ?? true
            ? 'https://api-m.sandbox.paypal.com/'
            : 'https://api-m.paypal.com/';
    }

    public function getName(): string
    {
        return 'paypal';
    }

    protected function getAccessToken(): string
    {
        $response = $this->request('POST', 'v1/oauth2/token', [
            'auth' => [$this->config['client_id'], $this->config['client_secret']],
            'form_params' => [
                'grant_type' => 'client_credentials',
            ],
        ]);

        return $response['access_token'] ?? throw PaymentException::gatewayError($this->getName(), 'Unable to obtain access token.');
    }

    public function charge(PaymentRequest $request): PaymentResponse
    {
        try {
            $token = $this->getAccessToken();

            $response = $this->request('POST', 'v2/checkout/orders', [
                'headers' => [
                    'Authorization' => "Bearer {$token}",
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [
                        [
                            'amount' => [
                                'currency_code' => strtoupper($request->currency),
                                'value'         => number_format($request->amount / 100, 2, '.', ''),
                            ],
                            'description' => $request->description,
                        ],
                    ],
                ],
            ]);

            if (isset($response['error']) || ($response['name'] ?? null) === 'INVALID_REQUEST') {
                return PaymentResponse::failure($this->getName(), $response['message'] ?? 'Unknown PayPal error', $response);
            }

            return PaymentResponse::success(
                transactionId: $response['id'],
                gateway:       $this->getName(),
                amount:        $request->amount,
                currency:      $request->currency,
                status:        $response['status'] ?? 'CREATED',
                rawResponse:   $response,
            );
        } catch (PaymentException $e) {
            return PaymentResponse::failure($this->getName(), $e->getMessage());
        }
    }

    public function refund(RefundRequest $request): RefundResponse
    {
        try {
            $token = $this->getAccessToken();

            $response = $this->request('POST', "v2/payments/captures/{$request->transactionId}/refund", [
                'headers' => [
                    'Authorization' => "Bearer {$token}",
                    'Content-Type'  => 'application/json',
                ],
                'json' => array_filter([
                    'amount' => $request->amount ? [
                        'value'         => number_format($request->amount / 100, 2, '.', ''),
                        'currency_code' => 'USD',
                    ] : null,
                    'note_to_payer' => $request->reason,
                ]),
            ]);

            if (isset($response['error'])) {
                return RefundResponse::failure($request->transactionId, $response['message'] ?? 'Refund failed', $response);
            }

            return RefundResponse::success(
                refundId:      $response['id'],
                transactionId: $request->transactionId,
                amount:        $request->amount ?? 0,
                rawResponse:   $response,
            );
        } catch (PaymentException $e) {
            return RefundResponse::failure($request->transactionId, $e->getMessage());
        }
    }

    public function getTransactionStatus(string $transactionId): string
    {
        $token = $this->getAccessToken();

        $response = $this->request('GET', "v2/checkout/orders/{$transactionId}", [
            'headers' => ['Authorization' => "Bearer {$token}"],
        ]);

        return $response['status'] ?? 'unknown';
    }

    public function verifyWebhookSignature(string $payload, string $signature): bool
    {
        $secret = $this->config['webhook_id'] ?? '';

        $expected = hash_hmac('sha256', $payload, $secret);

        return hash_equals($expected, $signature);
    }
}
