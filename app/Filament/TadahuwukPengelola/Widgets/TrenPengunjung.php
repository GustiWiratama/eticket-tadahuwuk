<?php

namespace App\Filament\TadahuwukPengelola\Widgets;

use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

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

    protected function queryKunjunganHadir(Carbon $mulai, Carbon $akhir)
    {
        return DB::table('verifikasi_kedatangan')
            ->whereRaw('LOWER(TRIM(status_kehadiran)) = ?', ['hadir'])
            ->whereBetween('waktu_verifikasi', [
                $mulai->toDateTimeString(),
                $akhir->toDateTimeString(),
            ]);
    }

    protected function getData(): array
    {
        $labels = [];
        $data = [];

        $periode = in_array($this->periode, [
            'harian',
            'mingguan',
            'bulanan',
            'tahunan',
        ], true) ? $this->periode : 'harian';

        $tanggal = Carbon::parse(
            $this->tanggalAcuan ?: Carbon::today('Asia/Makassar')->toDateString(),
            'Asia/Makassar'
        );

        // PERIODE HARIAN
        if ($periode === 'harian') {
            $mulai = $tanggal->copy()->startOfDay();
            $akhir = $tanggal->copy()->endOfDay();

            $kunjungan = $this->queryKunjunganHadir($mulai, $akhir)
                ->selectRaw('HOUR(waktu_verifikasi) as bucket, COUNT(DISTINCT id_detail) as total')
                ->groupByRaw('HOUR(waktu_verifikasi)')
                ->pluck('total', 'bucket');

            for ($i = 0; $i < 24; $i++) {
                $waktu = $mulai->copy()->setTime($i, 0, 0);
                $labels[] = $waktu->format('H:i');
                $data[] = (int) ($kunjungan->get($i) ?? 0);
            }
        }

        // PERIODE MINGGUAN
        elseif ($periode === 'mingguan') {
            $mulai = $tanggal->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
            $akhir = $mulai->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();

            $kunjungan = $this->queryKunjunganHadir($mulai, $akhir)
                ->selectRaw('DATE(waktu_verifikasi) as bucket, COUNT(DISTINCT id_detail) as total')
                ->groupByRaw('DATE(waktu_verifikasi)')
                ->pluck('total', 'bucket');

            for ($i = 0; $i < 7; $i++) {
                $hari = $mulai->copy()->addDays($i);
                $labels[] = $hari->locale('id')->translatedFormat('D, d M');
                $data[] = (int) ($kunjungan->get($hari->toDateString()) ?? 0);
            }
        }

        // PERIODE BULANAN
        elseif ($periode === 'bulanan') {
            $mulai = $tanggal->copy()->startOfMonth()->startOfDay();
            $akhir = $mulai->copy()->endOfMonth()->endOfDay();

            $kunjungan = $this->queryKunjunganHadir($mulai, $akhir)
                ->selectRaw('DATE(waktu_verifikasi) as bucket, COUNT(DISTINCT id_detail) as total')
                ->groupByRaw('DATE(waktu_verifikasi)')
                ->pluck('total', 'bucket');

            for ($i = 0; $i < $mulai->daysInMonth; $i++) {
                $hari = $mulai->copy()->addDays($i);
                $labels[] = $hari->format('d');
                $data[] = (int) ($kunjungan->get($hari->toDateString()) ?? 0);
            }
        }

        // PERIODE TAHUNAN
        elseif ($periode === 'tahunan') {
            $mulai = $tanggal->copy()->startOfYear()->startOfDay();
            $akhir = $mulai->copy()->endOfYear()->endOfDay();

            $kunjungan = $this->queryKunjunganHadir($mulai, $akhir)
                ->selectRaw('MONTH(waktu_verifikasi) as bucket, COUNT(DISTINCT id_detail) as total')
                ->groupByRaw('MONTH(waktu_verifikasi)')
                ->pluck('total', 'bucket');

            for ($i = 0; $i < 12; $i++) {
                $bulan = $mulai->copy()->addMonthsNoOverflow($i);
                $labels[] = $bulan->locale('id')->translatedFormat('M');
                $data[] = (int) ($kunjungan->get($i + 1) ?? 0);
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