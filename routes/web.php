<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoryController;

// Halaman utama
Route::view('/', 'home')->name('home');

// Mengambil seluruh riwayat cerita
Route::get('/stories', [StoryController::class, 'index'])
    ->name('stories.index');

// Menyimpan cerita dan rekomendasi warna
Route::post('/stories', [StoryController::class, 'store'])
    ->name('stories.store');

// Halaman riwayat
Route::view('/riwayat', 'riwayat')
    ->name('stories.history');

// Studio warna
Route::view('/studio-warna', 'studio')
    ->name('studio');

// Favorit
Route::view('/favorit', 'favorites')
    ->name('favorites');

// Halaman admin palette
Route::view('/palettes', 'palettes.index')
    ->name('palettes.admin');
