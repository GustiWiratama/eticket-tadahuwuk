<?php

namespace App\Filament\TadahuwukPengelola\Pages;

use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use BackedEnum;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Row;

class Transaksi extends Page
{
    protected string $view =
        'filament.tadahuwuk-pengelola.pages.transaksi';

    protected static ?string $navigationLabel = 'Transaksi';

    protected static ?string $title = 'Transaksi';

    protected static string | BackedEnum | null $navigationIcon =
        Heroicon::OutlinedCreditCard;

    protected static ?int $navigationSort = 3;

    // Filter transaksi
    public string $tanggal = '';
    public string $pencarian = '';
    public string $filterStatus = 'semua';
    public string $filterMetode = 'semua';

    // Pagination
    public int $halamanTransaksi = 1;
    public int $jumlahPerHalaman = 7;

    // Data detail transaksi
    public ?array $detailTransaksi = null;
    public array $daftarWisatawan = [];

    // Filter ekspor transaksi
    public string $jenisEkspor = 'semua';
    public string $metodeEkspor = 'semua';
    public string $tanggalMulaiEkspor = '';
    public string $tanggalAkhirEkspor = '';

    // Kelompok status pembayaran
    protected const STATUS_BERHASIL = [
        'berhasil', 'paid', 'settlement', 'capture',
    ];

    protected const STATUS_MENUNGGU = [
        'menunggu', 'pending',
    ];

    protected const STATUS_GAGAL = [
        'gagal', 'failed', 'expire', 'cancel', 'deny',
    ];

    // Default tanggal hari ini
    public function mount(): void
    {
        $this->tanggal = Carbon::today('Asia/Makassar')
            ->toDateString();
    }

    // Validasi perubahan tanggal
    public function updatedTanggal(): void
    {
        $this->validate([
            'tanggal' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:' .
                    Carbon::today('Asia/Makassar')->toDateString(),
            ],
        ]);

        $this->halamanTransaksi = 1;
    }

    // Reset pagination saat pencarian berubah
    public function updatedPencarian(): void
    {
        $this->halamanTransaksi = 1;
    }

    public function updatedFilterStatus(): void
    {
        $this->halamanTransaksi = 1;
    }

    public function updatedFilterMetode(): void
    {
        $this->halamanTransaksi = 1;
    }

    // Mengambil transaksi sesuai tanggal
    protected function queryTransaksi()
    {
        return DB::table('transaksi_pembayaran')
            ->whereDate(
                'transaksi_pembayaran.waktu_transaksi',
                $this->tanggal
            );
    }

    // Menghitung statistik transaksi
    public function getStatistikTransaksi(): array
    {
        $query = $this->queryTransaksi();

        $total = (clone $query)->count();

        $berhasil = (clone $query)
            ->whereIn(
                'status_pembayaran',
                self::STATUS_BERHASIL
            )
            ->count();

        $menunggu = (clone $query)
            ->whereIn(
                'status_pembayaran',
                self::STATUS_MENUNGGU
            )
            ->count();

        $gagal = (clone $query)
            ->whereIn(
                'status_pembayaran',
                self::STATUS_GAGAL
            )
            ->count();

        return [
            'total' => $total,
            'berhasil' => $berhasil,
            'menunggu' => $menunggu,
            'gagal' => $gagal,

            'persentase_berhasil' => $total > 0
                ? ($berhasil / $total) * 100
                : 0,

            'persentase_gagal' => $total > 0
                ? ($gagal / $total) * 100
                : 0,
        ];
    }

    // Query daftar transaksi
    protected function queryDataTransaksi()
    {
        $query = $this->queryTransaksi()
            ->leftJoin(
                'pemesanan_tiket',
                'transaksi_pembayaran.id_pemesanan',
                '=',
                'pemesanan_tiket.id_pemesanan'
            )
            ->select(
                'transaksi_pembayaran.*',
                'pemesanan_tiket.nama_pemesan'
            )
            ->addSelect([
                'jumlah_tiket' => DB::table('detail_pemesanan')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'detail_pemesanan.id_pemesanan',
                        'transaksi_pembayaran.id_pemesanan'
                    ),
            ]);

        // Pencarian transaksi
        if (trim($this->pencarian) !== '') {

            $kataKunci = '%' . trim($this->pencarian) . '%';

            $query->where(function ($q) use ($kataKunci) {
                $q->where(
                    'transaksi_pembayaran.id_transaksi',
                    'like',
                    $kataKunci
                )
                ->orWhere(
                    'pemesanan_tiket.nama_pemesan',
                    'like',
                    $kataKunci
                )
                ->orWhere(
                    'transaksi_pembayaran.order_id_midtrans',
                    'like',
                    $kataKunci
                );
            });
        }

        // Filter status pembayaran
        if ($this->filterStatus === 'berhasil') {
            $query->whereIn(
                'transaksi_pembayaran.status_pembayaran',
                self::STATUS_BERHASIL
            );
        }

        if ($this->filterStatus === 'menunggu') {
            $query->whereIn(
                'transaksi_pembayaran.status_pembayaran',
                self::STATUS_MENUNGGU
            );
        }

        if ($this->filterStatus === 'gagal') {
            $query->whereIn(
                'transaksi_pembayaran.status_pembayaran',
                self::STATUS_GAGAL
            );
        }

        // Filter metode pembayaran
        if ($this->filterMetode === 'belum_dipilih') {
            $query->whereNull('transaksi_pembayaran.metode');

        } elseif ($this->filterMetode !== 'semua') {
            $query->where(
                'transaksi_pembayaran.metode',
                $this->filterMetode
            );
        }

        return $query;
    }

    // Mengambil data transaksi per halaman
    public function getDataTransaksi()
    {
        return $this->queryDataTransaksi()
            ->orderByDesc('transaksi_pembayaran.waktu_transaksi')
            ->orderByDesc('transaksi_pembayaran.id_transaksi')
            ->forPage(
                $this->halamanTransaksi,
                $this->jumlahPerHalaman
            )
            ->get();
    }

    // Menghitung jumlah data transaksi
    public function getJumlahDataTransaksi(): int
    {
        return $this->queryDataTransaksi()->count();
    }

    // Menghitung total halaman
    public function getTotalHalamanTransaksi(): int
    {
        return max(
            1,
            (int) ceil(
                $this->getJumlahDataTransaksi()
                / $this->jumlahPerHalaman
            )
        );
    }

    // Pindah halaman
    public function pindahHalamanTransaksi(int $halaman): void
    {
        $this->halamanTransaksi = max(
            1,
            min($halaman, $this->getTotalHalamanTransaksi())
        );
    }

    // Mengambil metode pembayaran dari database
    public function getDaftarMetode()
    {
        return DB::table('transaksi_pembayaran')
            ->whereNotNull('metode')
            ->where('metode', '!=', '')
            ->distinct()
            ->orderBy('metode')
            ->pluck('metode');
    }

    // Menentukan label status
    public function getLabelStatus(?string $status): string
    {
        $status = strtolower($status ?? '');

        if (in_array($status, self::STATUS_BERHASIL, true)) {
            return 'Berhasil';
        }

        if (in_array($status, self::STATUS_MENUNGGU, true)) {
            return 'Menunggu';
        }

        if (in_array($status, self::STATUS_GAGAL, true)) {
            return 'Gagal';
        }

        return $status !== '' ? ucfirst($status) : '-';
    }

    // Menentukan warna status
    public function getWarnaStatus(?string $status): string
    {
        return match ($this->getLabelStatus($status)) {
            'Berhasil' => 'berhasil',
            'Menunggu' => 'menunggu',
            'Gagal' => 'gagal',
            default => 'lainnya',
        };
    }
    // Menampilkan detail transaksi
    public function lihatDetail(int $idTransaksi): void
    {
        $transaksi = DB::table('transaksi_pembayaran as tp')
            ->leftJoin(
                'pemesanan_tiket as pt',
                'tp.id_pemesanan',
                '=',
                'pt.id_pemesanan'
            )
            ->leftJoin(
                'pengunjung as p',
                'pt.id_pengunjung',
                '=',
                'p.id_pengunjung'
            )
            ->leftJoin(
                'kuota_harian as kh',
                'pt.id_kuota',
                '=',
                'kh.id_kuota'
            )
            ->leftJoin(
                'e_ticket as et',
                'pt.id_pemesanan',
                '=',
                'et.id_pemesanan'
            )
            ->where('tp.id_transaksi', $idTransaksi)
            ->select(
                'tp.*',
                'pt.nama_pemesan',
                'pt.no_wa',
                'pt.jenis_pemesanan',
                'pt.jam_kunjungan',
                'p.email',
                'kh.tanggal_kunjungan',
                'et.kode_unik'
            )
            ->first();

        if (!$transaksi) {
            return;
        }

        $this->detailTransaksi = (array) $transaksi;

        // Mengambil data setiap wisatawan
        $this->daftarWisatawan = DB::table('detail_pemesanan as dp')
            ->leftJoin(
                'harga_tiket as ht',
                'dp.id_harga',
                '=',
                'ht.id_harga'
            )
            ->leftJoin(
                'verifikasi_kedatangan as vk',
                'dp.id_detail',
                '=',
                'vk.id_detail'
            )
            ->where(
                'dp.id_pemesanan',
                $transaksi->id_pemesanan
            )
            ->select(
                'dp.id_detail',
                'dp.nama_pengunjung',
                'dp.jenis_kelamin',
                'dp.umur',
                'dp.agama',
                'dp.warga_negara',
                'dp.harga_dikenakan',
                'ht.nama_kategori',
                'vk.status_kehadiran'
            )
            ->orderBy('dp.id_detail')
            ->get()
            ->map(fn ($data) => (array) $data)
            ->toArray();

        $this->dispatch(
            'open-modal',
            id: 'modal-detail-transaksi'
        );
    }

    // Membuka modal ekspor transaksi
public function bukaModalEkspor(): void
{
    $this->resetValidation();

    $this->jenisEkspor = 'semua';
    $this->metodeEkspor = 'semua';

    $this->tanggalMulaiEkspor = $this->tanggal;
    $this->tanggalAkhirEkspor = $this->tanggal;

    $this->dispatch(
        'open-modal',
        id: 'modal-ekspor-transaksi'
    );
}

// Mengunduh transaksi dalam format Excel
public function unduhTransaksi()
{
    // Validasi input ekspor
    $this->validate([
        'jenisEkspor' => [
            'required',
            'in:semua,berhasil,menunggu,gagal',
        ],

        'metodeEkspor' => [
            'required',
            'string',
            'max:50',
        ],

        'tanggalMulaiEkspor' => [
            'required',
            'date_format:Y-m-d',
            'before_or_equal:tanggalAkhirEkspor',
        ],

        'tanggalAkhirEkspor' => [
            'required',
            'date_format:Y-m-d',
            'after_or_equal:tanggalMulaiEkspor',
            'before_or_equal:' .
                Carbon::today('Asia/Makassar')->toDateString(),
        ],
    ]);

    // Menentukan rentang tanggal
    $mulai = Carbon::parse(
        $this->tanggalMulaiEkspor,
        'Asia/Makassar'
    )->startOfDay();

    $akhir = Carbon::parse(
        $this->tanggalAkhirEkspor,
        'Asia/Makassar'
    )->endOfDay();

    // Mengambil data transaksi
    $query = DB::table('transaksi_pembayaran as tp')
        ->leftJoin(
            'pemesanan_tiket as pt',
            'tp.id_pemesanan',
            '=',
            'pt.id_pemesanan'
        )
        ->leftJoin(
            'kuota_harian as kh',
            'pt.id_kuota',
            '=',
            'kh.id_kuota'
        )
        ->whereBetween('tp.waktu_transaksi', [
            $mulai,
            $akhir,
        ])
        ->select(
            'tp.*',
            'pt.nama_pemesan',
            'pt.jenis_pemesanan',
            'kh.tanggal_kunjungan'
        )
        ->addSelect([
            'jumlah_tiket' => DB::table('detail_pemesanan')
                ->selectRaw('COUNT(*)')
                ->whereColumn(
                    'detail_pemesanan.id_pemesanan',
                    'tp.id_pemesanan'
                ),
        ]);

    // Filter jenis transaksi
    if ($this->jenisEkspor === 'berhasil') {
        $query->whereIn(
            'tp.status_pembayaran',
            self::STATUS_BERHASIL
        );
    }

    if ($this->jenisEkspor === 'menunggu') {
        $query->whereIn(
            'tp.status_pembayaran',
            self::STATUS_MENUNGGU
        );
    }

    if ($this->jenisEkspor === 'gagal') {
        $query->whereIn(
            'tp.status_pembayaran',
            self::STATUS_GAGAL
        );
    }

    // Filter metode pembayaran
    if ($this->metodeEkspor === 'belum_dipilih') {

        $query->whereNull('tp.metode');

    } elseif ($this->metodeEkspor !== 'semua') {

        $query->where(
            'tp.metode',
            $this->metodeEkspor
        );
    }

    // Judul laporan
    $judul = match ($this->jenisEkspor) {
        'berhasil' => 'Laporan Transaksi Berhasil',
        'menunggu' => 'Laporan Transaksi Menunggu',
        'gagal' => 'Laporan Transaksi Gagal',
        default => 'Laporan Seluruh Transaksi',
    };

    // Nama file Excel
    $namaFile = 'Transaksi_'
        . ucfirst($this->jenisEkspor)
        . '_'
        . $mulai->format('Y-m-d')
        . '_'
        . $akhir->format('Y-m-d')
        . '.xlsx';

    $labelMetode = match ($this->metodeEkspor) {
        'semua' => 'Semua Metode',
        'belum_dipilih' => 'Belum Dipilih',
        default => ucwords(
            str_replace('_', ' ', $this->metodeEkspor)
        ),
    };

    // Menutup modal
    $this->dispatch(
        'close-modal',
        id: 'modal-ekspor-transaksi'
    );

    // Membuat dan mengunduh file Excel
    return response()->streamDownload(
        function () use (
            $query,
            $judul,
            $mulai,
            $akhir,
            $labelMetode
        ) {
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
                    'Periode',
                    $mulai->format('d/m/Y')
                        . ' - '
                        . $akhir->format('d/m/Y'),
                ]));

                $writer->addRow(Row::fromValues([
                    'Metode Pembayaran',
                    $labelMetode,
                ]));

                $writer->addRow(Row::fromValues(['']));

                // Header tabel Excel
                $writer->addRow(Row::fromValues([
                    'ID Transaksi',
                    'ID Pemesanan',
                    'Nama Pemesan',
                    'Jenis Pemesanan',
                    'Waktu Transaksi',
                    'Waktu Pembayaran',
                    'Tanggal Kunjungan',
                    'Jumlah Tiket',
                    'Metode Pembayaran',
                    'Status Pembayaran',
                    'Total Transaksi',
                    'Uang Diterima',
                    'Kembalian',
                    'ID Order Midtrans',
                ]));

                // Variabel ringkasan
                $totalTransaksi = 0;
                $totalBerhasil = 0;
                $totalMenunggu = 0;
                $totalGagal = 0;
                $totalPendapatan = 0;

                // Menulis seluruh transaksi sesuai filter
                foreach (
                    $query
                        ->orderByDesc('tp.waktu_transaksi')
                        ->orderByDesc('tp.id_transaksi')
                        ->cursor() as $transaksi
                ) {
                    $status = $this->getLabelStatus(
                        $transaksi->status_pembayaran
                    );

                    $writer->addRow(Row::fromValues([
                        $transaksi->id_transaksi,

                        $transaksi->id_pemesanan,

                        $transaksi->nama_pemesan ?? '-',

                        ucfirst(
                            $transaksi->jenis_pemesanan ?? '-'
                        ),

                        $transaksi->waktu_transaksi
                            ? Carbon::parse(
                                $transaksi->waktu_transaksi
                            )->format('d/m/Y H:i')
                            : '-',

                        $transaksi->waktu_bayar
                            ? Carbon::parse(
                                $transaksi->waktu_bayar
                            )->format('d/m/Y H:i')
                            : '-',

                        $transaksi->tanggal_kunjungan
                            ? Carbon::parse(
                                $transaksi->tanggal_kunjungan
                            )->format('d/m/Y')
                            : '-',

                        (int) $transaksi->jumlah_tiket,

                        $transaksi->metode
                            ? ucwords(str_replace(
                                '_',
                                ' ',
                                $transaksi->metode
                            ))
                            : '-',

                        $status,

                        (float) $transaksi->jumlah_bayar,

                        $transaksi->uang_diterima !== null
                            ? (float) $transaksi->uang_diterima
                            : '-',

                        $transaksi->kembalian !== null
                            ? (float) $transaksi->kembalian
                            : '-',

                        $transaksi->order_id_midtrans ?? '-',
                    ]));

                    // Menghitung ringkasan transaksi
                    $totalTransaksi++;

                    if ($status === 'Berhasil') {
                        $totalBerhasil++;

                        $totalPendapatan +=
                            (float) $transaksi->jumlah_bayar;
                    }

                    if ($status === 'Menunggu') {
                        $totalMenunggu++;
                    }

                    if ($status === 'Gagal') {
                        $totalGagal++;
                    }
                }

                // Jika tidak ada data
                if ($totalTransaksi === 0) {
                    $writer->addRow(Row::fromValues([
                        'Tidak ada transaksi sesuai filter.',
                    ]));
                }

                // Ringkasan laporan
                $writer->addRow(Row::fromValues(['']));

                $writer->addRow(Row::fromValues([
                    'RINGKASAN TRANSAKSI',
                ]));

                $writer->addRow(Row::fromValues([
                    'Total Transaksi',
                    $totalTransaksi,
                ]));

                $writer->addRow(Row::fromValues([
                    'Transaksi Berhasil',
                    $totalBerhasil,
                ]));

                $writer->addRow(Row::fromValues([
                    'Transaksi Menunggu',
                    $totalMenunggu,
                ]));

                $writer->addRow(Row::fromValues([
                    'Transaksi Gagal',
                    $totalGagal,
                ]));

                $writer->addRow(Row::fromValues([
                    'Total Pendapatan (Rp)',
                    $totalPendapatan,
                ]));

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