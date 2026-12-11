<?php

use App\Models\Product;
use App\Services\Cart\Cart;

test('products can be added, updated and removed', function () {
    $cart = app(Cart::class);
    $product = Product::factory()->create(['price' => 1000, 'stock' => 10]);

    $cart->add($product, 2);
    $cart->add($product);
    expect($cart->quantityOf($product))->toBe(3)
        ->and($cart->count())->toBe(3)
        ->and($cart->totals()->subtotal)->toBe(3000);

    $cart->update($product, 1);
    expect($cart->count())->toBe(1);

    $cart->remove($product);
    expect($cart->isEmpty())->toBeTrue();
});

test('quantities are capped by stock', function () {
    $cart = app(Cart::class);
    $product = Product::factory()->create(['stock' => 2]);

    $cart->add($product, 5);

    expect($cart->lines()->first()->quantity)->toBe(2);
});

test('products taken off sale or sold out drop out of the cart', function () {
    $cart = app(Cart::class);
    $hidden = Product::factory()->create();
    $soldOut = Product::factory()->create();
    $cart->add($hidden);
    $cart->add($soldOut);

    $hidden->update(['is_active' => false]);
    $soldOut->update(['stock' => 0]);

    expect($cart->isEmpty())->toBeTrue();
});

test('prices always come from the database', function () {
    $cart = app(Cart::class);
    $product = Product::factory()->create(['price' => 1000]);
    $cart->add($product);

    $product->update(['price' => 1500]);

    expect(app(Cart::class)->totals()->subtotal)->toBe(1500);
});

test('shipping is a flat rate below the free shipping threshold', function (int $price, int $shipping) {
    $cart = app(Cart::class);
    $cart->add(Product::factory()->create(['price' => $price]));

    expect($cart->totals()->shipping)->toBe($shipping);
})->with([
    'below the threshold' => [4999, 490],
    'at the threshold' => [5000, 0],
]);
