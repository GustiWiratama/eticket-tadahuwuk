<x-filament-panels::page>

    @php
        $statistik = $this->getStatistikTransaksi();
    @endphp

    {{-- KARTU STATISTIK TRANSAKSI --}}
    <div class="transaksi-ringkasan">

        {{-- TOTAL TRANSAKSI --}}
        <div class="transaksi-kartu">

            <div class="transaksi-kartu-header">

                <span>Total Transaksi</span>

                <div class="transaksi-kartu-icon">
                    <x-filament::icon
                        icon="heroicon-o-document-text"
                        class="w-6 h-6"
                    />
                </div>

            </div>

            <div class="transaksi-kartu-nilai">
                {{ number_format(
                    $statistik['total'], 0, ',', '.'
                ) }}
            </div>

            <p class="transaksi-kartu-deskripsi">
                Total transaksi pada tanggal ini
            </p>

        </div>

        {{-- TRANSAKSI BERHASIL --}}
        <div class="transaksi-kartu">

            <div class="transaksi-kartu-header">

                <span>Berhasil</span>

                <div class="transaksi-kartu-icon">
                    <x-filament::icon
                        icon="heroicon-o-check-circle"
                        class="w-6 h-6"
                    />
                </div>

            </div>

            <div class="transaksi-kartu-nilai">
                {{ number_format(
                    $statistik['berhasil'], 0, ',', '.'
                ) }}
            </div>

            <p class="transaksi-kartu-deskripsi">

                {{ number_format(
                    $statistik['persentase_berhasil'],
                    1, ',', '.'
                ) }}% dari total transaksi

            </p>

        </div>

        {{-- TRANSAKSI MENUNGGU --}}
        <div class="transaksi-kartu">

            <div class="transaksi-kartu-header">

                <span>Menunggu</span>

                <div class="transaksi-kartu-icon">
                    <x-filament::icon
                        icon="heroicon-o-clock"
                        class="w-6 h-6"
                    />
                </div>

            </div>

            <div class="transaksi-kartu-nilai">
                {{ number_format(
                    $statistik['menunggu'], 0, ',', '.'
                ) }}
            </div>

            <p class="transaksi-kartu-deskripsi">
                Menunggu pembayaran
            </p>

        </div>

        {{-- TRANSAKSI GAGAL --}}
        <div class="transaksi-kartu">

            <div class="transaksi-kartu-header">

                <span>Gagal</span>

                <div class="transaksi-kartu-icon">
                    <x-filament::icon
                        icon="heroicon-o-x-circle"
                        class="w-6 h-6"
                    />
                </div>

            </div>

            <div class="transaksi-kartu-nilai">
                {{ number_format(
                    $statistik['gagal'], 0, ',', '.'
                ) }}
            </div>

            <p class="transaksi-kartu-deskripsi">

                {{ number_format(
                    $statistik['persentase_gagal'],
                    1, ',', '.'
                ) }}% dari total transaksi

            </p>

        </div>

    </div>

        {{-- DAFTAR TRANSAKSI --}}
    @php
        $dataTransaksi = $this->getDataTransaksi();
        $jumlahData = $this->getJumlahDataTransaksi();
        $totalHalaman = $this->getTotalHalamanTransaksi();

        $awalHalaman = (int) floor(
            ($halamanTransaksi - 1) / 3
        ) * 3 + 1;

        $akhirHalaman = min(
            $awalHalaman + 2,
            $totalHalaman
        );

        $dataAwal = $jumlahData > 0
            ? (($halamanTransaksi - 1) * $jumlahPerHalaman) + 1
            : 0;

        $dataAkhir = min(
            $halamanTransaksi * $jumlahPerHalaman,
            $jumlahData
        );
    @endphp

    <div class="laporan-rekap">

        {{-- HEADER TABEL --}}
        <div class="laporan-rekap-header">

            <div>
                <h3>Daftar Transaksi</h3>

                <p>
                    Riwayat transaksi pembelian tiket wisata
                </p>
            </div>

           <button
                type="button"
                class="laporan-btn-ekspor"
                wire:click="bukaModalEkspor"
            >
                <x-filament::icon
                    icon="heroicon-o-arrow-down-tray"
                    class="w-5 h-5"
                />

                Ekspor Transaksi
            </button>

        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <div class="transaksi-filter-tabel">

            <div class="transaksi-pencarian">

                <x-filament::icon
                    icon="heroicon-o-magnifying-glass"
                    class="w-5 h-5"
                />

                <input
                    type="text"
                    wire:model.live.debounce.400ms="pencarian"
                    placeholder="Cari ID atau nama pemesan..."
                    aria-label="Cari transaksi"
                >

            </div>


            {{-- FILTER TANGGAL TRANSAKSI --}}
            <div class="transaksi-tanggal-tabel">

                <input
                    type="date"
                    wire:model.live="tanggal"
                    max="{{ now('Asia/Makassar')->toDateString() }}"
                    aria-label="Tanggal transaksi"
                >

                @error('tanggal')
                    <span class="laporan-form-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <select
                wire:model.live="filterStatus"
                class="transaksi-select"
                aria-label="Filter status pembayaran"
            >
                <option value="semua">
                    Semua Status
                </option>

                <option value="berhasil">
                    Berhasil
                </option>

                <option value="menunggu">
                    Menunggu
                </option>

                <option value="gagal">
                    Gagal
                </option>
            </select>

            <select
                wire:model.live="filterMetode"
                class="transaksi-select"
                aria-label="Filter metode pembayaran"
            >
                <option value="semua">
                    Semua Metode
                </option>

                <option value="belum_dipilih">
                    Belum Memilih Metode
                </option>

                @foreach ($this->getDaftarMetode() as $metode)

                    <option value="{{ $metode }}">
                        {{ ucwords(str_replace('_', ' ', $metode)) }}
                    </option>

                @endforeach
            </select>

        </div>

        {{-- TABEL TRANSAKSI --}}
        <div class="laporan-table-wrapper">

            <table class="laporan-table transaksi-table">

                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Nama Pemesan</th>
                        <th>Waktu</th>
                        <th>Jml. Tiket</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($dataTransaksi as $transaksi)

                        <tr wire:key="transaksi-{{ $transaksi->id_transaksi }}">

                            <td>
                                {{ $transaksi->id_transaksi }}
                            </td>

                            <td>
                                {{ $transaksi->nama_pemesan ?? '-' }}
                            </td>

                            <td>
                                {{ $transaksi->waktu_transaksi
                                    ? \Carbon\Carbon::parse(
                                        $transaksi->waktu_transaksi
                                    )->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $transaksi->jumlah_tiket }}
                            </td>

                            <td>
                                Rp {{ number_format(
                                    $transaksi->jumlah_bayar,
                                    0, ',', '.'
                                ) }}
                            </td>

                            <td>
                                {{ $transaksi->metode
                                    ? ucwords(str_replace(
                                        '_', ' ', $transaksi->metode
                                    ))
                                    : '-' }}
                            </td>

                            <td>
                                <span class="transaksi-status
                                    {{ $this->getWarnaStatus(
                                        $transaksi->status_pembayaran
                                    ) }}">

                                    {{ $this->getLabelStatus(
                                        $transaksi->status_pembayaran
                                    ) }}

                                </span>
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="transaksi-btn-detail"
                                    wire:click="lihatDetail({{ $transaksi->id_transaksi }})"
                                >
                                    Detail
                                </button>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">

                                <div class="transaksi-empty">

                                    <x-filament::icon
                                        icon="heroicon-o-credit-card"
                                        class="w-10 h-10"
                                    />

                                    <h4>Belum ada transaksi</h4>

                                    <p>
                                        Tidak ada transaksi yang sesuai
                                        dengan tanggal dan filter terpilih.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="laporan-pagination">

            <div class="laporan-pagination-info">

                Menampilkan {{ $dataAwal }}–{{ $dataAkhir }}
                dari {{ $jumlahData }} transaksi

            </div>

            <div class="laporan-pagination-buttons">

                {{-- HALAMAN SEBELUMNYA --}}
                <button
                    type="button"
                    class="laporan-page-btn"
                    wire:click="pindahHalamanTransaksi({{ $halamanTransaksi - 1 }})"
                    @disabled($halamanTransaksi <= 1)
                    aria-label="Halaman sebelumnya"
                >
                    <x-filament::icon
                        icon="heroicon-o-chevron-left"
                        class="w-4 h-4"
                    />
                </button>

                {{-- KELOMPOK HALAMAN SEBELUMNYA --}}
                @if ($awalHalaman > 1)

                    <button
                        type="button"
                        class="laporan-page-btn"
                        wire:click="pindahHalamanTransaksi({{ $awalHalaman - 1 }})"
                    >
                        ...
                    </button>

                @endif

                {{-- NOMOR HALAMAN --}}
                @for ($i = $awalHalaman; $i <= $akhirHalaman; $i++)

                    <button
                        type="button"
                        class="laporan-page-btn
                            {{ $halamanTransaksi === $i ? 'aktif' : '' }}"
                        wire:click="pindahHalamanTransaksi({{ $i }})"
                    >
                        {{ $i }}
                    </button>

                @endfor

                {{-- KELOMPOK HALAMAN BERIKUTNYA --}}
                @if ($akhirHalaman < $totalHalaman)

                    <button
                        type="button"
                        class="laporan-page-btn"
                        wire:click="pindahHalamanTransaksi({{ $akhirHalaman + 1 }})"
                    >
                        ...
                    </button>

                @endif

                {{-- HALAMAN BERIKUTNYA --}}
                <button
                    type="button"
                    class="laporan-page-btn"
                    wire:click="pindahHalamanTransaksi({{ $halamanTransaksi + 1 }})"
                    @disabled($halamanTransaksi >= $totalHalaman)
                    aria-label="Halaman berikutnya"
                >
                    <x-filament::icon
                        icon="heroicon-o-chevron-right"
                        class="w-4 h-4"
                    />
                </button>

            </div>

        </div>

    </div>

    {{-- MODAL DETAIL TRANSAKSI --}}
    <x-filament::modal
        id="modal-detail-transaksi"
        width="5xl"
    >
        <x-slot name="heading">
            Detail Transaksi
        </x-slot>

        <x-slot name="description">
            Informasi lengkap transaksi pembelian tiket wisata
        </x-slot>

        @if ($detailTransaksi)

            <div class="detail-transaksi">

                {{-- INFORMASI PEMESAN --}}
                <section class="detail-section">

                    <h3>Informasi Pemesan</h3>

                    <div class="detail-grid">

                        <div class="detail-item">
                            <span>Nama Pemesan</span>
                            <strong>
                                {{ $detailTransaksi['nama_pemesan'] ?? '-' }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span>Nomor WhatsApp</span>
                            <strong>
                                {{ $detailTransaksi['no_wa'] ?? '-' }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span>Email Akun Pengunjung</span>
                            <strong>
                                {{ $detailTransaksi['email'] ?? '-' }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span>Jenis Pemesanan</span>
                            <strong>
                                {{ ucfirst(
                                    $detailTransaksi['jenis_pemesanan'] ?? '-'
                                ) }}
                            </strong>
                        </div>

                    </div>

                </section>

                {{-- INFORMASI PEMESANAN --}}
                <section class="detail-section">

                    <h3>Informasi Pemesanan</h3>

                    <div class="detail-grid">

                        <div class="detail-item">
                            <span>ID Transaksi</span>
                            <strong>
                                #{{ $detailTransaksi['id_transaksi'] }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span>ID Pemesanan</span>
                            <strong>
                                #{{ $detailTransaksi['id_pemesanan'] }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span>Tanggal Kunjungan</span>
                            <strong>
                                {{ $detailTransaksi['tanggal_kunjungan']
                                    ? \Carbon\Carbon::parse(
                                        $detailTransaksi['tanggal_kunjungan']
                                    )->locale('id')->translatedFormat('d F Y')
                                    : '-' }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span>Jam Kunjungan</span>
                            <strong>
                                {{ $detailTransaksi['jam_kunjungan']
                                    ? substr(
                                        $detailTransaksi['jam_kunjungan'],
                                        0, 5
                                    ) . ' WITA'
                                    : '-' }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span>Jumlah Tiket</span>
                            <strong>
                                {{ count($daftarWisatawan) }} tiket
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span>Kode Unik Tiket</span>
                            <strong>
                                {{ $detailTransaksi['kode_unik'] ?? '-' }}
                            </strong>
                        </div>

                    </div>

                </section>

                {{-- INFORMASI PEMBAYARAN --}}
                <section class="detail-section">

                    <h3>Informasi Pembayaran</h3>

                    <div class="detail-grid">

                        <div class="detail-item">
                            <span>Waktu Transaksi</span>
                            <strong>
                                {{ $detailTransaksi['waktu_transaksi']
                                    ? \Carbon\Carbon::parse(
                                        $detailTransaksi['waktu_transaksi']
                                    )->format('d/m/Y H:i')
                                    : '-' }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span>Waktu Pembayaran</span>
                            <strong>
                                {{ $detailTransaksi['waktu_bayar']
                                    ? \Carbon\Carbon::parse(
                                        $detailTransaksi['waktu_bayar']
                                    )->format('d/m/Y H:i')
                                    : '-' }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span>Metode Pembayaran</span>
                            <strong>
                                {{ $detailTransaksi['metode']
                                    ? ucwords(str_replace(
                                        '_',
                                        ' ',
                                        $detailTransaksi['metode']
                                    ))
                                    : '-' }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span>Status Pembayaran</span>

                            <div>
                                <span class="transaksi-status
                                    {{ $this->getWarnaStatus(
                                        $detailTransaksi['status_pembayaran']
                                    ) }}">

                                    {{ $this->getLabelStatus(
                                        $detailTransaksi['status_pembayaran']
                                    ) }}

                                </span>
                            </div>
                        </div>

                        @if ($detailTransaksi['order_id_midtrans'])

                            <div class="detail-item">
                                <span>ID Order Midtrans</span>
                                <strong>
                                    {{ $detailTransaksi['order_id_midtrans'] }}
                                </strong>
                            </div>

                        @endif

                        @if ($detailTransaksi['uang_diterima'] !== null)

                            <div class="detail-item">
                                <span>Uang Diterima</span>
                                <strong>
                                    Rp {{ number_format(
                                        $detailTransaksi['uang_diterima'],
                                        0, ',', '.'
                                    ) }}
                                </strong>
                            </div>

                        @endif

                        @if ($detailTransaksi['kembalian'] !== null)

                            <div class="detail-item">
                                <span>Kembalian</span>
                                <strong>
                                    Rp {{ number_format(
                                        $detailTransaksi['kembalian'],
                                        0, ',', '.'
                                    ) }}
                                </strong>
                            </div>

                        @endif

                    </div>

                    <div class="detail-total">

                        <span>Total Transaksi</span>

                        <strong>
                            Rp {{ number_format(
                                $detailTransaksi['jumlah_bayar'],
                                0, ',', '.'
                            ) }}
                        </strong>

                    </div>

                </section>

                {{-- DAFTAR WISATAWAN --}}
                <section class="detail-section">

                    <h3>
                        Daftar Wisatawan
                        ({{ count($daftarWisatawan) }})
                    </h3>

                    <div class="laporan-table-wrapper">

                        <table class="laporan-table detail-table">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Lengkap</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Umur</th>
                                    <th>Agama</th>
                                    <th>Warga Negara</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Kehadiran</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($daftarWisatawan as $index => $wisatawan)

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            {{ $wisatawan['nama_pengunjung'] }}
                                        </td>

                                        <td>
                                            {{ $wisatawan['jenis_kelamin'] }}
                                        </td>

                                        <td>
                                            {{ $wisatawan['umur'] }} tahun
                                        </td>

                                        <td>
                                            {{ $wisatawan['agama'] ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $wisatawan['warga_negara'] ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $wisatawan['nama_kategori'] ?? '-' }}
                                        </td>

                                        <td>
                                            Rp {{ number_format(
                                                $wisatawan['harga_dikenakan'],
                                                0, ',', '.'
                                            ) }}
                                        </td>

                                        <td>
                                            <span class="transaksi-status
                                                {{ match (
                                                    strtolower(
                                                        $wisatawan['status_kehadiran'] ?? ''
                                                    )
                                                ) {
                                                    'hadir' => 'berhasil',
                                                    'tidak hadir', 'tidak_hadir' => 'gagal',
                                                    default => 'lainnya',
                                                } }}">

                                                {{ $wisatawan['status_kehadiran']
                                                    ? ucfirst(str_replace(
                                                        '_',
                                                        ' ',
                                                        $wisatawan['status_kehadiran']
                                                    ))
                                                    : 'Belum diverifikasi' }}

                                            </span>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9">
                                            Belum ada data wisatawan.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </section>

            </div>

        @endif

        <x-slot name="footerActions">

            <x-filament::button
                color="gray"
                x-on:click="$dispatch('close-modal', {
                    id: 'modal-detail-transaksi'
                })"
            >
                Tutup
            </x-filament::button>

        </x-slot>

    </x-filament::modal>
    {{-- MODAL EKSPOR TRANSAKSI --}}
<x-filament::modal
    id="modal-ekspor-transaksi"
    width="lg"
    icon="heroicon-o-document-arrow-down"
>
    <x-slot name="heading">
        Ekspor Transaksi
    </x-slot>

    <x-slot name="description">
        Pilih jenis transaksi, tentukan periode,
        lalu unduh laporan sesuai kebutuhan Anda.
    </x-slot>

    <div class="laporan-form-ekspor">

        {{-- JENIS TRANSAKSI --}}
        <div class="laporan-form-group">

            <label>Jenis Transaksi</label>

            <select wire:model="jenisEkspor">

                <option value="semua">
                    Semua Transaksi
                </option>

                <option value="berhasil">
                    Transaksi Berhasil
                </option>

                <option value="menunggu">
                    Transaksi Menunggu
                </option>

                <option value="gagal">
                    Transaksi Gagal
                </option>

            </select>

            @error('jenisEkspor')
                <span class="laporan-form-error">
                    {{ $message }}
                </span>
            @enderror

        </div>

        {{-- METODE PEMBAYARAN --}}
        <div class="laporan-form-group">

            <label>Metode Pembayaran</label>

            <select wire:model="metodeEkspor">

                <option value="semua">
                    Semua Metode
                </option>

                <option value="belum_dipilih">
                    Belum Dipilih
                </option>

                @foreach ($this->getDaftarMetode() as $metode)

                    <option value="{{ $metode }}">

                        {{ ucwords(
                            str_replace('_', ' ', $metode)
                        ) }}

                    </option>

                @endforeach

            </select>

            @error('metodeEkspor')
                <span class="laporan-form-error">
                    {{ $message }}
                </span>
            @enderror

        </div>

        {{-- RENTANG TANGGAL --}}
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
                    min="{{ $tanggalMulaiEkspor }}"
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
                    class="laporan-format-check w-5 h-5"
                />

            </div>

        </div>

        {{-- TOMBOL UNDUH --}}
        <button
            type="button"
            class="laporan-btn-unduh"
            wire:click="unduhTransaksi"
            wire:loading.attr="disabled"
            wire:target="unduhTransaksi"
        >

            <x-filament::icon
                icon="heroicon-o-arrow-down-tray"
                class="w-5 h-5"
            />

            <span
                wire:loading.remove
                wire:target="unduhTransaksi"
            >
                Unduh Transaksi
            </span>

            <span
                wire:loading
                wire:target="unduhTransaksi"
            >
                Menyiapkan file...
            </span>

        </button>

    </div>

</x-filament::modal>
</x-filament-panels::page>