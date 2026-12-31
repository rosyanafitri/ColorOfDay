<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoryController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::view('/', 'home')->name('home');

/*
|--------------------------------------------------------------------------
| API Cerita
|--------------------------------------------------------------------------
*/

// Mengambil seluruh riwayat cerita
Route::get('/stories', [StoryController::class, 'index'])
    ->name('stories.index');

// Menyimpan cerita dan rekomendasi warna
Route::post('/stories', [StoryController::class, 'store'])
    ->name('stories.store');

/*
|--------------------------------------------------------------------------
| Halaman Riwayat
|--------------------------------------------------------------------------
*/

Route::view('/riwayat', 'riwayat')
    ->name('stories.history');

/*
|--------------------------------------------------------------------------
| Halaman Fitur Lainnya
|--------------------------------------------------------------------------
*/

// Studio warna
Route::view('/studio-warna', 'studio')
    ->name('studio');

// Favorit
Route::view('/favorit', 'favorites')
    ->name('favorites');