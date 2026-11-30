<?php

use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes(['register' => false]);

Route::middleware('auth')->group(function () {
    Route::resource('kategori', KategoriController::class)->except('show');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
