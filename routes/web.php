<?php

use App\Http\Controllers\HampersController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama — katalog publik
Route::get('/', [CatalogController::class, 'index'])->name('catalog');

// Auth routes (dari Breeze)
require __DIR__.'/auth.php';

// Profile (dari Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Dashboard Admin — CRUD Hampers
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('hampers', HampersController::class);
});