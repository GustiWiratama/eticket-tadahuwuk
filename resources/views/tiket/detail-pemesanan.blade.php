<div id="detail-pemesanan-container"
     data-harga-dewasa="{{ $hargaDewasa ?? 35000 }}"
     class="w-full min-h-screen bg-[#f7f5f0] pb-16">

    <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-0 pt-[24px]">
        <!-- TOMBOL KEMBALI UBAH DATA -->
        <div class="mb-4">
            <button type="button"
                id="btn-back-step-2"
                class="inline-flex items-center gap-2 font-['Inter'] font-[500] text-[13px] text-[#1c3b2b] hover:opacity-75 transition cursor-pointer">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 12L6 8L10 4" stroke="#1C3B2B" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Kembali ubah data kunjungan</span>
            </button>
        </div>

        <!-- JUDUL DAN PROGRES -->
        <div class="pt-[10px] pb-[32px] flex flex-col gap-[8px]">
            <h1 class="font-['Instrument_Serif'] font-[400] text-[42px] sm:text-[52px] text-[#1c3b2b] tracking-[-0.01em] leading-[1.05] text-left">
                Detail Pemesanan Tiket
            </h1>
            <p class="font-['Inter'] font-[400] text-[14px] text-[#748077] leading-[1.6] text-left">
                Satu langkah lebih dekat menuju hening. Pastikan seluruh detail kunjungan sudah sesuai.
            </p>
        </div>

        <!-- KONTEN UTAMA: KOLOM KIRI & KOLOM KANAN -->
        <div class="flex flex-col lg:flex-row items-start justify-between gap-[24px]">

            <!-- KOLOM KIRI: RINGKASAN PENGUNJUNG & RINCIAN PEMBAYARAN -->
            <div class="w-full lg:w-[746px] shrink-0 flex flex-col gap-[20px]">

                <!-- WADAH KARTU PENGUNJUNG DINAMIS (DI-RENDER OLEH detail-pemesanan.js) -->
                <div id="detail-visitor-cards" class="flex flex-col gap-[20px]"></div>

                <!-- KARTU PEMBAYARAN PESANAN -->
                <div class="w-full p-[27px] bg-[#ffffff] border-[1px] border-[#dfe3db] rounded-[12px] flex flex-col gap-[22px]"
                     style="box-shadow:0px 4px 20px 0px rgba(28,59,43,0.03)">

                    <!-- RINCIAN HARGA -->
                    <div class="flex flex-col gap-[18px]">
                        <span class="font-['Instrument_Serif'] font-[400] text-[28px] text-[#1c3b2b] leading-none text-left">
                            Rincian Pembayaran
                        </span>

                        <div class="flex flex-row justify-between items-center">
                            <span class="font-['Inter'] font-[400] text-[13px] text-[#748077]">
                                Total Tiket
                            </span>
                            <span id="detail-total-tiket" class="font-['Inter'] font-[400] text-[13px] text-[#1c3b2b]">
                                0
                            </span>
                        </div>

                        <div class="flex flex-row justify-between items-center">
                            <span class="font-['Inter'] font-[400] text-[13px] text-[#748077]">
                                Subtotal
                            </span>
                            <span id="detail-subtotal" class="font-['Inter'] font-[400] text-[13px] text-[#1c3b2b]">
                                Rp0
                            </span>
                        </div>

                        <div class="w-full h-[1px] bg-[#dfe3db]"></div>

                        <div class="flex flex-row justify-between items-center">
                            <span class="font-['Inter'] font-[600] text-[14px] text-[#1c3b2b]">
                                Total Pembayaran
                            </span>
                            <span id="detail-total-pembayaran" class="font-['Inter'] font-[700] text-[28px] sm:text-[32px] text-[#1c3b2b] leading-none">
                                Rp0
                            </span>
                        </div>
                    </div>

                    <!-- METODE TERPILIH -->
                    <input type="hidden" name="metode_pembayaran" value="qris_midtrans">
                    <div class="w-full min-h-[66px] flex flex-row justify-start items-center gap-[12px] p-[16px] bg-[#eef2eb] rounded-[8px]">
                        <div class="w-[24px] shrink-0 h-[24px] flex items-center justify-center">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 7V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H7M17 3H19C19.5304 3 20.0391 3.21071 20.4142 3.58579C20.7893 3.96086 21 4.46957 21 5V7M21 17V19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H17M7 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V17M7 12H17" stroke-width="1.6" stroke-linecap="round" stroke="#1C3B2B"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0 flex flex-col justify-start items-start gap-[5px]">
                            <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Metode pembayaran</span>
                            <span class="font-['Inter'] font-[600] text-[13px] text-[#1c3b2b]">QRIS via Midtrans</span>
                        </div>
                        <div class="w-[18px] shrink-0 h-[18px] flex items-center justify-center">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_29_4690)">
                                    <path d="M6.74993 8.99999L8.25005 10.5001L11.2503 7.49987M16.5007 8.99999C16.5007 13.1425 13.1426 16.5006 9.00011 16.5006C4.85764 16.5006 1.49951 13.1425 1.49951 8.99999C1.49951 4.85752 4.85764 1.49939 9.00011 1.49939C13.1426 1.49939 16.5007 4.85752 16.5007 8.99999Z" stroke-width="1.6" stroke-linecap="round" stroke="#1C3B2B"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_29_4690">
                                        <rect width="18" height="18" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </div>
                    </div>

                <!-- PERSETUJUAN -->
                <p class="font-['Inter'] font-[400] text-[11px] text-[#748077] leading-[1.8] text-left">
                    Dengan melanjutkan, Anda menyetujui Syarat &amp; Ketentuan serta ketentuan kunjungan Tadah Uwuk.
                </p>

                <!-- PESAN STATUS PEMBAYARAN (GAGAL / PENDING / DITUTUP) -->
                <div id="payment-status-alert" class="hidden rounded-[8px] px-4 py-3 font-['Inter'] text-[13px] leading-[1.5]"></div>

                <!-- TOMBOL BAYAR SEKARANG (SUBMIT KE TiketController@store) -->
                <button type="submit"
                    id="btn-bayar-sekarang"
                    class="w-full h-[50px] flex flex-row justify-center items-center gap-[12px] px-[21px] bg-[#1c3b2b] hover:bg-[#152e22] border-[1px] border-[#1c3b2b] rounded-[8px] transition cursor-pointer">
                    <span id="btn-bayar-label" class="font-['Inter'] font-[600] text-[13px] text-[#ffffff]">
                        Bayar Sekarang
                    </span>
                    ...
                </button>
                </div>

            </div>

            <!-- KOLOM KANAN: IKHTISAR KUNJUNGAN / DESTINASI PILIHAN -->
            <div class="w-full lg:w-[440px] shrink-0 flex flex-col gap-[20px] lg:sticky lg:top-6">
                <div class="w-full flex flex-col justify-start items-start bg-[#1c3b2b] rounded-[10px] overflow-hidden">
                    <img class="w-full h-[380px] sm:h-[464px] object-cover"
                            src="{{ asset('images/prosesi-penyucian-diri-dengan-air-suci.jpg') }}"
                            data-fallback="{{ asset('images/panduan-penglukatan.jpg') }}"
                            onerror="this.onerror=null; this.src=this.dataset.fallback;"
                            alt="Prosesi penyucian diri dengan air suci"/>
                    <div class="w-full flex flex-col justify-start items-start gap-[8px] p-[24px]">
                        <span class="font-['Inter'] font-[400] text-[8px] text-[#d3ddd3] tracking-[1.7px] uppercase text-left">
                            AIR SUCI · ALAM · TRADISI
                        </span>
                        <p class="font-['Instrument_Serif'] font-[400] text-[28px] text-[#f7f5f0] leading-tight text-left">
                            Penglukatan Tadah Uwuk
                        </p>
                        <span class="font-['Inter'] font-[400] text-[11px] text-[#d3ddd3] text-left">
                            Klungkung, Bali · Indonesia
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>