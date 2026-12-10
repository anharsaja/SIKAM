<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegisterF extends Model
{
    /*
    |--------------------------------------------------------------------------
    | NAMA TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'register_f';


    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    |
    | Kolom yang boleh diisi menggunakan:
    |
    | RegisterF::create()
    | RegisterF->update()
    |
    | TIDAK ADA kolom "status"
    | karena status bukan kolom database.
    |
    */

    protected $fillable = [

        'nama_wbp',

        'kronologi',

        'tanggal_kejadian',

        'jenis_pelanggaran',

        'hukuman_tata_tertib',

        'tanggal_mulai_hukuman',

        'tanggal_selesai_hukuman',

        'tanggal_selesai_register_f',

        'keterangan',

    ];


    /*
    |--------------------------------------------------------------------------
    | CAST TANGGAL
    |--------------------------------------------------------------------------
    |
    | Semua kolom tanggal otomatis menjadi object Carbon.
    |
    */

    protected $casts = [

        'tanggal_kejadian' =>
            'date',

        'tanggal_mulai_hukuman' =>
            'date',

        'tanggal_selesai_hukuman' =>
            'date',

        'tanggal_selesai_register_f' =>
            'date',

    ];
}
