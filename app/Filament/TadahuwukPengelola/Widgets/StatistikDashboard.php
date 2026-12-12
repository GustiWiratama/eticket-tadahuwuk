<?php

namespace App\Filament\TadahuwukPengelola\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class StatistikDashboard extends StatsOverviewWidget
{
    protected static bool $isLazy = false;
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Menghitung total tiket per wisatawan
        // yang sudah memiliki e-ticket
        $totalTiket = DB::table('detail_pemesanan')
            ->whereIn('id_pemesanan', function ($query) {
                $query->select('id_pemesanan')
                    ->from('e_ticket');
            })
            ->count();

        // Menghitung jumlah akun pengunjung
        $totalPengunjung = DB::table('pengunjung')->count();

        // Menghitung tiket yang sudah tervalidasi
        $tiketTervalidasi = DB::table('verifikasi_kedatangan')
            ->where('status_kehadiran', 'hadir')
            ->distinct()
            ->count('id_detail');

        // Menghitung total pembayaran berhasil
        $pendapatan = DB::table('transaksi_pembayaran')
            ->whereIn('status_pembayaran', [
                'berhasil',
                'paid',
                'settlement',
                'capture',
            ])
            ->sum('jumlah_bayar');

        return [
            Stat::make(
                'Total Tiket Terbit',
                number_format($totalTiket, 0, ',', '.')
            )
                ->description('Total tiket diterbitkan')
                ->descriptionIcon('heroicon-o-ticket')
                ->color('gray'),

            Stat::make(
                'Pengunjung Terdaftar',
                number_format($totalPengunjung, 0, ',', '.')
            )
                ->description('Total akun pengunjung')
                ->descriptionIcon('heroicon-o-users')
                ->color('gray'),

            Stat::make(
                'Tiket Tervalidasi',
                number_format($tiketTervalidasi, 0, ',', '.')
            )
                ->description('Total wisatawan terverifikasi')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('gray'),

            Stat::make(
                'Pendapatan',
                'Rp ' . number_format($pendapatan, 0, ',', '.')
            )
                ->description('Total pembayaran berhasil')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('gray'),
        ];
    }

    protected function getColumns(): int
    {
        return 4;
    }
}