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
Route::post('/pesan-tiket', [TiketController::class, 'store'])->name('tiket.store');
Route::get('/e-ticket/{kodeBooking}', [TiketController::class, 'showETicket'])->name('tiket.e-ticket');

// Midtrans Sandbox: bayar ulang, cek sukses, catat gagal (localhost), dan webhook
Route::post('/pesan-tiket/{kodeBooking}/bayar-ulang', [TiketController::class, 'retryPayment'])->name('tiket.retry-payment');
Route::post('/pesan-tiket/{kodeBooking}/catat-gagal', [TiketController::class, 'recordClientFailure'])->name('tiket.payment-failed');
Route::get('/pesan-tiket/sukses/{kodeBooking}', [TiketController::class, 'paymentSuccess'])->name('tiket.payment-success');
Route::post('/midtrans/callback', [TiketController::class, 'callback'])->name('midtrans.callback');

// Biar bagian lihat semua tiket langsung ke data tiket
Route::get('/data-tiket', [TiketController::class, 'index'])->name('tiket.index');
Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');

//kepadatan saat melakukan pembelian tiket
Route::get('/api/kepadatan-slot', [TiketController::class, 'cekKepadatanSlot'])
    ->name('tiket.kepadatan-slot');
