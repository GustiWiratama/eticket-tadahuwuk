<?php

namespace App\Filament\TadahuwukPetugas\Pages;

use BackedEnum;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use UnitEnum;

class DataTiket extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationLabel = 'Data Tiket';

    protected static string | UnitEnum | null $navigationGroup = 'Menu Utama';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.petugas.data-tiket';

    // Filter & Pencarian
    public string $search = '';
    public string $filterTanggal = 'hari_ini'; // hari_ini | kemarin | 7_hari | bulan_ini | semua | custom
    public ?string $tanggalSpesifik = null;
    public string $activeTab = 'semua'; // semua | aktif | sudah_masuk | belum_masuk | kadaluarsa

    // Filter lanjutan & Pagination
    public bool $showFilterLanjutan = false;
    public ?int $minTiket = null;
    public int $currentPage = 1;
    public int $perPage = 10;
    
    // State Modal Detail Pengunjung / Rombongan
    public bool $showDetailModal = false;

    public array $detailModalData = [];

    public function mount(): void
    {
        $this->tanggalSpesifik = now()->timezone('Asia/Makassar')->toDateString();
    }

    public function getExtraBodyAttributes(): array
    {
        return ['class' => 'tu-custom-dashboard-page'];
    }

    public function updatedSearch(): void
    {
        $this->currentPage = 1;
    }

    public function updatedFilterTanggal($value): void
    {
        $this->currentPage = 1;

        if ($value === 'hari_ini') {
            $this->tanggalSpesifik = now()->timezone('Asia/Makassar')->toDateString();
        } elseif ($value === 'kemarin') {
            $this->tanggalSpesifik = now()->timezone('Asia/Makassar')->subDay()->toDateString();
        }
    }

    public function updatedTanggalSpesifik(): void
    {
        $this->filterTanggal = 'custom';
        $this->currentPage = 1;
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->currentPage = 1;
    }

    public function gotoPage(int $page): void
    {
        $this->currentPage = max(1, $page);
    }

    protected function getAllTickets(): array
    {
        if (! Schema::hasTable('e_ticket') || ! Schema::hasTable('pemesanan_tiket')) {
            return [];
        }

        $today = now()->timezone('Asia/Makassar')->toDateString();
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
            foreach (['no_hp', 'no_wa', 'no_telepon'] as $hpCol) {
                if (in_array($hpCol, $pengunjungCols, true)) {
                    $selects[] = "pengunjung.{$hpCol} as hp_akun";
                    break;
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

        return $rows->map(function ($r) use ($allDetails, $allVerif, $today) {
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

            // Penentuan status konsisten: sudah masuk tidak pernah kadaluarsa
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

            $namaPengunjung = $arr['nama_akun']
                ?? $firstDetail['nama_pengunjung']
                ?? $firstDetail['nama_lengkap']
                ?? $firstDetail['nama']
                ?? 'Pengunjung';

            $kontak = $arr['email_akun'] ?? null;
            if (! $kontak || str_ends_with($kontak, '@loket.tadahuwuk.id')) {
                $noHp = $arr['hp_akun'] ?? $firstDetail['no_hp'] ?? $firstDetail['no_wa'] ?? $firstDetail['no_telepon'] ?? null;
                $kontak = $noHp ? 'WA: ' . $noHp : ($kontak ?? '-');
            }

            return [
                'id_pemesanan' => $idPemesanan,
                'kode' => $arr['kode_unik'] ?? '-',
                'nama' => $namaPengunjung,
                'email' => $kontak,
                'tanggal' => $tanggalKunjungan,
                'waktu_pesan' => $carbonPesan->format('H.i') . ' WITA',
                'jumlah' => $jumlahTiket,
                'jumlah_masuk' => $jumlahMasuk,
                'total' => (int) ($arr['total_biaya'] ?? $arr['total_bayar'] ?? $arr['total_harga'] ?? 0),
                'metode' => $this->getMetodePembayaran((int) $idPemesanan),
                'waktu_masuk' => $waktuMasuk,
                'status' => $status,
            ];
        })->values()->all();
    }

    public function getFilteredDataProperty(): array
    {
        $tickets = collect($this->getAllTickets());
        $now = now()->timezone('Asia/Makassar');
        $today = $now->toDateString();
        $yesterday = $now->copy()->subDay()->toDateString();

        // 1. Statistik Kartu Atas (Terkunci hari ini)
        $todayTickets = $tickets->where('tanggal', $today);
        $aktifToday = $todayTickets->where('status', '!=', 'kadaluarsa');

        $sudahMasuk = $aktifToday->sum('jumlah_masuk');
        $belumMasuk = $aktifToday->sum(fn ($t) => max(0, $t['jumlah'] - $t['jumlah_masuk']));
        $tiketTerjual = $aktifToday->sum('jumlah');
        $pendapatan = $aktifToday->sum('total');

        $kuotaMaks = 100;
        if (Schema::hasTable('kuota_harian') && Schema::hasColumn('kuota_harian', 'tanggal_kunjungan')) {
            $kuotaRow = DB::table('kuota_harian')->where('tanggal_kunjungan', $today)->first();
            if ($kuotaRow) {
                $kArr = (array) $kuotaRow;
                $kuotaMaks = (int) ($kArr['kuota_harian'] ?? $kArr['kuota_maksimal'] ?? $kArr['kapasitas'] ?? $kArr['total_kuota'] ?? $kArr['kuota'] ?? 100);
            }
        }

        $persenKuota = $kuotaMaks > 0 ? ($tiketTerjual / $kuotaMaks) * 100 : 0;
        $sisaKuota = max(0, $kuotaMaks - $tiketTerjual);

        $stats = [
            'sudah_masuk' => $sudahMasuk,
            'belum_masuk' => $belumMasuk,
            'pendapatan' => $pendapatan,
            'tiket_terjual' => $tiketTerjual,
            'kuota_maks' => $kuotaMaks,
            'persen_kuota' => $persenKuota,
            'sisa_kuota' => $sisaKuota,
        ];

        // 2. Filter Tanggal
        $filtered = $tickets->filter(function ($item) use ($today, $yesterday, $now) {
            return match ($this->filterTanggal) {
                'hari_ini' => $item['tanggal'] === $today,
                'kemarin' => $item['tanggal'] === $yesterday,
                '7_hari' => $item['tanggal'] >= $now->copy()->subDays(6)->toDateString() && $item['tanggal'] <= $today,
                'bulan_ini' => Carbon::parse($item['tanggal'])->isSameMonth($now),
                'custom' => $this->tanggalSpesifik ? $item['tanggal'] === $this->tanggalSpesifik : true,
                default => true,
            };
        });

        // 3. Filter Pencarian
        if (filled($this->search)) {
            $keyword = mb_strtolower(trim($this->search));
            $filtered = $filtered->filter(function ($item) use ($keyword) {
                return str_contains(mb_strtolower($item['kode']), $keyword)
                    || str_contains(mb_strtolower($item['nama']), $keyword)
                    || str_contains(mb_strtolower($item['email']), $keyword);
            });
        }

        // 4. Hitung Jumlah Tiap Tab
        $counts = [
            'semua' => $filtered->count(),
            'aktif' => $filtered->whereIn('status', ['sudah_masuk', 'sebagian', 'belum_masuk'])->count(),
            'sudah_masuk' => $filtered->whereIn('status', ['sudah_masuk', 'sebagian'])->count(),
            'belum_masuk' => $filtered->where('status', 'belum_masuk')->count(),
            'kadaluarsa' => $filtered->where('status', 'kadaluarsa')->count(),
        ];

        // 5. Filter Tab Aktif
        $tabFiltered = match ($this->activeTab) {
            'aktif' => $filtered->whereIn('status', ['sudah_masuk', 'sebagian', 'belum_masuk']),
            'sudah_masuk' => $filtered->whereIn('status', ['sudah_masuk', 'sebagian']),
            'belum_masuk' => $filtered->where('status', 'belum_masuk'),
            'kadaluarsa' => $filtered->where('status', 'kadaluarsa'),
            default => $filtered,
        };

        // 6. Pagination
        $perPage = $this->perPage ?? 10;
        $totalItems = $tabFiltered->count();
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $currentPage = min(max(1, (int) ($this->currentPage ?? 1)), $totalPages);

        $items = $tabFiltered->forPage($currentPage, $perPage)->values()->all();
        $from = $totalItems > 0 ? (($currentPage - 1) * $perPage) + 1 : 0;
        $to = min($currentPage * $perPage, $totalItems);

        return [
            'stats' => $stats,
            'counts' => $counts,
            'items' => $items,
            'totalItems' => $totalItems,
            'totalPages' => $totalPages,
            'currentPage' => $currentPage,
            'from' => $from,
            'to' => $to,
        ];
    }

    public function lihatDetailTiket(int $idPemesanan): void
    {
        if (! Schema::hasTable('pemesanan_tiket')) {
            return;
        }

        $query = DB::table('pemesanan_tiket');
        $selects = ['pemesanan_tiket.*'];

        if (Schema::hasTable('e_ticket')) {
            $eTicketCols = Schema::getColumnListing('e_ticket');
            $query->leftJoin('e_ticket', 'pemesanan_tiket.id_pemesanan', '=', 'e_ticket.id_pemesanan');
            if (in_array('kode_unik', $eTicketCols, true)) {
                $selects[] = 'e_ticket.kode_unik';
            }
            foreach (['status_tiket', 'status_ticket', 'status'] as $stCol) {
                if (in_array($stCol, $eTicketCols, true)) {
                    $selects[] = "e_ticket.{$stCol} as status_e_ticket";
                    break;
                }
            }
        }

        if (Schema::hasTable('kuota_harian') && Schema::hasColumn('pemesanan_tiket', 'id_kuota')) {
            $query->leftJoin('kuota_harian', 'pemesanan_tiket.id_kuota', '=', 'kuota_harian.id_kuota');
            if (Schema::hasColumn('kuota_harian', 'tanggal_kunjungan')) {
                $selects[] = 'kuota_harian.tanggal_kunjungan';
            }
        }

        if (Schema::hasTable('pengunjung') && Schema::hasColumn('pemesanan_tiket', 'id_pengunjung')) {
            $pCols = Schema::getColumnListing('pengunjung');
            $query->leftJoin('pengunjung', 'pemesanan_tiket.id_pengunjung', '=', 'pengunjung.id_pengunjung');
            if (in_array('nama_lengkap', $pCols, true)) {
                $selects[] = 'pengunjung.nama_lengkap as nama_akun';
            }
            if (in_array('email', $pCols, true)) {
                $selects[] = 'pengunjung.email as email_akun';
            }
            if (in_array('no_wa', $pCols, true)) {
                $selects[] = 'pengunjung.no_wa as wa_akun';
            }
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

            $umurVal = $dArr['umur'] ?? $dArr['usia'] ?? null;
            $anggota[] = [
                'no' => $idx + 1,
                'nama' => $dArr['nama_pengunjung'] ?? $dArr['nama_lengkap'] ?? $dArr['nama'] ?? '-',
                'jenis_kelamin' => $dArr['jenis_kelamin'] ?? '-',
                'umur' => ($umurVal !== null && $umurVal !== '') ? $umurVal . ' tahun' : '-',
                'agama' => $dArr['agama'] ?? '-',
                'warga_negara' => $dArr['warga_negara'] ?? '-',
                'harga' => (int) ($dArr['harga_dikenakan'] ?? $dArr['harga'] ?? 0),
                'sudah_masuk' => $sudahMasuk,
                'waktu_masuk' => $waktuMasukAnggota,
            ];
        }

        $totalTiket = max(1, count($anggota));
        $statusDb = strtolower((string) ($arr['status_e_ticket'] ?? $arr['status_pesanan'] ?? 'aktif'));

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