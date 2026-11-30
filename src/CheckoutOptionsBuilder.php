<?php

namespace Sanzgrapher\GetPay;

/**
 * Builds the options array for `new GetPay(options)` (minus JS callbacks).
 *
 * @see https://getpay.global/web-integration/
 */
class CheckoutOptionsBuilder
{
    private ?string $clientRequestId = null;

    private ?float $price = null;

    private ?string $currency = null;

    private ?string $websiteDomain = null;

    private ?string $businessName = null;

    private ?string $imageUrl = null;

    private ?string $themeColor = null;

    private ?string $papInfo = null;

    private ?string $oprKey = null;

    private string $insKey = '';

    private ?string $baseUrl = null;

    private bool $allowBillingAddressFields = true;

    private ?string $successUrl = null;

    private ?string $failUrl = null;

    private ?string $orderInformationUi = null;

    /** @var array<string, mixed>|null */
    private ?array $userInfo = null;

    /** @var array<string, bool>|null */
    private ?array $prefill = null;

    /** @var array<string, bool>|null */
    private ?array $disableFields = null;

    public static function make(?GetPayConfig $config = null): self
    {
        $builder = new self;

        if ($config !== null) {
            $builder->papInfo = $config->papInfo;
            $builder->oprKey = $config->oprKey;
            $builder->insKey = $config->insKey;
            $builder->baseUrl = $config->baseUrl;
            $builder->businessName = $config->businessName;
            $builder->imageUrl = $config->imageUrl !== '' ? $config->imageUrl : null;
            $builder->currency = $config->currency;
            $builder->themeColor = $config->themeColor;
        }

        return $builder;
    }

    public function clientRequestId(?string $id): self
    {
        $this->clientRequestId = $id;

        return $this;
    }

    public function price(float $price): self
    {
        $this->price = $price;

        return $this;
    }

    public function currency(string $currency): self
    {
        $this->currency = $currency;

        return $this;
    }

    public function websiteDomain(string $domain): self
    {
        $this->websiteDomain = $domain;

        return $this;
    }

    public function businessName(string $name): self
    {
        $this->businessName = $name;

        return $this;
    }

    public function imageUrl(string $url): self
    {
        $this->imageUrl = $url;

        return $this;
    }

    public function themeColor(string $color): self
    {
        $this->themeColor = $color;

        return $this;
    }

    public function papInfo(string $papInfo): self
    {
        $this->papInfo = $papInfo;

        return $this;
    }

    public function oprKey(string $oprKey): self
    {
        $this->oprKey = $oprKey;

        return $this;
    }

    public function insKey(string $insKey): self
    {
        $this->insKey = $insKey;

        return $this;
    }

    public function baseUrl(?string $baseUrl): self
    {
        $this->baseUrl = $baseUrl;

        return $this;
    }

    public function allowBillingAddressFields(bool $allow): self
    {
        $this->allowBillingAddressFields = $allow;

        return $this;
    }

    public function callbackUrls(string $successUrl, string $failUrl): self
    {
        $this->successUrl = $successUrl;
        $this->failUrl = $failUrl;

        return $this;
    }

    public function orderInformationUi(?string $html): self
    {
        $this->orderInformationUi = $html;

        return $this;
    }

    /**
     * @param  array<string, mixed>  $userInfo
     */
    public function userInfo(array $userInfo): self
    {
        $this->userInfo = $userInfo;

        return $this;
    }

    /**
     * @param  array<string, bool>  $prefill
     */
    public function prefill(array $prefill): self
    {
        $this->prefill = $prefill;

        return $this;
    }

    /**
     * @param  array<string, bool>  $disableFields
     */
    public function disableFields(array $disableFields): self
    {
        $this->disableFields = $disableFields;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $options = [
            'papInfo' => $this->papInfo ?? '',
            'oprKey' => $this->oprKey ?? '',
            'insKey' => $this->insKey,
            'price' => $this->price ?? 0.0,
            'currency' => $this->currency ?? 'USD',
            'websiteDomain' => $this->websiteDomain ?? '',
            'businessName' => $this->businessName ?? '',
            'imageUrl' => $this->imageUrl ?? '',
            'allowBillingAddressFields' => $this->allowBillingAddressFields,
            'callbackUrl' => [
                'successUrl' => $this->successUrl ?? '',
                'failUrl' => $this->failUrl ?? '',
            ],
        ];

        // Docs: clientRequestId must be provided or omitted entirely — never empty string.
        if ($this->clientRequestId !== null && $this->clientRequestId !== '') {
            $options['clientRequestId'] = $this->clientRequestId;
        }

        if ($this->themeColor !== null && $this->themeColor !== '') {
            $options['themeColor'] = $this->themeColor;
        }

        if ($this->baseUrl !== null && $this->baseUrl !== '') {
            $options['baseUrl'] = $this->baseUrl;
        }

        if ($this->orderInformationUi !== null && $this->orderInformationUi !== '') {
            $options['orderInformationUI'] = $this->orderInformationUi;
        }

        if ($this->userInfo !== null) {
            $options['userInfo'] = $this->userInfo;
        }

        if ($this->prefill !== null) {
            $options['prefill'] = $this->prefill;
        }

        if ($this->disableFields !== null) {
            $options['disableFields'] = $this->disableFields;
        }

        return $options;
    }
}
