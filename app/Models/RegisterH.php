<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegisterH extends Model
{
    protected $table = 'register_h';

    protected $fillable = [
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
        'source_register_f_id',
    ];

    protected function casts(): array
    {
        return [
            'rincian_hukuman' => 'array',
            'tanggal_kejadian' => 'date',
            'tanggal_mulai_hukuman' => 'date',
            'tanggal_selesai_hukuman' => 'date',
            'tanggal_selesai_register_h' => 'date',
        ];
    }
}
