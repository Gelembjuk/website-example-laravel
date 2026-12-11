<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * /sitemap.xml for search engines. Cached for an hour.
 */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function (): string {
            $urls = collect([['loc' => route('home'), 'lastmod' => null]]);

            $urls = $urls->merge(Page::query()->published()->get()->map(fn (Page $page): array => [
                'loc' => route('pages.show', $page),
                'lastmod' => $page->updated_at,
            ]));

            if (config('site.modules.blog')) {
                $urls->push(['loc' => route('blog.index'), 'lastmod' => null]);
                $urls = $urls->merge(Post::query()->published()->get()->map(fn (Post $post): array => [
                    'loc' => route('blog.show', $post),
                    'lastmod' => $post->updated_at,
                ]));
            }

            if (config('site.modules.shop')) {
                $urls->push(['loc' => route('shop.index'), 'lastmod' => null]);
                $urls = $urls->merge(Product::query()->active()->get()->map(fn (Product $product): array => [
                    'loc' => route('shop.product', $product),
                    'lastmod' => $product->updated_at,
                ]));
            }

            if (config('site.modules.contact')) {
                $urls->push(['loc' => route('contact'), 'lastmod' => null]);
            }

            return view('sitemap', ['urls' => $urls])->render();
        });

        return response($xml)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
