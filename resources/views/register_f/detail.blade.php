<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Detail Register F - SIKAM
    </title>

    {{-- =========================================================
         TAILWIND CSS
    ========================================================== --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- =========================================================
         FONT AWESOME
    ========================================================== --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    {{-- =========================================================
         STYLE
    ========================================================== --}}
    <style>

        /* =========================================================
           LOGO DASHBOARD
        ========================================================== */

        .logo-dashboard {
            width: 72px;
            height: 72px;
            min-width: 72px;
            border-radius: 1rem;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            box-shadow:
                0 8px 20px
                rgba(37, 99, 235, 0.25);
        }

        /* =========================================================
           LOGO MOBILE
        ========================================================== */

        @media (max-width: 768px) {

            .logo-dashboard {
                width: 60px;
                height: 60px;
                min-width: 60px;
                font-size: 1.5rem;
            }

        }

        /* =========================================================
           TABLE SCROLL
        ========================================================== */

        .table-scroll {
            scrollbar-width: thin;
        }

        .table-scroll::-webkit-scrollbar {
            height: 8px;
        }

        .table-scroll::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .table-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        /* =========================================================
           DETAIL TABLE
        ========================================================== */

        .detail-table th,
        .detail-table td {
            white-space: nowrap;
        }

        .detail-table td.kronologi-cell,
        .detail-table td.hukuman-cell,
        .detail-table td.keterangan-cell {
            white-space: normal;
            min-width: 220px;
            max-width: 350px;
            line-height: 1.5;
        }

        /* =========================================================
           MOBILE
        ========================================================== */

        @media (max-width: 768px) {

            .detail-main {
                padding: 1rem;
            }

        }

    </style>

</head>


<body
    class="
        bg-slate-100
        font-sans
        antialiased
        text-slate-800
    "
>

<div
    class="
        flex
        min-h-screen
    "
>

    {{-- =========================================================
         SIDEBAR
    ========================================================== --}}

    <aside
        class="
            w-64
            h-screen
            bg-slate-900
            text-slate-300
            flex
            flex-col
            justify-between
            p-4
            flex-shrink-0
            sticky
            top-0
            overflow-hidden
        "
    >

        <div>

            {{-- =================================================
                 LOGO
            ================================================== --}}

            <div
                class="
                    flex
                    items-center
                    justify-center
                    px-1
                    py-3
                    mb-6
                "
            >

                <div
                    class="
                        logo
                        flex
                        items-center
                        gap-3
                        w-full
                    "
                >

                    {{-- ICON LOGO --}}

                    <div
                        class="
                            logo-dashboard
                            flex
                            items-center
                            justify-center
                            flex-shrink-0
                        "
                    >
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>


                    {{-- NAMA SIKAM --}}

                    <div>

                        <h2
                            class="
                                text-white
                                text-2xl
                                font-extrabold
                                leading-none
                                tracking-tight
                            "
                        >
                            SIKAM
                        </h2>

                        <span
                            class="
                                block
                                text-slate-300
                                text-[7px]
                                font-medium
                                leading-[1.2]
                                mt-1
                                uppercase
                            "
                        >
                            SISTEM INFORMASI KEAMANAN<br>
                            DAN KETERTIBAN
                        </span>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 MENU SIDEBAR
            ================================================== --}}

            <nav class="space-y-1">

                {{-- DASHBOARD --}}

                <a
                    href="{{ route('dashboard') }}"
                    class="
                        flex
                        items-center
                        gap-4
                        px-5
                        py-4
                        rounded-lg
                        font-medium
                        text-base
                        transition

                        {{
                            request()->routeIs('dashboard')
                                ? 'bg-blue-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                        }}
                    "
                >

                    <i
                        class="
                            fa-solid
                            fa-chart-pie
                            w-5
                            text-center
                        "
                    ></i>

                    <span>
                        Dashboard
                    </span>

                </a>


                {{-- REGISTER F --}}

                <a
                    href="{{ route('register-f.index') }}"
                    class="
                        flex
                        items-center
                        gap-4
                        px-5
                        py-4
                        rounded-lg
                        font-medium
                        text-base
                        transition

                        {{
                            request()->routeIs('register-f.index')
                            || request()->routeIs('register-f.create')
                            || request()->routeIs('register-f.edit')
                            || request()->routeIs('register-f.show')
                                ? 'bg-blue-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                        }}
                    "
                >

                    <i
                        class="
                            fa-solid
                            fa-file-shield
                            w-5
                            text-center
                        "
                    ></i>

                    <span>
                        Register F
                    </span>

                </a>


                {{-- HISTORY REGISTER F --}}

                <a
                    href="{{ route('register-f.history') }}"
                    class="
                        flex
                        items-center
                        gap-4
                        px-5
                        py-4
                        rounded-lg
                        font-medium
                        text-base
                        transition

                        {{
                            request()->routeIs('register-f.history')
                                ? 'bg-blue-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                        }}
                    "
                >

                    <i
                        class="
                            fa-solid
                            fa-clock-rotate-left
                            w-5
                            text-center
                        "
                    ></i>

                    <span>
                        History Register F
                    </span>

                </a>


                {{-- MAPENALING --}}

                <a
                    href="{{ route('mapenalink.index') }}"
                    class="
                        flex
                        items-center
                        gap-4
                        px-5
                        py-4
                        rounded-lg
                        font-medium
                        text-base
                        transition

                        {{
                            request()->routeIs('mapenalink.index')
                            || request()->routeIs('mapenalink.create')
                            || request()->routeIs('mapenalink.edit')
                            || request()->routeIs('mapenalink.show')
                                ? 'bg-blue-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                        }}
                    "
                >

                    <i
                        class="
                            fa-solid
                            fa-user-group
                            w-5
                            text-center
                        "
                    ></i>

                    <span>
                        Mapenaling
                    </span>

                </a>


                {{-- HISTORY MAPENALING --}}

                <a
                    href="{{ route('mapenalink.history') }}"
                    class="
                        flex
                        items-center
                        gap-4
                        px-5
                        py-4
                        rounded-lg
                        font-medium
                        text-base
                        transition

                        {{
                            request()->routeIs('mapenalink.history')
                                ? 'bg-blue-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                        }}
                    "
                >

                    <i
                        class="
                            fa-solid
                            fa-box-archive
                            w-5
                            text-center
                        "
                    ></i>

                    <span>
                        History Mapenaling
                    </span>

                </a>

            </nav>

        </div>


        {{-- =========================================================
             FOOTER SIDEBAR
        ========================================================== --}}

        <div
            class="
                border-t
                border-slate-800
                pt-4
                px-2
            "
        >

            <div
                class="
                    flex
                    items-center
                    justify-between
                    text-sm
                    text-slate-400
                "
            >

                <span class="text-xs">
                    Versi 2.0 Modern
                </span>

                <span
                    class="
                        bg-emerald-500/10
                        text-emerald-400
                        text-[10px]
                        px-2
                        py-0.5
                        rounded
                        font-semibold
                    "
                >
                    Online
                </span>

            </div>

        </div>

    </aside>


    {{-- =========================================================
         MAIN
    ========================================================== --}}

    <div
        class="
            flex-1
            flex
            flex-col
            overflow-x-hidden
        "
    >

        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <header
            class="
                bg-slate-900
                border-b
                border-slate-700
                px-8
                py-4
                flex
                justify-between
                items-center
                sticky
                top-0
                z-10
            "
        >

            {{-- JUDUL HEADER --}}

            <div>

                <h1
                    class="
                        text-2xl
                        font-bold
                        text-white
                    "
                >
                    Detail Register F
                </h1>

                <p
                    class="
                        text-sm
                        text-slate-400
                        mt-0.5
                    "
                >
                    Riwayat pelanggaran dan hukuman tata tertib WBP
                </p>

            </div>


            {{-- TANGGAL --}}

            <div
                class="
                    flex
                    items-center
                    space-x-4
                "
            >

                @php
                    $hariIni = \Carbon\Carbon::now();
                @endphp

                <div
                    class="
                        text-right
                        hidden
                        sm:block
                    "
                >

                    <strong
                        class="
                            block
                            text-sm
                            text-white
                        "
                    >
                        {{ $hariIni->translatedFormat('d F Y') }}
                    </strong>

                    <span
                        class="
                            block
                            text-[11px]
                            text-slate-400
                        "
                    >
                        {{ $hariIni->translatedFormat('l') }}
                    </span>

                </div>

            </div>

        </header>


        {{-- =====================================================
             DATA DETAIL
        ====================================================== --}}

        @php

            /*
            |--------------------------------------------------------------------------
            | TAHUN
            |--------------------------------------------------------------------------
            */

            $tahun = (int) (
                request('tahun') ?? now()->year
            );


            /*
            |--------------------------------------------------------------------------
            | NAMA BULAN
            |--------------------------------------------------------------------------
            */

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


            /*
            |--------------------------------------------------------------------------
            | REKAP BULANAN
            |--------------------------------------------------------------------------
            */

            $rekap = [];

            $totalSemua = 0;


            for (
                $bulan = 1;
                $bulan <= 12;
                $bulan++
            ) {

                $tanggalAwal = sprintf(
                    '%04d-%02d-01',
                    $tahun,
                    $bulan
                );

                $tanggalAkhir = date(
                    'Y-m-t',
                    strtotime($tanggalAwal)
                );


                /*
                |--------------------------------------------------------------------------
                | REGISTER F AKTIF
                |--------------------------------------------------------------------------
                */

                $jumlahAktif = \App\Models\RegisterF::where(
                    'nama_wbp',
                    $registerF->nama_wbp
                )
                ->whereBetween(
                    'tanggal_kejadian',
                    [
                        $tanggalAwal,
                        $tanggalAkhir
                    ]
                )
                ->count();


                /*
                |--------------------------------------------------------------------------
                | HISTORY REGISTER F
                |--------------------------------------------------------------------------
                */

                $jumlahHistory = \App\Models\HistoryRegisterF::where(
                    'nama_wbp',
                    $registerF->nama_wbp
                )
                ->whereBetween(
                    'tanggal_kejadian',
                    [
                        $tanggalAwal,
                        $tanggalAkhir
                    ]
                )
                ->count();


                /*
                |--------------------------------------------------------------------------
                | TOTAL BULAN
                |--------------------------------------------------------------------------
                */

                $jumlahBulan =
                    $jumlahAktif +
                    $jumlahHistory;


                $rekap[$bulan] = [

                    'aktif'   => $jumlahAktif,
                    'history' => $jumlahHistory,
                    'total'   => $jumlahBulan,

                ];


                $totalSemua += $jumlahBulan;

            }


            /*
            |--------------------------------------------------------------------------
            | DATA REGISTER F AKTIF
            |--------------------------------------------------------------------------
            */

            $dataAktif = \App\Models\RegisterF::where(
                'nama_wbp',
                $registerF->nama_wbp
            )
            ->get()
            ->map(function ($item) {

                $item->sumber = 'Aktif';

                return $item;

            });


            /*
            |--------------------------------------------------------------------------
            | DATA HISTORY REGISTER F
            |--------------------------------------------------------------------------
            */

            $dataHistory = \App\Models\HistoryRegisterF::where(
                'nama_wbp',
                $registerF->nama_wbp
            )
            ->get()
            ->map(function ($item) {

                $item->sumber = 'History';

                return $item;

            });


            /*
            |--------------------------------------------------------------------------
            | GABUNG SELURUH RIWAYAT
            |--------------------------------------------------------------------------
            */

            $seluruhRiwayat = $dataAktif
                ->concat($dataHistory)
                ->sortByDesc('tanggal_kejadian')
                ->values();

        @endphp


        {{-- =====================================================
             CONTENT
        ====================================================== --}}

        <main
            class="
                p-8
                space-y-8
                detail-main
            "
        >

            {{-- =================================================
                 JUDUL DETAIL
            ================================================== --}}

            <div
                class="
                    flex
                    flex-col
                    md:flex-row
                    md:items-center
                    md:justify-between
                    gap-4
                "
            >

                <div>

                    <h2
                        class="
                            text-xl
                            font-bold
                            text-slate-900
                        "
                    >
                        Detail Register F
                    </h2>

                    <p
                        class="
                            text-xs
                            text-slate-500
                            mt-1
                        "
                    >
                        Data riwayat Register F WBP

                        <strong
                            class="
                                text-slate-700
                            "
                        >
                            {{ $registerF->nama_wbp }}
                        </strong>
                    </p>

                </div>


                {{-- KEMBALI --}}

                <a
                    href="{{ route('register-f.index') }}"
                    class="
                        bg-slate-700
                        hover:bg-slate-800
                        text-white
                        text-xs
                        font-semibold
                        px-4
                        py-2.5
                        rounded-lg
                        inline-flex
                        items-center
                        justify-center
                        gap-2
                        transition
                        shadow-sm
                    "
                >

                    <i class="fa-solid fa-arrow-left"></i>

                    Kembali ke Register F

                </a>

            </div>


            {{-- =================================================
                 TOTAL PELANGGARAN
            ================================================== --}}

            <div
                class="
                    bg-white
                    rounded-xl
                    shadow-sm
                    border
                    border-slate-200
                    p-6
                "
            >

                <div
                    class="
                        flex
                        items-center
                        justify-between
                        gap-4
                    "
                >

                    <div>

                        <span
                            class="
                                text-xs
                                uppercase
                                font-bold
                                tracking-wider
                                text-slate-500
                            "
                        >
                            Total Pelanggaran Register F
                        </span>

                        <p
                            class="
                                text-xs
                                text-slate-400
                                mt-1
                            "
                        >
                            Tahun {{ $tahun }}
                        </p>

                        <div
                            class="
                                flex
                                items-baseline
                                gap-2
                                mt-2
                            "
                        >

                            <h2
                                class="
                                    text-3xl
                                    font-extrabold
                                    text-slate-900
                                "
                            >
                                {{ number_format($totalSemua) }}
                            </h2>

                            <span
                                class="
                                    text-sm
                                    text-slate-500
                                "
                            >
                                kali
                            </span>

                        </div>

                    </div>


                    <div
                        class="
                            p-3
                            bg-blue-600
                            rounded-lg
                            text-white
                        "
                    >

                        <i
                            class="
                                fa-solid
                                fa-file-circle-exclamation
                                text-xl
                            "
                        ></i>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 REKAP BULANAN
            ================================================== --}}

            <div
                class="
                    bg-white
                    rounded-xl
                    shadow-sm
                    border
                    border-slate-200
                    overflow-hidden
                "
            >

                {{-- HEADER REKAP --}}

                <div
                    class="
                        p-6
                        border-b
                        border-slate-100
                    "
                >

                    <div
                        class="
                            flex
                            flex-col
                            lg:flex-row
                            lg:items-center
                            lg:justify-between
                            gap-4
                        "
                    >

                        <div>

                            <h2
                                class="
                                    font-bold
                                    text-slate-900
                                    text-lg
                                "
                            >

                                <i
                                    class="
                                        fa-solid
                                        fa-chart-column
                                        text-blue-600
                                        mr-2
                                    "
                                ></i>

                                Jumlah Pelanggaran Per Bulan

                            </h2>

                            <p
                                class="
                                    text-xs
                                    text-slate-500
                                    mt-1
                                "
                            >

                                WBP:

                                <strong
                                    class="
                                        text-slate-700
                                    "
                                >
                                    {{ $registerF->nama_wbp }}
                                </strong>

                            </p>

                        </div>


                        {{-- PILIH TAHUN --}}

                        <form
                            method="GET"
                            action="{{ route('register-f.show', $registerF->id) }}"
                        >

                            <select
                                name="tahun"
                                class="
                                    bg-white
                                    border
                                    border-slate-200
                                    text-xs
                                    text-slate-700
                                    rounded-lg
                                    px-4
                                    py-2.5
                                    focus:outline-none
                                    focus:ring-2
                                    focus:ring-blue-500
                                    focus:border-blue-500
                                "
                                onchange="this.form.submit()"
                            >

                                @php
                                    $tahun_sekarang = now()->year;
                                @endphp

                                @for(
                                    $t = $tahun_sekarang - 5;
                                    $t <= $tahun_sekarang + 1;
                                    $t++
                                )

                                    <option
                                        value="{{ $t }}"
                                        {{ $t == $tahun ? 'selected' : '' }}
                                    >
                                        {{ $t }}
                                    </option>

                                @endfor

                            </select>

                        </form>

                    </div>

                </div>


                {{-- TABLE REKAP --}}

                <div
                    class="
                        overflow-x-auto
                        table-scroll
                    "
                >

                    <table
                        class="
                            w-full
                            text-left
                            text-xs
                            text-slate-600
                        "
                    >

                        <thead
                            class="
                                bg-slate-50
                                text-slate-700
                                uppercase
                                font-semibold
                                text-[10px]
                                border-b
                                border-slate-200
                            "
                        >

                            <tr>

                                <th class="p-4">
                                    No
                                </th>

                                <th class="p-4">
                                    Bulan
                                </th>

                                <th class="p-4">
                                    Jumlah Pelanggaran
                                </th>

                            </tr>

                        </thead>


                        <tbody
                            class="
                                divide-y
                                divide-slate-100
                            "
                        >

                            @foreach(
                                $rekap
                                as $bulan => $data
                            )

                                <tr
                                    class="
                                        hover:bg-slate-50
                                        transition
                                    "
                                >

                                    <td
                                        class="
                                            p-4
                                            font-bold
                                            text-slate-800
                                        "
                                    >
                                        {{ $loop->iteration }}
                                    </td>

                                    <td
                                        class="
                                            p-4
                                            font-semibold
                                            text-slate-700
                                        "
                                    >
                                        {{ $namaBulan[$bulan] }}
                                    </td>

                                    <td class="p-4">

                                        <span
                                            class="
                                                text-blue-600
                                                font-bold
                                                text-sm
                                            "
                                        >
                                            {{ $data['total'] }}
                                        </span>

                                        <span
                                            class="
                                                text-slate-500
                                                ml-1
                                            "
                                        >
                                            kali
                                        </span>

                                    </td>

                                </tr>

                            @endforeach


                            {{-- TOTAL --}}

                            <tr
                                class="
                                    bg-slate-50
                                    border-t
                                    border-slate-200
                                "
                            >

                                <td
                                    colspan="2"
                                    class="
                                        p-4
                                        text-right
                                        font-bold
                                        text-slate-800
                                    "
                                >
                                    TOTAL
                                </td>

                                <td class="p-4">

                                    <span
                                        class="
                                            text-blue-600
                                            font-extrabold
                                            text-sm
                                        "
                                    >
                                        {{ $totalSemua }}
                                    </span>

                                    <span
                                        class="
                                            text-slate-500
                                            ml-1
                                        "
                                    >
                                        kali
                                    </span>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- =================================================
                 RIWAYAT PELANGGARAN
            ================================================== --}}

            <div
                class="
                    bg-white
                    rounded-xl
                    shadow-sm
                    border
                    border-slate-200
                    overflow-hidden
                "
            >

                {{-- HEADER --}}

                <div
                    class="
                        p-6
                        border-b
                        border-slate-100
                    "
                >

                    <h2
                        class="
                            font-bold
                            text-slate-900
                            text-lg
                        "
                    >

                        <i
                            class="
                                fa-solid
                                fa-list
                                text-blue-600
                                mr-2
                            "
                        ></i>

                        Riwayat Pelanggaran

                    </h2>

                    <p
                        class="
                            text-xs
                            text-slate-500
                            mt-1
                        "
                    >

                        Seluruh Register F milik

                        <strong
                            class="
                                text-slate-700
                            "
                        >
                            {{ $registerF->nama_wbp }}
                        </strong>

                    </p>

                </div>


                {{-- TABLE --}}

                <div
                    class="
                        overflow-x-auto
                        table-scroll
                    "
                >

                    <table
                        class="
                            detail-table
                            w-full
                            text-left
                            text-xs
                            text-slate-600
                        "
                    >

                        <thead
                            class="
                                bg-slate-50
                                text-slate-700
                                uppercase
                                font-semibold
                                text-[10px]
                                border-b
                                border-slate-200
                            "
                        >

                            <tr>

                                <th class="p-4">
                                    No
                                </th>

                                <th class="p-4">
                                    Tanggal
                                </th>

                                <th class="p-4">
                                    Jenis Pelanggaran
                                </th>

                                <th class="p-4">
                                    Kronologi
                                </th>

                                <th class="p-4">
                                    Hukuman Tata Tertib
                                </th>

                                <th class="p-4">
                                    Selesai Hukuman
                                </th>

                                <th class="p-4">
                                    Selesai Register F
                                </th>

                                <th class="p-4">
                                    Status Data
                                </th>

                                <th class="p-4">
                                    Keterangan
                                </th>

                            </tr>

                        </thead>


                        <tbody
                            class="
                                divide-y
                                divide-slate-100
                            "
                        >

                            @forelse(
                                $seluruhRiwayat
                                as $row
                            )

                                @php

                                    /*
                                    |--------------------------------------------------------------------------
                                    | JENIS PELANGGARAN
                                    |--------------------------------------------------------------------------
                                    */

                                    $jenisPelanggaran = strtolower(
                                        trim(
                                            $row->jenis_pelanggaran
                                            ?? ''
                                        )
                                    );


                                    /*
                                    |--------------------------------------------------------------------------
                                    | TANGGAL MULAI HUKUMAN
                                    |--------------------------------------------------------------------------
                                    */

                                    $tanggalMulai = !empty(
                                        $row->tanggal_mulai_hukuman
                                    )
                                        ? \Carbon\Carbon::parse(
                                            $row->tanggal_mulai_hukuman
                                        )
                                        : null;


                                    /*
                                    |--------------------------------------------------------------------------
                                    | DATA HUKUMAN
                                    |--------------------------------------------------------------------------
                                    */

                                    $tutupanSelesai = null;
                                    $laranganMulai = null;
                                    $laranganSelesai = null;
                                    $kebersihanMulai = null;
                                    $kebersihanSelesai = null;


                                    /*
                                    |--------------------------------------------------------------------------
                                    | PELANGGARAN BERAT
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        $jenisPelanggaran === 'berat'
                                        && $tanggalMulai
                                    ) {

                                        // Tutupan sunyi 12 hari
                                        $tutupanSelesai =
                                            $tanggalMulai
                                                ->copy()
                                                ->addDays(11);


                                        // Larangan dimulai setelah tutupan
                                        $laranganMulai =
                                            $tutupanSelesai
                                                ->copy()
                                                ->addDay();


                                        // Larangan 12 hari
                                        $laranganSelesai =
                                            $laranganMulai
                                                ->copy()
                                                ->addDays(11);


                                        // Kebersihan dimulai bersamaan
                                        $kebersihanMulai =
                                            $laranganMulai
                                                ->copy();


                                        // Kebersihan 30 hari
                                        $kebersihanSelesai =
                                            $kebersihanMulai
                                                ->copy()
                                                ->addDays(29);

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | SELESAI HUKUMAN
                                    |--------------------------------------------------------------------------
                                    */

                                    $tanggalSelesaiHukuman =
                                        !empty(
                                            $row->tanggal_selesai_hukuman
                                        )
                                            ? \Carbon\Carbon::parse(
                                                $row->tanggal_selesai_hukuman
                                            )
                                            : null;


                                    /*
                                    |--------------------------------------------------------------------------
                                    | SELESAI REGISTER F
                                    |--------------------------------------------------------------------------
                                    */

                                    $tanggalSelesaiRegister =
                                        !empty(
                                            $row->tanggal_selesai_register_f
                                        )
                                            ? \Carbon\Carbon::parse(
                                                $row->tanggal_selesai_register_f
                                            )
                                            : null;


                                    /*
                                    |--------------------------------------------------------------------------
                                    | FALLBACK UNTUK DATA BERAT LAMA
                                    |--------------------------------------------------------------------------
                                    |
                                    | Jika tanggal selesai Register F belum
                                    | tersimpan di database, hitung dari
                                    | tutupan sunyi + 13 bulan.
                                    |
                                    */

                                    if (
                                        $jenisPelanggaran === 'berat'
                                        && $tutupanSelesai
                                        && !$tanggalSelesaiRegister
                                    ) {

                                        $tanggalSelesaiRegister =
                                            $tutupanSelesai
                                                ->copy()
                                                ->addMonths(13);

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | STATUS
                                    |--------------------------------------------------------------------------
                                    */

                                    $sudahSelesai = false;

                                    if (
                                        $tanggalSelesaiRegister
                                        && $tanggalSelesaiRegister->startOfDay()->lte(
                                            now()->startOfDay()
                                        )
                                    ) {

                                        $sudahSelesai = true;

                                    }

                                @endphp


                                <tr
                                    class="
                                        hover:bg-slate-50
                                        transition
                                    "
                                >

                                    {{-- NO --}}

                                    <td
                                        class="
                                            p-4
                                            font-bold
                                            text-slate-800
                                        "
                                    >
                                        {{ $loop->iteration }}
                                    </td>


                                    {{-- TANGGAL --}}

                                    <td class="p-4">

                                        @if(
                                            !empty(
                                                $row->tanggal_kejadian
                                            )
                                        )

                                            {{ \Carbon\Carbon::parse(
                                                $row->tanggal_kejadian
                                            )->format('d/m/Y') }}

                                        @else

                                            -

                                        @endif

                                    </td>


                                    {{-- JENIS PELANGGARAN --}}

                                    <td class="p-4">

                                        @if(
                                            $jenisPelanggaran === 'berat'
                                        )

                                            <span
                                                class="
                                                    inline-flex
                                                    items-center
                                                    gap-1
                                                    bg-red-100
                                                    text-red-700
                                                    px-2.5
                                                    py-1
                                                    rounded
                                                    text-[10px]
                                                    font-bold
                                                "
                                            >

                                                <i
                                                    class="
                                                        fa-solid
                                                        fa-triangle-exclamation
                                                        text-[9px]
                                                    "
                                                ></i>

                                                Berat

                                            </span>

                                        @elseif(
                                            $jenisPelanggaran === 'sedang'
                                        )

                                            <span
                                                class="
                                                    inline-flex
                                                    items-center
                                                    gap-1
                                                    bg-amber-100
                                                    text-amber-700
                                                    px-2.5
                                                    py-1
                                                    rounded
                                                    text-[10px]
                                                    font-bold
                                                "
                                            >

                                                <i
                                                    class="
                                                        fa-solid
                                                        fa-circle-exclamation
                                                        text-[9px]
                                                    "
                                                ></i>

                                                Sedang

                                            </span>

                                        @elseif(
                                            $jenisPelanggaran === 'ringan'
                                        )

                                            <span
                                                class="
                                                    inline-flex
                                                    items-center
                                                    gap-1
                                                    bg-blue-100
                                                    text-blue-700
                                                    px-2.5
                                                    py-1
                                                    rounded
                                                    text-[10px]
                                                    font-bold
                                                "
                                            >

                                                <i
                                                    class="
                                                        fa-solid
                                                        fa-circle-info
                                                        text-[9px]
                                                    "
                                                ></i>

                                                Ringan

                                            </span>

                                        @else

                                            <span
                                                class="
                                                    inline-flex
                                                    items-center
                                                    bg-slate-100
                                                    text-slate-600
                                                    px-2.5
                                                    py-1
                                                    rounded
                                                    text-[10px]
                                                    font-semibold
                                                "
                                            >
                                                -
                                            </span>

                                        @endif

                                    </td>


                                    {{-- KRONOLOGI --}}

                                    <td
                                        class="
                                            p-4
                                            kronologi-cell
                                        "
                                    >

                                        {!! nl2br(
                                            e(
                                                $row->kronologi
                                                ?? '-'
                                            )
                                        ) !!}

                                    </td>


                                    {{-- HUKUMAN --}}

                                    <td
                                        class="
                                            p-4
                                            hukuman-cell
                                        "
                                    >

                                        @if(
                                            $jenisPelanggaran === 'berat'
                                            && $tanggalMulai
                                        )

                                            <div
                                                class="
                                                    space-y-3
                                                "
                                            >

                                                {{-- TUTUPAN SUNYI --}}

                                                <div>

                                                    <div
                                                        class="
                                                            font-semibold
                                                            text-red-700
                                                        "
                                                    >
                                                        <i
                                                            class="
                                                                fa-solid
                                                                fa-door-closed
                                                                mr-1
                                                            "
                                                        ></i>

                                                        Tutupan Sunyi
                                                    </div>

                                                    <div
                                                        class="
                                                            text-[11px]
                                                            text-slate-500
                                                            mt-1
                                                        "
                                                    >

                                                        {{ $tanggalMulai->format('d/m/Y') }}

                                                        s/d

                                                        {{ $tutupanSelesai->format('d/m/Y') }}

                                                        <span
                                                            class="
                                                                text-slate-400
                                                            "
                                                        >
                                                            (12 hari)
                                                        </span>

                                                    </div>

                                                </div>


                                                {{-- LARANGAN --}}

                                                <div>

                                                    <div
                                                        class="
                                                            font-semibold
                                                            text-amber-700
                                                        "
                                                    >

                                                        <i
                                                            class="
                                                                fa-solid
                                                                fa-ban
                                                                mr-1
                                                            "
                                                        ></i>

                                                        Larangan Kunjungan,
                                                        Wartel & Belanja Koperasi

                                                    </div>

                                                    <div
                                                        class="
                                                            text-[11px]
                                                            text-slate-500
                                                            mt-1
                                                        "
                                                    >

                                                        {{ $laranganMulai->format('d/m/Y') }}

                                                        s/d

                                                        {{ $laranganSelesai->format('d/m/Y') }}

                                                        <span
                                                            class="
                                                                text-slate-400
                                                            "
                                                        >
                                                            (12 hari)
                                                        </span>

                                                    </div>

                                                </div>


                                                {{-- KEBERSIHAN --}}

                                                <div>

                                                    <div
                                                        class="
                                                            font-semibold
                                                            text-blue-700
                                                        "
                                                    >

                                                        <i
                                                            class="
                                                                fa-solid
                                                                fa-broom
                                                                mr-1
                                                            "
                                                        ></i>

                                                        Pembinaan Kebersihan

                                                    </div>

                                                    <div
                                                        class="
                                                            text-[11px]
                                                            text-slate-500
                                                            mt-1
                                                        "
                                                    >

                                                        {{ $kebersihanMulai->format('d/m/Y') }}

                                                        s/d

                                                        {{ $kebersihanSelesai->format('d/m/Y') }}

                                                        <span
                                                            class="
                                                                text-slate-400
                                                            "
                                                        >
                                                            (30 hari)
                                                        </span>

                                                    </div>

                                                    <div
                                                        class="
                                                            text-[10px]
                                                            text-slate-400
                                                            mt-1
                                                        "
                                                    >
                                                        Tetap mengikuti kegiatan pembinaan.
                                                    </div>

                                                </div>

                                            </div>

                                        @else

                                            {!! nl2br(
                                                e(
                                                    $row->hukuman_tata_tertib
                                                    ?? '-'
                                                )
                                            ) !!}

                                        @endif

                                    </td>


                                    {{-- SELESAI HUKUMAN --}}

                                    <td class="p-4">

                                        @if(
                                            $tanggalSelesaiHukuman
                                        )

                                            {{ $tanggalSelesaiHukuman->format('d/m/Y') }}

                                        @elseif(
                                            $jenisPelanggaran === 'berat'
                                            && $kebersihanSelesai
                                        )

                                            {{ $kebersihanSelesai->format('d/m/Y') }}

                                        @else

                                            -

                                        @endif

                                    </td>


                                    {{-- SELESAI REGISTER F --}}

                                    <td class="p-4">

                                        @if(
                                            $tanggalSelesaiRegister
                                        )

                                            <div
                                                class="
                                                    font-semibold
                                                    text-slate-700
                                                "
                                            >
                                                {{ $tanggalSelesaiRegister->format('d/m/Y') }}
                                            </div>

                                            @if(
                                                $jenisPelanggaran === 'berat'
                                            )

                                                <div
                                                    class="
                                                        text-[10px]
                                                        text-slate-400
                                                        mt-1
                                                    "
                                                >
                                                    Tutupan sunyi + 13 bulan
                                                </div>

                                            @endif

                                        @else

                                            -

                                        @endif

                                    </td>


                                    {{-- STATUS DATA --}}

                                    <td class="p-4">

                                        @if(
                                            $sudahSelesai
                                        )

                                            <span
                                                class="
                                                    bg-emerald-100
                                                    text-emerald-700
                                                    px-2.5
                                                    py-1
                                                    rounded
                                                    text-[10px]
                                                    font-semibold
                                                    inline-flex
                                                    items-center
                                                    gap-1
                                                "
                                            >

                                                <i
                                                    class="
                                                        fa-solid
                                                        fa-circle-check
                                                        text-[9px]
                                                    "
                                                ></i>

                                                Selesai

                                            </span>

                                        @else

                                            <span
                                                class="
                                                    bg-amber-100
                                                    text-amber-700
                                                    px-2.5
                                                    py-1
                                                    rounded
                                                    text-[10px]
                                                    font-semibold
                                                    inline-flex
                                                    items-center
                                                    gap-1
                                                "
                                            >

                                                <i
                                                    class="
                                                        fa-solid
                                                        fa-clock
                                                        text-[9px]
                                                    "
                                                ></i>

                                                Belum Selesai

                                            </span>

                                        @endif

                                    </td>


                                    {{-- KETERANGAN --}}

                                    <td
                                        class="
                                            p-4
                                            keterangan-cell
                                        "
                                    >

                                        @if(
                                            !empty(
                                                $row->keterangan
                                            )
                                        )

                                            {!! nl2br(
                                                e(
                                                    $row->keterangan
                                                )
                                            ) !!}

                                        @else

                                            -

                                        @endif

                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td
                                        colspan="9"
                                        class="
                                            p-12
                                            text-center
                                        "
                                    >

                                        <div
                                            class="
                                                flex
                                                flex-col
                                                items-center
                                                justify-center
                                            "
                                        >

                                            <div
                                                class="
                                                    w-14
                                                    h-14
                                                    bg-slate-100
                                                    rounded-full
                                                    flex
                                                    items-center
                                                    justify-center
                                                    mb-3
                                                "
                                            >

                                                <i
                                                    class="
                                                        fa-solid
                                                        fa-file-circle-xmark
                                                        text-slate-300
                                                        text-xl
                                                    "
                                                ></i>

                                            </div>


                                            <p
                                                class="
                                                    font-semibold
                                                    text-slate-700
                                                    text-sm
                                                "
                                            >
                                                Belum ada riwayat Register F
                                            </p>


                                            <p
                                                class="
                                                    text-xs
                                                    text-slate-400
                                                    mt-1
                                                "
                                            >
                                                Riwayat pelanggaran WBP
                                                akan tampil di sini.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- =================================================
                 INFORMASI
            ================================================== --}}

            <div
                class="
                    bg-white
                    rounded-xl
                    p-6
                    shadow-sm
                    border
                    border-slate-200
                "
            >

                <div
                    class="
                        flex
                        items-start
                        gap-4
                    "
                >

                    <div
                        class="
                            w-10
                            h-10
                            bg-blue-50
                            text-blue-600
                            rounded-lg
                            flex
                            items-center
                            justify-center
                            flex-shrink-0
                        "
                    >

                        <i
                            class="
                                fa-solid
                                fa-circle-info
                            "
                        ></i>

                    </div>


                    <div>

                        <h3
                            class="
                                font-bold
                                text-slate-900
                                text-sm
                            "
                        >
                            Informasi Detail Register F
                        </h3>


                        <p
                            class="
                                text-xs
                                text-slate-500
                                mt-1
                                leading-relaxed
                            "
                        >
                            Halaman ini menampilkan seluruh
                            riwayat pelanggaran Register F
                            berdasarkan nama WBP. Data yang
                            masih aktif diambil dari Register F,
                            sedangkan data yang telah selesai
                            ditampilkan dari History Register F.
                        </p>


                        {{-- INFORMASI BERAT --}}

                        <div
                            class="
                                mt-4
                                p-4
                                bg-red-50
                                border
                                border-red-100
                                rounded-lg
                            "
                        >

                            <div
                                class="
                                    text-xs
                                    font-bold
                                    text-red-700
                                    mb-2
                                "
                            >

                                <i
                                    class="
                                        fa-solid
                                        fa-triangle-exclamation
                                        mr-1
                                    "
                                ></i>

                                Pelanggaran Berat

                            </div>


                            <div
                                class="
                                    text-[11px]
                                    text-red-600
                                    leading-relaxed
                                "
                            >

                                Tutupan sunyi selama 12 hari,
                                dilanjutkan larangan kunjungan,
                                wartel, dan belanja koperasi
                                selama 12 hari, serta pembinaan
                                kebersihan selama 30 hari dan
                                tetap mengikuti kegiatan pembinaan.

                                <br><br>

                                Selesai Register F dihitung
                                berdasarkan tanggal selesai
                                tutupan sunyi ditambah 13 bulan.

                            </div>

                        </div>


                        {{-- STATUS --}}

                        <div
                            class="
                                flex
                                flex-wrap
                                gap-3
                                mt-4
                            "
                        >

                            <span
                                class="
                                    bg-amber-50
                                    text-amber-700
                                    border
                                    border-amber-100
                                    px-3
                                    py-1.5
                                    rounded-lg
                                    text-[10px]
                                    font-semibold
                                "
                            >

                                <i
                                    class="
                                        fa-solid
                                        fa-clock
                                        mr-1
                                    "
                                ></i>

                                Belum Selesai

                            </span>


                            <span
                                class="
                                    bg-emerald-50
                                    text-emerald-700
                                    border
                                    border-emerald-100
                                    px-3
                                    py-1.5
                                    rounded-lg
                                    text-[10px]
                                    font-semibold
                                "
                            >

                                <i
                                    class="
                                        fa-solid
                                        fa-circle-check
                                        mr-1
                                    "
                                ></i>

                                Selesai

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </main>

    </div>

</div>

</body>

</html>