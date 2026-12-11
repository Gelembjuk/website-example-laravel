<?php

namespace App\Livewire\Shop;

use App\Models\Product;
use App\Services\Cart\Cart;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts::site')]
class CartPage extends Component
{
    public function updateQuantity(Cart $cart, int $productId, int $quantity): void
    {
        $product = Product::query()->active()->find($productId);

        if ($product !== null) {
            $cart->update($product, max(0, min($quantity, $product->stock)));
            $this->dispatch('cart-updated');
        }
    }

    public function remove(Cart $cart, int $productId): void
    {
        $product = Product::query()->find($productId);

        if ($product !== null) {
            $cart->remove($product);
            $this->dispatch('cart-updated');
        }
    }

    public function render(Cart $cart): View
    {
        return view('livewire.shop.cart-page', [
            'lines' => $cart->lines(),
            'totals' => $cart->totals(),
        ])->title(__('Your cart'));
    }
}
