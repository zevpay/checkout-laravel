<?php

use Illuminate\Support\Facades\Route;
use ZevPay\Laravel\Http\Controllers\WebhookController;
use ZevPay\Laravel\Http\Middleware\VerifyWebhookSignature;

Route::post(
    config('zevpay.webhook.path', 'webhooks/zevpay'),
    [WebhookController::class, 'handle']
)
    ->middleware(VerifyWebhookSignature::class)
    ->name('zevpay.webhook');
