<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Tests\Unit;

use ZevPay\Laravel\Events\ChargeSuccess;
use ZevPay\Laravel\Events\TransferSuccess;
use ZevPay\Laravel\Events\TransferFailed;
use ZevPay\Laravel\Events\TransferReversed;
use ZevPay\Laravel\Events\InvoiceCreated;
use ZevPay\Laravel\Events\InvoiceSent;
use ZevPay\Laravel\Events\InvoicePaymentReceived;
use ZevPay\Laravel\Events\InvoicePaid;
use ZevPay\Laravel\Events\InvoiceOverdue;
use ZevPay\Laravel\Events\InvoiceCancelled;
use ZevPay\Laravel\Events\WebhookEvent;
use ZevPay\Laravel\Events\WebhookReceived;
use ZevPay\Laravel\Tests\TestCase;

class EventTest extends TestCase
{
    public function test_webhook_received_stores_event_type_and_payload(): void
    {
        $event = new WebhookReceived('charge.success', ['data' => ['id' => '123']]);

        $this->assertEquals('charge.success', $event->eventType);
        $this->assertEquals(['data' => ['id' => '123']], $event->payload);
    }

    public function test_charge_success_extends_webhook_event(): void
    {
        $event = new ChargeSuccess(['data' => ['amount' => 500000]]);

        $this->assertInstanceOf(WebhookEvent::class, $event);
        $this->assertEquals(['data' => ['amount' => 500000]], $event->payload);
    }

    public function test_all_event_classes_extend_webhook_event(): void
    {
        $classes = [
            ChargeSuccess::class,
            TransferSuccess::class,
            TransferFailed::class,
            TransferReversed::class,
            InvoiceCreated::class,
            InvoiceSent::class,
            InvoicePaymentReceived::class,
            InvoicePaid::class,
            InvoiceOverdue::class,
            InvoiceCancelled::class,
        ];

        foreach ($classes as $class) {
            $event = new $class(['test' => true]);
            $this->assertInstanceOf(WebhookEvent::class, $event, "{$class} does not extend WebhookEvent");
            $this->assertEquals(['test' => true], $event->payload);
        }
    }
}
