<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryRegisterH extends Model
{
    protected $table = 'history_register_h';

    public $timestamps = false;

    protected $fillable = [
        'register_h_id',
        'source_register_f_history_id',
        'nama_wbp',
        'kronologi',
        'tanggal_kejadian',
        'jenis_pelanggaran',
        'hukuman_tata_tertib',
        'rincian_hukuman',
        'tanggal_mulai_hukuman',
        'tanggal_selesai_hukuman',
        'tanggal_selesai_register_h',
        'keterangan',
        'tanggal_dipindahkan',
    ];

    protected function casts(): array
    {
        return [
            'rincian_hukuman' => 'array',
            'tanggal_kejadian' => 'date',
            'tanggal_mulai_hukuman' => 'date',
            'tanggal_selesai_hukuman' => 'date',
            'tanggal_selesai_register_h' => 'date',
            'tanggal_dipindahkan' => 'datetime',
        ];
    }
}
