<?php

namespace App\Providers\Filament;

use App\Filament\TadahuwukPetugas\Pages\DashboardAdmin;
use App\Filament\TadahuwukPetugas\Pages\DataTiket;
use App\Filament\TadahuwukPetugas\Pages\InputKodeTiket;
use App\Filament\TadahuwukPetugas\Pages\PesanTiket;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class TadahuwukPetugasPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('tadahuwuk-petugas')
            ->path('tadahuwuk-petugas')
            ->spa()
            ->brandName('Tadah Uwuk')
            ->login()
            ->colors([
                'primary' => Color::hex('#073D32'),
            ])
            ->viteTheme('resources/css/filament/tadahuwuk-petugas/theme.css')
            ->sidebarFullyCollapsibleOnDesktop()
            ->navigationGroups([
                NavigationGroup::make('Menu Utama')
                    ->collapsible(false),
            ])
            ->pages([
                DashboardAdmin::class,
                DataTiket::class,
                InputKodeTiket::class,
                PesanTiket::class,
            ])
            // 1. Load Google Fonts & CSS tombol toggle sidebar permanen di desktop
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => Blade::render('
                    <link rel="preconnect" href="https://fonts.googleapis.com">
                    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@500;600;700&family=Open+Sans:wght@400;500;600;700&family=Young+Serif&display=swap" rel="stylesheet">
                    <style>
                        .tu-topbar-brand-wrap {
                            display: flex;
                            align-items: center;
                            gap: 12px;
                        }

                        .tu-sidebar-toggle-btn {
                            display: none;
                            align-items: center;
                            justify-content: center;
                            width: 34px;
                            height: 34px;
                            padding: 0;
                            border: 1px solid #e5e1d8;
                            border-radius: 8px;
                            background-color: #ffffff;
                            color: #13332b;
                            cursor: pointer;
                            flex-shrink: 0;
                            transition: background-color 0.15s ease, border-color 0.15s ease;
                        }

                        .tu-sidebar-toggle-btn:hover {
                            background-color: #f6f4ef;
                            border-color: #d6cfc2;
                        }

                        @media (min-width: 1024px) {
                            .tu-sidebar-toggle-btn {
                                display: inline-flex;
                            }

                            /* Sembunyikan tombol buka/tutup bawaan Filament di desktop */
                            .fi-topbar .fi-topbar-open-collapse-sidebar-btn,
                            .fi-topbar .fi-topbar-close-collapse-sidebar-btn,
                            .fi-topbar .fi-topbar-open-sidebar-btn,
                            .fi-topbar .fi-topbar-close-sidebar-btn,
                            .fi-topbar button:not(.tu-sidebar-toggle-btn)[x-on\:click*="$store.sidebar"] {
                                display: none !important;
                            }
                        }

                        /* Tampilan halaman login petugas mengikuti panel pengelola */
                        .fi-body:has(.fi-simple-layout) {
                            font-family: "Open Sans", sans-serif !important;
                            background-color: #f5f0e6 !important;
                        }

                        .fi-simple-main {
                            background-color: #ffffff !important;
                            border-radius: 12px !important;
                            border: 1px solid #e8e5dd !important;
                            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
                        }

                        .fi-simple-main .fi-logo,
                        .fi-simple-main .fi-simple-header-heading {
                            font-family: "Open Sans", sans-serif !important;
                            font-weight: 700 !important;
                            color: #09090b !important;
                        }

                        .fi-simple-main .fi-input-wrp:not(.fi-invalid):focus-within {
                            box-shadow: 0 0 0 2px #073D32 !important;
                        }

                        .fi-simple-main button[type="submit"] {
                            background-color: #073D32 !important;
                            border-color: #073D32 !important;
                            color: #ffffff !important;
                        }

                        .fi-simple-main button[type="submit"]:hover {
                            background-color: #245342 !important;
                        }
                    </style>
                ')
            )
            // 2. Logo & Judul di Atas Sidebar
            ->renderHook(
                PanelsRenderHook::SIDEBAR_NAV_START,
                fn (): string => Blade::render('
                    <div class="tu-sidebar-brand">
                        <img src="{{ asset(\'images/logo-putih.png\') }}" alt="Logo Tadah Uwuk">
                        <h2>Tadah Uwuk</h2>
                        <p>ADMIN E-TIKET</p>
                    </div>
                ')
            )
            // 3. Tombol Hamburger Permanen + Judul Brand di Kiri Topbar
            ->renderHook(
                PanelsRenderHook::TOPBAR_START,
                fn (): string => Blade::render('
                    <div class="tu-topbar-brand-wrap">
                        <button
                            type="button"
                            x-data
                            x-on:click="$store.sidebar.isOpen ? $store.sidebar.close() : $store.sidebar.open()"
                            class="tu-sidebar-toggle-btn"
                            title="Buka / Tutup Sidebar"
                            aria-label="Buka atau tutup sidebar"
                        >
                            <x-heroicon-o-bars-3 style="width: 18px; height: 18px;" />
                        </button>

                        <div class="tu-topbar-brand">
                            <span class="tu-topbar-title">Tadah Uwuk</span>
                            <span class="tu-topbar-subtitle">SPIRITUAL SANCTUARY</span>
                        </div>
                    </div>
                ')
            )
            // 4. Profil Petugas & Tombol Logout di Kanan Topbar
            ->renderHook(
                PanelsRenderHook::TOPBAR_END,
                fn (): string => Blade::render('
                    @php
                        $user = auth()->user();
                        $name = $user?->name ?? \'Petugas Tadah Uwuk\';
                        $role = $user?->role ?? \'Petugas Loket\';
                        $initials = collect(explode(\' \', trim($name)))
                            ->filter()
                            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                            ->take(2)
                            ->join(\'\');
                    @endphp

                    <div class="tu-topbar-profile">
                        <div class="tu-user-pill">
                            <div class="tu-avatar">{{ $initials ?: \'PT\' }}</div>
                            <div class="tu-user-info">
                                <span class="tu-user-name">{{ $name }}</span>
                                <span class="tu-user-role">{{ $role }}</span>
                            </div>
                        </div>

                        <form method="POST" action="{{ filament()->getLogoutUrl() }}" style="margin: 0;">
                            @csrf
                            <button type="submit" class="tu-logout-btn">
                                <x-heroicon-o-arrow-right-on-rectangle style="width: 15px; height: 15px;" />
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                ')
            )
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}