@extends('layouts.app')

@section('title', 'Pemesanan Tiket - Wisata Tadah Uwuk')

@section('content')
@php
    $hargaDewasa = $hargaDewasa ?? 35000;
@endphp
<div id="booking-app"
     data-harga-dewasa="{{ (int) $hargaDewasa }}"
     data-old-nama="{{ e(old('nama_lengkap', $savedData['nama_lengkap'] ?? '')) }}"
     data-old-kelamin="{{ e(old('jenis_kelamin', $savedData['jenis_kelamin'] ?? '')) }}"
     data-old-umur="{{ e(old('umur', $savedData['umur'] ?? '')) }}"
     data-old-whatsapp="{{ e(old('whatsapp', $savedData['whatsapp'] ?? '')) }}"
     data-old-email="{{ e(old('email', $savedData['email'] ?? '')) }}"
     class="min-h-screen bg-[#DFE3DB] py-8 md:py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- HEADER HALAMAN -->
        <div class="mb-8 md:mb-10">
            <h1 class="font-display text-3xl font-bold tracking-tight text-[#1C3B2B] sm:text-4xl lg:text-5xl">
                Pemesanan Tiket
            </h1>
            <p class="mt-2 text-sm text-[#748077] sm:text-base max-w-2xl">
                Awali perjalanan menuju ketenangan. Pilih waktu kunjungan, tentukan jumlah dewasa dan anak, lalu lengkapi data setiap tiket.
            </p>

            <!-- INDIKATOR TAHAPAN (STEPPER) -->
            <div class="mt-6 flex items-center gap-2 sm:gap-4 text-xs sm:text-sm font-medium">
                <div id="step-badge-1" class="flex items-center gap-2 text-[#1C3B2B] font-semibold">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#1C3B2B] text-white text-xs">1</span>
                    <span>Waktu, Jumlah &amp; Data Tiket</span>
                </div>
                <span class="text-[#748077]/60">―</span>
                <div id="step-badge-2" class="flex items-center gap-2 text-[#748077]">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-[#748077] border border-[#748077]/40 text-xs">2</span>
                    <span>Ringkasan Kunjungan</span>
                </div>
                <span class="text-[#748077]/60">―</span>
                <div id="step-badge-3" class="flex items-center gap-2 text-[#748077]">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-[#748077] border border-[#748077]/40 text-xs">3</span>
                    <span>Penerbitan Tiket</span>
                </div>
            </div>
        </div>

        <!-- FORM UTAMA -->
        <form id="booking-form" method="POST" action="{{ route('tiket.store') }}" novalidate>
            @csrf
            <input type="hidden" name="step" id="form-step-input" value="1">
            <input type="hidden" name="jam_kunjungan" id="jam_kunjungan" value="{{ old('jam_kunjungan', $defaultSlot) }}">
            <input type="hidden" name="jumlah_dewasa" id="jumlah_dewasa" value="{{ old('jumlah_dewasa', old('jumlah_peserta', 1)) }}">
            <input type="hidden" name="jumlah_anak" id="jumlah_anak" value="{{ old('jumlah_anak', 0) }}">
            <input type="hidden" name="jumlah_tiket" id="jumlah_tiket" value="{{ old('jumlah_tiket', 1) }}">
            <input type="hidden" name="jumlah_peserta" id="jumlah_peserta" value="{{ old('jumlah_peserta', 1) }}">

            <!-- TAHAP 1: FULL WIDTH TANPA FOTO SAMPING -->
            <div id="step-1-content" class="space-y-6">

                <!-- KARTU 1: WAKTU KUNJUNGAN -->
                <div class="rounded-2xl bg-[#FFFFFF] p-6 sm:p-8 shadow-sm border border-[#748077]/20">
                    <h2 class="font-display text-xl sm:text-2xl font-bold text-[#1C3B2B]">
                        1. Waktu Kunjungan
                    </h2>

                    <!-- INPUT TANGGAL KUNJUNGAN -->
                    <div class="mt-6">
                        <label for="tanggal_display" class="block text-xs font-semibold uppercase tracking-wider text-[#1C3B2B]">
                            Tanggal Kunjungan
                        </label>
                        <div class="relative mt-2">
                            <input type="text"
                                id="tanggal_display"
                                readonly
                                value="Kamis, 12 November 2026"
                                placeholder="Pilih tanggal kunjungan"
                                class="w-full cursor-pointer rounded-xl border border-[#748077]/40 bg-[#FFFFFF] px-4 py-3 text-sm sm:text-base font-medium text-[#1C3B2B] shadow-inner transition focus:border-[#1C3B2B] focus:outline-none focus:ring-1 focus:ring-[#1C3B2B]">

                            <input type="date"
                                id="tanggal_kunjungan"
                                name="tanggal_kunjungan"
                                value="{{ old('tanggal_kunjungan', $defaultDate) }}"
                                min="{{ date('Y-m-d') }}"
                                class="absolute inset-0 h-full w-full opacity-0 cursor-pointer">

                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-[#748077]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                        <p id="error-tanggal" class="mt-1.5 hidden text-xs text-red-600 font-medium"></p>
                    </div>

                    <!-- PILIHAN SLOT JAM KUNJUNGAN -->
                    <div class="mt-6">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#1C3B2B]">
                                Jam Kunjungan
                            </label>
                            <span class="flex items-center gap-1 text-xs text-[#748077]">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Waktu setempat · WITA
                            </span>
                        </div>

                        <div class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-3" id="slots-container">
                            @foreach ($slots as $slot)
                                @php
                                    $isActive = ($slot === old('jam_kunjungan', $defaultSlot));
                                @endphp
                                <button type="button"
                                    data-slot="{{ $slot }}"
                                    class="slot-btn group relative flex items-center justify-center gap-1.5 rounded-xl border py-3 px-2 text-xs sm:text-sm font-medium transition duration-150 {{ $isActive ? 'bg-[#1C3B2B] text-white border-[#1C3B2B] shadow-sm' : 'bg-[#FFFFFF] text-[#1C3B2B] border-[#748077]/30 hover:border-[#1C3B2B]' }}">
                                    <span class="check-icon {{ $isActive ? 'inline-block' : 'hidden' }} text-xs">✓</span>
                                    <span class="slot-text">{{ $slot }}</span>
                                </button>
                            @endforeach
                        </div>
                        <p id="error-jam" class="mt-1.5 hidden text-xs text-red-600 font-medium"></p>
                    </div>
                </div>

                <!-- KARTU 2: JUMLAH DEWASA & ANAK (< 5 TAHUN GRATIS) -->
                <div class="rounded-2xl bg-[#FFFFFF] p-6 sm:p-8 shadow-sm border border-[#748077]/20">
                    <h2 class="font-display text-xl sm:text-2xl font-bold text-[#1C3B2B]">
                        2. Jumlah Pengunjung &amp; Tiket
                    </h2>
                    <p class="mt-1 text-xs sm:text-sm text-[#748077]">
                        Tarif dewasa <strong class="text-[#1C3B2B]">Rp {{ number_format($hargaDewasa, 0, ',', '.') }}</strong> per tiket · Anak usia kurang dari 5 tahun <strong class="text-emerald-700">Gratis</strong>. Total tiket terbit mengikuti jumlah dewasa + anak.
                    </p>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <!-- JUMLAH DEWASA (BERBAYAR) -->
                        <div class="rounded-xl border border-[#748077]/20 bg-[#DFE3DB]/20 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-bold text-[#1C3B2B]">Dewasa (Tiket Berbayar)</p>
                                    <p class="text-xs text-[#748077]">Rp {{ number_format($hargaDewasa, 0, ',', '.') }} / tiket</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" id="btn-minus-dewasa" class="flex h-8 w-8 items-center justify-center rounded-lg bg-white border border-[#748077]/30 text-base font-bold text-[#1C3B2B] shadow-sm hover:bg-[#DFE3DB]/40 cursor-pointer">−</button>
                                    <span id="display-jumlah-dewasa" class="w-7 text-center font-bold text-[#1C3B2B]">1</span>
                                    <button type="button" id="btn-plus-dewasa" class="flex h-8 w-8 items-center justify-center rounded-lg bg-white border border-[#748077]/30 text-base font-bold text-[#1C3B2B] shadow-sm hover:bg-[#DFE3DB]/40 cursor-pointer">+</button>
                                </div>
                            </div>
                        </div>

                        <!-- JUMLAH ANAK < 5 TAHUN (GRATIS) -->
                        <div class="rounded-xl border border-[#748077]/20 bg-[#DFE3DB]/20 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-bold text-[#1C3B2B]">Anak Usia &lt; 5 Tahun</p>
                                    <p class="text-xs font-semibold text-emerald-700">Gratis (Rp 0)</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" id="btn-minus-anak" class="flex h-8 w-8 items-center justify-center rounded-lg bg-white border border-[#748077]/30 text-base font-bold text-[#1C3B2B] shadow-sm hover:bg-[#DFE3DB]/40 cursor-pointer">−</button>
                                    <span id="display-jumlah-anak" class="w-7 text-center font-bold text-[#1C3B2B]">0</span>
                                    <button type="button" id="btn-plus-anak" class="flex h-8 w-8 items-center justify-center rounded-lg bg-white border border-[#748077]/30 text-base font-bold text-[#1C3B2B] shadow-sm hover:bg-[#DFE3DB]/40 cursor-pointer">+</button>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- NOTIFIKASI AKUMULASI TOTAL TIKET -->
                    <div class="mt-4 rounded-xl bg-[#1C3B2B]/5 border border-[#1C3B2B]/15 px-4 py-3 flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm">
                        <span class="text-[#1C3B2B]">
                            Total Tiket Diterbitkan: <strong id="total-tiket-badge">1 Tiket</strong>
                            <span id="rincian-tiket-badge" class="text-[#748077]">(1 Dewasa · 0 Anak Gratis)</span>
                        </span>
                        <span id="form-count-badge" class="font-semibold text-[#1C3B2B]">1 Form Data Pengunjung</span>
                    </div>

                    <p id="error-tiket" class="mt-2 hidden text-xs text-red-600 font-medium"></p>

                    <div class="mt-4 rounded-xl bg-amber-50 border border-amber-200/80 p-3.5 flex items-start gap-2.5 text-xs text-amber-900">
                        <span class="text-base">ℹ</span>
                        <span>
                            Anak di bawah usia 5 tahun <strong>gratis biaya tiket</strong>, tetap dihitung sebagai bagian dari total tiket dan form data agar nama anak tercatat saat prosesi di area tirta suci.
                        </span>
                    </div>
                </div>

                <!-- KARTU 3: DATA PER TIKET (SESUAI TOTAL DEWASA + ANAK) -->
                <div class="rounded-2xl bg-[#FFFFFF] p-6 sm:p-8 shadow-sm border border-[#748077]/20">
                    <div>
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-[#1C3B2B]">
                            3. Data Setiap Tiket
                        </h2>
                        <p class="mt-1 text-xs sm:text-sm text-[#748077]">
                            Isi data dengan nama berbeda untuk setiap tiket. Tiket #1 berlaku sebagai kontak utama pemesan.
                        </p>
                    </div>

                    <!-- CONTAINER DINAMIS SEMUA TIKET (DEWASA + ANAK) -->
                    <div id="all-ticket-forms" class="mt-6 space-y-5"></div>
                </div>

                <!-- RINGKASAN BIAYA & TOMBOL LANJUT FULL WIDTH -->
                <div class="rounded-2xl bg-[#FFFFFF] p-5 sm:p-6 shadow-sm border border-[#748077]/20">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="space-y-1 text-xs sm:text-sm">
                            <div class="text-[#748077]">
                                Tiket Dewasa (<span id="step1-summary-dewasa">1 tiket</span>):
                                <span id="step1-summary-satuan" class="font-medium text-[#1C3B2B]">1 × Rp {{ number_format($hargaDewasa, 0, ',', '.') }}</span>
                                · Anak &lt; 5 Thn (<span id="step1-summary-anak-count">0</span>):
                                <span class="font-semibold text-emerald-700">Gratis</span>
                            </div>
                            <div class="font-bold text-[#1C3B2B] text-base sm:text-lg">
                                Total <span id="step1-summary-total-tiket">1 Tiket</span> · Biaya:
                                <span id="step1-summary-total" class="text-xl">Rp {{ number_format($hargaDewasa, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <button type="button"
                            id="btn-lanjut-step-1"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1C3B2B] px-8 py-3.5 text-sm sm:text-base font-semibold text-[#FFFFFF] shadow-sm transition hover:bg-[#152e22] hover:shadow-md active:scale-[0.98] cursor-pointer">
                            <span>Lanjut</span>
                            <span>▶</span>
                        </button>
                    </div>
                </div>

            </div>

            <!-- TAHAP 2: RINGKASAN KUNJUNGAN -->
            <div id="step-2-content" class="hidden">
                <div class="space-y-6">
                    <div class="rounded-2xl bg-[#FFFFFF] p-6 sm:p-8 shadow-sm border border-[#748077]/20">
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-[#1C3B2B]">
                            Ringkasan Kunjungan
                        </h2>
                        <p class="mt-1 text-xs sm:text-sm text-[#748077]">
                            Periksa kembali jadwal kunjungan, daftar nama per tiket, dan rincian biaya sebelum lanjut ke penerbitan tiket.
                        </p>

                        <div class="mt-6 space-y-3 text-xs sm:text-sm">
                            <div class="flex justify-between border-b border-[#748077]/20 pb-2.5">
                                <span class="text-[#748077]">Tanggal Kunjungan:</span>
                                <span id="summary-date" class="font-semibold text-[#1C3B2B]">Kamis, 12 Nov 2026</span>
                            </div>
                            <div class="flex justify-between border-b border-[#748077]/20 pb-2.5">
                                <span class="text-[#748077]">Sesi Waktu:</span>
                                <span id="summary-slot" class="font-semibold text-[#1C3B2B]">09.00 - 10.00 WITA</span>
                            </div>
                            <div class="flex justify-between border-b border-[#748077]/20 pb-2.5">
                                <span class="text-[#748077]">Pemesan Utama:</span>
                                <span id="summary-name" class="font-semibold text-[#1C3B2B]">-</span>
                            </div>
                            <div class="flex justify-between border-b border-[#748077]/20 pb-2.5">
                                <span class="text-[#748077]">No. Telepon &amp; Email:</span>
                                <span id="summary-kontak" class="font-semibold text-[#1C3B2B] text-right">-</span>
                            </div>
                            <div class="border-b border-[#748077]/20 pb-3">
                                <span class="block text-[#748077] mb-2">Daftar Tiket &amp; Nama Pengunjung:</span>
                                <ul id="summary-ticket-list" class="space-y-1.5 font-medium text-[#1C3B2B]"></ul>
                            </div>
                            <div class="flex justify-between border-b border-[#748077]/20 pb-2.5">
                                <span class="text-[#748077]">Total Tiket:</span>
                                <span id="summary-peserta" class="font-semibold text-[#1C3B2B]">1 Tiket (1 Dewasa · 0 Anak Gratis)</span>
                            </div>
                            <div class="pt-3 flex justify-between items-center text-base font-bold text-[#1C3B2B]">
                                <span>Total Biaya:</span>
                                <span id="summary-total" class="text-xl text-[#1C3B2B]">Rp {{ number_format($hargaDewasa, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <button type="button"
                            id="btn-back-step-2"
                            class="rounded-xl border border-[#748077]/40 bg-white px-5 py-3 text-sm font-semibold text-[#748077] hover:bg-stone-50 cursor-pointer">
                            ◀ Kembali Edit Data
                        </button>
                        <button type="button"
                            id="btn-lanjut-step-2"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#1C3B2B] px-6 py-3 text-sm font-semibold text-[#FFFFFF] shadow-sm hover:bg-[#152e22] cursor-pointer">
                            <span>Lanjut Penerbitan Tiket</span>
                            <span>▶</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- TAHAP 3: PENERBITAN TIKET (PEMBAYARAN & E-TICKET) -->
            <div id="step-3-content" class="hidden">
                <div class="rounded-2xl bg-white p-6 sm:p-10 shadow-sm border border-[#748077]/20">
                    <div class="text-center">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 text-2xl mb-3">✓</span>
                        <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#1C3B2B]">
                            Penerbitan Tiket &amp; Pembayaran
                        </h2>
                        <p class="mt-2 text-xs sm:text-sm text-[#748077]">
                            Periksa pratinjau E-Ticket dan pilih metode pembayaran untuk menerbitkan tiket resmi Wisata Tadah Uwuk.
                        </p>
                    </div>

                    <!-- KARTU E-TICKET PREVIEW -->
                    <div class="mt-8 rounded-2xl border-2 border-dashed border-[#1C3B2B]/30 bg-[#DFE3DB]/20 p-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-[#748077]/20 pb-4 gap-2">
                            <div>
                                <span class="text-xs font-semibold uppercase tracking-widest text-[#748077]">E-Ticket Wisata Tadah Uwuk</span>
                                <h3 class="font-display text-xl font-bold text-[#1C3B2B]">Penglukatan Air Suci Tadah Uwuk</h3>
                            </div>
                            <div class="rounded-lg bg-[#1C3B2B] px-3 py-1.5 text-xs font-bold text-white tracking-widest">
                                <span id="ticket-code-display">TUWUK-20261112-98421</span>
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs sm:text-sm">
                            <div>
                                <p class="text-[#748077]">Tanggal</p>
                                <p id="ticket-date-display" class="font-bold text-[#1C3B2B] mt-0.5">Kamis, 12 Nov 2026</p>
                            </div>
                            <div>
                                <p class="text-[#748077]">Jam Kunjungan</p>
                                <p id="ticket-slot-display" class="font-bold text-[#1C3B2B] mt-0.5">09.00 - 10.00 WITA</p>
                            </div>
                            <div>
                                <p class="text-[#748077]">Pemesan Utama</p>
                                <p id="ticket-name-display" class="font-bold text-[#1C3B2B] mt-0.5">-</p>
                            </div>
                            <div>
                                <p class="text-[#748077]">Total Biaya</p>
                                <p id="ticket-total-display" class="font-bold text-[#1C3B2B] mt-0.5">Rp {{ number_format($hargaDewasa, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- METODE PEMBAYARAN -->
                    <div class="mt-8">
                        <h4 class="text-sm font-bold uppercase tracking-wider text-[#1C3B2B]">Metode Pembayaran</h4>
                        <div class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label class="flex items-center gap-3 rounded-xl border border-[#1C3B2B] bg-[#1C3B2B]/5 p-3.5 cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="qris" checked class="text-[#1C3B2B] focus:ring-[#1C3B2B]">
                                <div>
                                    <span class="block text-xs font-bold text-[#1C3B2B]">QRIS (Midtrans)</span>
                                    <span class="block text-[11px] text-[#748077]">BCA, Mandiri, GoPay, OVO</span>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 rounded-xl border border-[#748077]/30 bg-white p-3.5 cursor-pointer hover:border-[#1C3B2B]">
                                <input type="radio" name="metode_pembayaran" value="va" class="text-[#1C3B2B] focus:ring-[#1C3B2B]">
                                <div>
                                    <span class="block text-xs font-bold text-[#1C3B2B]">Virtual Account</span>
                                    <span class="block text-[11px] text-[#748077]">Transfer otomatis</span>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 rounded-xl border border-[#748077]/30 bg-white p-3.5 cursor-pointer hover:border-[#1C3B2B]">
                                <input type="radio" name="metode_pembayaran" value="lokasi" class="text-[#1C3B2B] focus:ring-[#1C3B2B]">
                                <div>
                                    <span class="block text-xs font-bold text-[#1C3B2B]">Bayar di Lokasi</span>
                                    <span class="block text-[11px] text-[#748077]">Loket Tadah Uwuk</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- TOMBOL AKSI AKHIR -->
                    <div class="mt-10 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <button type="button"
                            id="btn-back-step-3"
                            class="w-full sm:w-auto rounded-xl border border-[#748077]/40 bg-white px-6 py-3 text-sm font-semibold text-[#748077] hover:bg-stone-50 cursor-pointer">
                            ◀ Kembali ke Ringkasan
                        </button>
                        <button type="submit"
                            id="btn-finish-booking"
                            class="w-full sm:w-auto inline-flex justify-center items-center gap-2 rounded-xl bg-[#1C3B2B] px-8 py-3.5 text-sm sm:text-base font-semibold text-[#FFFFFF] shadow-sm hover:bg-[#152e22] cursor-pointer">
                            <span>Bayar &amp; Terbitkan Tiket</span>
                            <span>✔</span>
                        </button>
                    </div>
                </div>
            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bookingApp = document.getElementById('booking-app');
    const hargaDewasa = parseInt(bookingApp?.dataset.hargaDewasa || '35000', 10);

    // 1. ELEMEN DOM
    const tanggalDisplay = document.getElementById('tanggal_display');
    const tanggalInput = document.getElementById('tanggal_kunjungan');
    const jamInput = document.getElementById('jam_kunjungan');
    const slotButtons = document.querySelectorAll('.slot-btn');

    const jumlahDewasaInput = document.getElementById('jumlah_dewasa');
    const jumlahAnakInput = document.getElementById('jumlah_anak');
    const jumlahTiketInput = document.getElementById('jumlah_tiket');
    const jumlahPesertaInput = document.getElementById('jumlah_peserta');

    const displayJumlahDewasa = document.getElementById('display-jumlah-dewasa');
    const displayJumlahAnak = document.getElementById('display-jumlah-anak');
    const btnMinusDewasa = document.getElementById('btn-minus-dewasa');
    const btnPlusDewasa = document.getElementById('btn-plus-dewasa');
    const btnMinusAnak = document.getElementById('btn-minus-anak');
    const btnPlusAnak = document.getElementById('btn-plus-anak');

    const allTicketFormsContainer = document.getElementById('all-ticket-forms');
    const errTanggal = document.getElementById('error-tanggal');
    const errJam = document.getElementById('error-jam');
    const errTiket = document.getElementById('error-tiket');

    // Step containers
    const step1 = document.getElementById('step-1-content');
    const step2 = document.getElementById('step-2-content');
    const step3 = document.getElementById('step-3-content');
    const stepBadge1 = document.getElementById('step-badge-1');
    const stepBadge2 = document.getElementById('step-badge-2');
    const stepBadge3 = document.getElementById('step-badge-3');
    const formStepInput = document.getElementById('form-step-input');

    // Navigation buttons
    const btnLanjut1 = document.getElementById('btn-lanjut-step-1');
    const btnBack2 = document.getElementById('btn-back-step-2');
    const btnLanjut2 = document.getElementById('btn-lanjut-step-2');
    const btnBack3 = document.getElementById('btn-back-step-3');

    const initialDewasa = Math.max(1, parseInt(jumlahDewasaInput.value || '1', 10));
    const initialAnak = Math.max(0, parseInt(jumlahAnakInput.value || '0', 10));

    let state = {
        step: 1,
        date: tanggalInput.value || '2026-11-12',
        slot: jamInput.value || '09.00 - 10.00',
        dewasa: initialDewasa,
        anak: initialAnak,
        ticketCode: 'TUWUK-' + (tanggalInput.value ? tanggalInput.value.replace(/-/g, '') : '20261112') + '-' + Math.floor(10000 + Math.random() * 90000)
    };

    function getTotalTiket() {
        return state.dewasa + state.anak;
    }

    let dewasaEntries = Array.from({ length: state.dewasa }, (_, idx) => ({
        nama: idx === 0 ? (bookingApp?.dataset.oldNama || '') : '',
        kelamin: idx === 0 ? (bookingApp?.dataset.oldKelamin || '') : '',
        umur: idx === 0 ? (bookingApp?.dataset.oldUmur || '') : '',
        whatsapp: idx === 0 ? (bookingApp?.dataset.oldWhatsapp || '') : '',
        email: idx === 0 ? (bookingApp?.dataset.oldEmail || '') : ''
    }));

    let anakEntries = Array.from({ length: state.anak }, () => ({
        nama: '',
        kelamin: '',
        umur: ''
    }));

    function buildCombinedEntries() {
        const items = [];
        for (let d = 0; d < state.dewasa; d++) {
            items.push({
                type: 'dewasa',
                typeIndex: d,
                data: dewasaEntries[d] || { nama: '', kelamin: '', umur: '', whatsapp: '', email: '' }
            });
        }
        for (let a = 0; a < state.anak; a++) {
            items.push({
                type: 'anak',
                typeIndex: a,
                data: anakEntries[a] || { nama: '', kelamin: '', umur: '' }
            });
        }
        return items;
    }

    // 2. HELPER FORMAT TANGGAL BAHASA INDONESIA
    const daysIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const monthsIndo = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    function formatIndonesianDate(isoString) {
        if (!isoString) return 'Kamis, 12 November 2026';
        const parts = isoString.split('-');
        if (parts.length === 3) {
            const year = parseInt(parts[0], 10);
            const month = parseInt(parts[1], 10) - 1;
            const day = parseInt(parts[2], 10);
            const dateObj = new Date(year, month, day);
            const dayName = daysIndo[dateObj.getDay()];
            const monthName = monthsIndo[month];
            return `${dayName}, ${day} ${monthName} ${year}`;
        }
        return isoString;
    }

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    if (tanggalInput.value) {
        tanggalDisplay.value = formatIndonesianDate(tanggalInput.value);
    }

    tanggalInput.addEventListener('change', function () {
        if (this.value) {
            state.date = this.value;
            tanggalDisplay.value = formatIndonesianDate(this.value);
            errTanggal.classList.add('hidden');
            tanggalDisplay.classList.remove('border-red-500');
            updateAllSummaries();
        }
    });

    // 3. SELEKSI SLOT JAM KUNJUNGAN
    slotButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const selectedSlot = this.getAttribute('data-slot');
            jamInput.value = selectedSlot;
            state.slot = selectedSlot;

            slotButtons.forEach(b => {
                b.classList.remove('bg-[#1C3B2B]', 'text-white', 'border-[#1C3B2B]', 'shadow-sm');
                b.classList.add('bg-[#FFFFFF]', 'text-[#1C3B2B]', 'border-[#748077]/30');
                const check = b.querySelector('.check-icon');
                if (check) check.classList.add('hidden');
            });

            this.classList.remove('bg-[#FFFFFF]', 'text-[#1C3B2B]', 'border-[#748077]/30');
            this.classList.add('bg-[#1C3B2B]', 'text-white', 'border-[#1C3B2B]', 'shadow-sm');
            const check = this.querySelector('.check-icon');
            if (check) check.classList.remove('hidden');

            errJam.classList.add('hidden');
            updateAllSummaries();
        });
    });

    // 4. SNAPSHOT & RENDER FORM DINAMIS PER TIKET (DEWASA + ANAK)
    function snapshotCurrentInputs() {
        const cards = allTicketFormsContainer.querySelectorAll('.ticket-entry-card');
        cards.forEach(card => {
            const type = card.getAttribute('data-type');
            const typeIndex = parseInt(card.getAttribute('data-type-index'), 10);

            const namaEl = card.querySelector('.ticket-nama');
            const kelaminEl = card.querySelector('.ticket-kelamin');
            const umurEl = card.querySelector('.ticket-umur');
            const waEl = card.querySelector('.ticket-whatsapp');
            const emailEl = card.querySelector('.ticket-email');

            if (type === 'dewasa') {
                if (!dewasaEntries[typeIndex]) {
                    dewasaEntries[typeIndex] = { nama: '', kelamin: '', umur: '', whatsapp: '', email: '' };
                }
                if (namaEl) dewasaEntries[typeIndex].nama = namaEl.value;
                if (kelaminEl) dewasaEntries[typeIndex].kelamin = kelaminEl.value;
                if (umurEl) dewasaEntries[typeIndex].umur = umurEl.value;
                if (waEl) dewasaEntries[typeIndex].whatsapp = waEl.value;
                if (emailEl) dewasaEntries[typeIndex].email = emailEl.value;
            } else if (type === 'anak') {
                if (!anakEntries[typeIndex]) {
                    anakEntries[typeIndex] = { nama: '', kelamin: '', umur: '' };
                }
                if (namaEl) anakEntries[typeIndex].nama = namaEl.value;
                if (kelaminEl) anakEntries[typeIndex].kelamin = kelaminEl.value;
                if (umurEl) anakEntries[typeIndex].umur = umurEl.value;
            }
        });
    }

    function renderTicketForms() {
        snapshotCurrentInputs();

        while (dewasaEntries.length < state.dewasa) {
            dewasaEntries.push({ nama: '', kelamin: '', umur: '', whatsapp: '', email: '' });
        }
        while (anakEntries.length < state.anak) {
            anakEntries.push({ nama: '', kelamin: '', umur: '' });
        }

        const combined = buildCombinedEntries();
        let html = '';

        combined.forEach((item, ticketIdx) => {
            const isAnak = item.type === 'anak';
            const isPrimary = !isAnak && item.typeIndex === 0;
            const entry = item.data;
            const childNumber = item.typeIndex + 1;
            const adultNumber = item.typeIndex + 1;

            const badgeLabel = isPrimary
                ? `Tiket #${ticketIdx + 1} · Pemesan Utama (Dewasa #1)`
                : isAnak
                    ? `Tiket #${ticketIdx + 1} · Pengunjung Anak #${childNumber} (< 5 Thn)`
                    : `Tiket #${ticketIdx + 1} · Pengunjung Dewasa #${adultNumber}`;

            const badgeClass = isAnak
                ? 'bg-emerald-700 text-white'
                : 'bg-[#1C3B2B] text-white';

            const hargaLabel = isAnak
                ? '<span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800">Gratis (Rp 0)</span>'
                : `<span class="text-xs font-semibold text-[#1C3B2B]">Rp ${hargaDewasa.toLocaleString('id-ID')}</span>`;

            const namaLabel = isAnak
                ? `Nama Lengkap Tiket #${ticketIdx + 1} (Pengunjung Anak #${childNumber})`
                : isPrimary
                    ? `Nama Lengkap Tiket #${ticketIdx + 1} (Pemesan Utama)`
                    : `Nama Lengkap Tiket #${ticketIdx + 1} (Pengunjung Dewasa #${adultNumber})`;

            const namaAttr = isPrimary
                ? 'nama_lengkap'
                : isAnak
                    ? `anak[${item.typeIndex}][nama]`
                    : `peserta[${item.typeIndex}][nama]`;

            const kelaminAttr = isPrimary
                ? 'jenis_kelamin'
                : isAnak
                    ? `anak[${item.typeIndex}][jenis_kelamin]`
                    : `peserta[${item.typeIndex}][jenis_kelamin]`;

            const umurAttr = isPrimary
                ? 'umur'
                : isAnak
                    ? `anak[${item.typeIndex}][umur]`
                    : `peserta[${item.typeIndex}][umur]`;

            const minUmur = isAnak ? 0 : 5;
            const maxUmur = isAnak ? 4 : 120;
            const placeholderUmur = isAnak ? '0 - 4' : 'Contoh: 20';

            html += `
                <div class="ticket-entry-card rounded-xl border ${isAnak ? 'border-emerald-700/25 bg-emerald-50/35' : 'border-[#748077]/30 bg-[#DFE3DB]/15'} p-4 sm:p-5 space-y-4"
                     data-type="${item.type}"
                     data-type-index="${item.typeIndex}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center rounded-full ${badgeClass} px-3 py-1 text-xs font-semibold">
                            ${badgeLabel}
                        </span>
                        ${hargaLabel}
                    </div>

                    <div>
                        <label for="ticket_nama_${ticketIdx}" class="block text-xs font-semibold uppercase tracking-wider text-[#1C3B2B]">
                            ${namaLabel}
                        </label>
                        <input type="text"
                            id="ticket_nama_${ticketIdx}"
                            name="${namaAttr}"
                            value="${escapeHtml(entry.nama)}"
                            placeholder="${isAnak ? `Masukkan nama pengunjung anak #${childNumber} (Tiket #${ticketIdx + 1})` : `Masukkan nama pengunjung tiket #${ticketIdx + 1}`}"
                            class="ticket-nama mt-2 w-full rounded-xl border border-[#748077]/40 bg-[#FFFFFF] px-4 py-3 text-sm sm:text-base text-[#1C3B2B] placeholder-[#748077]/50 shadow-inner transition focus:border-[#1C3B2B] focus:outline-none focus:ring-1 focus:ring-[#1C3B2B]">
                        <p class="err-ticket-nama mt-1 hidden text-xs text-red-600 font-medium"></p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="ticket_kelamin_${ticketIdx}" class="block text-xs font-semibold uppercase tracking-wider text-[#1C3B2B]">
                                Jenis Kelamin
                            </label>
                            <select id="ticket_kelamin_${ticketIdx}"
                                name="${kelaminAttr}"
                                class="ticket-kelamin mt-2 w-full rounded-xl border border-[#748077]/40 bg-[#FFFFFF] px-4 py-3 text-sm sm:text-base text-[#1C3B2B] shadow-inner transition focus:border-[#1C3B2B] focus:outline-none focus:ring-1 focus:ring-[#1C3B2B]">
                                <option value="" ${entry.kelamin === '' ? 'selected' : ''}>Pilih jenis kelamin</option>
                                <option value="Laki-laki" ${entry.kelamin === 'Laki-laki' ? 'selected' : ''}>Laki-laki</option>
                                <option value="Perempuan" ${entry.kelamin === 'Perempuan' ? 'selected' : ''}>Perempuan</option>
                            </select>
                            <p class="err-ticket-kelamin mt-1 hidden text-xs text-red-600 font-medium"></p>
                        </div>

                        <div>
                            <label for="ticket_umur_${ticketIdx}" class="block text-xs font-semibold uppercase tracking-wider text-[#1C3B2B]">
                                Umur (Tahun)
                            </label>
                            <input type="number"
                                id="ticket_umur_${ticketIdx}"
                                name="${umurAttr}"
                                min="${minUmur}"
                                max="${maxUmur}"
                                value="${escapeHtml(entry.umur)}"
                                placeholder="${placeholderUmur}"
                                class="ticket-umur mt-2 w-full rounded-xl border border-[#748077]/40 bg-[#FFFFFF] px-4 py-3 text-sm sm:text-base text-[#1C3B2B] placeholder-[#748077]/50 shadow-inner transition focus:border-[#1C3B2B] focus:outline-none focus:ring-1 focus:ring-[#1C3B2B]">
                            <p class="err-ticket-umur mt-1 hidden text-xs text-red-600 font-medium"></p>
                        </div>
                    </div>

                    ${isPrimary ? `
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                            <div>
                                <label for="ticket_whatsapp_0" class="block text-xs font-semibold uppercase tracking-wider text-[#1C3B2B]">
                                    No. Telepon / WhatsApp
                                </label>
                                <div class="mt-2 flex rounded-xl border border-[#748077]/40 bg-[#FFFFFF] shadow-inner focus-within:border-[#1C3B2B] focus-within:ring-1 focus-within:ring-[#1C3B2B]">
                                    <span class="inline-flex items-center rounded-l-xl border-r border-[#748077]/30 bg-[#DFE3DB]/50 px-3.5 py-3 text-sm font-semibold text-[#1C3B2B]">
                                        +62
                                    </span>
                                    <input type="tel"
                                        id="ticket_whatsapp_0"
                                        name="whatsapp"
                                        value="${escapeHtml(entry.whatsapp)}"
                                        placeholder="812 3456 7890"
                                        class="ticket-whatsapp w-full rounded-r-xl border-0 bg-transparent px-3.5 py-3 text-sm sm:text-base text-[#1C3B2B] placeholder-[#748077]/50 focus:outline-none focus:ring-0">
                                </div>
                                <p class="err-ticket-whatsapp mt-1 hidden text-xs text-red-600 font-medium"></p>
                            </div>

                            <div>
                                <label for="ticket_email_0" class="block text-xs font-semibold uppercase tracking-wider text-[#1C3B2B]">
                                    Email Aktif
                                </label>
                                <input type="email"
                                    id="ticket_email_0"
                                    name="email"
                                    value="${escapeHtml(entry.email)}"
                                    placeholder="nama@email.com"
                                    class="ticket-email mt-2 w-full rounded-xl border border-[#748077]/40 bg-[#FFFFFF] px-4 py-3 text-sm sm:text-base text-[#1C3B2B] placeholder-[#748077]/50 shadow-inner transition focus:border-[#1C3B2B] focus:outline-none focus:ring-1 focus:ring-[#1C3B2B]">
                                <p class="err-ticket-email mt-1 hidden text-xs text-red-600 font-medium"></p>
                            </div>
                        </div>
                    ` : ''}
                </div>
            `;
        });

        allTicketFormsContainer.innerHTML = html;

        allTicketFormsContainer.querySelectorAll('input, select').forEach(el => {
            el.addEventListener('input', () => {
                snapshotCurrentInputs();
                updateAllSummaries();
            });
            el.addEventListener('change', () => {
                snapshotCurrentInputs();
                updateAllSummaries();
            });
        });
    }

    // 5. VALIDASI TAHAP 1
    function validateStep1() {
        snapshotCurrentInputs();
        let isValid = true;

        if (state.dewasa < 1) {
            errTiket.textContent = 'Minimal 1 pengunjung dewasa harus dipilih.';
            errTiket.classList.remove('hidden');
            isValid = false;
        } else {
            errTiket.classList.add('hidden');
        }

        if (!tanggalInput.value) {
            errTanggal.textContent = 'Silakan pilih tanggal kunjungan.';
            errTanggal.classList.remove('hidden');
            tanggalDisplay.classList.add('border-red-500');
            isValid = false;
        } else {
            errTanggal.classList.add('hidden');
            tanggalDisplay.classList.remove('border-red-500');
        }

        if (!jamInput.value) {
            errJam.textContent = 'Silakan pilih slot jam kunjungan.';
            errJam.classList.remove('hidden');
            isValid = false;
        } else {
            errJam.classList.add('hidden');
        }

        const cards = allTicketFormsContainer.querySelectorAll('.ticket-entry-card');
        cards.forEach((card, idx) => {
            const type = card.getAttribute('data-type');
            const isPrimary = type === 'dewasa' && parseInt(card.getAttribute('data-type-index'), 10) === 0;
            const namaEl = card.querySelector('.ticket-nama');
            const errNamaEl = card.querySelector('.err-ticket-nama');
            const namaVal = namaEl ? namaEl.value.trim() : '';

            if (!namaVal || namaVal.length < 2) {
                errNamaEl.textContent = isPrimary
                    ? 'Nama pemesan utama wajib diisi minimal 2 karakter.'
                    : `Nama untuk Tiket #${idx + 1} wajib diisi dengan nama pengunjung yang sesuai.`;
                errNamaEl.classList.remove('hidden');
                namaEl.classList.add('border-red-500');
                isValid = false;
            } else {
                errNamaEl.classList.add('hidden');
                namaEl.classList.remove('border-red-500');
            }

            if (isPrimary) {
                const kelaminEl = card.querySelector('.ticket-kelamin');
                const errKelaminEl = card.querySelector('.err-ticket-kelamin');
                if (!kelaminEl.value) {
                    errKelaminEl.textContent = 'Silakan pilih jenis kelamin pemesan.';
                    errKelaminEl.classList.remove('hidden');
                    kelaminEl.classList.add('border-red-500');
                    isValid = false;
                } else {
                    errKelaminEl.classList.add('hidden');
                    kelaminEl.classList.remove('border-red-500');
                }

                const umurEl = card.querySelector('.ticket-umur');
                const errUmurEl = card.querySelector('.err-ticket-umur');
                const umurVal = parseInt(umurEl.value, 10);
                if (!umurEl.value || isNaN(umurVal) || umurVal < 5 || umurVal > 120) {
                    errUmurEl.textContent = 'Umur dewasa wajib diisi (5–120 tahun).';
                    errUmurEl.classList.remove('hidden');
                    umurEl.classList.add('border-red-500');
                    isValid = false;
                } else {
                    errUmurEl.classList.add('hidden');
                    umurEl.classList.remove('border-red-500');
                }

                const waEl = card.querySelector('.ticket-whatsapp');
                const errWaEl = card.querySelector('.err-ticket-whatsapp');
                const waDigits = waEl.value.replace(/\D/g, '');
                if (!waDigits || waDigits.length < 7) {
                    errWaEl.textContent = 'No. telepon / WhatsApp wajib diisi minimal 7 digit.';
                    errWaEl.classList.remove('hidden');
                    waEl.parentElement.classList.add('border-red-500');
                    isValid = false;
                } else {
                    errWaEl.classList.add('hidden');
                    waEl.parentElement.classList.remove('border-red-500');
                }

                const emailEl = card.querySelector('.ticket-email');
                const errEmailEl = card.querySelector('.err-ticket-email');
                const emailVal = emailEl.value.trim();
                if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                    errEmailEl.textContent = 'Alamat email aktif wajib diisi dengan format valid.';
                    errEmailEl.classList.remove('hidden');
                    emailEl.classList.add('border-red-500');
                    isValid = false;
                } else {
                    errEmailEl.classList.add('hidden');
                    emailEl.classList.remove('border-red-500');
                }
            }
        });

        return isValid;
    }

    // 6. UPDATE STEPPER BADGES
    function setStep(newStep) {
        state.step = newStep;
        formStepInput.value = newStep;

        step1.classList.toggle('hidden', newStep !== 1);
        step2.classList.toggle('hidden', newStep !== 2);
        step3.classList.toggle('hidden', newStep !== 3);

        const activeBadgeClass = 'flex items-center gap-2 text-[#1C3B2B] font-semibold';
        const inactiveBadgeClass = 'flex items-center gap-2 text-[#748077]';
        const activeCircleClass = 'flex h-7 w-7 items-center justify-center rounded-full bg-[#1C3B2B] text-white text-xs';
        const inactiveCircleClass = 'flex h-7 w-7 items-center justify-center rounded-full bg-white text-[#748077] border border-[#748077]/40 text-xs';

        stepBadge1.className = newStep === 1 ? activeBadgeClass : inactiveBadgeClass;
        stepBadge1.querySelector('span').className = newStep === 1 ? activeCircleClass : inactiveCircleClass;

        stepBadge2.className = newStep === 2 ? activeBadgeClass : inactiveBadgeClass;
        stepBadge2.querySelector('span').className = newStep === 2 ? activeCircleClass : inactiveCircleClass;

        stepBadge3.className = newStep === 3 ? activeBadgeClass : inactiveBadgeClass;
        stepBadge3.querySelector('span').className = newStep === 3 ? activeCircleClass : inactiveCircleClass;

        updateAllSummaries();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // 7. KALKULASI & RINGKASAN
    function updateCalculations() {
        const totalTiket = getTotalTiket();

        displayJumlahDewasa.textContent = state.dewasa;
        displayJumlahAnak.textContent = state.anak;

        jumlahDewasaInput.value = state.dewasa;
        jumlahAnakInput.value = state.anak;
        jumlahTiketInput.value = totalTiket;
        jumlahPesertaInput.value = totalTiket;

        document.getElementById('total-tiket-badge').textContent = `${totalTiket} Tiket`;
        document.getElementById('rincian-tiket-badge').textContent = `(${state.dewasa} Dewasa · ${state.anak} Anak Gratis)`;
        document.getElementById('form-count-badge').textContent = `${totalTiket} Form Data Pengunjung`;

        errTiket.classList.add('hidden');
        renderTicketForms();
        updateAllSummaries();
    }

    function updateAllSummaries() {
        const totalTiket = getTotalTiket();
        const primary = dewasaEntries[0] || { nama: '', kelamin: '', umur: '', whatsapp: '', email: '' };
        const primaryNama = (primary.nama || '').trim() || '-';
        const primaryWa = (primary.whatsapp || '').trim() || '-';
        const primaryEmail = (primary.email || '').trim() || '-';

        const totalBiaya = state.dewasa * hargaDewasa;
        const formattedDate = formatIndonesianDate(tanggalInput.value);
        const formattedSlot = (jamInput.value || '09.00 - 10.00') + ' WITA';
        const formattedHargaSatuan = `Rp ${hargaDewasa.toLocaleString('id-ID')}`;
        const formattedTotalBiaya = `Rp ${totalBiaya.toLocaleString('id-ID')}`;

        // Ringkasan Tahap 1
        document.getElementById('step1-summary-dewasa').textContent = `${state.dewasa} tiket`;
        document.getElementById('step1-summary-satuan').textContent = `${state.dewasa} × ${formattedHargaSatuan}`;
        document.getElementById('step1-summary-anak-count').textContent = `${state.anak}`;
        document.getElementById('step1-summary-total-tiket').textContent = `${totalTiket} Tiket`;
        document.getElementById('step1-summary-total').textContent = formattedTotalBiaya;

        // Ringkasan Tahap 2
        document.getElementById('summary-date').textContent = formattedDate;
        document.getElementById('summary-slot').textContent = formattedSlot;
        document.getElementById('summary-name').textContent = primaryNama;
        document.getElementById('summary-kontak').textContent = `+62 ${primaryWa} · ${primaryEmail}`;
        document.getElementById('summary-peserta').textContent = `${totalTiket} Tiket (${state.dewasa} Dewasa · ${state.anak} Anak Gratis)`;
        document.getElementById('summary-total').textContent = formattedTotalBiaya;

        const combined = buildCombinedEntries();
        const listEl = document.getElementById('summary-ticket-list');
        let listItemsHtml = '';

        combined.forEach((item, idx) => {
            const isAnak = item.type === 'anak';
            const childNumber = item.typeIndex + 1;
            const namaItem = (item.data.nama || '').trim() || 'Belum diisi';
            const metaParts = [];
            if (item.data.kelamin) metaParts.push(item.data.kelamin);
            if (item.data.umur !== '') metaParts.push(`${item.data.umur} thn`);
            const metaText = metaParts.length ? ` (${metaParts.join(', ')})` : '';

            if (isAnak) {
                listItemsHtml += `<li class="flex justify-between text-emerald-700"><span>Tiket #${idx + 1} [Pengunjung Anak #${childNumber}]: ${escapeHtml(namaItem)}${escapeHtml(metaText)}</span><span>Gratis</span></li>`;
            } else {
                listItemsHtml += `<li class="flex justify-between"><span>Tiket #${idx + 1} [Dewasa]: ${escapeHtml(namaItem)}${escapeHtml(metaText)}</span><span class="text-[#748077]">${formattedHargaSatuan}</span></li>`;
            }
        });
        listEl.innerHTML = listItemsHtml;

        // Ringkasan Tahap 3 (Penerbitan Tiket / E-Ticket)
        document.getElementById('ticket-code-display').textContent = state.ticketCode;
        document.getElementById('ticket-date-display').textContent = formattedDate;
        document.getElementById('ticket-slot-display').textContent = formattedSlot;
        document.getElementById('ticket-name-display').textContent = primaryNama;
        document.getElementById('ticket-total-display').textContent = formattedTotalBiaya;
    }

    // Counter Dewasa (Berbayar)
    btnPlusDewasa.addEventListener('click', function () {
        if (state.dewasa < 50) {
            state.dewasa++;
            updateCalculations();
        }
    });

    btnMinusDewasa.addEventListener('click', function () {
        if (state.dewasa > 1) {
            state.dewasa--;
            updateCalculations();
        }
    });

    // Counter Anak < 5 Tahun (Gratis)
    btnPlusAnak.addEventListener('click', function () {
        if (state.anak < 30) {
            state.anak++;
            updateCalculations();
        }
    });

    btnMinusAnak.addEventListener('click', function () {
        if (state.anak > 0) {
            state.anak--;
            updateCalculations();
        }
    });

    // 8. EVENT LISTENER TOMBOL STEPPER
    btnLanjut1.addEventListener('click', function () {
        if (validateStep1()) {
            setStep(2);
        }
    });

    btnBack2.addEventListener('click', function () {
        setStep(1);
    });

    btnLanjut2.addEventListener('click', function () {
        setStep(3);
    });

    btnBack3.addEventListener('click', function () {
        setStep(2);
    });

    updateCalculations();
});
</script>
@endsection