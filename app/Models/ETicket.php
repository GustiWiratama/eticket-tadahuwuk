<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ETicket extends Model
{
    protected $table = 'e_ticket';
    protected $primaryKey = 'id_ticket';
    public $timestamps = false;

    protected $fillable = [
        'id_pemesanan',
        'kode_unik',
        'status_ticket',
        'tanggal_terbit',
    ];
}