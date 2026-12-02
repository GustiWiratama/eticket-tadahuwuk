
@extends('layouts.app')

@section('title', 'Tadah Uwuk - Wisata Spiritual Bali')

@section('content')

<!-- NAVBAR -->
<nav class="sticky top-0 z-50 bg-[#073d32] text-[#f5f0e6] shadow-sm">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
        <a href="#beranda" class="flex items-center gap-3">
            <image src="{{ asset('images/logo-putih.png') }}"
                alt="Logo Tadah Uwuk"
                class="h-15 w-15 object-cover">
            <span class="font-display text-2xl font-bold">Tadah Uwuk</span>
        </a>
        <div class="hidden items-center gap-7 text-lg md:flex">
            <a href="#beranda" class="hover:text-[#e5bd65]">Beranda</a>
            <a href="#informasi" class="hover:text-[#e5bd65]">Informasi</a>
            <a href="#panduan" class="hover:text-[#e5bd65]">Panduan</a>
            <a href="#agenda" class="hover:text-[#e5bd65]">Agenda</a>
            <a href="#kontak" class="hover:text-[#e5bd65]">Kontak</a>

            <a href="#tiket"
                class="bg-[#e5bd65] px-4 py-2 text-[#173f35] transition hover:bg-[#f0d18a]">
                Pesan tiket →
            </a>
            <a href="/login" aria-label="Masuk" class="text-xl md:hidden">
                <image src="{{ asset('images/login-icon.png') }}"
                    alt="Logo Tadah Uwuk"
                    class="h-10 w-10 object-cover">
            </a>
            <a href="/login" aria-label="Masuk"
                class="hidden text-xl md:block">
                <image src="{{ asset('images/login-icon.png') }}"
                    alt="Logo Tadah Uwuk"
                    class="h-10 w-10 object-cover">
            </a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section id="beranda"
    class="relative flex min-h-screen items-center overflow-hidden bg-[#153e34]">
    <img src="{{ asset('images/hero-tadah-uwuk.jpg') }}"
        alt="Suasana Pengelukatan Tadah Uwuk"
        class="absolute inset-0 h-full w-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-r from-[#092b25]/90 via-[#092b25]/60 to-transparent"></div>
    <div class="relative mx-auto w-full max-w-7xl px-7 py-24">
        <div class="max-w-xl text-[#f8f4e9]">
            <h1 class="font-display text-4xl font-bold leading-tight md:text-6xl">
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

<!-- INTRODUCTION -->
<section id="informasi" class="bg-[#f4f1e8] px-6 py-20 md:py-28">
    <div class="mx-auto max-w-6xl">
        <div class="grid gap-8 md:grid-cols-2 md:items-start">
            <h2 class="font-display text-3xl font-bold leading-tight text-[#19483d] md:text-5xl">
                Sebuah perjalanan<br>
                untuk <span class="text-[#d9ae55]">menjernihkan.</span>
            </h2>
            <div>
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
        <div class="mt-16 grid gap-10 md:grid-cols-3">
            <div>
                <span class="text-xl text-[#19483d]">♧</span>
                <h3 class="mt-4 font-display text-xl font-bold text-[#19483d]">
                    Air suci alami
                </h3>
                <p class="mt-2 text-xs leading-relaxed text-[#899087]">
                    Bersumber dari alam yang dijaga sebagai bagian
                    dari tradisi penyucian.
                </p>
            </div>
            <div>
                <span class="text-xl text-[#19483d]">♧</span>
                <h3 class="mt-4 font-display text-xl font-bold text-[#19483d]">
                    Ritual Penuh Makna
                </h3>
                <p class="mt-2 text-xs leading-relaxed text-[#899087]">
                    Pengalaman spiritual yang mengajak untuk
                    lebih sadar dan menghargai diri.
                </p>
            </div>
            <div>
                <span class="text-xl text-[#19483d]">♧</span>
                <h3 class="mt-4 font-display text-xl font-bold text-[#19483d]">
                    Kunjungan nyaman
                </h3>
                <p class="mt-2 text-xs leading-relaxed text-[#899087]">
                    Informasi dan tata cara kunjungan tersedia
                    untuk membantu perjalanan wisata.
                </p>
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
            <div class="mt-10 max-w-md divide-y divide-white/10">
                <div class="flex items-center gap-5 py-4">
                    <span class="text-xs text-[#e5bd65]">04 Apr</span>
                    <span class="font-display text-lg">Purnama Kadasa</span>
                </div>
                <div class="flex items-center gap-5 py-4">
                    <span class="text-xs text-[#e5bd65]">12 Apr</span>
                    <span class="font-display text-lg">Tilem Kadasa</span>
                </div>
                <div class="flex items-center gap-5 py-4">
                    <span class="text-xs text-[#e5bd65]">01 Sep</span>
                    <span class="font-display text-lg">Pagerwesi</span>
                </div>
                <div class="flex items-center gap-5 py-4">
                    <span class="text-xs text-[#e5bd65]">02 Okt</span>
                    <span class="font-display text-lg">Purnama Kadasa</span>
                </div>
            </div>
            <p class="mt-4 text-xs text-white/40">
                *Jadwal di atas merupakan data contoh.
            </p>
        </div>

        <!-- STATUS KEPADATAN -->
        <div class="mx-auto w-full max-w-sm">
            <p class="mb-5 text-sm leading-relaxed text-white/50">
                Periksa kondisi kawasan sebelum berkunjung
                agar perjalanan lebih nyaman.
            </p>
            <div class="bg-[#f4f1e8] p-6 text-[#19483d] shadow-xl">
                <p class="text-[9px] font-bold uppercase tracking-widest">
                    ● Kepadatan saat ini
                </p>
                <h3 class="mt-4 font-display text-3xl">
                    Sedang
                </h3>
                <div class="mt-4 h-2 overflow-hidden rounded-full bg-stone-300">
                    <div class="h-full w-1/2 rounded-full bg-[#d9ae55]"></div>
                </div>
                <p class="mt-4 text-[10px] text-[#899087]">
                    Estimasi jumlah pengunjung di area wisata.
                </p>
                <p class="mt-3 text-[9px] text-[#899087]">
                    *Status merupakan data sementara.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- PANDUAN PENGLUKATAN -->
<section id="panduan" class="bg-[#f4f1e8]">
    <div class="grid md:grid-cols-[3fr_2fr]">
        <div class="px-7 py-16 md:px-12 md:py-20">
            <p class="text-[15px] font-bold uppercase tracking-widest text-[#b18b43]">
                Panduan Prosesi
            </p>
            <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-[#19483d]">
                Jalani setiap tahap<br>
                dengan <span class="text-[#d9ae55]">kesadaran.</span>
            </h2>
            <div class="mt-9 grid gap-x-8 gap-y-7 sm:grid-cols-2">
                <div>
                    <span class="text-s text-[#d9ae55]">1.</span>
                    <h3 class="mt-1 font-display font-bold text-[#19483d]">
                        Persiapan Diri
                    </h3>
                    <p class="mt-2 text-s leading-relaxed text-[#858c82]">
                        Kenakan busana yang sesuai dan persiapkan
                        diri sebelum mengikuti prosesi.
                    </p>
                </div>
                <div>
                    <span class="text-s text-[#d9ae55]">4.</span>
                    <h3 class="mt-1 font-display font-bold text-[#19483d]">
                        Jalani Prosesi Melukat
                    </h3>
                    <p class="mt-2 text-s leading-relaxed text-[#858c82]">
                        Ikuti arahan pemandu dan sesuaikan
                        dengan aturan yang berlaku.
                    </p>
                </div>
                <div>
                    <span class="text-s text-[#d9ae55]">2.</span>
                    <h3 class="mt-1 font-display font-bold text-[#19483d]">
                        Awali dengan Doa
                    </h3>
                    <p class="mt-2 text-s leading-relaxed text-[#858c82]">
                        Ikuti arahan dan tata cara sesuai
                        kepercayaan serta ketentuan setempat.
                    </p>
                </div>
                <div>
                    <span class="text-s text-[#d9ae55]">5.</span>
                    <h3 class="mt-1 font-display font-bold text-[#19483d]">
                        Tenangkan Pikiran
                    </h3>
                    <p class="mt-2 text-s leading-relaxed text-[#858c82]">
                        Luangkan waktu untuk menikmati suasana
                        dan merenungkan pengalaman.
                    </p>
                </div>
                <div>
                    <span class="text-s text-[#d9ae55]">3.</span>
                    <h3 class="mt-1 font-display font-bold text-[#19483d]">
                        Dekati Air Suci
                    </h3>
                    <p class="mt-2 text-s leading-relaxed text-[#858c82]">
                        Dengarkan arahan dan jaga kebersihan
                        area selama prosesi berlangsung.
                    </p>
                </div>

                <div>
                    <span class="text-s text-[#d9ae55]">6.</span>
                    <h3 class="mt-1 font-display font-bold text-[#19483d]">
                        Akhiri dengan Rasa Syukur
                    </h3>
                    <p class="mt-2 text-s leading-relaxed text-[#858c82]">
                        Selesaikan ritual sesuai arahan dan
                        hormati lingkungan sekitar.
                    </p>
                </div>
            </div>
        </div>
        <div class="min-h-[350px]">
            <img src="{{ asset('images/panduan-penglukatan.jpg') }}"
                alt="Suasana prosesi penglukatan"
                class="h-[650px] min-h-[350px] w-full object-cover">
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
        <a href="/login"
            class="relative inline-block self-start bg-[#f4f1e8] px-6 py-4 text-xs font-bold text-[#19483d] transition hover:bg-[#e5bd65]">
            Pesan tiket sekarang →
        </a>
    </div>
</section>

<!-- KONTAK -->
<section id="kontak" class="bg-[#f4f1e8] px-6 py-20">
    <div class="mx-auto max-w-6xl">
        <div class="mt-8 grid gap-10 md:grid-cols-2 md:items-center">
            <div class="space-y-7 text-xl text-[#53675d]">
                <h2 class="font-display text-2xl font-bold text-[#19483d]">
                    Kontak Kami
                </h2>
                <div class="flex gap-4">
                    <span>◉</span>
                    <p>+62 510 817 575 87</p>
                </div>
                <div class="flex gap-4">
                    <span>◎</span>
                    <p>@tadahuwuk</p>
                </div>
                <div class="flex gap-4">
                    <span>⌖</span>
                    <p class="max-w-xs">
                        G925+9C8 Br. Umananyar, Nyalian,
                        Kec. Banjarangkan, Kabupaten Klungkung,
                        Bali 80752
                    </p>
                </div>
            </div>
            <div class="min-h-[230px] overflow-hidden bg-[#e5e5df]">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3946.0019177474383!2d115.35537847501308!3d-8.499192891542444!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd217e467946b27%3A0x64336bfc15c36bb0!2sThe%20Tadah%20Uwuk%20Waterfall%20and%20Canyon%20view!5e0!3m2!1sen!2sid!4v1795932691552!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONI -->
<section class="bg-[#f4f1e8] px-6 py-16">
    <div class="mx-auto max-w-6xl">
        <h2 class="font-display text-2xl font-bold text-[#19483d]">
            Testimoni
        </h2>
        <div class="mt-8 grid gap-12 md:grid-cols-2 md:items-center">
            <!-- DAFTAR TESTIMONI -->
            <div class="space-y-4">
                <div class="rounded-xl bg-white p-5">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">◉</span>
                        <span class="text-sm font-semibold text-[#19483d]">gerraldfincent</span>
                    </div>
                    <p class="mt-2 text-sm text-[#d9ae55]">★★★★★</p>
                    <p class="text-xs text-[#53675d]">Menarik nih</p>
                </div>
                <div class="rounded-xl bg-white p-5">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">◉</span>
                        <span class="text-sm font-semibold text-[#19483d]">gustutcogan</span>
                    </div>
                    <p class="mt-2 text-sm text-[#d9ae55]">★★★★★</p>
                    <p class="text-xs text-[#53675d]">Tempatnya sejuk</p>
                </div>
                <div class="rounded-xl bg-white p-5">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">◉</span>
                        <span class="text-sm font-semibold text-[#19483d]">Johndoe</span>
                    </div>
                    <p class="mt-2 text-sm text-[#d9ae55]">★★★★★</p>
                    <p class="text-xs text-[#53675d]">Warganya ramah banget</p>
                </div>
            </div>

            <!-- FORM ULASAN -->
            <div class="mx-auto w-full max-w-md rounded-2xl border border-[#b9b6a9] bg-[#f4f1e8] p-7 shadow-lg">
                <h3 class="font-display text-2xl font-bold text-[#19483d]">
                    Bagikan Pengalaman
                </h3>
                <p class="mt-5 text-[9px] uppercase text-[#899087]">
                    Nama
                </p>
                <input type="text"
                    placeholder="Nama Anda"
                    class="mt-2 w-full rounded-full border-0 bg-white px-4 py-3 text-sm outline-none focus:ring-1 focus:ring-[#789477]">
                <p class="mt-5 text-[9px] uppercase text-[#899087]">
                    Rating
                </p>

                <div class="mt-2 flex justify-center gap-4 text-2xl text-[#d9ae55]">
                    <span>☆</span>
                    <span>☆</span>
                    <span>☆</span>
                    <span>☆</span>
                    <span>☆</span>
                </div>
                <p class="mt-5 text-[9px] uppercase text-[#899087]">
                    Komentar
                </p>
                <textarea rows="3"
                    placeholder="Ceritakan pengalaman Anda..."
                    class="mt-2 w-full resize-none rounded-xl border-0 bg-white p-4 text-sm outline-none focus:ring-1 focus:ring-[#789477]"></textarea>
                <button type="button"
                    class="mt-4 w-full rounded-full bg-[#648365] py-3 text-xs font-semibold text-white transition hover:bg-[#456b4b]">
                    POSTING
                </button>
                <p class="mt-3 text-center text-[10px] text-[#899087]">
                    Formulir ini belum terhubung ke database.
                </p>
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

@endsection
