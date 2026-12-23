<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HargaTiket extends Model
{
    protected $table = 'harga_tiket';
    protected $primaryKey = 'id_harga';
    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'umur_min',
        'harga',
    ];
}