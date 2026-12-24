<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KuotaHarian extends Model
{
    protected $table = 'kuota_harian';
    protected $primaryKey = 'id_kuota';
    public $timestamps = false;

    protected $fillable = [
        'tanggal_kunjungan',
        'kuota_harian',
        'jam_buka',
        'jam_tutup',
    ];

    // Relasi: 1 tanggal kuota bisa memiliki banyak pemesanan
    public function pemesanan()
    {
        return $this->hasMany(PemesananTiket::class, 'id_kuota', 'id_kuota');
    }
}