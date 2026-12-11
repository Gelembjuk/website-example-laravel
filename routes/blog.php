<?php

use App\Http\Controllers\Blog\FeedController;
use App\Http\Controllers\Blog\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [PostController::class, 'index'])->name('index');
    Route::get('feed', FeedController::class)->name('feed');
    Route::get('category/{category}', [PostController::class, 'index'])->name('category');
    Route::get('{post}', [PostController::class, 'show'])->name('show');
});
