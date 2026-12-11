<?php

namespace App\Filament\Support;

use Filament\Forms\Components\TextInput;

/**
 * A price field: the admin types 19.99, the database stores 1999 (cents).
 */
final class MoneyInput
{
    public static function make(string $name): TextInput
    {
        return TextInput::make($name)
            ->numeric()
            ->minValue(0)
            ->step(0.01)
            ->prefix((string) config('shop.currency'))
            ->formatStateUsing(fn (?int $state): ?string => $state === null ? null : number_format($state / 100, 2, '.', ''))
            ->dehydrateStateUsing(fn (mixed $state): ?int => blank($state) ? null : (int) round(((float) $state) * 100));
    }
}
