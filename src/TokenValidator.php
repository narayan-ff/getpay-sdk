<?php

namespace Sanzgrapher\GetPay;

class TokenValidator
{
    public function __construct(private GetPayConfig $config) {}

    /**
     * Decode GetPay return token and verify oprSecret HMAC.
     * Returns transaction id on success, null on failure.
     */
    public function transactionId(string $token): ?string
    {
        $decoded = base64_decode($token, true);

        if ($decoded === false) {
            return null;
        }

        $payload = json_decode($decoded, true);

        if (! is_array($payload)) {
            return null;
        }

        $transactionId = $payload['id'] ?? null;
        $receivedSecret = $payload['oprSecret'] ?? null;
        $oprKey = $this->config->oprKey;

        if (
            ! is_string($transactionId)
            || $transactionId === ''
            || ! is_string($receivedSecret)
            || $receivedSecret === ''
            || $oprKey === null
            || $oprKey === ''
        ) {
            return null;
        }

        $expectedSecret = base64_encode(hash('sha256', $oprKey.$transactionId, true));

        if (! hash_equals($expectedSecret, $receivedSecret)) {
            return null;
        }

        return $transactionId;
    }
}
