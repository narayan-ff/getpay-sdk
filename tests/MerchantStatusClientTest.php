<?php

namespace Sanzgrapher\GetPay\Tests;

use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Sanzgrapher\GetPay\GetPayConfig;
use Sanzgrapher\GetPay\MerchantStatusClient;

class MerchantStatusClientTest extends TestCase
{
    #[Test]
    public function it_resolves_client_reference_from_merchant_status(): void
    {
        Http::fake([
            'https://getpay.test/*' => Http::response([
                'data' => [
                    'clientId' => 'booking-1-user-2-uuid',
                    'status' => 'FAILED',
                    'remarks' => 'Declined - invalid data',
                    'amount' => 625,
                    'currency' => 'USD',
                ],
            ], 200),
        ]);

        $client = $this->app->make(MerchantStatusClient::class);
        $this->assertSame('booking-1-user-2-uuid', $client->clientReference('txn-99'));

        $txn = $client->transaction('txn-99');
        $this->assertSame('FAILED', $txn['status']);
        $this->assertSame('Declined - invalid data', $txn['remarks']);

        Http::assertSent(function ($request) {
            return $request['id'] === 'txn-99'
                && $request['papInfo'] === 'test-pap-info';
        });
    }

    #[Test]
    public function it_returns_null_on_failed_http(): void
    {
        Http::fake([
            'https://getpay.test/*' => Http::response([], 500),
        ]);

        $this->assertNull(
            $this->app->make(MerchantStatusClient::class)->clientReference('txn-99')
        );
    }

    #[Test]
    public function it_returns_null_when_url_or_pap_info_missing(): void
    {
        $config = GetPayConfig::fromArray([
            'opr_key' => 'k',
            'pap_info' => '',
            'ins_key' => '',
            'merchant_status_api_url' => '',
            'checkout_library_url' => '',
            'base_url' => '',
            'business_name' => 'Test',
            'currency' => 'USD',
            'theme_color' => '#000',
            'image_url' => '',
        ]);

        $this->assertNull((new MerchantStatusClient($config))->clientReference('txn-1'));
    }
}
