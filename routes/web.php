<?php

use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\PenulisController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes(['register' => false]);

Route::middleware('auth')->group(function () {
    Route::resource('kategori', KategoriController::class)->except('show');

    Route::resource('penulis', PenulisController::class)->except('show')
        ->parameters(['penulis' => 'penulis']);

    Route::resource('artikel', ArtikelController::class)->except('show');

    Route::resource('komentar', KomentarController::class)
        ->only(['index', 'destroy']);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');