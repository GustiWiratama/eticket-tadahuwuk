<?php

namespace App\Filament\TadahuwukPengelola\Pages;

use BackedEnum;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;
use Livewire\Attributes\Locked;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;

class PengaturanKuota extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan Kuota';

    protected static ?string $title = 'Pengaturan Kuota';

    protected static ?int $navigationSort = 4;

    protected string $view = 'filament.tadahuwuk-pengelola.pages.pengaturan-kuota';

    // ==============================
    // VARIABEL
    // ==============================

    public string $bulanAcuan = '';

    // Variabel tambah kuota
    public string $tanggalTambah = '';
    public $kuotaTambah = null;

    public string $jamBukaTambah = '08:00';
    public string $jamTutupTambah = '17:00';

    // Variabel edit kuota
    #[Locked]
    public ?int $idEdit = null;

    public string $tanggalEdit = '';
    public $jumlahKuota = null;

    public string $jamBukaEdit = '';
    public string $jamTutupEdit = '';

    // ==============================
    // INISIALISASI HALAMAN
    // ==============================

    public function mount(): void
    {
        $this->bulanAcuan = Carbon::today('Asia/Makassar')
            ->startOfMonth()
            ->toDateString();
    }

    // ==============================
    // FILTER BULAN
    // ==============================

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
    }

    public function bulanBerikutnya(): void
    {
        $this->bulanAcuan = Carbon::parse($this->bulanAcuan)
            ->addMonthNoOverflow()
            ->startOfMonth()
            ->toDateString();
    }

    // ==============================
    // STATISTIK KUOTA
    // ==============================

    public function getKuotaHariIni(): ?int
    {
        $kuota = DB::table('kuota_harian')
            ->whereDate(
                'tanggal_kunjungan',
                Carbon::today('Asia/Makassar')->toDateString()
            )
            ->value('kuota_harian');

        return $kuota === null ? null : (int) $kuota;
    }

    // ==============================
    // DAFTAR KUOTA HARIAN
    // ==============================

    public function getDaftarKuota()
    {
        $awalBulan = Carbon::parse($this->bulanAcuan)
            ->startOfMonth()
            ->toDateString();

        $akhirBulan = Carbon::parse($this->bulanAcuan)
            ->endOfMonth()
            ->toDateString();

        return DB::table('kuota_harian')
            ->whereBetween('tanggal_kunjungan', [
                $awalBulan,
                $akhirBulan
            ])
            ->orderBy('tanggal_kunjungan', 'asc')
            ->get();
    }

    // ==============================
    // TAMBAH KUOTA
    // ==============================

    public function bukaModalTambah(): void
    {
        $this->resetValidation();

        $this->tanggalTambah = Carbon::today('Asia/Makassar')
            ->toDateString();

        $this->kuotaTambah = null;

        // Jam operasional default
        $this->jamBukaTambah = '08:00';
        $this->jamTutupTambah = '17:00';

        $this->dispatch(
            'open-modal',
            id: 'modal-tambah-kuota'
        );
    }

    public function simpanKuota(): void
    {
        $this->validate([
            'tanggalTambah' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' . Carbon::today('Asia/Makassar')->toDateString(),
                'unique:kuota_harian,tanggal_kunjungan',
            ],

            'kuotaTambah' => 'required|integer|min:0|max:2147483647',

            'jamBukaTambah' => 'required|date_format:H:i',

            'jamTutupTambah' => 'required|date_format:H:i|after:jamBukaTambah',

        ], [
            'tanggalTambah.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggalTambah.date_format' => 'Format tanggal tidak valid.',
            'tanggalTambah.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'tanggalTambah.unique' => 'Kuota pada tanggal ini sudah tersedia.',

            'kuotaTambah.required' => 'Jumlah kuota wajib diisi.',
            'kuotaTambah.integer' => 'Jumlah kuota harus berupa bilangan bulat.',
            'kuotaTambah.min' => 'Kuota tidak boleh negatif.',
            'kuotaTambah.max' => 'Jumlah kuota terlalu besar.',

            'jamBukaTambah.required' => 'Jam buka wajib diisi.',
            'jamBukaTambah.date_format' => 'Format jam buka tidak valid.',

            'jamTutupTambah.required' => 'Jam tutup wajib diisi.',
            'jamTutupTambah.date_format' => 'Format jam tutup tidak valid.',
            'jamTutupTambah.after' => 'Jam tutup harus setelah jam buka.',
        ]);

        try {
            DB::table('kuota_harian')->insert([
                'tanggal_kunjungan' => $this->tanggalTambah,
                'kuota_harian' => (int) $this->kuotaTambah,
                'jam_buka' => $this->jamBukaTambah . ':00',
                'jam_tutup' => $this->jamTutupTambah . ':00',
            ]);

        } catch (UniqueConstraintViolationException $e) {

            $this->addError(
                'tanggalTambah',
                'Kuota pada tanggal ini sudah tersedia.'
            );

            return;
        }

        $this->bulanAcuan = Carbon::parse($this->tanggalTambah)
            ->startOfMonth()
            ->toDateString();

        $this->dispatch(
            'close-modal',
            id: 'modal-tambah-kuota'
        );

        $this->reset([
            'tanggalTambah',
            'kuotaTambah',
            'jamBukaTambah',
            'jamTutupTambah',
        ]);

        Notification::make()
            ->title('Kuota berhasil ditambahkan')
            ->success()
            ->send();
    }

    // ==============================
    // EDIT KUOTA
    // ==============================

    public function editKuota(int $id): void
    {
        $kuota = DB::table('kuota_harian')
            ->where('id_kuota', $id)
            ->first();

        if (!$kuota) {
            return;
        }

        $this->resetValidation();

        $this->idEdit = $kuota->id_kuota;

        $this->tanggalEdit = Carbon::parse(
            $kuota->tanggal_kunjungan
        )->locale('id')->translatedFormat('d F Y');

        $this->jumlahKuota = $kuota->kuota_harian;

        // Mengambil jam operasional dari database
        $this->jamBukaEdit = substr($kuota->jam_buka, 0, 5);
        $this->jamTutupEdit = substr($kuota->jam_tutup, 0, 5);

        $this->dispatch(
            'open-modal',
            id: 'modal-edit-kuota'
        );
    }

    public function simpanEditKuota(): void
    {
        $this->validate([
            'jumlahKuota' => 'required|integer|min:0|max:2147483647',

            'jamBukaEdit' => 'required|date_format:H:i',

            'jamTutupEdit' => 'required|date_format:H:i|after:jamBukaEdit',

        ], [
            'jumlahKuota.required' => 'Jumlah kuota wajib diisi.',
            'jumlahKuota.integer' => 'Jumlah kuota harus berupa bilangan bulat.',
            'jumlahKuota.min' => 'Jumlah kuota tidak boleh negatif.',
            'jumlahKuota.max' => 'Jumlah kuota terlalu besar.',

            'jamBukaEdit.required' => 'Jam buka wajib diisi.',
            'jamBukaEdit.date_format' => 'Format jam buka tidak valid.',

            'jamTutupEdit.required' => 'Jam tutup wajib diisi.',
            'jamTutupEdit.date_format' => 'Format jam tutup tidak valid.',
            'jamTutupEdit.after' => 'Jam tutup harus setelah jam buka.',
        ]);

        if ($this->idEdit === null) {
            return;
        }

        DB::transaction(function () {

            $kuota = DB::table('kuota_harian')
                ->where('id_kuota', $this->idEdit)
                ->lockForUpdate()
                ->first();

            if (!$kuota) {
                throw ValidationException::withMessages([
                    'jumlahKuota' => 'Data kuota tidak ditemukan.',
                ]);
            }

            // Menghitung jumlah tiket yang sudah tercatat
            $jumlahDipesan = DB::table('pemesanan_tiket')
                ->where('id_kuota', $this->idEdit)
                ->sum('jumlah_tiket');

            // Mencegah kuota lebih kecil dari jumlah pemesanan
            if ($this->jumlahKuota < $jumlahDipesan) {

                throw ValidationException::withMessages([
                    'jumlahKuota' => 'Kuota tidak boleh lebih kecil dari jumlah tiket yang sudah tercatat.',
                ]);
            }

            // Memeriksa apakah sudah terdapat pemesanan
            $adaPemesanan = DB::table('pemesanan_tiket')
                ->where('id_kuota', $this->idEdit)
                ->exists();

            // Memeriksa perubahan jam operasional
            $jamBerubah =
                $this->jamBukaEdit !== substr($kuota->jam_buka, 0, 5)
                || $this->jamTutupEdit !== substr($kuota->jam_tutup, 0, 5);

            // Pengamanan sementara sebelum integrasi pemesanan
            if ($adaPemesanan && $jamBerubah) {

                throw ValidationException::withMessages([
                    'jamTutupEdit' => 'Jam operasional belum dapat diubah karena sudah terdapat pemesanan.',
                ]);
            }

            // Memperbarui kuota dan jam operasional
            DB::table('kuota_harian')
                ->where('id_kuota', $this->idEdit)
                ->update([
                    'kuota_harian' => (int) $this->jumlahKuota,
                    'jam_buka' => $this->jamBukaEdit . ':00',
                    'jam_tutup' => $this->jamTutupEdit . ':00',
                ]);
        });

        $this->dispatch(
            'close-modal',
            id: 'modal-edit-kuota'
        );

        $this->reset([
            'idEdit',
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