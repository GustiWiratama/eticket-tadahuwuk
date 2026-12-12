<x-filament-panels::page>

    <p class="kuota-deskripsi">
        Kelola kapasitas dan jam operasional kunjungan wisatawan setiap hari.
    </p>

    {{-- KARTU RINGKASAN --}}

    <div class="kuota-ringkasan">

        <div class="kuota-kartu">
            <div class="kuota-kartu-judul">
                Kuota Hari Ini
            </div>

            <div class="kuota-kartu-nilai">
                {{ $this->getKuotaHariIni() === null
                    ? '—'
                    : number_format($this->getKuotaHariIni(), 0, ',', '.') . ' orang' }}
            </div>

            <div class="kuota-kartu-deskripsi">
                Kapasitas maksimal wisatawan hari ini
            </div>
        </div>

        <div class="kuota-kartu">
            <div class="kuota-kartu-judul">
                Sisa Kuota Hari Ini
            </div>

            <div class="kuota-kartu-nilai">
                —
            </div>

            <div class="kuota-kartu-deskripsi">
                Menunggu integrasi data pemesanan tiket
            </div>
        </div>

    </div>

    {{-- DAFTAR KUOTA HARIAN --}}

    <div class="kuota-panel">

        <div class="kuota-panel-header">

            <div>
                <h2>Daftar Kuota Harian</h2>
                <p>Kelola kuota dan jam operasional berdasarkan tanggal kunjungan.</p>
            </div>

            <button
                type="button"
                class="kuota-btn-tambah"
                wire:click="bukaModalTambah"
            >
                <x-heroicon-o-plus />
                Tambah Kuota
            </button>

        </div>

        {{-- FILTER BULAN --}}

        <div class="kuota-filter">

            <div class="kuota-filter-bulan">

                <button
                    type="button"
                    wire:click="bulanSebelumnya"
                    class="kuota-btn-bulan"
                    aria-label="Bulan sebelumnya"
                >
                    <x-heroicon-o-chevron-left />
                </button>

                <span class="kuota-label-bulan">
                    {{ $this->getLabelBulan() }}
                </span>

                <button
                    type="button"
                    wire:click="bulanBerikutnya"
                    class="kuota-btn-bulan"
                    aria-label="Bulan berikutnya"
                >
                    <x-heroicon-o-chevron-right />
                </button>

            </div>

        </div>

        {{-- TABEL KUOTA --}}

        <div class="kuota-table-wrapper">

            <table class="kuota-table">

                <thead>
                    <tr>
                        <th>Tanggal Kunjungan</th>
                        <th>Kuota Harian</th>
                        <th>Jam Operasional</th>
                        <th>Dipesan</th>
                        <th>Sisa Kuota</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($this->getDaftarKuota() as $kuota)

                        <tr wire:key="kuota-{{ $kuota->id_kuota }}">

                            <td>
                                {{ \Carbon\Carbon::parse($kuota->tanggal_kunjungan)
                                    ->locale('id')
                                    ->translatedFormat('d F Y') }}
                            </td>

                            <td>
                                {{ number_format($kuota->kuota_harian, 0, ',', '.') }} orang
                            </td>

                            <td class="kuota-jam-operasional">
                                {{ substr($kuota->jam_buka, 0, 5) }}
                                -
                                {{ substr($kuota->jam_tutup, 0, 5) }}
                                WITA
                            </td>

                            <td>—</td>

                            <td>—</td>

                            <td>
                                <button
                                    type="button"
                                    class="kuota-btn-edit"
                                    wire:click="editKuota({{ $kuota->id_kuota }})"
                                >
                                    <x-heroicon-o-pencil-square />
                                    Edit
                                </button>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="kuota-empty">
                                Belum ada data kuota harian.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="kuota-footer">
            Kuota 0 berarti pemesanan pada tanggal tersebut ditutup.
        </div>

    </div>

    {{-- ===================================
         MODAL EDIT KUOTA
    ==================================== --}}

    <x-filament::modal
        id="modal-edit-kuota"
        width="md"
        icon="heroicon-o-pencil-square"
    >

        <x-slot name="heading">
            Edit Kuota Harian
        </x-slot>

        <x-slot name="description">
            Ubah kapasitas dan jam operasional wisatawan pada tanggal terpilih.
        </x-slot>

        <form
            wire:submit="simpanEditKuota"
            class="kuota-form-modal"
        >

            {{-- TANGGAL KUNJUNGAN --}}

            <div class="kuota-form-field">

                <label>Tanggal Kunjungan</label>

                <input
                    type="text"
                    wire:model="tanggalEdit"
                    disabled
                >

            </div>

            {{-- JUMLAH KUOTA --}}

            <div class="kuota-form-field">

                <label for="jumlah-kuota-edit">
                    Jumlah Kuota Wisatawan *
                </label>

                <input
                    id="jumlah-kuota-edit"
                    type="number"
                    wire:model="jumlahKuota"
                    min="0"
                    step="1"
                    placeholder="Masukkan jumlah kuota"
                >

                @error('jumlahKuota')
                    <span class="kuota-form-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            {{-- JAM OPERASIONAL --}}

            <div class="kuota-form-jam">

                <div class="kuota-form-field">

                    <label for="jam-buka-edit">
                        Jam Buka (WITA) *
                    </label>

                    <input
                        id="jam-buka-edit"
                        type="time"
                        wire:model="jamBukaEdit"
                    >

                    @error('jamBukaEdit')
                        <span class="kuota-form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <div class="kuota-form-field">

                    <label for="jam-tutup-edit">
                        Jam Tutup (WITA) *
                    </label>

                    <input
                        id="jam-tutup-edit"
                        type="time"
                        wire:model="jamTutupEdit"
                    >

                    @error('jamTutupEdit')
                        <span class="kuota-form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

            </div>

            {{-- CATATAN --}}

            <div class="kuota-form-catatan">

                <x-heroicon-o-information-circle />

                <span>
                    Kuota 0 berarti pemesanan pada tanggal
                    tersebut ditutup.
                </span>

            </div>

            {{-- TOMBOL AKSI --}}

            <div class="kuota-form-actions">

                <button
                    type="button"
                    class="kuota-btn-batal"
                    wire:click="$dispatch('close-modal', { id: 'modal-edit-kuota' })"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="kuota-btn-simpan"
                    wire:loading.attr="disabled"
                    wire:target="simpanEditKuota"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </x-filament::modal>

    {{-- ===================================
         MODAL TAMBAH KUOTA
    ==================================== --}}

    <x-filament::modal
        id="modal-tambah-kuota"
        width="md"
        icon="heroicon-o-plus-circle"
    >

        <x-slot name="heading">
            Tambah Kuota Harian
        </x-slot>

        <x-slot name="description">
            Tentukan kapasitas dan jam operasional kunjungan wisatawan.
        </x-slot>

        <form
            wire:submit="simpanKuota"
            class="kuota-form-modal"
        >

            {{-- TANGGAL KUNJUNGAN --}}

            <div class="kuota-form-field">

                <label for="tanggal-tambah">
                    Tanggal Kunjungan *
                </label>

                <input
                    id="tanggal-tambah"
                    type="date"
                    wire:model="tanggalTambah"
                    min="{{ now('Asia/Makassar')->toDateString() }}"
                >

                @error('tanggalTambah')
                    <span class="kuota-form-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            {{-- JUMLAH KUOTA --}}

            <div class="kuota-form-field">

                <label for="jumlah-kuota-tambah">
                    Jumlah Kuota Wisatawan *
                </label>

                <input
                    id="jumlah-kuota-tambah"
                    type="number"
                    wire:model="kuotaTambah"
                    min="0"
                    step="1"
                    placeholder="Masukkan jumlah kuota"
                >

                @error('kuotaTambah')
                    <span class="kuota-form-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            {{-- JAM OPERASIONAL --}}

            <div class="kuota-form-jam">

                <div class="kuota-form-field">

                    <label for="jam-buka-tambah">
                        Jam Buka (WITA) *
                    </label>

                    <input
                        id="jam-buka-tambah"
                        type="time"
                        wire:model="jamBukaTambah"
                    >

                    @error('jamBukaTambah')
                        <span class="kuota-form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <div class="kuota-form-field">

                    <label for="jam-tutup-tambah">
                        Jam Tutup (WITA) *
                    </label>

                    <input
                        id="jam-tutup-tambah"
                        type="time"
                        wire:model="jamTutupTambah"
                    >

                    @error('jamTutupTambah')
                        <span class="kuota-form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

            </div>

            {{-- CATATAN --}}

            <div class="kuota-form-catatan">

                <x-heroicon-o-information-circle />

                <span>
                    Setiap tanggal hanya dapat memiliki satu kuota harian.
                    Jam operasional default adalah 08.00–17.00 WITA
                    dan dapat disesuaikan.
                </span>

            </div>

            {{-- TOMBOL AKSI --}}

            <div class="kuota-form-actions">

                <button
                    type="button"
                    class="kuota-btn-batal"
                    wire:click="$dispatch('close-modal', { id: 'modal-tambah-kuota' })"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="kuota-btn-simpan"
                    wire:loading.attr="disabled"
                    wire:target="simpanKuota"
                >
                    Simpan Kuota
                </button>

            </div>

        </form>

    </x-filament::modal>

</x-filament-panels::page>