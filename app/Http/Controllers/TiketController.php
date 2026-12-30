<?php

namespace App\Http\Controllers;

use App\Models\DetailPemesanan;
use App\Models\ETicket;
use App\Models\HargaTiket;
use App\Models\KuotaHarian;
use App\Models\PemesananTiket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\TransaksiPembayaran;
use Illuminate\Support\Facades\Log;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Transaction;


class TiketController extends Controller
{
    public function index()
    {
        return redirect()->route('tiket.create');
    }

    public function create()
    {
        $kategoriDewasa = HargaTiket::where('umur_min', '>=', 5)->orderBy('umur_min')->first();
        $hargaDewasa = $kategoriDewasa ? (int) $kategoriDewasa->harga : 15000;

        // Ambil peta kuota harian mulai hari ini
        $kuotaMap = KuotaHarian::where('tanggal_kunjungan', '>=', now()->toDateString())
            ->pluck('kuota_harian', 'tanggal_kunjungan');

        $initialSlot = old('jam_kunjungan', '');

        return view('tiket.create', compact('hargaDewasa', 'initialSlot', 'kuotaMap'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_kunjungan'      => ['required', 'date'],
            'jam_kunjungan'          => ['required', 'string'],
            'dewasa'                 => ['required', 'array', 'min:1'],
            'dewasa.*.nama'          => ['required', 'string', 'max:255'],
            'dewasa.*.kelamin'       => ['required', 'string'],
            'dewasa.*.umur'          => ['required', 'integer', 'min:5', 'max:120'],
            'dewasa.*.agama'         => ['nullable', 'string', 'max:50'],
            'dewasa.*.warga_negara'  => ['nullable', 'string', 'max:50'],
            'dewasa.0.kode_negara' => ['nullable', 'string', 'max:10'],
            'dewasa.0.whatsapp'      => ['required', 'string', 'max:30'],
            'dewasa.0.email'         => ['nullable', 'email', 'max:255'],
            'anak'                   => ['nullable', 'array'],
            'anak.*.nama'            => ['required', 'string', 'max:255'],
            'anak.*.kelamin'         => ['required', 'string'],
            'anak.*.umur'            => ['required', 'integer', 'min:0', 'max:4'],
            'anak.*.agama'           => ['nullable', 'string', 'max:50'],
            'anak.*.warga_negara'    => ['nullable', 'string', 'max:50'],
        ]);

        $this->errorMessage = null;
        $raw = strtoupper(trim($this->kodeTiket));
        $suffix = preg_replace('/^TU-?/', '', $raw);
        $suffix = preg_replace('/[^0-9]/', '', $suffix);

        if ($suffix === '') {
            $this->errorMessage = 'Masukkan angka kode tiket setelah TU-.';
            return;
        }

        $kode = 'TU-' . $suffix;

        $kategoriDewasa = HargaTiket::where('umur_min', '>=', 5)->orderBy('umur_min')->first();
        $kategoriAnak   = HargaTiket::where('umur_min', '<', 5)->orderBy('umur_min')->first();

        $hargaDewasa = $kategoriDewasa ? (int) $kategoriDewasa->harga : 15000;
        $hargaAnak   = $kategoriAnak ? (int) $kategoriAnak->harga : 0;

        $jumlahDewasa = count($validated['dewasa']);
        $jumlahAnak   = count($validated['anak'] ?? []);
        $totalTiket   = $jumlahDewasa + $jumlahAnak;
        $totalBiaya   = ($jumlahDewasa * $hargaDewasa) + ($jumlahAnak * $hargaAnak);

        $tanggalObj    = Carbon::parse($validated['tanggal_kunjungan']);
        $prefixTanggal = 'TU-' . $tanggalObj->format('ymd') . '-';

        // Rapikan jam mulai agar aman untuk format "08.00 – 09.00" maupun "08:00:00"
        $jamMulaiRaw = trim(preg_split('/[-–—]/u', $validated['jam_kunjungan'])[0] ?? '08:00');
        $jamBersih   = str_replace('.', ':', preg_replace('/[^0-9.:]/', '', $jamMulaiRaw));
        $jamMulaiDb  = preg_match('/^\d{1,2}:\d{2}/', $jamBersih, $m)
            ? str_pad($m[0], 5, '0', STR_PAD_LEFT) . ':00'
            : '08:00:00';

        // Normalisasi nilai agama agar selalu cocok dengan ENUM detail_pemesanan.agama
        $normalizeAgama = function (?string $agama): string {
            $val = trim((string) $agama);
            if ($val === 'Kristen Protestan') {
                return 'Kristen';
            }

            $allowed = ['Hindu', 'Islam', 'Kristen', 'Katolik', 'Buddha', 'Konghucu', 'Tidak Memberitahu'];
            return in_array($val, $allowed, true) ? $val : 'Tidak Memberitahu';
        };

        //Kode negara whatsapp
    
    

        $result = DB::transaction(function () use (
            $validated,
            $tanggalObj,
            $prefixTanggal,
            $jamMulaiDb,
            $totalTiket,
            $totalBiaya,
            &$kodeBooking,
            $kategoriDewasa,
            $kategoriAnak,
            $hargaDewasa,
            $hargaAnak,
            $normalizeAgama,
            $nomorWaLengkap
        ) {
            // 1. Cek apakah tanggal tersebut sudah diset slotnya oleh pengelola
            $kuota = KuotaHarian::where('tanggal_kunjungan', $tanggalObj->format('Y-m-d'))
                ->lockForUpdate()
                ->first();

            if (!$kuota) {
                throw ValidationException::withMessages([
                    'tanggal_kunjungan' => 'Kuota kunjungan untuk tanggal ini belum dibuka oleh pengelola.',
                ]);
            }
            
            // 2. Hitung nomor urut dari kode_unik terakhir pada tanggal tersebut (001, 002, dst.)
            $lastKode = ETicket::where('kode_unik', 'like', $prefixTanggal . '%')

            if ($kuota->kuota_harian < $totalTiket) {
                throw ValidationException::withMessages([
                    'tanggal_kunjungan' => "Sisa slot untuk tanggal ini hanya {$kuota->kuota_harian} tiket.",
                ]);
            }

            // 2. Hitung nomor urut bulanan format TU-YYMMXX (reset tiap bulan)
            $prefixBulan = 'TU-' . now('Asia/Makassar')->format('ym'); // contoh Des 2026: TU-2612
            $existingKodes = ETicket::where('kode_unik', 'like', $prefixBulan . '%')
                ->lockForUpdate()
                ->pluck('kode_unik');

            $maxNumber = 0;
            foreach ($existingKodes as $existingKode) {
                $suffix = substr($existingKode, strlen($prefixBulan));
                if (ctype_digit($suffix)) {
                    $maxNumber = max($maxNumber, (int) $suffix);
                }
            }

            $kodeBooking = $prefixBulan . str_pad((string) ($maxNumber + 1), 2, '0', STR_PAD_LEFT);
            $batasBayar  = now()->addMinutes(30); // <-- FIX 1

            // 3. Simpan ke tabel pemesanan_tiket
            $pemesanan = PemesananTiket::create([
                'id_pengunjung'   => null,
                'id_staf'         => null,
                'id_kuota'        => $kuota->id_kuota,
                'kode_booking'    => $kodeBooking,                     // <-- FIX 4 (diaktifkan)
                'nama_pemesan'    => $validated['dewasa'][0]['nama'],
                'no_wa'         => $nomorWaLengkap,
                'email_pemesan' => !empty($validated['dewasa'][0]['email']) ? $validated['dewasa'][0]['email'] : null,
                'jam_kunjungan'   => $jamMulaiDb,
                'jumlah_tiket'    => $totalTiket,
                'total_biaya'     => $totalBiaya,
                'status_pesanan'  => 'pending',
                'batas_bayar'     => $batasBayar,
                'jenis_pemesanan' => 'online',
            ]);

            // 4. Simpan rincian dewasa
            foreach ($validated['dewasa'] as $dewasa) {
                DetailPemesanan::create([
                    'id_pemesanan'    => $pemesanan->id_pemesanan,
                    'id_harga'        => $kategoriDewasa?->id_harga,
                    'nama_pengunjung' => $dewasa['nama'],
                    'jenis_kelamin'   => $dewasa['kelamin'],
                    'umur'            => $dewasa['umur'],
                    'harga_dikenakan' => $hargaDewasa,
                    'agama'           => $normalizeAgama($dewasa['agama'] ?? null),
                    'warga_negara'    => !empty($dewasa['warga_negara']) ? $dewasa['warga_negara'] : 'WNI',
                ]);
            }

            // 5. Simpan rincian anak-anak
            foreach ($validated['anak'] ?? [] as $anak) {
                DetailPemesanan::create([
                    'id_pemesanan'    => $pemesanan->id_pemesanan,
                    'id_harga'        => $kategoriAnak?->id_harga,
                    'nama_pengunjung' => $anak['nama'],
                    'jenis_kelamin'   => $anak['kelamin'],
                    'umur'            => $anak['umur'],
                    'harga_dikenakan' => $hargaAnak,
                    'agama'           => $normalizeAgama($anak['agama'] ?? null),
                    'warga_negara'    => !empty($anak['warga_negara']) ? $anak['warga_negara'] : 'WNI',
                ]);
            }

            // 6. Kurangi sisa kuota harian yang diset pengelola
            $kuota->decrement('kuota_harian', $totalTiket); // <-- FIX 3

            // 7. Terbitkan satu kode unik e-ticket (status pending)
            ETicket::create([
                'id_pemesanan'  => $pemesanan->id_pemesanan,
                'kode_unik'     => $kodeBooking,
                'status_ticket' => 'pending',
            ]);

            // 8. Minta Snap Token ke Midtrans untuk percobaan ke-1 (-R1)
            $orderIdMidtrans = $kodeBooking . '-R1';
            $this->bootMidtrans();
            $snapToken = Snap::getSnapToken(
                $this->buildSnapParams($orderIdMidtrans, (int) $totalBiaya, $pemesanan)
            );

            // 9. Catat riwayat transaksi di tabel transaksi_pembayaran
            TransaksiPembayaran::create([
                'id_pemesanan'      => $pemesanan->id_pemesanan,
                'order_id_midtrans' => $orderIdMidtrans,
                'snap_token'        => $snapToken,
                'status_pembayaran' => 'pending',
                'jumlah_bayar'      => $totalBiaya,
                'waktu_transaksi'   => now(),
            ]);

            return [
                'snap_token'        => $snapToken,
                'kode_booking'      => $kodeBooking,
                'order_id_midtrans' => $orderIdMidtrans,
            ];
        });

        // Di luar DB::transaction, kembalikan JSON ke frontend
        return response()->json($result);
    }

    public function showETicket($kodeBooking)
    {
        $eTicket = ETicket::where('kode_unik', $kodeBooking)->first();

        if (!$eTicket) {
            return redirect()->route('tiket.create')
                ->with('error', 'Data e-ticket tidak ditemukan.');
        }

        $pemesanan = PemesananTiket::with(['detailPemesanan', 'kuota'])
            ->findOrFail($eTicket->id_pemesanan);

        $tanggalRaw = $pemesanan->kuota?->tanggal_kunjungan ?? now()->toDateString();
        $tanggalObj = Carbon::parse($tanggalRaw)->locale('id');
        $tanggalFormatted = $tanggalObj->translatedFormat('l, d F Y');

        $jamMulai = Carbon::parse($pemesanan->jam_kunjungan)->format('H.i');
        $jamDatang = $this->hitungJamDatang($jamMulai);
        $sesiOnly = "{$jamMulai} WITA";
        $sesiFormatted = "{$sesiOnly} · Datang pukul {$jamDatang}";

        $daftarPengunjung = [];
        $indexDewasa = 0;
        $indexAnak = 0;

        foreach ($pemesanan->detailPemesanan as $detail) {
            if ($detail->umur >= 5) {
                $kategori = $indexDewasa === 0
                    ? 'DEWASA UTAMA'
                    : 'DEWASA ' . $indexDewasa;
                $indexDewasa++;
            } else {
                $indexAnak++;
                $kategori = 'ANAK-ANAK ' . $indexAnak;
            }

            $daftarPengunjung[] = [
                'nama'     => $detail->nama_pengunjung,
                'kategori' => $kategori,
            ];
        }

        // Susun teks ringkasan jumlah pengunjung
        $rincianJumlah = ["{$indexDewasa} Dewasa"];
        if ($indexAnak > 0) {
            $rincianJumlah[] = "{$indexAnak} Anak-anak";
        }
        $totalPengunjungLabel = 'Total Pengunjung (' . implode(', ', $rincianJumlah) . ')';

        // HANYA 1 E-TICKET atas nama Pemesan Utama
        $tikets = [
            [
                'kode_tiket'        => $eTicket->kode_unik,
                'jenis_label'       => 'E-TICKET KUNJUNGAN',
                'total_pengunjung'  => $totalPengunjungLabel,
                'nama_pengunjung'   => $pemesanan->nama_pemesan,
                'tanggal_kunjungan' => $tanggalFormatted,
                'sesi_kunjungan'    => $sesiFormatted,
            ],
        ];

        $dataPemesanan = [
            'kode_tiket'        => $eTicket->kode_unik,
            'tanggal_kunjungan' => $tanggalFormatted,
            'sesi_kunjungan'    => $sesiOnly,
            'waktu_datang'      => $jamDatang,
            'total_pengunjung'  => $totalPengunjungLabel,
            'pengunjung'        => $daftarPengunjung,
        ];

        return view('tiket.e-ticket', [
            'dataPemesanan'    => $dataPemesanan,
            'kodeTiket'        => $eTicket->kode_unik,
            'tanggalKunjungan' => $tanggalFormatted,
            'sesiKunjungan'    => $sesiOnly,
            'waktuDatang'      => $jamDatang,
            'daftarPengunjung' => $daftarPengunjung,
            'pemesanan'        => $dataPemesanan,
            'pengunjungList'   => $daftarPengunjung,
            'kodeBooking'      => $eTicket->kode_unik,
            'tikets'           => $tikets,
        ]);
    }
    private function hitungJamDatang(string $jamKunjungan): string
    {
        $parts = preg_split('/[-–—]/u', $jamKunjungan);
        $jamMulai = trim($parts[0] ?? '08.00');
        $jamMulai = preg_replace('/[^0-9.:]/', '', $jamMulai);
        $jamMulai = str_replace(':', '.', $jamMulai);

        try {
            return Carbon::createFromFormat('H.i', $jamMulai)
                ->subMinutes(30)
                ->format('H.i') . ' WITA';
        } catch (\Throwable $e) {
            return '30 menit sebelum sesi';
        }
    }

//kepadatan pada jumlah tiket 
public function cekKepadatanSlot(Request $request)
{
    $tanggal = $request->query('tanggal');

    $slots = [
        '08:00:00' => '08.00 – 09.00',
        '09:00:00' => '09.00 – 10.00',
        '10:00:00' => '10.00 – 11.00',
        '11:00:00' => '11.00 – 12.00',
        '13:00:00' => '13.00 – 14.00',
        '15:00:00' => '15.00 – 16.00',
        '17:00:00' => '17.00 – 18.00',
    ];

    $kuota = KuotaHarian::where('tanggal_kunjungan', $tanggal)->first();
    $kuotaAwal = (int) ($kuota->kuota_awal ?? 0);
    $jumlahSlot = count($slots);

    // Bagi rata kuota_awal ke 4 slot (pakai intdiv agar bulat, sisa masuk ke slot awal)
    $kapasitasDasar = $kuotaAwal > 0 ? intdiv($kuotaAwal, $jumlahSlot) : 0;
    $sisaBagi = $kuotaAwal > 0 ? $kuotaAwal % $jumlahSlot : 0;

    // Hitung jumlah tiket terpesan per jam_kunjungan (hanya yang paid/pending)
    $terpesanPerJam = [];
    if ($kuota) {
        $terpesanPerJam = PemesananTiket::where('id_kuota', $kuota->id_kuota)
            ->whereIn('status_pesanan', ['paid', 'pending', 'lunas']) // sesuaikan dengan status di DB-mu
            ->selectRaw('jam_kunjungan, SUM(jumlah_tiket) as total')
            ->groupBy('jam_kunjungan')
            ->pluck('total', 'jam_kunjungan')
            ->toArray();
    }

    $hasil = [];
    $index = 0;

    foreach ($slots as $jamDb => $label) {
        $kapasitasSlot = $kapasitasDasar + ($index < $sisaBagi ? 1 : 0);
        $terpesan = (int) ($terpesanPerJam[$jamDb] ?? 0);
        $persen = $kapasitasSlot > 0 ? ($terpesan / $kapasitasSlot) * 100 : 0;

        if ($kapasitasSlot === 0 || $persen < 60) {
            $status = 'Sepi';
        } elseif ($persen < 100) {
            $status = 'Ramai';
        } else {
            $status = 'Padat';
        }

        $hasil[] = [
            'jam_db'    => $jamDb,
            'label'     => $label,
            'terpesan'  => $terpesan,
            'kapasitas' => $kapasitasSlot,
            'status'    => $status,
        ];

        $index++;
    }

    return response()->json([
        'tanggal'    => $tanggal,
        'kuota_awal' => $kuotaAwal,
        'slots'      => $hasil,
    ]);
}

    //MIDTRANS 
private function bootMidtrans(): void
{
    MidtransConfig::$serverKey    = config('midtrans.server_key');
    MidtransConfig::$isProduction = config('midtrans.is_production');
    MidtransConfig::$isSanitized  = config('midtrans.is_sanitized');
    MidtransConfig::$is3ds        = config('midtrans.is_3ds');
}

private function buildSnapParams(string $orderId, int $amount, PemesananTiket $pemesanan): array
{
    $customer = [
        'first_name' => $pemesanan->nama_pemesan,
        'phone'      => $pemesanan->no_wa,
    ];

    if (!empty($pemesanan->email_pemesan)) {
        $customer['email'] = $pemesanan->email_pemesan;
    }

    return [
        'transaction_details' => [
            'order_id'     => $orderId,
            'gross_amount' => $amount,
        ],
        'customer_details' => $customer,
        'expiry' => [
            'unit'     => 'minutes',
            'duration' => 30,
        ],
    ];
}

private function refundQuota(PemesananTiket $pemesanan): void
{
    $kuota = KuotaHarian::where('id_kuota', $pemesanan->id_kuota)->lockForUpdate()->first();
    if (!$kuota) {
        return;
    }

    $newQuota = $kuota->kuota_harian + $pemesanan->jumlah_tiket;
    if ($kuota->kuota_awal !== null) {
        $newQuota = min((int) $kuota->kuota_awal, $newQuota);
    }

    $kuota->update(['kuota_harian' => $newQuota]);
}

private function applyMidtransStatus(string $orderId, array $payload): ?PemesananTiket
{
    return DB::transaction(function () use ($orderId, $payload) {
        $transaksi = TransaksiPembayaran::where('order_id_midtrans', $orderId)
            ->lockForUpdate()
            ->first();

        if (!$transaksi) {
            return null;
        }

        $pemesanan = PemesananTiket::where('id_pemesanan', $transaksi->id_pemesanan)
            ->lockForUpdate()
            ->first();

        if (!$pemesanan) {
            return null;
        }

        $txStatus    = $payload['transaction_status'] ?? '';
        $fraudStatus = $payload['fraud_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? $transaksi->metode;
        $txId        = $payload['transaction_id'] ?? $transaksi->transaction_id_midtrans;

        $mapped = match ($txStatus) {
            'settlement' => 'paid',
            'capture'    => ($fraudStatus === 'challenge') ? 'pending' : 'paid',
            'pending'    => 'pending',
            'deny', 'failure' => 'failed',
            'cancel'     => 'cancelled',
            'expire'     => 'expired',
            default      => $transaksi->status_pembayaran,
        };

        $updateTx = [
            'transaction_id_midtrans' => $txId,
            'metode'                  => $paymentType,
            'status_pembayaran'       => $mapped,
            'payload_midtrans'        => $payload,
        ];

        if ($mapped === 'paid' && !$transaksi->waktu_bayar) {
            $updateTx['waktu_bayar'] = now();
        }

        if (in_array($mapped, ['failed', 'cancelled', 'expired'], true)) {
            $updateTx['alasan_gagal'] = $payload['status_message']
                ?? "Transaksi Midtrans berstatus: {$txStatus}";
        }

        $transaksi->update($updateTx);

        // Jika sukses bayar
        if ($mapped === 'paid') {
            if ($pemesanan->status_pesanan !== 'paid') {
                // Jika sebelumnya sempat dibatalkan & kuota sudah dikembalikan, coba tahan ulang kuota
                if (in_array($pemesanan->status_pesanan, ['failed', 'cancelled', 'expired'], true)) {
                    $kuota = KuotaHarian::where('id_kuota', $pemesanan->id_kuota)->lockForUpdate()->first();
                    if ($kuota && $kuota->kuota_harian >= $pemesanan->jumlah_tiket) {
                        $kuota->decrement('kuota_harian', $pemesanan->jumlah_tiket);
                    } else {
                        Log::warning('Pembayaran terlambat diterima saat kuota sudah habis', [
                            'kode_booking' => $pemesanan->kode_booking,
                            'order_id'     => $orderId,
                        ]);
                    }
                }

                $pemesanan->update(['status_pesanan' => 'paid']);
                ETicket::where('id_pemesanan', $pemesanan->id_pemesanan)
                    ->update(['status_ticket' => 'valid']);
            }

            return $pemesanan;
        }

        // Jika gagal / batal / kedaluwarsa: hanya batalkan pesanan jika masih pending DAN ini percobaan terbaru
        if (in_array($mapped, ['failed', 'cancelled', 'expired'], true)) {
            $latestTxId = TransaksiPembayaran::where('id_pemesanan', $pemesanan->id_pemesanan)
                ->max('id_transaksi');

            if ($pemesanan->status_pesanan === 'pending' && $latestTxId === $transaksi->id_transaksi) {
                $this->refundQuota($pemesanan);
                $pemesanan->update(['status_pesanan' => $mapped]);
                ETicket::where('id_pemesanan', $pemesanan->id_pemesanan)
                    ->update(['status_ticket' => 'invalid']);
            }
        }

        return $pemesanan;
    });
}

public function retryPayment(Request $request, string $kodeBooking)
    {
        $forceNew = $request->boolean('force_new', true);
        $this->bootMidtrans();

        return DB::transaction(function () use ($kodeBooking, $forceNew) {
            $pemesanan = PemesananTiket::where('kode_booking', $kodeBooking)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pemesanan->status_pesanan === 'paid') {
                return response()->json([
                    'already_paid' => true,
                    'redirect_url' => route('tiket.e-ticket', ['kodeBooking' => $kodeBooking]),
                ]);
            }

            $latestTx = TransaksiPembayaran::where('id_pemesanan', $pemesanan->id_pemesanan)
                ->orderByDesc('id_transaksi')
                ->lockForUpdate()
                ->first();

            // Cek status terbaru ke Midtrans agar transaksi yang sudah lunas tidak dibuatkan token baru
            if ($latestTx && $latestTx->order_id_midtrans && $latestTx->status_pembayaran === 'pending') {
                try {
                    $remote = json_decode(json_encode(Transaction::status($latestTx->order_id_midtrans)), true);
                    if (is_array($remote) && in_array($remote['transaction_status'] ?? '', ['settlement', 'capture'], true)) {
                        $this->applyMidtransStatus($latestTx->order_id_midtrans, $remote);
                        return response()->json([
                            'already_paid' => true,
                            'redirect_url' => route('tiket.e-ticket', ['kodeBooking' => $kodeBooking]),
                        ]);
                    }
                } catch (\Throwable $e) {
                    // Abaikan jika transaksi belum pernah dipilih di Snap (404)
                }

                // Jika user hanya menutup popup (bukan ganti metode), gunakan snap_token yang sama
                if (!$forceNew && !empty($latestTx->snap_token)) {
                    return response()->json([
                        'snap_token'        => $latestTx->snap_token,
                        'kode_booking'      => $kodeBooking,
                        'order_id_midtrans' => $latestTx->order_id_midtrans,
                    ]);
                }

                // Jika ganti metode, batalkan order_id lama di Midtrans & tandai cancelled di DB
                try {
                    Transaction::cancel($latestTx->order_id_midtrans);
                } catch (\Throwable $e) {
                    // Aman diabaikan jika di Midtrans transaksi belum terbentuk (404)
                }

                $latestTx->update([
                    'status_pembayaran' => 'cancelled',
                    'alasan_gagal'      => 'Pengguna memilih metode pembayaran lain',
                ]);
            }

            // Jika sebelumnya pesanan sudah gagal/batal/expired (kuota sudah dikembalikan), tahan ulang kuota
            if (in_array($pemesanan->status_pesanan, ['failed', 'cancelled', 'expired'], true)) {
                $kuota = KuotaHarian::where('id_kuota', $pemesanan->id_kuota)
                    ->lockForUpdate()
                    ->first();

                if (!$kuota || $kuota->kuota_harian < $pemesanan->jumlah_tiket) {
                    return response()->json([
                        'message' => 'Maaf, kuota untuk tanggal kunjungan ini sudah penuh.',
                    ], 422);
                }

                $kuota->decrement('kuota_harian', $pemesanan->jumlah_tiket);
            }

            $attemptNumber = TransaksiPembayaran::where('id_pemesanan', $pemesanan->id_pemesanan)->count() + 1;
            $newOrderId    = "{$kodeBooking}-R{$attemptNumber}";

            $snapToken = Snap::getSnapToken(
                $this->buildSnapParams($newOrderId, (int) $pemesanan->total_biaya, $pemesanan)
            );

            TransaksiPembayaran::create([
                'id_pemesanan'      => $pemesanan->id_pemesanan,
                'order_id_midtrans' => $newOrderId,
                'snap_token'        => $snapToken,
                'status_pembayaran' => 'pending',
                'jumlah_bayar'      => $pemesanan->total_biaya,
                'waktu_transaksi'   => now(),
            ]);

            $pemesanan->update([
                'status_pesanan' => 'pending',
                'batas_bayar'    => now()->addMinutes(30),
            ]);

            ETicket::where('id_pemesanan', $pemesanan->id_pemesanan)
                ->update(['status_ticket' => 'pending']);

            return response()->json([
                'snap_token'        => $snapToken,
                'kode_booking'      => $kodeBooking,
                'order_id_midtrans' => $newOrderId,
            ]);
        });
    }

    public function recordClientFailure(Request $request, string $kodeBooking)
    {
        $pemesanan = PemesananTiket::where('kode_booking', $kodeBooking)->firstOrFail();
        $orderId   = $request->input('order_id_midtrans');
        $reason    = $request->input('reason', 'Pembayaran gagal di jendela Snap');

        if (!$orderId || $pemesanan->status_pesanan === 'paid') {
            return response()->json(['ok' => true]);
        }

        $this->bootMidtrans();
        try {
            $remote = json_decode(json_encode(Transaction::status($orderId)), true);
            if (is_array($remote) && isset($remote['transaction_status'])) {
                $this->applyMidtransStatus($orderId, $remote);
                return response()->json(['ok' => true, 'source' => 'midtrans_api']);
            }
        } catch (\Throwable $e) {
            // Fallback khusus localhost jika Midtrans belum mencatat transaksi
        }

        DB::transaction(function () use ($pemesanan, $orderId, $reason) {
            $tx = TransaksiPembayaran::where('id_pemesanan', $pemesanan->id_pemesanan)
                ->where('order_id_midtrans', $orderId)
                ->lockForUpdate()
                ->first();

            if ($tx && $tx->status_pembayaran === 'pending') {
                $tx->update([
                    'status_pembayaran' => 'failed',
                    'alasan_gagal'      => $reason,
                ]);

                $latestTxId = TransaksiPembayaran::where('id_pemesanan', $pemesanan->id_pemesanan)->max('id_transaksi');
                if ($pemesanan->status_pesanan === 'pending' && $latestTxId === $tx->id_transaksi) {
                    $this->refundQuota($pemesanan);
                    $pemesanan->update(['status_pesanan' => 'failed']);
                    ETicket::where('id_pemesanan', $pemesanan->id_pemesanan)
                        ->update(['status_ticket' => 'invalid']);
                }
            }
        });

        return response()->json(['ok' => true, 'source' => 'client_fallback']);
    }

    public function paymentSuccess(string $kodeBooking)
    {
        $pemesanan = PemesananTiket::where('kode_booking', $kodeBooking)->firstOrFail();

        if ($pemesanan->status_pesanan === 'paid') {
            return redirect()->route('tiket.e-ticket', ['kodeBooking' => $kodeBooking]);
        }

        $latestTx = TransaksiPembayaran::where('id_pemesanan', $pemesanan->id_pemesanan)
            ->orderByDesc('id_transaksi')
            ->first();

        if ($latestTx && $latestTx->order_id_midtrans) {
            $this->bootMidtrans();
            try {
                $remote = json_decode(json_encode(Transaction::status($latestTx->order_id_midtrans)), true);
                if (is_array($remote)) {
                    $pemesanan = $this->applyMidtransStatus($latestTx->order_id_midtrans, $remote) ?? $pemesanan;
                }
            } catch (\Throwable $e) {
                Log::error('Gagal verifikasi status Midtrans: ' . $e->getMessage());
            }
        }

        if ($pemesanan->status_pesanan === 'paid') {
            return redirect()->route('tiket.e-ticket', ['kodeBooking' => $kodeBooking]);
        }

        return redirect()->route('tiket.create')
            ->with('warning', 'Pembayaran belum terkonfirmasi lunas. Silakan cek atau pilih metode pembayaran lain.');
    }

    public function callback(Request $request)
    {
        $payload      = $request->all();
        $orderId      = (string) ($payload['order_id'] ?? '');
        $statusCode   = (string) ($payload['status_code'] ?? '');
        $grossAmount  = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        $expectedSignature = hash(
            'sha512',
            $orderId . $statusCode . $grossAmount . config('midtrans.server_key')
        );

        if (!$orderId || !hash_equals($expectedSignature, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $pemesanan = $this->applyMidtransStatus($orderId, $payload);
        if (!$pemesanan) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json(['message' => 'Callback processed']);
    }
}



