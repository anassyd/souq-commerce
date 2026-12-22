<?php

namespace App\Support;

/**
 * Prices are integers in minor units. Product prices are stored in the base
 * currency (SAR) and converted with the country rate, which is 1 while the
 * store sells in Saudi Arabia only.
 */
class Money
{
    /** Country the shopper is browsing / buying from (a key of store.countries). */
    public static function country(): string
    {
        $country = session('country', config('store.default_country'));

        return array_key_exists($country, config('store.countries')) ? $country : config('store.default_country');
    }

    public static function config(?string $country = null): array
    {
        return config('store.countries.'.($country ?? self::country()));
    }

    public static function currency(?string $country = null): string
    {
        return self::config($country)['currency'];
    }

    /** Base-currency minor units -> country currency minor units, rounded up to the country's step. */
    public static function convert(int $egp, ?string $country = null): int
    {
        $cfg = self::config($country);

        if ((float) $cfg['rate'] === 1.0) {
            return $egp;
        }

        $step = $cfg['round_to'];

        return (int) (ceil($egp * $cfg['rate'] / $step) * $step);
    }

    /** Format an amount that is already in the country's currency. */
    public static function format(int $amount, ?string $country = null): string
    {
        return self::formatCurrency($amount, self::currency($country));
    }

    /** Convert a stored price for the current country and format it. */
    public static function price(int $egp): string
    {
        return self::format(self::convert($egp));
    }

    public static function formatCurrency(int $amount, string $currency): string
    {
        $symbol = collect(config('store.countries'))->firstWhere('currency', $currency)['symbol'] ?? $currency;
        $decimals = $amount % 100 === 0 ? 0 : 2;

        return $symbol.' '.number_format($amount / 100, $decimals);
    }

    /** "123.00" — the decimal string most gateways expect. */
    public static function decimal(int $amount): string
    {
        return number_format($amount / 100, 2, '.', '');
    }
}
