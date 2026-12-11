<?php

use App\Livewire\Shop\AddToCart;
use App\Livewire\Shop\CartPage;
use App\Livewire\Shop\ProductIndex;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\Cart\Cart;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

test('the shop lists active products only', function () {
    Product::factory()->create(['name' => 'Visible Mug']);
    Product::factory()->inactive()->create(['name' => 'Hidden Mug']);

    $this->get(route('shop.index'))
        ->assertOk()
        ->assertSee('Visible Mug')
        ->assertDontSee('Hidden Mug');
});

test('products can be searched and filtered by category', function () {
    $mugs = ProductCategory::factory()->create(['name' => 'Mugs']);
    Product::factory()->for($mugs, 'category')->create(['name' => 'Blue Mug']);
    Product::factory()->create(['name' => 'Green Vase']);

    Livewire::test(ProductIndex::class)
        ->set('search', 'vase')
        ->assertSee('Green Vase')
        ->assertDontSee('Blue Mug')
        ->set('search', '')
        ->set('category', $mugs->slug)
        ->assertSee('Blue Mug')
        ->assertDontSee('Green Vase');
});

test('filters are kept in the url', function () {
    Product::factory()->create(['name' => 'Green Vase']);

    $this->get(route('shop.index', ['q' => 'vase']))->assertOk()->assertSee('Green Vase');
});

test('a product page shows the product', function () {
    $product = Product::factory()->onSale()->create();

    $this->get(route('shop.product', $product))
        ->assertOk()
        ->assertSee($product->name)
        ->assertSee($product->formattedPrice())
        ->assertSee($product->formattedCompareAtPrice());
});

test('an inactive product is not found', function () {
    $product = Product::factory()->inactive()->create();

    $this->get(route('shop.product', $product))->assertNotFound();
});

test('the add to cart button puts the product in the cart', function () {
    $product = Product::factory()->create(['stock' => 3]);

    Livewire::test(AddToCart::class, ['product' => $product, 'withQuantity' => true])
        ->set('quantity', 2)
        ->call('add')
        ->assertDispatched('cart-updated');

    expect(app(Cart::class)->quantityOf($product))->toBe(2);
});

test('more than the stock cannot be added', function () {
    $product = Product::factory()->create(['stock' => 1]);

    Livewire::test(AddToCart::class, ['product' => $product, 'withQuantity' => true])
        ->set('quantity', 2)
        ->call('add')
        ->assertNotDispatched('cart-updated');

    expect(app(Cart::class)->isEmpty())->toBeTrue();
});

test('the product of an add to cart button cannot be changed from the browser', function () {
    $product = Product::factory()->create();

    Livewire::test(AddToCart::class, ['product' => $product])
        ->set('productId', 999);
})->throws(CannotUpdateLockedPropertyException::class);

test('the cart page updates quantities and removes lines', function () {
    $product = Product::factory()->create(['name' => 'Cart Mug', 'stock' => 10]);
    app(Cart::class)->add($product);

    Livewire::test(CartPage::class)
        ->assertSee('Cart Mug')
        ->call('updateQuantity', $product->id, 4)
        ->assertDispatched('cart-updated');

    expect(app(Cart::class)->quantityOf($product))->toBe(4);

    Livewire::test(CartPage::class)->call('remove', $product->id);

    expect(app(Cart::class)->isEmpty())->toBeTrue();
});
