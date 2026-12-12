<?php

namespace App\Filament\TadahuwukPengelola\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use BackedEnum;
use App\Filament\TadahuwukPengelola\Widgets\StatistikDashboard;
use App\Filament\TadahuwukPengelola\Widgets\GrafikKunjungan;
use App\Filament\TadahuwukPengelola\Widgets\TransaksiTerbaru;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Dashboard Utama';

    protected static ?string $title = 'Dashboard Utama';

    protected static string | BackedEnum | null $navigationIcon =
        Heroicon::OutlinedSquares2x2;

    protected static ?int $navigationSort = 1;

    public function getSubheading(): ?string
    {
        return 'Selamat datang. Pantau ringkasan kinerja dan aktivitas kunjungan wisata Tadah Uwuk.';
    }
    
    public function getWidgets(): array
    {
        return [
            StatistikDashboard::class,
            GrafikKunjungan::class,
            TransaksiTerbaru::class,
        ];
    }
}
