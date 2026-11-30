<?php

namespace Sanzgrapher\GetPay\Facades;

use Illuminate\Support\Facades\Facade;
use Sanzgrapher\GetPay\GetPay as GetPayManager;
use Sanzgrapher\GetPay\GetPayConfig;

/**
 * @method static GetPayConfig config()
 * @method static array{papInfo: string, oprKey: string, insKey: string, checkoutLibraryUrl: string, baseUrl: string, businessName: string, imageUrl: string, currency: string, themeColor: string} frontendConfig()
 *
 * @see GetPayManager
 */
class GetPay extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GetPayManager::class;
    }
}
