
<?php

use App\Http\Controllers\Api\ChatbotController;
use App\Http\Controllers\Api\CustomOrderController;
use App\Http\Controllers\Api\OrderTrackingController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReviewController;
use Illuminate\Support\Facades\Route;

// All URLs below start with /api.

// Product APIs
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);

// Custom Order API
// Maximum 10 submissions per minute per IP.
Route::post('/custom-orders', [CustomOrderController::class, 'store'])
    ->middleware('throttle:10,1');

// Chatbot API
// Public customer-support chatbot.
Route::post('/chatbot', [ChatbotController::class, 'reply'])
    ->middleware('throttle:8,1');

// Customer Reviews APIs
Route::get('/reviews', [ReviewController::class, 'index']);

Route::post('/reviews', [ReviewController::class, 'store'])
    ->middleware('throttle:5,1');

// Order Tracking API
Route::post('/track-order', [OrderTrackingController::class, 'track'])
    ->middleware('throttle:10,1');
