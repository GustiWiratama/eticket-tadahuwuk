<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemesananTiket extends Model
{
    protected $table = 'pemesanan_tiket';
    protected $primaryKey = 'id_pemesanan';
    public $timestamps = true;

    protected $fillable = [
        'id_pengunjung',
        'id_staf',
        'id_kuota',
        'kode_booking',
        'nama_pemesan',
        'no_wa',
        'email_pemesan',
        'jam_kunjungan',
        'jumlah_tiket',
        'total_biaya',
        'status_pesanan',
        'batas_bayar',
        'jenis_pemesanan',
    ];

    protected $casts = [
        'batas_bayar' => 'datetime',
    ];

    public function transaksiPembayaran()
    {
        return $this->hasMany(TransaksiPembayaran::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function eTicket()
    {
        return $this->hasOne(ETicket::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function kuotaHarian()
    {
        return $this->belongsTo(KuotaHarian::class, 'id_kuota', 'id_kuota');
    }

    public function kuota()
    {
        return $this->belongsTo(KuotaHarian::class, 'id_kuota', 'id_kuota');
    }

    public function detailPemesanan()
    {
        return $this->hasMany(DetailPemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }
}