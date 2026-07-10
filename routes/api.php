<?php

use App\Http\Controllers\Api\ApiController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ApiController::class, 'products']);

Route::middleware('auth')->group(function () {
    Route::post('/orders', [ApiController::class, 'placeOrder']);
    Route::get('/orders', [ApiController::class, 'myOrders']);
});
