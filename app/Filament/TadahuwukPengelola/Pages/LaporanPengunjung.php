<?php

namespace App\Filament\TadahuwukPengelola\Pages;

use BackedEnum;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

class LaporanPengunjung extends Page
{
    protected string $view =
        'filament.tadahuwuk-pengelola.pages.laporan-pengunjung';

    protected static ?string $navigationLabel =
        'Laporan & Grafik Pengunjung';

    protected static ?string $title =
        'Laporan & Grafik Pengunjung';

    protected static string | BackedEnum | null $navigationIcon =
        Heroicon::OutlinedChartBar;

    protected static ?int $navigationSort = 2;

    protected const STATUS_BERHASIL = [
        'berhasil', 'paid', 'settlement', 'capture', 'lunas',
    ];

    // Periode default
    public string $periode = 'harian';

    public string $tanggalAcuan;

    // Pagination tabel rekap
    public int $halamanRekap = 1;

    public int $jumlahPerHalaman = 3;

    // Form ekspor laporan
    public string $jenisLaporan = 'gabungan';

    public string $tanggalMulaiEkspor = '';

    public string $tanggalAkhirEkspor = '';

    // Mengambil tanggal hari ini
    public function mount(): void
    {
        $this->tanggalAcuan = Carbon::today('Asia/Makassar')
            ->toDateString();
    }

    // Helper: kunjungan terverifikasi hadir dalam rentang waktu
    protected function queryKunjunganHadir(Carbon $mulai, Carbon $akhir)
    {
        return DB::table('verifikasi_kedatangan')
            ->whereRaw('LOWER(TRIM(status_kehadiran)) = ?', ['hadir'])
            ->whereBetween('waktu_verifikasi', [
                $mulai->toDateTimeString(),
                $akhir->toDateTimeString(),
            ]);
    }

    // Helper: pembayaran berhasil dalam rentang waktu
    // Memakai waktu_bayar dengan fallback waktu_transaksi agar record lunas tanpa waktu_bayar tetap terhitung
    protected function queryPembayaranBerhasil(Carbon $mulai, Carbon $akhir)
    {
        $placeholders = implode(', ', array_fill(0, count(self::STATUS_BERHASIL), '?'));

        return DB::table('transaksi_pembayaran')
            ->whereRaw(
                "LOWER(TRIM(status_pembayaran)) IN ({$placeholders})",
                self::STATUS_BERHASIL
            )
            ->whereRaw(
                'COALESCE(waktu_bayar, waktu_transaksi) BETWEEN ? AND ?',
                [
                    $mulai->toDateTimeString(),
                    $akhir->toDateTimeString(),
                ]
            );
    }

    // Mengubah pilihan periode
    public function pilihPeriode(string $periode): void
    {
        if (!in_array($periode, [
            'harian',
            'mingguan',
            'bulanan',
            'tahunan',
        ], true)) {
            return;
        }

        $this->periode = $periode;

        $this->tanggalAcuan = Carbon::today('Asia/Makassar')
            ->toDateString();

        $this->halamanRekap = 1;
    }

    // Mengambil tanggal awal periode
    public function getTanggalMulai(): Carbon
    {
        $tanggal = Carbon::parse(
            $this->tanggalAcuan,
            'Asia/Makassar'
        );

        return match ($this->periode) {
            'harian' => $tanggal->startOfDay(),
            'mingguan' => $tanggal->startOfWeek(Carbon::MONDAY),
            'bulanan' => $tanggal->startOfMonth(),
            'tahunan' => $tanggal->startOfYear(),
        };
    }

    // Mengambil tanggal akhir periode
    public function getTanggalAkhir(): Carbon
    {
        $tanggal = Carbon::parse(
            $this->tanggalAcuan,
            'Asia/Makassar'
        );

        return match ($this->periode) {
            'harian' => $tanggal->endOfDay(),
            'mingguan' => $tanggal->endOfWeek(Carbon::SUNDAY),
            'bulanan' => $tanggal->endOfMonth(),
            'tahunan' => $tanggal->endOfYear(),
        };
    }

    // Navigasi ke periode sebelumnya
    public function sebelumnya(): void
    {
        $tanggal = $this->getTanggalMulai();

        $tanggal = match ($this->periode) {
            'harian' => $tanggal->subDay(),
            'mingguan' => $tanggal->subWeek(),
            'bulanan' => $tanggal->subMonthNoOverflow(),
            'tahunan' => $tanggal->subYear(),
        };

        $this->tanggalAcuan = $tanggal->toDateString();
        $this->halamanRekap = 1;
    }

    // Navigasi ke periode berikutnya
    public function berikutnya(): void
    {
        $tanggal = $this->getTanggalMulai();

        $tanggal = match ($this->periode) {
            'harian' => $tanggal->addDay(),
            'mingguan' => $tanggal->addWeek(),
            'bulanan' => $tanggal->addMonthNoOverflow(),
            'tahunan' => $tanggal->addYear(),
        };

        if ($tanggal->lte(Carbon::today('Asia/Makassar'))) {
            $this->tanggalAcuan = $tanggal->toDateString();
            $this->halamanRekap = 1;
        }
    }

    // Mengecek apakah sudah berada di periode sekarang
    public function isPeriodeSekarang(): bool
    {
        return Carbon::today('Asia/Makassar')
            ->betweenIncluded(
                $this->getTanggalMulai(),
                $this->getTanggalAkhir()
            );
    }

    // Format tulisan periode
    public function getLabelPeriode(): string
    {
        $mulai = $this->getTanggalMulai()->locale('id');
        $akhir = $this->getTanggalAkhir()->locale('id');

        return match ($this->periode) {
            'harian' => $mulai->translatedFormat('d F Y'),

            'mingguan' =>
                $mulai->translatedFormat('d M')
                . ' – ' .
                $akhir->translatedFormat('d M Y'),

            'bulanan' => $mulai->translatedFormat('F Y'),

            'tahunan' => $mulai->format('Y'),
        };
    }

    // Menghitung total kunjungan sesuai periode
    public function getTotalKunjungan(): int
    {
        return $this->queryKunjunganHadir(
            $this->getTanggalMulai(),
            $this->getTanggalAkhir()
        )
            ->distinct()
            ->count('id_detail');
    }

    // Menghitung total pendapatan sesuai periode
    public function getTotalPendapatan(): float
    {
        return (float) $this->queryPembayaranBerhasil(
            $this->getTanggalMulai(),
            $this->getTanggalAkhir()
        )->sum('jumlah_bayar');
    }

    // Membagi periode menjadi beberapa bagian waktu
    public function getRentangRekap(): array
    {
        $rentang = [];

        $tanggal = $this->getTanggalMulai();

        $jumlah = match ($this->periode) {
            'harian' => 24,
            'mingguan' => 7,
            'bulanan' => $tanggal->daysInMonth,
            'tahunan' => 12,
        };

        for ($i = 0; $i < $jumlah; $i++) {
            $mulai = match ($this->periode) {
                'harian' => $tanggal->copy()->addHours($i),

                'mingguan', 'bulanan' =>
                    $tanggal->copy()->addDays($i),

                'tahunan' => $tanggal->copy()->addMonths($i),
            };

            $akhir = match ($this->periode) {
                'harian' => $mulai->copy()->endOfHour(),

                'mingguan', 'bulanan' =>
                    $mulai->copy()->endOfDay(),

                'tahunan' => $mulai->copy()->endOfMonth(),
            };

            $label = match ($this->periode) {
                'harian' => $mulai->format('H:i'),

                'mingguan', 'bulanan' =>
                    $mulai->locale('id')->translatedFormat('d M Y'),

                'tahunan' =>
                    $mulai->locale('id')->translatedFormat('F Y'),
            };

            $rentang[] = [
                'label' => $label,
                'mulai' => $mulai,
                'akhir' => $akhir,
            ];
        }

        return $rentang;
    }

    // Mengambil data rekap sesuai halaman
    public function getDataRekap(): array
    {
        $rentang = array_slice(
            $this->getRentangRekap(),
            ($this->halamanRekap - 1) * $this->jumlahPerHalaman,
            $this->jumlahPerHalaman
        );

        $hasil = [];

        foreach ($rentang as $item) {
            $mulai = $item['mulai'];
            $akhir = $item['akhir'];

            // Menghitung jumlah pengunjung
            $pengunjung = $this->queryKunjunganHadir($mulai, $akhir)
                ->distinct()
                ->count('id_detail');

            // Mengambil pembayaran berhasil
            $pembayaran = $this->queryPembayaranBerhasil($mulai, $akhir);

            // Menghitung transaksi berhasil
            $transaksiBerhasil = (clone $pembayaran)
                ->count('id_transaksi');

            // Menghitung pendapatan
            $pendapatan = (float) (clone $pembayaran)
                ->sum('jumlah_bayar');

            // Menghitung tiket yang terjual
            $tiketTerjual = DB::table('detail_pemesanan')
                ->whereIn(
                    'id_pemesanan',
                    (clone $pembayaran)->select('id_pemesanan')
                )
                ->count();

            $hasil[] = [
                'label' => $item['label'],
                'pengunjung' => $pengunjung,
                'tiket_terjual' => $tiketTerjual,
                'transaksi_berhasil' => $transaksiBerhasil,
                'pendapatan' => $pendapatan,
            ];
        }

        return $hasil;
    }

    // Menghitung jumlah seluruh baris rekap
    public function getJumlahDataRekap(): int
    {
        return count($this->getRentangRekap());
    }

    // Menghitung jumlah halaman
    public function getTotalHalamanRekap(): int
    {
        return max(
            1,
            (int) ceil(
                $this->getJumlahDataRekap() /
                $this->jumlahPerHalaman
            )
        );
    }

    // Berpindah ke halaman tertentu
    public function pindahHalamanRekap(int $halaman): void
    {
        if (
            $halaman >= 1 &&
            $halaman <= $this->getTotalHalamanRekap()
        ) {
            $this->halamanRekap = $halaman;
        }
    }

    // Halaman sebelumnya
    public function halamanRekapSebelumnya(): void
    {
        $this->pindahHalamanRekap(
            $this->halamanRekap - 1
        );
    }

    // Halaman berikutnya
    public function halamanRekapBerikutnya(): void
    {
        $this->pindahHalamanRekap(
            $this->halamanRekap + 1
        );
    }

    // Menjaga agar tanggal akhir tidak tertinggal di belakang tanggal mulai
    public function updatedTanggalMulaiEkspor(): void
    {
        if (
            preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->tanggalMulaiEkspor) &&
            preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->tanggalAkhirEkspor) &&
            $this->tanggalMulaiEkspor > $this->tanggalAkhirEkspor
        ) {
            $this->tanggalAkhirEkspor = $this->tanggalMulaiEkspor;
        }
    }

    // Membuka modal ekspor laporan
    public function bukaModalEkspor(): void
    {
        $this->resetValidation();

        $this->jenisLaporan = 'gabungan';

        $this->tanggalMulaiEkspor =
            $this->getTanggalMulai()->toDateString();

        $this->tanggalAkhirEkspor = $this->getTanggalAkhir()
            ->min(Carbon::today('Asia/Makassar'))
            ->toDateString();

        $this->dispatch(
            'open-modal',
            id: 'modal-ekspor-laporan'
        );
    }

    // Mengunduh laporan dalam format Excel
    public function unduhLaporan()
    {
        // Validasi form ekspor
        $this->validate([
            'jenisLaporan' => 'required|in:gabungan,kunjungan,pendapatan',

            'tanggalMulaiEkspor' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:' . Carbon::today('Asia/Makassar')->toDateString(),
            ],

            'tanggalAkhirEkspor' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:tanggalMulaiEkspor',
                'before_or_equal:' . Carbon::today('Asia/Makassar')->toDateString(),
            ],
        ], [
            'tanggalMulaiEkspor.required' =>
                'Tanggal mulai wajib diisi.',

            'tanggalAkhirEkspor.required' =>
                'Tanggal akhir wajib diisi.',

            'tanggalAkhirEkspor.after_or_equal' =>
                'Tanggal akhir tidak boleh sebelum tanggal mulai.',

            'tanggalMulaiEkspor.before_or_equal' =>
                'Tanggal mulai tidak boleh melebihi hari ini.',

            'tanggalAkhirEkspor.before_or_equal' =>
                'Tanggal akhir tidak boleh melebihi hari ini.',
        ]);

        $mulai = Carbon::parse(
            $this->tanggalMulaiEkspor,
            'Asia/Makassar'
        )->startOfDay();

        $akhir = Carbon::parse(
            $this->tanggalAkhirEkspor,
            'Asia/Makassar'
        )->endOfDay();

        // Menentukan judul laporan
        $judul = match ($this->jenisLaporan) {
            'gabungan' => 'Laporan Kunjungan dan Pendapatan',
            'kunjungan' => 'Laporan Kunjungan',
            'pendapatan' => 'Laporan Pendapatan',
        };

        // Menentukan nama file
        $namaFile = str_replace(' ', '_', $judul)
            . '_' . $mulai->format('d-m-Y')
            . '_' . $akhir->format('d-m-Y')
            . '.xlsx';

        $jenis = $this->jenisLaporan;

        // Menutup modal
        $this->dispatch(
            'close-modal',
            id: 'modal-ekspor-laporan'
        );

        // Membuat dan mengunduh file Excel
        return response()->streamDownload(
            function () use ($mulai, $akhir, $judul, $jenis) {
                $kunjunganPerTanggal = collect();
                $pembayaranPerTanggal = collect();
                $tiketPerTanggal = collect();

                if ($jenis !== 'pendapatan') {
                    $kunjunganPerTanggal = $this->queryKunjunganHadir($mulai, $akhir)
                        ->selectRaw('DATE(waktu_verifikasi) as tanggal, COUNT(DISTINCT id_detail) as total')
                        ->groupByRaw('DATE(waktu_verifikasi)')
                        ->pluck('total', 'tanggal');
                }

                if ($jenis !== 'kunjungan') {
                    $pembayaranPerTanggal = $this->queryPembayaranBerhasil($mulai, $akhir)
                        ->selectRaw(
                            'DATE(COALESCE(waktu_bayar, waktu_transaksi)) as tanggal, COUNT(id_transaksi) as total_transaksi, SUM(jumlah_bayar) as total_pendapatan'
                        )
                        ->groupByRaw('DATE(COALESCE(waktu_bayar, waktu_transaksi))')
                        ->get()
                        ->keyBy('tanggal');

                    $pemesananPerTanggal = $this->queryPembayaranBerhasil($mulai, $akhir)
                        ->selectRaw(
                            'DATE(COALESCE(waktu_bayar, waktu_transaksi)) as tanggal, id_pemesanan'
                        )
                        ->distinct();

                    $tiketPerTanggal = DB::table('detail_pemesanan as dp')
                        ->joinSub($pemesananPerTanggal, 'ptg', function ($join) {
                            $join->on('dp.id_pemesanan', '=', 'ptg.id_pemesanan');
                        })
                        ->selectRaw('ptg.tanggal, COUNT(dp.id_detail) as total')
                        ->groupBy('ptg.tanggal')
                        ->pluck('total', 'tanggal');
                }

                $writer = new Writer();

                $writer->openToFile('php://output');

                try {
                    // Judul laporan
                    $writer->addRow(Row::fromValues([
                        'TADAH UWUK',
                    ]));

                    $writer->addRow(Row::fromValues([
                        $judul,
                    ]));

                    $writer->addRow(Row::fromValues([
                        'Periode: ' .
                        $mulai->format('d/m/Y') .
                        ' - ' .
                        $akhir->format('d/m/Y'),
                    ]));

                    $writer->addRow(Row::fromValues(['']));

                    // Header berdasarkan jenis laporan
                    $header = match ($jenis) {
                        'gabungan' => [
                            'Tanggal',
                            'Pengunjung',
                            'Tiket Terjual',
                            'Transaksi Berhasil',
                            'Pendapatan (Rp)',
                        ],

                        'kunjungan' => [
                            'Tanggal',
                            'Pengunjung',
                        ],

                        'pendapatan' => [
                            'Tanggal',
                            'Tiket Terjual',
                            'Transaksi Berhasil',
                            'Pendapatan (Rp)',
                        ],
                    };

                    $writer->addRow(Row::fromValues($header));

                    $totalPengunjung = 0;
                    $totalTiket = 0;
                    $totalTransaksi = 0;
                    $totalPendapatan = 0;

                    // Mengisi baris setiap tanggal dari hasil agregasi
                    for (
                        $tanggal = $mulai->copy();
                        $tanggal->lte($akhir);
                        $tanggal->addDay()
                    ) {
                        $keyTanggal = $tanggal->toDateString();
                        $rowPembayaran = $pembayaranPerTanggal->get($keyTanggal);

                        $pengunjung = (int) ($kunjunganPerTanggal->get($keyTanggal) ?? 0);
                        $tiket = (int) ($tiketPerTanggal->get($keyTanggal) ?? 0);
                        $transaksi = (int) ($rowPembayaran->total_transaksi ?? 0);
                        $pendapatan = (float) ($rowPembayaran->total_pendapatan ?? 0);

                        $totalPengunjung += $pengunjung;
                        $totalTiket += $tiket;
                        $totalTransaksi += $transaksi;
                        $totalPendapatan += $pendapatan;

                        $data = match ($jenis) {
                            'gabungan' => [
                                $tanggal->format('d/m/Y'),
                                $pengunjung,
                                $tiket,
                                $transaksi,
                                $pendapatan,
                            ],

                            'kunjungan' => [
                                $tanggal->format('d/m/Y'),
                                $pengunjung,
                            ],

                            'pendapatan' => [
                                $tanggal->format('d/m/Y'),
                                $tiket,
                                $transaksi,
                                $pendapatan,
                            ],
                        };

                        $writer->addRow(Row::fromValues($data));
                    }

                    // Baris total laporan
                    $total = match ($jenis) {
                        'gabungan' => [
                            'TOTAL',
                            $totalPengunjung,
                            $totalTiket,
                            $totalTransaksi,
                            $totalPendapatan,
                        ],

                        'kunjungan' => [
                            'TOTAL',
                            $totalPengunjung,
                        ],

                        'pendapatan' => [
                            'TOTAL',
                            $totalTiket,
                            $totalTransaksi,
                            $totalPendapatan,
                        ],
                    };

                    $writer->addRow(Row::fromValues($total));
                } finally {
                    $writer->close();
                }
            },

            $namaFile,

            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        );
    }
}