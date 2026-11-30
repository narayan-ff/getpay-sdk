<?php

namespace Sanzgrapher\GetPay\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use Sanzgrapher\GetPay\GetPayServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [GetPayServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('getpay', [
            'opr_key' => 'test-opr-key',
            'pap_info' => 'test-pap-info',
            'ins_key' => '',
            'merchant_status_api_url' => 'https://getpay.test/v1/secure-merchant/transactions/merchant-status',
            'checkout_library_url' => 'https://cdn.getpay.test/checkout.js',
            'base_url' => 'https://api.getpay.test',
            'business_name' => 'Example Store',
            'currency' => 'USD',
            'theme_color' => '#5662FF',
            'image_url' => 'https://example.com/logo.png',
        ]);
    }
}
