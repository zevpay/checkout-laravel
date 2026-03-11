<?php

return [

    /*
    |--------------------------------------------------------------------------
    | API Keys
    |--------------------------------------------------------------------------
    |
    | Your ZevPay API keys from https://dashboard.zevpaycheckout.com.
    | Use test keys (sk_test_*, pk_test_*) for development and live keys
    | (sk_live_*, pk_live_*) for production.
    |
    */

    'secret_key' => env('ZEVPAY_SECRET_KEY'),

    'public_key' => env('ZEVPAY_PUBLIC_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Webhook
    |--------------------------------------------------------------------------
    |
    | Configure webhook signature verification. The secret is used to verify
    | that incoming webhooks are genuinely from ZevPay.
    |
    */

    'webhook' => [
        'secret' => env('ZEVPAY_WEBHOOK_SECRET'),
        'path' => env('ZEVPAY_WEBHOOK_PATH', 'webhooks/zevpay'),
    ],

    /*
    |--------------------------------------------------------------------------
    | SDK Options
    |--------------------------------------------------------------------------
    |
    | Advanced configuration passed to the underlying ZevPay PHP SDK.
    |
    */

    'options' => [
        'base_url' => env('ZEVPAY_BASE_URL', 'https://api.zevpaycheckout.com'),
        'timeout' => (int) env('ZEVPAY_TIMEOUT', 30),
        'max_retries' => (int) env('ZEVPAY_MAX_RETRIES', 2),
    ],

];
