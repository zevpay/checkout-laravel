<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Tests\Unit;

use ZevPay\Laravel\Tests\TestCase;
use ZevPay\ZevPay;

class ServiceProviderTest extends TestCase
{
    public function test_zevpay_is_registered_as_singleton(): void
    {
        $instance1 = $this->app->make(ZevPay::class);
        $instance2 = $this->app->make(ZevPay::class);

        $this->assertSame($instance1, $instance2);
    }

    public function test_zevpay_is_bound_by_alias(): void
    {
        $instance = $this->app->make('zevpay');

        $this->assertInstanceOf(ZevPay::class, $instance);
    }

    public function test_config_is_merged(): void
    {
        $this->assertEquals('sk_test_abc123', config('zevpay.secret_key'));
        $this->assertEquals('pk_test_abc123', config('zevpay.public_key'));
        $this->assertEquals('whsec_test123', config('zevpay.webhook.secret'));
    }

    public function test_zevpay_instance_has_resources(): void
    {
        $zevpay = $this->app->make(ZevPay::class);

        $this->assertNotNull($zevpay->checkout);
        $this->assertNotNull($zevpay->transfers);
        $this->assertNotNull($zevpay->invoices);
        $this->assertNotNull($zevpay->staticPayId);
        $this->assertNotNull($zevpay->dynamicPayId);
        $this->assertNotNull($zevpay->virtualAccounts);
        $this->assertNotNull($zevpay->wallet);
    }
}
