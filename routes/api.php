<?php

use App\Http\Controllers\Api\ColaController;
use Illuminate\Support\Facades\Route;

// Rutas de la cola
Route::apiResource('cola', ColaController::class);