<?php

use App\Http\Controllers\Auth\PengunjungAuthController;
use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UlasanController;
use App\Models\Ulasan;

Route::get('/', function () {
    $ulasan = Ulasan::orderBy('tanggal_ulasan', 'desc')->get();

    return view('pages.home', compact('ulasan'));
});

// Auth pengunjung (guard: pengunjung). Tidak memengaruhi login panel Filament (guard web/staf).
Route::middleware('guest:pengunjung')->group(function () {
    Route::get('/login', [PengunjungAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [PengunjungAuthController::class, 'login'])->name('login.store');
    Route::get('/register', [PengunjungAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [PengunjungAuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [PengunjungAuthController::class, 'logout'])
    ->middleware('auth:pengunjung')
    ->name('logout');

// Alur Pemesanan Tiket Wisata Tadah Uwuk
Route::get('/pesan-tiket', [TiketController::class, 'create'])->name('tiket.create');
Route::get('/tiket', [TiketController::class, 'index'])->name('tiket.index');
Route::post('/pesan-tiket', [TiketController::class, 'store'])->name('tiket.store');

// Biar bagian lihat semua tiket langsung ke data tiket
Route::get('/data-tiket', [TiketController::class, 'index'])->name('tiket.index');
Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
