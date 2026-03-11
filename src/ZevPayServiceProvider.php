<?php

declare(strict_types=1);

namespace ZevPay\Laravel;

use Illuminate\Support\ServiceProvider;
use ZevPay\ZevPay;

class ZevPayServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/zevpay.php', 'zevpay');

        $this->app->singleton(ZevPay::class, function ($app) {
            $config = $app['config']['zevpay'];

            return new ZevPay(
                $config['secret_key'] ?? '',
                $config['options'] ?? []
            );
        });

        $this->app->alias(ZevPay::class, 'zevpay');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/zevpay.php' => config_path('zevpay.php'),
            ], 'zevpay-config');

            $this->commands([
                Console\Commands\VerifyKeysCommand::class,
                Console\Commands\WebhookTestCommand::class,
            ]);
        }

        $this->loadRoutesFrom(__DIR__ . '/../routes/webhooks.php');
    }
}
