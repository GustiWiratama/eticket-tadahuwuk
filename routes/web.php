<?php

use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UlasanController;
use App\Models\Ulasan;

Route::get('/', function () {
    $ulasan = Ulasan::orderBy('tanggal_ulasan', 'desc')->get();

    return view('pages.home', compact('ulasan'));
});

// Alur Pemesanan Tiket Wisata Tadah Uwuk
Route::get('/pesan-tiket', [TiketController::class, 'create'])->name('tiket.create');
Route::get('/tiket', [TiketController::class, 'index'])->name('tiket.index');
Route::post('/pesan-tiket', [TiketController::class, 'store'])->name('tiket.store');
Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
