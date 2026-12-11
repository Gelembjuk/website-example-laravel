<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'products' => config('site.modules.shop')
                ? Product::query()->active()->where('is_featured', true)->latest()->limit(4)->get()
                : collect(),
            'posts' => config('site.modules.blog')
                ? Post::query()->published()->with('category')->latest('published_at')->limit(3)->get()
                : collect(),
        ]);
    }
}
