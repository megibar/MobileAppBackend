<?php

use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MarketPriceController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Market Prices routes
Route::get('/prices', [MarketPriceController::class, 'index']);
Route::post('/prices', [MarketPriceController::class, 'store']);
Route::patch('/prices/{marketPrice}/approve', [MarketPriceController::class, 'approve']);
Route::match(['put', 'patch'], '/prices/{marketPrice}', [MarketPriceController::class, 'update']);
Route::delete('/prices/{marketPrice}', [MarketPriceController::class, 'destroy']);


Route::get('/products', [ProductController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/my', [OrderController::class, 'myOrders']);
});
