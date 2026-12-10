<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryRegisterF extends Model
{
    protected $table = 'history_register_f';

    public $timestamps = false;

    protected $fillable = [
        'register_f_id',
        'nama_wbp',
        'kronologi',
        'tanggal_kejadian',
        'hukuman_tata_tertib',
        'tanggal_mulai_hukuman',
        'tanggal_selesai_hukuman',
        'tanggal_selesai_register_f',
        'keterangan',
        'tanggal_dipindahkan',
    ];

    protected $casts = [
        'tanggal_kejadian' => 'date',
        'tanggal_mulai_hukuman' => 'date',
        'tanggal_selesai_hukuman' => 'date',
        'tanggal_selesai_register_f' => 'date',
        'tanggal_dipindahkan' => 'datetime',
    ];
}