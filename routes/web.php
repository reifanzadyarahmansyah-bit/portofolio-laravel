<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortofolioController;

Route::get('/', [PortofolioController::class, 'index'])->name('home');
Route::get('/tentangsaya', [PortofolioController::class, 'tentangSaya'])->name('tentangsaya');
Route::get('/kontak', [PortofolioController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [PortofolioController::class, 'kirimPesan'])->name('kontak.kirim');