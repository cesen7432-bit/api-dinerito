<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StatisticsController;

Route::get('/', function () {
    return view('welcome');
});

// Auth (public routes)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/user/username', [AuthController::class, 'updateUsername']);

    // Categories
    Route::apiResource('categories', CategoryController::class);

    // Movements
    Route::apiResource('movements', MovementController::class);

    // Statistics
    Route::get('/statistics/daily', [StatisticsController::class, 'daily']);
    Route::get('/statistics/monthly', [StatisticsController::class, 'monthly']);
    Route::get('/statistics/yearly', [StatisticsController::class, 'yearly']);
});
