<?php

use App\Http\Controllers\Auth\PengunjungAuthController;
use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UlasanController;
use App\Models\Ulasan;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {

    $now = now('Asia/Makassar');
    $batasWaktu = $now->copy()->subMinutes(90);

    $kuotaRow = DB::table('kuota_harian')
        ->where('tanggal_kunjungan', $now->toDateString())
        ->first();

    $kuotaMaks = $kuotaRow
        ? (int) ($kuotaRow->kuota_harian
            ?? $kuotaRow->kuota_maksimal
            ?? $kuotaRow->kapasitas
            ?? $kuotaRow->total_kuota
            ?? $kuotaRow->kuota
            ?? 100)
        : 100;

    $jumlahPengunjung = DB::table('verifikasi_kedatangan')
        ->join(
            'detail_pemesanan',
            'verifikasi_kedatangan.id_detail',
            '=',
            'detail_pemesanan.id_detail'
        )
        ->join(
            'pemesanan_tiket',
            'detail_pemesanan.id_pemesanan',
            '=',
            'pemesanan_tiket.id_pemesanan'
        )
        ->join(
            'kuota_harian',
            'pemesanan_tiket.id_kuota',
            '=',
            'kuota_harian.id_kuota'
        )
        ->where('kuota_harian.tanggal_kunjungan', $now->toDateString())
        ->whereBetween('verifikasi_kedatangan.waktu_verifikasi', [
            $batasWaktu->toDateTimeString(),
            $now->toDateTimeString()
        ])
        ->distinct()
        ->count('detail_pemesanan.id_detail');

    $persenKepadatan = $kuotaMaks > 0
        ? min(100, round(($jumlahPengunjung / $kuotaMaks) * 100, 1))
        : 0;

    if ($persenKepadatan < 25) {
        $labelKepadatan = 'Sepi';
        $warnaKepadatan = '#1f6e43';
    } elseif ($persenKepadatan <= 50) {
        $labelKepadatan = 'Sedang';
        $warnaKepadatan = '#b59449';
    } elseif ($persenKepadatan <= 75) {
        $labelKepadatan = 'Ramai';
        $warnaKepadatan = '#d97706';
    } else {
        $labelKepadatan = 'Ramai';
        $warnaKepadatan = '#b91c1c';
    }

    $kepadatan = [
        'jumlah' => $jumlahPengunjung,
        'label' => $labelKepadatan,
        'persen' => $persenKepadatan,
        'warna' => $warnaKepadatan,
    ];
    
    $hariSuci = DB::table('hari_suci_event')
    ->where('is_visible', true)
    ->whereDate('tanggal_event', '>=', now('Asia/Makassar')->toDateString())
    ->orderBy('tanggal_event', 'asc')
    ->orderBy('waktu_event', 'asc')
    ->get();
    
    $ulasan = Ulasan::orderBy('tanggal_ulasan', 'desc')->get();
    
    return view('pages.home', compact('ulasan', 'hariSuci', 'kepadatan'));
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

Route::middleware('auth:pengunjung')->group(function () {
    Route::get('/pesan-tiket', [TiketController::class, 'create'])
        ->name('tiket.create');

    Route::post('/pesan-tiket', [TiketController::class, 'store'])
        ->name('tiket.store');
});

Route::get('/e-ticket/{kodeBooking}', [TiketController::class, 'showETicket'])
    ->name('tiket.e-ticket');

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
