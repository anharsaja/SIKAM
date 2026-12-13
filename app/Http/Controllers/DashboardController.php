<?php

namespace App\Http\Controllers;

use App\Models\Mapenalink;
use App\Models\HistoryMapenalink;
use App\Models\RegisterF;
use App\Models\HistoryRegisterF;
use App\Models\RegisterH;
use App\Models\HistoryRegisterH;
// use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (! auth()->user()?->isAdmin()) {
            return redirect()->route('register-f.history');
        }
        $hariIni = Carbon::now()->locale('en');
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

        $totalRegisterAktif = RegisterF::count();
        $totalRegisterHistory = HistoryRegisterF::count();
        $totalRegisterSemua =
            $totalRegisterAktif
            +
            $totalRegisterHistory;
        $totalRegisterHSemua =
            RegisterH::count()
            +
            HistoryRegisterH::count();

        $tanggalAwalTahun = $hariIni->copy()->startOfYear()->toDateString();
        $tanggalAwalTahunBerikutnya = $hariIni->copy()->addYear()->startOfYear()->toDateString();

        $registerFPerBulan = RegisterF::query()
            ->where('tanggal_kejadian', '>=', $tanggalAwalTahun)
            ->where('tanggal_kejadian', '<', $tanggalAwalTahunBerikutnya)
            ->orderBy('tanggal_kejadian')
            ->get([
                'nama_wbp',
                'kronologi',
                'tanggal_kejadian',
                'hukuman_tata_tertib',
                'tanggal_mulai_hukuman',
                'tanggal_selesai_hukuman',
                'tanggal_selesai_register_f',
                'keterangan',
            ])
            ->groupBy(function ($row) {
                return $row->tanggal_kejadian->month;
            });

        $historyRegisterFPerBulan = HistoryRegisterF::query()
            ->where('tanggal_kejadian', '>=', $tanggalAwalTahun)
            ->where('tanggal_kejadian', '<', $tanggalAwalTahunBerikutnya)
            ->orderBy('tanggal_kejadian')
            ->get([
                'nama_wbp',
                'kronologi',
                'tanggal_kejadian',
                'hukuman_tata_tertib',
                'tanggal_mulai_hukuman',
                'tanggal_selesai_hukuman',
                'tanggal_selesai_register_f',
                'keterangan',
            ])
            ->groupBy(function ($row) {
                return $row->tanggal_kejadian->month;
            });

        $registerHPerBulan = RegisterH::query()
            ->where('tanggal_kejadian', '>=', $tanggalAwalTahun)
            ->where('tanggal_kejadian', '<', $tanggalAwalTahunBerikutnya)
            ->orderBy('tanggal_kejadian')
            ->get([
                'nama_wbp',
                'kronologi',
                'tanggal_kejadian',
                'hukuman_tata_tertib',
                'tanggal_mulai_hukuman',
                'tanggal_selesai_hukuman',
                'tanggal_selesai_register_h',
                'keterangan',
            ])
            ->groupBy(function ($row) {
                return $row->tanggal_kejadian->month;
            });

        $historyRegisterHPerBulan = HistoryRegisterH::query()
            ->where('tanggal_kejadian', '>=', $tanggalAwalTahun)
            ->where('tanggal_kejadian', '<', $tanggalAwalTahunBerikutnya)
            ->orderBy('tanggal_kejadian')
            ->get([
                'nama_wbp',
                'kronologi',
                'tanggal_kejadian',
                'hukuman_tata_tertib',
                'tanggal_mulai_hukuman',
                'tanggal_selesai_hukuman',
                'tanggal_selesai_register_h',
                'keterangan',
            ])
            ->groupBy(function ($row) {
                return $row->tanggal_kejadian->month;
            });

        $jumlahRegisterBulanIni = 0;

        $rekapRegister = [];


        for ($bulan = 1; $bulan <= 12; $bulan++) {


            $jumlahAktif = $registerFPerBulan->get($bulan, collect())->count();
            $jumlahHistory = $historyRegisterFPerBulan->get($bulan, collect())->count();


            $totalBulan =
                $jumlahAktif
                +
                $jumlahHistory;


            $rekapRegister[$bulan] =
                $totalBulan;

            if ($bulan == $hariIni->month) {

                $jumlahRegisterBulanIni =
                    $totalBulan;

            }

        }

        $rekapRegisterH = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $jumlahAktif = $registerHPerBulan->get($bulan, collect())->count();
            $jumlahHistory = $historyRegisterHPerBulan->get($bulan, collect())->count();

            $rekapRegisterH[$bulan] = $jumlahAktif + $jumlahHistory;
        }

        $detailRegisterHBulanan = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $detailRegisterHBulanan[$bulan] = [];

            $dataAktif = $registerHPerBulan->get($bulan, collect());

            foreach ($dataAktif as $row) {
                $detailRegisterHBulanan[$bulan][] = [
                    'nama_wbp' => $row->nama_wbp,
                    'kronologi' => $row->kronologi,
                    'tanggal_kejadian' => $row->tanggal_kejadian,
                    'hukuman_tata_tertib' => $row->hukuman_tata_tertib,
                    'tanggal_mulai_hukuman' => $row->tanggal_mulai_hukuman,
                    'tanggal_selesai_hukuman' => $row->tanggal_selesai_hukuman,
                    'tanggal_selesai_register' => $row->tanggal_selesai_register_h,
                    'keterangan' => $row->keterangan,
                    'sumber' => 'Aktif',
                ];
            }

            $dataHistory = $historyRegisterHPerBulan->get($bulan, collect());

            foreach ($dataHistory as $row) {
                $detailRegisterHBulanan[$bulan][] = [
                    'nama_wbp' => $row->nama_wbp,
                    'kronologi' => $row->kronologi,
                    'tanggal_kejadian' => $row->tanggal_kejadian,
                    'hukuman_tata_tertib' => $row->hukuman_tata_tertib,
                    'tanggal_mulai_hukuman' => $row->tanggal_mulai_hukuman,
                    'tanggal_selesai_hukuman' => $row->tanggal_selesai_hukuman,
                    'tanggal_selesai_register' => $row->tanggal_selesai_register_h,
                    'keterangan' => $row->keterangan,
                    'sumber' => 'History',
                ];
            }
        }

        $detailRegisterBulanan = [];


        for ($bulan = 1; $bulan <= 12; $bulan++) {

            $dataAktif = $registerFPerBulan->get($bulan, collect());

            foreach ($dataAktif as $row) {

                $detailRegisterBulanan[$bulan][] = [

                    'nama_wbp' =>
                        $row->nama_wbp,

                    'kronologi' =>
                        $row->kronologi,

                    'tanggal_kejadian' =>
                        $row->tanggal_kejadian,
                    'hukuman_tata_tertib' =>
                        $row->hukuman_tata_tertib,

                    'tanggal_mulai_hukuman' =>
                        $row->tanggal_mulai_hukuman,


                    'tanggal_selesai_hukuman' =>
                        $row->tanggal_selesai_hukuman,

                    'tanggal_selesai_register' =>
                        $row->tanggal_selesai_register_f,

                    'keterangan' =>
                        $row->keterangan,

                    'sumber' =>
                        'Aktif',

                ];

            }

            $dataHistory = $historyRegisterFPerBulan->get($bulan, collect());

            foreach ($dataHistory as $row) {

                $detailRegisterBulanan[$bulan][] = [

                    'nama_wbp' =>
                        $row->nama_wbp,

                    'kronologi' =>
                        $row->kronologi,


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

                    'tanggal_selesai_register' =>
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
                'rekapRegisterH',
                'detailRegisterBulanan',
                'detailRegisterHBulanan',
                'totalMapenalinkKeseluruhan',
                'jumlahMapenalinkBelumSelesai',
                'jumlahMapenalinkSelesai',
                'totalRegisterTahun'
            )
        );
    }
}
