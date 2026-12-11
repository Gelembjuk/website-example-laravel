<?php

namespace App\Livewire\Shop;

use App\Services\Cart\Cart;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * The cart icon with its count in the header. Refreshes when any component
 * dispatches `cart-updated`.
 */
class CartCounter extends Component
{
    #[On('cart-updated')]
    public function refresh(): void
    {
        // Re-rendering is all that is needed.
    }

    public function render(Cart $cart): View
    {
        return view('livewire.shop.cart-counter', ['count' => $cart->count()]);
    }
}
