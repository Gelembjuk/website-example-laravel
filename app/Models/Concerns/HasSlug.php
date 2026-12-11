<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Fills the `slug` column from another attribute when it is left empty, and
 * keeps it unique by appending -2, -3... Models are found by slug in URLs.
 *
 * @mixin Model
 */
trait HasSlug
{
    /**
     * The attribute the slug is made from.
     */
    abstract protected function slugSource(): string;

    protected static function bootHasSlug(): void
    {
        static::saving(function (Model $model): void {
            /** @var Model&self $model */
            if (blank($model->getAttribute('slug'))) {
                $model->setAttribute('slug', $model->uniqueSlug((string) $model->getAttribute($model->slugSource())));
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function uniqueSlug(string $value): string
    {
        $base = Str::slug($value) ?: Str::lower(Str::random(8));
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->whereKeyNot($this->getKey())->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
