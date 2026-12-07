<?php

namespace Sanzgrapher\GetPay;

final class MinorUnits
{
    /**
     * Currencies that do not use fractional minor units.
     *
     * @var list<string>
     */
    private const ZERO_DECIMAL = [
        'BIF', 'CLP', 'DJF', 'GNF', 'JPY', 'KMF', 'KRW', 'MGA', 'PYG', 'RWF', 'UGX', 'VND', 'VUV', 'XAF', 'XOF', 'XPF',
    ];

    public static function toMajor(int $minor, string $currency): float
    {
        return in_array(strtoupper($currency), self::ZERO_DECIMAL, true) ? $minor : $minor / 100;
    }

    /**
     * Convert a major-unit integer amount (e.g. dollars) to minor units (e.g. cents).
     */
    public static function fromMajor(float $major, string $currency): int
    {
        $currency = strtoupper($currency);

        if (in_array($currency, self::ZERO_DECIMAL, true)) {
            return (int) round($major);
        }

        return (int) round($major * 100);
    }
}
