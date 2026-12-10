<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\RegisterF;
use App\Models\HistoryRegisterF;
use Carbon\Carbon;

class RegisterFController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HITUNG HUKUMAN REGISTER F
    |--------------------------------------------------------------------------
    |
    | JENIS PELANGGARAN
    |
    | 1. BERAT
    |
    |    - Tutupan sunyi                         : 12 hari
    |    - Tidak boleh kunjungan/wartel/koperasi: 12 hari
    |    - Pembinaan kebersihan                  : 30 hari
    |    - Selesai Register F                    : 13 bulan
    |      setelah selesai tutupan sunyi
    |
    | 2. SEDANG
    |
    |    - Bisa memilih lebih dari satu hukuman
    |    - Setiap hukuman memiliki jumlah hari sendiri
    |    - Setiap hukuman memiliki tanggal mulai sendiri
    |
    | 3. RINGAN
    |
    |    - Bisa memilih lebih dari satu hukuman
    |    - Setiap hukuman memiliki jumlah hari sendiri
    |    - Setiap hukuman memiliki tanggal mulai sendiri
    |
    |--------------------------------------------------------------------------
    */


    /*
    |--------------------------------------------------------------------------
    | HITUNG HUKUMAN
    |--------------------------------------------------------------------------
    |
    | Untuk sedang/ringan:
    |
    | $tanggalMulai      = ARRAY
    | $parameterHukuman  = ARRAY
    | $jumlahHari        = ARRAY
    |
    |--------------------------------------------------------------------------
    */

    private function hitungHukuman(
        string $jenisPelanggaran,
        $tanggalMulai,
        $parameterHukuman = null,
        $jumlahHari = null
    ) {

        /*
        |--------------------------------------------------------------------------
        | PELANGGARAN BERAT
        |--------------------------------------------------------------------------
        */

        if ($jenisPelanggaran === 'berat') {

            $tanggalMulai =
                Carbon::parse($tanggalMulai);


            /*
            |--------------------------------------------------------------------------
            | TUTUPAN SUNYI 12 HARI
            |--------------------------------------------------------------------------
            */

            $tanggalSelesaiTutupan =
                $tanggalMulai
                    ->copy()
                    ->addDays(11);


            /*
            |--------------------------------------------------------------------------
            | LARANGAN KUNJUNGAN / WARTEL / KOPERASI 12 HARI
            |--------------------------------------------------------------------------
            */

            $tanggalMulaiLarangan =
                $tanggalSelesaiTutupan
                    ->copy()
                    ->addDay();


            $tanggalSelesaiLarangan =
                $tanggalMulaiLarangan
                    ->copy()
                    ->addDays(11);


            /*
            |--------------------------------------------------------------------------
            | PEMBINAAN KEBERSIHAN 30 HARI
            |--------------------------------------------------------------------------
            |
            | Dimulai bersamaan dengan larangan kunjungan/wartel/koperasi.
            |
            */

            $tanggalMulaiPembinaan =
                $tanggalMulaiLarangan
                    ->copy();


            $tanggalSelesaiPembinaan =
                $tanggalMulaiPembinaan
                    ->copy()
                    ->addDays(29);


            /*
            |--------------------------------------------------------------------------
            | SELESAI REGISTER F
            |--------------------------------------------------------------------------
            */

            $tanggalSelesaiRegisterF =
                $tanggalSelesaiTutupan
                    ->copy()
                    ->addMonths(13);


            /*
            |--------------------------------------------------------------------------
            | TEXT HUKUMAN
            |--------------------------------------------------------------------------
            */

            $hukuman =
                'Tutupan sunyi selama 12 (dua belas) hari terhitung mulai tanggal '
                . $tanggalMulai->format('j/n/Y')
                . ' s/d '
                . $tanggalSelesaiTutupan->format('j/n/Y')
                . '.'
                . PHP_EOL
                . PHP_EOL
                . 'TIDAK DIPERBOLEHKAN WARTEL, MENERIMA KUNJUNGAN, dan BELANJA KOPERASI selama 12 (dua belas) hari terhitung mulai dari tanggal '
                . $tanggalMulaiLarangan->format('j/n/Y')
                . ' s/d '
                . $tanggalSelesaiLarangan->format('j/n/Y')
                . '.'
                . PHP_EOL
                . PHP_EOL
                . 'Melaksanakan pembinaan kebersihan selama 30 (tiga puluh) hari mulai tanggal '
                . $tanggalMulaiPembinaan->format('j/n/Y')
                . ' s/d '
                . $tanggalSelesaiPembinaan->format('j/n/Y')
                . ' serta tetap mengikuti kegiatan pembinaan.';


            return [

                'hukuman_tata_tertib' =>
                    $hukuman,

                'tanggal_mulai_hukuman' =>
                    $tanggalMulai->format('Y-m-d'),

                'tanggal_selesai_hukuman' =>
                    $tanggalSelesaiPembinaan->format('Y-m-d'),

                'tanggal_selesai_register_f' =>
                    $tanggalSelesaiRegisterF->format('Y-m-d'),

            ];
        }


        /*
        |--------------------------------------------------------------------------
        | PELANGGARAN SEDANG DAN RINGAN
        |--------------------------------------------------------------------------
        */

        if (
            in_array(
                $jenisPelanggaran,
                ['sedang', 'ringan'],
                true
            )
        ) {

            /*
            |--------------------------------------------------------------------------
            | PASTIKAN SEMUA DATA BERBENTUK ARRAY
            |--------------------------------------------------------------------------
            */

            $parameterHukuman =
                is_array($parameterHukuman)
                    ? $parameterHukuman
                    : [$parameterHukuman];


            $jumlahHari =
                is_array($jumlahHari)
                    ? $jumlahHari
                    : [$jumlahHari];


            $tanggalMulai =
                is_array($tanggalMulai)
                    ? $tanggalMulai
                    : [$tanggalMulai];


            /*
            |--------------------------------------------------------------------------
            | VALIDASI JUMLAH DATA
            |--------------------------------------------------------------------------
            */

            if (
                count($parameterHukuman) < 1 ||
                count($jumlahHari) < 1 ||
                count($tanggalMulai) < 1
            ) {

                throw new \InvalidArgumentException(
                    'Minimal harus ada satu hukuman.'
                );
            }


            if (
                count($parameterHukuman) !== count($jumlahHari) ||
                count($parameterHukuman) !== count($tanggalMulai)
            ) {

                throw new \InvalidArgumentException(
                    'Setiap hukuman harus memiliki ketentuan, jumlah hari, dan tanggal mulai.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | NAMA PARAMETER HUKUMAN
            |--------------------------------------------------------------------------
            */

            $namaParameter = [

                'kunjungan' =>
                    'Tidak mendapat kunjungan',

                'wartel' =>
                    'Tidak diperbolehkan menggunakan wartel',

                'koperasi' =>
                    'Tidak diperbolehkan belanja koperasi',

                'larangan_kunjungan_wartel_koperasi' =>
                    'TIDAK DIPERBOLEHKAN WARTEL, MENERIMA KUNJUNGAN, dan BELANJA KOPERASI',

                'kebersihan' =>
                    'Melaksanakan pembinaan kebersihan',

            ];


            /*
            |--------------------------------------------------------------------------
            | DATA HASIL
            |--------------------------------------------------------------------------
            */

            $daftarHukuman = [];

            $tanggalMulaiTerawal = null;

            $tanggalSelesaiTerakhir = null;


            /*
            |--------------------------------------------------------------------------
            | LOOP SEMUA HUKUMAN
            |--------------------------------------------------------------------------
            */

            foreach (
                $parameterHukuman as $index => $parameter
            ) {

                /*
                |--------------------------------------------------------------------------
                | VALIDASI INDEX
                |--------------------------------------------------------------------------
                */

                if (
                    !isset($jumlahHari[$index]) ||
                    !isset($tanggalMulai[$index])
                ) {

                    throw new \InvalidArgumentException(
                        'Data hukuman tidak lengkap.'
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | JUMLAH HARI
                |--------------------------------------------------------------------------
                */

                $hari =
                    (int) $jumlahHari[$index];


                if ($hari < 1) {

                    throw new \InvalidArgumentException(
                        'Jumlah hari hukuman minimal 1 hari.'
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | TANGGAL MULAI
                |--------------------------------------------------------------------------
                */

                $mulai =
                    Carbon::parse(
                        $tanggalMulai[$index]
                    );


                /*
                |--------------------------------------------------------------------------
                | TANGGAL SELESAI
                |--------------------------------------------------------------------------
                |
                | Perhitungan inklusif.
                |
                | 1 hari:
                | 01/09 s/d 01/09
                |
                | 2 hari:
                | 01/09 s/d 02/09
                |
                */

                $selesai =
                    $mulai
                        ->copy()
                        ->addDays(
                            $hari - 1
                        );


                /*
                |--------------------------------------------------------------------------
                | NAMA HUKUMAN
                |--------------------------------------------------------------------------
                */

                $nama =
                    $namaParameter[
                        strtolower(
                            trim($parameter)
                        )
                    ]
                    ?? $parameter;


                /*
                |--------------------------------------------------------------------------
                | BUAT TEXT HUKUMAN
                |--------------------------------------------------------------------------
                */

                $daftarHukuman[] =
                    $nama
                    . ' selama '
                    . $hari
                    . ' ('
                    . $this->terbilang($hari)
                    . ') hari terhitung mulai tanggal '
                    . $mulai->format('j/n/Y')
                    . ' s/d '
                    . $selesai->format('j/n/Y')
                    . '.';


                /*
                |--------------------------------------------------------------------------
                | CARI TANGGAL MULAI TERAWAL
                |--------------------------------------------------------------------------
                */

                if (
                    $tanggalMulaiTerawal === null ||
                    $mulai->lt(
                        $tanggalMulaiTerawal
                    )
                ) {

                    $tanggalMulaiTerawal =
                        $mulai->copy();
                }


                /*
                |--------------------------------------------------------------------------
                | CARI TANGGAL SELESAI TERAKHIR
                |--------------------------------------------------------------------------
                */

                if (
                    $tanggalSelesaiTerakhir === null ||
                    $selesai->gt(
                        $tanggalSelesaiTerakhir
                    )
                ) {

                    $tanggalSelesaiTerakhir =
                        $selesai->copy();
                }
            }


            /*
            |--------------------------------------------------------------------------
            | GABUNGKAN SEMUA HUKUMAN
            |--------------------------------------------------------------------------
            */

            $hukuman =
                implode(
                    PHP_EOL . PHP_EOL,
                    $daftarHukuman
                );


            /*
            |--------------------------------------------------------------------------
            | RETURN
            |--------------------------------------------------------------------------
            */

            return [

                'hukuman_tata_tertib' =>
                    $hukuman,

                'tanggal_mulai_hukuman' =>
                    $tanggalMulaiTerawal
                        ->format('Y-m-d'),

                'tanggal_selesai_hukuman' =>
                    $tanggalSelesaiTerakhir
                        ->format('Y-m-d'),

                /*
                | Untuk sedang/ringan,
                | Register F mengikuti tanggal selesai hukuman.
                */

                'tanggal_selesai_register_f' =>
                    $tanggalSelesaiTerakhir
                        ->format('Y-m-d'),

            ];
        }


        /*
        |--------------------------------------------------------------------------
        | JENIS TIDAK VALID
        |--------------------------------------------------------------------------
        */

        throw new \InvalidArgumentException(
            'Jenis pelanggaran tidak valid.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TERBILANG
    |--------------------------------------------------------------------------
    */

    private function terbilang(int $angka): string
    {
        $angkaTerbilang = [

            0 => 'nol',
            1 => 'satu',
            2 => 'dua',
            3 => 'tiga',
            4 => 'empat',
            5 => 'lima',
            6 => 'enam',
            7 => 'tujuh',
            8 => 'delapan',
            9 => 'sembilan',
            10 => 'sepuluh',
            11 => 'sebelas',
            12 => 'dua belas',
            13 => 'tiga belas',
            14 => 'empat belas',
            15 => 'lima belas',
            16 => 'enam belas',
            17 => 'tujuh belas',
            18 => 'delapan belas',
            19 => 'sembilan belas',
            20 => 'dua puluh',
            21 => 'dua puluh satu',
            22 => 'dua puluh dua',
            23 => 'dua puluh tiga',
            24 => 'dua puluh empat',
            25 => 'dua puluh lima',
            26 => 'dua puluh enam',
            27 => 'dua puluh tujuh',
            28 => 'dua puluh delapan',
            29 => 'dua puluh sembilan',
            30 => 'tiga puluh',

        ];


        return $angkaTerbilang[$angka]
            ?? (string) $angka;
    }


    /*
    |--------------------------------------------------------------------------
    | PINDAHKAN REGISTER F YANG SUDAH SELESAI KE HISTORY
    |--------------------------------------------------------------------------
    */

    private function pindahkanYangSudahSelesai()
    {
        $hariIni =
            Carbon::today();


        $dataSelesai =
            RegisterF::whereNotNull(
                'tanggal_selesai_register_f'
            )
            ->whereDate(
                'tanggal_selesai_register_f',
                '<=',
                $hariIni
            )
            ->get();


        if (
            $dataSelesai->isEmpty()
        ) {

            return;
        }


        foreach (
            $dataSelesai as $data
        ) {

            DB::transaction(
                function () use ($data) {

                    $sudahAda =
                        HistoryRegisterF::where(
                            'nama_wbp',
                            $data->nama_wbp
                        )
                        ->where(
                            'tanggal_kejadian',
                            $data->tanggal_kejadian
                        )
                        ->where(
                            'tanggal_selesai_register_f',
                            $data->tanggal_selesai_register_f
                        )
                        ->exists();


                    if (!$sudahAda) {

                        HistoryRegisterF::create([

                            'nama_wbp' =>
                                $data->nama_wbp,

                            'kronologi' =>
                                $data->kronologi,

                            'tanggal_kejadian' =>
                                $data->tanggal_kejadian,

                            'jenis_pelanggaran' =>
                                $data->jenis_pelanggaran,

                            'hukuman_tata_tertib' =>
                                $data->hukuman_tata_tertib,

                            'tanggal_mulai_hukuman' =>
                                $data->tanggal_mulai_hukuman,

                            'tanggal_selesai_hukuman' =>
                                $data->tanggal_selesai_hukuman,

                            'tanggal_selesai_register_f' =>
                                $data->tanggal_selesai_register_f,

                            'keterangan' =>
                                $data->keterangan,

                            'tanggal_dipindahkan' =>
                                now(),

                        ]);
                    }


                    $data->delete();
                }
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | INDEX REGISTER F
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->ensureAdmin();


        $search =
            trim(
                $request->search ?? ''
            );


        $query =
            RegisterF::query();


        if ($search !== '') {

            $query->where(
                function ($q) use ($search) {

                    $q->where(
                        'nama_wbp',
                        'like',
                        '%' . $search . '%'
                    )

                    ->orWhere(
                        'kronologi',
                        'like',
                        '%' . $search . '%'
                    )

                    ->orWhere(
                        'hukuman_tata_tertib',
                        'like',
                        '%' . $search . '%'
                    )

                    ->orWhere(
                        'keterangan',
                        'like',
                        '%' . $search . '%'
                    );
                }
            );
        }


        $registerF =
            $query
                ->orderBy(
                    'tanggal_kejadian',
                    'desc'
                )
                ->orderBy(
                    'id',
                    'desc'
                )
                ->paginate(10)
                ->withQueryString();


        $total =
            $registerF->total();


        $belumSelesai =
            RegisterF::count();


        $selesai =
            HistoryRegisterF::count();


        return view(
            'register_f.index',
            compact(
                'registerF',
                'total',
                'belumSelesai',
                'selesai',
                'search'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | HISTORY REGISTER F
    |--------------------------------------------------------------------------
    */

    public function history(Request $request)
    {
        $this->pindahkanYangSudahSelesai();


        $search =
            trim(
                $request->search ?? ''
            );


        $query =
            HistoryRegisterF::query();


        if ($search !== '') {

            $query->where(
                function ($q) use ($search) {

                    $q->where(
                        'nama_wbp',
                        'like',
                        '%' . $search . '%'
                    )

                    ->orWhere(
                        'kronologi',
                        'like',
                        '%' . $search . '%'
                    )

                    ->orWhere(
                        'hukuman_tata_tertib',
                        'like',
                        '%' . $search . '%'
                    )

                    ->orWhere(
                        'keterangan',
                        'like',
                        '%' . $search . '%'
                    );
                }
            );
        }


        $history =
            $query
                ->orderBy(
                    'tanggal_dipindahkan',
                    'desc'
                )
                ->orderBy(
                    'id',
                    'desc'
                )
                ->paginate(10)
                ->withQueryString();


        $total =
            $history->total();


        return view(
            'register_f.history',
            compact(
                'history',
                'total',
                'search'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE REGISTER F
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $this->ensureAdmin();


        return view(
            'register_f.create'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE REGISTER F
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->ensureAdmin();


        /*
        |--------------------------------------------------------------------------
        | VALIDASI DATA UTAMA
        |--------------------------------------------------------------------------
        */

        $validated =
            $request->validate([

                'nama_wbp' => [
                    'required',
                    'string',
                    'max:255'
                ],

                'kronologi' => [
                    'nullable',
                    'string'
                ],

                'tanggal_kejadian' => [
                    'required',
                    'date'
                ],

                'jenis_pelanggaran' => [
                    'required',
                    'in:berat'
                ],

                'keterangan' => [
                    'nullable',
                    'string'
                ],

            ]);


        /*
        |--------------------------------------------------------------------------
        | PELANGGARAN BERAT
        |--------------------------------------------------------------------------
        */

        if (
            $validated['jenis_pelanggaran']
            === 'berat'
        ) {

            $tanggalMulai =
                $request->validate([

                    'tanggal_mulai_hukuman' => [
                        'required',
                        'date'
                    ],

                ])['tanggal_mulai_hukuman'];


            $hukuman =
                $this->hitungHukuman(

                    $validated[
                        'jenis_pelanggaran'
                    ],

                    $tanggalMulai,

                    null,

                    null

                );
        }


        /*
        |--------------------------------------------------------------------------
        | PELANGGARAN SEDANG / RINGAN
        |--------------------------------------------------------------------------
        */

        else {

            $hukumanData =
                $request->validate([

                    /*
                    | HARUS ARRAY
                    */

                    'parameter_hukuman' => [
                        'required',
                        'array',
                        'min:1'
                    ],

                    'parameter_hukuman.*' => [
                        'required',
                        'string',
                        'max:255'
                    ],


                    /*
                    | HARUS ARRAY
                    */

                    'jumlah_hari' => [
                        'required',
                        'array',
                        'min:1'
                    ],

                    'jumlah_hari.*' => [
                        'required',
                        'integer',
                        'min:1'
                    ],


                    /*
                    | HARUS ARRAY
                    */

                    'tanggal_mulai_hukuman' => [
                        'required',
                        'array',
                        'min:1'
                    ],

                    'tanggal_mulai_hukuman.*' => [
                        'required',
                        'date'
                    ],

                ]);


            /*
            |--------------------------------------------------------------------------
            | CEK JUMLAH ITEM
            |--------------------------------------------------------------------------
            */

            if (
                count(
                    $hukumanData[
                        'parameter_hukuman'
                    ]
                )
                !==
                count(
                    $hukumanData[
                        'jumlah_hari'
                    ]
                )
                ||
                count(
                    $hukumanData[
                        'parameter_hukuman'
                    ]
                )
                !==
                count(
                    $hukumanData[
                        'tanggal_mulai_hukuman'
                    ]
                )
            ) {

                return back()
                    ->withInput()
                    ->withErrors([

                        'parameter_hukuman' =>
                            'Setiap ketentuan hukuman harus memiliki jumlah hari dan tanggal mulai hukuman.',

                    ]);
            }


            /*
            |--------------------------------------------------------------------------
            | HITUNG
            |--------------------------------------------------------------------------
            */

            $hukuman =
                $this->hitungHukuman(

                    $validated[
                        'jenis_pelanggaran'
                    ],

                    $hukumanData[
                        'tanggal_mulai_hukuman'
                    ],

                    $hukumanData[
                        'parameter_hukuman'
                    ],

                    $hukumanData[
                        'jumlah_hari'
                    ]

                );
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN DATABASE
        |--------------------------------------------------------------------------
        */

        RegisterF::create([

            'nama_wbp' =>
                $validated['nama_wbp'],

            'kronologi' =>
                $validated['kronologi']
                ?? null,

            'tanggal_kejadian' =>
                $validated['tanggal_kejadian'],

            'jenis_pelanggaran' =>
                $validated['jenis_pelanggaran'],

            'hukuman_tata_tertib' =>
                $hukuman[
                    'hukuman_tata_tertib'
                ],

            'tanggal_mulai_hukuman' =>
                $hukuman[
                    'tanggal_mulai_hukuman'
                ],

            'tanggal_selesai_hukuman' =>
                $hukuman[
                    'tanggal_selesai_hukuman'
                ],

            'tanggal_selesai_register_f' =>
                $hukuman[
                    'tanggal_selesai_register_f'
                ],

            'keterangan' =>
                $validated['keterangan']
                ?? null,

        ]);


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'register-f.index'
            )
            ->with(
                'success',
                'Data Register F berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL REGISTER F
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $this->ensureAdmin();


        $registerF =
            RegisterF::findOrFail(
                $id
            );


        return view(
            'register_f.detail',
            compact(
                'registerF'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL HISTORY REGISTER F
    |--------------------------------------------------------------------------
    */

    public function showHistory(
        Request $request,
        $id
    ) {

        $historyRegisterF =
            HistoryRegisterF::findOrFail(
                $id
            );


        $namaWbp =
            $historyRegisterF->nama_wbp;


        $tahun =
            (int) (
                $request->tahun
                ?? now()->year
            );


        $namaBulan = [

            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',

        ];


        $rekap = [];


        $totalSemua = 0;


        for (
            $bulan = 1;
            $bulan <= 12;
            $bulan++
        ) {

            $tanggalAwal =
                sprintf(
                    '%04d-%02d-01',
                    $tahun,
                    $bulan
                );


            $tanggalAkhir =
                date(
                    'Y-m-t',
                    strtotime(
                        $tanggalAwal
                    )
                );


            $jumlahAktif =
                RegisterF::where(
                    'nama_wbp',
                    $namaWbp
                )
                ->whereBetween(
                    'tanggal_kejadian',
                    [
                        $tanggalAwal,
                        $tanggalAkhir
                    ]
                )
                ->count();


            $jumlahHistory =
                HistoryRegisterF::where(
                    'nama_wbp',
                    $namaWbp
                )
                ->whereBetween(
                    'tanggal_kejadian',
                    [
                        $tanggalAwal,
                        $tanggalAkhir
                    ]
                )
                ->count();


            $jumlahBulan =
                $jumlahAktif +
                $jumlahHistory;


            $rekap[$bulan] = [

                'aktif' =>
                    $jumlahAktif,

                'history' =>
                    $jumlahHistory,

                'total' =>
                    $jumlahBulan,

            ];


            $totalSemua +=
                $jumlahBulan;
        }


        $dataAktif =
            RegisterF::where(
                'nama_wbp',
                $namaWbp
            )
            ->get()
            ->map(
                function ($item) {

                    $item->sumber =
                        'Aktif';

                    return $item;
                }
            );


        $dataHistory =
            HistoryRegisterF::where(
                'nama_wbp',
                $namaWbp
            )
            ->get()
            ->map(
                function ($item) {

                    $item->sumber =
                        'History';

                    return $item;
                }
            );


        $seluruhRiwayat =
            $dataAktif
                ->concat(
                    $dataHistory
                )
                ->sortByDesc(
                    'tanggal_kejadian'
                )
                ->values();


        return view(
            'register_f.detail-history',
            compact(
                'historyRegisterF',
                'namaWbp',
                'tahun',
                'namaBulan',
                'rekap',
                'totalSemua',
                'seluruhRiwayat'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT REGISTER F
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $this->ensureAdmin();


        $registerF =
            RegisterF::findOrFail(
                $id
            );


        return view(
            'register_f.edit',
            compact(
                'registerF'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE REGISTER F
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $id
    ) {
        $this->ensureAdmin();

        $registerF =
            RegisterF::findOrFail(
                $id
            );


        /*
        |--------------------------------------------------------------------------
        | VALIDASI DATA UTAMA
        |--------------------------------------------------------------------------
        */

        $validated =
            $request->validate([

                'nama_wbp' => [
                    'required',
                    'string',
                    'max:255'
                ],

                'kronologi' => [
                    'nullable',
                    'string'
                ],

                'tanggal_kejadian' => [
                    'required',
                    'date'
                ],

                'jenis_pelanggaran' => [
                    'required',
                    'in:berat'
                ],

                'keterangan' => [
                    'nullable',
                    'string'
                ],

            ]);


        /*
        |--------------------------------------------------------------------------
        | PELANGGARAN BERAT
        |--------------------------------------------------------------------------
        */

        if (
            $validated['jenis_pelanggaran']
            === 'berat'
        ) {

            $tanggalMulai =
                $request->validate([

                    'tanggal_mulai_hukuman' => [
                        'required',
                        'date'
                    ],

                ])['tanggal_mulai_hukuman'];


            $hukuman =
                $this->hitungHukuman(

                    $validated[
                        'jenis_pelanggaran'
                    ],

                    $tanggalMulai,

                    null,

                    null

                );
        }


        /*
        |--------------------------------------------------------------------------
        | PELANGGARAN SEDANG / RINGAN
        |--------------------------------------------------------------------------
        */

        else {

            $hukumanData =
                $request->validate([

                    'parameter_hukuman' => [
                        'required',
                        'array',
                        'min:1'
                    ],

                    'parameter_hukuman.*' => [
                        'required',
                        'string',
                        'max:255'
                    ],

                    'jumlah_hari' => [
                        'required',
                        'array',
                        'min:1'
                    ],

                    'jumlah_hari.*' => [
                        'required',
                        'integer',
                        'min:1'
                    ],

                    'tanggal_mulai_hukuman' => [
                        'required',
                        'array',
                        'min:1'
                    ],

                    'tanggal_mulai_hukuman.*' => [
                        'required',
                        'date'
                    ],

                ]);


            /*
            |--------------------------------------------------------------------------
            | CEK JUMLAH ITEM
            |--------------------------------------------------------------------------
            */

            if (
                count(
                    $hukumanData[
                        'parameter_hukuman'
                    ]
                )
                !==
                count(
                    $hukumanData[
                        'jumlah_hari'
                    ]
                )
                ||
                count(
                    $hukumanData[
                        'parameter_hukuman'
                    ]
                )
                !==
                count(
                    $hukumanData[
                        'tanggal_mulai_hukuman'
                    ]
                )
            ) {

                return back()
                    ->withInput()
                    ->withErrors([

                        'parameter_hukuman' =>
                            'Setiap ketentuan hukuman harus memiliki jumlah hari dan tanggal mulai hukuman.',

                    ]);
            }


            /*
            |--------------------------------------------------------------------------
            | HITUNG
            |--------------------------------------------------------------------------
            */

            $hukuman =
                $this->hitungHukuman(

                    $validated[
                        'jenis_pelanggaran'
                    ],

                    $hukumanData[
                        'tanggal_mulai_hukuman'
                    ],

                    $hukumanData[
                        'parameter_hukuman'
                    ],

                    $hukumanData[
                        'jumlah_hari'
                    ]

                );
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE DATABASE
        |--------------------------------------------------------------------------
        */

        $registerF->update([

            'nama_wbp' =>
                $validated['nama_wbp'],

            'kronologi' =>
                $validated['kronologi']
                ?? null,

            'tanggal_kejadian' =>
                $validated['tanggal_kejadian'],

            'jenis_pelanggaran' =>
                $validated['jenis_pelanggaran'],

            'hukuman_tata_tertib' =>
                $hukuman[
                    'hukuman_tata_tertib'
                ],

            'tanggal_mulai_hukuman' =>
                $hukuman[
                    'tanggal_mulai_hukuman'
                ],

            'tanggal_selesai_hukuman' =>
                $hukuman[
                    'tanggal_selesai_hukuman'
                ],

            'tanggal_selesai_register_f' =>
                $hukuman[
                    'tanggal_selesai_register_f'
                ],

            'keterangan' =>
                $validated['keterangan']
                ?? null,

        ]);


        /*
        |--------------------------------------------------------------------------
        | PINDAHKAN JIKA SUDAH SELESAI
        |--------------------------------------------------------------------------
        */

        $this->pindahkanYangSudahSelesai();


        return redirect()
            ->route(
                'register-f.index'
            )
            ->with(
                'success',
                'Data Register F berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS REGISTER F AKTIF
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $this->ensureAdmin();


        $registerF =
            RegisterF::findOrFail(
                $id
            );


        $registerF->delete();


        return redirect()
            ->route(
                'register-f.index'
            )
            ->with(
                'success',
                'Data Register F berhasil dihapus.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS HISTORY REGISTER F
    |--------------------------------------------------------------------------
    */

    public function destroyHistory($id)
    {
        $this->ensureAdmin();


        $history =
            HistoryRegisterF::findOrFail(
                $id
            );


        $history->delete();


        return redirect()
            ->route(
                'register-f.history'
            )
            ->with(
                'success',
                'History Register F berhasil dihapus.'
            );
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Akses khusus administrator.');
    }
}
