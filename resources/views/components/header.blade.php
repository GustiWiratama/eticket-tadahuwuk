<!-- resources/views/components/header.blade.php -->
<nav class="sticky top-0 z-50 bg-[#073d32] text-[#f5f0e6] shadow-sm">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
        <!-- Link Logo -->
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo-putih.png') }}"
                alt="Logo Tadah Uwuk"
                class="h-15 w-15 object-cover">
            <span class="font-display text-2xl font-bold">Tadah Uwuk</span>
        </a>
        
        <!-- Menu Navigasi -->
        <div class="hidden items-center gap-7 text-lg md:flex">
            <!-- Gunakan url('/')#... agar dari halaman manapun bisa balik ke home -->
            <a href="{{ url('/') }}#beranda" class="hover:text-[#e5bd65]">Beranda</a>
            <a href="{{ url('/') }}#informasi" class="hover:text-[#e5bd65]">Informasi</a>
            <a href="{{ url('/') }}#panduan" class="hover:text-[#e5bd65]">Panduan</a>
            <a href="{{ url('/') }}#agenda" class="hover:text-[#e5bd65]">Agenda</a>
            <a href="{{ url('/') }}#kontak" class="hover:text-[#e5bd65]">Kontak</a>

            <!-- Tombol Tiket -->
            <a href="{{ route('tiket.create') }}"
                class="bg-[#e5bd65] px-4 py-2 text-[#173f35] transition hover:bg-[#f0d18a]">
                Pesan tiket →
            </a>
          
            <!-- Icon Login Desktop -->
            <a href="/login" aria-label="Masuk" class="hidden text-xl md:block">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
            </a>
        </div>

        <!-- Tombol Aksi Mobile -->
        <div class="flex items-center gap-3 md:hidden">
            <a href="{{ route('tiket.create') }}"
                class="bg-[#e5bd65] px-3 py-1.5 text-xs font-semibold text-[#173f35] transition hover:bg-[#f0d18a]">
                Pesan tiket →
            </a>
            <a href="/login" aria-label="Masuk" class="text-xl">
                <img src="{{ asset('images/login-icon.png') }}"
                    alt="Logo Tadah Uwuk"
                    class="h-8 w-8 object-cover">
            </a>
        </div>
        </div>
    </div>
</nav>