<?php

namespace App\Filament\TadahuwukPengelola\Pages;

use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use BackedEnum;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;

class InformasiHariSuci extends Page
{
    protected string $view =
        'filament.tadahuwuk-pengelola.pages.informasi-hari-suci';

    protected static ?string $navigationLabel =
        'Informasi Hari Suci';

    protected static ?string $title =
        'Informasi Hari Suci';

    protected static string | BackedEnum | null $navigationIcon =
        Heroicon::OutlinedCalendarDays;

    protected static ?int $navigationSort = 5;

    // Data form informasi hari suci
    public string $namaEvent = '';
    public string $tanggalEvent = '';
    public ?string $waktuEvent = null;
    public ?string $deskripsiEvent = null;
    // Menyimpan ID informasi yang sedang diedit
    public ?int $idEdit = null;
    // Data informasi yang akan dihapus
    public ?int $idHapus = null;
    public string $namaHapus = '';
    // Dijalankan otomatis setiap halaman dibuka
    public function mount(): void
    {
        $this->nonaktifkanInformasiLewat();
    }

    // Menonaktifkan informasi yang tanggalnya sudah lewat
    protected function nonaktifkanInformasiLewat(): void
    {
        $hariIni = Carbon::today('Asia/Makassar')->toDateString();

        DB::table('hari_suci_event')
            ->where('is_visible', true)
            ->whereDate('tanggal_event', '<', $hariIni)
            ->update([
                'is_visible' => false,
            ]);
    }

    // Menghitung statistik informasi hari suci
    public function getStatistikHariSuci(): array
    {
        $sekarang = Carbon::now('Asia/Makassar');

        // Menghitung informasi yang ditampilkan
        // kepada wisatawan
        $informasiAktif = DB::table('hari_suci_event')
            ->where('is_visible', true)
            ->count();

        // Menghitung jadwal hari suci bulan ini
        $jadwalBulanIni = DB::table('hari_suci_event')
            ->whereMonth('tanggal_event', $sekarang->month)
            ->whereYear('tanggal_event', $sekarang->year)
            ->count();

        return [
            'informasi_aktif' => $informasiAktif,
            'jadwal_bulan_ini' => $jadwalBulanIni,
        ];
    }

    // Mengecek apakah tanggal masih bisa ditambah atau diedit
    public function tanggalBisaDiedit(?string $tanggal): bool
    {
        if (!$tanggal) {
            return false;
        }

        return Carbon::parse($tanggal, 'Asia/Makassar')->toDateString()
            >= Carbon::today('Asia/Makassar')->toDateString();
    }

   // Menyimpan atau memperbarui informasi hari suci
    public function simpanInformasi(): void
    {
        $this->namaEvent = trim($this->namaEvent);

        // Jika sedang mengedit, cek dulu data aslinya sebelum validasi
        if ($this->idEdit !== null) {
            $event = DB::table('hari_suci_event')
                ->where('id_event', $this->idEdit)
                ->first();

            if (!$event) {
                Notification::make()
                    ->title('Informasi tidak ditemukan')
                    ->danger()
                    ->send();

                return;
            }

            if (!$this->tanggalBisaDiedit($event->tanggal_event)) {
                $this->bersihkanForm();

                Notification::make()
                    ->title('Tanggal sudah lewat')
                    ->body('Informasi hari suci untuk tanggal yang sudah lewat tidak dapat diubah.')
                    ->warning()
                    ->send();

                return;
            }
        }

        $hariIni = Carbon::today('Asia/Makassar')->toDateString();

        $this->validate([
            'namaEvent' => ['required', 'string', 'max:100'],
            'tanggalEvent' => ['required', 'date_format:Y-m-d', 'after_or_equal:' . $hariIni],
            'waktuEvent' => ['nullable', 'date_format:H:i'],
            'deskripsiEvent' => ['nullable', 'string', 'max:2000'],
        ], [
            'namaEvent.required' => 'Nama hari suci wajib diisi.',
            'namaEvent.max' => 'Nama hari suci maksimal 100 karakter.',
            'tanggalEvent.required' => 'Tanggal wajib diisi.',
            'tanggalEvent.date_format' => 'Format tanggal tidak valid.',
            'tanggalEvent.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'waktuEvent.date_format' => 'Format waktu tidak valid.',
            'deskripsiEvent.max' => 'Deskripsi maksimal 2000 karakter.',
        ]);

        $data = [
            'nama_event' => $this->namaEvent,
            'tanggal_event' => $this->tanggalEvent,
            'waktu_event' => $this->waktuEvent ?: null,
            'deskripsi_event' => $this->deskripsiEvent ?: null,
        ];

        // Jika sedang mengedit informasi
        if ($this->idEdit !== null) {

            DB::table('hari_suci_event')
                ->where('id_event', $this->idEdit)
                ->update($data);

            Notification::make()
                ->title('Informasi berhasil diperbarui')
                ->success()
                ->send();

        } else {

            // Jika menambahkan informasi baru
            $data['id_staf'] = auth()->id();
            $data['is_visible'] = false;

            DB::table('hari_suci_event')->insert($data);

            Notification::make()
                ->title('Informasi berhasil disimpan')
                ->body('Aktifkan toggle untuk menampilkan informasi kepada wisatawan.')
                ->success()
                ->send();
        }

        $this->bersihkanForm();
    }
    // Membersihkan form dan membatalkan mode edit
    public function bersihkanForm(): void
    {
        $this->reset([
            'idEdit',
            'namaEvent',
            'tanggalEvent',
            'waktuEvent',
            'deskripsiEvent',
        ]);

        $this->resetValidation();
    }
    // Mengambil seluruh informasi hari suci
    public function getDaftarHariSuci()
    {
        return DB::table('hari_suci_event')
            ->orderBy('tanggal_event', 'asc')
            ->orderBy('id_event', 'asc')
            ->get();
    }

    // Mengubah status tampilan informasi
    public function toggleInformasi(int $id): void
    {
        $event = DB::table('hari_suci_event')
            ->where('id_event', $id)
            ->first();

        if (!$event) {
            return;
        }

        if (!$this->tanggalBisaDiedit($event->tanggal_event)) {
            $this->nonaktifkanInformasiLewat();

            Notification::make()
                ->title('Tanggal sudah lewat')
                ->body('Informasi hari suci yang sudah lewat otomatis dinonaktifkan.')
                ->warning()
                ->send();

            return;
        }

        $statusBaru = !(bool) $event->is_visible;

        DB::table('hari_suci_event')
            ->where('id_event', $id)
            ->update([
                'is_visible' => $statusBaru,
            ]);

        Notification::make()
            ->title(
                $statusBaru
                    ? 'Informasi ditampilkan'
                    : 'Informasi disembunyikan'
            )
            ->success()
            ->send();
    }
    // Mengambil informasi yang akan diedit
    public function editInformasi(int $id): void
    {
        $event = DB::table('hari_suci_event')
            ->where('id_event', $id)
            ->first();

        if (!$event) {
            return;
        }
        
        if (!$this->tanggalBisaDiedit($event->tanggal_event)) {
            Notification::make()
                ->title('Tanggal sudah lewat')
                ->body('Informasi hari suci untuk tanggal yang sudah lewat tidak dapat diubah.')
                ->warning()
                ->send();

            return;
        }

        $this->resetValidation();

        $this->idEdit = $event->id_event;
        $this->namaEvent = $event->nama_event;
        $this->tanggalEvent = $event->tanggal_event;

        $this->waktuEvent = $event->waktu_event
            ? substr($event->waktu_event, 0, 5)
            : null;

        $this->deskripsiEvent = $event->deskripsi_event;

        // Mengarahkan halaman ke form
        $this->dispatch('scroll-ke-form-hari-suci');
    }
    // Membuka modal konfirmasi hapus
    public function konfirmasiHapus(int $id): void
    {
        $event = DB::table('hari_suci_event')
            ->where('id_event', $id)
            ->first();

        if (!$event) {
            return;
        }

        $this->idHapus = $event->id_event;
        $this->namaHapus = $event->nama_event;

        $this->dispatch(
            'open-modal',
            id: 'modal-hapus-hari-suci'
        );
    }

    // Menghapus informasi dari database
    public function hapusInformasi(): void
    {
        if ($this->idHapus === null) {
            return;
        }

        $jumlahTerhapus = DB::table('hari_suci_event')
            ->where('id_event', $this->idHapus)
            ->delete();

        if ($this->idEdit === $this->idHapus) {
            $this->bersihkanForm();
        }

        $this->batalHapus();

        if ($jumlahTerhapus > 0) {
            Notification::make()
                ->title('Informasi berhasil dihapus')
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Informasi tidak ditemukan')
                ->warning()
                ->send();
        }
    }

    // Membatalkan penghapusan
    public function batalHapus(): void
    {
        $this->reset([
            'idHapus',
            'namaHapus',
        ]);

        $this->dispatch(
            'close-modal',
            id: 'modal-hapus-hari-suci'
        );
    }   
}