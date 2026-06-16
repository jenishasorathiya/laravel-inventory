<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController as V1AuthController;
use App\Http\Controllers\Api\V1\ProductController as V1ProductController;
use App\Http\Controllers\Api\V1\OrderController as V1OrderController;

use App\Http\Controllers\Api\V2\AuthController as V2AuthController;
use App\Http\Controllers\Api\V2\ProductController as V2ProductController;
use App\Http\Controllers\Api\V2\OrderController as V2OrderController;


Route::prefix('v1')->group(function () {
    Route::post('/login', [V1AuthController::class, 'login'])->middleware('throttle:5,1');;
    Route::post('/register', [V1AuthController::class, 'register']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [V1AuthController::class, 'logout']);
        Route::apiResource('products', V1ProductController::class);
        Route::apiResource('orders', V1OrderController::class);
    });

});

Route::prefix('v2')->group(function () {
    Route::post('/login', [V2AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [V2AuthController::class, 'logout']);
        Route::apiResource('products', V2ProductController::class);
        Route::apiResource('orders', V2OrderController::class);
    });

});