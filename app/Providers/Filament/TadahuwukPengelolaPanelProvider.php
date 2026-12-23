<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\TadahuwukPengelola\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsIconAlias;
use Filament\Facades\Filament;

class TadahuwukPengelolaPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
       return $panel
    ->id('tadahuwuk-pengelola')
    ->path('tadahuwuk-pengelola')
    ->spa()
    ->viteTheme('resources/css/filament/tadahuwuk-pengelola/theme.css')
    ->login()
    ->brandName('Tadah Uwuk')
    
    ->userMenu(false)

    ->renderHook(
        PanelsRenderHook::TOPBAR_END,
        function () {
            $user = Filament::auth()->user();

            if (!$user) {
                return new HtmlString('');
            }

            $name = e($user->name);
            $initial = e(mb_strtoupper(mb_substr($user->name, 0, 1)));
            $logoutUrl = e(Filament::getLogoutUrl());
            $csrf = e(csrf_token());

            return new HtmlString('
                <div class="tadah-topbar-profile">

                    <div class="tadah-avatar">
                        ' . $initial . '
                    </div>

                    <div class="tadah-user-info">
                        <span class="tadah-user-name">
                            ' . $name . '
                        </span>
                        <span class="tadah-user-role">
                            Pengelola
                        </span>
                    </div>

                    <div class="tadah-profile-divider"></div>

                    <form method="POST" action="' . $logoutUrl . '">
                        <input type="hidden" name="_token"
                            value="' . $csrf . '">

                        <button type="submit" class="tadah-logout">
                            Logout

                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="18" height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <path d="M10 17l5-5-5-5"/>
                                <path d="M15 12H3"/>
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>

                            </svg>
                        </button>
                    </form>

                </div>
            ');
        }
    )

    ->renderHook(
        PanelsRenderHook::SIDEBAR_NAV_START,
        fn () => new HtmlString('
            <div class="tadah-sidebar-brand">
                <img src="' . asset('images/logo-putih.png') . '"
                    alt="Logo Tadah Uwuk">

                <h2>Tadah Uwuk</h2>

                <p>PENGELOLAAN E-TIKET</p>
            </div>

            <div class="tadah-sidebar-menu-title">
                MENU UTAMA
            </div>
        ')
    )
    ->icons([
    PanelsIconAlias::SIDEBAR_COLLAPSE_BUTTON =>
        Heroicon::OutlinedBars3,

    PanelsIconAlias::SIDEBAR_EXPAND_BUTTON =>
        Heroicon::OutlinedBars3,
    ])
    ->font('Open Sans')
    ->sidebarFullyCollapsibleOnDesktop()
    ->sidebarWidth('260px')
    ->maxContentWidth('full')
    ->colors([
        'primary' => Color::hex('#073D32'),
    ])
            ->discoverResources(in: app_path('Filament/TadahuwukPengelola/Resources'), for: 'App\Filament\TadahuwukPengelola\Resources')
            ->discoverPages(in: app_path('Filament/TadahuwukPengelola/Pages'), for: 'App\Filament\TadahuwukPengelola\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/TadahuwukPengelola/Widgets'), for: 'App\Filament\TadahuwukPengelola\Widgets')
            ->widgets([])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
