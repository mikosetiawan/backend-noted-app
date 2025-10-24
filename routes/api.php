<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NotedController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/me', [AuthController::class, 'me']);

    // Noted editor route
    Route::get('/noted', [NotedController::class, 'index']);
    Route::post('/noted', [NotedController::class, 'store']);
    Route::get('/noted/{id}', [NotedController::class, 'show']);
    Route::put('/noted/{id}', [NotedController::class, 'update']);
    Route::delete('/noted/{id}', [NotedController::class, 'destroy']);
});
