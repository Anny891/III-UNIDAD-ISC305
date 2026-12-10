<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:6,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/productos/papelera', [ProductController::class, 'trash'])
        ->name('api.productos.trash');
    Route::post('/productos/{producto}/restaurar', [ProductController::class, 'restore'])
        ->whereNumber('producto')
        ->name('api.productos.restore');
    Route::apiResource('productos', ProductController::class)
        ->whereNumber('producto')
        ->names('api.productos');
});
