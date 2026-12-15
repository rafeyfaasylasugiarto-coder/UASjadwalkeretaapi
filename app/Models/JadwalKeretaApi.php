<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKeretaApi extends Model
{
    protected $table = 'jadwal_kereta_api';

    protected $fillable = [
        'gambar_kereta',
        'nama_kereta',
        'stasiun_asal',
        'stasiun_tujuan',
        'jam_keberangkatan',
        'jam_kedatangan',
    ];
}