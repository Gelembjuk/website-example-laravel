<?php

namespace App\Filament\Support;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

/**
 * A title field and a slug field that fills itself from the title while the
 * slug has not been edited by hand.
 */
final class SlugFields
{
    /**
     * @param  list<string>  $reserved  Slugs that would clash with other routes
     * @return array{0: TextInput, 1: TextInput}
     */
    public static function make(string $titleField = 'title', array $reserved = []): array
    {
        return [
            TextInput::make($titleField)
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state): void {
                    if (blank($get('slug')) || $get('slug') === Str::slug((string) $old)) {
                        $set('slug', Str::slug((string) $state));
                    }
                }),
            TextInput::make('slug')
                ->required()
                ->maxLength(255)
                ->alphaDash()
                ->unique(ignoreRecord: true)
                ->notIn($reserved)
                ->helperText(__('The address of the page. Filled in from the title; change it only before publishing.')),
        ];
    }
}
