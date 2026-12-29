<?php

namespace App\Filament\TadahuwukPengelola\Pages;

use BackedEnum;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;

class PengaturanKuota extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan Kuota';

    protected static ?string $title = 'Pengaturan Kuota';

    protected static ?int $navigationSort = 4;

    protected string $view = 'filament.tadahuwuk-pengelola.pages.pengaturan-kuota';

    // DEFAULT KUOTA DAN JAM OPERASIONAL
    private const KUOTA_DEFAULT = 100;
    private const JAM_BUKA_DEFAULT = '08:00:00';
    private const JAM_TUTUP_DEFAULT = '17:00:00';

    // Ubah ke false jika hanya transaksi Berhasil/Lunas yang memakan kuota
    private const HITUNG_MENUNGGU_SEBAGAI_DIPESAN = true;

    private const STATUS_BERHASIL = ['berhasil', 'paid', 'settlement', 'capture', 'lunas'];
    private const STATUS_MENUNGGU = ['menunggu', 'pending'];

    // VARIABEL
    public int $halamanKuota = 1;

    private const PER_HALAMAN = 10;

    public string $bulanAcuan = '';

    #[Locked]
    public string $tanggalEditValue = '';

    public string $tanggalEdit = '';
    public $jumlahKuota = 100;

    public string $jamBukaEdit = '08:00';
    public string $jamTutupEdit = '17:00';

    // INISIALISASI
    public function mount(): void
    {
        $this->bulanAcuan = Carbon::today('Asia/Makassar')
            ->startOfMonth()
            ->toDateString();
    }

    // QUERY HELPER: PEMESANAN YANG MEMAKAN KUOTA
    private function queryPemesananTerhitung()
    {
        $statusTerhitung = self::HITUNG_MENUNGGU_SEBAGAI_DIPESAN
            ? array_merge(self::STATUS_BERHASIL, self::STATUS_MENUNGGU)
            : self::STATUS_BERHASIL;

        $placeholders = implode(', ', array_fill(0, count($statusTerhitung), '?'));

        return DB::table('pemesanan_tiket as pt')
            ->whereRaw(
                "LOWER(TRIM(pt.status_pesanan)) IN ({$placeholders})",
                $statusTerhitung
            )
            ->where(function ($outer) use ($placeholders, $statusTerhitung) {
                $outer
                    // Pesanan tanpa baris transaksi_pembayaran (misal walk-in/offline atau data lama)
                    ->whereNotExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('transaksi_pembayaran as tp')
                            ->whereColumn('tp.id_pemesanan', 'pt.id_pemesanan');
                    })
                    // Atau punya minimal 1 baris transaksi yang masih aktif (anti double-count -R1/-R2)
                    ->orWhereExists(function ($query) use ($placeholders, $statusTerhitung) {
                        $query->select(DB::raw(1))
                            ->from('transaksi_pembayaran as tp')
                            ->whereColumn('tp.id_pemesanan', 'pt.id_pemesanan')
                            ->whereRaw(
                                "LOWER(TRIM(tp.status_pembayaran)) IN ({$placeholders})",
                                $statusTerhitung
                            );
                    });
            });
    }

    private function getDipesanPerKuota(array $idKuotaList): array
    {
        if (empty($idKuotaList)) {
            return [];
        }

        return $this->queryPemesananTerhitung()
            ->whereIn('pt.id_kuota', $idKuotaList)
            ->select('pt.id_kuota')
            ->selectRaw('COALESCE(SUM(pt.jumlah_tiket), 0) as total_dipesan')
            ->groupBy('pt.id_kuota')
            ->pluck('total_dipesan', 'id_kuota')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    // Membaca kapasitas awal dari kuota_awal.
    // Jika baris lama belum punya kuota_awal (NULL), rekonstruksi dari kuota_harian (sisa) + jumlah dipesan.
    private function hitungKapasitas(?object $data, int $jumlahDipesan): int
    {
        if (!$data) {
            return self::KUOTA_DEFAULT;
        }

        if ($data->kuota_awal !== null) {
            return (int) $data->kuota_awal;
        }

        return max(0, (int) ($data->kuota_harian ?? 0)) + $jumlahDipesan;
    }

    // FILTER BULAN
    public function getLabelBulan(): string
    {
        return Carbon::parse($this->bulanAcuan)
            ->locale('id')
            ->translatedFormat('F Y');
    }

    public function bulanSebelumnya(): void
    {
        $this->bulanAcuan = Carbon::parse($this->bulanAcuan)
            ->subMonthNoOverflow()
            ->startOfMonth()
            ->toDateString();
        $this->halamanKuota = 1;
    }

    public function bulanBerikutnya(): void
    {
        $this->bulanAcuan = Carbon::parse($this->bulanAcuan)
            ->addMonthNoOverflow()
            ->startOfMonth()
            ->toDateString();
        $this->halamanKuota = 1;
    }

    // STATISTIK KUOTA HARI INI
    public function getKuotaHariIni(): int
    {
        $data = DB::table('kuota_harian')
            ->whereDate(
                'tanggal_kunjungan',
                Carbon::today('Asia/Makassar')->toDateString()
            )
            ->first();

        if (!$data) {
            return self::KUOTA_DEFAULT;
        }

        if ($data->kuota_awal !== null) {
            return (int) $data->kuota_awal;
        }

        return max(0, (int) ($data->kuota_harian ?? 0)) + $this->getDipesanHariIni();
    }

    public function getDipesanHariIni(): int
    {
        $idKuota = DB::table('kuota_harian')
            ->whereDate(
                'tanggal_kunjungan',
                Carbon::today('Asia/Makassar')->toDateString()
            )
            ->value('id_kuota');

        if (!$idKuota) {
            return 0;
        }

        return (int) $this->queryPemesananTerhitung()
            ->where('pt.id_kuota', $idKuota)
            ->sum('pt.jumlah_tiket');
    }

    public function getSisaKuotaHariIni(): int
    {
        return max(0, $this->getKuotaHariIni() - $this->getDipesanHariIni());
    }

    // DAFTAR KUOTA HARIAN
    public function getDaftarKuota()
    {
        $awalBulan = Carbon::parse($this->bulanAcuan)
            ->startOfMonth();

        $akhirBulan = Carbon::parse($this->bulanAcuan)
            ->endOfMonth();

        $dataDatabase = DB::table('kuota_harian')
            ->whereBetween('tanggal_kunjungan', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString(),
            ])
            ->get()
            ->keyBy(fn ($item) => Carbon::parse($item->tanggal_kunjungan)->toDateString());

        $idKuotaList = $dataDatabase
            ->pluck('id_kuota')
            ->filter()
            ->values()
            ->all();

        $dipesanPerKuota = $this->getDipesanPerKuota($idKuotaList);

        $daftarKuota = collect();

        foreach (CarbonPeriod::create($awalBulan, $akhirBulan) as $tanggal) {
            $tanggalString = $tanggal->toDateString();

            $data = $dataDatabase->get($tanggalString);
            $jumlahDipesan = $data ? ($dipesanPerKuota[$data->id_kuota] ?? 0) : 0;
            $kuotaAwal = $this->hitungKapasitas($data, $jumlahDipesan);

            $daftarKuota->push((object) [
                'id_kuota' => $data->id_kuota ?? null,
                'tanggal_kunjungan' => $tanggalString,
                'kuota_harian' => $kuotaAwal,
                'jumlah_dipesan' => $jumlahDipesan,
                'sisa_kuota' => max(0, $kuotaAwal - $jumlahDipesan),
                'jam_buka' => $data->jam_buka ?? self::JAM_BUKA_DEFAULT,
                'jam_tutup' => $data->jam_tutup ?? self::JAM_TUTUP_DEFAULT,
            ]);
        }

        return $daftarKuota
            ->forPage($this->halamanKuota, self::PER_HALAMAN)
            ->values();
    }

    public function getJumlahHalamanKuota(): int
    {
        $jumlahHari = Carbon::parse($this->bulanAcuan)->daysInMonth;

        return (int) ceil($jumlahHari / self::PER_HALAMAN);
    }

    public function pindahHalamanKuota(int $halaman): void
    {
        $jumlahHalaman = $this->getJumlahHalamanKuota();

        if ($halaman < 1 || $halaman > $jumlahHalaman) {
            return;
        }

        $this->halamanKuota = $halaman;
    }

    public function tanggalBisaDiedit(string $tanggal): bool
    {
        return Carbon::parse($tanggal)->toDateString()
            >= Carbon::today('Asia/Makassar')->toDateString();
    }

    // EDIT KUOTA
    public function editKuota(string $tanggal): void
    {
        if (!$this->tanggalBisaDiedit($tanggal)) {
            Notification::make()
                ->title('Tanggal sudah lewat')
                ->body('Pengaturan kuota untuk tanggal yang sudah lewat tidak dapat diubah.')
                ->warning()
                ->send();

            return;
        }

        $data = DB::table('kuota_harian')
            ->whereDate('tanggal_kunjungan', $tanggal)
            ->first();

        $this->resetValidation();

        $this->tanggalEditValue = Carbon::parse($tanggal)->toDateString();

        $this->tanggalEdit = Carbon::parse($tanggal)
            ->locale('id')
            ->translatedFormat('d F Y');

        if ($data) {
            $jumlahDipesan = $data->kuota_awal === null
                ? (int) $this->queryPemesananTerhitung()
                    ->where('pt.id_kuota', $data->id_kuota)
                    ->sum('pt.jumlah_tiket')
                : 0;

            $this->jumlahKuota = $this->hitungKapasitas($data, $jumlahDipesan);
        } else {
            $this->jumlahKuota = self::KUOTA_DEFAULT;
        }

        $this->jamBukaEdit = $data
            ? substr($data->jam_buka, 0, 5)
            : substr(self::JAM_BUKA_DEFAULT, 0, 5);

        $this->jamTutupEdit = $data
            ? substr($data->jam_tutup, 0, 5)
            : substr(self::JAM_TUTUP_DEFAULT, 0, 5);

        $this->dispatch('open-modal', id: 'modal-edit-kuota');
    }

    // SIMPAN EDIT KUOTA
    public function simpanEditKuota(): void
    {
        if (
            $this->tanggalEditValue === '' ||
            !$this->tanggalBisaDiedit($this->tanggalEditValue)
        ) {
            Notification::make()
                ->title('Pengaturan tidak dapat disimpan')
                ->body('Tanggal kunjungan sudah lewat.')
                ->warning()
                ->send();

            return;
        }

        $this->validate([
            'jumlahKuota' => 'required|integer|min:0|max:2147483647',
            'jamBukaEdit' => 'required|date_format:H:i',
            'jamTutupEdit' => 'required|date_format:H:i|after:jamBukaEdit',
        ], [
            'jumlahKuota.required' => 'Jumlah kuota wajib diisi.',
            'jumlahKuota.integer' => 'Jumlah kuota harus berupa bilangan bulat.',
            'jumlahKuota.min' => 'Kuota tidak boleh negatif.',
            'jumlahKuota.max' => 'Jumlah kuota terlalu besar.',
            'jamBukaEdit.required' => 'Jam buka wajib diisi.',
            'jamBukaEdit.date_format' => 'Format jam buka tidak valid.',
            'jamTutupEdit.required' => 'Jam tutup wajib diisi.',
            'jamTutupEdit.date_format' => 'Format jam tutup tidak valid.',
            'jamTutupEdit.after' => 'Jam tutup harus setelah jam buka.',
        ]);

        DB::transaction(function () {
            // Buat record default jika tanggal belum tersimpan.
            // kuota_awal = kapasitas maksimal, kuota_harian = sisa kuota.
            DB::table('kuota_harian')->insertOrIgnore([
                'tanggal_kunjungan' => $this->tanggalEditValue,
                'kuota_awal' => self::KUOTA_DEFAULT,
                'kuota_harian' => self::KUOTA_DEFAULT,
                'jam_buka' => self::JAM_BUKA_DEFAULT,
                'jam_tutup' => self::JAM_TUTUP_DEFAULT,
            ]);

            $kuota = DB::table('kuota_harian')
                ->whereDate('tanggal_kunjungan', $this->tanggalEditValue)
                ->lockForUpdate()
                ->first();

            if (!$kuota) {
                throw ValidationException::withMessages([
                    'jumlahKuota' => 'Data kuota tidak ditemukan.',
                ]);
            }

            // Hitung tiket dari pemesanan yang aktif (online + walk-in/offline, tidak gagal/batal/expired).
            $jumlahDipesan = (int) $this->queryPemesananTerhitung()
                ->where('pt.id_kuota', $kuota->id_kuota)
                ->sum('pt.jumlah_tiket');

            $kuotaAwalBaru = (int) $this->jumlahKuota;

            if ($kuotaAwalBaru < $jumlahDipesan) {
                throw ValidationException::withMessages([
                    'jumlahKuota' => "Kuota tidak boleh lebih kecil dari jumlah tiket yang sudah dipesan ({$jumlahDipesan} tiket).",
                ]);
            }

            // Cek apakah sudah ada pemesanan aktif sebelum mengubah jam operasional.
            $adaPemesanan = $this->queryPemesananTerhitung()
                ->where('pt.id_kuota', $kuota->id_kuota)
                ->exists();

            $jamBerubah =
                $this->jamBukaEdit !== substr($kuota->jam_buka, 0, 5)
                || $this->jamTutupEdit !== substr($kuota->jam_tutup, 0, 5);

            if ($adaPemesanan && $jamBerubah) {
                throw ValidationException::withMessages([
                    'jamTutupEdit' => 'Jam operasional belum dapat diubah karena sudah terdapat pemesanan aktif.',
                ]);
            }

            DB::table('kuota_harian')
                ->where('id_kuota', $kuota->id_kuota)
                ->update([
                    'kuota_awal' => $kuotaAwalBaru,
                    'kuota_harian' => $kuotaAwalBaru - $jumlahDipesan,
                    'jam_buka' => $this->jamBukaEdit . ':00',
                    'jam_tutup' => $this->jamTutupEdit . ':00',
                ]);
        });

        $bulanEdit = Carbon::parse($this->tanggalEditValue)
            ->startOfMonth()
            ->toDateString();

        $this->bulanAcuan = $bulanEdit;

        $this->dispatch('close-modal', id: 'modal-edit-kuota');

        $this->reset([
            'tanggalEditValue',
            'tanggalEdit',
            'jumlahKuota',
            'jamBukaEdit',
            'jamTutupEdit',
        ]);

        Notification::make()
            ->title('Kuota berhasil diperbarui')
            ->success()
            ->send();
    }
}