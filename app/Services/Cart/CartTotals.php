<?php

namespace App\Services\Cart;

final readonly class CartTotals
{
    public function __construct(
        public int $subtotal,
        public int $shipping,
    ) {}

    public function total(): int
    {
        return $this->subtotal + $this->shipping;
    }
}
