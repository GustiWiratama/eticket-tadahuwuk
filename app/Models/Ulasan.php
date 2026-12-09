<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasan';

    protected $primaryKey = 'id_ulasan';

    public $timestamps = false;

    protected $fillable = [
        'nama_pengunjung',
        'rating',
        'komentar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_ulasan' => 'datetime',
        ];
    }
}
