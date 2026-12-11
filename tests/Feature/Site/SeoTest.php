<?php

use App\Models\Page;
use App\Models\Post;
use App\Models\Product;

test('the sitemap lists published content', function () {
    $page = Page::factory()->create();
    $post = Post::factory()->create();
    $draft = Post::factory()->draft()->create();
    $product = Product::factory()->create();

    $response = $this->get(route('sitemap'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee(route('pages.show', $page))
        ->assertSee(route('blog.show', $post))
        ->assertSee(route('shop.product', $product))
        ->assertDontSee(route('blog.show', $draft));

    expect(simplexml_load_string($response->getContent()))->not->toBeFalse();
});

test('robots.txt points to the sitemap and keeps crawlers out of private areas', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->get('/robots.txt')
        ->assertOk()
        ->assertSee('Sitemap: '.route('sitemap'))
        ->assertSee('Disallow: /admin');
});

test('robots.txt keeps search engines away from non-production copies', function () {
    $this->get('/robots.txt')->assertOk()->assertSee("Disallow: /\n", escape: false);
});

test('pages have a description and a canonical url', function () {
    $post = Post::factory()->create(['meta_description' => 'All about glazes.']);

    $this->get(route('blog.show', $post))
        ->assertSee('<meta name="description" content="All about glazes.">', escape: false)
        ->assertSee('<link rel="canonical" href="'.route('blog.show', $post).'">', escape: false);
});
