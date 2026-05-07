<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ColaController;
use App\Http\Controllers\Api\ZonaController;
use App\Http\Controllers\Api\NegocioController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::post('auth/login', [AuthController::class, 'login']);

// Rutas protegidas (requieren token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);

    Route::apiResource('cola', ColaController::class);
    Route::apiResource('zonas', ZonaController::class);
    Route::apiResource('negocios', NegocioController::class);
});