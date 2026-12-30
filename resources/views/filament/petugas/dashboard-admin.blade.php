@php
    \Carbon\Carbon::setLocale('id');
    $data = $this->dashboardData;
    $stats = $data['stats'];
    $kepadatan = $data['kepadatan'];
    $counts = $data['counts'];
    $items = $data['items'];
@endphp

<x-filament-panels::page>
    <div style="font-family: 'Inter', sans-serif; color: #13332b;">
        <style>
            .tu-dash-mid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
                margin-bottom: 22px;
            }
            @media (max-width: 768px) {
                .tu-dash-mid {
                    grid-template-columns: 1fr;
                }
            }
        </style>

        {{-- HEADER HALAMAN (Persis Data Tiket) --}}
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 24px;">
            <div>
                <div style="color: #9c7d3c; font-size: 10px; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; margin-bottom: 4px;">
                    OPERASIONAL HARI INI
                </div>
                <h1 style="font-family: 'Young Serif', 'Lora', serif; font-size: 32px; font-weight: 400; color: #13332b; line-height: 1.15; margin: 0 0 6px;">
                    Dashboard
                </h1>
                <p style="font-size: 13px; color: #6c7c76; margin: 0;">
                    Ringkasan kehadiran pengunjung, penjualan tiket, dan kuota kunjungan hari ini.
                </p>
            </div>

            <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 6px;">
                <div style="display: inline-flex; align-items: center; gap: 8px; background-color: #ffffff; border: 1px solid #e5e1d8; border-radius: 10px; padding: 8px 14px; font-size: 12px; font-weight: 600; color: #13332b;">
                    <x-heroicon-o-calendar style="width: 15px; height: 15px; color: #826b31;" />
                    <span>{{ $data['tanggalLabel'] }}</span>
                </div>
                <div style="display: flex; align-items: center; gap: 6px; font-size: 10px; color: #759980;">
                    <span style="width: 6px; height: 6px; border-radius: 9999px; background-color: #2e8555;"></span>
                    <span>Terakhir diperbarui {{ $data['updatedTime'] }}</span>
                </div>
            </div>
        </div>

        {{-- BARIS 1: 4 KARTU RINGKASAN (Persis Data Tiket) --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
            {{-- Card 1 --}}
            <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                    <span style="font-size: 12px; color: #5f6f69;">Pengunjung sudah masuk</span>
                    <x-heroicon-o-user-group style="width: 17px; height: 17px; color: #826b31;" />
                </div>
                <div style="display: flex; align-items: baseline; gap: 6px;">
                    <span style="font-family: 'Lora', serif; font-size: 32px; font-weight: 600; color: #13332b;">{{ number_format($stats['sudah_masuk'], 0, ',', '.') }}</span>
                    <span style="font-size: 12px; color: #75857f;">orang</span>
                </div>
            </div>

            {{-- Card 2 --}}
            <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                    <span style="font-size: 12px; color: #5f6f69;">Pengunjung belum masuk</span>
                    <x-heroicon-o-clock style="width: 17px; height: 17px; color: #826b31;" />
                </div>
                <div style="display: flex; align-items: baseline; gap: 6px;">
                    <span style="font-family: 'Lora', serif; font-size: 32px; font-weight: 600; color: #13332b;">{{ number_format($stats['belum_masuk'], 0, ',', '.') }}</span>
                    <span style="font-size: 12px; color: #75857f;">orang</span>
                </div>
            </div>

            {{-- Card 3 --}}
            <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                    <span style="font-size: 12px; color: #5f6f69;">Penjualan tiket</span>
                    <x-heroicon-o-wallet style="width: 17px; height: 17px; color: #826b31;" />
                </div>
                <div style="font-family: 'Lora', serif; font-size: 28px; font-weight: 600; color: #13332b; margin-bottom: 6px;">
                    Rp{{ number_format($stats['pendapatan'], 0, ',', '.') }}
                </div>
                <div style="font-size: 11px; color: #75857f;">
                    {{ number_format($stats['tiket_terjual'], 0, ',', '.') }} tiket · Rp{{ number_format($stats['harga_dewasa'], 0, ',', '.') }} per tiket
                </div>
            </div>

            {{-- Card 4 --}}
            <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <span style="font-size: 12px; color: #5f6f69;">Kuota pengunjung</span>
                </div>
                <div style="font-family: 'Lora', serif; font-size: 28px; font-weight: 600; color: #13332b; margin-bottom: 10px;">
                    {{ number_format($stats['tiket_terjual'], 0, ',', '.') }} <span style="font-size: 22px; font-weight: 400; color: #5f6f69;">/ {{ number_format($stats['kuota_maks'], 0, ',', '.') }}</span>
                </div>
                <div style="width: 100%; height: 6px; background-color: #edeae2; border-radius: 9999px; overflow: hidden; margin-bottom: 8px;">
                    <div style="width: {{ min(100, $stats['persen_kuota']) }}%; height: 100%; background-color: #c7a85a; border-radius: 9999px;"></div>
                </div>
                <div style="font-size: 11px; color: #75857f;">
                    {{ number_format($stats['persen_kuota'], 1, ',', '.') }}% terisi · Sisa {{ number_format($stats['sisa_kuota'], 0, ',', '.') }} pengunjung
                </div>
            </div>
        </div>

        {{-- BARIS 2: INPUT KODE TIKET MASUK & KEPADATAN PENGUNJUNG --}}
        <div class="tu-dash-mid">
            {{-- Kiri: Input Kode Tiket Masuk --}}
            <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 24px;">
                <h2 style="font-family: 'Lora', serif; font-size: 20px; font-weight: 600; color: #13332b; margin: 0 0 6px;">
                    Input Kode Tiket Masuk
                </h2>
                <p style="font-size: 12.5px; color: #6c7c76; margin: 0 0 18px; line-height: 1.55;">
                    Gunakan kode pada e-tiket yang telah anda dapatkan. Pastikan seluruh karakter sesuai sebelum memvalidasi.
                </p>
 
                <form wire:submit="validasiTiket">
                    <label style="display: block; font-size: 11px; font-weight: 600; color: #13332b; margin-bottom: 6px;">
                        Kode Tiket
                    </label>
                    <div style="display: flex; align-items: stretch; border: 1.5px solid #13332b; border-radius: 10px; overflow: hidden; background-color: #ffffff;">
                        <span style="display: inline-flex; align-items: center; gap: 8px; padding: 0 12px 0 14px; background-color: #f6f4ef; border-right: 1px solid #e5e1d8; color: #13332b; font-size: 13.5px; font-weight: 700; letter-spacing: 0.04em; user-select: none; white-space: nowrap;">
                            <x-heroicon-o-ticket style="width: 18px; height: 18px; color: #5f6f69; flex-shrink: 0;" />
                            <span>TU-</span>
                        </span>
                        <input
                            type="text"
                            inputmode="numeric"
                            maxlength="10"
                            wire:model="kodeTiket"
                            placeholder="261201"
                            oninput="this.value = this.value.toUpperCase().replace(/^TU-?/, '').replace(/[^0-9]/g, '')"
                            style="flex: 1; min-width: 0; border: none; outline: none; box-shadow: none; padding: 11px 14px; font-size: 13.5px; font-weight: 600; letter-spacing: 0.04em; color: #13332b; background-color: transparent;"
                        >
                    </div>
                    <div style="font-size: 11px; color: #75857f; margin-top: 6px;">
                        Cukup ketik angka setelah TU- (contoh: 261201) · Otomatis jadi TU-261201
                    </div>

                    @if($errorMessage)
                        <div style="margin-top: 12px; background-color: #fde8e8; border: 1px solid #f8b4b4; border-radius: 8px; padding: 10px 12px; font-size: 12px; color: #9b1c1c;">
                            {{ $errorMessage }}
                        </div>
                    @endif

                    <div style="display: flex; justify-content: flex-end; margin-top: 16px;">
                        <button
                            type="submit"
                            style="display: inline-flex; align-items: center; gap: 8px; background-color: #13332b; color: #ffffff; border: none; border-radius: 8px; padding: 10px 18px; font-size: 12.5px; font-weight: 500; cursor: pointer;"
                        >
                            <span>→</span>
                            <span wire:loading.remove wire:target="validasiTiket">Validasi tiket</span>
                            <span wire:loading wire:target="validasiTiket">Memeriksa...</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Kanan: Kepadatan Pengunjung --}}
            <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 24px; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h2 style="font-family: 'Lora', serif; font-size: 20px; font-weight: 600; color: #13332b; margin: 0 0 6px;">
                        Kepadatan pengunjung
                    </h2>
                    <div style="font-size: 12.5px; color: #6c7c76; margin-bottom: 18px;">
                        Estimasi Jumlah Pengunjung di Area Wisata
                    </div>

                    <div style="display: flex; align-items: baseline; gap: 6px; margin-bottom: 12px;">
                        <span style="font-family: 'Lora', serif; font-size: 28px; font-weight: 600; color: #13332b;">
                            {{ number_format($kepadatan['jumlah'], 0, ',', '.') }}
                        </span>
                        <span style="font-size: 12.5px; color: #6c7c76;">orang diperkirakan berada di area</span>
                    </div>

                    <div style="font-family: 'Lora', serif; font-size: 32px; font-weight: 600; color: #13332b; line-height: 1.15;">
                        {{ $kepadatan['label'] }}
                    </div>
                </div>

                <div style="margin-top: 24px;">
                    <div style="width: 100%; height: 8px; background-color: #edeae2; border-radius: 9999px; overflow: hidden;">
                        <div style="width: {{ $kepadatan['persen'] }}%; height: 100%; background-color: {{ $kepadatan['warna'] }}; border-radius: 9999px; transition: width 0.3s ease;"></div>
                    </div>
                    <div style="font-size: 11px; color: #75857f; margin-top: 8px;">
                        {{ number_format($kepadatan['persen'], 1, ',', '.') }}% dari kapasitas harian ({{ number_format($stats['kuota_maks'], 0, ',', '.') }} orang)
                    </div>
                </div>
            </div>
        </div>

        {{-- BARIS 3: DAFTAR TIKET HARI INI --}}
        <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 24px;">
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px;">
                <div>
                    <h2 style="font-family: 'Lora', serif; font-size: 20px; font-weight: 600; color: #13332b; margin: 0 0 2px;">
                        Daftar tiket hari ini
                    </h2>
                    <div style="font-size: 12px; color: #75857f;">
                        {{ $data['totalPemesanan'] }} pemesanan · {{ $data['totalTiket'] }} tiket terjual
                    </div>
                </div>

                <a
                    href="{{ \App\Filament\TadahuwukPetugas\Pages\DataTiket::getUrl() }}"
                    style="display: inline-flex; align-items: center; gap: 6px; background-color: #ffffff; border: 1px solid #e5e1d8; border-radius: 8px; padding: 8px 14px; font-size: 12px; font-weight: 500; color: #13332b; text-decoration: none;"
                >
                    <span>↗</span>
                    <span>Lihat semua tiket</span>
                </a>
            </div>

            {{-- TAB STATUS TIKET --}}
            <div style="display: flex; flex-wrap: wrap; gap: 22px; border-bottom: 1px solid #f0ede6; margin-bottom: 14px; font-size: 12px;">
                @foreach([
                    'semua' => ['label' => 'Semua Tiket', 'count' => $counts['semua']],
                    'aktif' => ['label' => 'Tiket Aktif', 'count' => $counts['aktif']],
                    'sudah_masuk' => ['label' => 'Sudah Masuk', 'count' => $counts['sudah_masuk']],
                    'belum_masuk' => ['label' => 'Belum Masuk', 'count' => $counts['belum_masuk']],
                    'kadaluarsa' => ['label' => 'Kadaluarsa', 'count' => $counts['kadaluarsa']],
                ] as $key => $tab)
                    @php $isActive = $activeTab === $key; @endphp
                    <button
                        type="button"
                        wire:click="setTab('{{ $key }}')"
                        style="background: none; border: none; border-bottom: 2px solid {{ $isActive ? '#13332b' : 'transparent' }}; padding: 0 0 12px; margin-bottom: -1px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; font-weight: {{ $isActive ? '600' : '400' }}; color: {{ $isActive ? '#13332b' : '#75857f' }};"
                    >
                        <span>{{ $tab['label'] }}</span>
                        <span style="background-color: {{ $isActive ? '#e6ebe9' : '#f4f2ed' }}; color: {{ $isActive ? '#13332b' : '#5f6f69' }}; font-size: 10px; font-weight: 600; padding: 2px 7px; border-radius: 6px;">
                            {{ number_format($tab['count'], 0, ',', '.') }}
                        </span>
                    </button>
                @endforeach
            </div>

            {{-- TABEL DATA TIKET --}}
            <div style="overflow-x: auto;">
                <table style="width: 100%; min-width: 1020px; table-layout: fixed; border-collapse: collapse; text-align: left; font-size: 12px;">
                    <thead>
                        <tr style="border-bottom: 1px solid #f0ede6; color: #75857f; font-size: 11px;">
                            <th style="padding: 12px 8px; font-weight: 500; width: 10%;">Kode Tiket</th>
                            <th style="padding: 12px 8px; font-weight: 500; width: 16%;">Nama Pengunjung</th>
                            <th style="padding: 12px 8px; font-weight: 500; width: 15%;">Tanggal &amp; Jam Pesan Tiket</th>
                            <th style="padding: 12px 8px; font-weight: 500; width: 9%; text-align: center;">Jumlah Pengunjung</th>
                            <th style="padding: 12px 8px; font-weight: 500; width: 10%; text-align: center;">Total Bayar</th>
                            <th style="padding: 12px 8px; font-weight: 500; width: 10%; text-align: center;">Metode Pembayaran</th>
                            <th style="padding: 12px 8px; font-weight: 500; width: 10%; text-align: center;">Waktu Masuk</th>
                            <th style="padding: 12px 8px; font-weight: 500; width: 11%; text-align: center;">Status Kehadiran</th>
                            <th style="padding: 12px 8px; font-weight: 500; width: 9%; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $row)
                            <tr style="border-bottom: 1px solid #f6f4ef;">
                                <td style="padding: 14px 8px; font-weight: 600; color: #13332b; white-space: nowrap;">
                                    {{ $row['kode'] }}
                                </td>
                                <td style="padding: 14px 8px;">
                                    <div style="font-weight: 600; color: #13332b;">{{ $row['nama'] }}</div>
                                    <div style="font-size: 11px; color: #8c9893;">{{ $row['email'] }}</div>
                                </td>
                                <td style="padding: 14px 8px; color: #5f6f69; white-space: nowrap;">
                                    {{ $row['waktu_pesan'] }}
                                </td>
                                <td style="padding: 14px 8px; color: #13332b; text-align: center; white-space: nowrap;">
                                    {{ $row['jumlah'] }} orang
                                </td>
                                <td style="padding: 14px 8px; font-weight: 600; color: #13332b; text-align: center; white-space: nowrap;">
                                    Rp{{ number_format($row['total'], 0, ',', '.') }}
                                </td>
                                <td style="padding: 14px 8px; text-align: center; white-space: nowrap;">
                                    @php $metodeLabel = $row['metode'] ?? '-'; @endphp
                                    @if($metodeLabel === 'Cash')
                                        <span style="display: inline-flex; align-items: center; background-color: #eaf2ec; color: #1f6e43; font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 9999px;">
                                            Cash
                                        </span>
                                    @elseif($metodeLabel === 'QRIS')
                                        <span style="display: inline-flex; align-items: center; background-color: #eef2ff; color: #3730a3; font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 9999px;">
                                            QRIS
                                        </span>
                                    @elseif($metodeLabel === '-')
                                        <span style="color: #8c9893; font-size: 11px;">-</span>
                                    @else
                                        <span style="display: inline-flex; align-items: center; background-color: #f4f1ea; color: #5f6f69; font-size: 11px; font-weight: 500; padding: 4px 10px; border-radius: 9999px;">
                                            {{ $metodeLabel }}
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 14px 8px; color: #5f6f69; text-align: center; white-space: nowrap;">
                                    {{ $row['waktu_masuk'] ?? '—' }}
                                </td>
                                <td style="padding: 14px 8px; text-align: center; white-space: nowrap;">
                                    @if($row['status'] === 'sudah_masuk')
                                        <span style="display: inline-flex; align-items: center; gap: 6px; background-color: #e6f4ec; color: #1f6e43; font-size: 11px; font-weight: 500; padding: 4px 10px; border-radius: 9999px;">
                                            <span style="width: 5px; height: 5px; border-radius: 9999px; background-color: #1f6e43;"></span>
                                            Sudah Masuk
                                        </span>
                                    @elseif($row['status'] === 'sebagian')
                                        <span style="display: inline-flex; align-items: center; gap: 6px; background-color: #fbf2df; color: #9c6f19; font-size: 11px; font-weight: 500; padding: 4px 10px; border-radius: 9999px;">
                                            <span style="width: 5px; height: 5px; border-radius: 9999px; background-color: #9c6f19;"></span>
                                            Sudah Masuk ({{ $row['jumlah_masuk'] }}/{{ $row['jumlah'] }})
                                        </span>
                                    @elseif($row['status'] === 'belum_masuk')
                                        <span style="display: inline-flex; align-items: center; gap: 6px; background-color: #e0f2fe; color: #0369a1; font-size: 11px; font-weight: 500; padding: 4px 10px; border-radius: 9999px;">
                                            <span style="width: 5px; height: 5px; border-radius: 9999px; background-color: #0369a1;"></span>
                                            Belum Masuk
                                        </span>
                                    @else
                                        <span style="display: inline-flex; align-items: center; gap: 6px; background-color: #fde8e8; color: #b91c1c; font-size: 11px; font-weight: 500; padding: 4px 10px; border-radius: 9999px;">
                                            <span style="width: 5px; height: 5px; border-radius: 9999px; background-color: #b91c1c;"></span>
                                            Kadaluarsa
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 14px 8px; text-align: center; white-space: nowrap;">
                                    <button
                                        type="button"
                                        wire:click="lihatDetailTiket({{ $row['id_pemesanan'] }})"
                                        style="display: inline-flex; align-items: center; gap: 5px; background-color: #ffffff; border: 1px solid #d9d5cb; color: #13332b; font-size: 11px; font-weight: 500; padding: 5px 12px; border-radius: 8px; cursor: pointer;"
                                    >
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="padding: 32px 16px; text-align: center; color: #75857f;">
                                    Belum ada data tiket pada kategori ini hari ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- FOOTER PAGINATION --}}
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-top: 18px; padding-top: 14px; border-top: 1px solid #f0ede6; font-size: 12px; color: #75857f;">
                <div>
                    Menampilkan {{ $data['from'] }}–{{ $data['to'] }} dari {{ number_format($data['totalItems'], 0, ',', '.') }} pemesanan
                </div>

                @if($data['totalPages'] > 1)
                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                        <button
                            type="button"
                            wire:click="gotoPage({{ max(1, $data['currentPage'] - 1) }})"
                            @disabled($data['currentPage'] <= 1)
                            style="width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #e5e1d8; border-radius: 8px; background-color: #ffffff; color: #13332b; cursor: {{ $data['currentPage'] <= 1 ? 'not-allowed' : 'pointer' }}; opacity: {{ $data['currentPage'] <= 1 ? '0.45' : '1' }};"
                        >
                            <x-heroicon-o-chevron-left style="width: 14px; height: 14px;" />
                        </button>

                        @for($p = 1; $p <= $data['totalPages']; $p++)
                            <button
                                type="button"
                                wire:click="gotoPage({{ $p }})"
                                style="min-width: 30px; height: 30px; padding: 0 8px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; border: 1px solid {{ $data['currentPage'] === $p ? '#13332b' : '#e5e1d8' }}; background-color: {{ $data['currentPage'] === $p ? '#13332b' : '#ffffff' }}; color: {{ $data['currentPage'] === $p ? '#ffffff' : '#13332b' }};"
                            >
                                {{ $p }}
                            </button>
                        @endfor

                        <button
                            type="button"
                            wire:click="gotoPage({{ min($data['totalPages'], $data['currentPage'] + 1) }})"
                            @disabled($data['currentPage'] >= $data['totalPages'])
                            style="width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #e5e1d8; border-radius: 8px; background-color: #ffffff; color: #13332b; cursor: {{ $data['currentPage'] >= $data['totalPages'] ? 'not-allowed' : 'pointer' }}; opacity: {{ $data['currentPage'] >= $data['totalPages'] ? '0.45' : '1' }};"
                        >
                            <x-heroicon-o-chevron-right style="width: 14px; height: 14px;" />
                        </button>
                    </div>
                @endif
            </div>
        </div>

        {{-- CATATAN KAKI --}}
        <div style="display: flex; align-items: center; gap: 6px; margin-top: 16px; font-size: 11px; color: #75857f;">
            <x-heroicon-o-information-circle style="width: 14px; height: 14px; flex-shrink: 0;" />
            <span>Tiket aktif mencakup tiket sudah masuk dan belum masuk. Tiket kadaluarsa tidak dapat digunakan untuk masuk.</span>
        </div>

        {{-- ================================================================= --}}
        {{-- MODAL KONFIRMASI ROMBONGAN                                        --}}
        {{-- ================================================================= --}}
        @if($showModal && ! empty($ticketDetail))
            @php $pemesan = $ticketDetail['pemesan']; @endphp
            <div style="position: fixed; inset: 0; z-index: 9999; background-color: rgba(19, 51, 43, 0.45); display: flex; align-items: center; justify-content: center; padding: 16px; overflow-y: auto;">
                <div style="background-color: #ffffff; border-radius: 16px; width: 100%; max-width: 680px; max-height: 92vh; overflow-y: auto; padding: 26px; box-shadow: 0 20px 45px rgba(0, 0, 0, 0.18);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 18px;">
                        <div>
                            <div style="font-size: 10px; font-weight: 600; letter-spacing: 0.12em; color: #9c7d3c; text-transform: uppercase; margin-bottom: 4px;">
                                KONFIRMASI KEDATANGAN
                            </div>
                            <h3 style="font-family: 'Lora', serif; font-size: 22px; font-weight: 600; color: #13332b; margin: 0;">
                                Rincian Tiket &amp; Rombongan
                            </h3>
                        </div>
                        <button
                            type="button"
                            wire:click="tutupModal"
                            style="width: 32px; height: 32px; border-radius: 8px; border: 1px solid #e5e1d8; background-color: #ffffff; color: #5f6f69; cursor: pointer; font-size: 16px;"
                        >
                            ✕
                        </button>
                    </div>

                    <div style="background-color: #f6f4ef; border: 1px solid #ebe7df; border-radius: 12px; padding: 16px 18px; margin-bottom: 18px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
                        <div>
                            <div style="font-size: 10.5px; color: #75857f;">Kode Tiket</div>
                            <div style="font-size: 15px; font-weight: 700; color: #13332b;">{{ $ticketDetail['kode'] }}</div>
                        </div>
                        <div>
                            <div style="font-size: 10.5px; color: #75857f;">Nama Pemesan</div>
                            <div style="font-size: 14px; font-weight: 600; color: #13332b;">{{ $ticketDetail['nama_pemesan'] }}</div>
                        </div>
                        <div>
                            <div style="font-size: 10.5px; color: #75857f;">Waktu Pemesanan</div>
                            <div style="font-size: 12.5px; font-weight: 500; color: #13332b;">{{ $ticketDetail['waktu_pesan'] }}</div>
                        </div>
                        <div>
                            <div style="font-size: 10.5px; color: #75857f;">Jumlah &amp; Total Bayar</div>
                            <div style="font-size: 13px; font-weight: 600; color: #13332b;">
                                {{ $ticketDetail['jumlah_tiket'] }} tiket · Rp{{ number_format($ticketDetail['total_bayar'], 0, ',', '.') }}
                            </div>
                        </div>
                        <div>
                            <div style="font-size: 10.5px; color: #75857f;">Metode Pembayaran</div>
                            <div style="font-size: 13px; font-weight: 600; color: #13332b;">
                                {{ $ticketDetail['metode'] ?? '-' }}
                            </div>
                        </div>
                    </div>

                    {{-- Pemesan Utama --}}
                    <div style="margin-bottom: 16px;">
                        <div style="font-size: 11px; font-weight: 600; color: #75857f; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 8px;">
                            Pemesan Utama
                        </div>
                        @php $isCheckedMain = in_array($pemesan['id_detail'], $selectedDetails, true); @endphp
                        <div
                            @if(! $pemesan['sudah_masuk']) wire:click="toggleDetail({{ $pemesan['id_detail'] }})" @endif
                            style="display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 12px 14px; border: 1.5px solid {{ $isCheckedMain ? '#13332b' : '#ebe7df' }}; border-radius: 10px; background-color: {{ $pemesan['sudah_masuk'] ? '#f9f8f5' : '#ffffff' }}; cursor: {{ $pemesan['sudah_masuk'] ? 'default' : 'pointer' }};"
                        >
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <input type="checkbox" @checked($pemesan['sudah_masuk'] || $isCheckedMain) @disabled($pemesan['sudah_masuk']) style="width: 16px; height: 16px; accent-color: #13332b;">
                                <div>
                                    <div style="font-size: 13px; font-weight: 600; color: #13332b;">{{ $pemesan['nama'] }}</div>
                                    <div style="font-size: 11px; color: #75857f; margin-top: 2px;">
                                        {{ $pemesan['jenis_kelamin'] }} · {{ $pemesan['usia'] }} tahun · {{ $pemesan['agama'] }} · {{ $pemesan['warga_negara'] }}
                                    </div>
                                    <div style="font-size: 11px; color: #8c9893;">WA: {{ $pemesan['no_wa'] }}</div>
                                </div>
                            </div>

                            <div style="text-align: right;">
                                @if($pemesan['sudah_masuk'])
                                    <span style="display: inline-block; background-color: #e6f4ec; color: #1f6e43; font-size: 10.5px; font-weight: 600; padding: 3px 9px; border-radius: 9999px;">Sudah Masuk</span>
                                    <div style="font-size: 10px; color: #75857f; margin-top: 3px;">{{ $pemesan['waktu_masuk'] }}</div>
                                @else
                                    <span style="display: inline-block; background-color: #e0f2fe; color: #0369a1; font-size: 10.5px; font-weight: 600; padding: 3px 9px; border-radius: 9999px;">Belum Masuk</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Anggota Rombongan --}}
                    @if(! empty($ticketDetail['rombongan']))
                        <div style="margin-bottom: 16px;">
                            <div style="font-size: 11px; font-weight: 600; color: #75857f; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 8px;">
                                Anggota Rombongan ({{ count($ticketDetail['rombongan']) }} orang)
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                @foreach($ticketDetail['rombongan'] as $anggota)
                                    @php $isChecked = in_array($anggota['id_detail'], $selectedDetails, true); @endphp
                                    <div
                                        @if(! $anggota['sudah_masuk']) wire:click="toggleDetail({{ $anggota['id_detail'] }})" @endif
                                        style="display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 11px 14px; border: 1.5px solid {{ $isChecked ? '#13332b' : '#ebe7df' }}; border-radius: 10px; background-color: {{ $anggota['sudah_masuk'] ? '#f9f8f5' : '#ffffff' }}; cursor: {{ $anggota['sudah_masuk'] ? 'default' : 'pointer' }};"
                                    >
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <input type="checkbox" @checked($anggota['sudah_masuk'] || $isChecked) @disabled($anggota['sudah_masuk']) style="width: 16px; height: 16px; accent-color: #13332b;">
                                            <div>
                                                <div style="font-size: 13px; font-weight: 600; color: #13332b;">
                                                    {{ $anggota['nama'] }}
                                                    @if($anggota['harga'] === 0)
                                                        <span style="margin-left: 6px; background-color: #e6f4ec; color: #1f6e43; font-size: 10px; font-weight: 600; padding: 2px 7px; border-radius: 5px;">Gratis · Anak</span>
                                                    @endif
                                                </div>
                                                <div style="font-size: 11px; color: #75857f; margin-top: 2px;">
                                                    {{ $anggota['jenis_kelamin'] }} · {{ $anggota['usia'] }} tahun · {{ $anggota['agama'] }} · {{ $anggota['warga_negara'] }}
                                                </div>
                                            </div>
                                        </div>

                                        <div style="text-align: right;">
                                            @if($anggota['sudah_masuk'])
                                                <span style="display: inline-block; background-color: #e6f4ec; color: #1f6e43; font-size: 10.5px; font-weight: 600; padding: 3px 9px; border-radius: 9999px;">Sudah Masuk</span>
                                                <div style="font-size: 10px; color: #75857f; margin-top: 3px;">{{ $anggota['waktu_masuk'] }}</div>
                                            @else
                                                <span style="display: inline-block; background-color: #e0f2fe; color: #0369a1; font-size: 10.5px; font-weight: 600; padding: 3px 9px; border-radius: 9999px;">Belum Masuk</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($ticketDetail['has_anak_gratis'])
                        <div style="background-color: #edf3ef; border: 1px solid #dce7e0; border-radius: 9px; padding: 10px 12px; font-size: 11.5px; color: #5f6f69; margin-bottom: 18px;">
                            Anak usia di bawah 5 tahun mendapat tiket gratis (Rp0) dan tetap divalidasi kehadirannya bersama rombongan.
                        </div>
                    @endif

                    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; padding-top: 14px; border-top: 1px solid #f0ede6;">
                        <button
                            type="button"
                            wire:click="tutupModal"
                            style="background-color: #ffffff; border: 1px solid #e5e1d8; border-radius: 8px; padding: 9px 16px; font-size: 12px; font-weight: 500; color: #13332b; cursor: pointer;"
                        >
                            Batal
                        </button>

                        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                            <button
                                type="button"
                                wire:click="validasiTerpilih"
                                style="background-color: #ffffff; border: 1.5px solid #13332b; border-radius: 8px; padding: 9px 16px; font-size: 12px; font-weight: 600; color: #13332b; cursor: pointer;"
                            >
                                Validasi Terpilih ({{ count($selectedDetails) }})
                            </button>

                            <button
                                type="button"
                                wire:click="validasiSemua"
                                style="background-color: #13332b; border: none; border-radius: 8px; padding: 9px 18px; font-size: 12px; font-weight: 500; color: #ffffff; cursor: pointer;"
                            >
                                Validasi Semua Tiket
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        {{-- MODAL DETAIL DATA PENGUNJUNG & ROMBONGAN --}}
        @if($showDetailModal && ! empty($detailModalData))
            <div
                wire:click.self="tutupDetailModal"
                style="position: fixed; inset: 0; z-index: 9999; background-color: rgba(19, 51, 43, 0.45); display: flex; align-items: center; justify-content: center; padding: 16px;"
            >
                <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 16px; width: 100%; max-width: 720px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 45px rgba(0, 0, 0, 0.16);">
                    {{-- Header Modal --}}
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; padding: 20px 24px; border-bottom: 1px solid #f0ede6;">
                        <div>
                            <div style="font-size: 11px; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; color: #75857f;">
                                Detail Pemesanan &amp; {{ $detailModalData['jumlah_tiket'] > 1 ? 'Rombongan' : 'Pengunjung' }}
                            </div>
                            <h3 style="font-family: 'Lora', serif; font-size: 22px; font-weight: 600; color: #13332b; margin: 4px 0 6px;">
                                {{ $detailModalData['kode'] }}
                            </h3>
                            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: 12px; color: #5f6f69;">
                                <span>{{ $detailModalData['jumlah_tiket'] }} tiket</span>
                                <span>&middot;</span>
                                <span>{{ $detailModalData['tanggal_kunjungan'] }}</span>
                                <span>&middot;</span>
                                @if($detailModalData['status'] === 'sudah_masuk')
                                    <span style="background-color: #e6f4ec; color: #1f6e43; font-size: 11px; font-weight: 600; padding: 2px 9px; border-radius: 9999px;">Sudah Masuk</span>
                                @elseif($detailModalData['status'] === 'sebagian')
                                    <span style="background-color: #fbf2df; color: #9c6f19; font-size: 11px; font-weight: 600; padding: 2px 9px; border-radius: 9999px;">Sudah Masuk ({{ $detailModalData['jumlah_masuk'] }}/{{ $detailModalData['jumlah_tiket'] }})</span>
                                @elseif($detailModalData['status'] === 'belum_masuk')
                                    <span style="background-color: #e0f2fe; color: #0369a1; font-size: 11px; font-weight: 600; padding: 2px 9px; border-radius: 9999px;">Belum Masuk</span>
                                @else
                                    <span style="background-color: #fde8e8; color: #b91c1c; font-size: 11px; font-weight: 600; padding: 2px 9px; border-radius: 9999px;">Kadaluarsa</span>
                                @endif
                            </div>
                        </div>

                        <button
                            type="button"
                            wire:click="tutupDetailModal"
                            aria-label="Tutup detail"
                            style="background: #f6f4ef; border: none; border-radius: 8px; width: 32px; height: 32px; font-size: 18px; line-height: 1; color: #5f6f69; cursor: pointer;"
                        >
                            &times;
                        </button>
                    </div>

                    {{-- Body Modal --}}
                    <div style="padding: 20px 24px;">
                        {{-- Info Pemesan --}}
                        <div style="background-color: #faf9f6; border: 1px solid #f0ede6; border-radius: 12px; padding: 14px 16px; margin-bottom: 18px;">
                            <div style="font-size: 11px; font-weight: 600; color: #75857f; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 10px;">
                                Data Pemesan
                            </div>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; font-size: 12px;">
                                <div>
                                    <div style="color: #8c9893; font-size: 11px;">Nama Pemesan</div>
                                    <div style="color: #13332b; font-weight: 600; margin-top: 2px;">{{ $detailModalData['nama_pemesan'] }}</div>
                                </div>
                                <div>
                                    <div style="color: #8c9893; font-size: 11px;">Nomor WhatsApp</div>
                                    <div style="color: #13332b; font-weight: 500; margin-top: 2px;">{{ $detailModalData['no_wa'] }}</div>
                                </div>
                                <div>
                                    <div style="color: #8c9893; font-size: 11px;">Email</div>
                                    <div style="color: #13332b; font-weight: 500; margin-top: 2px; word-break: break-word;">{{ $detailModalData['email'] }}</div>
                                </div>
                                <div>
                                    <div style="color: #8c9893; font-size: 11px;">Waktu Pemesanan</div>
                                    <div style="color: #13332b; font-weight: 500; margin-top: 2px;">{{ $detailModalData['waktu_pesan'] }}</div>
                                </div>
                                <div>
                                    <div style="color: #8c9893; font-size: 11px;">Jenis Pemesanan</div>
                                    <div style="color: #13332b; font-weight: 500; margin-top: 2px;">{{ $detailModalData['jenis_pemesanan'] }}</div>
                                </div>
                                <div>
                                    <div style="color: #8c9893; font-size: 11px;">Total Bayar</div>
                                    <div style="color: #13332b; font-weight: 600; margin-top: 2px;">Rp{{ number_format($detailModalData['total_biaya'], 0, ',', '.') }}</div>
                                </div>
                                <div>
                                    <div style="color: #8c9893; font-size: 11px;">Metode Pembayaran</div>
                                    <div style="color: #13332b; font-weight: 600; margin-top: 2px;">{{ $detailModalData['metode'] ?? '-' }}</div>
                                </div>
                            </div>
                        </div>

                        {{-- Daftar Pengunjung / Anggota Rombongan --}}
                        <div style="font-size: 11px; font-weight: 600; color: #75857f; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 10px;">
                            Daftar Pengunjung ({{ count($detailModalData['anggota']) }} orang)
                        </div>

                        <div style="overflow-x: auto; border: 1px solid #f0ede6; border-radius: 12px;">
                            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 12px;">
                                <thead>
                                    <tr style="background-color: #faf9f6; border-bottom: 1px solid #f0ede6; color: #75857f; font-size: 11px;">
                                        <th style="padding: 10px 12px; font-weight: 500;">#</th>
                                        <th style="padding: 10px 12px; font-weight: 500;">Nama</th>
                                        <th style="padding: 10px 12px; font-weight: 500;">Gender</th>
                                        <th style="padding: 10px 12px; font-weight: 500;">Usia</th>
                                        <th style="padding: 10px 12px; font-weight: 500;">Agama</th>
                                        <th style="padding: 10px 12px; font-weight: 500;">Asal</th>
                                        <th style="padding: 10px 12px; font-weight: 500;">Harga</th>
                                        <th style="padding: 10px 12px; font-weight: 500;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($detailModalData['anggota'] as $anggota)
                                        <tr style="border-bottom: 1px solid #f6f4ef;">
                                            <td style="padding: 10px 12px; color: #75857f;">{{ $anggota['no'] }}</td>
                                            <td style="padding: 10px 12px; font-weight: 600; color: #13332b;">{{ $anggota['nama'] }}</td>
                                            <td style="padding: 10px 12px; color: #5f6f69; white-space: nowrap;">{{ $anggota['jenis_kelamin'] }}</td>
                                            <td style="padding: 10px 12px; color: #5f6f69; white-space: nowrap;">{{ $anggota['umur'] }}</td>
                                            <td style="padding: 10px 12px; color: #5f6f69; white-space: nowrap;">{{ $anggota['agama'] }}</td>
                                            <td style="padding: 10px 12px; color: #5f6f69; white-space: nowrap;">{{ $anggota['warga_negara'] }}</td>
                                            <td style="padding: 10px 12px; color: #13332b; font-weight: 500; white-space: nowrap;">
                                                {{ $anggota['harga'] > 0 ? 'Rp' . number_format($anggota['harga'], 0, ',', '.') : 'Gratis' }}
                                            </td>
                                            <td style="padding: 10px 12px; white-space: nowrap;">
                                                @if($anggota['sudah_masuk'])
                                                    <span style="display: inline-block; background-color: #e6f4ec; color: #1f6e43; font-size: 10.5px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                                                        Masuk{{ $anggota['waktu_masuk'] ? ' · ' . $anggota['waktu_masuk'] : '' }}
                                                    </span>
                                                @else
                                                    <span style="display: inline-block; background-color: #e0f2fe; color: #0369a1; font-size: 10.5px; font-weight: 600; padding: 2px 8px; border-radius: 9999px;">
                                                        Belum Masuk
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" style="padding: 18px 12px; text-align: center; color: #75857f;">
                                                Detail anggota tidak tersedia.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Footer Modal --}}
                    <div style="display: flex; justify-content: flex-end; padding: 14px 24px; border-top: 1px solid #f0ede6;">
                        <button
                            type="button"
                            wire:click="tutupDetailModal"
                            style="background-color: #13332b; color: #ffffff; border: none; border-radius: 8px; padding: 8px 18px; font-size: 12px; font-weight: 500; cursor: pointer;"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>