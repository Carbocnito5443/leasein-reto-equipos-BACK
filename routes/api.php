<?php

use App\Http\Controllers\EquiposController;
use Illuminate\Support\Facades\Route;

Route::get('/equipos', [EquiposController::class, 'index']);
Route::post('/validar-equipos', [EquiposController::class, 'validar']);
