<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:30,1')->group(function () {
    Route::post('registro', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('token')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::middleware('role:paciente')->controller(HealthController::class)->group(function () {
        Route::get('paciente', 'mine');
        Route::patch('paciente', 'update');
    });

    Route::prefix('pacientes/{id}')->middleware('role:medico')->controller(HealthController::class)->group(function () {
        Route::get('/', 'show');
        Route::post('historial', 'addRecord');
        Route::patch('alergias', 'allergies');
    });
});
