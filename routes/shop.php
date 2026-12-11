<?php

use App\Http\Controllers\Shop\CheckoutSuccessController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\StripeWebhookController;
use App\Livewire\Shop\CartPage;
use App\Livewire\Shop\Checkout;
use App\Livewire\Shop\ProductIndex;
use Illuminate\Support\Facades\Route;

Route::livewire('shop', ProductIndex::class)->name('shop.index');
Route::get('shop/{product}', [ProductController::class, 'show'])->name('shop.product');

Route::livewire('cart', CartPage::class)->name('cart');
Route::livewire('checkout', Checkout::class)->middleware('throttle:30,1')->name('checkout');

// Signed URL: only the customer who placed the order gets a valid link.
Route::get('checkout/done/{order}', CheckoutSuccessController::class)->middleware('signed')->name('checkout.success');

// Called by Stripe, not by a browser: no CSRF token (see bootstrap/app.php).
Route::post('stripe/webhook', StripeWebhookController::class)->name('stripe.webhook');
