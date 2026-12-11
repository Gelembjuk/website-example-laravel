<?php

use App\Models\Category;
use App\Models\Post;

test('the blog lists published posts only', function () {
    Post::factory()->create(['title' => 'Published Post']);
    Post::factory()->draft()->create(['title' => 'Draft Post']);
    Post::factory()->scheduled()->create(['title' => 'Scheduled Post']);

    $this->get(route('blog.index'))
        ->assertOk()
        ->assertSee('Published Post')
        ->assertDontSee('Draft Post')
        ->assertDontSee('Scheduled Post');
});

test('a post page renders its markdown', function () {
    $post = Post::factory()->create(['body' => "## A heading\n\nSome *text*."]);

    $this->get(route('blog.show', $post))
        ->assertOk()
        ->assertSee($post->title)
        ->assertSee('<h2>A heading</h2>', escape: false)
        ->assertSee('application/ld+json', escape: false);
});

test('drafts and scheduled posts are not found by visitors', function (string $state) {
    $post = Post::factory()->{$state}()->create();

    $this->get(route('blog.show', $post))->assertNotFound();
})->with(['draft', 'scheduled']);

test('administrators can preview a draft post', function () {
    $post = Post::factory()->draft()->create();

    $this->actingAs(admin())->get(route('blog.show', $post))->assertOk();
});

test('a category page lists only its posts', function () {
    $category = Category::factory()->create(['name' => 'Guides']);
    Post::factory()->for($category)->create(['title' => 'In Guides']);
    Post::factory()->create(['title' => 'Elsewhere']);

    $this->get(route('blog.category', $category))
        ->assertOk()
        ->assertSee('In Guides')
        ->assertDontSee('Elsewhere');
});

test('the rss feed is valid xml with published posts', function () {
    Post::factory()->create(['title' => 'Feed Post']);
    Post::factory()->draft()->create(['title' => 'Hidden Draft']);

    $response = $this->get(route('blog.feed'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8');

    $xml = simplexml_load_string($response->getContent());

    expect($xml)->not->toBeFalse()
        ->and((string) $xml->channel->item[0]->title)->toBe('Feed Post')
        ->and($xml->channel->item)->toHaveCount(1);
});

test('the blog list avoids n+1 queries', function () {
    Post::factory(9)->create();

    // Model::shouldBeStrict() throws on lazy loading, so rendering is the assertion.
    $this->get(route('blog.index'))->assertOk();
});
