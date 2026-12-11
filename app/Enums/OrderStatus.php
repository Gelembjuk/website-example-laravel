<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * The fulfilment state of an order. Payment has its own enum: an order can be
 * "processing" while still unpaid (bank transfer) or "cancelled" after a refund.
 */
enum OrderStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => __('Pending'),
            self::Processing => __('Processing'),
            self::Shipped => __('Shipped'),
            self::Completed => __('Completed'),
            self::Cancelled => __('Cancelled'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'gray',
            self::Processing => 'info',
            self::Shipped => 'warning',
            self::Completed => 'success',
            self::Cancelled => 'danger',
        };
    }

    /**
     * The colour of the status badge on the public site (Flux colour names).
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::Pending => 'zinc',
            self::Processing => 'sky',
            self::Shipped => 'amber',
            self::Completed => 'green',
            self::Cancelled => 'red',
        };
    }
}
