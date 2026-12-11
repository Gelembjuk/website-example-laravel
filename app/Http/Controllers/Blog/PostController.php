<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Blog pages are plain controllers and Blade: they are read, not interacted
 * with, so they do not need Livewire, and they are fast and easy to cache.
 */
class PostController extends Controller
{
    public function index(?Category $category = null): View
    {
        $posts = Post::query()
            ->published()
            ->when($category, fn ($query) => $query->whereBelongsTo($category))
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(config('site.per_page.posts'));

        return view('blog.index', [
            'posts' => $posts,
            'category' => $category,
            'categories' => Category::query()->whereHas('posts', fn ($query) => $query->published())->orderBy('name')->get(),
        ]);
    }

    public function show(Request $request, Post $post): View
    {
        abort_unless($post->isPublished() || $request->user()?->is_admin, 404);

        $post->load(['category', 'author']);

        return view('blog.show', [
            'post' => $post,
            'related' => Post::query()
                ->published()
                ->with('category')
                ->whereKeyNot($post->id)
                ->when($post->category_id, fn ($query) => $query->where('category_id', $post->category_id))
                ->latest('published_at')
                ->limit(3)
                ->get(),
        ]);
    }
}
