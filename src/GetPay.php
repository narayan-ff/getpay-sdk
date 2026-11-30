<?php

namespace Sanzgrapher\GetPay;

class GetPay
{
    public function __construct(private GetPayConfig $config) {}

    public function config(): GetPayConfig
    {
        return $this->config;
    }

    /**
     * Public keys/URLs safe to share with the browser for `new GetPay(options)`.
     * Does not include merchant-status API URL (server-only).
     *
     * @return array{
     *     papInfo: string,
     *     oprKey: string,
     *     insKey: string,
     *     checkoutLibraryUrl: string,
     *     baseUrl: string,
     *     businessName: string,
     *     imageUrl: string,
     *     currency: string,
     *     themeColor: string,
     *     websiteDomain: string
     * }
     */
    public function frontendConfig(): array
    {
        return [
            'papInfo' => $this->config->papInfo ?? '',
            'oprKey' => $this->config->oprKey ?? '',
            'insKey' => $this->config->insKey,
            'checkoutLibraryUrl' => $this->config->checkoutLibraryUrl ?? '',
            'baseUrl' => $this->config->baseUrl ?? '',
            'businessName' => $this->config->businessName ?? '',
            'imageUrl' => $this->config->imageUrl,
            'currency' => $this->config->currency,
            'themeColor' => $this->config->themeColor,
            'websiteDomain' => rtrim($this->config->websiteDomain ?? '', '/'),
        ];
    }
}
