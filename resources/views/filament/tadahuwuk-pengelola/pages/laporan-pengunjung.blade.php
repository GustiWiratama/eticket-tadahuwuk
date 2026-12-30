<x-filament-panels::page>

    <div class="laporan-toolbar">

        {{-- PILIHAN PERIODE --}}
        <div class="laporan-periode">

            @foreach ([
                'harian' => 'Harian',
                'mingguan' => 'Mingguan',
                'bulanan' => 'Bulanan',
                'tahunan' => 'Tahunan'
            ] as $value => $label)

                <button
                    type="button"
                    wire:click="pilihPeriode('{{ $value }}')"
                    class="laporan-periode-btn
                    {{ $periode === $value ? 'aktif' : '' }}"
                >
                    {{ $label }}
                </button>

            @endforeach

        </div>

        {{-- NAVIGASI TANGGAL --}}
        <div class="laporan-navigasi">

            <button
                type="button"
                wire:click="sebelumnya"
                class="laporan-panah"
                aria-label="Periode sebelumnya"
            >
                <x-filament::icon
                    icon="heroicon-o-chevron-left"
                    class="w-5 h-5"
                />
            </button>

            <div class="laporan-tanggal">

                <x-filament::icon
                    icon="heroicon-o-calendar-days"
                    class="w-5 h-5"
                />

                <span>
                    {{ $this->getLabelPeriode() }}
                </span>

            </div>

            <button
                type="button"
                wire:click="berikutnya"
                class="laporan-panah"
                aria-label="Periode berikutnya"
                @disabled($this->isPeriodeSekarang())
            >
                <x-filament::icon
                    icon="heroicon-o-chevron-right"
                    class="w-5 h-5"
                />
            </button>

        </div>

    </div>

    {{-- INFORMASI ZONA WAKTU --}}
    <div class="laporan-zona-waktu">

        <x-filament::icon
            icon="heroicon-o-clock"
            class="w-4 h-4"
        />

        <span>Waktu Indonesia Tengah (WITA)</span>

    </div>

    {{-- RINGKASAN KUNJUNGAN DAN PENDAPATAN --}}
    <div class="laporan-ringkasan">

        {{-- TOTAL KUNJUNGAN --}}
        <div class="laporan-kartu">

            <div class="laporan-kartu-header">

                <span class="laporan-kartu-label">
                    Total Kunjungan
                </span>

                <div class="laporan-kartu-icon">
                    <x-filament::icon
                        icon="heroicon-o-users"
                        class="w-6 h-6"
                    />
                </div>

            </div>

            <div class="laporan-kartu-nilai">
                {{ number_format(
                    $this->getTotalKunjungan(), 0, ',', '.'
                ) }}
            </div>

        </div>

        {{-- TOTAL PENDAPATAN --}}
        <div class="laporan-kartu">

            <div class="laporan-kartu-header">

                <span class="laporan-kartu-label">
                    Total Pendapatan
                </span>

                <div class="laporan-kartu-icon">
                    <x-filament::icon
                        icon="heroicon-o-wallet"
                        class="w-6 h-6"
                    />
                </div>

            </div>

            <div class="laporan-kartu-nilai">
                Rp {{ number_format(
                    $this->getTotalPendapatan(), 0, ',', '.'
                ) }}
            </div>

        </div>

    </div>
    
    {{-- GRAFIK TREN PENGUNJUNG --}}
    <div class="laporan-grafik">

        @livewire(
            \App\Filament\TadahuwukPengelola\Widgets\TrenPengunjung::class,
            [
                'periode' => $periode,
                'tanggalAcuan' => $tanggalAcuan,
            ],
            key('tren-pengunjung-' . $periode . '-' . $tanggalAcuan)
        )

    </div>

    {{-- TABEL REKAP KUNJUNGAN DAN PENDAPATAN --}}
    <div class="laporan-rekap">

        {{-- HEADER TABEL --}}
        <div class="laporan-rekap-header">

            <div>
                <h2>Rekap Kunjungan & Pendapatan</h2>

                <p>Ringkasan berdasarkan periode terpilih</p>
            </div>

            <button
                type="button"
                wire:click="bukaModalEkspor"
                class="laporan-btn-ekspor"
            >
                <x-filament::icon
                    icon="heroicon-o-arrow-down-tray"
                    class="w-5 h-5"
                />

                Ekspor Laporan
            </button>

        </div>

        {{-- ISI TABEL --}}
        <div class="laporan-table-wrapper">

            <table class="laporan-table">

                <thead>
                    <tr>
                        <th>
                            {{ match ($periode) {
                                'harian' => 'Jam',
                                'tahunan' => 'Bulan',
                                default => 'Tanggal',
                            } }}
                        </th>

                        <th>Pengunjung</th>
                        <th>Tiket Terjual</th>
                        <th>Transaksi Berhasil</th>
                        <th>Pendapatan</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($this->getDataRekap() as $row)

                        <tr>
                            <td>{{ $row['label'] }}</td>

                            <td>
                                {{ number_format(
                                    $row['pengunjung'], 0, ',', '.'
                                ) }}
                            </td>

                            <td>
                                {{ number_format(
                                    $row['tiket_terjual'], 0, ',', '.'
                                ) }}
                            </td>

                            <td>
                                {{ number_format(
                                    $row['transaksi_berhasil'], 0, ',', '.'
                                ) }}
                            </td>

                            <td>
                                Rp {{ number_format(
                                    $row['pendapatan'], 0, ',', '.'
                                ) }}
                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="laporan-pagination">

            <span class="laporan-pagination-info">

                Menampilkan
                {{ ($halamanRekap - 1) * $jumlahPerHalaman + 1 }}

                –

                {{ min(
                    $halamanRekap * $jumlahPerHalaman,
                    $this->getJumlahDataRekap()
                ) }}

                dari {{ $this->getJumlahDataRekap() }} data

            </span>

            <div class="laporan-pagination-buttons">

                {{-- PANAH KIRI --}}
                <button
                    type="button"
                    wire:click="halamanRekapSebelumnya"
                    class="laporan-page-btn"
                    @disabled($halamanRekap === 1)
                >
                    <x-filament::icon
                        icon="heroicon-o-chevron-left"
                        class="w-4 h-4"
                    />
                </button>

                {{-- NOMOR HALAMAN --}}
                @php
                    $totalHalaman = $this->getTotalHalamanRekap();

                    $awalHalaman = (int) floor(
                        ($halamanRekap - 1) / 3
                    ) * 3 + 1;

                    $akhirHalaman = min(
                        $awalHalaman + 2,
                        $totalHalaman
                    );
                @endphp

                {{-- TITIK TIGA SEBELUMNYA --}}
                @if ($awalHalaman > 1)

                    <button
                        type="button"
                        wire:click="pindahHalamanRekap({{ $awalHalaman - 1 }})"
                        class="laporan-page-btn"
                        aria-label="Kelompok halaman sebelumnya"
                    >
                        ...
                    </button>

                @endif

                {{-- MENAMPILKAN MAKSIMAL 3 NOMOR HALAMAN --}}
                @for ($i = $awalHalaman; $i <= $akhirHalaman; $i++)

                    <button
                        type="button"
                        wire:click="pindahHalamanRekap({{ $i }})"
                        class="laporan-page-btn
                        {{ $halamanRekap === $i ? 'aktif' : '' }}"
                    >
                        {{ $i }}
                    </button>

                @endfor

                {{-- TITIK TIGA BERIKUTNYA --}}
                @if ($akhirHalaman < $totalHalaman)

                    <button
                        type="button"
                        wire:click="pindahHalamanRekap({{ $akhirHalaman + 1 }})"
                        class="laporan-page-btn"
                        aria-label="Kelompok halaman berikutnya"
                    >
                        ...
                    </button>

                @endif
                {{-- PANAH KANAN --}}
                <button
                    type="button"
                    wire:click="halamanRekapBerikutnya"
                    class="laporan-page-btn"
                    @disabled(
                        $halamanRekap ===
                        $this->getTotalHalamanRekap()
                    )
                >
                    <x-filament::icon
                        icon="heroicon-o-chevron-right"
                        class="w-4 h-4"
                    />
                </button>

            </div>

        </div>

    </div>

    {{-- MODAL EKSPOR LAPORAN --}}
    <x-filament::modal
        id="modal-ekspor-laporan"
        width="lg"
        icon="heroicon-o-document-arrow-down">

        <x-slot name="heading">
            Laporan sesuai kebutuhan Anda
        </x-slot>

        <x-slot name="description">
            Pilih jenis laporan, tentukan periode, lalu unduh.
        </x-slot>

        <div class="laporan-form-ekspor">

            {{-- JENIS LAPORAN --}}
            <div class="laporan-form-group">

                <label>Jenis Laporan</label>

                <select wire:model="jenisLaporan">

                    <option value="gabungan">
                        Laporan Kunjungan & Pendapatan
                    </option>

                    <option value="kunjungan">
                        Laporan Kunjungan
                    </option>

                    <option value="pendapatan">
                        Laporan Pendapatan
                    </option>

                </select>

            </div>

           {{-- PERIODE LAPORAN --}}
            <div class="laporan-form-tanggal">

                <div class="laporan-form-group">

                    <label>Tanggal Mulai</label>

                    <input
                        type="date"
                        wire:model.live="tanggalMulaiEkspor"
                        max="{{ now('Asia/Makassar')->toDateString() }}"
                    >

                    @error('tanggalMulaiEkspor')
                        <span class="laporan-form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <div class="laporan-form-group">

                    <label>Tanggal Akhir</label>

                    <input
                        type="date"
                        wire:model="tanggalAkhirEkspor"
                        @if ($tanggalMulaiEkspor !== '')
                            min="{{ $tanggalMulaiEkspor }}"
                        @endif
                        max="{{ now('Asia/Makassar')->toDateString() }}"
                    >

                    @error('tanggalAkhirEkspor')
                        <span class="laporan-form-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

            </div>

            {{-- FORMAT FILE --}}
            <div class="laporan-form-group">

                <label>Format File</label>

                <div class="laporan-format-file">

                    <x-filament::icon
                        icon="heroicon-o-table-cells"
                        class="w-6 h-6"
                    />

                    <span>Microsoft Excel (.xlsx)</span>

                    <x-filament::icon
                        icon="heroicon-o-check-circle"
                        class="w-5 h-5 laporan-format-check"
                    />

                </div>

            </div>

            {{-- TOMBOL UNDUH --}}
            <button
            type="button"
            wire:click="unduhLaporan"
            wire:loading.attr="disabled"
            wire:target="unduhLaporan"
            class="laporan-btn-ekspor laporan-btn-unduh"
        >
            <x-filament::icon
                icon="heroicon-o-arrow-down-tray"
                class="w-5 h-5"
            />

            <span
                wire:loading.remove
                wire:target="unduhLaporan"
            >
                Unduh Laporan
            </span>

            <span
                wire:loading
                wire:target="unduhLaporan"
            >
                Memproses Laporan...
            </span>
        </button>

        </div>

    </x-filament::modal>
</x-filament-panels::page>