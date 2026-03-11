<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use ZevPay\Webhook;

class VerifyWebhookSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = config('zevpay.webhook.secret');

        if (empty($secret)) {
            abort(500, 'ZevPay webhook secret is not configured.');
        }

        $signature = $request->header('x-zevpay-signature', '');
        $payload = $request->getContent();

        if (empty($signature) || ! Webhook::verify($payload, $signature, $secret)) {
            abort(403, 'Invalid webhook signature.');
        }

        return $next($request);
    }
}
