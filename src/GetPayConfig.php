<?php

namespace Sanzgrapher\GetPay;

readonly class GetPayConfig
{
    public function __construct(
        public ?string $oprKey,
        public ?string $papInfo,
        public string $insKey,
        public ?string $merchantStatusApiUrl,
        public ?string $checkoutLibraryUrl,
        public ?string $baseUrl,
        public ?string $businessName,
        public string $currency,
        public string $themeColor,
        public string $imageUrl,
        public ?string $websiteDomain,
    ) {}

    /**
     * @param  array<string, mixed>  $config
     */
    public static function fromArray(array $config): self
    {
        return new self(
            oprKey: self::nullableString($config['opr_key'] ?? null),
            papInfo: self::nullableString($config['pap_info'] ?? null),
            insKey: (string) ($config['ins_key'] ?? ''),
            merchantStatusApiUrl: self::nullableString($config['merchant_status_api_url'] ?? null),
            checkoutLibraryUrl: self::nullableString($config['checkout_library_url'] ?? null),
            baseUrl: self::nullableString($config['base_url'] ?? null),
            businessName: self::nullableString($config['business_name'] ?? null),
            currency: (string) ($config['currency'] ?? 'USD'),
            themeColor: (string) ($config['theme_color'] ?? '#5662FF'),
            imageUrl: (string) ($config['image_url'] ?? ''),
            websiteDomain: self::nullableString($config['website_domain'] ?? null),
        );
    }

    private static function nullableString(mixed $value): ?string
    {
        if (! is_string($value) || $value === '') {
            return null;
        }

        return $value;
    }
}
