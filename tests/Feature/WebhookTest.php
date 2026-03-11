<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Tests\Feature;

use Illuminate\Support\Facades\Event;
use ZevPay\Laravel\Events\ChargeSuccess;
use ZevPay\Laravel\Events\TransferSuccess;
use ZevPay\Laravel\Events\InvoicePaid;
use ZevPay\Laravel\Events\WebhookReceived;
use ZevPay\Laravel\Tests\TestCase;

class WebhookTest extends TestCase
{
    private function signPayload(string $payload): string
    {
        return hash_hmac('sha256', $payload, config('zevpay.webhook.secret'));
    }

    public function test_webhook_with_valid_signature_returns_ok(): void
    {
        Event::fake();

        $payload = json_encode([
            'event' => 'charge.success',
            'data' => ['reference' => 'REF-001', 'amount' => 500000],
        ]);

        $response = $this->postJson(
            route('zevpay.webhook'),
            json_decode($payload, true),
            [
                'x-zevpay-signature' => $this->signPayload($payload),
                'Content-Type' => 'application/json',
            ]
        );

        $response->assertOk();
        $response->assertJson(['status' => 'ok']);
    }

    public function test_webhook_with_invalid_signature_returns_403(): void
    {
        $payload = json_encode([
            'event' => 'charge.success',
            'data' => ['reference' => 'REF-001'],
        ]);

        $response = $this->postJson(
            route('zevpay.webhook'),
            json_decode($payload, true),
            [
                'x-zevpay-signature' => 'invalid_signature',
                'Content-Type' => 'application/json',
            ]
        );

        $response->assertForbidden();
    }

    public function test_webhook_without_signature_returns_403(): void
    {
        $response = $this->postJson(
            route('zevpay.webhook'),
            ['event' => 'charge.success', 'data' => []],
        );

        $response->assertForbidden();
    }

    public function test_charge_success_dispatches_specific_event(): void
    {
        Event::fake();

        $payload = json_encode([
            'event' => 'charge.success',
            'data' => ['reference' => 'REF-001', 'amount' => 500000],
        ]);

        $this->postJson(
            route('zevpay.webhook'),
            json_decode($payload, true),
            ['x-zevpay-signature' => $this->signPayload($payload)],
        );

        Event::assertDispatched(ChargeSuccess::class, function ($event) {
            return $event->payload['data']['reference'] === 'REF-001';
        });
    }

    public function test_transfer_success_dispatches_specific_event(): void
    {
        Event::fake();

        $payload = json_encode([
            'event' => 'transfer.success',
            'data' => ['reference' => 'TRF-001', 'amount' => 100000],
        ]);

        $this->postJson(
            route('zevpay.webhook'),
            json_decode($payload, true),
            ['x-zevpay-signature' => $this->signPayload($payload)],
        );

        Event::assertDispatched(TransferSuccess::class);
    }

    public function test_invoice_paid_dispatches_specific_event(): void
    {
        Event::fake();

        $payload = json_encode([
            'event' => 'invoice.paid',
            'data' => ['id' => 'inv_123', 'amount' => 1000000],
        ]);

        $this->postJson(
            route('zevpay.webhook'),
            json_decode($payload, true),
            ['x-zevpay-signature' => $this->signPayload($payload)],
        );

        Event::assertDispatched(InvoicePaid::class);
    }

    public function test_generic_webhook_received_always_dispatched(): void
    {
        Event::fake();

        $payload = json_encode([
            'event' => 'charge.success',
            'data' => ['reference' => 'REF-002'],
        ]);

        $this->postJson(
            route('zevpay.webhook'),
            json_decode($payload, true),
            ['x-zevpay-signature' => $this->signPayload($payload)],
        );

        Event::assertDispatched(WebhookReceived::class, function ($event) {
            return $event->eventType === 'charge.success';
        });
    }

    public function test_unknown_event_dispatches_only_generic(): void
    {
        Event::fake();

        $payload = json_encode([
            'event' => 'unknown.event',
            'data' => ['id' => 'test'],
        ]);

        $this->postJson(
            route('zevpay.webhook'),
            json_decode($payload, true),
            ['x-zevpay-signature' => $this->signPayload($payload)],
        );

        Event::assertDispatched(WebhookReceived::class, function ($event) {
            return $event->eventType === 'unknown.event';
        });

        Event::assertNotDispatched(ChargeSuccess::class);
        Event::assertNotDispatched(TransferSuccess::class);
        Event::assertNotDispatched(InvoicePaid::class);
    }
}
