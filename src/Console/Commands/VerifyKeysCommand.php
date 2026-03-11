<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Console\Commands;

use Illuminate\Console\Command;
use ZevPay\ZevPay;

class VerifyKeysCommand extends Command
{
    protected $signature = 'zevpay:verify-keys';

    protected $description = 'Verify that your ZevPay API keys are configured and valid';

    public function handle(): int
    {
        $secretKey = config('zevpay.secret_key');
        $publicKey = config('zevpay.public_key');
        $webhookSecret = config('zevpay.webhook.secret');

        $hasErrors = false;

        // Check secret key
        if (empty($secretKey)) {
            $this->error('ZEVPAY_SECRET_KEY is not set.');
            $hasErrors = true;
        } elseif (! str_starts_with($secretKey, 'sk_')) {
            $this->error("ZEVPAY_SECRET_KEY has invalid format. Expected 'sk_live_*' or 'sk_test_*'.");
            $hasErrors = true;
        } else {
            $mode = str_starts_with($secretKey, 'sk_test_') ? 'test' : 'live';
            $this->info("Secret key: configured ({$mode} mode)");
        }

        // Check public key
        if (empty($publicKey)) {
            $this->warn('ZEVPAY_PUBLIC_KEY is not set (optional, only needed for frontend).');
        } elseif (! str_starts_with($publicKey, 'pk_')) {
            $this->error("ZEVPAY_PUBLIC_KEY has invalid format. Expected 'pk_live_*' or 'pk_test_*'.");
            $hasErrors = true;
        } else {
            $mode = str_starts_with($publicKey, 'pk_test_') ? 'test' : 'live';
            $this->info("Public key: configured ({$mode} mode)");
        }

        // Check webhook secret
        if (empty($webhookSecret)) {
            $this->warn('ZEVPAY_WEBHOOK_SECRET is not set. Webhook signature verification will fail.');
        } else {
            $this->info('Webhook secret: configured');
        }

        // Test API connectivity
        if (! empty($secretKey) && str_starts_with($secretKey, 'sk_')) {
            $this->newLine();
            $this->info('Testing API connectivity...');

            try {
                $zevpay = app(ZevPay::class);
                $zevpay->transfers->getBalance();
                $this->info('API connection: OK');
            } catch (\Exception $e) {
                $this->error('API connection failed: ' . $e->getMessage());
                $hasErrors = true;
            }
        }

        $this->newLine();

        if ($hasErrors) {
            $this->error('Some checks failed. Please review your .env configuration.');
            return Command::FAILURE;
        }

        $this->info('All checks passed!');
        return Command::SUCCESS;
    }
}
