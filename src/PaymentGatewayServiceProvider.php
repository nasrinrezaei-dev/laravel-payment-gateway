<?php

namespace NasrinrezaeiDev\LaravelPaymentGateway;

use Illuminate\Support\ServiceProvider;
use NasrinrezaeiDev\LaravelPaymentGateway\Factories\PaymentGatewayFactory;

class PaymentGatewayServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/payment-gateway.php', 'payment-gateway');

        $this->app->singleton(PaymentGatewayFactory::class, function ($app) {
            return new PaymentGatewayFactory($app['config']['payment-gateway']);
        });

        $this->app->singleton('payment-gateway', function ($app) {
            return new PaymentManager(
                $app->make(PaymentGatewayFactory::class),
                $app['config']['payment-gateway']
            );
        });

        $this->app->alias('payment-gateway', PaymentManager::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/payment-gateway.php' => config_path('payment-gateway.php'),
            ], 'payment-gateway-config');
        }
    }
}
