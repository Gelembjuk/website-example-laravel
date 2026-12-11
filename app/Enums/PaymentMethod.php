<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentMethod: string implements HasLabel
{
    /** The customer pays by bank transfer; an admin marks the order as paid by hand. */
    case BankTransfer = 'bank_transfer';

    /** The customer pays on a Stripe Checkout page; a webhook marks the order as paid. */
    case Stripe = 'stripe';

    public function getLabel(): string
    {
        return match ($this) {
            self::BankTransfer => __('Bank transfer'),
            self::Stripe => __('Card (Stripe)'),
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::BankTransfer => __('We will email you our bank details. The order ships once the payment arrives.'),
            self::Stripe => __('Pay securely by card. You will be taken to Stripe to complete the payment.'),
        };
    }

    /**
     * A method is offered at checkout only when the shop is configured for it.
     */
    public function isAvailable(): bool
    {
        return match ($this) {
            self::BankTransfer => (bool) config('shop.payments.bank_transfer.enabled'),
            self::Stripe => filled(config('services.stripe.secret')),
        };
    }

    /**
     * @return list<self>
     */
    public static function available(): array
    {
        return array_values(array_filter(self::cases(), fn (self $method): bool => $method->isAvailable()));
    }
}
