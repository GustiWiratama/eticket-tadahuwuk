<?php

use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Alur Pemesanan Tiket Wisata Tadah Uwuk

Route::get('/pesan-tiket', [TiketController::class, 'create'])->name('tiket.create');
Route::post('/pesan-tiket', [TiketController::class, 'store'])->name('tiket.store');
Route::get('/e-ticket/{kodeBooking}', [TiketController::class, 'showETicket'])->name('tiket.e-ticket');

// Midtrans Sandbox: bayar ulang, cek sukses, catat gagal (localhost), dan webhook
Route::post('/pesan-tiket/{kodeBooking}/bayar-ulang', [TiketController::class, 'retryPayment'])->name('tiket.retry-payment');
Route::post('/pesan-tiket/{kodeBooking}/catat-gagal', [TiketController::class, 'recordClientFailure'])->name('tiket.payment-failed');
Route::get('/pesan-tiket/sukses/{kodeBooking}', [TiketController::class, 'paymentSuccess'])->name('tiket.payment-success');
Route::post('/midtrans/callback', [TiketController::class, 'callback'])->name('midtrans.callback');