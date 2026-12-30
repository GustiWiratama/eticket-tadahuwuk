
<!-- resources/views/components/header.blade.php -->
<nav class="sticky top-0 z-50 bg-[#073d32] text-[#f5f0e6] shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="flex h-16 items-center justify-between gap-2 md:h-20">

            <!-- Hamburger Mobile -->
            <button type="button"
                id="mobile-menu-button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobile-menu"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg transition hover:bg-white/10 hover:text-[#e5bd65] md:hidden">

                <x-fas-bars id="mobile-menu-open-icon" class="h-5 w-5" />
                <x-fas-xmark id="mobile-menu-close-icon" class="hidden h-5 w-5" />
            </button>

            <!-- Logo -->
            <a href="{{ url('/') }}"
                class="flex min-w-0 items-center gap-2 md:gap-3">

                <img src="{{ asset('images/logo-putih.png') }}"
                    alt="Logo Tadah Uwuk"
                    class="h-10 w-10 shrink-0 object-cover md:h-14 md:w-14">

                <span class="truncate font-display text-lg font-bold sm:text-xl md:text-2xl">
                    Tadah Uwuk
                </span>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden items-center gap-7 text-lg md:flex">
                <a href="{{ url('/') }}#beranda" class="transition hover:text-[#e5bd65]">Beranda</a>
                <a href="{{ url('/') }}#agenda" class="transition hover:text-[#e5bd65]">Agenda</a>
                <a href="{{ url('/') }}#informasi" class="transition hover:text-[#e5bd65]">Informasi</a>
                <a href="{{ url('/') }}#panduan" class="transition hover:text-[#e5bd65]">Panduan</a>
                <a href="{{ url('/') }}#kontak" class="transition hover:text-[#e5bd65]">Kontak</a>

                <a href="{{ route('tiket.create') }}"
                    class="rounded-full bg-[#e5bd65] px-4 py-2 text-[#173f35] transition hover:bg-[#f0d18a]">
                    Pesan tiket
                </a>

                @auth('pengunjung')
                    <div class="relative" data-visitor-menu>
                        <button type="button"
                            aria-label="Menu akun"
                            aria-haspopup="true"
                            aria-expanded="false"
                            data-visitor-menu-button
                            class="text-xl transition hover:text-[#e5bd65]">
                            <x-fas-user class="h-6 w-6" />
                        </button>

                        <div data-visitor-menu-panel
                            class="absolute right-0 top-full z-50 mt-3 hidden min-w-[190px] rounded-xl border border-[#d8d2c4] bg-[#f4f1e8] py-2 text-sm text-[#19483d] shadow-lg">

                            <p class="truncate px-4 py-2 font-semibold"
                                title="{{ auth('pengunjung')->user()->nama_lengkap }}">
                                {{ auth('pengunjung')->user()->nama_lengkap }}
                            </p>

                            <div class="my-1 border-t border-[#d8d2c4]"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="block w-full px-4 py-2 text-left font-semibold transition hover:bg-[#e5bd65]/20">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        aria-label="Masuk"
                        class="transition hover:text-[#e5bd65]">
                        <x-fas-user class="h-6 w-6" />
                    </a>
                @endauth
            </div>

            <!-- Tombol Pesan Tiket Mobile -->
            <div class="shrink-0 md:hidden">
                <a href="{{ route('tiket.create') }}"
                    class="inline-flex items-center justify-center rounded-full bg-[#e5bd65] px-3 py-2 text-[11px] font-semibold text-[#173f35] transition hover:bg-[#f0d18a] sm:px-4 sm:text-xs">
                    Pesan tiket
                </a>
            </div>
        </div>

        <!-- Dropdown Menu Mobile -->
        <div id="mobile-menu"
            class="hidden border-t border-white/15 pb-5 pt-3 md:hidden">

            <div class="flex flex-col gap-1 text-sm font-medium">
                <a href="{{ url('/') }}#beranda"
                    class="rounded-lg px-4 py-3 transition hover:bg-white/10 hover:text-[#e5bd65]">
                    Beranda
                </a>

                <a href="{{ url('/') }}#agenda"
                    class="rounded-lg px-4 py-3 transition hover:bg-white/10 hover:text-[#e5bd65]">
                    Agenda
                </a>

                <a href="{{ url('/') }}#informasi"
                    class="rounded-lg px-4 py-3 transition hover:bg-white/10 hover:text-[#e5bd65]">
                    Informasi
                </a>

                <a href="{{ url('/') }}#panduan"
                    class="rounded-lg px-4 py-3 transition hover:bg-white/10 hover:text-[#e5bd65]">
                    Panduan
                </a>

                <a href="{{ url('/') }}#kontak"
                    class="rounded-lg px-4 py-3 transition hover:bg-white/10 hover:text-[#e5bd65]">
                    Kontak
                </a>
            </div>

            <!-- Akun Mobile -->
            <div class="mt-3 border-t border-white/15 pt-3">
                @auth('pengunjung')
                    <div class="px-4 py-2 text-sm font-semibold text-[#e5bd65]">
                        {{ auth('pengunjung')->user()->nama_lengkap }}
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full rounded-lg px-4 py-3 text-left text-sm transition hover:bg-white/10 hover:text-[#e5bd65]">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm transition hover:bg-white/10 hover:text-[#e5bd65]">
                        <x-fas-user class="h-5 w-5" />
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<script>
    (function () {
        const button = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        const openIcon = document.getElementById('mobile-menu-open-icon');
        const closeIcon = document.getElementById('mobile-menu-close-icon');

        if (button && menu && openIcon && closeIcon) {
            function closeMobileMenu() {
                menu.classList.add('hidden');
                openIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');

                button.setAttribute('aria-expanded', 'false');
                button.setAttribute('aria-label', 'Buka menu navigasi');
            }

            button.addEventListener('click', function () {
                const isOpen = !menu.classList.contains('hidden');

                menu.classList.toggle('hidden', isOpen);
                openIcon.classList.toggle('hidden', !isOpen);
                closeIcon.classList.toggle('hidden', isOpen);

                button.setAttribute('aria-expanded', String(!isOpen));
                button.setAttribute(
                    'aria-label',
                    isOpen ? 'Buka menu navigasi' : 'Tutup menu navigasi'
                );
            });

            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', closeMobileMenu);
            });

            document.addEventListener('click', function (event) {
                if (!menu.contains(event.target) && !button.contains(event.target)) {
                    closeMobileMenu();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeMobileMenu();
                }
            });
        }

        // Menu akun desktop
        const menus = document.querySelectorAll('[data-visitor-menu]');

        function closeAccountMenu(menu) {
            const panel = menu.querySelector('[data-visitor-menu-panel]');
            const button = menu.querySelector('[data-visitor-menu-button]');

            if (panel) panel.classList.add('hidden');
            if (button) button.setAttribute('aria-expanded', 'false');
        }

        menus.forEach(function (menu) {
            const button = menu.querySelector('[data-visitor-menu-button]');
            const panel = menu.querySelector('[data-visitor-menu-panel]');

            if (!button || !panel) return;

            button.addEventListener('click', function (event) {
                event.preventDefault();

                const isOpen = !panel.classList.contains('hidden');

                menus.forEach(closeAccountMenu);

                if (!isOpen) {
                    panel.classList.remove('hidden');
                    button.setAttribute('aria-expanded', 'true');
                }
            });
        });

        document.addEventListener('click', function (event) {
            menus.forEach(function (menu) {
                if (!menu.contains(event.target)) {
                    closeAccountMenu(menu);
                }
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                menus.forEach(closeAccountMenu);
            }
        });
    })();
</script>
