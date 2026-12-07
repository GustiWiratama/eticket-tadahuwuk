<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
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

class TadahuwukPengelolaPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
       return $panel
    ->id('tadahuwuk-pengelola')
    ->path('tadahuwuk-pengelola')
    ->login()
    ->brandName('Tadah Uwuk')
    ->font('Open Sans')
    ->colors([
        'primary' => Color::Amber,
    ])
            ->discoverResources(in: app_path('Filament/TadahuwukPengelola/Resources'), for: 'App\Filament\TadahuwukPengelola\Resources')
            ->discoverPages(in: app_path('Filament/TadahuwukPengelola/Pages'), for: 'App\Filament\TadahuwukPengelola\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/TadahuwukPengelola/Widgets'), for: 'App\Filament\TadahuwukPengelola\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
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
