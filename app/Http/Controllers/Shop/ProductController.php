<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The product page is a normal Blade page; only its "Add to cart" button is a
 * Livewire component. The product list, with search and filters, is the
 * Livewire page App\Livewire\Shop\ProductIndex.
 */
class ProductController extends Controller
{
    public function show(Request $request, Product $product): View
    {
        abort_unless($product->is_active || $request->user()?->is_admin, 404);

        $product->load('category');

        return view('shop.product', [
            'product' => $product,
            'related' => Product::query()
                ->active()
                ->whereKeyNot($product->id)
                ->when($product->product_category_id, fn ($query) => $query->where('product_category_id', $product->product_category_id))
                ->inRandomOrder()
                ->limit(4)
                ->get(),
        ]);
    }
}
