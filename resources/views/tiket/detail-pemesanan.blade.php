<div id="detail-pemesanan-container"
     data-harga-dewasa="{{ $hargaDewasa ?? 35000 }}"
     class="w-full min-h-screen bg-[#f7f5f0] pb-16">

    <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-0 pt-10 md:pt-14">
        <!-- JUDUL -->
        <div class="pb-[24px] flex flex-col gap-[8px]">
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
                <div class="w-full p-[27px] bg-[#ffffff] border border-[#dfe3db] rounded-[12px] flex flex-col gap-[22px]"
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

                    <!-- PERSETUJUAN -->
                    <p class="font-['Inter'] font-[400] text-[11px] text-[#748077] leading-[1.8] text-left">
                        Dengan melanjutkan, Anda menyetujui Syarat &amp; Ketentuan serta ketentuan kunjungan Tadah Uwuk.
                    </p>

                    <!-- PESAN STATUS PEMBAYARAN (GAGAL / PENDING / DITUTUP) -->
                    <div id="payment-status-alert" class="hidden rounded-[8px] px-4 py-3 font-['Inter'] text-[13px] leading-[1.5]"></div>

                    <!-- TOMBOL BAYAR SEKARANG (SUBMIT KE TiketController@store) -->
                    <button type="submit"
                            id="btn-bayar-sekarang"
                            class="w-full h-[50px] flex flex-row justify-center items-center gap-[12px] px-[21px] bg-[#1c3b2b] hover:bg-[#152e22] border border-[#1c3b2b] rounded-[8px] transition cursor-pointer">
                        <span id="btn-bayar-label" class="font-['Inter'] font-[600] text-[13px] text-[#ffffff]">
                            Bayar Sekarang
                        </span>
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