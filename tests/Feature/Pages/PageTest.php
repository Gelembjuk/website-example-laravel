<?php

use App\Models\Page;

test('a published page is shown at its slug', function () {
    $page = Page::factory()->create(['title' => 'About us', 'slug' => 'about', 'body' => 'We make **pots**.']);

    $this->get('/about')
        ->assertOk()
        ->assertSee('About us')
        ->assertSee('<strong>pots</strong>', escape: false);
});

test('a draft page is hidden from visitors', function () {
    Page::factory()->draft()->create(['slug' => 'secret']);

    $this->get('/secret')->assertNotFound();
});

test('administrators can preview a draft page', function () {
    Page::factory()->draft()->create(['slug' => 'secret', 'title' => 'Coming soon']);

    $this->actingAs(admin())->get('/secret')->assertOk()->assertSee('Coming soon');
});

test('raw html in markdown is stripped', function () {
    Page::factory()->create(['slug' => 'xss', 'body' => "Hello <script>alert('x')</script>"]);

    $this->get('/xss')->assertOk()->assertDontSee("<script>alert('x')</script>", escape: false);
});

test('menu pages appear in the header and footer pages in the footer', function () {
    Page::factory()->inMenu()->create(['title' => 'Menu Page']);
    Page::factory()->inFooter()->create(['title' => 'Footer Page']);
    Page::factory()->create(['title' => 'Unlisted Page']);

    $this->get('/')
        ->assertSee('Menu Page')
        ->assertSee('Footer Page')
        ->assertDontSee('Unlisted Page');
});

test('the menu cache is rebuilt when a page changes', function () {
    $page = Page::factory()->inMenu()->create(['title' => 'Old Title']);
    $this->get('/')->assertSee('Old Title');

    $page->update(['title' => 'New Title']);

    $this->get('/')->assertSee('New Title')->assertDontSee('Old Title');
});

test('a slug is made from the title and kept unique', function () {
    $first = Page::factory()->create(['title' => 'Hello World', 'slug' => null]);
    $second = Page::factory()->create(['title' => 'Hello World', 'slug' => null]);

    expect($first->slug)->toBe('hello-world')
        ->and($second->slug)->toBe('hello-world-2');
});
