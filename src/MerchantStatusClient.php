<?php

namespace Sanzgrapher\GetPay;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class MerchantStatusClient
{
    public function __construct(private GetPayConfig $config) {}

    /**
     * Resolve merchant clientRequestId / client reference from GetPay transaction id.
     */
    public function clientReference(string $transactionId): ?string
    {
        $transaction = $this->transaction($transactionId);

        return $transaction['clientId'] ?? null;
    }

    /**
     * Full merchant-status payload for a GetPay transaction id.
     *
     * @return array{clientId: string, status: ?string, remarks: ?string, amount: mixed, currency: ?string}|null
     */
    public function transaction(string $transactionId): ?array
    {
        $url = $this->config->merchantStatusApiUrl;
        $papInfo = $this->config->papInfo;

        if ($url === null || $papInfo === null) {
            return null;
        }

        try {
            $response = Http::acceptJson()->connectTimeout(3)->timeout(8)->post($url, [
                'id' => $transactionId,
                'papInfo' => $papInfo,
            ]);
        } catch (ConnectionException) {
            return null;
        }

        if ($response->failed()) {
            return null;
        }

        $data = $response->json('data');
        if (! is_array($data)) {
            return null;
        }

        $clientId = $data['clientId'] ?? null;
        if (! is_string($clientId) || $clientId === '') {
            return null;
        }

        return [
            'clientId' => $clientId,
            'status' => isset($data['status']) && is_string($data['status']) ? $data['status'] : null,
            'remarks' => isset($data['remarks']) && is_string($data['remarks']) ? $data['remarks'] : null,
            'amount' => $data['amount'] ?? null,
            'currency' => isset($data['currency']) && is_string($data['currency']) ? $data['currency'] : null,
        ];
    }
}
