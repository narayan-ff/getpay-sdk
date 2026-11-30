<?php

namespace Sanzgrapher\GetPay;

/**
 * Pure parser for GetPay's nested success redirect:
 * ?signature={laravelSignedQuery}?token={getpayToken}
 */
class SuccessRedirectParser
{
    /**
     * @return array{signature: string, token: string}|null
     */
    public function parse(string $signaturePayload): ?array
    {
        if ($signaturePayload === '') {
            return null;
        }

        $parts = explode('?token=', $signaturePayload, 2);

        if (count($parts) !== 2) {
            return null;
        }

        return [
            'signature' => $parts[0],
            'token' => urldecode($parts[1]),
        ];
    }
}
