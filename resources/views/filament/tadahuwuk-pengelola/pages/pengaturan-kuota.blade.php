<x-filament-panels::page>

    @php
        $kuotaHariIni = $this->getKuotaHariIni();
        $dipesanHariIni = $this->getDipesanHariIni();
        $sisaKuotaHariIni = max(0, $kuotaHariIni - $dipesanHariIni);
        $jumlahHalamanKuota = $this->getJumlahHalamanKuota();
    @endphp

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
                {{ number_format($kuotaHariIni, 0, ',', '.') }} orang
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
                {{ number_format($sisaKuotaHariIni, 0, ',', '.') }} orang
            </div>

            <div class="kuota-kartu-deskripsi">
                {{ number_format($dipesanHariIni, 0, ',', '.') }} orang sudah dipesan hari ini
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

                        <tr wire:key="kuota-{{ $kuota->tanggal_kunjungan }}">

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

                            <td>
                                {{ number_format($kuota->jumlah_dipesan, 0, ',', '.') }} orang
                            </td>

                            <td>
                                {{ number_format($kuota->sisa_kuota, 0, ',', '.') }} orang
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="kuota-btn-edit"
                                    wire:click="editKuota('{{ $kuota->tanggal_kunjungan }}')"
                                    @disabled(!$this->tanggalBisaDiedit($kuota->tanggal_kunjungan))
                                    title="{{ $this->tanggalBisaDiedit($kuota->tanggal_kunjungan) ? 'Edit kuota' : 'Tanggal sudah lewat' }}"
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

        {{-- PAGINATION --}}

        <div class="kuota-pagination">

            <div class="kuota-pagination-info">
                Halaman {{ $halamanKuota }}
                dari {{ $jumlahHalamanKuota }}
            </div>

            <div class="kuota-pagination-buttons">

                <button
                    type="button"
                    class="kuota-btn-bulan"
                    wire:click="pindahHalamanKuota({{ $halamanKuota - 1 }})"
                    @disabled($halamanKuota <= 1)
                >
                    <x-heroicon-o-chevron-left />
                </button>

                @for ($i = 1; $i <= $jumlahHalamanKuota; $i++)

                    <button
                        type="button"
                        class="kuota-btn-bulan {{ $halamanKuota === $i ? 'kuota-halaman-aktif' : '' }}"
                        wire:click="pindahHalamanKuota({{ $i }})"
                    >
                        {{ $i }}
                    </button>

                @endfor

                <button
                    type="button"
                    class="kuota-btn-bulan"
                    wire:click="pindahHalamanKuota({{ $halamanKuota + 1 }})"
                    @disabled($halamanKuota >= $jumlahHalamanKuota)
                >
                    <x-heroicon-o-chevron-right />
                </button>

            </div>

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

</x-filament-panels::page>