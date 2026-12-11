<?php

namespace App\Support;

use Illuminate\Support\Number;

/**
 * Formats integer minor units (cents) for display. Money is never stored or
 * calculated as a float anywhere in this application.
 */
final class Money
{
    public static function format(int $minorUnits, ?string $currency = null): string
    {
        return (string) Number::currency(
            $minorUnits / 100,
            in: $currency ?? (string) config('shop.currency'),
            locale: app()->getLocale(),
        );
    }
}
