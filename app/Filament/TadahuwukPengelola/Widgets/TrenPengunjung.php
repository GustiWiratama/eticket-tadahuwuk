<?php

namespace App\Filament\TadahuwukPengelola\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TrenPengunjung extends ChartWidget
{
    protected static bool $isLazy = false;
    protected ?string $heading = 'Tren Pengunjung';

    protected ?string $description =
        'Jumlah kunjungan berdasarkan periode terpilih';

    protected int | string | array $columnSpan = 'full';

    protected ?string $maxHeight = '280px';

    public string $periode = 'harian';

    public string $tanggalAcuan = '';

    protected function getData(): array
    {
        $labels = [];
        $data = [];

        $tanggal = Carbon::parse(
            $this->tanggalAcuan ?: Carbon::today('Asia/Makassar')->toDateString(),
            'Asia/Makassar'
        );

        // PERIODE HARIAN
        if ($this->periode === 'harian') {

            for ($i = 0; $i < 24; $i++) {

                $mulai = $tanggal->copy()->setTime($i, 0, 0);
                $akhir = $mulai->copy()->endOfHour();

                $labels[] = $mulai->format('H:i');

                $data[] = $this->hitungKunjungan($mulai, $akhir);
            }
        }

        // PERIODE MINGGUAN
        elseif ($this->periode === 'mingguan') {

            $awalMinggu = $tanggal->copy()
                ->startOfWeek(Carbon::MONDAY);

            for ($i = 0; $i < 7; $i++) {

                $mulai = $awalMinggu->copy()->addDays($i);
                $akhir = $mulai->copy()->endOfDay();

                $labels[] = $mulai->locale('id')
                    ->translatedFormat('D, d M');

                $data[] = $this->hitungKunjungan($mulai, $akhir);
            }
        }

        // PERIODE BULANAN
        elseif ($this->periode === 'bulanan') {

            $awalBulan = $tanggal->copy()->startOfMonth();

            for ($i = 0; $i < $tanggal->daysInMonth; $i++) {

                $mulai = $awalBulan->copy()->addDays($i);
                $akhir = $mulai->copy()->endOfDay();

                $labels[] = $mulai->format('d');

                $data[] = $this->hitungKunjungan($mulai, $akhir);
            }
        }

        // PERIODE TAHUNAN
        elseif ($this->periode === 'tahunan') {

            $awalTahun = $tanggal->copy()->startOfYear();

            for ($i = 0; $i < 12; $i++) {

                $mulai = $awalTahun->copy()->addMonths($i);
                $akhir = $mulai->copy()->endOfMonth();

                $labels[] = $mulai->locale('id')
                    ->translatedFormat('M');

                $data[] = $this->hitungKunjungan($mulai, $akhir);
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pengunjung',
                    'data' => $data,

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

    // Menghitung wisatawan yang hadir
    protected function hitungKunjungan(
        Carbon $mulai,
        Carbon $akhir
    ): int {
        return DB::table('verifikasi_kedatangan')
            ->where('status_kehadiran', 'hadir')
            ->whereBetween('waktu_verifikasi', [
                $mulai,
                $akhir,
            ])
            ->distinct()
            ->count('id_detail');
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