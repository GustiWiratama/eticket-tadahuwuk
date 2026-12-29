<?php

namespace App\Filament\TadahuwukPengelola\Widgets;

use App\Models\TransaksiPembayaran;
use App\Filament\TadahuwukPengelola\Pages\Transaksi;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Facades\DB;
use Filament\Support\Icons\Heroicon;

class TransaksiTerbaru extends TableWidget
{
    protected static bool $isLazy = false;
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Transaksi Terbaru')
            ->description('Aktivitas pembelian tiket terbaru')

            // Tombol Lihat Laporan
            ->headerActions([
                Action::make('lihatLaporan')
                    ->label('Lihat Laporan')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->url(fn () => Transaksi::getUrl())
                    ->color('primary'),
            ])

            // Mengambil data dari database
            ->query(
                TransaksiPembayaran::query()
                    ->select('transaksi_pembayaran.*')
                    ->leftJoin(
                        'pemesanan_tiket',
                        'transaksi_pembayaran.id_pemesanan',
                        '=',
                        'pemesanan_tiket.id_pemesanan'
                    )
                    ->addSelect('pemesanan_tiket.nama_pemesan')
                    ->addSelect([
                        'jumlah_tiket' => DB::table('detail_pemesanan')
                            ->selectRaw('COUNT(*)')
                            ->whereColumn(
                                'detail_pemesanan.id_pemesanan',
                                'transaksi_pembayaran.id_pemesanan'
                            ),
                    ])
            )

            // Urutkan berdasarkan waktu transaksi dibuat, lalu ID transaksi sebagai tie-breaker
            ->modifyQueryUsing(
                fn ($query) => $query
                    ->orderByDesc('transaksi_pembayaran.waktu_transaksi')
                    ->orderByDesc('transaksi_pembayaran.id_transaksi')
                    ->limit(5)
            )

            // Kolom tabel transaksi
            ->columns([

                TextColumn::make('id_transaksi')
                    ->label('ID Transaksi'),

                TextColumn::make('nama_pemesan')
                    ->label('Nama Pemesan')
                    ->placeholder('-'),

                TextColumn::make('waktu_transaksi')
                    ->label('Waktu')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-'),

                TextColumn::make('jumlah_tiket')
                    ->label('Jumlah Tiket')
                    ->alignCenter(),

                TextColumn::make('jumlah_bayar')
                    ->label('Total')
                    ->formatStateUsing(
                        fn ($state) => 'Rp ' .
                            number_format($state ?? 0, 0, ',', '.')
                    ),

                TextColumn::make('metode')
                    ->label('Metode')
                    ->formatStateUsing(
                        fn (?string $state): string => filled($state)
                            ? ucwords(str_replace('_', ' ', $state))
                            : '-'
                    )
                    ->placeholder('-'),

                TextColumn::make('status_pembayaran')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match (
                        strtolower(trim($state ?? ''))
                    ) {
                        'berhasil', 'paid', 'settlement', 'capture', 'lunas'
                            => 'Berhasil',

                        'menunggu', 'pending'
                            => 'Menunggu',

                        'gagal', 'failed', 'expire', 'cancel', 'canceled', 'cancelled', 'deny'
                            => 'Gagal',

                        default => filled($state)
                            ? ucfirst(strtolower(trim($state)))
                            : '-',
                    })
                    ->color(fn (?string $state): string => match (
                        strtolower(trim($state ?? ''))
                    ) {
                        'berhasil', 'paid', 'settlement', 'capture', 'lunas'
                            => 'success',

                        'menunggu', 'pending'
                            => 'warning',

                        'gagal', 'failed', 'expire', 'cancel', 'canceled', 'cancelled', 'deny'
                            => 'danger',

                        default => 'gray',
                    })
                    ->placeholder('-'),

            ])

            // Menampilkan maksimal 5 transaksi terbaru
            ->paginated(false)

            // Tampilan ketika belum ada transaksi
            ->emptyStateHeading('Belum ada transaksi')
            ->emptyStateDescription(
                'Transaksi pemesanan tiket akan ditampilkan di sini.'
            )
            ->emptyStateIcon('heroicon-o-credit-card');
    }
}