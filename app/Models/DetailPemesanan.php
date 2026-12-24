<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPemesanan extends Model
{
    protected $table = 'detail_pemesanan';
    protected $primaryKey = 'id_detail';
    public $timestamps = false;

    protected $fillable = [
        'id_pemesanan',
        'id_harga',
        'nama_pengunjung',
        'jenis_kelamin',
        'umur',
        'harga_dikenakan',
        'agama',
        'warga_negara',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(PemesananTiket::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function hargaTiket()
    {
        return $this->belongsTo(HargaTiket::class, 'id_harga', 'id_harga');
    }
}