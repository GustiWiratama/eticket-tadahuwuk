@php
    $summary = $this->summary;
@endphp

<x-filament-panels::page>
    <div style="font-family: 'Inter', sans-serif; color: #13332b;">
        <style>
            .tu-order-layout {
                display: grid;
                grid-template-columns: minmax(0, 1.85fr) minmax(300px, 1fr);
                gap: 20px;
                align-items: start;
            }
            .tu-pemesan-row1 {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
                margin-bottom: 14px;
            }
            .tu-pemesan-row2 {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 14px;
            }
            .tu-anggota-grid {
                display: grid;
                grid-template-columns: 1.5fr 1fr 0.85fr 0.9fr 0.85fr auto auto;
                gap: 10px;
                align-items: end;
            }
            .tu-detail-status-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
            .tu-detail-status-cell {
                padding: 16px 20px;
                border-right: 1px solid #ebe7df;
            }
            .tu-detail-status-cell:last-child {
                border-right: none;
            }
            .tu-detail-visitor-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 18px 24px;
            }
            @media (max-width: 1100px) {
                .tu-order-layout {
                    grid-template-columns: 1fr;
                }
            }
            @media (max-width: 820px) {
                .tu-pemesan-row1,
                .tu-pemesan-row2,
                .tu-anggota-grid,
                .tu-detail-visitor-grid {
                    grid-template-columns: 1fr;
                }
                .tu-detail-status-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
                .tu-detail-status-cell {
                    border-bottom: 1px solid #ebe7df;
                }
            }
            @media (min-width: 1024px) {
                .ringkasan-sticky {
                    position: sticky;
                    top: 84px; 
                    align-self: start;
                    max-height: calc(100vh - 104px);
                    overflow-y: auto;
                }
            }
        </style>

        @if($showDetailView && ! empty($createdTicket))
            {{-- ================================================================= --}}
            {{-- HALAMAN DETAIL DATA TIKET                                         --}}
            {{-- ================================================================= --}}
            @php
                $pemesan = $createdTicket['pemesan'];
                $sudahCheckin = $createdTicket['sudah_checkin'] ?? false;
            @endphp

            {{-- HEADER HALAMAN --}}
            <div style="margin-bottom: 24px;">
                <div style="color: #9c7d3c; font-size: 10px; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; margin-bottom: 4px;">
                    DETAIL TIKET
                </div>
                <h1 style="font-family: 'Young Serif', 'Lora', serif; font-size: 32px; font-weight: 400; color: #13332b; line-height: 1.15; margin: 0 0 6px;">
                    Detail Data Tiket
                </h1>
                <p style="font-size: 13px; color: #6c7c76; margin: 0;">
                    Informasi pemesanan, data pengunjung, dan validasi kedatangan
                </p>
            </div>

            {{-- KARTU UTAMA DETAIL TIKET --}}
            <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 16px; padding: 30px 32px;">
                {{-- KODE TIKET --}}
                <div style="margin-bottom: 22px;">
                    <div style="font-size: 10px; font-weight: 600; letter-spacing: 0.1em; color: #75857f; text-transform: uppercase; margin-bottom: 6px;">
                        KODE TIKET
                    </div>
                    <div style="font-size: 28px; font-weight: 700; color: #13332b; letter-spacing: 0.02em; line-height: 1.15;">
                        {{ $createdTicket['kode'] }}
                    </div>
                </div>

                {{-- KOTAK 4 KOLOM STATUS KEHADIRAN --}}
                <div style="background-color: #faf9f6; border: 1px solid #ebe7df; border-radius: 12px; margin-bottom: 28px; overflow: hidden;">
                    <div class="tu-detail-status-grid">
                        {{-- Kolom 1: Status Kehadiran --}}
                        <div class="tu-detail-status-cell">
                            <div style="font-size: 10px; font-weight: 600; letter-spacing: 0.08em; color: #75857f; text-transform: uppercase; margin-bottom: 10px;">
                                STATUS KEHADIRAN
                            </div>
                            @if($sudahCheckin)
                                <span style="display: inline-block; background-color: #e6f4ec; color: #1f6e43; font-size: 11.5px; font-weight: 600; padding: 5px 14px; border-radius: 8px;">
                                    Sudah Masuk
                                </span>
                            @else
                                <span style="display: inline-block; background-color: #fbf0d9; color: #9c6f19; font-size: 11.5px; font-weight: 600; padding: 5px 14px; border-radius: 8px;">
                                    Belum Masuk
                                </span>
                            @endif
                        </div>

                        {{-- Kolom 2: Waktu Masuk --}}
                        <div class="tu-detail-status-cell">
                            <div style="font-size: 11px; color: #75857f; margin-bottom: 6px;">
                                Waktu masuk
                            </div>
                            <div style="font-size: 14px; font-weight: 700; color: #13332b; margin-bottom: 3px;">
                                {{ $createdTicket['waktu_masuk'] ?? '—' }}
                            </div>
                            <div style="font-size: 10.5px; color: #8c9893;">
                                {{ $sudahCheckin ? 'Pengunjung telah tercatat masuk' : 'Belum ada pengunjung masuk' }}
                            </div>
                        </div>

                        {{-- Kolom 3: Validasi Terakhir --}}
                        <div class="tu-detail-status-cell">
                            <div style="font-size: 11px; color: #75857f; margin-bottom: 6px;">
                                Validasi terakhir
                            </div>
                            <div style="font-size: 14px; font-weight: 700; color: #13332b; margin-bottom: 3px;">
                                {{ $createdTicket['validasi_terakhir'] ?? '—' }}
                            </div>
                            <div style="font-size: 10.5px; color: #8c9893;">
                                {{ $sudahCheckin ? 'Divalidasi oleh petugas loket' : 'Menunggu validasi petugas' }}
                            </div>
                        </div>

                        {{-- Kolom 4: Tanggal Kunjungan --}}
                        <div class="tu-detail-status-cell">
                            <div style="font-size: 11px; color: #75857f; margin-bottom: 6px;">
                                Tanggal kunjungan
                            </div>
                            <div style="font-size: 14px; font-weight: 700; color: #13332b; margin-bottom: 3px;">
                                {{ $createdTicket['tanggal_kunjungan'] }}
                            </div>
                            <div style="font-size: 10.5px; color: #8c9893;">
                                Tiket berlaku untuk 1 kali masuk
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION: DATA PENGUNJUNG UTAMA --}}
                <div style="margin-bottom: 28px;">
                    <h2 style="font-size: 18px; font-weight: 700; color: #13332b; margin: 0 0 12px;">
                        Data Pengunjung
                    </h2>
                    <div style="font-size: 16px; font-weight: 700; color: #13332b; margin-bottom: 16px;">
                        {{ $pemesan['nama'] }}
                    </div>

                    <div class="tu-detail-visitor-grid">
                        <div>
                            <div style="font-size: 11px; color: #8c9893; margin-bottom: 4px;">Nomor WhatsApp</div>
                            <div style="font-size: 13.5px; font-weight: 600; color: #13332b;">{{ $pemesan['no_wa'] }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #8c9893; margin-bottom: 4px;">Jenis Kelamin</div>
                            <div style="font-size: 13.5px; font-weight: 600; color: #13332b;">{{ $pemesan['jenis_kelamin'] }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #8c9893; margin-bottom: 4px;">Usia</div>
                            <div style="font-size: 13.5px; font-weight: 600; color: #13332b;">{{ $pemesan['usia'] }} tahun</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #8c9893; margin-bottom: 4px;">Agama</div>
                            <div style="font-size: 13.5px; font-weight: 600; color: #13332b;">{{ $pemesan['agama'] }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #8c9893; margin-bottom: 4px;">Kewarganegaraan</div>
                            <div style="font-size: 13.5px; font-weight: 600; color: #13332b;">{{ $pemesan['warga_negara'] }}</div>
                        </div>
                        <div>
                            <div style="font-size: 11px; color: #8c9893; margin-bottom: 4px;">Waktu Pemesanan</div>
                            <div style="font-size: 13.5px; font-weight: 600; color: #13332b;">{{ $createdTicket['waktu_pemesanan'] }}</div>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <div style="font-size: 11px; color: #8c9893; margin-bottom: 4px;">Email</div>
                            <div style="font-size: 13.5px; font-weight: 600; color: #13332b; word-break: break-word;">
                                {{ ! empty($pemesan['email']) ? $pemesan['email'] : '—' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION: DATA ROMBONGAN --}}
                <div style="margin-bottom: 24px;">
                    <h3 style="font-size: 15px; font-weight: 700; color: #13332b; margin: 0 0 12px;">
                        Data Rombongan
                    </h3>

                    @if(empty($createdTicket['rombongan']))
                        <div style="background-color: #faf9f6; border: 1px solid #ebe7df; border-radius: 10px; padding: 14px 16px; font-size: 12.5px; color: #75857f;">
                            Tidak ada anggota rombongan tambahan (pemesanan perorangan).
                        </div>
                    @else
                        <div style="border: 1px solid #ebe7df; border-radius: 12px; overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 12.5px;">
                                <thead>
                                    <tr style="background-color: #faf9f6; border-bottom: 1px solid #ebe7df; color: #75857f; font-size: 10px; letter-spacing: 0.06em; text-transform: uppercase;">
                                        <th style="padding: 12px 14px; font-weight: 600;">NO.</th>
                                        <th style="padding: 12px 14px; font-weight: 600;">NAMA PENGUNJUNG</th>
                                        <th style="padding: 12px 14px; font-weight: 600;">JENIS KELAMIN</th>
                                        <th style="padding: 12px 14px; font-weight: 600;">USIA</th>
                                        <th style="padding: 12px 14px; font-weight: 600;">AGAMA</th>
                                        <th style="padding: 12px 14px; font-weight: 600;">KEWARGANEGARAAN</th>
                                        <th style="padding: 12px 14px; font-weight: 600;">HARGA TIKET</th>
                                        <th style="padding: 12px 14px; font-weight: 600;">KETERANGAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($createdTicket['rombongan'] as $anggota)
                                        <tr style="border-bottom: 1px solid #f2efe9;">
                                            <td style="padding: 13px 14px; color: #8c9893; font-weight: 500;">{{ $anggota['no'] }}</td>
                                            <td style="padding: 13px 14px; font-weight: 600; color: #13332b;">{{ $anggota['nama'] }}</td>
                                            <td style="padding: 13px 14px; color: #13332b;">{{ $anggota['jenis_kelamin'] }}</td>
                                            <td style="padding: 13px 14px; color: #13332b;">{{ $anggota['usia'] }} tahun</td>
                                            <td style="padding: 13px 14px; color: #13332b;">{{ $anggota['agama'] }}</td>
                                            <td style="padding: 13px 14px; color: #13332b;">{{ $anggota['warga_negara'] }}</td>
                                            <td style="padding: 13px 14px; font-weight: 600; color: {{ $anggota['is_gratis'] ? '#1f6e43' : '#13332b' }};">
                                                Rp{{ number_format($anggota['harga'], 0, ',', '.') }}
                                            </td>
                                            <td style="padding: 13px 14px;">
                                                @if($anggota['is_gratis'])
                                                    <span style="display: inline-block; background-color: #eaf3ec; color: #1f6e43; font-size: 11px; font-weight: 600; padding: 3px 12px; border-radius: 6px;">
                                                        Gratis - anak
                                                    </span>
                                                @else
                                                    <span style="color: #13332b;">Reguler</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    @if($createdTicket['has_anak_gratis'])
                        <div style="margin-top: 14px; background-color: #edf3ef; border: 1px solid #dce7e0; border-radius: 9px; padding: 10px 14px; font-size: 11.5px; color: #1f6e43; display: flex; align-items: center; gap: 8px;">
                            <x-heroicon-o-information-circle style="width: 16px; height: 16px; flex-shrink: 0;" />
                            <span>Anak usia di bawah 5 tahun mendapatkan tiket Rp0 (gratis) dan tetap tercatat sebagai anggota rombongan.</span>
                        </div>
                    @endif
                </div>

                {{-- RINGKASAN TOTAL PENGUNJUNG & TOTAL PEMBAYARAN --}}
                <div style="border-top: 1px solid #ebe7df; padding-top: 20px; margin-bottom: 24px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px;">
                    <div>
                        <div style="font-size: 11px; color: #8c9893; margin-bottom: 4px;">Total pengunjung</div>
                        <div style="font-size: 14px; font-weight: 700; color: #13332b;">
                            {{ $createdTicket['jumlah_tiket'] }} tiket · {{ $createdTicket['jumlah_dewasa'] }} dewasa + {{ $createdTicket['jumlah_anak'] }} anak
                        </div>
                    </div>

                    <div style="text-align: right;">
                        <div style="font-size: 11px; color: #8c9893; margin-bottom: 2px;">Total pembayaran</div>
                        <div style="font-family: 'Lora', serif; font-size: 26px; font-weight: 700; color: #13332b; line-height: 1.15;">
                            Rp{{ number_format($createdTicket['total_bayar'], 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                {{-- BARIS AKSI BAWAH: VALIDASI MASUK --}}
                <div style="border-top: 1px solid #ebe7df; padding-top: 20px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px;">
                    <span style="font-size: 11.5px; color: #8c9893;">
                        {{ $sudahCheckin ? 'Kehadiran seluruh pengunjung sudah tercatat di sistem.' : 'Validasi akan mencatat waktu masuk pengunjung.' }}
                    </span>

                    @if($sudahCheckin)
                        <button
                            type="button"
                            disabled
                            style="display: inline-flex; align-items: center; gap: 8px; background-color: #e6f4ec; color: #1f6e43; border: 1px solid #c6e6d3; border-radius: 9px; padding: 10px 20px; font-size: 12.5px; font-weight: 600; cursor: default;"
                        >
                            <span>✓</span>
                            <span>Sudah Divalidasi Masuk</span>
                        </button>
                    @else
                        <button
                            type="button"
                            wire:click="validasiMasukLangsung"
                            style="display: inline-flex; align-items: center; gap: 8px; background-color: #13332b; color: #ffffff; border: none; border-radius: 9px; padding: 10px 20px; font-size: 12.5px; font-weight: 600; cursor: pointer;"
                        >
                            <span>✓</span>
                            <span wire:loading.remove wire:target="validasiMasukLangsung">Validasi Masuk</span>
                            <span wire:loading wire:target="validasiMasukLangsung">Memvalidasi...</span>
                        </button>
                    @endif
                </div>
            </div>

            {{-- FOOTER --}}
            <div style="margin-top: 20px; font-size: 11px; color: #8c9893;">
                © 2026 Tadah Uwuk. Ruang untuk cerita yang hangat.
            </div>
        @else
            {{-- ================================================================= --}}
            {{-- HALAMAN FORM PESAN TIKET                                          --}}
            {{-- ================================================================= --}}
            <div style="margin-bottom: 24px;">
                <div style="color: #9c7d3c; font-size: 10px; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; margin-bottom: 4px;">
                    PEMESANAN TIKET
                </div>
                <h1 style="font-family: 'Young Serif', 'Lora', serif; font-size: 32px; font-weight: 400; color: #13332b; line-height: 1.15; margin: 0 0 6px;">
                    Pesan Tiket
                </h1>
                <p style="font-size: 13px; color: #6c7c76; margin: 0;">
                    Lengkapi data pengunjung dan anggota rombongan dalam satu pemesanan.
                </p>
            </div>

            @if($errors->any())
                <div style="margin-bottom: 18px; background-color: #fde8e8; border: 1px solid #f8b4b4; border-radius: 12px; padding: 12px 16px; font-size: 12px; color: #9b1c1c;">
                    <div style="font-weight: 600; margin-bottom: 4px;">Periksa kembali isian berikut:</div>
                    <ul style="margin: 0; padding-left: 18px; list-style-type: disc;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="tu-order-layout">
                {{-- KOLOM KIRI: DATA PEMESAN & ANGGOTA ROMBONGAN --}}
                <div style="display: flex; flex-direction: column; gap: 18px;">
                    {{-- KARTU 1: DATA PEMESAN --}}
                    <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 24px;">
                        <h2 style="font-family: 'Lora', serif; font-size: 20px; font-weight: 600; color: #13332b; margin: 0 0 4px;">
                            Data Pemesan
                        </h2>
                        <p style="font-size: 12px; color: #6c7c76; margin: 0 0 18px;">
                            Kontak utama untuk e-tiket dan informasi kunjungan. Kolom bertanda * wajib diisi.
                        </p>
                        <div style="margin-bottom: 14px;">
                            <label style="display: block; font-size: 11px; font-weight: 600; color: #13332b; margin-bottom: 6px;">
                                Nama lengkap <span style="color: #dc2626;">*</span>
                            </label>
                            <input
                                type="text"
                                wire:model="nama"
                                placeholder="Contoh: Putu Wulandari"
                                style="width: 100%; padding: 10px 12px; border: 1px solid #e5e1d8; border-radius: 10px; font-size: 13px; color: #13332b; outline: none;"
                            >
                        </div>

                        <div class="tu-pemesan-row1">
                            <div>
                                <label style="display: block; font-size: 11px; font-weight: 600; color: #13332b; margin-bottom: 6px;">
                                    Nomor WhatsApp <span style="color: #dc2626;">*</span>
                                </label>
                                <div wire:ignore class="tu-wa-wrapper">
                                    <input type="hidden" id="wa-kode-negara" wire:model="kode_negara" value="+62">
                                    <input
                                        id="wa-petugas-input"
                                        type="tel"
                                        wire:model="no_wa"
                                        placeholder="812 3456 7890"
                                        style="width: 100%; padding-top: 10px; padding-bottom: 10px; padding-right: 12px; border: 1px solid #e5e1d8; border-radius: 10px; font-size: 13px; color: #13332b; background: #ffffff; outline: none;"
                                    >
                                </div>
                            </div>

                            <div>
                                <label for="email" style="display: block; font-size: 11px; font-weight: 600; color: #13332b; margin-bottom: 6px;">
                                    Email <span style="font-weight: 400; color: #8c9893;"></span>
                                </label>
                                <div style="position: relative; display: flex; align-items: center;">
                                    <x-heroicon-o-envelope style="position: absolute; left: 12px; width: 16px; height: 16px; color: #8c9893; pointer-events: none;" />
                                    <input
                                        id="email"
                                        type="email"
                                        wire:model="email"
                                        placeholder="contoh@gmail.com"
                                        autocomplete="email"
                                        style="width: 100%; padding: 10px 12px 10px 36px; border: 1px solid #e5e1d8; border-radius: 10px; font-size: 13px; color: #13332b; outline: none;"
                                    >
                                </div>
                                @error('email')
                                    <p style="font-size: 11px; color: #dc2626; margin: 5px 0 0;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="tu-pemesan-row2">
                            <div>
                                <label style="display: block; font-size: 11px; font-weight: 600; color: #13332b; margin-bottom: 6px;">
                                    Jenis kelamin <span style="color: #dc2626;">*</span>
                                </label>
                                <select
                                    wire:model="jenis_kelamin"
                                    style="width: 100%; padding: 10px 12px; border: 1px solid #e5e1d8; border-radius: 10px; font-size: 13px; color: #13332b; background-color: #ffffff; outline: none;"
                                >
                                    <option value="Perempuan">Perempuan</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Tidak Memberitahu">Tidak ingin memberitahu</option>
                                </select>
                            </div>

                            <div>
                                <label style="display: block; font-size: 11px; font-weight: 600; color: #13332b; margin-bottom: 6px;">
                                    Usia (tahun) <span style="color: #dc2626;">*</span>
                                </label>
                                <input
                                    type="number"
                                    min="0"
                                    max="120"
                                    wire:model.live="usia"
                                    placeholder="32"
                                    style="width: 100%; padding: 10px 12px; border: 1px solid #e5e1d8; border-radius: 10px; font-size: 13px; color: #13332b; outline: none;"
                                >
                            </div>

                            <div>
                                <label style="display: block; font-size: 11px; font-weight: 600; color: #13332b; margin-bottom: 6px;">
                                    Agama <span style="color: #dc2626;">*</span>
                                </label>
                                <select
                                    wire:model="agama"
                                    style="width: 100%; padding: 10px 12px; border: 1px solid #e5e1d8; border-radius: 10px; font-size: 13px; color: #13332b; background-color: #ffffff; outline: none;"
                                >
                                    <option value="Hindu">Hindu</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                    <option value="Tidak Memberitahu">Tidak ingin memberitahu</option>
                                </select>
                            </div>

                            <div>
                                <label style="display: block; font-size: 11px; font-weight: 600; color: #13332b; margin-bottom: 6px;">
                                    Warga negara <span style="color: #dc2626;">*</span>
                                </label>
                                <select
                                    wire:model="warga_negara"
                                    style="width: 100%; padding: 10px 12px; border: 1px solid #e5e1d8; border-radius: 10px; font-size: 13px; color: #13332b; background-color: #ffffff; outline: none;"
                                >
                                    <option value="WNI">WNI</option>
                                    <option value="WNA">WNA</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- KARTU 2: ANGGOTA ROMBONGAN --}}
                    <div style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 24px;">
                        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: {{ empty($rombongan) ? '14px' : '16px' }};">
                            <div>
                                <h2 style="font-family: 'Lora', serif; font-size: 20px; font-weight: 600; color: #13332b; margin: 0 0 3px;">
                                    Anggota Rombongan
                                </h2>
                                <p style="font-size: 12px; color: #6c7c76; margin: 0;">
                                    Tambahkan anggota selain pengunjung utama.
                                </p>
                            </div>

                            <button
                                type="button"
                                wire:click="tambahAnggota"
                                style="display: inline-flex; align-items: center; gap: 6px; background-color: #ffffff; border: 1px solid #e5e1d8; border-radius: 10px; padding: 8px 14px; font-size: 12px; font-weight: 600; color: #13332b; cursor: pointer;"
                            >
                                <span>+</span>
                                <span>Tambah anggota</span>
                            </button>
                        </div>

                        @if(empty($rombongan))
                            <div style="background-color: #faf8f4; border: 1px dashed #dfd9ce; border-radius: 10px; padding: 14px 16px; font-size: 12px; color: #75857f;">
                                Belum ada anggota rombongan. Klik <strong style="color: #13332b;">+ Tambah anggota</strong> jika pemesan datang bersama rombongan.
                            </div>
                        @else
                            <div style="display: flex; flex-direction: column; gap: 12px;">
                                @foreach($rombongan as $index => $anggota)
                                    @php
                                        $hargaBaris = $summary['anggota_prices'][$index] ?? 0;
                                    @endphp
                                    <div
                                        wire:key="anggota-{{ $index }}"
                                        style="background-color: #f6f4ef; border: 1px solid #ebe7df; border-radius: 12px; padding: 14px;"
                                    >
                                        <div class="tu-anggota-grid" style="align-items: end;">
                                            <div>
                                                <label style="display: block; font-size: 10.5px; font-weight: 600; line-height: 1.3; color: #13332b; margin-bottom: 5px; white-space: nowrap;">
                                                    Nama anggota
                                                </label>
                                                <input
                                                    type="text"
                                                    wire:model="rombongan.{{ $index }}.nama"
                                                    placeholder="Nama lengkap"
                                                    style="width: 100%; height: 36px; box-sizing: border-box; padding: 0 10px; border: 1px solid #e5e1d8; border-radius: 8px; font-size: 12.5px; line-height: 1.2; color: #13332b; background-color: #ffffff; outline: none;"
                                                >
                                            </div>

                                            <div>
                                                <label style="display: block; font-size: 10.5px; font-weight: 600; line-height: 1.3; color: #13332b; margin-bottom: 5px; white-space: nowrap;">
                                                    Jenis kelamin
                                                </label>
                                                <select
                                                    wire:model="rombongan.{{ $index }}.jenis_kelamin"
                                                    style="width: 100%; height: 36px; box-sizing: border-box; padding: 0 26px 0 10px; border: 1px solid #e5e1d8; border-radius: 8px; font-size: 12.5px; line-height: 1.2; color: #13332b; background-color: #ffffff; outline: none;"
                                                >
                                                    <option value="Laki-laki">Laki-laki</option>
                                                    <option value="Perempuan">Perempuan</option>
                                                    <option value="Tidak Memberitahu">Tidak ingin memberitahu</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label style="display: block; font-size: 10.5px; font-weight: 600; line-height: 1.3; color: #13332b; margin-bottom: 5px; white-space: nowrap;">
                                                    Usia (tahun)
                                                </label>
                                                <input
                                                    type="number"
                                                    min="0"
                                                    max="120"
                                                    wire:model.live="rombongan.{{ $index }}.usia"
                                                    placeholder="25"
                                                    style="width: 100%; height: 36px; box-sizing: border-box; padding: 0 10px; border: 1px solid #e5e1d8; border-radius: 8px; font-size: 12.5px; line-height: 1.2; color: #13332b; background-color: #ffffff; outline: none;"
                                                >
                                            </div>

                                            <div>
                                                <label style="display: block; font-size: 10.5px; font-weight: 600; line-height: 1.3; color: #13332b; margin-bottom: 5px; white-space: nowrap;">
                                                    Agama
                                                </label>
                                                <select
                                                    wire:model="rombongan.{{ $index }}.agama"
                                                    style="width: 100%; height: 36px; box-sizing: border-box; padding: 0 26px 0 10px; border: 1px solid #e5e1d8; border-radius: 8px; font-size: 12.5px; line-height: 1.2; color: #13332b; background-color: #ffffff; outline: none;"
                                                >
                                                    <option value="Hindu">Hindu</option>
                                                    <option value="Islam">Islam</option>
                                                    <option value="Kristen">Kristen</option>
                                                    <option value="Katolik">Katolik</option>
                                                    <option value="Buddha">Buddha</option>
                                                    <option value="Konghucu">Konghucu</option>
                                                    <option value="Tidak Memberitahu">Tidak ingin memberitahu</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label style="display: block; font-size: 10.5px; font-weight: 600; line-height: 1.3; color: #13332b; margin-bottom: 5px; white-space: nowrap;">
                                                    Warga negara
                                                </label>
                                                <select
                                                    wire:model="rombongan.{{ $index }}.warga_negara"
                                                    style="width: 100%; height: 36px; box-sizing: border-box; padding: 0 26px 0 10px; border: 1px solid #e5e1d8; border-radius: 8px; font-size: 12.5px; line-height: 1.2; color: #13332b; background-color: #ffffff; outline: none;"
                                                >
                                                    <option value="WNI">WNI</option>
                                                    <option value="WNA">WNA</option>
                                                </select>
                                            </div>

                                            <div style="min-width: 78px;">
                                                <div style="font-size: 10.5px; font-weight: 600; line-height: 1.3; color: #13332b; margin-bottom: 5px; white-space: nowrap;">
                                                    Harga tiket
                                                </div>
                                                <div style="height: 36px; display: flex; align-items: center; font-size: 13px; font-weight: 600; color: #13332b; white-space: nowrap;">
                                                    Rp{{ number_format($hargaBaris, 0, ',', '.') }}
                                                </div>
                                            </div>

                                            <div>
                                                <button
                                                    type="button"
                                                    wire:click="hapusAnggota({{ $index }})"
                                                    title="Hapus anggota"
                                                    style="width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; border: none; border-radius: 8px; background-color: #e8e3d9; color: #5f6f69; font-size: 13px; cursor: pointer;"
                                                >
                                                    ✕
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- KOLOM KANAN: RINGKASAN PEMESANAN --}}
                <div class="ringkasan-sticky" style="background-color: #ffffff; border: 1px solid #ebe7df; border-radius: 14px; padding: 24px;">
                    <h2 style="font-family: 'Lora', serif; font-size: 20px; font-weight: 600; color: #13332b; margin: 0 0 16px;">
                        Ringkasan Pemesanan
                    </h2>

                    <div style="background-color: #f4f1ea; border-radius: 10px; padding: 12px 14px; margin-bottom: 18px;">
                        <div style="font-size: 11px; color: #75857f; margin-bottom: 3px;">Tanggal kunjungan</div>
                        <div style="font-size: 13px; font-weight: 700; color: #13332b;">{{ $summary['tanggal_label'] }}</div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 12px; font-size: 12.5px; padding-bottom: 16px; border-bottom: 1px solid #f0ede6;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #6c7c76;">Jumlah tiket</span>
                            <span style="font-weight: 700; color: #13332b;">{{ $summary['jumlah_tiket'] }} tiket</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <span style="color: #6c7c76;">Tiket dewasa</span>
                            <div style="text-align: right;">
                                <div style="color: #6c7c76; font-size: 12px;">
                                    {{ $summary['jumlah_dewasa'] }} × Rp{{ number_format($summary['harga_dewasa'], 0, ',', '.') }}
                                </div>
                                <div style="font-weight: 700; color: #13332b; margin-top: 2px;">
                                    Rp{{ number_format($summary['subtotal_dewasa'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <span style="color: #6c7c76;">Tiket anak</span>
                            <div style="text-align: right;">
                                <div style="color: #6c7c76; font-size: 12px;">
                                    {{ $summary['jumlah_anak'] }} × Rp0
                                </div>
                                <div style="font-weight: 700; color: #13332b; margin-top: 2px;">
                                    Rp0
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="padding-top: 16px;">
                        <div style="font-size: 12px; color: #6c7c76; margin-bottom: 4px;">Total bayar</div>
                        <div style="font-family: 'Lora', serif; font-size: 30px; font-weight: 700; color: #13332b; line-height: 1.15; margin-bottom: 14px;">
                            Rp{{ number_format($summary['total_bayar'], 0, ',', '.') }}
                        </div>

                        <div style="background-color: #eaf2ec; border-radius: 8px; padding: 9px 12px; font-size: 12px; font-weight: 600; color: #1f6e43; margin-bottom: 12px;">
                            {{ $summary['jumlah_tiket'] }} tiket · {{ $summary['jumlah_dewasa'] }} dewasa + {{ $summary['jumlah_anak'] }} anak
                        </div>

                        <div style="margin-bottom: 14px;">
                            <div style="font-size: 12px; font-weight: 600; color: #13332b; margin-bottom: 8px;">
                                Metode pembayaran <span style="color: #b42318;">*</span>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                                <button
                                    type="button"
                                    wire:click="$set('metode_pembayaran', 'cash')"
                                    style="padding: 10px 12px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; text-align: center; background-color: {{ $metode_pembayaran === 'cash' ? '#eaf2ec' : '#ffffff' }}; border: 1.5px solid {{ $metode_pembayaran === 'cash' ? '#13332b' : '#ebe7df' }}; color: {{ $metode_pembayaran === 'cash' ? '#13332b' : '#5f6f69' }};"
                                >
                                    Cash
                                </button>
                                <button
                                    type="button"
                                    wire:click="$set('metode_pembayaran', 'qris')"
                                    style="padding: 10px 12px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; text-align: center; background-color: {{ $metode_pembayaran === 'qris' ? '#eaf2ec' : '#ffffff' }}; border: 1.5px solid {{ $metode_pembayaran === 'qris' ? '#13332b' : '#ebe7df' }}; color: {{ $metode_pembayaran === 'qris' ? '#13332b' : '#5f6f69' }};"
                                >
                                    QRIS
                                </button>
                            </div>
                            @error('metode_pembayaran')
                                <div style="font-size: 11px; color: #b42318; margin-top: 6px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <p style="font-size: 11px; color: #75857f; line-height: 1.5; margin: 0 0 18px;">
                            Saat disimpan, seluruh pengunjung termasuk tiket gratis akan otomatis tercatat pada Data Tiket.
                        </p>

                        <button
                            type="button"
                            wire:click="simpanPemesanan"
                            style="width: 100%; display: inline-flex; justify-content: center; align-items: center; gap: 8px; background-color: #13332b; color: #ffffff; border: none; border-radius: 10px; padding: 12px 18px; font-size: 13px; font-weight: 600; cursor: pointer;"
                        >
                            <span wire:loading.remove wire:target="simpanPemesanan">Simpan &amp; Buat E-Tiket</span>
                            <span wire:loading wire:target="simpanPemesanan">Menyimpan pemesanan...</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
    @vite(['resources/js/pesan-tiket.js'])
    <style>
        .tu-wa-wrapper .iti { width: 100%; display: block; }
        .iti--container { z-index: 9999; }
    </style>
</x-filament-panels::page>