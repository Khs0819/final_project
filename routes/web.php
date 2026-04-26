<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FrontController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Dashboard\BlogController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\PaymentController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::prefix(LaravelLocalization::setLocale())->group(function () {
    Route::get('/', [FrontController::class, 'index'])->name('front.index');
    Route::get('/type/{type}', [FrontController::class, 'type'])->name('front.type');
    Route::get('/product/{id}', [FrontController::class, 'product'])->name('front.product');
    Route::get('/category/{id}', [FrontController::class, 'category'])->name('front.category');
    Route::get('/blog/{blog:slug}', [FrontController::class, 'blog'])->name('front.blog');
    Route::get('/search', [FrontController::class, 'search'])->name('front.search');
    Route::get('/blogs', [FrontController::class, 'blogs'])->name('front.blogs');
    Route::get('/products', [FrontController::class, 'products'])->name('front.products');
    Route::get('/terms', function () {
        return view('front.terms');
    })->name('front.terms');
    Route::get('/privacy', function () {
        return view('front.privacy');
    })->name('front.privacy');
    Route::get('/cart', [FrontController::class, 'cart'])->name('front.cart');
    Route::get('/favorites', [FrontController::class, 'favorites'])->name('front.favorites');
    //payment routes
    Route::middleware('auth')->group(function () {
        Route::get('/checkout', [PaymentController::class, 'checkout'])->name('front.checkout');
        Route::post('/checkout', [PaymentController::class, 'store'])->name('front.checkout.store');
        Route::get('/my-orders', [PaymentController::class, 'myOrders'])->name('front.my-orders');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
