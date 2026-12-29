<?php

use App\Enums\ListingType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

if (! function_exists('query_string')) {
    /**
     * Read a query parameter as a string, ignoring array input
     * (e.g. ?q[]=x) which would otherwise crash string handling.
     */
    function query_string(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_scalar($value) ? (string) $value : '';
    }
}

if (! function_exists('money')) {
    /**
     * Format an amount in Moroccan dirhams.
     */
    function money(float|int|string|null $amount, bool $compact = false): string
    {
        $value = (float) ($amount ?? 0);

        if ($compact) {
            if (abs($value) >= 1_000_000) {
                return rtrim(rtrim(number_format($value / 1_000_000, 1, '.', ' '), '0'), '.').' M DH';
            }

            if (abs($value) >= 1_000) {
                return rtrim(rtrim(number_format($value / 1_000, 0, '.', ' '), '0'), '.').' K DH';
            }
        }

        return number_format($value, 0, ',', ' ').' DH';
    }
}

if (! function_exists('price_period')) {
    /**
     * Suffix for a listing price (per month for rentals).
     */
    function price_period(ListingType $type): string
    {
        return $type === ListingType::Rent ? __('/month') : '';
    }
}

if (! function_exists('short_number')) {
    function short_number(int|float|null $number): string
    {
        $value = (float) ($number ?? 0);

        return match (true) {
            abs($value) >= 1_000_000 => rtrim(rtrim(number_format($value / 1_000_000, 1, '.', ' '), '0'), '.').'M',
            abs($value) >= 1_000 => rtrim(rtrim(number_format($value / 1_000, 1, '.', ' '), '0'), '.').'K',
            default => (string) (int) $value,
        };
    }
}

if (! function_exists('excerpt')) {
    function excerpt(?string $text, int $limit = 120): string
    {
        return Str::limit(strip_tags((string) $text), $limit);
    }
}
