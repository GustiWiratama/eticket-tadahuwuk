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
                Pesan tiket
            </a>
          
            <!-- Auth Pengunjung (Desktop) -->
            @auth('pengunjung')
                <div class="relative" data-visitor-menu>
                    <button type="button" aria-label="Menu akun" aria-haspopup="true" aria-expanded="false" data-visitor-menu-button
                        class="hidden text-xl text-[#f5f0e6] transition hover:text-[#e5bd65] md:block">
                        <x-fas-user class="w-6 h-6" />
                    </button>
                    <div data-visitor-menu-panel
                        class="absolute right-0 top-full z-50 mt-3 hidden min-w-[190px] rounded-xl border border-[#d8d2c4] bg-[#f4f1e8] py-2 shadow-lg">
                        <p class="px-4 py-2 text-sm font-semibold text-[#19483d]" title="{{ auth('pengunjung')->user()->nama_lengkap }}">
                            {{ auth('pengunjung')->user()->nama_lengkap }}
                        </p>
                        <div class="my-1 border-t border-[#d8d2c4]"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm font-semibold text-[#173f35] transition hover:bg-[#e5bd65]/20 hover:text-[#19483d]">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" aria-label="Masuk" class="hidden text-xl md:block hover:text-[#e5bd65]">
                    <x-fas-user class="w-6 h-6" />
                </a>
            @endauth
        </div>

        <!-- Tombol Aksi Mobile -->
        <div class="flex items-center gap-3 md:hidden">
            <a href="{{ route('tiket.create') }}"
                class="bg-[#e5bd65] px-3 py-1.5 text-xs font-semibold text-[#173f35] transition hover:bg-[#f0d18a]">
                Pesan tiket
            </a>
            @auth('pengunjung')
                <div class="relative" data-visitor-menu>
                    <button type="button" aria-label="Menu akun" aria-haspopup="true" aria-expanded="false" data-visitor-menu-button
                        class="text-xl text-[#f5f0e6] transition hover:text-[#e5bd65]">
                        <x-fas-user class="w-6 h-6" />
                    </button>
                    <div data-visitor-menu-panel
                        class="absolute right-0 top-full z-50 mt-3 hidden min-w-[180px] rounded-xl border border-[#d8d2c4] bg-[#f4f1e8] py-2 shadow-lg">
                        <p class="px-4 py-2 text-sm font-semibold text-[#19483d]" title="{{ auth('pengunjung')->user()->nama_lengkap }}">
                            {{ auth('pengunjung')->user()->nama_lengkap }}
                        </p>
                        <div class="my-1 border-t border-[#d8d2c4]"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm font-semibold text-[#173f35] transition hover:bg-[#e5bd65]/20 hover:text-[#19483d]">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" aria-label="Masuk" class="text-xl hover:text-[#e5bd65]">
                    <x-fas-user class="w-6 h-6" />
                </a>
            @endauth
        </div>
        </div>
    </div>
</nav>

<script>
    (function () {
        var menus = document.querySelectorAll('[data-visitor-menu]');
        if (!menus.length) return;

        function closeMenu(menu) {
            var panel = menu.querySelector('[data-visitor-menu-panel]');
            var button = menu.querySelector('[data-visitor-menu-button]');
            if (panel) panel.classList.add('hidden');
            if (button) button.setAttribute('aria-expanded', 'false');
        }

        function openMenu(menu) {
            menus.forEach(function (other) {
                if (other !== menu) closeMenu(other);
            });
            var panel = menu.querySelector('[data-visitor-menu-panel]');
            var button = menu.querySelector('[data-visitor-menu-button]');
            if (panel) panel.classList.remove('hidden');
            if (button) button.setAttribute('aria-expanded', 'true');
        }

        menus.forEach(function (menu) {
            var button = menu.querySelector('[data-visitor-menu-button]');
            var panel = menu.querySelector('[data-visitor-menu-panel]');
            if (!button || !panel) return;

            button.addEventListener('click', function (event) {
                event.preventDefault();
                var isOpen = !panel.classList.contains('hidden');
                if (isOpen) {
                    closeMenu(menu);
                } else {
                    openMenu(menu);
                }
            });
        });

        document.addEventListener('click', function (event) {
            menus.forEach(function (menu) {
                if (!menu.contains(event.target)) closeMenu(menu);
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' || event.key === 'Esc') {
                menus.forEach(function (menu) {
                    closeMenu(menu);
                });
            }
        });
    })();
</script>
