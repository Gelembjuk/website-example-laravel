<?php

namespace App\Actions\Shop;

use App\Enums\PaymentMethod;

/**
 * Validated checkout input, passed from the checkout form to PlaceOrder.
 */
final readonly class CheckoutData
{
    public function __construct(
        public string $name,
        public string $email,
        public ?string $phone,
        public string $address,
        public string $city,
        public string $postcode,
        public string $country,
        public ?string $notes,
        public PaymentMethod $paymentMethod,
    ) {}
}
