<?php

namespace App\Filament\Concerns;

/**
 * Hides a resource (menu item and pages) when its module is switched off in
 * config/site.php. The resource names its module in `protected static string $module`.
 */
trait BelongsToModule
{
    public static function canAccess(): bool
    {
        return (bool) config('site.modules.'.static::$module) && parent::canAccess();
    }
}
