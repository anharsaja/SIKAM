<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        History Register F - SIKAM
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


    <style>

        /* =========================================================
           LOGO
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
                0 8px 20px rgba(
                    37,
                    99,
                    235,
                    0.25
                );

        }


        @media (max-width: 768px) {

            .logo-dashboard {

                width: 60px;
                height: 60px;
                min-width: 60px;

                font-size: 1.5rem;

            }

        }


        /* =========================================================
           TABLE
        ========================================================== */

        .table-scroll {

            scrollbar-width: thin;

        }


        #registerTable th,
        #registerTable td {

            white-space: nowrap;

        }


        #registerTable td.kronologi-cell {

            white-space: normal;

            min-width: 260px;

            max-width: 350px;

            line-height: 1.5;

        }


        #registerTable td.hukuman-cell {

            white-space: normal;

            min-width: 500px;

            max-width: 650px;

            line-height: 1.6;

            vertical-align: top;

        }


        #registerTable td.keterangan-cell {

            white-space: normal;

            min-width: 180px;

            max-width: 250px;

            line-height: 1.5;

        }


        /* =========================================================
           ITEM HUKUMAN
        ========================================================== */

        .hukuman-item {

            margin-bottom: 14px;

            padding: 16px;

            border-radius: 12px;

            border: 1px solid #e2e8f0;

            background: #f8fafc;

        }


        .hukuman-item:last-child {

            margin-bottom: 0;

        }


        /* =========================================================
           WARNA KOTAK HUKUMAN
        ========================================================== */

        .hukuman-item.tutupan-box {

            background: #fff1f2;

            border-color: #fecaca;

        }


        .hukuman-item.larangan-box {

            background: #fff7ed;

            border-color: #fed7aa;

        }


        .hukuman-item.kebersihan-box {

            background: #eff6ff;

            border-color: #bfdbfe;

        }


        /* =========================================================
           KOTAK HUKUMAN DEFAULT
        ========================================================== */

        .hukuman-item.default-box {

            background: #f8fafc;

            border-color: #e2e8f0;

        }


        /* =========================================================
           JUDUL HUKUMAN
        ========================================================== */

        .hukuman-judul {

            font-weight: 700;

            margin-bottom: 3px;

            display: flex;

            align-items: flex-start;

            gap: 8px;

        }


        /* =========================================================
           WARNA HUKUMAN
        ========================================================== */

        .hukuman-tutupan {

            color: #b91c1c;

        }


        .hukuman-larangan {

            color: #c2410c;

        }


        .hukuman-kebersihan {

            color: #2563eb;

        }


        .hukuman-default {

            color: #475569;

        }


        /* =========================================================
           IKON HUKUMAN
        ========================================================== */

        .hukuman-icon {

            width: 18px;

            min-width: 18px;

            text-align: center;

            margin-top: 2px;

        }


        /* =========================================================
           TANGGAL HUKUMAN
        ========================================================== */

        .hukuman-tanggal {

            font-weight: 500;

            color: #64748b;

            margin-left: 26px;

        }


        /* =========================================================
           STATUS HUKUMAN
        ========================================================== */

        .status-hukuman {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            margin-top: 5px;

            margin-left: 26px;

            padding: 4px 8px;

            border-radius: 6px;

            font-size: 10px;

            font-weight: 700;

        }


        .status-selesai {

            background: #dcfce7;

            color: #15803d;

        }


        .status-berjalan {

            background: #dbeafe;

            color: #2563eb;

        }


        .status-belum {

            background: #fef3c7;

            color: #b45309;

        }


        /* =========================================================
           BADGE JENIS PELANGGARAN
        ========================================================== */

        .badge-berat {

            background: #fee2e2;

            color: #b91c1c;

        }


        .badge-sedang {

            background: #fef3c7;

            color: #b45309;

        }


        .badge-ringan {

            background: #dbeafe;

            color: #1d4ed8;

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


<div class="flex min-h-screen">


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
                        flex
                        items-center
                        gap-3
                        w-full
                    "
                >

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
                 MENU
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

                        {{ request()->routeIs('dashboard')
                            ? 'bg-blue-600 text-white'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                        }}
                    "
                >

                    <i class="fa-solid fa-chart-pie w-5 text-center"></i>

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

                        {{ request()->routeIs('register-f.index')
                            || request()->routeIs('register-f.create')
                            || request()->routeIs('register-f.edit')
                            || request()->routeIs('register-f.show')
                            ? 'bg-blue-600 text-white'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                        }}
                    "
                >

                    <i class="fa-solid fa-file-shield w-5 text-center"></i>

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

                        {{ request()->routeIs('register-f.history')
                            || request()->routeIs('register-f.history.show')
                            ? 'bg-blue-600 text-white'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                        }}
                    "
                >

                    <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i>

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

                        {{ request()->routeIs('mapenalink.index')
                            || request()->routeIs('mapenalink.create')
                            || request()->routeIs('mapenalink.edit')
                            ? 'bg-blue-600 text-white'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                        }}
                    "
                >

                    <i class="fa-solid fa-user-group w-5 text-center"></i>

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

                        {{ request()->routeIs('mapenalink.history')
                            ? 'bg-blue-600 text-white'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                        }}
                    "
                >

                    <i class="fa-solid fa-box-archive w-5 text-center"></i>

                    <span>
                        History Mapenaling
                    </span>

                </a>

            </nav>

        </div>


        {{-- =================================================
             FOOTER SIDEBAR
        ================================================== --}}

        <div
            class="
                border-t
                border-slate-800
                pt-5
                px-2
            "
        >

            <div
                class="
                    flex
                    items-center
                    justify-between
                    text-sm
                "
            >

                <span
                    class="
                        text-slate-400
                        text-sm
                    "
                >
                    Versi 2.0 Modern
                </span>


                <span
                    class="
                        bg-emerald-500/10
                        text-emerald-400
                        text-xs
                        px-2.5
                        py-1.5
                        rounded-md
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
            min-w-0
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

            <div>

                <h1
                    class="
                        text-2xl
                        font-bold
                        text-white
                    "
                >
                    History Register F
                </h1>


                <p
                    class="
                        text-sm
                        text-slate-400
                        mt-0.5
                    "
                >
                    Data Register F yang telah selesai
                </p>

            </div>


            @php

                $hariIni =
                    \Carbon\Carbon::now();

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

        </header>


        {{-- =====================================================
             CONTENT
        ====================================================== --}}

        <main
            class="
                p-8
                space-y-8
            "
        >


            {{-- =================================================
                 NOTIFIKASI
            ================================================== --}}

            @if(session('success'))

                <div
                    class="
                        bg-emerald-50
                        border
                        border-emerald-200
                        text-emerald-700
                        px-4
                        py-3
                        rounded-lg
                        text-sm
                    "
                >

                    <i
                        class="
                            fa-solid
                            fa-circle-check
                            mr-2
                        "
                    ></i>

                    {{ session('success') }}

                </div>

            @endif


            @if(session('error'))

                <div
                    class="
                        bg-red-50
                        border
                        border-red-200
                        text-red-700
                        px-4
                        py-3
                        rounded-lg
                        text-sm
                    "
                >

                    <i
                        class="
                            fa-solid
                            fa-circle-exclamation
                            mr-2
                        "
                    ></i>

                    {{ session('error') }}

                </div>

            @endif


            {{-- =====================================================
                 STATISTIK
            ====================================================== --}}

            <div
                class="
                    grid
                    grid-cols-1
                    md:grid-cols-2
                    lg:grid-cols-3
                    gap-6
                "
            >

                {{-- TOTAL HISTORY --}}

                <div
                    class="
                        bg-slate-900
                        text-white
                        rounded-xl
                        p-5
                        shadow-sm
                    "
                >

                    <div
                        class="
                            flex
                            justify-between
                            items-start
                        "
                    >

                        <div>

                            <span
                                class="
                                    text-xs
                                    uppercase
                                    font-bold
                                    tracking-wider
                                    text-slate-400
                                "
                            >
                                History Register F
                            </span>


                            <h2
                                class="
                                    text-3xl
                                    font-extrabold
                                    mt-1
                                "
                            >
                                {{ number_format($total) }}
                            </h2>

                        </div>


                        <div
                            class="
                                p-2.5
                                bg-blue-600
                                rounded-lg
                            "
                        >

                            <i
                                class="
                                    fa-solid
                                    fa-file-circle-check
                                    text-lg
                                "
                            ></i>

                        </div>

                    </div>


                    <span
                        class="
                            text-[11px]
                            text-slate-400
                            mt-3
                            block
                        "
                    >
                        Seluruh Register F yang telah selesai
                    </span>

                </div>


                {{-- STATUS --}}

                <div
                    class="
                        bg-slate-900
                        text-white
                        rounded-xl
                        p-5
                        shadow-sm
                    "
                >

                    <div
                        class="
                            flex
                            justify-between
                            items-start
                        "
                    >

                        <div>

                            <span
                                class="
                                    text-xs
                                    uppercase
                                    font-bold
                                    tracking-wider
                                    text-slate-400
                                "
                            >
                                Status Data
                            </span>


                            <h2
                                class="
                                    text-lg
                                    font-extrabold
                                    mt-2
                                "
                            >
                                Selesai
                            </h2>

                        </div>


                        <div
                            class="
                                p-2.5
                                bg-emerald-600
                                rounded-lg
                            "
                        >

                            <i
                                class="
                                    fa-solid
                                    fa-circle-check
                                    text-lg
                                "
                            ></i>

                        </div>

                    </div>


                    <span
                        class="
                            text-[11px]
                            text-emerald-400
                            mt-3
                            block
                        "
                    >
                        Register F yang telah selesai
                    </span>

                </div>


                {{-- ADMINISTRASI --}}

                <div
                    class="
                        bg-slate-900
                        text-white
                        rounded-xl
                        p-5
                        shadow-sm
                    "
                >

                    <div
                        class="
                            flex
                            justify-between
                            items-start
                        "
                    >

                        <div>

                            <span
                                class="
                                    text-xs
                                    uppercase
                                    font-bold
                                    tracking-wider
                                    text-slate-400
                                "
                            >
                                Administrasi
                            </span>


                            <h2
                                class="
                                    text-lg
                                    font-extrabold
                                    mt-2
                                "
                            >
                                History Register F
                            </h2>

                        </div>


                        <div
                            class="
                                p-2.5
                                bg-indigo-600
                                rounded-lg
                            "
                        >

                            <i
                                class="
                                    fa-solid
                                    fa-folder-open
                                    text-lg
                                "
                            ></i>

                        </div>

                    </div>


                    <span
                        class="
                            text-[11px]
                            text-slate-400
                            mt-3
                            block
                        "
                    >
                        Arsip data pelanggaran WBP
                    </span>

                </div>

            </div>


            {{-- =====================================================
                 TABLE CARD
            ====================================================== --}}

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


                {{-- =================================================
                     TABLE HEADER
                ================================================== --}}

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
                                History Register F
                            </h2>


                            <p
                                class="
                                    text-xs
                                    text-slate-500
                                    mt-1
                                "
                            >
                                Daftar Register F yang telah selesai
                            </p>

                        </div>


                        <div
                            class="
                                flex
                                flex-col
                                sm:flex-row
                                gap-3
                            "
                        >

                            {{-- SEARCH --}}

                            <form
                                method="GET"
                                action="{{ route('register-f.history') }}"
                                class="relative"
                            >

                                <input
                                    type="text"
                                    name="search"
                                    id="searchInput"
                                    value="{{ $search ?? '' }}"
                                    placeholder="Cari nama WBP..."
                                    class="
                                        bg-slate-50
                                        border
                                        border-slate-200
                                        text-xs
                                        text-slate-700
                                        rounded-lg
                                        pl-9
                                        pr-4
                                        py-2.5
                                        focus:outline-none
                                        focus:ring-2
                                        focus:ring-blue-500
                                        focus:border-blue-500
                                        w-64
                                    "
                                >


                                <i
                                    class="
                                        fa-solid
                                        fa-magnifying-glass
                                        absolute
                                        left-3
                                        top-3
                                        text-slate-400
                                        text-xs
                                    "
                                ></i>

                            </form>


                            {{-- KEMBALI REGISTER F AKTIF --}}

                            <a
                                href="{{ route('register-f.index') }}"
                                class="
                                    bg-blue-600
                                    hover:bg-blue-700
                                    text-white
                                    text-xs
                                    font-semibold
                                    px-4
                                    py-2.5
                                    rounded-lg
                                    flex
                                    items-center
                                    justify-center
                                    gap-2
                                "
                            >

                                <i class="fa-solid fa-arrow-left"></i>

                                Register F Aktif

                            </a>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     TABLE
                ================================================== --}}

                <div
                    class="
                        overflow-x-auto
                        table-scroll
                    "
                >

                    <table
                        id="registerTable"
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
                                    Nama WBP
                                </th>

                                <th class="p-4">
                                    Jenis Pelanggaran
                                </th>

                                <th class="p-4">
                                    Kronologi Kejadian
                                </th>

                                <th class="p-4">
                                    Tanggal Kejadian
                                </th>

                                <th class="p-4">
                                    Hukuman Tata Tertib Dilaksanakan Dari Tanggal s/d Tanggal
                                </th>

                                <th class="p-4">
                                    Selesai Register F
                                </th>

                                <th class="p-4">
                                    Status
                                </th>

                                <th class="p-4">
                                    Keterangan
                                </th>

                                <th class="p-4 text-center">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody
                            class="
                                divide-y
                                divide-slate-200
                            "
                        >

                            @forelse($history as $index => $row)

                                @php

                                    /*
                                    |--------------------------------------------------------------------------
                                    | JENIS PELANGGARAN
                                    |--------------------------------------------------------------------------
                                    */

                                    $jenis =
                                        strtolower(
                                            trim(
                                                $row->jenis_pelanggaran ?? ''
                                            )
                                        );


                                    /*
                                    |--------------------------------------------------------------------------
                                    | DETEKSI DATA LAMA
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        $jenis === ''
                                        &&
                                        !empty(
                                            $row->hukuman_tata_tertib
                                        )
                                        &&
                                        str_contains(
                                            strtolower(
                                                $row->hukuman_tata_tertib
                                            ),
                                            'tutupan sunyi'
                                        )
                                    ) {

                                        $jenis = 'berat';

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | TANGGAL DARI DATABASE
                                    |--------------------------------------------------------------------------
                                    */

                                    $tanggalMulai =
                                        !empty(
                                            $row->tanggal_mulai_hukuman
                                        )
                                            ? \Carbon\Carbon::parse(
                                                $row->tanggal_mulai_hukuman
                                            )
                                            : null;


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
                                    | ARRAY HUKUMAN
                                    |--------------------------------------------------------------------------
                                    */

                                    $hukuman = [];


                                    /*
                                    |--------------------------------------------------------------------------
                                    | TEKS HUKUMAN
                                    |--------------------------------------------------------------------------
                                    */

                                    $teksHukuman =
                                        trim(
                                            $row->hukuman_tata_tertib ?? ''
                                        );


                                    /*
                                    |--------------------------------------------------------------------------
                                    | PELANGGARAN BERAT
                                    |--------------------------------------------------------------------------
                                    |
                                    | Pelanggaran berat terdiri dari:
                                    |
                                    | 1. Tutupan sunyi 12 hari
                                    | 2. Larangan wartel/kunjungan/koperasi 12 hari
                                    | 3. Pembinaan kebersihan 30 hari
                                    |
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        str_contains(
                                            $jenis,
                                            'berat'
                                        )
                                        &&
                                        $tanggalMulai
                                    ) {

                                        /*
                                        |--------------------------------------------------------------------------
                                        | HUKUMAN 1
                                        |--------------------------------------------------------------------------
                                        */

                                        $tutupanMulai =
                                            $tanggalMulai->copy();


                                        $tutupanSelesai =
                                            $tanggalMulai
                                                ->copy()
                                                ->addDays(11);


                                        $hukuman[] = [

                                            'judul' =>
                                                'Tutupan sunyi selama 12 (dua belas) hari',

                                            'mulai' =>
                                                $tutupanMulai,

                                            'selesai' =>
                                                $tutupanSelesai,

                                            'tipe' =>
                                                'tutupan',

                                        ];


                                        /*
                                        |--------------------------------------------------------------------------
                                        | HUKUMAN 2
                                        |--------------------------------------------------------------------------
                                        */

                                        $laranganMulai =
                                            $tutupanSelesai
                                                ->copy()
                                                ->addDay();


                                        $laranganSelesai =
                                            $laranganMulai
                                                ->copy()
                                                ->addDays(11);


                                        $hukuman[] = [

                                            'judul' =>
                                                'Tidak diperbolehkan wartel, menerima kunjungan, dan belanja koperasi selama 12 (dua belas) hari',

                                            'mulai' =>
                                                $laranganMulai,

                                            'selesai' =>
                                                $laranganSelesai,

                                            'tipe' =>
                                                'larangan',

                                        ];


                                        /*
                                        |--------------------------------------------------------------------------
                                        | HUKUMAN 3
                                        |--------------------------------------------------------------------------
                                        */

                                        $kebersihanMulai =
                                            $laranganMulai->copy();


                                        $kebersihanSelesai =
                                            $kebersihanMulai
                                                ->copy()
                                                ->addDays(29);


                                        $hukuman[] = [

                                            'judul' =>
                                                'Melaksanakan pembinaan kebersihan selama 30 (tiga puluh) hari serta tetap mengikuti kegiatan pembinaan',

                                            'mulai' =>
                                                $kebersihanMulai,

                                            'selesai' =>
                                                $kebersihanSelesai,

                                            'tipe' =>
                                                'kebersihan',

                                        ];

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | PELANGGARAN SEDANG / RINGAN
                                    |--------------------------------------------------------------------------
                                    |
                                    | BAGIAN INI YANG DIPERBAIKI.
                                    |
                                    | Kalau teks database mempunyai lebih dari
                                    | satu tanggal, masing-masing hukuman akan
                                    | dibuat menjadi item terpisah.
                                    |
                                    |--------------------------------------------------------------------------
                                    */

                                    elseif (
                                        $teksHukuman !== ''
                                    ) {

                                        /*
                                        |--------------------------------------------------------------------------
                                        | DETEKSI POLA:
                                        |
                                        | 1. PEMBINAAN KEBERSIHAN
                                        | 2. TIDAK DIPERBOLEHKAN ...
                                        |--------------------------------------------------------------------------
                                        */

                                        $polaKebersihan =
                                            '/
                                                (melaksanakan\s+pembinaan\s+kebersihan.*?)
                                                (?=
                                                    \b(?:TIDAK\s+DIPERBOLEHKAN|tidak\s+diperbolehkan)
                                                    |
                                                    $
                                                )
                                            /isx';


                                        $polaLarangan =
                                            '/
                                                (
                                                    (?:TIDAK\s+DIPERBOLEHKAN|tidak\s+diperbolehkan)
                                                    .*?
                                                )
                                                (?=
                                                    \b(?:MELAKSANAKAN|melaksanakan)
                                                    |
                                                    $
                                                )
                                            /isx';


                                        /*
                                        |--------------------------------------------------------------------------
                                        | AMBIL PEMBINAAN KEBERSIHAN
                                        |--------------------------------------------------------------------------
                                        */

                                        preg_match(
                                            $polaKebersihan,
                                            $teksHukuman,
                                            $hasilKebersihan
                                        );


                                        /*
                                        |--------------------------------------------------------------------------
                                        | AMBIL LARANGAN
                                        |--------------------------------------------------------------------------
                                        */

                                        preg_match(
                                            $polaLarangan,
                                            $teksHukuman,
                                            $hasilLarangan
                                        );


                                        /*
                                        |--------------------------------------------------------------------------
                                        | CEK TANGGAL PADA HUKUMAN KEBERSIHAN
                                        |--------------------------------------------------------------------------
                                        */

                                        $tanggalKebersihan =
                                            [];

                                        if (
                                            !empty(
                                                $hasilKebersihan[1]
                                            )
                                        ) {

                                            preg_match_all(
                                                '/
                                                    (\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4})
                                                    \s*
                                                    s\/d
                                                    \s*
                                                    (\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4})
                                                /ix',
                                                $hasilKebersihan[1],
                                                $tanggalKebersihan
                                            );

                                        }


                                        /*
                                        |--------------------------------------------------------------------------
                                        | CEK TANGGAL PADA HUKUMAN LARANGAN
                                        |--------------------------------------------------------------------------
                                        */

                                        $tanggalLarangan =
                                            [];

                                        if (
                                            !empty(
                                                $hasilLarangan[1]
                                            )
                                        ) {

                                            preg_match_all(
                                                '/
                                                    (\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4})
                                                    \s*
                                                    s\/d
                                                    \s*
                                                    (\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4})
                                                /ix',
                                                $hasilLarangan[1],
                                                $tanggalLarangan
                                            );

                                        }


                                        /*
                                        |--------------------------------------------------------------------------
                                        | HUKUMAN KEBERSIHAN
                                        |--------------------------------------------------------------------------
                                        */

                                        if (
                                            !empty(
                                                $hasilKebersihan[1]
                                            )
                                            &&
                                            !empty(
                                                $tanggalKebersihan[1][0]
                                            )
                                            &&
                                            !empty(
                                                $tanggalKebersihan[2][0]
                                            )
                                        ) {

                                            try {

                                                $mulaiKebersihan =
                                                    \Carbon\Carbon::createFromFormat(
                                                        'd/m/Y',
                                                        str_replace(
                                                            '-',
                                                            '/',
                                                            $tanggalKebersihan[1][0]
                                                        )
                                                    );


                                                $selesaiKebersihan =
                                                    \Carbon\Carbon::createFromFormat(
                                                        'd/m/Y',
                                                        str_replace(
                                                            '-',
                                                            '/',
                                                            $tanggalKebersihan[2][0]
                                                        )
                                                    );


                                                $judulKebersihan =
                                                    trim(
                                                        preg_replace(
                                                            '/
                                                                \s*
                                                                terhitung\s+mulai\s+tanggal
                                                                .*?
                                                                \s*s\/d\s*
                                                                .*?
                                                                (?=\.|\s*$)
                                                            /ix',
                                                            '',
                                                            $hasilKebersihan[1]
                                                        )
                                                    );


                                                /*
                                                |--------------------------------------------------------------------------
                                                | BERSIHKAN TITIK DI AKHIR
                                                |--------------------------------------------------------------------------
                                                */

                                                $judulKebersihan =
                                                    trim(
                                                        $judulKebersihan,
                                                        " \t\n\r\0\x0B."
                                                    );


                                                /*
                                                |--------------------------------------------------------------------------
                                                | TAMBAHKAN HUKUMAN KEBERSIHAN
                                                |--------------------------------------------------------------------------
                                                */

                                                $hukuman[] = [

                                                    'judul' =>
                                                        $judulKebersihan,

                                                    'mulai' =>
                                                        $mulaiKebersihan,

                                                    'selesai' =>
                                                        $selesaiKebersihan,

                                                    'tipe' =>
                                                        'kebersihan',

                                                ];

                                            }

                                            catch (
                                                \Exception $e
                                            ) {

                                                /*
                                                |--------------------------------------------------------------------------
                                                | JIKA FORMAT TANGGAL TIDAK SESUAI
                                                |--------------------------------------------------------------------------
                                                */

                                            }

                                        }


                                        /*
                                        |--------------------------------------------------------------------------
                                        | HUKUMAN LARANGAN
                                        |--------------------------------------------------------------------------
                                        */

                                        if (
                                            !empty(
                                                $hasilLarangan[1]
                                            )
                                            &&
                                            !empty(
                                                $tanggalLarangan[1][0]
                                            )
                                            &&
                                            !empty(
                                                $tanggalLarangan[2][0]
                                            )
                                        ) {

                                            try {

                                                $mulaiLarangan =
                                                    \Carbon\Carbon::createFromFormat(
                                                        'd/m/Y',
                                                        str_replace(
                                                            '-',
                                                            '/',
                                                            $tanggalLarangan[1][0]
                                                        )
                                                    );


                                                $selesaiLarangan =
                                                    \Carbon\Carbon::createFromFormat(
                                                        'd/m/Y',
                                                        str_replace(
                                                            '-',
                                                            '/',
                                                            $tanggalLarangan[2][0]
                                                        )
                                                    );


                                                /*
                                                |--------------------------------------------------------------------------
                                                | JUDUL LARANGAN
                                                |--------------------------------------------------------------------------
                                                */

                                                $judulLarangan =
                                                    trim(
                                                        preg_replace(
                                                            '/
                                                                \s*
                                                                selama\s+\d+
                                                                .*?
                                                                (?:
                                                                    hari
                                                                    |
                                                                    \)
                                                                )
                                                            /ix',
                                                            '',
                                                            $hasilLarangan[1]
                                                        )
                                                    );


                                                /*
                                                |--------------------------------------------------------------------------
                                                | HAPUS BAGIAN TANGGAL
                                                |--------------------------------------------------------------------------
                                                */

                                                $judulLarangan =
                                                    preg_replace(
                                                        '/
                                                            \s*
                                                            terhitung\s+mulai\s+tanggal
                                                            .*?
                                                            \s*s\/d\s*
                                                            .*?
                                                            (?=\.|\s*$)
                                                        /ix',
                                                        '',
                                                        $judulLarangan
                                                    );


                                                /*
                                                |--------------------------------------------------------------------------
                                                | BERSIHKAN TEKS
                                                |--------------------------------------------------------------------------
                                                */

                                                $judulLarangan =
                                                    trim(
                                                        $judulLarangan,
                                                        " \t\n\r\0\x0B."
                                                    );


                                                /*
                                                |--------------------------------------------------------------------------
                                                | TAMBAHKAN HUKUMAN LARANGAN
                                                |--------------------------------------------------------------------------
                                                */

                                                $hukuman[] = [

                                                    'judul' =>
                                                        $judulLarangan,

                                                    'mulai' =>
                                                        $mulaiLarangan,

                                                    'selesai' =>
                                                        $selesaiLarangan,

                                                    'tipe' =>
                                                        'larangan',

                                                ];

                                            }

                                            catch (
                                                \Exception $e
                                            ) {

                                                /*
                                                |--------------------------------------------------------------------------
                                                | JIKA FORMAT TANGGAL TIDAK SESUAI
                                                |--------------------------------------------------------------------------
                                                */

                                            }

                                        }


                                        /*
                                        |--------------------------------------------------------------------------
                                        | FALLBACK
                                        |--------------------------------------------------------------------------
                                        |
                                        | Kalau teks tidak cocok dengan format
                                        | dua hukuman di atas, tetap tampilkan
                                        | sebagai satu hukuman.
                                        |
                                        |--------------------------------------------------------------------------
                                        */

                                        if (
                                            count($hukuman) === 0
                                            &&
                                            $tanggalMulai
                                            &&
                                            $tanggalSelesaiHukuman
                                        ) {

                                            $hukuman[] = [

                                                'judul' =>
                                                    $teksHukuman,

                                                'mulai' =>
                                                    $tanggalMulai,

                                                'selesai' =>
                                                    $tanggalSelesaiHukuman,

                                                'tipe' =>
                                                    'default',

                                            ];

                                        }

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | FALLBACK PALING AKHIR
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        count($hukuman) === 0
                                        &&
                                        $tanggalMulai
                                        &&
                                        $tanggalSelesaiHukuman
                                    ) {

                                        $hukuman[] = [

                                            'judul' =>
                                                !empty(
                                                    $row->hukuman_tata_tertib
                                                )
                                                    ? $row->hukuman_tata_tertib
                                                    : 'Hukuman tata tertib',

                                            'mulai' =>
                                                $tanggalMulai,

                                            'selesai' =>
                                                $tanggalSelesaiHukuman,

                                            'tipe' =>
                                                'default',

                                        ];

                                    }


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
                                    | BADGE JENIS PELANGGARAN
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        str_contains(
                                            $jenis,
                                            'berat'
                                        )
                                    ) {

                                        $badgeClass =
                                            'badge-berat';

                                        $iconJenis =
                                            'fa-triangle-exclamation';

                                        $labelJenis =
                                            'Pelanggaran Berat';

                                    }

                                    elseif (
                                        str_contains(
                                            $jenis,
                                            'sedang'
                                        )
                                    ) {

                                        $badgeClass =
                                            'badge-sedang';

                                        $iconJenis =
                                            'fa-scale-balanced';

                                        $labelJenis =
                                            'Pelanggaran Sedang';

                                    }

                                    else {

                                        $badgeClass =
                                            'badge-ringan';

                                        $iconJenis =
                                            'fa-circle-info';

                                        $labelJenis =
                                            'Pelanggaran Ringan';

                                    }

                                @endphp


                                {{-- =================================================
                                     BARIS DATA
                                ================================================== --}}

                                <tr
                                    class="
                                        {{ $index % 2 === 0
                                            ? 'bg-white'
                                            : 'bg-slate-50'
                                        }}

                                        hover:bg-slate-100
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

                                        {{ ($history->firstItem() ?? 1) + $index }}

                                    </td>


                                    {{-- NAMA WBP --}}

                                    <td class="p-4">

                                        <div
                                            class="
                                                flex
                                                items-center
                                                gap-3
                                            "
                                        >

                                            <div
                                                class="
                                                    w-8
                                                    h-8
                                                    rounded-lg
                                                    bg-blue-50
                                                    text-blue-600
                                                    flex
                                                    items-center
                                                    justify-center
                                                    flex-shrink-0
                                                "
                                            >

                                                <i
                                                    class="
                                                        fa-solid
                                                        fa-user
                                                        text-xs
                                                    "
                                                ></i>

                                            </div>


                                            <p
                                                class="
                                                    nama
                                                    font-semibold
                                                    text-slate-900
                                                "
                                            >

                                                {{ $row->nama_wbp ?? '-' }}

                                            </p>

                                        </div>

                                    </td>


                                    {{-- JENIS PELANGGARAN --}}

                                    <td class="p-4">

                                        <span
                                            class="
                                                inline-flex
                                                items-center
                                                gap-1.5
                                                px-2.5
                                                py-1.5
                                                rounded-lg
                                                text-[10px]
                                                font-bold
                                                {{ $badgeClass }}
                                            "
                                        >

                                            <i
                                                class="
                                                    fa-solid
                                                    {{ $iconJenis }}
                                                "
                                            ></i>

                                            {{ $labelJenis }}

                                        </span>

                                    </td>


                                    {{-- KRONOLOGI --}}

                                    <td
                                        class="
                                            p-4
                                            kronologi-cell
                                        "
                                    >

                                        @if(
                                            !empty(
                                                $row->kronologi
                                            )
                                        )

                                            {!! nl2br(
                                                e(
                                                    $row->kronologi
                                                )
                                            ) !!}

                                        @else

                                            -

                                        @endif

                                    </td>


                                    {{-- TANGGAL KEJADIAN --}}

                                    <td class="p-4">

                                        @if(
                                            $row->tanggal_kejadian
                                        )

                                            {{ \Carbon\Carbon::parse(
                                                $row->tanggal_kejadian
                                            )->format('d/m/Y') }}

                                        @else

                                            -

                                        @endif

                                    </td>


                                    {{-- =================================================
                                         HUKUMAN
                                    ================================================== --}}

                                    <td
                                        class="
                                            p-4
                                            hukuman-cell
                                        "
                                    >

                                        @if(
                                            count($hukuman) > 0
                                        )


                                            @foreach(
                                                $hukuman
                                                as $item
                                            )

                                                @php

                                                    /*
                                                    |--------------------------------------------------------------------------
                                                    | WARNA DAN IKON BERDASARKAN TIPE
                                                    |--------------------------------------------------------------------------
                                                    */

                                                    if (
                                                        ($item['tipe'] ?? '') === 'tutupan'
                                                    ) {

                                                        $warnaHukuman =
                                                            'hukuman-tutupan';

                                                        $iconHukuman =
                                                            'fa-door-closed';

                                                        $boxHukuman =
                                                            'tutupan-box';

                                                    }

                                                    elseif (
                                                        ($item['tipe'] ?? '') === 'larangan'
                                                    ) {

                                                        $warnaHukuman =
                                                            'hukuman-larangan';

                                                        $iconHukuman =
                                                            'fa-ban';

                                                        $boxHukuman =
                                                            'larangan-box';

                                                    }

                                                    elseif (
                                                        ($item['tipe'] ?? '') === 'kebersihan'
                                                    ) {

                                                        $warnaHukuman =
                                                            'hukuman-kebersihan';

                                                        $iconHukuman =
                                                            'fa-broom';

                                                        $boxHukuman =
                                                            'kebersihan-box';

                                                    }

                                                    else {

                                                        $warnaHukuman =
                                                            'hukuman-default';

                                                        $iconHukuman =
                                                            'fa-circle-info';

                                                        $boxHukuman =
                                                            'default-box';

                                                    }

                                                @endphp


                                                {{-- =================================================
                                                     SATU KOTAK UNTUK SATU HUKUMAN
                                                ================================================== --}}

                                                <div
                                                    class="
                                                        hukuman-item
                                                        {{ $boxHukuman }}
                                                    "
                                                >

                                                    {{-- JUDUL --}}

                                                    <div
                                                        class="
                                                            hukuman-judul
                                                            {{ $warnaHukuman }}
                                                        "
                                                    >

                                                        <i
                                                            class="
                                                                fa-solid
                                                                {{ $iconHukuman }}
                                                                hukuman-icon
                                                            "
                                                        ></i>


                                                        <span>
                                                            {{ $item['judul'] }}
                                                        </span>

                                                    </div>


                                                    {{-- TANGGAL --}}

                                                    <div
                                                        class="
                                                            hukuman-tanggal
                                                        "
                                                    >

                                                        {{ $item['mulai']->format('d/m/Y') }}

                                                        <span
                                                            class="
                                                                text-slate-400
                                                                mx-1
                                                            "
                                                        >
                                                            s/d
                                                        </span>

                                                        {{ $item['selesai']->format('d/m/Y') }}

                                                        <span
                                                            class="
                                                                text-slate-400
                                                                ml-1
                                                            "
                                                        >
                                                            ({{ $item['mulai']->diffInDays($item['selesai']) + 1 }} hari)
                                                        </span>

                                                    </div>


                                                    {{-- STATUS --}}

                                                    <span
                                                        class="
                                                            status-hukuman
                                                            status-selesai
                                                        "
                                                    >

                                                        <i
                                                            class="
                                                                fa-solid
                                                                fa-circle-check
                                                            "
                                                        ></i>

                                                        Selesai

                                                    </span>

                                                </div>

                                            @endforeach


                                        @else


                                            {{-- =================================================
                                                 JIKA TIDAK ADA DATA TERPISAH
                                            ================================================== --}}

                                            <div
                                                class="
                                                    hukuman-item
                                                    default-box
                                                "
                                            >

                                                <div
                                                    class="
                                                        hukuman-judul
                                                        hukuman-default
                                                    "
                                                >

                                                    <i
                                                        class="
                                                            fa-solid
                                                            fa-circle-info
                                                            hukuman-icon
                                                        "
                                                    ></i>

                                                    <span>
                                                        {{ $row->hukuman_tata_tertib ?? 'Hukuman tata tertib' }}
                                                    </span>

                                                </div>


                                                @if(
                                                    $tanggalMulai
                                                    &&
                                                    $tanggalSelesaiHukuman
                                                )

                                                    <div
                                                        class="
                                                            hukuman-tanggal
                                                        "
                                                    >

                                                        {{ $tanggalMulai->format('d/m/Y') }}

                                                        <span
                                                            class="
                                                                text-slate-400
                                                                mx-1
                                                            "
                                                        >
                                                            s/d
                                                        </span>

                                                        {{ $tanggalSelesaiHukuman->format('d/m/Y') }}

                                                        <span
                                                            class="
                                                                text-slate-400
                                                                ml-1
                                                            "
                                                        >
                                                            ({{ $tanggalMulai->diffInDays($tanggalSelesaiHukuman) + 1 }} hari)
                                                        </span>

                                                    </div>

                                                @endif


                                                <span
                                                    class="
                                                        status-hukuman
                                                        status-selesai
                                                    "
                                                >

                                                    <i
                                                        class="
                                                            fa-solid
                                                            fa-circle-check
                                                        "
                                                    ></i>

                                                    Selesai

                                                </span>

                                            </div>

                                        @endif

                                    </td>


                                    {{-- =================================================
                                         SELESAI REGISTER F
                                    ================================================== --}}

                                    <td class="p-4">

                                        @if(
                                            $tanggalSelesaiRegister
                                        )

                                            <div
                                                class="
                                                    font-bold
                                                    text-slate-800
                                                "
                                            >

                                                {{ $tanggalSelesaiRegister->format('d/m/Y') }}

                                            </div>

                                        @else

                                            -

                                        @endif

                                    </td>


                                    {{-- =================================================
                                         STATUS
                                    ================================================== --}}

                                    <td class="p-4">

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

                                    </td>


                                    {{-- =================================================
                                         KETERANGAN
                                    ================================================== --}}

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

                                            {{ $row->keterangan }}

                                        @else

                                            -

                                        @endif

                                    </td>


                                    {{-- =================================================
                                         AKSI
                                    ================================================== --}}

                                    <td class="p-4">

                                        <div
                                            class="
                                                flex
                                                items-center
                                                justify-center
                                                gap-2
                                            "
                                        >

                                            {{-- DETAIL --}}

                                            <a
                                                href="{{ route(
                                                    'register-f.history.show',
                                                    ['id' => $row->id]
                                                ) }}"
                                                class="
                                                    bg-indigo-600
                                                    hover:bg-indigo-700
                                                    text-white
                                                    font-semibold
                                                    text-[10px]
                                                    px-3
                                                    py-1.5
                                                    rounded-lg
                                                    transition
                                                "
                                            >

                                                <i
                                                    class="
                                                        fa-solid
                                                        fa-eye
                                                        mr-1
                                                    "
                                                ></i>

                                                Detail

                                            </a>


                                            {{-- HAPUS --}}

                                            <form
                                                action="{{ route(
                                                    'register-f.history.destroy',
                                                    $row->id
                                                ) }}"
                                                method="POST"
                                                onsubmit="
                                                    return confirm(
                                                        'Yakin ingin menghapus History Register F ini?'
                                                    )
                                                "
                                            >

                                                @csrf

                                                @method('DELETE')


                                                <button
                                                    type="submit"
                                                    class="
                                                        bg-red-600
                                                        hover:bg-red-700
                                                        text-white
                                                        font-semibold
                                                        text-[10px]
                                                        px-3
                                                        py-1.5
                                                        rounded-lg
                                                        transition
                                                    "
                                                >

                                                    <i
                                                        class="
                                                            fa-solid
                                                            fa-trash
                                                            mr-1
                                                        "
                                                    ></i>

                                                    Hapus

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td
                                        colspan="10"
                                        class="
                                            p-12
                                            text-center
                                            bg-white
                                        "
                                    >

                                        <div
                                            class="
                                                flex
                                                flex-col
                                                items-center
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
                                                        fa-box-open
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
                                                Belum ada History Register F
                                            </p>


                                            <p
                                                class="
                                                    text-xs
                                                    text-slate-400
                                                    mt-1
                                                "
                                            >
                                                Register F yang telah selesai
                                                akan tampil di sini.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- =================================================
                     PAGINATION
                ================================================== --}}

                @if(
                    $history->hasPages()
                )

                    <div
                        class="
                            px-6
                            py-4
                            border-t
                            border-slate-100
                        "
                    >

                        {{ $history->links() }}

                    </div>

                @endif

            </div>


            {{-- =====================================================
                 INFORMASI
            ====================================================== --}}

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
                            Informasi History Register F
                        </h3>


                        <p
                            class="
                                text-xs
                                text-slate-500
                                mt-1
                                leading-relaxed
                            "
                        >

                            Halaman ini menampilkan arsip Register F
                            yang telah selesai berdasarkan tanggal
                            selesai Register F.

                            Data pelanggaran tetap menyimpan informasi
                            mengenai jenis pelanggaran, kronologi kejadian,
                            hukuman tata tertib, tanggal pelaksanaan hukuman,
                            serta keterangan.

                            <strong>
                                Pelanggaran Berat
                            </strong>
                            terdiri dari tutupan sunyi selama 12 hari,
                            tidak diperbolehkan kunjungan, wartel, dan
                            belanja koperasi selama 12 hari, serta
                            pembinaan kebersihan selama 30 hari.

                            Selesai Register F untuk pelanggaran berat
                            dihitung dari selesai tutupan sunyi ditambah
                            13 bulan.

                            Sedangkan pelanggaran
                            <strong>
                                Sedang
                            </strong>
                            dan
                            <strong>
                                Ringan
                            </strong>
                            mengikuti jumlah hari hukuman yang ditentukan.

                        </p>


                        <div
                            class="
                                flex
                                flex-wrap
                                gap-3
                                mt-4
                            "
                        >

                            {{-- RINGAN --}}

                            <span
                                class="
                                    badge-ringan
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
                                        fa-circle
                                        mr-1
                                    "
                                ></i>

                                Pelanggaran Ringan

                            </span>


                            {{-- SEDANG --}}

                            <span
                                class="
                                    badge-sedang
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
                                        fa-circle
                                        mr-1
                                    "
                                ></i>

                                Pelanggaran Sedang

                            </span>


                            {{-- BERAT --}}

                            <span
                                class="
                                    badge-berat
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
                                        fa-circle
                                        mr-1
                                    "
                                ></i>

                                Pelanggaran Berat

                            </span>


                            {{-- SELESAI --}}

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