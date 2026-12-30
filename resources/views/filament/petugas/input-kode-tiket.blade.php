@php
    $data = $this->todayTicketsData;
    $counts = $data['counts'];
    $items = $data['items'];
@endphp

<x-filament-panels::page>
    <div style="font-family: 'Inter', sans-serif; color: #13332b;">
        <style>
            .tu-input-grid {
                display: grid;
                grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
                gap: 18px;
                margin-bottom: 22px;
            }
            @media (max-width: 900px) {
                .tu-input-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>

        {{-- HEADER --}}
        <div style="margin-bottom: 24px;">
            <div style="color: #9c7d3c; font-size: 10px; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; margin-bottom: 4px;">
                VALIDASI TIKET PENGUNJUNG
            </div>
            <h1 style="font-family: 'Young Serif', 'Lora', serif; font-size: 32px; font-weight: 400; color: #13332b; line-height: 1.15; margin: 0 0 6px;">
                Input Kode Tiket
            </h1>
            <p style="font-size: 13px; color: #6c7c76; margin: 0;">
                Periksa pemesanan dan catat kehadiran pengunjung dengan kode e-tiket.
            </p>
        </div>

        {{-- BARIS 1: FORM INPUT KODE & PANDUAN LANGKAH --}}
        <div class="tu-input-grid">
            {{-- Kiri: Form Input Kode Tiket Masuk --}}
            <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 26px;">
                <h2 style="font-family: 'Lora', serif; font-size: 22px; font-weight: 600; color: #13332b; margin: 0 0 6px;">
                    Input Kode Tiket Masuk
                </h2>
                <p style="font-size: 12.5px; color: #6c7c76; margin: 0 0 20px; line-height: 1.55;">
                    Masukkan kode pada e-tiket pengunjung. Semua tiket dalam satu pemesanan akan ditampilkan sebelum divalidasi.
                </p>

                <form wire:submit="cariTiket">
                    <label style="display: block; font-size: 11px; font-weight: 600; color: #13332b; margin-bottom: 6px;">
                        Kode Tiket
                    </label>
                    <div style="display: flex; align-items: stretch; border: 1.5px solid #13332b; border-radius: 10px; overflow: hidden; background-color: #ffffff;">
                        <span style="display: inline-flex; align-items: center; gap: 8px; padding: 0 12px 0 14px; background-color: #f6f4ef; border-right: 1px solid #e5e1d8; color: #13332b; font-size: 14px; font-weight: 700; letter-spacing: 0.04em; user-select: none; white-space: nowrap;">
                            <x-heroicon-o-ticket style="width: 18px; height: 18px; color: #5f6f69; flex-shrink: 0;" />
                            <span>TU-</span>
                        </span>
                        <input
                            type="text"
                            inputmode="numeric"
                            maxlength="10"
                            wire:model="kodeTiket"
                            placeholder="261201"
                            autofocus
                            oninput="this.value = this.value.toUpperCase().replace(/^TU-?/, '').replace(/[^0-9]/g, '')"
                            style="flex: 1; min-width: 0; border: none; outline: none; box-shadow: none; padding: 12px 14px; font-size: 14px; font-weight: 600; letter-spacing: 0.04em; color: #13332b; background-color: transparent;"
                        >
                    </div>
                    <div style="font-size: 11px; color: #75857f; margin-top: 6px;">
                        Cukup ketik angka setelah TU- (contoh: 261201) · Otomatis jadi TU-261201
                    </div>

                    @if($errorMessage)
                        <div style="margin-top: 14px; background-color: #fde8e8; border: 1px solid #f8b4b4; border-radius: 10px; padding: 11px 14px; font-size: 12px; color: #9b1c1c;">
                            {{ $errorMessage }}
                        </div>
                    @endif

                    {{-- Peringatan Tiket Aktif --}}
                    <div style="margin-top: 16px; background-color: #f7efe0; border: 1px solid #efe2c8; border-radius: 10px; padding: 12px 14px;">
                        <div style="font-size: 12px; font-weight: 600; color: #8c6518; margin-bottom: 2px;">
                            Hanya tiket aktif yang dapat digunakan untuk masuk.
                        </div>
                        <div style="font-size: 11.5px; color: #9c7d3c;">
                            Tiket kadaluarsa atau sudah masuk penuh tidak dapat divalidasi kembali.
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; margin-top: 18px;">
                        <button
                            type="submit"
                            style="display: inline-flex; align-items: center; gap: 8px; background-color: #13332b; color: #ffffff; border: none; border-radius: 8px; padding: 10px 18px; font-size: 12.5px; font-weight: 500; cursor: pointer;"
                        >
                            <span>→</span>
                            <span wire:loading.remove wire:target="cariTiket">Validasi tiket</span>
                            <span wire:loading wire:target="cariTiket">Memeriksa...</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Kanan: Panduan Sambutan Hangat --}}
            <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 22px; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h2 style="font-family: 'Lora', serif; font-size: 18px; font-weight: 600; color: #13332b; margin: 0 0 12px; line-height: 1.3;">
                        Sambutan hangat, satu langkah.
                    </h2>
                    <ol style="margin: 0; padding-left: 16px; list-style-type: decimal; font-size: 12px; color: #5f6f69; line-height: 1.85;">
                        <li>Masukkan kode e-tiket pengunjung.</li>
                        <li>Cocokkan nama dan jumlah anggota.</li>
                        <li>Validasi tiket untuk mencatat waktu masuk.</li>
                    </ol>
                </div>

                <div style="margin-top: 18px; background-color: #edf3ef; border: 1px solid #dce7e0; border-radius: 10px; padding: 12px 14px;">
                    <div style="font-size: 11.5px; font-weight: 600; color: #13332b; margin-bottom: 3px;">
                        Satu kode, seluruh rombongan
                    </div>
                    <div style="font-size: 11px; color: #5f6f69; line-height: 1.45;">
                        Satu pemesanan dapat memuat beberapa tiket pengunjung yang terdaftar.
                    </div>
                </div>
            </div>
        </div>

        {{-- BARIS 2: DAFTAR TIKET HARI INI --}}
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

            {{-- Filter Tabs --}}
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
                        style="display: inline-flex; align-items: center; gap: 6px; padding-bottom: 10px; background: none; border: none; border-bottom: 2px solid {{ $isActive ? '#13332b' : 'transparent' }}; color: {{ $isActive ? '#13332b' : '#75857f' }}; font-weight: {{ $isActive ? '600' : '400' }}; cursor: pointer;"
                    >
                        <span>{{ $tab['label'] }}</span>
                        <span style="background-color: {{ $isActive ? '#edf1ef' : '#f4f2ed' }}; color: {{ $isActive ? '#13332b' : '#75857f' }}; font-size: 10.5px; font-weight: 600; padding: 1px 7px; border-radius: 9999px;">
                            {{ $tab['count'] }}
                        </span>
                    </button>
                @endforeach
            </div>

            {{-- Tabel Tiket --}}
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 12.5px;">
                    <thead>
                        <tr style="border-bottom: 1px solid #f0ede6; color: #8c9893; font-size: 11px;">
                            <th style="padding: 10px 8px; font-weight: 500;">Kode Tiket</th>
                            <th style="padding: 10px 8px; font-weight: 500;">Nama Pengunjung</th>
                            <th style="padding: 10px 8px; font-weight: 500;">Tanggal &amp; Jam Pesan Tiket</th>
                            <th style="padding: 10px 8px; font-weight: 500;">Jumlah Pengunjung</th>
                            <th style="padding: 10px 8px; font-weight: 500;">Total Bayar</th>
                            <th style="padding: 10px 8px; font-weight: 500; text-align: center;">Metode Pembayaran</th>
                            <th style="padding: 10px 8px; font-weight: 500; text-align: center;">Waktu Masuk</th>
                            <th style="padding: 10px 8px; font-weight: 500; text-align: center;">Status Kehadiran</th>
                            <th style="padding: 10px 8px; font-weight: 500; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $row)
                            <tr style="border-bottom: 1px solid #f5f3ee;">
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
                                <td style="padding: 14px 8px; color: #13332b; white-space: nowrap;">
                                    {{ $row['jumlah'] }} orang
                                </td>
                                <td style="padding: 14px 8px; font-weight: 600; color: #13332b; white-space: nowrap;">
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
                                <td colspan="9" style="padding: 28px; text-align: center; color: #8c9893;">
                                    Belum ada data tiket pada kategori ini hari ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; padding-top: 14px; font-size: 11.5px; color: #75857f;">
                <div>
                    Menampilkan <strong style="color: #13332b;">{{ $data['from'] }}–{{ $data['to'] }}</strong> dari <strong style="color: #13332b;">{{ $data['totalItems'] }}</strong> tiket
                </div>

                @if($data['totalPages'] > 1)
                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                        <button
                            type="button"
                            wire:click="gotoPage({{ max(1, $data['currentPage'] - 1) }})"
                            @disabled($data['currentPage'] <= 1)
                            style="padding: 5px 10px; border: 1px solid #e5e1d8; border-radius: 6px; background-color: #ffffff; color: #13332b; cursor: pointer;"
                        >
                            ‹
                        </button>
                        @for($p = 1; $p <= $data['totalPages']; $p++)
                            <button
                                type="button"
                                wire:click="gotoPage({{ $p }})"
                                style="padding: 5px 10px; border: 1px solid {{ $p === $data['currentPage'] ? '#13332b' : '#e5e1d8' }}; border-radius: 6px; background-color: {{ $p === $data['currentPage'] ? '#13332b' : '#ffffff' }}; color: {{ $p === $data['currentPage'] ? '#ffffff' : '#13332b' }}; cursor: pointer;"
                            >
                                {{ $p }}
                            </button>
                        @endfor
                        <button
                            type="button"
                            wire:click="gotoPage({{ min($data['totalPages'], $data['currentPage'] + 1) }})"
                            @disabled($data['currentPage'] >= $data['totalPages'])
                            style="padding: 5px 10px; border: 1px solid #e5e1d8; border-radius: 6px; background-color: #ffffff; color: #13332b; cursor: pointer;"
                        >
                            ›
                        </button>
                    </div>
                @endif
            </div>
        </div>

        {{-- FOOTER --}}
        <div style="margin-top: 24px; font-size: 11px; color: #8c9893;">
            © 2026 Tadah Uwuk. Ruang untuk cerita yang hangat.
        </div>

        {{-- ================================================================= --}}
        {{-- MODAL KONFIRMASI ROMBONGAN                                        --}}
        {{-- ================================================================= --}}
        @if($showModal && ! empty($ticketDetail))
            @php $pemesan = $ticketDetail['pemesan']; @endphp
            <div
                style="position: fixed; inset: 0; z-index: 9999; background-color: rgba(19, 51, 43, 0.45); display: flex; align-items: center; justify-content: center; padding: 16px; overflow-y: auto;"
            >
                <div style="background-color: #ffffff; border-radius: 16px; width: 100%; max-width: 680px; max-height: 92vh; overflow-y: auto; padding: 26px; box-shadow: 0 20px 45px rgba(0, 0, 0, 0.18);">
                    {{-- Header Modal --}}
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

                    {{-- Ringkasan Kode Tiket --}}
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
                                <input
                                    type="checkbox"
                                    @checked($pemesan['sudah_masuk'] || $isCheckedMain)
                                    @disabled($pemesan['sudah_masuk'])
                                    style="width: 16px; height: 16px; accent-color: #13332b;"
                                >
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
                                    <span style="display: inline-block; background-color: #e6f4ec; color: #1f6e43; font-size: 10.5px; font-weight: 600; padding: 3px 9px; border-radius: 9999px;">
                                        Sudah Masuk
                                    </span>
                                    <div style="font-size: 10px; color: #75857f; margin-top: 3px;">{{ $pemesan['waktu_masuk'] }}</div>
                                @else
                                    <span style="display: inline-block; background-color: #e0f2fe; color: #0369a1; font-size: 10.5px; font-weight: 600; padding: 3px 9px; border-radius: 9999px;">
                                        Belum Masuk
                                    </span>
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
                                            <input
                                                type="checkbox"
                                                @checked($anggota['sudah_masuk'] || $isChecked)
                                                @disabled($anggota['sudah_masuk'])
                                                style="width: 16px; height: 16px; accent-color: #13332b;"
                                            >
                                            <div>
                                                <div style="font-size: 13px; font-weight: 600; color: #13332b;">
                                                    {{ $anggota['nama'] }}
                                                    @if($anggota['harga'] === 0)
                                                        <span style="margin-left: 6px; background-color: #e6f4ec; color: #1f6e43; font-size: 10px; font-weight: 600; padding: 2px 7px; border-radius: 5px;">
                                                            Gratis · Anak
                                                        </span>
                                                    @endif
                                                </div>
                                                <div style="font-size: 11px; color: #75857f; margin-top: 2px;">
                                                    {{ $anggota['jenis_kelamin'] }} · {{ $anggota['usia'] }} tahun · {{ $anggota['agama'] }} · {{ $anggota['warga_negara'] }}
                                                </div>
                                            </div>
                                        </div>

                                        <div style="text-align: right;">
                                            @if($anggota['sudah_masuk'])
                                                <span style="display: inline-block; background-color: #e6f4ec; color: #1f6e43; font-size: 10.5px; font-weight: 600; padding: 3px 9px; border-radius: 9999px;">
                                                    Sudah Masuk
                                                </span>
                                                <div style="font-size: 10px; color: #75857f; margin-top: 3px;">{{ $anggota['waktu_masuk'] }}</div>
                                            @else
                                                <span style="display: inline-block; background-color: #e0f2fe; color: #0369a1; font-size: 10.5px; font-weight: 600; padding: 3px 9px; border-radius: 9999px;">
                                                    Belum Masuk
                                                </span>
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

                    {{-- Footer Aksi Modal --}}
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
        @include('filament.petugas.partials.modal-detail-tiket')
    </div>
</x-filament-panels::page>