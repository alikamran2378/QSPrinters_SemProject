<?php

use App\Http\Controllers\Api\CustomOrderController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

// All URLs below start with /api

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);

// max 10 submissions per minute per IP (basic spam protection)
Route::post('/custom-orders', [CustomOrderController::class, 'store'])->middleware('throttle:10,1');
