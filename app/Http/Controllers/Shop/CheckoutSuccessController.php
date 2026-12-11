<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The "thank you" page. Its URL is signed (see routes/shop.php), which is how
 * a guest without an account may see their own order and nobody else's.
 */
class CheckoutSuccessController extends Controller
{
    public function __invoke(Request $request, Order $order): View
    {
        $order->load('items');

        return view('shop.checkout-success', [
            'order' => $order,
            'cancelled' => $request->boolean('cancelled'),
        ]);
    }
}
