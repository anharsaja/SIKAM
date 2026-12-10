<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryMapenalink extends Model
{
    protected $table = 'history_mapenalink';

    public $timestamps = false;

    protected $fillable = [
        'mapenalink_id',
        'nama_wbp',
        'tanggal_masuk',
        'tanggal_selesai',
        'asal',
        'status',
        'tanggal_dipindahkan',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_selesai' => 'date',
        'tanggal_dipindahkan' => 'datetime',
    ];
}