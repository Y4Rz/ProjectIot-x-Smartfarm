<?php

use App\Http\Controllers\Api\SensorDataController;
use Illuminate\Support\Facades\Route;

// Milik Faizal: REST JSON untuk polling dashboard JS milik Lulu.
Route::get('/sensor/latest', [SensorDataController::class, 'latest']);
Route::get('/sensor/history', [SensorDataController::class, 'history']);
Route::get('/control/logs', [SensorDataController::class, 'controlLogs']);
