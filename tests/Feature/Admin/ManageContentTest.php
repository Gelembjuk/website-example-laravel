<?php

use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(admin());
});

test('an admin can create a page', function () {
    Livewire::test(CreatePage::class)
        ->fillForm([
            'title' => 'Opening hours',
            'slug' => 'opening-hours',
            'body' => 'Mon-Fri 9-17',
            'is_published' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Page::sole())->slug->toBe('opening-hours');
});

test('a page cannot take an address used by the site', function () {
    Livewire::test(CreatePage::class)
        ->fillForm(['title' => 'Shop', 'slug' => 'shop', 'body' => 'x'])
        ->call('create')
        ->assertHasFormErrors(['slug']);
});

test('an admin can write a post, with themselves as the default author', function () {
    Livewire::test(CreatePost::class)
        ->assertSchemaStateSet(['author_id' => auth()->id()])
        ->fillForm([
            'title' => 'Our new kiln',
            'slug' => 'our-new-kiln',
            'body' => 'It is big.',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Post::sole())
        ->author_id->toBe(auth()->id())
        ->published_at->toBeNull();
});

test('a product price typed as 19.99 is stored as 1999 cents', function () {
    Livewire::test(CreateProduct::class)
        ->fillForm([
            'name' => 'Salt Pig',
            'slug' => 'salt-pig',
            'sku' => 'SALT-1',
            'price' => '19.99',
            'stock' => 4,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Product::sole())->price->toBe(1999);
});

test('the edit form shows a stored price in euros', function () {
    $product = Product::factory()->create(['price' => 2450]);

    Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
        ->assertSchemaStateSet(['price' => '24.50']);
});
