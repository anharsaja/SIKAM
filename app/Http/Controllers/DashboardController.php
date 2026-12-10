<?php

namespace App\Http\Controllers;

use App\Models\Mapenalink;
use App\Models\HistoryMapenalink;
use App\Models\RegisterF;
use App\Models\HistoryRegisterF;
use App\Models\RegisterH;
use App\Models\HistoryRegisterH;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (! auth()->user()?->isAdmin()) {
            return redirect()->route('register-f.history');
        }


        /*
        |--------------------------------------------------------------------------
        | TANGGAL HARI INI
        |--------------------------------------------------------------------------
        |
        | Digunakan untuk:
        | - Tahun dashboard
        | - Bulan berjalan
        | - Tanggal hari ini
        |
        */

        $hariIni = Carbon::now()->locale('en');


        /*
        |--------------------------------------------------------------------------
        | NAMA BULAN
        |--------------------------------------------------------------------------
        |
        | Sengaja menggunakan bahasa Inggris karena tampilan yang diinginkan:
        |
        | January
        | February
        | March
        | ...
        |
        */

        $namaBulan = [
            1  => 'January',
            2  => 'February',
            3  => 'March',
            4  => 'April',
            5  => 'May',
            6  => 'June',
            7  => 'July',
            8  => 'August',
            9  => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];


        /*
        |--------------------------------------------------------------------------
        | TOTAL REGISTER F AKTIF
        |--------------------------------------------------------------------------
        */

        $totalRegisterAktif = RegisterF::count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL HISTORY REGISTER F
        |--------------------------------------------------------------------------
        */

        $totalRegisterHistory = HistoryRegisterF::count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL SEMUA REGISTER F
        |--------------------------------------------------------------------------
        |
        | Total Register F:
        | Register F aktif + History Register F
        |
        */

        $totalRegisterSemua =
            $totalRegisterAktif
            +
            $totalRegisterHistory;
        $totalRegisterHSemua =
            RegisterH::count()
            +
            HistoryRegisterH::count();


        /*
        |--------------------------------------------------------------------------
        | REGISTER F BULAN INI
        |--------------------------------------------------------------------------
        */

        $jumlahRegisterBulanIni = 0;


        /*
        |--------------------------------------------------------------------------
        | REKAP REGISTER F PER BULAN
        |--------------------------------------------------------------------------
        |
        | Data aktif dan history digabung berdasarkan:
        |
        | tanggal_kejadian
        |
        | Contoh:
        |
        | Januari  = Register F aktif + History Januari
        | Februari = Register F aktif + History Februari
        |
        */

        $rekapRegister = [];


        for ($bulan = 1; $bulan <= 12; $bulan++) {

            /*
            |--------------------------------------------------------------------------
            | REGISTER F AKTIF BULAN TERSEBUT
            |--------------------------------------------------------------------------
            */

            $jumlahAktif = RegisterF::whereYear(
                'tanggal_kejadian',
                $hariIni->year
            )
            ->whereMonth(
                'tanggal_kejadian',
                $bulan
            )
            ->count();


            /*
            |--------------------------------------------------------------------------
            | HISTORY REGISTER F BULAN TERSEBUT
            |--------------------------------------------------------------------------
            */

            $jumlahHistory = HistoryRegisterF::whereYear(
                'tanggal_kejadian',
                $hariIni->year
            )
            ->whereMonth(
                'tanggal_kejadian',
                $bulan
            )
            ->count();


            /*
            |--------------------------------------------------------------------------
            | TOTAL BULAN
            |--------------------------------------------------------------------------
            */

            $totalBulan =
                $jumlahAktif
                +
                $jumlahHistory;


            /*
            |--------------------------------------------------------------------------
            | SIMPAN REKAP
            |--------------------------------------------------------------------------
            */

            $rekapRegister[$bulan] =
                $totalBulan;


            /*
            |--------------------------------------------------------------------------
            | JIKA BULAN INI
            |--------------------------------------------------------------------------
            */

            if ($bulan == $hariIni->month) {

                $jumlahRegisterBulanIni =
                    $totalBulan;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | DETAIL REGISTER F PER BULAN
        |--------------------------------------------------------------------------
        |
        | BAGIAN INI DIGUNAKAN OLEH:
        |
        | Tombol "Lihat Detail"
        |
        | Ketika user klik:
        |
        | Januari
        | Februari
        | Maret
        | dst.
        |
        | Maka nama WBP dan seluruh detail Register F
        | pada bulan tersebut akan muncul.
        |
        */

        $detailRegisterBulanan = [];


        for ($bulan = 1; $bulan <= 12; $bulan++) {

            /*
            |--------------------------------------------------------------------------
            | SIAPKAN ARRAY BULAN
            |--------------------------------------------------------------------------
            */

            $detailRegisterBulanan[$bulan] = [];


            /*
            |--------------------------------------------------------------------------
            | AMBIL REGISTER F AKTIF
            |--------------------------------------------------------------------------
            |
            | Hanya mengambil data berdasarkan tanggal kejadian
            | pada tahun dashboard dan bulan yang sedang diproses.
            |
            */

            $dataAktif = RegisterF::whereYear(
                'tanggal_kejadian',
                $hariIni->year
            )
            ->whereMonth(
                'tanggal_kejadian',
                $bulan
            )
            ->orderBy(
                'tanggal_kejadian',
                'asc'
            )
            ->get();


            /*
            |--------------------------------------------------------------------------
            | MASUKKAN REGISTER F AKTIF KE DETAIL
            |--------------------------------------------------------------------------
            */

            foreach ($dataAktif as $row) {

                $detailRegisterBulanan[$bulan][] = [

                    /*
                    |--------------------------------------------------------------------------
                    | IDENTITAS WBP
                    |--------------------------------------------------------------------------
                    */

                    'nama_wbp' =>
                        $row->nama_wbp,


                    /*
                    |--------------------------------------------------------------------------
                    | KRONOLOGI
                    |--------------------------------------------------------------------------
                    |
                    | Sesuai field database:
                    | kronologi_kejadian
                    |
                    */

                    'kronologi' =>
                        $row->kronologi_kejadian,


                    /*
                    |--------------------------------------------------------------------------
                    | TANGGAL KEJADIAN
                    |--------------------------------------------------------------------------
                    */

                    'tanggal_kejadian' =>
                        $row->tanggal_kejadian,


                    /*
                    |--------------------------------------------------------------------------
                    | HUKUMAN
                    |--------------------------------------------------------------------------
                    */

                    'hukuman_tata_tertib' =>
                        $row->hukuman_tata_tertib,


                    /*
                    |--------------------------------------------------------------------------
                    | TANGGAL MULAI HUKUMAN
                    |--------------------------------------------------------------------------
                    */

                    'tanggal_mulai_hukuman' =>
                        $row->tanggal_mulai_hukuman,


                    /*
                    |--------------------------------------------------------------------------
                    | TANGGAL SELESAI HUKUMAN
                    |--------------------------------------------------------------------------
                    */

                    'tanggal_selesai_hukuman' =>
                        $row->tanggal_selesai_hukuman,


                    /*
                    |--------------------------------------------------------------------------
                    | TANGGAL SELESAI REGISTER F
                    |--------------------------------------------------------------------------
                    */

                    'tanggal_selesai_register_f' =>
                        $row->tanggal_selesai_register_f,


                    /*
                    |--------------------------------------------------------------------------
                    | KETERANGAN
                    |--------------------------------------------------------------------------
                    */

                    'keterangan' =>
                        $row->keterangan,


                    /*
                    |--------------------------------------------------------------------------
                    | SUMBER DATA
                    |--------------------------------------------------------------------------
                    */

                    'sumber' =>
                        'Aktif',

                ];

            }


            /*
            |--------------------------------------------------------------------------
            | AMBIL HISTORY REGISTER F
            |--------------------------------------------------------------------------
            |
            | History juga dimasukkan supaya detail per bulan
            | menampilkan seluruh kejadian, bukan hanya data aktif.
            |
            */

            $dataHistory = HistoryRegisterF::whereYear(
                'tanggal_kejadian',
                $hariIni->year
            )
            ->whereMonth(
                'tanggal_kejadian',
                $bulan
            )
            ->orderBy(
                'tanggal_kejadian',
                'asc'
            )
            ->get();


            /*
            |--------------------------------------------------------------------------
            | MASUKKAN HISTORY KE DETAIL
            |--------------------------------------------------------------------------
            */

            foreach ($dataHistory as $row) {

                $detailRegisterBulanan[$bulan][] = [

                    /*
                    |--------------------------------------------------------------------------
                    | NAMA WBP
                    |--------------------------------------------------------------------------
                    */

                    'nama_wbp' =>
                        $row->nama_wbp,


                    /*
                    |--------------------------------------------------------------------------
                    | KRONOLOGI
                    |--------------------------------------------------------------------------
                    */

                    'kronologi' =>
                        $row->kronologi_kejadian,


                    /*
                    |--------------------------------------------------------------------------
                    | TANGGAL KEJADIAN
                    |--------------------------------------------------------------------------
                    */

                    'tanggal_kejadian' =>
                        $row->tanggal_kejadian,


                    /*
                    |--------------------------------------------------------------------------
                    | HUKUMAN TATA TERTIB
                    |--------------------------------------------------------------------------
                    */

                    'hukuman_tata_tertib' =>
                        $row->hukuman_tata_tertib,


                    /*
                    |--------------------------------------------------------------------------
                    | TANGGAL MULAI HUKUMAN
                    |--------------------------------------------------------------------------
                    */

                    'tanggal_mulai_hukuman' =>
                        $row->tanggal_mulai_hukuman,


                    /*
                    |--------------------------------------------------------------------------
                    | TANGGAL SELESAI HUKUMAN
                    |--------------------------------------------------------------------------
                    */

                    'tanggal_selesai_hukuman' =>
                        $row->tanggal_selesai_hukuman,


                    /*
                    |--------------------------------------------------------------------------
                    | TANGGAL SELESAI REGISTER F
                    |--------------------------------------------------------------------------
                    */

                    'tanggal_selesai_register_f' =>
                        $row->tanggal_selesai_register_f,


                    /*
                    |--------------------------------------------------------------------------
                    | KETERANGAN
                    |--------------------------------------------------------------------------
                    */

                    'keterangan' =>
                        $row->keterangan,


                    /*
                    |--------------------------------------------------------------------------
                    | SUMBER DATA
                    |--------------------------------------------------------------------------
                    */

                    'sumber' =>
                        'History',

                ];

            }

        }


        /*
        |--------------------------------------------------------------------------
        | TOTAL MAPENALING KESELURUHAN
        |--------------------------------------------------------------------------
        |
        | Mapenaling aktif + History Mapenaling
        |
        */

        $totalMapenalinkKeseluruhan =
            Mapenalink::count()
            +
            HistoryMapenalink::count();


        /*
        |--------------------------------------------------------------------------
        | MAPENALING BELUM SELESAI
        |--------------------------------------------------------------------------
        |
        | Mapenaling dianggap masih berjalan jika:
        |
        | 1. tanggal_selesai NULL
        |
        | ATAU
        |
        | 2. tanggal_selesai >= hari ini
        |
        */

        $jumlahMapenalinkBelumSelesai =
            Mapenalink::whereNull(
                'tanggal_selesai'
            )
            ->orWhere(
                'tanggal_selesai',
                '>=',
                $hariIni->toDateString()
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | MAPENALING SELESAI
        |--------------------------------------------------------------------------
        |
        | Data yang sudah selesai berada di HistoryMapenalink.
        |
        */

        $jumlahMapenalinkSelesai =
            HistoryMapenalink::count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL REGISTER F TAHUN INI
        |--------------------------------------------------------------------------
        */

        $totalRegisterTahun =
            array_sum($rekapRegister);


        /*
        |--------------------------------------------------------------------------
        | RETURN DASHBOARD
        |--------------------------------------------------------------------------
        |
        | PENTING:
        |
        | File Blade kamu berada di:
        |
        | resources/views/dashboard/index.blade.php
        |
        | Maka pemanggilan view harus:
        |
        | dashboard.index
        |
        | BUKAN:
        |
        | dashboard
        |
        */

        return view(
            'dashboard.index',
            compact(
                'hariIni',
                'namaBulan',
                'totalRegisterAktif',
                'totalRegisterHistory',
                'totalRegisterSemua',
                                'totalRegisterHSemua',
                'jumlahRegisterBulanIni',
                'rekapRegister',
                'detailRegisterBulanan',
                'totalMapenalinkKeseluruhan',
                'jumlahMapenalinkBelumSelesai',
                'jumlahMapenalinkSelesai',
                'totalRegisterTahun'
            )
        );
    }
}
