<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Gateway
    |--------------------------------------------------------------------------
    |
    | The gateway to use when none is explicitly specified.
    | Supported: "stripe", "paypal", "razorpay"
    |
    */
    'default' => env('PAYMENT_DEFAULT_GATEWAY', 'stripe'),

    /*
    |--------------------------------------------------------------------------
    | Gateway Configurations
    |--------------------------------------------------------------------------
    */
    'gateways' => [

        'stripe' => [
            'secret_key'     => env('STRIPE_SECRET_KEY'),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
            'timeout'        => 30,
        ],

        'paypal' => [
            'client_id'      => env('PAYPAL_CLIENT_ID'),
            'client_secret'  => env('PAYPAL_CLIENT_SECRET'),
            'webhook_id'     => env('PAYPAL_WEBHOOK_ID'),
            'sandbox'        => env('PAYPAL_SANDBOX', true),
            'timeout'        => 30,
        ],

        'razorpay' => [
            'key_id'         => env('RAZORPAY_KEY_ID'),
            'key_secret'     => env('RAZORPAY_KEY_SECRET'),
            'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
            'timeout'        => 30,
        ],

    ],
];
