<?php

use App\Http\Controllers\ControlController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Bahtiar (view) + Lulu (POST kontrol) — titik gabung, jangan duplikat.
Route::get('/', [DashboardController::class, 'index']);
Route::post('/control/mode', [ControlController::class, 'mode']);
Route::post('/control/actuator', [ControlController::class, 'actuator']);
