@php
    \Carbon\Carbon::setLocale('id');
    $data = $this->filteredData;
    $counts = $data['counts'];
@endphp

<x-filament-panels::page>
    <div style="font-family: 'Inter', sans-serif; color: #13332b;">
        {{-- HEADER HALAMAN --}}
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 24px;">
            <div>
                <div style="color: #9c7d3c; font-size: 10px; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; margin-bottom: 4px;">
                    MANAJEMEN TIKET
                </div>
                <h1 style="font-family: 'Young Serif', 'Lora', serif; font-size: 32px; font-weight: 400; color: #13332b; line-height: 1.15; margin: 0 0 6px;">
                    Data Tiket
                </h1>
                <p style="font-size: 13px; color: #6c7c76; margin: 0;">
                    Semua pemesanan, pembayaran, dan kehadiran dalam satu tempat.
                </p>
            </div>

            <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 6px;">
                <div style="display: inline-flex; align-items: center; gap: 8px; background-color: #ffffff; border: 1px solid #e5e1d8; border-radius: 10px; padding: 8px 14px; font-size: 12px; font-weight: 600; color: #13332b;">
                    <x-heroicon-o-calendar style="width: 15px; height: 15px; color: #826b31;" />
                    <span>{{ now()->timezone('Asia/Makassar')->translatedFormat('l, d F Y') }}</span>
                </div>
                <div style="display: flex; align-items: center; gap: 6px; font-size: 10px; color: #759980;">
                    <span style="width: 6px; height: 6px; border-radius: 9999px; background-color: #2e8555;"></span>
                    <span>Terakhir diperbarui {{ now()->timezone('Asia/Makassar')->format('H.i') }} WITA</span>
                </div>
            </div>
        </div>

        {{-- KARTU UTAMA: SEARCH, TAB & TABEL --}}
        <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 24px;">
            {{-- BARIS SEARCH & FILTER HARI --}}
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 18px;">
                {{-- Search Input Full Width --}}
                <div
                    x-data="{ hasText: {{ filled($search ?? '') ? 'true' : 'false' }} }"
                    style="flex: 1; position: relative; display: flex; align-items: center;"
                >
                    <x-heroicon-o-magnifying-glass
                        style="position: absolute; left: 14px; width: 17px; height: 17px; color: #8c9893; pointer-events: none;"
                    />

                    <input
                        x-ref="searchInput"
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        x-on:input="hasText = $event.target.value.length > 0"
                        placeholder="Cari kode tiket, nama pengunjung, atau email..."
                        style="width: 100%; padding: 10px 38px 10px 40px; background-color: #ffffff; border: 1px solid #e5e1d8; border-radius: 10px; font-size: 13px; color: #13332b; outline: none;"
                    >

                    {{-- Tombol X (Presisi di tengah lingkaran) --}}
                    <button
                        type="button"
                        x-show="hasText"
                        x-cloak
                        x-on:click="
                            $refs.searchInput.value = '';
                            hasText = false;
                            $wire.set('search', '');
                            $refs.searchInput.focus();
                        "
                        onmouseover="this.style.backgroundColor='#e5e1d8'; this.style.color='#13332b';"
                        onmouseout="this.style.backgroundColor='#f3f1ec'; this.style.color='#5f6f69';"
                        title="Hapus pencarian"
                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; padding: 0; margin: 0; line-height: 0; border: none; border-radius: 9999px; background-color: #f3f1ec; color: #5f6f69; cursor: pointer; transition: background-color 0.15s, color 0.15s;"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" style="width: 14px; height: 14px; display: block;">
                            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                        </svg>
                    </button>
                </div>

                {{-- Filter Hari di Pojok Kanan --}}
                <div style="position: relative; display: inline-flex; align-items: center; flex-shrink: 0;">
                    <x-heroicon-o-calendar
                        style="position: absolute; left: 12px; width: 16px; height: 16px; color: #13332b; pointer-events: none;"
                    />

                    <select
                        wire:model.live="filterTanggal"
                        style="appearance: none; -webkit-appearance: none; background-color: #ffffff; border: 1px solid #e5e1d8; border-radius: 10px; padding: 10px 36px 10px 36px; font-size: 13px; font-weight: 500; color: #13332b; cursor: pointer; outline: none;"
                    >
                        <option value="hari_ini">Hari ini</option>
                        <option value="kemarin">Kemarin</option>
                        <option value="7_hari">7 hari terakhir</option>
                        <option value="bulan_ini">Bulan ini</option>
                        <option value="semua">Semua tanggal</option>
                    </select>

                    <x-heroicon-o-chevron-down
                        style="position: absolute; right: 12px; width: 14px; height: 14px; color: #5f6f69; pointer-events: none;"
                    />
                </div>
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
                        @forelse($data['items'] as $row)
                            <tr style="border-bottom: 1px solid #f6f4ef;">
                                <td style="padding: 14px 8px; font-weight: 600; color: #13332b; white-space: nowrap;">
                                    {{ $row['kode'] }}
                                </td>
                                <td style="padding: 14px 8px;">
                                    <div style="font-weight: 600; color: #13332b;">{{ $row['nama'] }}</div>
                                    <div style="font-size: 11px; color: #8c9893;">{{ $row['email'] }}</div>
                                </td>
                                <td style="padding: 14px 8px; color: #5f6f69; white-space: nowrap;">
                                    {{ \Carbon\Carbon::parse($row['tanggal'])->translatedFormat('d M Y') }} · {{ $row['waktu_pesan'] }}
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
                                    Tidak ada data tiket yang sesuai dengan filter saat ini.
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

                <div style="display: inline-flex; align-items: center; gap: 6px;">
                    <button
                        type="button"
                        wire:click="gotoPage({{ $data['currentPage'] - 1 }})"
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
                        wire:click="gotoPage({{ $data['currentPage'] + 1 }})"
                        @disabled($data['currentPage'] >= $data['totalPages'])
                        style="width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #e5e1d8; border-radius: 8px; background-color: #ffffff; color: #13332b; cursor: {{ $data['currentPage'] >= $data['totalPages'] ? 'not-allowed' : 'pointer' }}; opacity: {{ $data['currentPage'] >= $data['totalPages'] ? '0.45' : '1' }};"
                    >
                        <x-heroicon-o-chevron-right style="width: 14px; height: 14px;" />
                    </button>
                </div>
            </div>
        </div>

        {{-- CATATAN KAKI --}}
        <div style="display: flex; align-items: center; gap: 6px; margin-top: 16px; font-size: 11px; color: #75857f;">
            <x-heroicon-o-information-circle style="width: 14px; height: 14px; flex-shrink: 0;" />
            <span>Tiket aktif mencakup tiket sudah masuk dan belum masuk. Tiket kadaluarsa tidak dapat digunakan untuk masuk.</span>
        </div>
        @include('filament.petugas.partials.modal-detail-tiket')
    </div>
</x-filament-panels::page>