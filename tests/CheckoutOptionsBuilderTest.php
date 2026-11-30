<?php

namespace Sanzgrapher\GetPay\Tests;

use PHPUnit\Framework\Attributes\Test;
use Sanzgrapher\GetPay\CheckoutOptionsBuilder;
use Sanzgrapher\GetPay\GetPay;
use Sanzgrapher\GetPay\GetPayConfig;

class CheckoutOptionsBuilderTest extends TestCase
{
    #[Test]
    public function it_omits_empty_client_request_id(): void
    {
        $options = CheckoutOptionsBuilder::make()
            ->clientRequestId('')
            ->price(100.50)
            ->currency('USD')
            ->websiteDomain('https://example.com')
            ->businessName('Example Store')
            ->imageUrl('https://example.com/logo.png')
            ->callbackUrls('https://example.com/ok', 'https://example.com/fail')
            ->toArray();

        $this->assertArrayNotHasKey('clientRequestId', $options);
        $this->assertSame(100.50, $options['price']);
        $this->assertSame('USD', $options['currency']);
        $this->assertSame('https://example.com/ok', $options['callbackUrl']['successUrl']);
    }

    #[Test]
    public function it_includes_client_request_id_when_set(): void
    {
        $options = CheckoutOptionsBuilder::make()
            ->clientRequestId('CLIENT-1')
            ->price(55.45)
            ->currency('USD')
            ->websiteDomain('https://example.com')
            ->callbackUrls('https://example.com/ok', 'https://example.com/fail')
            ->toArray();

        $this->assertSame('CLIENT-1', $options['clientRequestId']);
    }

    #[Test]
    public function it_seeds_from_config(): void
    {
        $config = $this->app->make(GetPayConfig::class);

        $options = CheckoutOptionsBuilder::make($config)
            ->price(10.00)
            ->websiteDomain('https://store.example.com')
            ->callbackUrls('https://store.example.com/ok', 'https://store.example.com/fail')
            ->toArray();

        $this->assertSame('test-pap-info', $options['papInfo']);
        $this->assertSame('test-opr-key', $options['oprKey']);
        $this->assertSame('Example Store', $options['businessName']);
        $this->assertSame('https://api.getpay.test', $options['baseUrl']);
    }

    #[Test]
    public function frontend_config_excludes_merchant_status_url(): void
    {
        $frontend = $this->app->make(GetPay::class)->frontendConfig();

        $this->assertArrayHasKey('papInfo', $frontend);
        $this->assertArrayHasKey('oprKey', $frontend);
        $this->assertArrayHasKey('checkoutLibraryUrl', $frontend);
        $this->assertArrayHasKey('websiteDomain', $frontend);
        $this->assertArrayNotHasKey('merchantStatusApiUrl', $frontend);
        $this->assertArrayNotHasKey('merchant_status_api_url', $frontend);
    }
}
