<?php

namespace App\Http\Controllers;

use App\Models\Mapenalink;
use App\Models\HistoryMapenalink;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MapenalinkController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Akses khusus administrator.');
    }

    /*
    |--------------------------------------------------------------------------
    | MAPENALINK AKTIF
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $this->ensureAdmin();

        $hariIni = Carbon::today();

        /*
        |--------------------------------------------------------------------------
        | PINDAHKAN OTOMATIS MAPENALINK YANG SUDAH SELESAI
        |--------------------------------------------------------------------------
        |
        | Jika tanggal selesai sudah lewat dari hari ini,
        | data dipindahkan ke history.
        |
        */

        $dataSelesai = Mapenalink::whereDate(
            'tanggal_selesai',
            '<',
            $hariIni
        )->get();

        foreach ($dataSelesai as $item) {

            DB::transaction(function () use ($item) {

                HistoryMapenalink::create([
                    'mapenalink_id'       => $item->id,
                    'nama_wbp'            => $item->nama_wbp,
                    'tanggal_masuk'       => $item->tanggal_masuk,
                    'tanggal_selesai'     => $item->tanggal_selesai,
                    'asal'                => $item->asal,
                    'status'              => 'Selesai',
                    'tanggal_dipindahkan' => now(),
                ]);

                $item->delete();
            });
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA MAPENALINK AKTIF
        |--------------------------------------------------------------------------
        */

        $mapenalink = Mapenalink::orderBy(
            'tanggal_masuk',
            'asc'
        )->get();


        /*
        |--------------------------------------------------------------------------
        | TOTAL MAPENALINK AKTIF
        |--------------------------------------------------------------------------
        */

        $total = $mapenalink->count();


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'mapenalink.index',
            compact(
                'mapenalink',
                'total',
                'hariIni'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | HISTORY MAPENALINK
    |--------------------------------------------------------------------------
    */

    public function history()
    {
        $history = HistoryMapenalink::orderBy(
            'tanggal_dipindahkan',
            'desc'
        )->get();

        return view(
            'mapenalink.history',
            compact('history')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $this->ensureAdmin();

        return view(
            'mapenalink.create'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate(
            [
                'nama_wbp' => [
                    'required',
                    'string',
                    'max:255'
                ],

                'tanggal_masuk' => [
                    'required',
                    'date'
                ],

                'asal' => [
                    'required',
                    'string',
                    'max:255'
                ],
            ],
            [
                'nama_wbp.required' =>
                    'Nama WBP wajib diisi.',

                'tanggal_masuk.required' =>
                    'Tanggal masuk wajib diisi.',

                'tanggal_masuk.date' =>
                    'Tanggal masuk tidak valid.',

                'asal.required' =>
                    'Asal wajib diisi.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | HITUNG TANGGAL SELESAI
        |--------------------------------------------------------------------------
        |
        | Mapenaling berlangsung 7 hari.
        |
        */

        $tanggalMasuk = Carbon::parse(
            $validated['tanggal_masuk']
        );

        $validated['tanggal_selesai'] = $tanggalMasuk
            ->copy()
            ->addDays(7)
            ->format('Y-m-d');


        /*
        |--------------------------------------------------------------------------
        | STATUS
        |--------------------------------------------------------------------------
        */

        $validated['status'] = 'Belum Selesai';


        /*
        |--------------------------------------------------------------------------
        | SIMPAN
        |--------------------------------------------------------------------------
        */

        Mapenalink::create(
            $validated
        );


        return redirect()
            ->route('mapenalink.index')
            ->with(
                'success',
                'Data MAPENALINK berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $this->ensureAdmin();

        $mapenalink = Mapenalink::findOrFail(
            $id
        );

        return view(
            'mapenalink.edit',
            compact('mapenalink')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $id
    ) {
        $this->ensureAdmin();

        $mapenalink = Mapenalink::findOrFail(
            $id
        );


        $validated = $request->validate(
            [
                'nama_wbp' => [
                    'required',
                    'string',
                    'max:255'
                ],

                'tanggal_masuk' => [
                    'required',
                    'date'
                ],

                'asal' => [
                    'required',
                    'string',
                    'max:255'
                ],
            ],
            [
                'nama_wbp.required' =>
                    'Nama WBP wajib diisi.',

                'tanggal_masuk.required' =>
                    'Tanggal masuk wajib diisi.',

                'tanggal_masuk.date' =>
                    'Tanggal masuk tidak valid.',

                'asal.required' =>
                    'Asal wajib diisi.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | HITUNG ULANG TANGGAL SELESAI
        |--------------------------------------------------------------------------
        */

        $tanggalMasuk = Carbon::parse(
            $validated['tanggal_masuk']
        );

        $validated['tanggal_selesai'] = $tanggalMasuk
            ->copy()
            ->addDays(7)
            ->format('Y-m-d');


        /*
        |--------------------------------------------------------------------------
        | STATUS
        |--------------------------------------------------------------------------
        */

        if (
            Carbon::parse(
                $validated['tanggal_selesai']
            )->lt(
                Carbon::today()
            )
        ) {

            $validated['status'] =
                'Selesai';

        } else {

            $validated['status'] =
                'Belum Selesai';
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */

        $mapenalink->update(
            $validated
        );


        return redirect()
            ->route('mapenalink.index')
            ->with(
                'success',
                'Data MAPENALINK berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $this->ensureAdmin();

        $mapenalink = Mapenalink::findOrFail(
            $id
        );

        $mapenalink->delete();


        return redirect()
            ->route('mapenalink.index')
            ->with(
                'success',
                'Data MAPENALINK berhasil dihapus.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS HISTORY MAPENALINK
    |--------------------------------------------------------------------------
    */

    public function destroyHistory($id)
    {
        $this->ensureAdmin();

        $history = HistoryMapenalink::findOrFail($id);

        $history->delete();

        return redirect()
            ->route('mapenalink.history')
            ->with(
                'success',
                'History Mapenaling berhasil dihapus.'
            );
    }

}