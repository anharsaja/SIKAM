<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Register F - SIKAM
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


        /* =========================================================
        WARNA BARIS TABEL
        ========================================================= */

        /* Baris ganjil = abu-abu muda */
        #registerTable tbody tr:nth-child(odd) {

            background-color: #f1f3f6;

        }


        /* Baris genap = putih */
        #registerTable tbody tr:nth-child(even) {

            background-color: #ffffff;

        }


        /* Saat diarahkan mouse */
        #registerTable tbody tr:hover {

            background-color: #cbd5e1;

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

            padding: 12px 14px;

            border-radius: 10px;

            border: 1px solid #e2e8f0;

            background: #f8fafc;

        }


        .hukuman-item:last-child {

            margin-bottom: 0;

        }


        /* =========================================================
           JUDUL HUKUMAN
        ========================================================== */

        .hukuman-judul {

            font-weight: 700;

            margin-bottom: 5px;

            line-height: 1.5;

        }


        /* =========================================================
           TUTUPAN SUNYI
        ========================================================== */

        .hukuman-tutupan {

            background: #fef2f2;

            border: 1px solid #fecaca;

        }


        .hukuman-tutupan .hukuman-judul {

            color: #dc2626;

        }


        /* =========================================================
           LARANGAN
        ========================================================== */

        .hukuman-larangan {

            background: #fff7ed;

            border: 1px solid #fed7aa;

        }


        .hukuman-larangan .hukuman-judul {

            color: #ea580c;

        }


        /* =========================================================
           KEBERSIHAN
        ========================================================== */

        .hukuman-kebersihan {

            background: #eff6ff;

            border: 1px solid #bfdbfe;

        }


        .hukuman-kebersihan .hukuman-judul {

            color: #2563eb;

        }


        /* =========================================================
           HUKUMAN SEDANG / RINGAN
        ========================================================== */

        .hukuman-umum {

            background: #f8fafc;

            border: 1px solid #e2e8f0;

        }


        .hukuman-umum .hukuman-judul {

            color: #0f172a;

        }


        /* =========================================================
           TANGGAL HUKUMAN
        ========================================================== */

        .hukuman-tanggal {

            font-weight: 600;

            color: #475569;

            font-size: 11px;

        }


        /* =========================================================
           STATUS HUKUMAN
        ========================================================== */

        .status-hukuman {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            margin-top: 7px;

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

            {{-- LOGO --}}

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


            {{-- MENU --}}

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


        {{-- FOOTER SIDEBAR --}}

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


        {{-- HEADER --}}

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
                    Register F
                </h1>


                <p
                    class="
                        text-sm
                        text-slate-400
                        mt-0.5
                    "
                >
                    Data pelanggaran dan hukuman tata tertib WBP
                </p>

            </div>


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

        </header>


        {{-- CONTENT --}}

        <main
            class="
                p-8
                space-y-8
            "
        >


            {{-- NOTIFIKASI --}}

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

                {{-- TOTAL --}}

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
                                Register F Aktif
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
                                    fa-file-circle-exclamation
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
                        Register F yang masih aktif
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
                                Aktif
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
                        Status berdasarkan tanggal selesai Register F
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
                                Register F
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
                        Kelola data pelanggaran WBP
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


                {{-- TABLE HEADER --}}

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
                                Data Register F
                            </h2>


                            <p
                                class="
                                    text-xs
                                    text-slate-500
                                    mt-1
                                "
                            >
                                Daftar Register F yang masih aktif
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

                            <div class="relative">

                                <input
                                    type="text"
                                    id="searchInput"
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

                            </div>


                            {{-- TAMBAH --}}

                            <a
                                href="{{ route('register-f.create') }}"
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

                                <i class="fa-solid fa-plus"></i>

                                Tambah Register F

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

                                <th class="p-4">No</th>

                                <th class="p-4">Nama WBP</th>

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
                                divide-slate-100
                            "
                        >

                            @forelse($registerF as $index => $row)

                                @php

                                    $hariIni =
                                        \Carbon\Carbon::today();

                                    $jenis =
                                        strtolower(
                                            trim(
                                                $row->jenis_pelanggaran ?? ''
                                            )
                                        );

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

                                    $hukuman = [];


                                    /*
                                    |--------------------------------------------------------------------------
                                    | PELANGGARAN BERAT
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        str_contains($jenis, 'berat')
                                        && $tanggalMulai
                                    ) {

                                        $tutupanMulai =
                                            $tanggalMulai->copy();

                                        $tutupanSelesai =
                                            $tanggalMulai
                                                ->copy()
                                                ->addDays(11);


                                        $laranganMulai =
                                            $tutupanSelesai
                                                ->copy()
                                                ->addDay();

                                        $laranganSelesai =
                                            $laranganMulai
                                                ->copy()
                                                ->addDays(11);


                                        $kebersihanMulai =
                                            $laranganMulai->copy();

                                        $kebersihanSelesai =
                                            $kebersihanMulai
                                                ->copy()
                                                ->addDays(29);


                                        $tanggalSelesaiRegister =
                                            $tutupanSelesai
                                                ->copy()
                                                ->addMonths(13);


                                        $hukuman[] = [

                                            'judul' =>
                                                'Tutupan sunyi selama 12 (dua belas) hari',

                                            'mulai' =>
                                                $tutupanMulai,

                                            'selesai' =>
                                                $tutupanSelesai,

                                            'warna' =>
                                                'hukuman-tutupan',

                                            'icon' =>
                                                'fa-lock',

                                        ];


                                        $hukuman[] = [

                                            'judul' =>
                                                'Tidak diperbolehkan wartel, menerima kunjungan, dan belanja koperasi selama 12 (dua belas) hari',

                                            'mulai' =>
                                                $laranganMulai,

                                            'selesai' =>
                                                $laranganSelesai,

                                            'warna' =>
                                                'hukuman-larangan',

                                            'icon' =>
                                                'fa-ban',

                                        ];


                                        $hukuman[] = [

                                            'judul' =>
                                                'Melaksanakan pembinaan kebersihan selama 30 (tiga puluh) hari serta tetap mengikuti kegiatan pembinaan',

                                            'mulai' =>
                                                $kebersihanMulai,

                                            'selesai' =>
                                                $kebersihanSelesai,

                                            'warna' =>
                                                'hukuman-kebersihan',

                                            'icon' =>
                                                'fa-broom',

                                        ];

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | PELANGGARAN SEDANG
                                    |--------------------------------------------------------------------------
                                    */

                                    elseif (
                                        str_contains($jenis, 'sedang')
                                        && $tanggalMulai
                                    ) {

                                        if ($tanggalSelesaiHukuman) {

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

                                                'warna' =>
                                                    'hukuman-umum',

                                                'icon' =>
                                                    'fa-gavel',

                                            ];

                                        }

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | PELANGGARAN RINGAN
                                    |--------------------------------------------------------------------------
                                    */

                                    elseif (
                                        str_contains($jenis, 'ringan')
                                        && $tanggalMulai
                                    ) {

                                        if ($tanggalSelesaiHukuman) {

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

                                                'warna' =>
                                                    'hukuman-umum',

                                                'icon' =>
                                                    'fa-gavel',

                                            ];

                                        }

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | FALLBACK DATA LAMA
                                    |--------------------------------------------------------------------------
                                    */

                                    else {

                                        if (
                                            $tanggalMulai
                                            && $tanggalSelesaiHukuman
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

                                                'warna' =>
                                                    'hukuman-umum',

                                                'icon' =>
                                                    'fa-gavel',

                                            ];

                                        }

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | SELESAI REGISTER F
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        str_contains($jenis, 'berat')
                                        && $tanggalMulai
                                    ) {

                                        $tanggalSelesaiRegister =
                                            $tanggalMulai
                                                ->copy()
                                                ->addDays(11)
                                                ->addMonths(13);

                                    }

                                    else {

                                        $tanggalSelesaiRegister =
                                            !empty(
                                                $row->tanggal_selesai_register_f
                                            )
                                                ? \Carbon\Carbon::parse(
                                                    $row->tanggal_selesai_register_f
                                                )
                                                : null;

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | STATUS SETIAP HUKUMAN
                                    |--------------------------------------------------------------------------
                                    */

                                    foreach (
                                        $hukuman
                                        as $key => $item
                                    ) {

                                        if (
                                            $hariIni->greaterThan(
                                                $item['selesai']
                                            )
                                        ) {

                                            $hukuman[$key]['status'] =
                                                'Selesai';

                                        }

                                        elseif (
                                            $hariIni->lessThan(
                                                $item['mulai']
                                            )
                                        ) {

                                            $hukuman[$key]['status'] =
                                                'Belum';

                                        }

                                        else {

                                            $hukuman[$key]['status'] =
                                                'Sedang Berjalan';

                                        }

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | STATUS REGISTER F
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        !$tanggalSelesaiRegister
                                    ) {

                                        $statusRegister =
                                            'Belum';

                                    }

                                    elseif (
                                        $hariIni->greaterThanOrEqualTo(
                                            $tanggalSelesaiRegister
                                        )
                                    ) {

                                        $statusRegister =
                                            'Selesai';

                                    }

                                    else {

                                        $statusRegister =
                                            'Sedang Berjalan';

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | BADGE JENIS
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        str_contains($jenis, 'berat')
                                    ) {

                                        $badgeClass =
                                            'badge-berat';

                                        $iconJenis =
                                            'fa-triangle-exclamation';

                                        $labelJenis =
                                            'Pelanggaran Berat';

                                    }

                                    elseif (
                                        str_contains($jenis, 'sedang')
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
                                     DIUBAH HANYA BAGIAN INI
                                ================================================== --}}

                                <tr
                                    class="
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

                                        {{ ($registerF->firstItem() ?? 1) + $index }}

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

                                        @if(!empty($row->kronologi))

                                            {!! nl2br(e($row->kronologi)) !!}

                                        @else

                                            -

                                        @endif

                                    </td>


                                    {{-- TANGGAL KEJADIAN --}}

                                    <td class="p-4">

                                        @if($row->tanggal_kejadian)

                                            {{ \Carbon\Carbon::parse(
                                                $row->tanggal_kejadian
                                            )->format('d/m/Y') }}

                                        @else

                                            -

                                        @endif

                                    </td>


                                    {{-- HUKUMAN TATA TERTIB --}}

                                    <td
                                        class="
                                            p-4
                                            hukuman-cell
                                        "
                                    >

                                        @if(count($hukuman) > 0)

                                            @foreach($hukuman as $item)

                                                <div
                                                    class="
                                                        hukuman-item
                                                        {{ $item['warna'] }}
                                                    "
                                                >

                                                    {{-- JUDUL --}}

                                                    <div
                                                        class="
                                                            hukuman-judul
                                                        "
                                                    >

                                                        <i
                                                            class="
                                                                fa-solid
                                                                {{ $item['icon'] }}
                                                                mr-1
                                                            "
                                                        ></i>

                                                        {{ $item['judul'] }}

                                                    </div>


                                                    {{-- TANGGAL --}}

                                                    <div
                                                        class="
                                                            hukuman-tanggal
                                                        "
                                                    >

                                                        <i
                                                            class="
                                                                fa-regular
                                                                fa-calendar
                                                                mr-1
                                                                text-slate-400
                                                            "
                                                        ></i>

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

                                                    </div>


                                                    {{-- STATUS --}}

                                                    @if($item['status'] === 'Selesai')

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


                                                    @elseif($item['status'] === 'Sedang Berjalan')

                                                        <span
                                                            class="
                                                                status-hukuman
                                                                status-berjalan
                                                            "
                                                        >

                                                            <i
                                                                class="
                                                                    fa-solid
                                                                    fa-circle-play
                                                                "
                                                            ></i>

                                                            Sedang Berjalan

                                                        </span>


                                                    @else

                                                        <span
                                                            class="
                                                                status-hukuman
                                                                status-belum
                                                            "
                                                        >

                                                            <i
                                                                class="
                                                                    fa-solid
                                                                    fa-clock
                                                                "
                                                            ></i>

                                                            Belum

                                                        </span>

                                                    @endif

                                                </div>

                                            @endforeach

                                        @else

                                            <div
                                                class="
                                                    text-slate-400
                                                "
                                            >
                                                -
                                            </div>

                                        @endif

                                    </td>


                                    {{-- SELESAI REGISTER F --}}

                                    <td class="p-4">

                                        @if($tanggalSelesaiRegister)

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


                                    {{-- STATUS REGISTER F --}}

                                    <td class="p-4">

                                        @if($statusRegister === 'Selesai')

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
                                                    bg-blue-100
                                                    text-blue-700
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
                                                        fa-circle-play
                                                        text-[9px]
                                                    "
                                                ></i>

                                                Sedang Berjalan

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

                                        @if(!empty($row->keterangan))

                                            {{ $row->keterangan }}

                                        @else

                                            -

                                        @endif

                                    </td>


                                    {{-- AKSI --}}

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
                                                    'register-f.show',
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


                                            {{-- EDIT --}}

                                            <a
                                                href="{{ route(
                                                    'register-f.edit',
                                                    $row->id
                                                ) }}"
                                                class="
                                                    bg-blue-600
                                                    hover:bg-blue-700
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
                                                        fa-pen-to-square
                                                        mr-1
                                                    "
                                                ></i>

                                                Edit

                                            </a>


                                            {{-- HAPUS --}}

                                            <form
                                                action="{{ route(
                                                    'register-f.destroy',
                                                    $row->id
                                                ) }}"
                                                method="POST"
                                                onsubmit="
                                                    return confirm(
                                                        'Yakin ingin menghapus Register F ini?'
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
                                                Belum ada Register F aktif
                                            </p>


                                            <p
                                                class="
                                                    text-xs
                                                    text-slate-400
                                                    mt-1
                                                "
                                            >
                                                Data Register F yang aktif
                                                akan tampil di sini.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- PAGINATION --}}

                @if($registerF->hasPages())

                    <div
                        class="
                            px-6
                            py-4
                            border-t
                            border-slate-100
                            flex
                            justify-end
                        "
                    >

                        {{ $registerF->links() }}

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
                            Informasi Register F
                        </h3>


                        <p
                            class="
                                text-xs
                                text-slate-500
                                mt-1
                                leading-relaxed
                            "
                        >

                            <strong>
                                Pelanggaran Berat
                            </strong>
                            terdiri dari tutupan sunyi selama
                            12 hari, tidak diperbolehkan kunjungan,
                            wartel, dan belanja koperasi selama
                            12 hari, serta pembinaan kebersihan
                            selama 30 hari.

                            Selesai Register F untuk pelanggaran
                            berat dihitung dari selesai tutupan
                            sunyi ditambah 13 bulan.

                            Sedangkan pelanggaran
                            <strong>
                                Sedang
                            </strong>
                            dan
                            <strong>
                                Ringan
                            </strong>
                            mengikuti jumlah hari hukuman yang
                            ditentukan.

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


                            {{-- STATUS SELESAI --}}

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


                            {{-- STATUS BERJALAN --}}

                            <span
                                class="
                                    bg-blue-50
                                    text-blue-700
                                    border
                                    border-blue-100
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
                                        fa-circle-play
                                        mr-1
                                    "
                                ></i>

                                Sedang Berjalan

                            </span>


                            {{-- STATUS BELUM --}}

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

                                Belum

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </main>

    </div>

</div>


{{-- =============================================================
     SEARCH
============================================================== --}}

<script>

const searchInput =
    document.getElementById(
        'searchInput'
    );


if (searchInput) {

    searchInput.addEventListener(
        'keyup',
        function () {

            const keyword =
                this.value
                    .toLowerCase()
                    .trim();


            const rows =
                document.querySelectorAll(
                    '#registerTable tbody tr'
                );


            rows.forEach(
                function(row) {

                    const nama =
                        row.querySelector(
                            '.nama'
                        );


                    if (!nama) {

                        return;

                    }


                    const text =
                        nama.innerText
                            .toLowerCase();


                    row.style.display =
                        text.includes(keyword)
                            ? ''
                            : 'none';

                }
            );

        }
    );

}

</script>


</body>

</html>