<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengunjung extends Authenticatable
{
    protected $table = 'pengunjung';
    protected $primaryKey = 'id_pengunjung';
    public $timestamps = false;

    protected $fillable = [
        'nama_lengkap',
        'email',
        'no_wa',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}