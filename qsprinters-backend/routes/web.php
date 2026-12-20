<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

/* Customer website pages. Static assets are copied to public/customer-assets
 * and served directly by PHP's built-in server for faster loading. */
Route::get('/', fn () => response()->file(public_path('customer-assets/index.html')))->name('customer.home');
Route::get('/products', fn () => response()->file(public_path('customer-assets/products.html')))->name('customer.products');
Route::get('/custom-order', fn () => response()->file(public_path('customer-assets/custom-order.html')))->name('customer.custom-order');

// Admin panel
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::get('/', fn () => redirect()->route('admin.orders.index'))->name('home');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::resource('products', ProductController::class)->except(['show']);
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
        Route::get('orders/{order}/design', [OrderController::class, 'downloadDesign'])->name('orders.design');
        Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::patch('reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
        Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    });
});
