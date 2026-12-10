<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapenalink extends Model
{
    protected $table = 'mapenalink';

    protected $fillable = [
        'nama_wbp',
        'tanggal_masuk',
        'tanggal_selesai',
        'asal',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_selesai' => 'date',
    ];
}