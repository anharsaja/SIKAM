<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryMapenalink extends Model
{
    protected $table = 'history_mapenalink';

    protected $fillable = [
        'nama_wbp',
        'nomor_induk',
        'asal_instansi',
        'asal',
        'tanggal_masuk',
        'tanggal_selesai',
    ];

    public $timestamps = false;
}