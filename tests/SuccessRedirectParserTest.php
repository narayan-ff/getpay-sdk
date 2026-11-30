<?php

namespace Sanzgrapher\GetPay\Tests;

use PHPUnit\Framework\Attributes\Test;
use Sanzgrapher\GetPay\SuccessRedirectParser;

class SuccessRedirectParserTest extends TestCase
{
    #[Test]
    public function it_parses_nested_signature_and_token(): void
    {
        $payload = 'https://app.test/success?expires=1&signature=abc?token='.rawurlencode('base64TokenHere');

        $parsed = (new SuccessRedirectParser)->parse($payload);

        $this->assertNotNull($parsed);
        $this->assertSame('https://app.test/success?expires=1&signature=abc', $parsed['signature']);
        $this->assertSame('base64TokenHere', $parsed['token']);
    }

    #[Test]
    public function it_returns_null_for_empty_payload(): void
    {
        $this->assertNull((new SuccessRedirectParser)->parse(''));
    }

    #[Test]
    public function it_returns_null_when_token_segment_missing(): void
    {
        $this->assertNull((new SuccessRedirectParser)->parse('https://app.test/success?signature=only'));
    }
}
