<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Tests\Unit;

use ZevPay\Laravel\Facades\ZevPay;
use ZevPay\Laravel\Tests\TestCase;
use ZevPay\Resources\Checkout;
use ZevPay\Resources\Transfers;
use ZevPay\Resources\Invoices;

class FacadeTest extends TestCase
{
    public function test_facade_resolves_zevpay_instance(): void
    {
        $this->assertInstanceOf(\ZevPay\ZevPay::class, ZevPay::getFacadeRoot());
    }

    public function test_facade_provides_checkout_resource(): void
    {
        $this->assertInstanceOf(Checkout::class, ZevPay::checkout());
    }

    public function test_facade_provides_transfers_resource(): void
    {
        $this->assertInstanceOf(Transfers::class, ZevPay::transfers());
    }

    public function test_facade_provides_invoices_resource(): void
    {
        $this->assertInstanceOf(Invoices::class, ZevPay::invoices());
    }
}
