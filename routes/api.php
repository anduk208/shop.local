<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryController::class);

Route::apiResource('products', ProductController::class);

Route::get('categories/{category}/products', [ProductController::class, 'byCategory']);
Route::apiResource('customers', CustomerController::class);

Route::apiResource('orders', OrderController::class)->except(['update']);
Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus']);
