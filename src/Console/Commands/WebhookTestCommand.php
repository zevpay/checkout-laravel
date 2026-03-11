<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class WebhookTestCommand extends Command
{
    protected $signature = 'zevpay:webhook-test
                            {event=charge.success : The webhook event type to simulate}';

    protected $description = 'Send a test webhook event to your local webhook endpoint';

    public function handle(): int
    {
        $webhookSecret = config('zevpay.webhook.secret');

        if (empty($webhookSecret)) {
            $this->error('ZEVPAY_WEBHOOK_SECRET is not set. Cannot sign test payload.');
            return Command::FAILURE;
        }

        $eventType = $this->argument('event');
        $payload = $this->buildTestPayload($eventType);
        $payloadJson = json_encode($payload);

        $signature = hash_hmac('sha256', $payloadJson, $webhookSecret);

        $webhookPath = config('zevpay.webhook.path', 'webhooks/zevpay');
        $url = url($webhookPath);

        $this->info("Sending test '{$eventType}' webhook to: {$url}");

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'x-zevpay-signature' => $signature,
            ])->withBody($payloadJson, 'application/json')->post($url);

            if ($response->successful()) {
                $this->info('Webhook delivered successfully. Status: ' . $response->status());
                return Command::SUCCESS;
            }

            $this->error('Webhook delivery failed. Status: ' . $response->status());
            $this->line($response->body());
            return Command::FAILURE;
        } catch (\Exception $e) {
            $this->error('Could not reach webhook endpoint: ' . $e->getMessage());
            $this->warn('Make sure your application is running (php artisan serve).');
            return Command::FAILURE;
        }
    }

    private function buildTestPayload(string $eventType): array
    {
        return [
            'event' => $eventType,
            'data' => [
                'id' => 'test_' . bin2hex(random_bytes(8)),
                'reference' => 'TEST-' . strtoupper(bin2hex(random_bytes(4))),
                'amount' => 500000,
                'currency' => 'NGN',
                'status' => 'success',
                'email' => 'test@example.com',
                'created_at' => now()->toIso8601String(),
            ],
        ];
    }
}
