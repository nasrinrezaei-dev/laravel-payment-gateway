<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway\Gateways;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use NasrinrezaeiDev\LaravelPaymentGateway\Contracts\PaymentGatewayContract;
use NasrinrezaeiDev\LaravelPaymentGateway\Exceptions\PaymentException;

abstract class AbstractGateway implements PaymentGatewayContract
{
    protected Client $httpClient;

    public function __construct(protected array $config)
    {
        $this->httpClient = new Client([
            'base_uri' => $this->getBaseUri(),
            'timeout'  => $config['timeout'] ?? 30,
        ]);
    }

    /**
     * Base URI for the gateway's API.
     */
    abstract protected function getBaseUri(): string;

    /**
     * Perform an HTTP request and return the decoded JSON response.
     *
     * @throws PaymentException
     */
    protected function request(string $method, string $uri, array $options = []): array
    {
        try {
            $response = $this->httpClient->request($method, $uri, $options);

            return json_decode((string) $response->getBody(), true) ?? [];
        } catch (GuzzleException $e) {
            throw PaymentException::gatewayError($this->getName(), $e->getMessage());
        }
    }
}
