<?php

use App\Http\Controllers\EstudianteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [LoginController::class, 'login'])
     ->middleware('throttle:6,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])
    ->group(function() {
        Route::get('/estudiante', [EstudianteController::class, 'index']);
    

        Route::get('/estudiante/{id}', [EstudianteController::class, 'show']);

        Route::post('/estudiante', [EstudianteController::class, 'store']);

        Route::put('/estudiante/{id}', [EstudianteController::class, 'update'])
            ->whereNumber('id');

        Route::delete('/estudiante/{id}', [EstudianteController::class, 'destroy'])
        ->wherenumber('id');

        Route::get('/me', [LoginController::class, 'me']);

        Route::post('/logout', [LoginController::class, 'logout']);
    } );

