@extends('layouts.app')

@section('title', 'Tadah Uwuk - Wisata Spiritual Bali')

@section('content')


<!-- HERO -->
<section id="beranda"
    class="relative flex min-h-screen items-center overflow-hidden bg-[#153e34]">

    <div id="hero-parallax"
        class="absolute inset-0 bg-center bg-cover"
        style="background-image: url('{{ asset('images/hero-tadah-uwuk.jpg') }}');">
    </div>

    <div class="absolute inset-0 bg-gradient-to-r from-[#092b25]/90 via-[#092b25]/60 to-transparent"></div>

    <div class="relative mx-auto w-full max-w-7xl px-7 py-24">
        <div class="max-w-xl text-[#f8f4e9]">
            <h1 data-aos="fade-up" data-aos-duration="1000"
                class="font-display text-4xl font-bold leading-tight md:text-6xl">
                Kembali hening,<br>
                kembali pada <span class="text-[#e5bd65]">diri.</span>
            </h1>

            <p class="mt-6 max-w-md text-sm leading-relaxed text-white/80">
                Temukan makna penglukatan, nikmati ketenangan alam,
                dan jalani tradisi dengan penuh kesadaran.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#tiket"
                    class="bg-[#f5f0e6] px-6 py-3 text-xs font-semibold text-[#174437] transition hover:bg-[#e5bd65]">
                    Rencanakan kunjungan →
                </a>
                <a href="#panduan"
                    class="border border-white/60 px-6 py-3 text-xs text-white transition hover:bg-white hover:text-[#174437]">
                    Jelajahi →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- AGENDA DAN KEPADATAN -->
<section id="agenda" class="bg-[#123e33] px-6 py-20 text-[#f4f1e8] md:py-28">
    <div class="mx-auto grid max-w-6xl gap-14 md:grid-cols-2 md:items-center">
        <div>
            <h2 class="font-display text-3xl leading-tight md:text-5xl">
                Rencanakan dengan<br>
                <span class="font-bold text-[#e5bd65]">penuh hormat.</span>
            </h2>
            <p class="mt-6 max-w-sm text-sm leading-relaxed text-white/50">
                Pada hari suci tertentu, jam kunjungan dapat berubah
                untuk memberi ruang bagi kegiatan persembahyangan.
            </p>
            <div data-aos="fade-right" class="mt-10 max-w-md divide-y divide-white/10">
                @forelse ($hariSuci as $event)
                    <div class="flex items-center gap-5 py-4">

                        <span class="text-lg text-[#e5bd65]">
                            {{ \Carbon\Carbon::parse($event->tanggal_event)->format('d M') }}
                        </span>

                        <div>
                            <span class="font-display text-3xl">
                                {{ $event->nama_event }}
                            </span>

                            @if ($event->waktu_event)
                                <p class="mt-1 text-xs text-white/50">
                                    {{ substr($event->waktu_event, 0, 5) }} WITA
                                </p>
                            @endif
                        </div>

                    </div>
                @empty
                    <div class="py-6">
                        <p class="text-sm text-white/50">
                            Belum ada informasi Hari Suci yang tersedia.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- STATUS KEPADATAN -->
        <div class="mx-auto w-full max-w-sm">
            <p class="mb-5 text-sm leading-relaxed text-white/50">
                Periksa kondisi kawasan sebelum berkunjung
                agar perjalanan lebih nyaman.
            </p>

            <div class="bg-[#f4f1e8] p-6 text-[#19483d] shadow-xl">

                <p class="text-[9px] font-bold uppercase tracking-widest">
                    <span style="color: {{ $kepadatan['warna'] }}">●</span>
                    Kepadatan saat ini
                </p>

                <h3 class="mt-4 font-display text-3xl">
                    {{ $kepadatan['label'] }}
                </h3>

                <div class="mt-4 h-2 overflow-hidden rounded-full bg-stone-300">
                    <div class="h-full rounded-full transition-all duration-700"
                        style="
                            width: {{ $kepadatan['persen'] }}%;
                            background-color: {{ $kepadatan['warna'] }};
                        ">
                    </div>
                </div>

                <div class="mt-5 flex items-center gap-3">
                    <x-fas-users class="h-6 w-6 text-[#b18b43]" />

                    <div>
                        <p class="text-xl font-bold">
                            {{ $kepadatan['jumlah'] }} orang
                        </p>
                        <p class="text-[10px] text-[#899087]">
                            Diperkirakan berada di area wisata
                        </p>
                    </div>
                </div>

                <p class="mt-4 text-[9px] text-[#899087]">
                    *Estimasi berdasarkan durasi kunjungan 2 jam terakhir.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- INTRODUCTION -->
<section id="informasi" class="bg-[#f4f1e8] px-6 py-20 md:py-28">
    <div class="mx-auto max-w-6xl">

        <div class="grid gap-8 md:grid-cols-2 md:items-start">
            <h2 data-aos="fade-right" class="font-display text-3xl font-bold leading-tight text-[#19483d] md:text-5xl">
                Sebuah perjalanan<br>
                untuk <span class="text-[#d9ae55]">menjernihkan.</span>
            </h2>

            <div data-aos="fade-right">
                <p class="max-w-md text-sm leading-relaxed text-[#69756d]">
                    Penglukatan adalah tradisi penyucian diri dengan
                    sarana air suci. Lebih dari sebuah ritual, ia adalah
                    ruang untuk melepaskan yang berat dan menata
                    kembali batin.
                </p>
                <a href="#panduan"
                    class="mt-7 inline-block border-b border-[#d9ae55] pb-3 text-sm font-semibold text-[#19483d]">
                    Pelajari tata cara →
                </a>
            </div>
        </div>

        <!-- NILAI UTAMA -->
        <div class="mt-16 grid gap-8 md:grid-cols-3 md:gap-10">
            <div data-aos="fade-up" data-aos-delay="0">
                <span class="text-xl text-[#19483d]">
                    <img src="{{ asset('images/water-icon.png') }}"
                        alt="Water Icon"
                        class="h-10 w-10">
                </span>
                <h3 class="mt-2 font-display text-xl font-bold text-[#19483d]">
                    Air suci alami
                </h3>
                <p class="mt-2 text-xs leading-relaxed text-[#899087]">
                    Bersumber dari alam yang dijaga sebagai bagian
                    dari tradisi penyucian.
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="200">
                <span class="text-xl text-[#19483d]">
                    <x-fas-pray class="h-6 w-6" />
                </span>
                <h3 class="mt-4 font-display text-xl font-bold text-[#19483d]">
                    Ritual Penuh Makna
                </h3>
                <p class="mt-2 text-xs leading-relaxed text-[#899087]">
                    Pengalaman spiritual yang mengajak untuk
                    lebih sadar dan menghargai diri.
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="400">
                <span class="text-xl text-[#19483d]">
                    <x-fas-heart class="h-6 w-6" />
                </span>
                <h3 class="mt-4 font-display text-xl font-bold text-[#19483d]">
                    Kunjungan nyaman
                </h3>
                <p class="mt-2 text-xs leading-relaxed text-[#899087]">
                    Informasi dan tata cara kunjungan tersedia
                    untuk membantu perjalanan wisata.
                </p>
            </div>
        </div>

        <!-- FASILITAS -->
        <div class="mt-20 border-t border-[#e5dfd1] pt-14">
            <div class="mb-9 text-center">
                <h2 class="mt-2 font-display text-2xl font-bold text-[#19483d] md:text-3xl">
                    Kenyamanan Selama Berkunjung
                </h2>
                <p class="mx-auto mt-3 max-w-lg text-sm leading-relaxed text-[#858c82]">
                    Fasilitas yang tersedia untuk menunjang kenyamanan pengunjung
                    selama menikmati pengalaman penglukatan.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                <div data-aos="fade-up" data-aos-delay="0" class="rounded-xl border border-[#e5dfd1] bg-white p-5 text-center transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <x-fas-toilet class="mx-auto h-7 w-7 text-[#b18b43]" />
                    <h3 class="mt-4 font-display font-bold text-[#19483d]">
                        Kamar Mandi
                    </h3>
                </div>

                <div data-aos="fade-up" data-aos-delay="150" class="rounded-xl border border-[#e5dfd1] bg-white p-5 text-center transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <x-fas-key class="mx-auto h-7 w-7 text-[#b18b43]" />
                    <h3 class="mt-4 font-display font-bold text-[#19483d]">
                        Loker
                    </h3>
                </div>

                <div data-aos="fade-up" data-aos-delay="300" class="rounded-xl border border-[#e5dfd1] bg-white p-5 text-center transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <x-fas-door-open class="mx-auto h-7 w-7 text-[#b18b43]" />
                    <h3 class="mt-4 font-display font-bold text-[#19483d]">
                        Ruang Ganti
                    </h3>
                </div>

                <div data-aos="fade-up" data-aos-delay="450" class="rounded-xl border border-[#e5dfd1] bg-white p-5 text-center transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <x-fas-shower class="mx-auto h-7 w-7 text-[#b18b43]" />
                    <h3 class="mt-4 font-display font-bold text-[#19483d]">
                        Tempat Bilas
                    </h3>
                </div>
            </div>
        </div>

        <!-- PERLENGKAPAN MELUKAT -->
        <div id="perlengkapan" class="mt-20 scroll-mt-24 border-t border-[#e5dfd1] pt-14">

            <div class="mx-auto mb-12 max-w-2xl text-center"
                data-aos="fade-up">
        
                <h2 class="mt-2 font-display text-2xl font-bold text-[#19483d] md:text-3xl">
                    Perlengkapan Melukat
                </h2>

                <p class="mx-auto mt-3 max-w-lg text-sm leading-relaxed text-[#858c82]">
                    Persiapkan perlengkapan berikut sebelum melakukan penglukatan
                    agar prosesi berjalan dengan nyaman dan khidmat.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">

                <!-- SARANA UPACARA -->
                <div class="rounded-2xl border border-[#e5dfd1] bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg md:p-9"
                    data-aos="fade-right"
                    data-aos-delay="100">

                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#f4f1e8] text-[#b18b43]">
                            <x-fas-pray class="h-6 w-6" />
                        </div>

                        <div>
                            <h3 class="font-display text-xl font-bold text-[#19483d]">
                                Sarana Upacara
                            </h3>
                        </div>
                    </div>

                    <p class="mt-6 text-sm leading-relaxed text-[#858c82]">
                        Sarana persembahyangan yang dipersiapkan sebagai bagian
                        dari rangkaian kegiatan penglukatan.
                    </p>

                    <div class="mt-6 space-y-4">
                        <div class="flex items-start gap-3 border-b border-[#eee9df] pb-4">
                            <x-fas-check-circle class="mt-0.5 h-5 w-5 shrink-0 text-[#b18b43]" />
                            <div>
                                <h4 class="text-sm font-semibold text-[#19483d]">
                                    Satu Pejati
                                </h4>
                                <p class="mt-1 text-xs leading-relaxed text-[#858c82]">
                                    Sarana persembahyangan yang dibawa sebelum
                                    melaksanakan prosesi.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <x-fas-check-circle class="mt-0.5 h-5 w-5 shrink-0 text-[#b18b43]" />
                            <div>
                                <h4 class="text-sm font-semibold text-[#19483d]">
                                    Beberapa Canang
                                </h4>
                                <p class="mt-1 text-xs leading-relaxed text-[#858c82]">
                                    Sarana persembahan untuk melengkapi
                                    kegiatan persembahyangan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PERLENGKAPAN PRIBADI -->
                <div class="rounded-2xl border border-[#e5dfd1] bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg md:p-9"
                    data-aos="fade-left"
                    data-aos-delay="250">

                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#f4f1e8] text-[#b18b43]">
                            <x-fas-bag-shopping class="h-6 w-6" />
                        </div>

                        <div>
                            <h3 class="font-display text-xl font-bold text-[#19483d]">
                                Perlengkapan Pribadi
                            </h3>
                        </div>
                    </div>

                    <p class="mt-6 text-sm leading-relaxed text-[#858c82]">
                        Kebutuhan pribadi yang sebaiknya dibawa untuk menunjang
                        kenyamanan selama dan setelah prosesi melukat.
                    </p>

                    <div class="mt-6 space-y-4">

                        <div class="flex items-start gap-3 border-b border-[#eee9df] pb-4">
                            <x-fas-check-circle class="mt-0.5 h-5 w-5 shrink-0 text-[#b18b43]" />
                            <div>
                                <h4 class="text-sm font-semibold text-[#19483d]">
                                    Kamen / Kain dan Senteng
                                </h4>
                                <p class="mt-1 text-xs leading-relaxed text-[#858c82]">
                                    Wajib digunakan saat memasuki area suci.
                                    Pengunjung juga diharapkan melepas alas kaki.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 border-b border-[#eee9df] pb-4">
                            <x-fas-check-circle class="mt-0.5 h-5 w-5 shrink-0 text-[#b18b43]" />
                            <div>
                                <h4 class="text-sm font-semibold text-[#19483d]">
                                    Pakaian Ganti dan Handuk
                                </h4>
                                <p class="mt-1 text-xs leading-relaxed text-[#858c82]">
                                    Untuk berganti pakaian dan mengeringkan tubuh
                                    setelah melukat di pancoran.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 border-b border-[#eee9df] pb-4">
                            <x-fas-check-circle class="mt-0.5 h-5 w-5 shrink-0 text-[#b18b43]" />
                            <div>
                                <h4 class="text-sm font-semibold text-[#19483d]">
                                    Kantong / Tas Tahan Air
                                </h4>
                                <p class="mt-1 text-xs leading-relaxed text-[#858c82]">
                                    Untuk memisahkan pakaian atau kain yang basah
                                    dari barang bawaan lainnya.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <x-fas-check-circle class="mt-0.5 h-5 w-5 shrink-0 text-[#b18b43]" />
                            <div>
                                <h4 class="text-sm font-semibold text-[#19483d]">
                                    Perlengkapan Mandi Secukupnya
                                </h4>
                                <p class="mt-1 text-xs leading-relaxed text-[#858c82]">
                                    Jika diperlukan untuk membilas atau membersihkan
                                    diri di area yang tersedia dengan tetap
                                    memperhatikan etika tempat suci.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <div class="mt-8 flex items-start gap-3 rounded-xl border border-[#e5dfd1] bg-[#eeeadd] p-5"
                data-aos="fade-up"
                data-aos-delay="350">
                <x-fas-circle-info class="mt-0.5 h-5 w-5 shrink-0 text-[#b18b43]" />
                <p class="text-xs leading-relaxed text-[#69756d]">
                    Pastikan seluruh perlengkapan telah disiapkan sebelum
                    berkunjung. Tetap jaga kebersihan dan hormati aturan
                    yang berlaku di kawasan suci Tadah Uwuk.
                </p>
            </div>

        </div>

    </div>
</section>

<!-- PANDUAN PENGLUKATAN -->
<section id="panduan" class="bg-[#19483d] px-6 py-20 md:py-28">
    <div class="mx-auto grid max-w-6xl gap-12 md:grid-cols-[3fr_2fr] md:items-center">

        <div>
            <p class="text-[15px] font-bold uppercase tracking-widest text-[#d9ae55]">
                Panduan Prosesi
            </p>

            <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-[#f4f1e8] md:text-4xl">
                Jalani setiap tahap<br>
                dengan <span class="text-[#d9ae55]">kesadaran.</span>
            </h2>

            <div class="mt-9">
                {{-- 1. TAMPILAN DESKTOP & TABLET (SVG UTUH - Anti Kepotong) --}}
                <svg
                    class="hidden h-auto w-full overflow-visible sm:block"
                    viewBox="0 0 740 520"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    {{-- TALI ALUR BERKELOK: 1 -> 2 -> belok kanan ke 3 -> kiri ke 4 -> belok kiri ke 5 -> kanan ke 6 --}}
                    <path
                        d="M 40 24 L 650 24 C 722 24 722 190 650 190 L 40 190 C -32 190 -32 356 40 356 L 390 356"
                        stroke="#d9ae55"
                        stroke-width="2"
                        stroke-linecap="round"
                    />

                    {{-- PANAH ARAH --}}
                    <path d="M 210 18 L 218 24 L 210 30" stroke="#d9ae55" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M 555 18 L 563 24 L 555 30" stroke="#d9ae55" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M 698 102 L 704 110 L 710 102" stroke="#d9ae55" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M 218 184 L 210 190 L 218 196" stroke="#d9ae55" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M -18 268 L -12 276 L -6 268" stroke="#d9ae55" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M 210 350 L 218 356 L 210 362" stroke="#d9ae55" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />

                    {{-- STEP 1 --}}
                    <circle cx="40" cy="24" r="15" fill="#d9ae55" />
                    <text x="40" y="28.5" text-anchor="middle" fill="#ffffff" font-size="13" font-weight="700" font-family="sans-serif">1</text>
                    <foreignObject x="25" y="50" width="315" height="125" style="overflow: visible;">
                        <div xmlns="http://www.w3.org/1999/xhtml" class="pr-4 font-sans">
                            <h3 class="font-display text-base font-bold text-[#f4f1e8]">Persiapan Diri</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#f4f1e8]">
                                Kenakan busana yang sesuai dan persiapkan diri sebelum mengikuti prosesi.
                            </p>
                        </div>
                    </foreignObject>

                    {{-- STEP 2 --}}
                    <circle cx="390" cy="24" r="15" fill="#d9ae55" />
                    <text x="390" y="28.5" text-anchor="middle" fill="#ffffff" font-size="13" font-weight="700" font-family="sans-serif">2</text>
                    <foreignObject x="375" y="50" width="315" height="125" style="overflow: visible;">
                        <div xmlns="http://www.w3.org/1999/xhtml" class="pr-4 font-sans">
                            <h3 class="font-display text-base font-bold text-[#f4f1e8]">Awali dengan Doa</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#f4f1e8]">
                                Menghaturkan canang atau Pejati ke Pelinggih
                            </p>
                        </div>
                    </foreignObject>

                    {{-- STEP 4 (Kiri Baris 2) --}}
                    <circle cx="40" cy="190" r="15" fill="#d9ae55" />
                    <text x="40" y="194.5" text-anchor="middle" fill="#ffffff" font-size="13" font-weight="700" font-family="sans-serif">4</text>
                    <foreignObject x="25" y="216" width="315" height="125" style="overflow: visible;">
                        <div xmlns="http://www.w3.org/1999/xhtml" class="pr-4 font-sans">
                            <h3 class="font-display text-base font-bold text-[#f4f1e8]">Penglukatan Kolam Utama</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#f4f1e8]">
                                Melakukan proses pengelukatan pada kolam utama (5 pancuran) dari kiri ke kanan.
                                
                            </p>
                        </div>
                    </foreignObject>

                    {{-- STEP 3 (Kanan Baris 2) --}}
                    <circle cx="390" cy="190" r="15" fill="#d9ae55" />
                    <text x="390" y="194.5" text-anchor="middle" fill="#ffffff" font-size="13" font-weight="700" font-family="sans-serif">3</text>
                    <foreignObject x="375" y="216" width="315" height="125" style="overflow: visible;">
                        <div xmlns="http://www.w3.org/1999/xhtml" class="pr-4 font-sans">
                            <h3 class="font-display text-base font-bold text-[#f4f1e8]">Bersihkan dan Tenangkan Pikiran</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#f4f1e8]">
                                Melakukan perendaman pada kolam koi (Opsional)
                            </p>
                        </div>
                    </foreignObject>

                    {{-- STEP 5 --}}
                    <circle cx="40" cy="356" r="15" fill="#d9ae55" />
                    <text x="40" y="360.5" text-anchor="middle" fill="#ffffff" font-size="13" font-weight="700" font-family="sans-serif">5</text>
                    <foreignObject x="25" y="382" width="315" height="125" style="overflow: visible;">
                        <div xmlns="http://www.w3.org/1999/xhtml" class="pr-4 font-sans">
                            <h3 class="font-display text-base font-bold text-[#f4f1e8]">Penglukatan Kolam Bawah</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#f4f1e8]">
                                Melakukan proses pengelukatan pada kolam bawah (4 pancuran) dari kanan ke kiri
                            </p>
                        </div>
                    </foreignObject>

                    {{-- STEP 6 --}}
                    <circle cx="390" cy="356" r="15" fill="#d9ae55" />
                    <text x="390" y="360.5" text-anchor="middle" fill="#ffffff" font-size="13" font-weight="700" font-family="sans-serif">6</text>
                    <foreignObject x="375" y="382" width="325" height="125" style="overflow: visible;">
                        <div xmlns="http://www.w3.org/1999/xhtml" class="pr-4 font-sans">
                            <h3 class="font-display text-base font-bold text-[#f4f1e8]">Akhiri dengan Rasa Syukur</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#f4f1e8]">
                                Melakukan persembahyangan sebagai bentuk rasa syukur atas nikmat yang diberikan.
                            </p>
                        </div>
                    </foreignObject>
                </svg>

                {{-- 2. MOBILE --}}
                <div class="relative space-y-6 border-l-2 border-[#d9ae55]/50 pl-6 sm:hidden">
                    <div>
                        <span class="absolute -left-3.5 flex h-7 w-7 items-center justify-center rounded-full bg-[#d9ae55] text-xs font-bold text-white">1</span>
                        <h3 class="font-display font-bold text-[#19483d]">Persiapan Diri</h3>
                        <p class="mt-1 text-sm leading-relaxed text-[#f4f1e8]">Kenakan busana yang sesuai dan persiapkan diri sebelum mengikuti prosesi.</p>
                    </div>
                    <div>
                        <span class="absolute -left-3.5 flex h-7 w-7 items-center justify-center rounded-full bg-[#d9ae55] text-xs font-bold text-white">2</span>
                        <h3 class="font-display font-bold text-[#19483d]">Awali dengan Doa</h3>
                        <p class="mt-1 text-sm leading-relaxed text-[#f4f1e8]">Ikuti arahan dan tata cara sesuai kepercayaan serta ketentuan setempat.</p>
                    </div>
                    <div>
                        <span class="absolute -left-3.5 flex h-7 w-7 items-center justify-center rounded-full bg-[#d9ae55] text-xs font-bold text-white">3</span>
                        <h3 class="font-display font-bold text-[#19483d]">Bersihkan dan Tenangkan Pikiran</h3>
                        <p class="mt-1 text-sm leading-relaxed text-[#f4f1e8]">Melakukan perendaman pada kolam koi (Opsional)</p>
                    </div>
                    <div>
                        <span class="absolute -left-3.5 flex h-7 w-7 items-center justify-center rounded-full bg-[#d9ae55] text-xs font-bold text-white">4</span>
                        <h3 class="font-display font-bold text-[#19483d]">Penglukatan Kolam Utama</h3>
                        <p class="mt-1 text-sm leading-relaxed text-[#f4f1e8]">Melakukan proses pengelukatan pada kolam utama (5 pancuran) dari kiri ke kanan.</p>
                    </div>
                    <div>
                        <span class="absolute -left-3.5 flex h-7 w-7 items-center justify-center rounded-full bg-[#d9ae55] text-xs font-bold text-white">5</span>
                        <h3 class="font-display font-bold text-[#19483d]">Pengelukatan Kolam Bawah</h3>
                        <p class="mt-1 text-sm leading-relaxed text-[#f4f1e8]">Melakukan proses pengelukatan pada kolam bawah (4 pancuran) dari kanan ke kiri</p>
                    </div>
                    <div>
                        <span class="absolute -left-3.5 flex h-7 w-7 items-center justify-center rounded-full bg-[#d9ae55] text-xs font-bold text-white">6</span>
                        <h3 class="font-display font-bold text-[#19483d]">Akhiri dengan Rasa Syukur</h3>
                        <p class="mt-1 text-sm leading-relaxed text-[#f4f1e8]">Melakukan persembahyangan sebagai bentuk rasa syukur atas nikmat yang diberikan.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CAROUSEL FOTO -->
        <div id="panduan-carousel"
            class="relative h-[350px] overflow-hidden rounded-2xl shadow-xl md:h-[550px]">

            <div id="panduan-track"
                class="flex h-full transition-transform duration-500 ease-in-out"
                style="touch-action: pan-y;">

                <div class="h-full w-full shrink-0">
                    <img src="{{ asset('images/panduan-penglukatan.jpg') }}"
                        alt="Suasana prosesi penglukatan"
                        class="h-full w-full object-cover">
                </div>

                <div class="h-full w-full shrink-0">
                    <img src="{{ asset('images/tadahuwuk-carousel3.jpeg') }}"
                        alt="Suasana penglukatan"
                        class="h-full w-full object-cover">
                </div>

                <div class="h-full w-full shrink-0">
                    <img src="{{ asset('images/tadahuwuk-carousel2.jpeg') }}"
                        alt="Suasana penglukatan"
                        class="h-full w-full object-cover">
                </div>

            </div>

            <button type="button"
                id="panduan-prev"
                aria-label="Foto sebelumnya"
                class="absolute left-4 top-1/2 z-10 -translate-y-1/2 rounded-full bg-black/40 p-3 text-white transition hover:bg-black/60">
                <x-fas-arrow-left class="h-4 w-4" />
            </button>

            <button type="button"
                id="panduan-next"
                aria-label="Foto berikutnya"
                class="absolute right-4 top-1/2 z-10 -translate-y-1/2 rounded-full bg-black/40 p-3 text-white transition hover:bg-black/60">
                <x-fas-arrow-right class="h-4 w-4" />
            </button>

            <div id="panduan-dots"
                class="absolute bottom-5 left-1/2 z-10 flex -translate-x-1/2 gap-2">

                <button type="button" aria-label="Foto 1"
                    class="h-2 w-6 rounded-full bg-white transition-all"></button>

                <button type="button" aria-label="Foto 2"
                    class="h-2 w-2 rounded-full bg-white/50 transition-all"></button>

                <button type="button" aria-label="Foto 2"
                    class="h-2 w-2 rounded-full bg-white/50 transition-all"></button>
            </div>
        </div>
    </div>
</section>

<!-- CTA TIKET -->
<section id="tiket" class="bg-[#f4f1e8] px-6 py-30 md:py-28 ">
    <div class="relative mx-auto flex min-h-[300px] max-w-6xl flex-col justify-center gap-8 overflow-hidden bg-[#204e42] px-8 py-30 text-white md:flex-row md:items-center md:justify-between md:px-16">
        <div class="pointer-events-none absolute -top-32 left-1/4 h-80 w-80 rounded-full border-[35px] border-white/[0.04]"></div>
        <div class="relative max-w-lg">
            <h2 class="font-display text-3xl font-bold leading-tight md:text-5xl">
                Temukan ruang<br>
                hening Anda.
            </h2>
            <p class="mt-5 text-xs leading-relaxed text-white/60">
                Pilih waktu kunjungan, selesaikan pembayaran,
                dan dapatkan e-ticket dalam hitungan menit.
            </p>
        </div>
        <a href="{{ route('tiket.create') }}"
            class="relative inline-block self-center animate-pulse bg-[#f4f1e8] px-6 py-4 text-xs font-bold text-[#19483d] transition hover:scale-105 hover:bg-[#e5bd65]">
            Pesan tiket sekarang →
        </a>
    </div>
</section>

<!-- KONTAK -->
<section id="kontak" class="bg-[#123e33] px-6 py-20">
    <div class="mx-auto max-w-6xl">
        <div class="mt-8 grid gap-10 md:grid-cols-2 md:items-center">
            <div class="space-y-7 text-xl text-white">
                <h2 class="font-display text-2xl font-bold text-[#b18b43]">
                    Kontak Kami
                </h2>

                <div class="flex gap-4">
                    <span><x-fab-whatsapp class="w-6 h-6 text-[#d9ae55]" /></span>
                    <a href="https://wa.me/6251081757587" target="_blank"
                        class="transition hover:text-[#d9ae55]">
                        +62 510 817 575 87
                    </a>
                </div>

                <div class="flex gap-4">
                    <span><x-fab-instagram class="w-6 h-6 text-[#d9ae55]" /></span>
                    <a href="https://www.instagram.com/tadahuwuk/" target="_blank"
                        class="transition hover:text-[#d9ae55]">
                        @tadahuwuk
                    </a>
                </div>

                <div class="flex gap-4">
                    <span><x-fab-tiktok class="h-6 w-6 text-[#d9ae55]" /></span>
                    <a href="https://www.tiktok.com/@tadahuwuk" target="_blank"
                        class="transition hover:text-[#d9ae55]">
                        @tadahuwuk
                    </a>
                </div>

                <div class="flex gap-4">
                    <span><x-fas-location-dot class="w-6 h-6 text-[#d9ae55]" /></span>
                    <a href="https://maps.app.goo.gl/Bcf8tux2NFLMtzCP9"
                        target="_blank"
                        class="max-w-xs transition hover:text-[#d9ae55]">
                        G925+9C8 Br. Umananyar, Nyalian,
                        Kec. Banjarangkan, Kabupaten Klungkung,
                        Bali 80752
                    </a>
                </div>
            </div>
            <div class="min-h-[230px] overflow-hidden bg-[#e5e5df]">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3946.0019177474383!2d115.35537847501308!3d-8.499192891542444!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd217e467946b27%3A0x64336bfc15c36bb0!2sThe%20Tadah%20Uwuk%20Waterfall%20and%20Canyon%20view!5e0!3m2!1sen!2sid!4v1795932691552!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONI -->
<section id="testimoni" class="bg-[#f4f1e8] px-6 py-16" >
    <div class="mx-auto max-w-6xl">
        <h2 class="font-display text-2xl font-bold text-[#19483d]">
            Testimoni
        </h2>
        <div class="mt-8 grid gap-12 md:grid-cols-2 md:items-center">
            <!-- DAFTAR TESTIMONI -->
            <div class="max-h-[500px] space-y-4 overflow-y-auto pr-2">
                @forelse ($ulasan as $item)
                    <div class="rounded-xl bg-white p-5">
                        <div class="flex items-center gap-3">
                            <span class="text-xl text-[#19483d]">
                                <x-fas-user-circle class="w-6 h-6" />
                            </span>

                            <span class="text-base font-semibold text-[#19483d]">
                                {{ $item->nama_pengunjung }}
                            </span>
                        </div>

                        <p class="mt-2 text-xl text-[#d9ae55]">
                            @for ($i = 1; $i <= 5; $i++)
                                {{ $i <= $item->rating ? '★' : '☆' }}
                            @endfor
                        </p>

                        <p class="text-xl text-[#53675d]">
                            {{ $item->komentar }}
                        </p>
                    </div>
                @empty
                    <div class="rounded-xl bg-white p-5 text-center">
                        <p class="text-sm text-[#899087]">
                            Belum ada testimoni. Jadilah yang pertama berbagi pengalaman!
                        </p>
                    </div>
                @endforelse
            </div>

            
            <!-- FORM ULASAN -->
            <div class="mx-auto w-full max-w-md rounded-2xl border border-[#b9b6a9] bg-[#f4f1e8] p-7 shadow-lg">

                <h3 class="font-display text-2xl font-bold text-[#19483d]">
                    Bagikan Pengalaman
                </h3>

                @if (session('success'))
                    <div class="mt-4 rounded-xl bg-[#dce8d9] p-3 text-sm text-[#19483d]">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('ulasan.store') }}" method="POST">
                    @csrf

                    <p class="mt-5 text-sm uppercase text-[#899087]">
                        Nama
                    </p>

                    <input
                        type="text"
                        name="nama_pengunjung"
                        value="{{ old('nama_pengunjung') }}"
                        placeholder="Nama Anda"
                        maxlength="100"
                        required
                        class="mt-2 w-full rounded-full border-0 bg-white px-4 py-3 text-sm outline-none focus:ring-1 focus:ring-[#789477]"
                    >

                    @error('nama_pengunjung')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-5 text-sm uppercase text-[#899087]">
                        Rating
                    </p>

                    <div class="mt-2 flex justify-center gap-4 text-3xl text-[#d9ae55]">
                        @for ($i = 1; $i <= 5; $i++)
                            <label class="cursor-pointer">
                                <input
                                    type="radio"
                                    name="rating"
                                    value="{{ $i }}"
                                    class="peer sr-only"
                                    {{ old('rating') == $i ? 'checked' : '' }}
                                    required
                                >

                                <span class="star opacity-40 transition">★</span>
                            </label>
                        @endfor
                    </div>

                    @error('rating')
                        <p class="mt-1 text-center text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-5 text-sm uppercase text-[#899087]">
                        Komentar
                    </p>

                    <textarea
                        name="komentar"
                        rows="3"
                        placeholder="Ceritakan pengalaman Anda..."
                        required
                        class="mt-2 w-full resize-none rounded-xl border-0 bg-white p-4 text-sm outline-none focus:ring-1 focus:ring-[#789477]"
                    >{{ old('komentar') }}</textarea>

                    @error('komentar')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <button
                        type="submit"
                        class="mt-4 w-full rounded-full bg-[#648365] py-3 text-xs font-semibold text-white transition hover:bg-[#456b4b]"
                    >
                        POSTING
                    </button>

                    <p class="mt-3 text-center text-[10px] text-[#899087]">
                        Terima kasih telah berbagi pengalaman bersama kami.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="border-t border-[#e6e1d5] bg-[#f4f1e8] px-6 py-7">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 text-xl text-[#61756a] md:flex-row">
        <a href="#beranda" class="flex items-center gap-3 font-display font-bold">
            <image src="{{ asset('images/logo-coklat.png') }}"
                alt="Logo Tadah Uwuk"
                class="h-15 w-15 object-cover">
            Tadah Uwuk
        </a>
        <p class="text-[15px] text-[#a2a398]">
            Menjaga tradisi, menghormati kesucian.
        </p>
        <p class="text-[15px] text-[#a2a398]">
            © 2026 Tadah Uwuk. All rights reserved.
        </p>
    </div>
</footer>

<script>

const hero = document.getElementById('beranda');
const background = document.getElementById('hero-parallax');

let ticking = false;

function updateParallax() {
    const scrollPosition = window.scrollY;
    const heroHeight = hero.offsetHeight;

    if (scrollPosition <= heroHeight) {
        const movement = scrollPosition * 0.55;

        background.style.transform = `translate3d(0, ${movement}px, 0) scale(1.1)`;
    }

    ticking = false;
}

window.addEventListener('scroll', () => {
    if (!ticking) {
        window.requestAnimationFrame(updateParallax);
        ticking = true;
    }
}, { passive: true });

// Inisialisasi carousel panduan
const initPanduanCarousel = function () {
    const carousel = document.getElementById('panduan-carousel');

    if (!carousel || carousel.dataset.initialized) return;

    carousel.dataset.initialized = 'true';

    const track = document.getElementById('panduan-track');
    const slides = track.children;
    const dots = document.querySelectorAll('#panduan-dots button');
    const prev = document.getElementById('panduan-prev');
    const next = document.getElementById('panduan-next');

    let currentSlide = 0;
    let startX = 0;
    let autoSlide;

    function showSlide(index) {
        currentSlide = (index + slides.length) % slides.length;

        track.style.transform = `translateX(-${currentSlide * 100}%)`;

        dots.forEach(function (dot, i) {
            dot.classList.toggle('w-6', i === currentSlide);
            dot.classList.toggle('w-2', i !== currentSlide);
            dot.classList.toggle('bg-white', i === currentSlide);
            dot.classList.toggle('bg-white/50', i !== currentSlide);
        });
    }

    function startAutoSlide() {
        clearInterval(autoSlide);

        autoSlide = setInterval(function () {
            showSlide(currentSlide + 1);
        }, 4000);
    }

    prev.addEventListener('click', function () {
        showSlide(currentSlide - 1);
        startAutoSlide();
    });

    next.addEventListener('click', function () {
        showSlide(currentSlide + 1);
        startAutoSlide();
    });

    dots.forEach(function (dot, index) {
        dot.addEventListener('click', function () {
            showSlide(index);
            startAutoSlide();
        });
    });

    carousel.addEventListener('pointerdown', function (event) {
        startX = event.clientX;
    });

    carousel.addEventListener('pointerup', function (event) {
        const distance = event.clientX - startX;

        if (Math.abs(distance) > 50) {
            showSlide(currentSlide + (distance < 0 ? 1 : -1));
            startAutoSlide();
        }
    });

    startAutoSlide();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPanduanCarousel);
} else {
    initPanduanCarousel();
}


// Rating bintang interaktif
    document.querySelectorAll('input[name="rating"]').forEach((radio) => {
        radio.addEventListener('change', function () {
            const selectedRating = Number(this.value);

            document.querySelectorAll('input[name="rating"]').forEach((item) => {
                const star = item.nextElementSibling;

                if (Number(item.value) <= selectedRating) {
                    star.classList.remove('opacity-40');
                    star.classList.add('opacity-100');
                } else {
                    star.classList.remove('opacity-100');
                    star.classList.add('opacity-40');
                }
            });
        });
    });
</script>
@endsection
