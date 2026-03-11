<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use ZevPay\Laravel\Events\WebhookReceived;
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

class WebhookController extends Controller
{
    /**
     * Map of webhook event types to their Laravel event classes.
     */
    protected const EVENT_MAP = [
        'charge.success' => ChargeSuccess::class,
        'transfer.success' => TransferSuccess::class,
        'transfer.failed' => TransferFailed::class,
        'transfer.reversed' => TransferReversed::class,
        'invoice.created' => InvoiceCreated::class,
        'invoice.sent' => InvoiceSent::class,
        'invoice.payment_received' => InvoicePaymentReceived::class,
        'invoice.paid' => InvoicePaid::class,
        'invoice.overdue' => InvoiceOverdue::class,
        'invoice.cancelled' => InvoiceCancelled::class,
    ];

    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();
        $eventType = $payload['event'] ?? null;

        // Always dispatch the generic event
        event(new WebhookReceived($eventType ?? 'unknown', $payload));

        // Dispatch the specific event if mapped
        if ($eventType && isset(self::EVENT_MAP[$eventType])) {
            $eventClass = self::EVENT_MAP[$eventType];
            event(new $eventClass($payload));
        }

        return response()->json(['status' => 'ok']);
    }
}
