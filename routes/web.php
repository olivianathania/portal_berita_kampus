<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\PenulisController;
use Illuminate\Support\Facades\Route;


Route::get('/', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{artikel}', [BeritaController::class, 'show'])->name('berita.show');
Route::post('/berita/{artikel}/komentar', [BeritaController::class, 'komentar'])
    ->middleware('throttle:5,1')
    ->name('berita.komentar');

Auth::routes(['register' => false]);


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori', KategoriController::class)->except('show');

    Route::resource('penulis', PenulisController::class)->except('show')
        ->parameters(['penulis' => 'penulis']);

    Route::resource('artikel', ArtikelController::class)->except('show');

    Route::resource('komentar', KomentarController::class)
        ->only(['index', 'destroy']);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');