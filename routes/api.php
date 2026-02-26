<?php

use App\Http\Controllers\Api\CustomerApiController;
use App\Http\Controllers\Api\OrderApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('customers', CustomerApiController::class);
Route::apiResource('orders', OrderApiController::class);
