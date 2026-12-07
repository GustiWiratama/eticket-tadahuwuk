<?php

use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Alur Pemesanan Tiket Wisata Tadah Uwuk
Route::get('/pesan-tiket', [TiketController::class, 'create'])->name('tiket.create');
Route::get('/tiket', [TiketController::class, 'index'])->name('tiket.index');
Route::post('/pesan-tiket', [TiketController::class, 'store'])->name('tiket.store');
