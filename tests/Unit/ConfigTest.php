<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Tests\Unit;

use ZevPay\Laravel\Tests\TestCase;

class ConfigTest extends TestCase
{
    public function test_config_has_required_keys(): void
    {
        $config = config('zevpay');

        $this->assertArrayHasKey('secret_key', $config);
        $this->assertArrayHasKey('public_key', $config);
        $this->assertArrayHasKey('webhook', $config);
        $this->assertArrayHasKey('options', $config);
    }

    public function test_webhook_config_has_secret_and_path(): void
    {
        $this->assertNotNull(config('zevpay.webhook.secret'));
        $this->assertEquals('webhooks/zevpay', config('zevpay.webhook.path'));
    }

    public function test_default_options(): void
    {
        $this->assertEquals('https://api.zevpaycheckout.com', config('zevpay.options.base_url'));
        $this->assertEquals(30, config('zevpay.options.timeout'));
        $this->assertEquals(2, config('zevpay.options.max_retries'));
    }
}
