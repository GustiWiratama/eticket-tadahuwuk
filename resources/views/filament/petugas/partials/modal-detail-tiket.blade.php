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