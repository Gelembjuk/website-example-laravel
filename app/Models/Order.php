<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Support\Money;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $number Public order number, e.g. 261211-K3F9Q
 * @property int|null $user_id Null for a guest checkout
 * @property OrderStatus $status
 * @property PaymentMethod $payment_method
 * @property PaymentStatus $payment_status
 * @property string|null $payment_reference e.g. the Stripe Checkout session id
 * @property string $customer_name
 * @property string $customer_email
 * @property string|null $customer_phone
 * @property string $shipping_address
 * @property string $shipping_city
 * @property string $shipping_postcode
 * @property string $shipping_country
 * @property string|null $notes
 * @property string $currency
 * @property int $subtotal In cents
 * @property int $shipping_total In cents
 * @property int $total In cents
 * @property Carbon|null $paid_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User|null $user
 * @property-read Collection<int, OrderItem> $items
 */
#[Fillable([
    'number', 'user_id', 'status', 'payment_method', 'payment_status', 'payment_reference',
    'customer_name', 'customer_email', 'customer_phone',
    'shipping_address', 'shipping_city', 'shipping_postcode', 'shipping_country', 'notes',
    'currency', 'subtotal', 'shipping_total', 'total', 'paid_at',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (self $order): void {
            $order->number ??= self::newNumber();
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_method' => PaymentMethod::class,
            'payment_status' => PaymentStatus::class,
            'subtotal' => 'integer',
            'shipping_total' => 'integer',
            'total' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    /**
     * A short, unguessable order number. Guests reach their order only by a
     * signed URL, so the number itself is not a secret, just hard to guess.
     */
    public static function newNumber(): string
    {
        do {
            $number = now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (self::query()->where('number', $number)->exists());

        return $number;
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === PaymentStatus::Paid;
    }

    public function money(int $minorUnits): string
    {
        return Money::format($minorUnits, $this->currency);
    }
}
