<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPembayaran extends Model
{
    protected $table = 'transaksi_pembayaran';
    protected $primaryKey = 'id_transaksi';
    public $timestamps = false;

    protected $fillable = [
        'id_pemesanan',
        'order_id_midtrans',
        'transaction_id_midtrans',
        'snap_token',
        'metode',
        'status_pembayaran',
        'alasan_gagal',
        'jumlah_bayar',
        'waktu_transaksi',
        'waktu_bayar',
        'uang_diterima',
        'kembalian',
        'payload_midtrans',
    ];

    protected $casts = [
        'waktu_transaksi'  => 'datetime',
        'waktu_bayar'      => 'datetime',
        'payload_midtrans' => 'array',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(PemesananTiket::class, 'id_pemesanan', 'id_pemesanan');
    }
}