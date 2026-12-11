<?php

use App\Http\Controllers\Account\OrderController;
use App\Http\Controllers\DeployHookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Livewire\ContactPage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('robots.txt', RobotsController::class)->name('robots');

// Modules. Each can be switched off in config/site.php (it then answers 404).
Route::middleware('module:blog')->group(base_path('routes/blog.php'));
Route::middleware('module:shop')->group(base_path('routes/shop.php'));

Route::livewire('contact', ContactPage::class)->middleware('module:contact')->name('contact');

// The customer's account. Settings (profile, password, 2FA) are in routes/settings.php.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('account/orders', [OrderController::class, 'index'])->middleware('module:shop')->name('account.orders.index');
    Route::get('account/orders/{order}', [OrderController::class, 'show'])->middleware('module:shop')->name('account.orders.show');
});

require __DIR__.'/settings.php';

// For hosting without SSH: deploy/deploy-ftp.sh calls this after uploading.
// Off unless DEPLOY_HOOK_TOKEN is set. See docs/DEPLOY.md.
Route::post('deploy/hook', DeployHookController::class)->middleware('throttle:5,1')->name('deploy.hook');

// Static pages, at /{slug}. Must stay the LAST route: it catches any single word.
Route::get('{page}', PageController::class)->where('page', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('pages.show');
