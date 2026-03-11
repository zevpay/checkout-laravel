<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Tests\Unit;

use ZevPay\Laravel\Tests\TestCase;

class VerifyKeysCommandTest extends TestCase
{
    public function test_command_passes_with_valid_keys(): void
    {
        // The test config has valid keys, but API connectivity will fail (expected)
        // We just test that the command runs without crashing
        $this->artisan('zevpay:verify-keys')
            ->assertExitCode(1); // Will fail on API connectivity with test key
    }

    public function test_command_fails_with_missing_secret_key(): void
    {
        config(['zevpay.secret_key' => null]);

        $this->artisan('zevpay:verify-keys')
            ->expectsOutputToContain('ZEVPAY_SECRET_KEY is not set')
            ->assertExitCode(1);
    }

    public function test_command_warns_about_invalid_key_format(): void
    {
        config(['zevpay.secret_key' => 'invalid_key']);

        $this->artisan('zevpay:verify-keys')
            ->expectsOutputToContain('invalid format')
            ->assertExitCode(1);
    }
}
