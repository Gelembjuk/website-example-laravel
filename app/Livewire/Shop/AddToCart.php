<?php

namespace App\Livewire\Shop;

use App\Models\Product;
use App\Services\Cart\Cart;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;

class AddToCart extends Component
{
    /** Locked: the browser cannot swap the product for another one. */
    #[Locked]
    public int $productId;

    public bool $withQuantity = false;

    #[Validate('required|integer|min:1|max:20')]
    public int $quantity = 1;

    public function mount(Product $product, bool $withQuantity = false): void
    {
        $this->productId = $product->id;
        $this->withQuantity = $withQuantity;
    }

    public function add(Cart $cart): void
    {
        $this->validate();

        $product = Product::query()->active()->findOrFail($this->productId);

        if ($cart->quantityOf($product) + $this->quantity > $product->stock) {
            Flux::toast(variant: 'danger', text: __('Only :count left in stock.', ['count' => $product->stock]));

            return;
        }

        $cart->add($product, $this->quantity);

        $this->dispatch('cart-updated');
        Flux::toast(variant: 'success', text: __(':product added to your cart.', ['product' => $product->name]));
    }

    public function render(): View
    {
        return view('livewire.shop.add-to-cart', [
            'inStock' => Product::query()->whereKey($this->productId)->where('stock', '>', 0)->exists(),
        ]);
    }
}
