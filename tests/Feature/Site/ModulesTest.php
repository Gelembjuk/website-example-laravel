<?php

use App\Filament\Resources\Products\ProductResource;
use App\Models\Post;
use App\Models\Product;

test('a switched-off module answers 404 and leaves the menu', function () {
    config(['site.modules.shop' => false]);
    $product = Product::factory()->create();

    $this->get(route('shop.index'))->assertNotFound();
    $this->get(route('shop.product', $product))->assertNotFound();
    $this->get(route('cart'))->assertNotFound();

    $this->get('/')->assertOk()->assertDontSee(route('shop.index'));
});

test('a switched-off module disappears from the admin panel', function () {
    config(['site.modules.shop' => false]);
    $this->actingAs(admin());

    expect(ProductResource::canAccess())->toBeFalse();
    $this->get(ProductResource::getUrl('index'))->assertForbidden();
});

test('a switched-off module leaves the sitemap', function () {
    config(['site.modules.blog' => false]);
    Post::factory()->create();

    $this->get(route('sitemap'))->assertOk()->assertDontSee('/blog');
});
