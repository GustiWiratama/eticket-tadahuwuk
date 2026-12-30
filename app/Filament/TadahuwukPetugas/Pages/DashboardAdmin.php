<?php

namespace App\Filament\TadahuwukPetugas\Pages;

use BackedEnum;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use UnitEnum;

class DashboardAdmin extends BaseDashboard
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationLabel = 'Dashboard Utama';

    protected static string | UnitEnum | null $navigationGroup = 'Menu Utama';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.petugas.dashboard-admin';

    public string $kodeTiket = '';

    public ?string $errorMessage = null;

    public string $activeTab = 'semua';

    public int $page = 1;

    public int $perPage = 7;

    // State Modal Konfirmasi Rombongan
    public bool $showModal = false;

    public array $ticketDetail = [];

    public array $selectedDetails = [];

    // State Modal Detail Pengunjung / Rombongan
    public bool $showDetailModal = false;

    public array $detailModalData = [];

    public function getExtraBodyAttributes(): array
    {
        return ['class' => 'tu-custom-dashboard-page'];
    }

    public function validasiTiket(): void
    {
        $this->cariTiket();
    }

    public function cariTiket(): void
    {
        $this->errorMessage = null;
        $raw = strtoupper(trim($this->kodeTiket));
        $suffix = preg_replace('/^TU-?/', '', $raw);
        $suffix = preg_replace('/[^0-9]/', '', $suffix);

        if ($suffix === '') {
            $this->errorMessage = 'Masukkan angka kode tiket setelah TU-.';
            return;
        }

        $kode = 'TU-' . $suffix;

        $eTicket = DB::table('e_ticket')
            ->whereRaw('UPPER(kode_unik) = ?', [$kode])
            ->first();

        if (! $eTicket) {
            $this->errorMessage = "Kode tiket \"{$kode}\" tidak ditemukan. Periksa kembali karakter pada e-tiket.";
            return;
        }

        $eTicketArr = (array) $eTicket;
        $pemesanan = DB::table('pemesanan_tiket')
            ->where('id_pemesanan', $eTicket->id_pemesanan)
            ->first();

        if (! $pemesanan) {
            $this->errorMessage = 'Data pemesanan untuk tiket ini tidak ditemukan.';
            return;
        }

        $pemesananArr = (array) $pemesanan;
        $today = now()->timezone('Asia/Makassar')->toDateString();

        $tanggalKunjungan = $today;
        if (! empty($pemesananArr['id_kuota']) && Schema::hasTable('kuota_harian')) {
            $kuota = DB::table('kuota_harian')->where('id_kuota', $pemesananArr['id_kuota'])->first();
            if ($kuota) {
                $kArr = (array) $kuota;
                $tanggalKunjungan = $kArr['tanggal_kunjungan'] ?? $today;
            }
        } elseif (! empty($pemesananArr['tanggal_pemesanan'])) {
            $tanggalKunjungan = Carbon::parse($pemesananArr['tanggal_pemesanan'], 'Asia/Makassar')->toDateString();
        }

        $pengunjungArr = [];
        if (! empty($pemesananArr['id_pengunjung']) && Schema::hasTable('pengunjung')) {
            $pengunjung = DB::table('pengunjung')
                ->where('id_pengunjung', $pemesananArr['id_pengunjung'])
                ->first();
            $pengunjungArr = $pengunjung ? (array) $pengunjung : [];
        }

        $details = DB::table('detail_pemesanan')
            ->where('id_pemesanan', $eTicket->id_pemesanan)
            ->orderBy('id_detail')
            ->get();

        if ($details->isEmpty()) {
            $this->errorMessage = 'Rincian pengunjung pada tiket ini kosong.';
            return;
        }

        $hargaMap = Schema::hasTable('harga_tiket')
            ? DB::table('harga_tiket')->get()->keyBy('id_harga')
            : collect();

        $verifikasiMap = Schema::hasTable('verifikasi_kedatangan')
            ? DB::table('verifikasi_kedatangan')
                ->whereIn('id_detail', $details->pluck('id_detail'))
                ->get()
                ->keyBy('id_detail')
            : collect();

        $noWaUtama = $this->extractPhone($pemesananArr) ?? $this->extractPhone($pengunjungArr);

        $anggotaList = [];
        $belumMasukIds = [];

        foreach ($details as $idx => $row) {
            $d = (array) $row;
            $idDetail = $d['id_detail'];
            $hargaRow = isset($d['id_harga'], $hargaMap[$d['id_harga']]) ? (array) $hargaMap[$d['id_harga']] : [];
            $verifRow = isset($verifikasiMap[$idDetail]) ? (array) $verifikasiMap[$idDetail] : null;

            $sudahMasuk = $verifRow !== null;
            if (! $sudahMasuk) {
                $belumMasukIds[] = $idDetail;
            }

            $usia = (int) ($d['umur'] ?? $d['usia'] ?? 0);
            $hargaNominal = (int) ($d['harga_dikenakan'] ?? $d['harga_satuan'] ?? $d['subtotal'] ?? $hargaRow['harga'] ?? ($usia < 5 ? 0 : 15000));
            $kategori = $hargaRow['nama_kategori'] ?? $hargaRow['kategori'] ?? ($hargaNominal === 0 ? 'Anak' : 'Reguler');

            $waktuVerifRaw = $verifRow
                ? ($verifRow['waktu_verifikasi'] ?? $verifRow['waktu_masuk'] ?? $verifRow['created_at'] ?? now()->timezone('Asia/Makassar')->toDateTimeString())
                : null;

            $anggotaList[] = [
                'id_detail' => $idDetail,
                'urutan' => str_pad((string) $idx, 2, '0', STR_PAD_LEFT),
                'nama' => $d['nama_pengunjung'] ?? $d['nama_lengkap'] ?? $d['nama'] ?? 'Pengunjung',
                'no_wa' => $this->extractPhone($d) ?? $noWaUtama ?? '-',
                'jenis_kelamin' => $d['jenis_kelamin'] ?? '-',
                'usia' => $usia,
                'agama' => $d['agama'] ?? '-',
                'warga_negara' => $d['warga_negara'] ?? 'WNI',
                'kategori' => $kategori,
                'harga' => $hargaNominal,
                'sudah_masuk' => $sudahMasuk,
                'waktu_masuk' => $waktuVerifRaw
                    ? Carbon::parse($waktuVerifRaw, 'Asia/Makassar')->format('H.i') . ' WITA'
                    : null,
            ];
        }

        $jumlahMasuk = count($anggotaList) - count($belumMasukIds);
        $statusTiket = strtolower((string) ($eTicketArr['status_tiket'] ?? $eTicketArr['status'] ?? 'aktif'));

        if (empty($belumMasukIds)) {
            $this->errorMessage = "Seluruh pengunjung pada kode tiket {$kode} sudah masuk sebelumnya.";
            return;
        }

        if ($jumlahMasuk === 0 && (in_array($statusTiket, ['kadaluarsa', 'expired', 'batal', 'nonaktif'], true) || $tanggalKunjungan < $today)) {
            $this->errorMessage = "Tiket {$kode} sudah kadaluarsa sehingga tidak dapat digunakan untuk masuk.";
            return;
        }

        $pemesanUtama = $anggotaList[0];
        $rombongan = array_slice($anggotaList, 1);

        $waktuPesanRaw = $pemesananArr['tanggal_pemesanan']
            ?? $pemesananArr['waktu_pemesanan']
            ?? $pemesananArr['created_at']
            ?? ($tanggalKunjungan . ' ' . ($pemesananArr['jam_kunjungan'] ?? '08:00:00'));

        $waktuPesanFormatted = Carbon::parse($waktuPesanRaw, 'Asia/Makassar')
            ->locale('id')
            ->translatedFormat('d M Y, H:i') . ' WITA';

        $totalBayar = (int) ($pemesananArr['total_biaya'] ?? $pemesananArr['total_bayar'] ?? $pemesananArr['total_harga'] ?? collect($anggotaList)->sum('harga'));

        $namaPemesan = (! empty($pemesananArr['nama_pemesan']) && $pemesananArr['nama_pemesan'] !== '-')
            ? $pemesananArr['nama_pemesan']
            : ($pengunjungArr['nama_lengkap'] ?? $pengunjungArr['nama'] ?? $pemesanUtama['nama']);

        $this->ticketDetail = [
            'id_ticket' => $eTicketArr['id_ticket'] ?? null,
            'id_pemesanan' => $eTicket->id_pemesanan,
            'kode' => $eTicket->kode_unik,
            'nama_pemesan' => $namaPemesan,
            'waktu_pesan' => $waktuPesanFormatted,
            'jumlah_tiket' => count($anggotaList),
            'total_bayar' => $totalBayar,
            'metode' => $this->getMetodePembayaran((int) $eTicket->id_pemesanan),
            'pemesan' => $pemesanUtama,
            'rombongan' => $rombongan,
            'has_anak_gratis' => collect($anggotaList)->contains(fn ($a) => $a['harga'] === 0),
        ];

        $this->selectedDetails = ! $pemesanUtama['sudah_masuk']
            ? [$pemesanUtama['id_detail']]
            : [$belumMasukIds[0]];

        $this->showModal = true;
    }

    public function toggleDetail(int $idDetail): void
    {
        if (in_array($idDetail, $this->selectedDetails, true)) {
            $this->selectedDetails = array_values(array_diff($this->selectedDetails, [$idDetail]));
        } else {
            $this->selectedDetails[] = $idDetail;
        }
    }

    public function validasiTerpilih(): void
    {
        if (empty($this->selectedDetails)) {
            Notification::make()
                ->title('Pilih minimal satu pengunjung untuk divalidasi.')
                ->warning()
                ->send();
            return;
        }

        $this->simpanVerifikasi($this->selectedDetails);
    }

    public function validasiSemua(): void
    {
        if (empty($this->ticketDetail)) {
            return;
        }

        $semuaBelumMasuk = [];
        if (! $this->ticketDetail['pemesan']['sudah_masuk']) {
            $semuaBelumMasuk[] = $this->ticketDetail['pemesan']['id_detail'];
        }
        foreach ($this->ticketDetail['rombongan'] as $anggota) {
            if (! $anggota['sudah_masuk']) {
                $semuaBelumMasuk[] = $anggota['id_detail'];
            }
        }

        $this->simpanVerifikasi($semuaBelumMasuk);
    }

    protected function simpanVerifikasi(array $detailIds): void
    {
        if (empty($detailIds) || empty($this->ticketDetail)) {
            return;
        }

        $columns = Schema::getColumnListing('verifikasi_kedatangan');
        $stafCols = Schema::hasTable('staf_internal') ? Schema::getColumnListing('staf_internal') : [];
        $stafPk = in_array('id_staf', $stafCols, true) ? 'id_staf' : 'id';
        $stafId = Auth::id() ?? (! empty($stafCols) ? DB::table('staf_internal')->value($stafPk) : null);
        $nowWita = now()->timezone('Asia/Makassar');

        $statusKehadiranVal = 'hadir';
        if (in_array('status_kehadiran', $columns, true)) {
            $colInfo = collect(DB::select("SHOW COLUMNS FROM `verifikasi_kedatangan` WHERE Field = 'status_kehadiran'"))->first();
            $typeStr = strtolower((string) ($colInfo->Type ?? ''));
            if (str_starts_with($typeStr, 'enum(')) {
                if (str_contains($typeStr, "'hadir'")) {
                    $statusKehadiranVal = 'hadir';
                } elseif (str_contains($typeStr, "'sudah_masuk'")) {
                    $statusKehadiranVal = 'sudah_masuk';
                } elseif (str_contains($typeStr, "'masuk'")) {
                    $statusKehadiranVal = 'masuk';
                } else {
                    preg_match("/'([^']+)'/", (string) ($colInfo->Type ?? ''), $m);
                    $statusKehadiranVal = $m[1] ?? 'hadir';
                }
            }
        }

        DB::transaction(function () use ($detailIds, $columns, $stafId, $nowWita, $statusKehadiranVal) {
            foreach ($detailIds as $idDetail) {
                if (DB::table('verifikasi_kedatangan')->where('id_detail', $idDetail)->exists()) {
                    continue;
                }

                $insertData = ['id_detail' => $idDetail];
                if (in_array('id_staf', $columns, true) && $stafId) {
                    $insertData['id_staf'] = $stafId;
                }
                foreach (['waktu_verifikasi', 'waktu_masuk', 'tanggal_verifikasi', 'created_at', 'updated_at'] as $timeCol) {
                    if (in_array($timeCol, $columns, true)) {
                        $insertData[$timeCol] = $nowWita->toDateTimeString();
                    }
                }
                if (in_array('status_kehadiran', $columns, true)) {
                    $insertData['status_kehadiran'] = $statusKehadiranVal;
                }
                if (in_array('status_verifikasi', $columns, true)) {
                    $insertData['status_verifikasi'] = $statusKehadiranVal;
                }

                DB::table('verifikasi_kedatangan')->insert($insertData);
            }
        });

        $jumlahValid = count($detailIds);
        $kode = $this->ticketDetail['kode'];

        Notification::make()
            ->title('Kehadiran Berhasil Divalidasi')
            ->body("{$jumlahValid} pengunjung pada tiket {$kode} telah dicatat masuk pukul {$nowWita->format('H.i')} WITA.")
            ->success()
            ->send();

        $this->tutupModal();
        $this->kodeTiket = '';
    }

    public function tutupModal(): void
    {
        $this->showModal = false;
        $this->ticketDetail = [];
        $this->selectedDetails = [];
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->page = 1;
    }

    public function gotoPage(int $page): void
    {
        $this->page = max(1, $page);
    }

    public function getDashboardDataProperty(): array
    {
        $now = now()->timezone('Asia/Makassar')->locale('id');
        $today = $now->toDateString();

        // Tarif dewasa dari tabel harga_tiket (fallback 15.000)
        $hargaDewasa = 15000;
        if (Schema::hasTable('harga_tiket')) {
            $hargaRow = DB::table('harga_tiket')->where('harga', '>', 0)->orderBy('umur_min')->first();
            if ($hargaRow) {
                $hargaDewasa = (int) ((array) $hargaRow)['harga'];
            }
        }

        // Kapasitas kuota hari ini dari tabel kuota_harian (fallback 100)
        $kuotaMaks = 100;
        if (Schema::hasTable('kuota_harian') && Schema::hasColumn('kuota_harian', 'tanggal_kunjungan')) {
            $kuotaRow = DB::table('kuota_harian')->where('tanggal_kunjungan', $today)->first();
            if ($kuotaRow) {
                $kArr = (array) $kuotaRow;
                $kuotaMaks = (int) ($kArr['kuota_harian'] ?? $kArr['kuota_maksimal'] ?? $kArr['kapasitas'] ?? $kArr['total_kuota'] ?? $kArr['kuota'] ?? 100);
            }
        }

        if (! Schema::hasTable('e_ticket') || ! Schema::hasTable('pemesanan_tiket')) {
            return [
                'tanggalLabel' => $now->translatedFormat('l, d F Y'),
                'updatedTime' => $now->format('H.i') . ' WITA',
                'stats' => [
                    'sudah_masuk' => 0,
                    'belum_masuk' => 0,
                    'pendapatan' => 0,
                    'tiket_terjual' => 0,
                    'harga_dewasa' => $hargaDewasa,
                    'kuota_maks' => $kuotaMaks,
                    'persen_kuota' => 0,
                    'sisa_kuota' => $kuotaMaks,
                ],
                'kepadatan' => [
                    'jumlah' => 0,
                    'label' => 'Sepi',
                    'persen' => 0,
                    'warna' => '#1f6e43',
                ],
                'totalPemesanan' => 0,
                'totalTiket' => 0,
                'counts' => ['semua' => 0, 'aktif' => 0, 'sudah_masuk' => 0, 'belum_masuk' => 0, 'kadaluarsa' => 0],
                'items' => [],
                'totalItems' => 0,
                'totalPages' => 1,
                'currentPage' => 1,
                'from' => 0,
                'to' => 0,
            ];
        }

        $hasKuota = Schema::hasTable('kuota_harian') && Schema::hasColumn('pemesanan_tiket', 'id_kuota');
        $hasPengunjung = Schema::hasTable('pengunjung') && Schema::hasColumn('pemesanan_tiket', 'id_pengunjung');

        $query = DB::table('e_ticket')
            ->join('pemesanan_tiket', 'e_ticket.id_pemesanan', '=', 'pemesanan_tiket.id_pemesanan');

        $selects = ['e_ticket.*', 'pemesanan_tiket.*'];

        if ($hasKuota) {
            $query->leftJoin('kuota_harian', 'pemesanan_tiket.id_kuota', '=', 'kuota_harian.id_kuota');
            if (Schema::hasColumn('kuota_harian', 'tanggal_kunjungan')) {
                $selects[] = 'kuota_harian.tanggal_kunjungan';
            }
        }

        if ($hasPengunjung) {
            $query->leftJoin('pengunjung', 'pemesanan_tiket.id_pengunjung', '=', 'pengunjung.id_pengunjung');
            $pengunjungCols = Schema::getColumnListing('pengunjung');
            if (in_array('nama_lengkap', $pengunjungCols, true)) {
                $selects[] = 'pengunjung.nama_lengkap as nama_akun';
            } elseif (in_array('nama', $pengunjungCols, true)) {
                $selects[] = 'pengunjung.nama as nama_akun';
            }
            if (in_array('email', $pengunjungCols, true)) {
                $selects[] = 'pengunjung.email as email_akun';
            }
            foreach ($pengunjungCols as $hpCol) {
                if ($this->isPhoneColumn($hpCol)) {
                    $selects[] = "pengunjung.{$hpCol} as hp_akun_{$hpCol}";
                }
            }
        }

        $rows = $query->select($selects)
            ->orderByDesc('pemesanan_tiket.id_pemesanan')
            ->get();

        $allDetails = Schema::hasTable('detail_pemesanan')
            ? DB::table('detail_pemesanan')->orderBy('id_detail')->get()->groupBy('id_pemesanan')
            : collect();

        $allVerif = Schema::hasTable('verifikasi_kedatangan')
            ? DB::table('verifikasi_kedatangan')->get()->keyBy('id_detail')
            : collect();

        $this->metodeMapCache = $this->loadMetodePembayaranMap();

        $todayMapped = $rows->map(function ($r) use ($allDetails, $allVerif, $today) {
            $arr = (array) $r;
            $idPemesanan = $arr['id_pemesanan'];
            $details = $allDetails->get($idPemesanan, collect());
            $firstDetail = $details->first() ? (array) $details->first() : [];

            $tanggalKunjungan = $arr['tanggal_kunjungan']
                ?? $arr['tanggal_berkunjung']
                ?? (! empty($arr['tanggal_pemesanan']) ? Carbon::parse($arr['tanggal_pemesanan'], 'Asia/Makassar')->toDateString() : $today);

            $waktuPesanRaw = $arr['tanggal_pemesanan']
                ?? $arr['waktu_pemesanan']
                ?? $arr['created_at']
                ?? ($tanggalKunjungan . ' ' . ($arr['jam_kunjungan'] ?? '08:00:00'));

            $carbonPesan = Carbon::parse($waktuPesanRaw, 'Asia/Makassar')->locale('id');

            $jumlahTiket = max(1, $details->count());
            $jumlahMasuk = 0;
            $waktuMasuk = null;

            foreach ($details as $d) {
                $dArr = (array) $d;
                if (isset($allVerif[$dArr['id_detail']])) {
                    $jumlahMasuk++;
                    $vArr = (array) $allVerif[$dArr['id_detail']];
                    $tRaw = $vArr['waktu_verifikasi'] ?? $vArr['waktu_masuk'] ?? $vArr['tanggal_verifikasi'] ?? $vArr['created_at'] ?? null;
                    if ($tRaw && ! $waktuMasuk) {
                        $waktuMasuk = Carbon::parse($tRaw, 'Asia/Makassar')->format('H.i') . ' WITA';
                    }
                }
            }

            $statusDb = strtolower((string) ($arr['status_tiket'] ?? $arr['status'] ?? 'aktif'));
            if ($jumlahMasuk >= $jumlahTiket) {
                $status = 'sudah_masuk';
            } elseif ($jumlahMasuk > 0) {
                $status = 'sebagian';
            } elseif (in_array($statusDb, ['kadaluarsa', 'expired', 'batal', 'nonaktif'], true) || $tanggalKunjungan < $today) {
                $status = 'kadaluarsa';
            } else {
                $status = 'belum_masuk';
            }

            $namaPengunjung = (! empty($arr['nama_pemesan']) && $arr['nama_pemesan'] !== '-')
                ? $arr['nama_pemesan']
                : ($arr['nama_akun']
                    ?? $firstDetail['nama_pengunjung']
                    ?? $firstDetail['nama_lengkap']
                    ?? $firstDetail['nama']
                    ?? 'Pengunjung');

            $kontak = $arr['email_akun'] ?? null;
            if (! $kontak || str_ends_with($kontak, '@loket.tadahuwuk.id')) {
                $noHp = $this->extractPhone($arr) ?? $this->extractPhone($firstDetail);
                $kontak = $noHp ? 'WA: ' . $noHp : ($kontak ?? '-');
            }

            return [
                'id_pemesanan' => $idPemesanan,
                'kode' => $arr['kode_unik'] ?? '-',
                'nama' => $namaPengunjung,
                'email' => $kontak,
                'tanggal_kunjungan' => $tanggalKunjungan,
                'waktu_pesan' => $carbonPesan->translatedFormat('d M Y') . ' · ' . $carbonPesan->format('H.i') . ' WITA',
                'jumlah' => $jumlahTiket,
                'jumlah_masuk' => $jumlahMasuk,
                'total' => (int) ($arr['total_biaya'] ?? $arr['total_bayar'] ?? $arr['total_harga'] ?? 0),
                'metode' => $this->getMetodePembayaran((int) $idPemesanan),
                'waktu_masuk' => $waktuMasuk,
                'status' => $status,
            ];
        })->filter(fn ($item) => $item['tanggal_kunjungan'] === $today)->values();

        // Hitung 4 Kartu Statistik Hari Ini
        $aktifToday = $todayMapped->where('status', '!=', 'kadaluarsa');
        $sudahMasuk = $aktifToday->sum('jumlah_masuk');
        $belumMasuk = $aktifToday->sum(fn ($t) => max(0, $t['jumlah'] - $t['jumlah_masuk']));
        $tiketTerjual = $aktifToday->sum('jumlah');
        $pendapatan = $aktifToday->sum('total');
        $persenKuota = $kuotaMaks > 0 ? min(100, ($tiketTerjual / $kuotaMaks) * 100) : 0;
        $sisaKuota = max(0, $kuotaMaks - $tiketTerjual);

        // Hitung Jumlah Kepadatan Waktunya 90 Menit
        $nowWitaKepadatan = now('Asia/Makassar');
        $batasAwalKepadatan = $nowWitaKepadatan->copy()->subMinutes(90);

        $jumlahKepadatan = DB::table('verifikasi_kedatangan')
            ->whereBetween('waktu_verifikasi', [
                $batasAwalKepadatan->toDateTimeString(),
                $nowWitaKepadatan->toDateTimeString(),
            ])
            ->distinct()
            ->count('id_detail');

        $persenKepadatan = $kuotaMaks > 0 ? min(100, round(($jumlahKepadatan / $kuotaMaks) * 100, 1)) : 0;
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
            $labelKepadatan = 'Padat';
            $warnaKepadatan = '#b91c1c';
        }

        // Hitung Tab Daftar Tiket Hari Ini
        $counts = [
            'semua' => $todayMapped->count(),
            'aktif' => $todayMapped->whereIn('status', ['sudah_masuk', 'sebagian', 'belum_masuk'])->count(),
            'sudah_masuk' => $todayMapped->whereIn('status', ['sudah_masuk', 'sebagian'])->count(),
            'belum_masuk' => $todayMapped->where('status', 'belum_masuk')->count(),
            'kadaluarsa' => $todayMapped->where('status', 'kadaluarsa')->count(),
        ];

        $tabFiltered = match ($this->activeTab) {
            'aktif' => $todayMapped->whereIn('status', ['sudah_masuk', 'sebagian', 'belum_masuk']),
            'sudah_masuk' => $todayMapped->whereIn('status', ['sudah_masuk', 'sebagian']),
            'belum_masuk' => $todayMapped->where('status', 'belum_masuk'),
            'kadaluarsa' => $todayMapped->where('status', 'kadaluarsa'),
            default => $todayMapped,
        };

        $totalItems = $tabFiltered->count();
        $totalPages = max(1, (int) ceil($totalItems / $this->perPage));
        $currentPage = min(max(1, $this->page), $totalPages);

        return [
            'tanggalLabel' => $now->translatedFormat('l, d F Y'),
            'updatedTime' => $now->format('H.i') . ' WITA',
            'stats' => [
                'sudah_masuk' => $sudahMasuk,
                'belum_masuk' => $belumMasuk,
                'pendapatan' => $pendapatan,
                'tiket_terjual' => $tiketTerjual,
                'harga_dewasa' => $hargaDewasa,
                'kuota_maks' => $kuotaMaks,
                'persen_kuota' => $persenKuota,
                'sisa_kuota' => $sisaKuota,
            ],
            'kepadatan' => [
                'jumlah' => $jumlahKepadatan,
                'label' => $labelKepadatan,
                'persen' => $persenKepadatan,
                'warna' => $warnaKepadatan,
            ],
            'totalPemesanan' => $todayMapped->count(),
            'totalTiket' => $tiketTerjual,
            'counts' => $counts,
            'items' => $tabFiltered->forPage($currentPage, $this->perPage)->values()->all(),
            'totalItems' => $totalItems,
            'totalPages' => $totalPages,
            'currentPage' => $currentPage,
            'from' => $totalItems > 0 ? (($currentPage - 1) * $this->perPage) + 1 : 0,
            'to' => min($currentPage * $this->perPage, $totalItems),
        ];
    }

    protected function isPhoneColumn(string $col): bool
    {
        return (bool) preg_match('/(^|_)(wa|hp)($|_)|whatsapp|telepon|telp|phone|handphone|kontak/i', $col)
            && ! preg_match('/^(id_|is_|status_|nama_|tgl_|tanggal_|waktu_|created_|updated_|kode_|email_)/i', $col);
    }

    protected function extractPhone(array $source): ?string
    {
        $priorityCols = [
            'no_wa', 'nomor_wa', 'no_whatsapp', 'whatsapp',
            'no_hp', 'nomor_hp', 'no_telepon', 'nomor_telepon',
            'no_telp', 'telepon', 'telp',
        ];

        foreach ($priorityCols as $col) {
            if (! array_key_exists($col, $source) || ! is_scalar($source[$col])) {
                continue;
            }
            $val = trim((string) $source[$col]);
            if ($val !== '' && $val !== '-') {
                return $val;
            }
        }

        foreach ($source as $col => $value) {
            if (! $this->isPhoneColumn((string) $col) || ! is_scalar($value)) {
                continue;
            }
            $val = trim((string) $value);
            if ($val !== '' && $val !== '-') {
                return $val;
            }
        }

        return null;
    }

    public function lihatDetailTiket(int $idPemesanan): void
    {
        if (! Schema::hasTable('pemesanan_tiket')) {
            return;
        }

        $query = DB::table('pemesanan_tiket');
        $selects = ['pemesanan_tiket.*'];

        if (Schema::hasTable('e_ticket')) {
            $query->leftJoin('e_ticket', 'pemesanan_tiket.id_pemesanan', '=', 'e_ticket.id_pemesanan');
            $selects[] = 'e_ticket.kode_unik';
            $selects[] = 'e_ticket.status_ticket';
        }

        if (Schema::hasTable('kuota_harian')) {
            $query->leftJoin('kuota_harian', 'pemesanan_tiket.id_kuota', '=', 'kuota_harian.id_kuota');
            $selects[] = 'kuota_harian.tanggal_kunjungan';
        }

        if (Schema::hasTable('pengunjung')) {
            $query->leftJoin('pengunjung', 'pemesanan_tiket.id_pengunjung', '=', 'pengunjung.id_pengunjung');
            $selects[] = 'pengunjung.nama_lengkap as nama_akun';
            $selects[] = 'pengunjung.email as email_akun';
            $selects[] = 'pengunjung.no_wa as wa_akun';
        }

        $row = $query->select($selects)
            ->where('pemesanan_tiket.id_pemesanan', $idPemesanan)
            ->first();

        if (! $row) {
            Notification::make()
                ->title('Data tiket tidak ditemukan.')
                ->warning()
                ->send();
            return;
        }

        $arr = (array) $row;
        $today = now('Asia/Makassar')->toDateString();

        $details = Schema::hasTable('detail_pemesanan')
            ? DB::table('detail_pemesanan')
                ->where('id_pemesanan', $idPemesanan)
                ->orderBy('id_detail')
                ->get()
            : collect();

        $detailIds = $details->pluck('id_detail')->all();
        $verifMap = (! empty($detailIds) && Schema::hasTable('verifikasi_kedatangan'))
            ? DB::table('verifikasi_kedatangan')
                ->whereIn('id_detail', $detailIds)
                ->get()
                ->keyBy('id_detail')
            : collect();

        $tanggalKunjungan = $arr['tanggal_kunjungan'] ?? $today;
        $waktuPesanRaw = $tanggalKunjungan . ' ' . ($arr['jam_kunjungan'] ?? '08:00:00');
        $carbonPesan = Carbon::parse($waktuPesanRaw, 'Asia/Makassar')->locale('id');

        $firstDetail = $details->first() ? (array) $details->first() : [];
        $namaPemesan = (! empty($arr['nama_pemesan']) && $arr['nama_pemesan'] !== '-')
            ? $arr['nama_pemesan']
            : ($arr['nama_akun'] ?? $firstDetail['nama_pengunjung'] ?? 'Pengunjung');

        $noWa = (! empty($arr['no_wa']) && $arr['no_wa'] !== '-')
            ? $arr['no_wa']
            : ($arr['wa_akun'] ?? '-');

        $emailRaw = $arr['email_akun'] ?? null;
        $email = ($emailRaw && ! str_ends_with($emailRaw, '@loket.tadahuwuk.id')) ? $emailRaw : '-';

        $anggota = [];
        $jumlahMasuk = 0;

        foreach ($details as $idx => $d) {
            $dArr = (array) $d;
            $verif = $verifMap->get($dArr['id_detail']);
            $sudahMasuk = $verif !== null;
            $waktuMasukAnggota = null;

            if ($sudahMasuk) {
                $jumlahMasuk++;
                $vArr = (array) $verif;
                if (! empty($vArr['waktu_verifikasi'])) {
                    $waktuMasukAnggota = Carbon::parse($vArr['waktu_verifikasi'], 'Asia/Makassar')->format('H.i') . ' WITA';
                }
            }

            $anggota[] = [
                'no' => $idx + 1,
                'nama' => $dArr['nama_pengunjung'] ?? '-',
                'jenis_kelamin' => $dArr['jenis_kelamin'] ?? '-',
                'umur' => (isset($dArr['umur']) && $dArr['umur'] !== '') ? $dArr['umur'] . ' tahun' : '-',
                'agama' => $dArr['agama'] ?? '-',
                'warga_negara' => $dArr['warga_negara'] ?? '-',
                'harga' => (int) ($dArr['harga_dikenakan'] ?? 0),
                'sudah_masuk' => $sudahMasuk,
                'waktu_masuk' => $waktuMasukAnggota,
            ];
        }

        $totalTiket = max(1, count($anggota));
        $statusDb = strtolower((string) ($arr['status_ticket'] ?? $arr['status_pesanan'] ?? 'aktif'));

        if ($jumlahMasuk >= $totalTiket) {
            $status = 'sudah_masuk';
        } elseif ($jumlahMasuk > 0) {
            $status = 'sebagian';
        } elseif (in_array($statusDb, ['kadaluarsa', 'expired', 'batal', 'nonaktif'], true) || $tanggalKunjungan < $today) {
            $status = 'kadaluarsa';
        } else {
            $status = 'belum_masuk';
        }

        $this->detailModalData = [
            'kode' => $arr['kode_unik'] ?? '-',
            'nama_pemesan' => $namaPemesan,
            'no_wa' => $noWa,
            'email' => $email,
            'jenis_pemesanan' => ! empty($arr['jenis_pemesanan']) ? ucfirst((string) $arr['jenis_pemesanan']) : '-',
            'tanggal_kunjungan' => Carbon::parse($tanggalKunjungan, 'Asia/Makassar')->locale('id')->translatedFormat('d F Y'),
            'waktu_pesan' => $carbonPesan->translatedFormat('d M Y') . ' · ' . $carbonPesan->format('H.i') . ' WITA',
            'total_biaya' => (int) ($arr['total_biaya'] ?? 0),
            'metode' => isset($arr['id_pemesanan']) ? $this->getMetodePembayaran((int) $arr['id_pemesanan']) : '-',
            'jumlah_tiket' => $totalTiket,
            'jumlah_masuk' => $jumlahMasuk,
            'status' => $status,
            'anggota' => $anggota,
        ];

        $this->showDetailModal = true;
    }

    public function tutupDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->detailModalData = [];
    }

    protected ?array $metodeMapCache = null;

    protected function loadMetodePembayaranMap(?int $onlyIdPemesanan = null): array
    {
        if (! Schema::hasTable('transaksi_pembayaran')) {
            return [];
        }

        $query = DB::table('transaksi_pembayaran')
            ->select('id_transaksi', 'id_pemesanan', 'metode', 'status_pembayaran')
            ->orderBy('id_transaksi');

        if ($onlyIdPemesanan !== null) {
            $query->where('id_pemesanan', $onlyIdPemesanan);
        }

        $statusBerhasil = ['berhasil', 'paid', 'settlement', 'capture'];
        $best = [];

        foreach ($query->get() as $tx) {
            $idPem = (int) $tx->id_pemesanan;
            $metode = trim((string) ($tx->metode ?? ''));
            $isPaid = in_array(strtolower((string) ($tx->status_pembayaran ?? '')), $statusBerhasil, true);

            if (! isset($best[$idPem])) {
                $best[$idPem] = ['metode' => $metode, 'paid' => $isPaid];
                continue;
            }

            if ($isPaid && ($metode !== '' || ! $best[$idPem]['paid'])) {
                $best[$idPem] = ['metode' => $metode, 'paid' => true];
            } elseif (! $best[$idPem]['paid'] && ($metode !== '' || $best[$idPem]['metode'] === '')) {
                $best[$idPem] = ['metode' => $metode, 'paid' => false];
            }
        }

        $result = [];
        foreach ($best as $idPem => $info) {
            $result[$idPem] = $this->formatMetodePembayaran($info['metode']);
        }

        return $result;
    }

    protected function getMetodePembayaran(int $idPemesanan): string
    {
        if ($idPemesanan <= 0) {
            return '-';
        }

        if ($this->metodeMapCache !== null) {
            return $this->metodeMapCache[$idPemesanan] ?? '-';
        }

        return $this->loadMetodePembayaranMap($idPemesanan)[$idPemesanan] ?? '-';
    }

    protected function formatMetodePembayaran(?string $metode): string
    {
        $raw = strtolower(trim((string) ($metode ?? '')));
        if ($raw === '') {
            return '-';
        }

        return match ($raw) {
            'cash', 'tunai' => 'Cash',
            'qris' => 'QRIS',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'bank_transfer' => 'Transfer Bank',
            'echannel' => 'Mandiri Bill',
            'cstore' => 'Gerai Retail',
            'credit_card' => 'Kartu Kredit',
            default => ucwords(str_replace('_', ' ', $raw)),
        };
    }
}