<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Tests;

use Orchestra\Testbench\TestCase as OrchestraTestCase;
use ZevPay\Laravel\ZevPayServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            ZevPayServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'ZevPay' => \ZevPay\Laravel\Facades\ZevPay::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('zevpay.secret_key', 'sk_test_abc123');
        $app['config']->set('zevpay.public_key', 'pk_test_abc123');
        $app['config']->set('zevpay.webhook.secret', 'whsec_test123');
        $app['config']->set('zevpay.webhook.path', 'webhooks/zevpay');
    }
}
