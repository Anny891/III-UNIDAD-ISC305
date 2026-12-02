<?php

use App\Http\Controllers\EstudianteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/estudiante', [EstudianteController::class, 'index']);
    

Route::get('/estudiante/{id}', [EstudianteController::class, 'show']);

Route::post('/estudiante', [EstudianteController::class, 'store']);

Route::put('/estudiante/{id}', [EstudianteController::class, 'update']);

Route::delete('/estudiante/{id}', [EstudianteController::class, 'destroy']);
