<x-filament-panels::page>

    @php
        $statistik = $this->getStatistikHariSuci();
    @endphp

    {{-- KARTU STATISTIK HARI SUCI --}}
    <div class="hari-suci-ringkasan">

        {{-- INFORMASI AKTIF --}}
        <div class="transaksi-kartu">

            <div class="transaksi-kartu-header">

                <span>Informasi Aktif</span>

                <div class="transaksi-kartu-icon">
                    <x-filament::icon
                        icon="heroicon-o-calendar-days"
                        class="w-6 h-6"
                    />
                </div>

            </div>

            <div class="transaksi-kartu-nilai">
                {{ number_format(
                    $statistik['informasi_aktif'],
                    0, ',', '.'
                ) }}
            </div>

            <p class="transaksi-kartu-deskripsi">
                Ditampilkan kepada wisatawan
            </p>

        </div>

        {{-- JADWAL BULAN INI --}}
        <div class="transaksi-kartu">

            <div class="transaksi-kartu-header">

                <span>Jadwal Bulan Ini</span>

                <div class="transaksi-kartu-icon">
                    <x-filament::icon
                        icon="heroicon-o-calendar"
                        class="w-6 h-6"
                    />
                </div>

            </div>

            <div class="transaksi-kartu-nilai">
                {{ number_format(
                    $statistik['jadwal_bulan_ini'],
                    0, ',', '.'
                ) }}
            </div>

            <p class="transaksi-kartu-deskripsi">
                Hari suci terjadwal bulan ini
            </p>

        </div>

    </div>


    {{-- FORM TAMBAH INFORMASI HARI SUCI --}}
    <div
        class="hari-suci-panel"
        id="form-hari-suci"
        x-data
        x-on:scroll-ke-form-hari-suci.window="
            $el.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            })
        "
    >

        <div class="hari-suci-panel-header">
            <h2>
                {{ $idEdit !== null
                    ? 'Edit Informasi Hari Suci'
                    : 'Tambah Informasi Hari Suci' }}
            </h2>

            <p>
                {{ $idEdit !== null
                    ? 'Perbarui informasi hari suci yang telah tersimpan.'
                    : 'Lengkapi data hari suci untuk memberikan rekomendasi pelukatan kepada wisatawan.' }}
            </p>
        </div>

        <form wire:submit="simpanInformasi">

            <div class="hari-suci-form-grid">

                {{-- NAMA HARI SUCI --}}
                <div class="hari-suci-field">

                    <label>
                        Nama Hari Suci <span>*</span>
                    </label>

                    <input
                        type="text"
                        wire:model="namaEvent"
                        placeholder="Contoh: Purnama"
                        maxlength="100"
                    >

                    @error('namaEvent')
                        <span class="laporan-form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- TANGGAL --}}
                <div class="hari-suci-field">

                    <label>Tanggal <span>*</span></label>

                    <input
                        type="date"
                        wire:model="tanggalEvent"
                        min="{{ now('Asia/Makassar')->toDateString() }}"
                    >

                    @error('tanggalEvent')
                        <span class="laporan-form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- WAKTU --}}
                <div class="hari-suci-field">

                    <label>Waktu (opsional)</label>

                    <input
                        type="time"
                        wire:model="waktuEvent"
                    >

                    @error('waktuEvent')
                        <span class="laporan-form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

            </div>

            {{-- DESKRIPSI --}}
            <div class="hari-suci-field hari-suci-deskripsi">

                <label>Deskripsi (opsional)</label>

                <textarea
                    wire:model="deskripsiEvent"
                    rows="3"
                    maxlength="2000"
                    placeholder="Tambahkan informasi atau rekomendasi pelukatan..."
                ></textarea>

                @error('deskripsiEvent')
                    <span class="laporan-form-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            {{-- TOMBOL FORM --}}
            <div class="hari-suci-form-actions">

                <button
                    type="button"
                    class="hari-suci-btn-reset"
                    wire:click="bersihkanForm"
                >
                    {{ $idEdit !== null
                    ? 'Batal Edit'
                    : 'Bersihkan Form' }}
                </button>

                <button
                    type="submit"
                    class="hari-suci-btn-simpan"
                    wire:loading.attr="disabled"
                    wire:target="simpanInformasi"
                >
                    <span wire:loading.remove
                        wire:target="simpanInformasi">
                        Simpan Informasi
                    </span>

                    <span wire:loading
                        wire:target="simpanInformasi">
                        Menyimpan...
                    </span>
                </button>

            </div>

        </form>

    </div>
    {{-- DAFTAR HARI SUCI --}}
    @php
        $daftarHariSuci = $this->getDaftarHariSuci();
    @endphp

    <div class="hari-suci-daftar">

        {{-- HEADER TABEL --}}
        <div class="hari-suci-daftar-header">

            <h2>Daftar Hari Suci</h2>

            <p>
                {{ $daftarHariSuci->count() }}
                informasi hari suci tersimpan
            </p>

        </div>

        {{-- TABEL --}}
        <div class="hari-suci-table-wrapper">

            <table class="hari-suci-table">

                <thead>
                    <tr>
                        <th>Nama Hari Suci</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Tampilkan ke Wisatawan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($daftarHariSuci as $event)

                        <tr wire:key="hari-suci-{{ $event->id_event }}">

                            {{-- NAMA HARI SUCI --}}
                            <td>
                                <span class="hari-suci-nama">
                                    {{ $event->nama_event }}
                                </span>
                            </td>

                            {{-- TANGGAL --}}
                            <td>
                                {{ \Carbon\Carbon::parse(
                                    $event->tanggal_event
                                )->locale('id')->translatedFormat('d F Y') }}
                            </td>

                            {{-- WAKTU --}}
                            <td>
                                {{ $event->waktu_event
                                    ? substr($event->waktu_event, 0, 5) . ' WITA'
                                    : '-' }}
                            </td>

                            {{-- TOGGLE --}}
                            <td>

                                <div class="hari-suci-toggle-wrapper">

                                    <button
                                        type="button"
                                        role="switch"
                                        aria-label="Tampilkan {{ $event->nama_event }}"
                                        aria-checked="{{ $event->is_visible ? 'true' : 'false' }}"
                                        class="hari-suci-toggle
                                            {{ $event->is_visible ? 'aktif' : '' }}"
                                        wire:click="toggleInformasi({{ $event->id_event }})"
                                        wire:loading.attr="disabled"
                                        wire:target="toggleInformasi"
                                        @disabled(!$this->tanggalBisaDiedit($event->tanggal_event))
                                        title="{{ $this->tanggalBisaDiedit($event->tanggal_event) ? 'Ubah status tampilan' : 'Tanggal sudah lewat' }}"
                                    >
                                        <span></span>
                                    </button>

                                    <span class="hari-suci-toggle-label">
                                        @if (!$this->tanggalBisaDiedit($event->tanggal_event))
                                            Sudah lewat
                                        @else
                                            {{ $event->is_visible
                                                ? 'Ditampilkan'
                                                : 'Disembunyikan' }}
                                        @endif
                                    </span>

                                </div>

                            </td>

                            {{-- AKSI --}}
                            <td>

                                <div class="hari-suci-aksi">
                                    <button
                                        type="button"
                                        class="hari-suci-btn-edit"
                                        wire:click="editInformasi({{ $event->id_event }})"
                                        @disabled(!$this->tanggalBisaDiedit($event->tanggal_event))
                                        title="{{ $this->tanggalBisaDiedit($event->tanggal_event) ? 'Edit informasi' : 'Tanggal sudah lewat' }}"
                                    >
                                        Edit
                                    </button>

                                   <button
                                        type="button"
                                        class="hari-suci-btn-hapus"
                                        wire:click="konfirmasiHapus({{ $event->id_event }})"
                                    >
                                        Hapus
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5">

                                <div class="hari-suci-empty">

                                    <x-filament::icon
                                        icon="heroicon-o-calendar-days"
                                        class="w-10 h-10"
                                    />

                                    <h3>Belum ada informasi hari suci</h3>

                                    <p>
                                        Tambahkan informasi hari suci
                                        melalui form di atas.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- KETERANGAN --}}
        <div class="hari-suci-daftar-footer">

            <x-filament::icon
                icon="heroicon-o-information-circle"
                class="w-5 h-5"
            />

            <span>
                Aktifkan toggle untuk menampilkan informasi
                kepada wisatawan.
            </span>

        </div>

    </div>
   
    {{-- MODAL KONFIRMASI HAPUS --}}
    <x-filament::modal
        id="modal-hapus-hari-suci"
        width="md"
        icon="heroicon-o-exclamation-triangle"
        icon-color="danger"
    >

        <x-slot name="heading">
            Hapus Informasi Hari Suci?
        </x-slot>

        <x-slot name="description">
            Informasi "{{ $namaHapus }}" akan dihapus
            secara permanen dan tidak dapat dikembalikan.
        </x-slot>

        <div class="hari-suci-hapus-actions">

            <button
                type="button"
                class="hari-suci-btn-reset"
                wire:click="batalHapus"
            >
                Batal
            </button>

            <button
                type="button"
                class="hari-suci-btn-konfirmasi-hapus"
                wire:click="hapusInformasi"
                wire:loading.attr="disabled"
                wire:target="hapusInformasi"
            >
                <span
                    wire:loading.remove
                    wire:target="hapusInformasi"
                >
                    Ya, Hapus
                </span>

                <span
                    wire:loading
                    wire:target="hapusInformasi"
                >
                    Menghapus...
                </span>
            </button>

        </div>

    </x-filament::modal>
</x-filament-panels::page>