<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Response;

/**
 * The blog's RSS feed at /blog/feed.
 */
class FeedController extends Controller
{
    public function __invoke(): Response
    {
        $posts = Post::query()->published()->with('author')->latest('published_at')->limit(20)->get();

        return response()
            ->view('blog.feed', ['posts' => $posts])
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
