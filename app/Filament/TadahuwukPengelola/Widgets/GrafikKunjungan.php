<?php

namespace App\Filament\TadahuwukPengelola\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GrafikKunjungan extends ChartWidget
{
    protected static bool $isLazy = false;
    protected ?string $heading = 'Grafik Kunjungan Harian';

    public function getDescription(): ?string
    {
        $totalPengunjung = array_sum(
            $this->getCachedData()['datasets'][0]['data'] ?? []
        );

        return $totalPengunjung . ' pengunjung dalam 7 hari terakhir';
    }

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected ?string $maxHeight = '240px';

    protected function getData(): array
    {
        $labels = [];
        $data = [];

        // Mengambil data 7 hari terakhir
        for ($i = 6; $i >= 0; $i--) {

            $tanggal = Carbon::today('Asia/Makassar')
                ->subDays($i);

            // Label tanggal pada grafik
            $labels[] = $tanggal->locale('id')->translatedFormat('d M');

            // Menghitung jumlah wisatawan yang hadir
            $data[] = DB::table('verifikasi_kedatangan')
                ->whereDate('waktu_verifikasi', $tanggal->toDateString())
                ->where('status_kehadiran', 'hadir')
                ->distinct()
                ->count('id_detail');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pengunjung',
                    'data' => $data,

                    // Warna grafik
                    'borderColor' => '#073D32',
                    'backgroundColor' => 'rgba(7, 61, 50, 0.08)',
                    'pointBackgroundColor' => '#073D32',
                    'pointBorderColor' => '#073D32',

                    'borderWidth' => 2,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],

            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
        ];
    }
}