<?php

namespace Sanzgrapher\GetPay\Tests;

use PHPUnit\Framework\Attributes\Test;
use Sanzgrapher\GetPay\GetPayConfig;
use Sanzgrapher\GetPay\TokenValidator;

class TokenValidatorTest extends TestCase
{
    #[Test]
    public function it_returns_transaction_id_when_hmac_is_valid(): void
    {
        $oprKey = 'test-opr-key';
        $transactionId = 'txn-abc-123';
        $oprSecret = base64_encode(hash('sha256', $oprKey.$transactionId, true));
        $token = base64_encode(json_encode([
            'id' => $transactionId,
            'oprSecret' => $oprSecret,
        ]));

        $result = $this->app->make(TokenValidator::class)->transactionId($token);

        $this->assertSame($transactionId, $result);
    }

    #[Test]
    public function it_returns_null_for_invalid_base64(): void
    {
        $result = $this->app->make(TokenValidator::class)->transactionId('!!!not-base64!!!');

        $this->assertNull($result);
    }

    #[Test]
    public function it_returns_null_for_bad_secret(): void
    {
        $token = base64_encode(json_encode([
            'id' => 'txn-1',
            'oprSecret' => 'wrong-secret',
        ]));

        $result = $this->app->make(TokenValidator::class)->transactionId($token);

        $this->assertNull($result);
    }

    #[Test]
    public function it_returns_null_when_opr_key_is_empty(): void
    {
        $config = GetPayConfig::fromArray([
            'opr_key' => '',
            'pap_info' => 'pap',
            'ins_key' => '',
            'merchant_status_api_url' => 'https://example.com',
            'checkout_library_url' => '',
            'base_url' => '',
            'business_name' => 'Test',
            'currency' => 'USD',
            'theme_color' => '#000',
            'image_url' => '',
        ]);

        $token = base64_encode(json_encode([
            'id' => 'txn-1',
            'oprSecret' => base64_encode(hash('sha256', 'x', true)),
        ]));

        $this->assertNull((new TokenValidator($config))->transactionId($token));
    }
}
