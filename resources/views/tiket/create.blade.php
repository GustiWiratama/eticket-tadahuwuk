@extends('layouts.app')

@section('title', 'Pemesanan Tiket - Wisata Tadah Uwuk')

@section('content')
@php
    $hargaDewasa = $hargaDewasa ?? 15000;
    $slots = $slots ?? [
        '08.00 – 09.00',
        '09.00 – 10.00',
        '10.00 – 11.00',
        '11.00 – 12.00',
        '13.00 – 14.00',
        '15.00 – 16.00',
        '17.00 – 18.00',
    ];
    $hargaDewasa = $hargaDewasa ?? 15000;
    $slots = $slots ?? ['08.00 – 09.00', '09.00 – 10.00', '10.00 – 11.00', '11.00 – 12.00'];
    $initialSlot = old('jam_kunjungan', '');
    $initialDate = old('tanggal_kunjungan', '');
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:wght@400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<div id="booking-app"
     data-harga-dewasa="{{ (int) $hargaDewasa }}"
     data-kuota-map='@json($kuotaMap ?? [])'
     data-old-nama="{{ e(old('nama_lengkap', '')) }}"
     data-old-kelamin="{{ e(old('jenis_kelamin', '')) }}"
     data-old-umur="{{ e(old('umur', '')) }}"
     data-old-whatsapp="{{ e(old('whatsapp', '')) }}"
     data-old-email="{{ e(old('email', '')) }}"
     data-old-agama="{{ e(old('agama', '')) }}"
     data-old-kewarganegaraan="{{ e(old('kewarganegaraan', '')) }}"
     class="min-h-screen bg-[#f7f5f0] font-['Inter'] text-[#243c30]">

    <form id="booking-form"
          method="POST"
          action="{{ route('tiket.store') }}"
          data-harga-dewasa="{{ $hargaDewasa ?? 15000 }}"
          autocomplete="off"
          novalidate>
        @csrf
        <input type="hidden" name="step" id="form-step-input" value="1">
        <input type="hidden" name="jam_kunjungan" id="jam_kunjungan" value="{{ $initialSlot }}">
        <input type="hidden" name="jumlah_dewasa" id="jumlah_dewasa" value="{{ old('jumlah_dewasa', old('jumlah_peserta', 1)) }}">
        <input type="hidden" name="jumlah_anak" id="jumlah_anak" value="{{ old('jumlah_anak', 0) }}">
        <input type="hidden" name="jumlah_tiket" id="jumlah_tiket" value="{{ old('jumlah_tiket', 1) }}">
        <input type="hidden" name="jumlah_peserta" id="jumlah_peserta" value="{{ old('jumlah_peserta', 1) }}">

        <!-- ===================================================================== -->
        <!-- TAHAP 1: DATA TIKET                                                   -->
        <!-- ===================================================================== -->
        <div id="step-1-content">

            <!-- HEADER JUDUL (Di dalam step-1-content agar hilang saat pindah ke Step 2) -->
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-0 pt-10 pb-6 md:pt-14 md:pb-8">
                <div class="max-w-[950px] flex flex-col gap-[8px]">
                    <h1 id="page-main-title" class="font-['Instrument_Serif'] font-[400] text-[42px] sm:text-[52px] text-[#1c3b2b] tracking-[-0.01em] leading-[1.05]">
                        Pemesanan Tiket
                    </h1>
                    <p id="page-main-desc" class="font-['Inter'] font-[400] text-[14px] text-[#748077] leading-[1.6]">
                        Awali perjalanan menuju ketenangan. Pilih waktu dan lengkapi data kunjungan Anda.
                    </p>
                </div>
            </div>

            <!-- KONTEN FORM STEP 1 -->
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-0 pb-14">
                <div class="flex flex-col lg:flex-row items-start justify-between gap-[24px]">

                    <!-- KOLOM KIRI: FORMULIR WAKTU, JUMLAH & DATA PENGUNJUNG -->
                    <div class="w-full lg:w-[692px] xl:w-[726px] shrink-0 flex flex-col gap-[20px]">

                        <!-- KARTU 1: WAKTU KUNJUNGAN -->
                        <div class="w-full flex flex-col gap-[20px] p-[27px] bg-[#ffffff] border border-[#dfe3db] rounded-[12px]"
                             style="box-shadow:0px 4px 20px 0px rgba(28,59,43,0.03)">
                            <div>
                                <h2 class="font-['Instrument_Serif'] font-[400] text-[28px] text-[#1c3b2b] leading-tight">
                                    Waktu Kunjungan
                                </h2>
                            </div>

                            <!-- TANGGAL KUNJUNGAN -->
                            <div class="flex flex-col gap-[9px]">
                                <label for="tanggal_kunjungan" class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b] cursor-pointer">
                                    Tanggal Kunjungan
                                </label>
                                <div id="tanggal-picker-wrapper" class="relative h-[46px] flex items-center bg-[#ffffff] border border-[#dfe3db] rounded-[8px] px-[13px] focus-within:border-[#1c3b2b] cursor-pointer">
                                    <input type="text"
                                           id="tanggal_display"
                                           readonly
                                           value=""
                                           placeholder="Pilih tanggal kunjungan"
                                           autocomplete="off"
                                           class="flex-1 min-w-0 bg-transparent font-['Inter'] font-[400] text-[13px] text-[#243c30] placeholder-[#748077]/60 focus:outline-none pointer-events-none">

                                    <input type="date"
                                           id="tanggal_kunjungan"
                                           name="tanggal_kunjungan"
                                           value="{{ $initialDate }}"
                                           min="{{ date('Y-m-d') }}"
                                           autocomplete="off"
                                           class="absolute inset-0 h-full w-full opacity-0 cursor-pointer [&::-webkit-calendar-picker-indicator]:absolute [&::-webkit-calendar-picker-indicator]:inset-0 [&::-webkit-calendar-picker-indicator]:h-full [&::-webkit-calendar-picker-indicator]:w-full [&::-webkit-calendar-picker-indicator]:cursor-pointer">

                                    <div class="w-[17px] shrink-0 h-[17px] pointer-events-none">
                                        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5.66667 1.41608V4.24964M11.3333 1.41608V4.24964M2.125 7.0832H14.875M5.66667 9.91676H5.67375M8.5 9.91676H8.50708M11.3333 9.91676H11.3404M5.66667 12.7503H5.67375M8.5 12.7503H8.50708M11.3333 12.7503H11.3404M3.54167 2.83286H13.4583C14.2407 2.83286 14.875 3.46717 14.875 4.24964V14.1671C14.875 14.9496 14.2407 15.5839 13.4583 15.5839H3.54167C2.75926 15.5839 2.125 14.9496 2.125 14.1671V4.24964C2.125 3.46717 2.75926 2.83286 3.54167 2.83286Z" stroke-width="1.6" stroke-linecap="round" stroke="#1C3B2B"/>
                                        </svg>
                                    </div>
                                </div>
                                <p id="error-tanggal" class="hidden text-xs text-red-600 font-medium"></p>
                            </div>

                            <!-- JAM KUNJUNGAN -->
                            <div class="flex flex-col gap-[9px]">
                                <div class="flex flex-row justify-between items-center">
                                    <span class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">Jam Kunjungan</span>
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Waktu setempat · WITA</span>
                                </div>

                                <!-- Container Horizontal Scroll -->
                                <div id="slots-container"
                                     class="flex flex-row gap-[10px] overflow-x-auto pb-2 pt-1 snap-x snap-mandatory scroll-smooth"
                                     style="scrollbar-width: thin; scrollbar-color: #dfe3db transparent;">
                                    @foreach ($slots as $slot)
                                        @php
                                            $isActive = ($initialSlot !== '' && $slot === $initialSlot);
                                        @endphp
                                        <button type="button"
                                                data-slot="{{ $slot }}"
                                                class="slot-btn shrink-0 snap-start min-w-[140px] h-[44px] px-4 flex flex-row justify-center items-center gap-[6px] rounded-[8px] border text-[12px] font-['Inter'] font-[500] transition-all duration-300 cursor-pointer opacity-0 translate-y-2 {{ $isActive ? 'is-active ring-2 ring-offset-1 ring-[#1c3b2b]' : '' }} bg-[#D3DDD3]/45 border-[#D3DDD3] text-[#1c3b2b]">
                                            <span class="check-icon w-[13px] shrink-0 h-[13px] {{ $isActive ? 'inline-flex' : 'hidden' }} items-center">
                                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M10.8328 3.25L4.87505 9.2079L2.16699 6.49976" stroke-width="1.8" stroke-linecap="round" stroke="currentColor"/>
                                                </svg>
                                            </span>
                                            <span>{{ $slot }}</span>
                                        </button>
                                    @endforeach
                                </div>

                                <p id="error-jam" class="hidden text-xs text-red-600 font-medium"></p>

                                <!-- Notifikasi Status Inline (Sepi / Sedang / Penuh) -->
                                <div id="slot-density-warning"
                                     class="hidden mt-1 flex items-center gap-2 rounded-[8px] border px-3.5 py-2.5 text-[12px] font-['Inter'] transition-all duration-300">
                                    <span id="slot-density-dot" class="h-2.5 w-2.5 shrink-0 rounded-full"></span>
                                    <span id="slot-density-message" class="leading-snug"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Pop-up (Toast) Status Kepadatan di Pojok Kanan Bawah -->
                        <div id="slot-density-popup"
                             class="hidden fixed bottom-5 right-5 z-50 max-w-sm flex items-start gap-3 rounded-[10px] border px-4 py-3 text-[12px] shadow-lg transition-all duration-300">
                            <span id="slot-popup-dot" class="h-2.5 w-2.5 shrink-0 rounded-full mt-1"></span>
                            <div class="flex flex-col gap-0.5">
                                <strong id="slot-popup-title" class="text-[13px]"></strong>
                                <span id="slot-popup-message" class="leading-relaxed"></span>
                            </div>
                            <button type="button"
                                    onclick="document.getElementById('slot-density-popup').classList.add('hidden')"
                                    class="ml-2 text-current opacity-60 hover:opacity-100 cursor-pointer"
                                    aria-label="Tutup">
                                ✕
                            </button>
                        </div>

                        <!-- KARTU JUMLAH KUNJUNGAN -->
                        <div class="w-full p-[28px] bg-[#ffffff] border border-[#dfe3db] rounded-[12px] flex flex-col gap-[16px]"
                             style="box-shadow:0px 4px 20px 0px rgba(28,59,43,0.03)">

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h2 class="font-['Instrument_Serif'] font-[400] text-[28px] text-[#1c3b2b] leading-tight">
                                    Jumlah Kunjungan
                                </h2>
                            </div>

                            <!-- DAFTAR KATEGORI TIKET -->
                            <div class="flex flex-col gap-[12px]">

                                <!-- BARIS 1: DEWASA (BERBAYAR) -->
                                <div class="w-full min-h-[66px] px-[23px] py-[14px] bg-[#ffffff] border-2 border-[#dfe3db] rounded-[10px] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:pr-8">
                                        <p class="font-['Instrument_Serif'] font-[400] text-[20px] text-[#243c30] leading-tight">
                                            Dewasa (Berbayar)
                                        </p>
                                        <p class="font-['Inter'] font-[400] text-[16px] text-[#243c30]">
                                            Rp.{{ number_format($hargaDewasa, 0, ',', '.') }}/ Tiket
                                        </p>
                                    </div>

                                    <!-- STEPPER DEWASA -->
                                    <div class="flex items-center justify-end gap-[14px] shrink-0">
                                        <button type="button"
                                                id="btn-minus-dewasa"
                                                data-target="dewasa"
                                                data-action="minus"
                                                aria-label="Kurangi tiket dewasa"
                                                class="btn-qty w-[27px] h-[27px] flex items-center justify-center text-[#1c3b2b] hover:opacity-75 transition cursor-pointer">
                                            <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M13.5 1.6875C6.97676 1.6875 1.6875 6.97676 1.6875 13.5C1.6875 20.0232 6.97676 25.3125 13.5 25.3125C20.0232 25.3125 25.3125 20.0232 25.3125 13.5C25.3125 6.97676 20.0232 1.6875 13.5 1.6875ZM13.5 23.3086C8.08418 23.3086 3.69141 18.9158 3.69141 13.5C3.69141 8.08418 8.08418 3.69141 13.5 3.69141C18.9158 3.69141 23.3086 8.08418 23.3086 13.5C23.3086 18.9158 18.9158 23.3086 13.5 23.3086Z" fill="currentColor"/>
                                                <path d="M18.3516 12.6562H8.64844C8.53242 12.6562 8.4375 12.7512 8.4375 12.8672V14.1328C8.4375 14.2488 8.53242 14.3438 8.64844 14.3438H18.3516C18.4676 14.3438 18.5625 14.2488 18.5625 14.1328V12.8672C18.5625 12.7512 18.4676 12.6562 18.3516 12.6562Z" fill="currentColor"/>
                                            </svg>
                                        </button>

                                        <span id="count-dewasa" class="min-w-[20px] text-center font-['Inter'] font-[700] text-[16px] text-[#243c30]">
                                            1
                                        </span>

                                        <button type="button"
                                                id="btn-plus-dewasa"
                                                data-target="dewasa"
                                                data-action="plus"
                                                aria-label="Tambah tiket dewasa"
                                                class="btn-qty w-[27px] h-[27px] flex items-center justify-center text-[#1c3b2b] hover:opacity-75 transition cursor-pointer">
                                            <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M13.5 1.6875C6.97676 1.6875 1.6875 6.97676 1.6875 13.5C1.6875 20.0232 6.97676 25.3125 13.5 25.3125C20.0232 25.3125 25.3125 20.0232 25.3125 13.5C25.3125 6.97676 20.0232 1.6875 13.5 1.6875ZM13.5 23.3086C8.08418 23.3086 3.69141 18.9158 3.69141 13.5C3.69141 8.08418 8.08418 3.69141 13.5 3.69141C18.9158 3.69141 23.3086 8.08418 23.3086 13.5C23.3086 18.9158 18.9158 23.3086 13.5 23.3086Z" fill="currentColor"/>
                                                <path d="M18.3516 12.6562H14.3438V8.64844C14.3438 8.53242 14.2488 8.4375 14.1328 8.4375H12.8672C12.7512 8.4375 12.6562 8.53242 12.6562 8.64844V12.6562H8.64844C8.53242 12.6562 8.4375 12.7512 8.4375 12.8672V14.1328C8.4375 14.2488 8.53242 14.3438 8.64844 14.3438H12.6562V18.3516C12.6562 18.4676 12.7512 18.5625 12.8672 18.5625H14.1328C14.2488 18.5625 14.3438 18.4676 14.3438 18.3516V14.3438H18.3516C18.4676 14.3438 18.5625 14.2488 18.5625 14.1328V12.8672C18.5625 12.7512 18.4676 12.6562 18.3516 12.6562Z" fill="currentColor"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- BARIS 2: ANAK - ANAK (GRATIS) -->
                                <div class="w-full min-h-[66px] px-[23px] py-[14px] bg-[#ffffff] border-2 border-[#dfe3db] rounded-[10px] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:pr-8">
                                        <p class="font-['Instrument_Serif'] font-[400] text-[20px] text-[#243c30] leading-tight">
                                            Anak - Anak (Gratis)
                                        </p>
                                        <p class="font-['Inter'] font-[400] text-[16px] text-[#243c30]">
                                            Rp. 0.000/ Tiket
                                        </p>
                                    </div>

                                    <!-- STEPPER ANAK-ANAK -->
                                    <div class="flex items-center justify-end gap-[14px] shrink-0">
                                        <button type="button"
                                                id="btn-minus-anak"
                                                data-target="anak"
                                                data-action="minus"
                                                aria-label="Kurangi tiket anak-anak"
                                                class="btn-qty w-[27px] h-[27px] flex items-center justify-center text-[#1c3b2b] hover:opacity-75 transition cursor-pointer">
                                            <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M13.5 1.6875C6.97676 1.6875 1.6875 6.97676 1.6875 13.5C1.6875 20.0232 6.97676 25.3125 13.5 25.3125C20.0232 25.3125 25.3125 20.0232 25.3125 13.5C25.3125 6.97676 20.0232 1.6875 13.5 1.6875ZM13.5 23.3086C8.08418 23.3086 3.69141 18.9158 3.69141 13.5C3.69141 8.08418 8.08418 3.69141 13.5 3.69141C18.9158 3.69141 23.3086 8.08418 23.3086 13.5C23.3086 18.9158 18.9158 23.3086 13.5 23.3086Z" fill="currentColor"/>
                                                <path d="M18.3516 12.6562H8.64844C8.53242 12.6562 8.4375 12.7512 8.4375 12.8672V14.1328C8.4375 14.2488 8.53242 14.3438 8.64844 14.3438H18.3516C18.4676 14.3438 18.5625 14.2488 18.5625 14.1328V12.8672C18.5625 12.7512 18.4676 12.6562 18.3516 12.6562Z" fill="currentColor"/>
                                            </svg>
                                        </button>

                                        <span id="count-anak" class="min-w-[20px] text-center font-['Inter'] font-[700] text-[16px] text-[#243c30]">
                                            0
                                        </span>

                                        <button type="button"
                                                id="btn-plus-anak"
                                                data-target="anak"
                                                data-action="plus"
                                                aria-label="Tambah tiket anak-anak"
                                                class="btn-qty w-[27px] h-[27px] flex items-center justify-center text-[#1c3b2b] hover:opacity-75 transition cursor-pointer">
                                            <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M13.5 1.6875C6.97676 1.6875 1.6875 6.97676 1.6875 13.5C1.6875 20.0232 6.97676 25.3125 13.5 25.3125C20.0232 25.3125 25.3125 20.0232 25.3125 13.5C25.3125 6.97676 20.0232 1.6875 13.5 1.6875ZM13.5 23.3086C8.08418 23.3086 3.69141 18.9158 3.69141 13.5C3.69141 8.08418 8.08418 3.69141 13.5 3.69141C18.9158 3.69141 23.3086 8.08418 23.3086 13.5C23.3086 18.9158 18.9158 23.3086 13.5 23.3086Z" fill="currentColor"/>
                                                <path d="M18.3516 12.6562H14.3438V8.64844C14.3438 8.53242 14.2488 8.4375 14.1328 8.4375H12.8672C12.7512 8.4375 12.6562 8.53242 12.6562 8.64844V12.6562H8.64844C8.53242 12.6562 8.4375 12.7512 8.4375 12.8672V14.1328C8.4375 14.2488 8.53242 14.3438 8.64844 14.3438H12.6562V18.3516C12.6562 18.4676 12.7512 18.5625 12.8672 18.5625H14.1328C14.2488 18.5625 14.3438 18.4676 14.3438 18.3516V14.3438H18.3516C18.4676 14.3438 18.5625 14.2488 18.5625 14.1328V12.8672C18.5625 12.7512 18.4676 12.6562 18.3516 12.6562Z" fill="currentColor"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                            </div>

                            <!-- BANNER WARNING KUNING ANAK < 5 TAHUN -->
                            <div class="min-h-[46px] py-2.5 px-[13px] bg-[rgba(217,185,110,0.18)] border border-[#d9b96e] rounded-[8px] flex flex-row items-center gap-[12px]">
                                <div class="w-[16px] shrink-0 h-[16px] flex items-center justify-center text-[#9a6700]">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0.666626 13.9999H15.3333L7.99996 1.33325L0.666626 13.9999ZM8.66663 11.9999H7.33329V10.6666H8.66663V11.9999ZM8.66663 9.33325H7.33329V6.66659H8.66663V9.33325Z" fill="currentColor"/>
                                    </svg>
                                </div>
                                <p class="flex-1 min-w-0 font-['Inter'] font-[400] text-[10px] sm:text-[11px] text-[#243c30]/65 leading-snug">
                                    Anak di bawah usia 5 tahun gratis biaya tiket, tetap didaftarkan pada form tiket agar nama anak tercatat saat prosesi di area tirta suci.
                                </p>
                            </div>

                            <p id="error-tiket" class="hidden text-xs text-red-600 font-medium"></p>
                        </div>

                        <!-- WADAH KARTU DATA PEMESAN (TIKET 1) & KARTU PENGUNJUNG SELANJUTNYA -->
                        <div id="all-ticket-forms" class="flex flex-col gap-[20px]"></div>

                    </div>

                    <!-- KOLOM KANAN (STICKY IKUT SCROLL): DESTINASI & RINGKASAN PEMESANAN -->
                    <div class="w-full lg:w-[460px] xl:w-[484px] shrink-0 flex flex-col gap-[20px] lg:sticky lg:top-6">

                        <!-- KARTU 1: DESTINASI PILIHAN -->
                        <div class="w-full flex flex-col bg-[#1c3b2b] rounded-[10px] overflow-hidden">
                            <img src="{{ asset('images/prosesi-penyucian-diri-dengan-air-suci.jpg') }}"
                                 data-fallback="{{ asset('images/panduan-penglukatan.jpg') }}"
                                 onerror="this.onerror=null; this.src=this.dataset.fallback;"
                                 alt="Prosesi penyucian diri dengan air suci"
                                 class="w-full h-[380px] sm:h-[464px] object-cover"/>

                            <div class="flex flex-col gap-[8px] p-[24px]">
                                <span class="font-['Inter'] font-[400] text-[8px] text-[#d3ddd3] tracking-[1.7px] uppercase">
                                    AIR SUCI · ALAM · TRADISI
                                </span>
                                <p class="font-['Instrument_Serif'] font-[400] text-[28px] text-[#f7f5f0] leading-tight">
                                    Penglukatan Tadah Uwuk
                                </p>
                                <span class="font-['Inter'] font-[400] text-[11px] text-[#d3ddd3]">
                                    Klungkung, Bali · Indonesia
                                </span>
                            </div>
                        </div>

                        <!-- KARTU 2: RINGKASAN PEMESANAN DAN BIAYA -->
                        <div class="w-full flex flex-col gap-[18px] p-[28px] bg-[#ffffff] border border-[#dfe3db] rounded-[12px]"
                             style="box-shadow:0px 4px 20px 0px rgba(28,59,43,0.03)">
                            <div>
                                <h2 class="font-['Instrument_Serif'] font-[400] text-[28px] text-[#1c3b2b] leading-tight">
                                    Ringkasan Pemesanan dan Biaya
                                </h2>
                            </div>

                            <!-- TANGGAL KUNJUNGAN -->
                            <div class="flex flex-col gap-[6px]">
                                <span class="font-['Inter'] font-[700] text-[14px] text-[#1c3b2b]">
                                    Tanggal Kunjungan
                                </span>
                                <p id="side-summary-date" class="font-['Inter'] font-[400] text-[13px] text-[#243c30]">
                                    -
                                </p>
                            </div>

                            <!-- JAM KUNJUNGAN -->
                            <div class="flex flex-col gap-[6px]">
                                <span class="font-['Inter'] font-[700] text-[14px] text-[#1c3b2b]">
                                    Jam Kunjungan
                                </span>
                                <span id="side-summary-slot" class="font-['Inter'] font-[400] text-[12px] text-[#243c30]">
                                    -
                                </span>
                            </div>

                            <!-- GARIS PEMISAH 1 -->
                            <div class="w-full h-[1px] bg-[#748077]/60"></div>

                            <!-- RINCIAN TIKET & HARGA -->
                            <div class="flex flex-col gap-[12px]">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-['Inter'] font-[700] text-[14px] text-[#1c3b2b]">
                                        Jumlah Tiket
                                    </span>
                                    <span id="side-summary-tiket-count" class="font-['Inter'] font-[700] text-[14px] text-[#1c3b2b]">
                                        1
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-['Inter'] font-[500] text-[14px] text-[#1c3b2b]">
                                        Dewasa
                                    </span>
                                    <span id="side-summary-dewasa" class="font-['Inter'] font-[500] text-[14px] text-[#1c3b2b]">
                                        1 x Rp.{{ number_format($hargaDewasa, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-['Inter'] font-[500] text-[14px] text-[#1c3b2b]">
                                        Anak - Anak
                                    </span>
                                    <span id="side-summary-anak" class="font-['Inter'] font-[500] text-[14px] text-[#1c3b2b]">
                                        0 x Gratis
                                    </span>
                                </div>
                            </div>

                            <!-- GARIS PEMISAH 2 -->
                            <div class="w-full h-[1px] bg-[#748077]/60"></div>

                            <!-- TOTAL PEMBAYARAN -->
                            <div class="w-full h-[48px] px-[16px] bg-[#173b31] border border-[#dfe3db] rounded-[8px] flex items-center justify-between gap-2">
                                <span class="font-['Inter'] font-[700] text-[12px] text-[#ffffff]">
                                    Total Pembayaran
                                </span>
                                <span id="side-summary-total" class="font-['Inter'] font-[700] text-[12px] text-[#ffffff]">
                                    Rp. {{ number_format($hargaDewasa, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- BILAH LANJUT PEMESANAN BAWAH (Penuh kiri-kanan, diam di bawah, ikut hilang di Step 2) -->
            <footer data-name="Lanjut pemesanan" class="w-full min-h-[108px] bg-[#ffffff] border-t border-[#dfe3db] flex items-center">
                <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 lg:px-0 py-[28px] flex justify-end">
                    <button type="button"
                            id="btn-lanjut-step-1"
                            data-name="Tombol tindakan"
                            class="w-full sm:w-[246px] h-[50px] flex flex-row justify-center items-center gap-[10px] bg-[#1c3b2b] hover:bg-[#152e22] border border-[#1c3b2b] rounded-[6px] transition cursor-pointer">
                        <span data-name="Label" class="whitespace-nowrap font-['Inter'] font-[500] text-[13px] text-[#ffffff]">Lanjut</span>
                        <div data-name="Lanjut" class="w-[18px] shrink-0 h-[18px] [&>svg]:block">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 4.5C6 4.36072 6.03879 4.22418 6.11201 4.1057C6.18524 3.98722 6.29001 3.89147 6.41459 3.82918C6.53917 3.76689 6.67863 3.74052 6.81735 3.75303C6.95608 3.76554 7.08857 3.81643 7.2 3.9L13.2 8.4C13.2931 8.46986 13.3687 8.56045 13.4208 8.66459C13.4729 8.76873 13.5 8.88357 13.5 9C13.5 9.11643 13.4729 9.23127 13.4208 9.33541C13.3687 9.43955 13.2931 9.53014 13.2 9.6L7.2 14.1C7.08857 14.1836 6.95608 14.2345 6.81735 14.247C6.67863 14.2595 6.53917 14.2331 6.41459 14.1708C6.29001 14.1085 6.18524 14.0128 6.11201 13.8943C6.03879 13.7758 6 13.6393 6 13.5V4.5Z" fill="white"/>
                            </svg>
                        </div>
                    </button>
                </div>
            </footer>
        </div>

        <!-- ===================================================================== -->
        <!-- TAHAP 2 (SETELAH KLIK LANJUT): FILE TERPISAH tiket/detail-pemesanan   -->
        <!-- ===================================================================== -->
        <div id="step-2-content" class="hidden">
            @include('tiket.detail-pemesanan')
        </div>

    </form>
</div>

@vite(['resources/js/create.js', 'resources/js/detail-pemesanan.js'])
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

@endsection