<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

abstract class WebhookEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly array $payload,
    ) {}
}
