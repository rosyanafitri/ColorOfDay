<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaletteController;
use App\Http\Controllers\StoryController;

// Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/refresh', [AuthController::class, 'refresh']);

// Story API (Public)
Route::get('/stories', [StoryController::class, 'index']);
Route::post('/stories', [StoryController::class, 'store']);

// Protected API
Route::middleware('auth:api')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // Admin Only
    Route::middleware('role:admin')->group(function () {

        Route::get('/palettes', [PaletteController::class, 'index']);
        Route::get('/palettes/{id}', [PaletteController::class, 'show']);
        Route::post('/palettes', [PaletteController::class, 'store']);
        Route::put('/palettes/{id}', [PaletteController::class, 'update']);
        Route::delete('/palettes/{id}', [PaletteController::class, 'destroy']);

    });

});
