<?php

declare(strict_types=1);

namespace ZevPay\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use ZevPay\Resources\Checkout;
use ZevPay\Resources\DynamicPayId;
use ZevPay\Resources\Invoices;
use ZevPay\Resources\StaticPayId;
use ZevPay\Resources\Transfers;
use ZevPay\Resources\VirtualAccounts;
use ZevPay\Resources\Wallet;

/**
 * @method static Checkout checkout()
 * @method static Transfers transfers()
 * @method static Invoices invoices()
 * @method static StaticPayId staticPayId()
 * @method static DynamicPayId dynamicPayId()
 * @method static VirtualAccounts virtualAccounts()
 * @method static Wallet wallet()
 *
 * @see \ZevPay\ZevPay
 */
class ZevPay extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \ZevPay\ZevPay::class;
    }

    /**
     * Allow static access to resource properties as methods.
     *
     * e.g. ZevPay::checkout() returns $zevpay->checkout
     *
     * @param string $method
     * @param array<mixed> $args
     */
    public static function __callStatic($method, $args): mixed
    {
        $instance = static::getFacadeRoot();

        if (property_exists($instance, $method) && empty($args)) {
            return $instance->{$method};
        }

        return parent::__callStatic($method, $args);
    }
}
