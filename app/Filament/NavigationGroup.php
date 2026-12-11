<?php

namespace App\Filament;

use Filament\Support\Contracts\HasLabel;

/**
 * The groups of the admin panel's menu, in this order.
 */
enum NavigationGroup implements HasLabel
{
    case Content;
    case Shop;
    case Inbox;
    case Users;

    public function getLabel(): string
    {
        return match ($this) {
            self::Content => __('Content'),
            self::Shop => __('Shop'),
            self::Inbox => __('Inbox'),
            self::Users => __('Users'),
        };
    }
}
