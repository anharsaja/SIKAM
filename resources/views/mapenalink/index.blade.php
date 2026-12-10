<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Mapenaling - SIKAM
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
           LOGO DASHBOARD
           SAMA PERSIS DENGAN DASHBOARD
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


        /* =========================================================
           LOGO DASHBOARD - UKURAN LAYAR KECIL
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
           TABLE
        ========================================================== */

        .table-scroll {

            scrollbar-width: thin;

        }


        #mapenalinkTable th,
        #mapenalinkTable td {

            white-space: nowrap;

        }


        /* =========================================================
           SCROLLBAR
        ========================================================== */

        ::-webkit-scrollbar {

            width: 7px;

            height: 7px;

        }


        ::-webkit-scrollbar-track {

            background: #f1f5f9;

        }


        ::-webkit-scrollbar-thumb {

            background: #94a3b8;

            border-radius: 10px;

        }


        ::-webkit-scrollbar-thumb:hover {

            background: #64748b;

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
         SAMA DENGAN DASHBOARD / REGISTER F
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

                        <i
                            class="
                                fa-solid
                                fa-shield-halved
                            "
                        ></i>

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


                {{-- =================================================
                     DASHBOARD
                ================================================== --}}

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


                {{-- =================================================
                     REGISTER F
                ================================================== --}}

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


                {{-- =================================================
                     HISTORY REGISTER F
                ================================================== --}}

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


                {{-- =================================================
                     MAPENALING
                ================================================== --}}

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


                {{-- =================================================
                     HISTORY MAPENALING
                ================================================== --}}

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


        {{-- =====================================================
             FOOTER SIDEBAR
        ====================================================== --}}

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
         MAIN CONTENT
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
             SAMA DENGAN DASHBOARD / REGISTER F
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

            {{-- JUDUL --}}

            <div>

                <h1
                    class="
                        text-xl
                        font-bold
                        text-white
                    "
                >
                    Mapenaling
                </h1>


                <p
                    class="
                        text-xs
                        text-slate-400
                    "
                >
                    Data WBP yang sedang dalam proses Mapenaling
                </p>

            </div>


            {{-- =================================================
                 KANAN HEADER
            ================================================== --}}

            <div
                class="
                    flex
                    items-center
                    space-x-4
                "
            >


                {{-- TANGGAL --}}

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
             MAIN
        ====================================================== --}}

        <main
            class="
                p-8
                space-y-8
            "
        >


            {{-- =================================================
                 ALERT SUCCESS
            ================================================== --}}

            @if(session('success'))

                <div
                    class="
                        bg-emerald-50
                        border
                        border-emerald-200
                        text-emerald-700
                        rounded-xl
                        px-5
                        py-4
                        flex
                        items-center
                        gap-3
                    "
                >

                    <i
                        class="
                            fa-solid
                            fa-circle-check
                        "
                    ></i>

                    <span
                        class="
                            text-sm
                            font-medium
                        "
                    >
                        {{ session('success') }}
                    </span>

                </div>

            @endif


            {{-- =================================================
                 STATISTIC CARDS
            ================================================== --}}

            <div
                class="
                    grid
                    grid-cols-1
                    md:grid-cols-2
                    lg:grid-cols-3
                    gap-6
                "
            >


                {{-- TOTAL MAPENALING --}}

                <div
                    class="
                        bg-slate-900
                        text-white
                        rounded-xl
                        p-5
                        shadow-sm
                        relative
                        overflow-hidden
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
                                Total Mapenaling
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
                                text-white
                            "
                        >

                            <i
                                class="
                                    fa-solid
                                    fa-users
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
                        WBP yang masih aktif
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
                        relative
                        overflow-hidden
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
                                Belum Selesai
                            </h2>

                        </div>


                        <div
                            class="
                                p-2.5
                                bg-amber-500
                                rounded-lg
                                text-white
                            "
                        >

                            <i
                                class="
                                    fa-solid
                                    fa-clock
                                    text-lg
                                "
                            ></i>

                        </div>

                    </div>


                    <span
                        class="
                            text-[11px]
                            text-amber-400
                            mt-3
                            block
                        "
                    >
                        Masih dalam proses Mapenaling
                    </span>

                </div>


                {{-- HISTORY --}}

                <div
                    class="
                        bg-slate-900
                        text-white
                        rounded-xl
                        p-5
                        shadow-sm
                        relative
                        overflow-hidden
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
                                Status Selesai
                            </span>


                            <h2
                                class="
                                    text-lg
                                    font-extrabold
                                    mt-2
                                "
                            >
                                Otomatis ke History
                            </h2>

                        </div>


                        <div
                            class="
                                p-2.5
                                bg-emerald-600
                                rounded-lg
                                text-white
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
                        Data selesai dipindahkan otomatis
                    </span>

                </div>

            </div>


            {{-- =================================================
                 HEADER DATA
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
                        flex-col
                        lg:flex-row
                        lg:items-center
                        lg:justify-between
                        gap-4
                    "
                >

                    {{-- JUDUL --}}

                    <div>

                        <h2
                            class="
                                font-bold
                                text-slate-900
                                text-lg
                            "
                        >
                            Data Mapenaling
                        </h2>


                        <p
                            class="
                                text-xs
                                text-slate-500
                                mt-1
                            "
                        >
                            Daftar WBP yang masih aktif dalam proses Mapenaling
                        </p>

                    </div>


                    {{-- ACTION --}}

                    <div
                        class="
                            flex
                            flex-col
                            sm:flex-row
                            items-stretch
                            sm:items-center
                            gap-3
                        "
                    >

                        {{-- SEARCH --}}

                        <div
                            class="relative"
                        >

                            <input
                                type="text"
                                id="searchInput"
                                placeholder="Cari nama WBP atau asal..."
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
                            href="{{ route('mapenalink.create') }}"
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
                                transition
                                shadow-sm
                            "
                        >

                            <i
                                class="
                                    fa-solid
                                    fa-plus
                                "
                            ></i>

                            Tambah WBP

                        </a>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 TABLE
                 URUTAN:
                 NO
                 NAMA WBP
                 ASAL
                 TANGGAL MASUK
                 TANGGAL SELESAI
                 STATUS
                 AKSI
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

                <div
                    class="
                        overflow-x-auto
                        table-scroll
                    "
                >

                    <table
                        id="mapenalinkTable"
                        class="
                            w-full
                            text-left
                            text-xs
                            text-slate-600
                        "
                    >

                        {{-- TABLE HEADER --}}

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

                                {{-- 1. NO --}}

                                <th class="p-4">
                                    No
                                </th>


                                {{-- 2. NAMA WBP --}}

                                <th class="p-4">
                                    Nama WBP
                                </th>


                                {{-- 3. ASAL --}}

                                <th class="p-4">
                                    Asal
                                </th>


                                {{-- 4. TANGGAL MASUK --}}

                                <th class="p-4">
                                    Tanggal Masuk
                                </th>


                                {{-- 5. TANGGAL SELESAI --}}

                                <th class="p-4">
                                    Tanggal Selesai
                                </th>


                                {{-- 6. STATUS --}}

                                <th class="p-4">
                                    Status
                                </th>


                                {{-- 7. AKSI --}}

                                <th class="p-4 text-center">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        {{-- =================================================
                             TABLE BODY
                             URUTAN TANGGAL MASUK TERBARU → TERLAMA
                        ================================================== --}}

                        <tbody
                            class="divide-y divide-slate-100"
                        >

                            @forelse(
                                $mapenalink->sortByDesc(function ($row) {
                                    return $row->tanggal_masuk;
                                })->values()
                                as $index => $row
                            )

                                <tr
                                    class="
                                        hover:bg-slate-50
                                        transition
                                    "
                                >

                                    {{-- =================================================
                                         1. NO
                                    ================================================== --}}

                                    <td
                                        class="
                                            p-4
                                            font-bold
                                            text-slate-800
                                        "
                                    >

                                        {{ $index + 1 }}

                                    </td>


                                    {{-- =================================================
                                         2. NAMA WBP
                                    ================================================== --}}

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


                                            <div>

                                                <p
                                                    class="
                                                        font-semibold
                                                        text-slate-900
                                                    "
                                                >
                                                    {{ $row->nama_wbp ?? '-' }}
                                                </p>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- =================================================
                                         3. ASAL
                                    ================================================== --}}

                                    <td
                                        class="
                                            p-4
                                            text-slate-600
                                        "
                                    >

                                        {{ $row->asal ?? $row->asal_instansi ?? '-' }}

                                    </td>


                                    {{-- =================================================
                                         4. TANGGAL MASUK
                                    ================================================== --}}

                                    <td class="p-4">

                                        <div
                                            class="
                                                flex
                                                items-center
                                                gap-2
                                            "
                                        >

                                            <i
                                                class="
                                                    fa-regular
                                                    fa-calendar
                                                    text-slate-400
                                                "
                                            ></i>


                                            <span
                                                class="
                                                    font-medium
                                                    text-slate-700
                                                "
                                            >

                                                @if($row->tanggal_masuk)

                                                    {{ \Carbon\Carbon::parse($row->tanggal_masuk)->format('d/m/Y') }}

                                                @else

                                                    -

                                                @endif

                                            </span>

                                        </div>

                                    </td>


                                    {{-- =================================================
                                         5. TANGGAL SELESAI
                                    ================================================== --}}

                                    <td class="p-4">

                                        <div
                                            class="
                                                flex
                                                items-center
                                                gap-2
                                            "
                                        >

                                            <i
                                                class="
                                                    fa-solid
                                                    fa-calendar-check
                                                    text-blue-500
                                                "
                                            ></i>


                                            <span
                                                class="
                                                    font-medium
                                                    text-blue-600
                                                "
                                            >

                                                @if($row->tanggal_selesai)

                                                    {{ \Carbon\Carbon::parse($row->tanggal_selesai)->format('d/m/Y') }}

                                                @else

                                                    -

                                                @endif

                                            </span>

                                        </div>

                                    </td>


                                    {{-- =================================================
                                         6. STATUS
                                    ================================================== --}}

                                    <td class="p-4">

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

                                    </td>


                                    {{-- =================================================
                                         7. AKSI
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

                                            {{-- EDIT --}}

                                            <a
                                                href="{{ route('mapenalink.edit', $row->id) }}"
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
                                                action="{{ route('mapenalink.destroy', $row->id) }}"
                                                method="POST"
                                                class="inline"
                                                onsubmit="
                                                    return confirm(
                                                        'Yakin ingin menghapus data WBP ini?'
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

                                {{-- =================================================
                                     DATA KOSONG
                                ================================================== --}}

                                <tr>

                                    <td
                                        colspan="7"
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
                                                        fa-users-slash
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
                                                Belum ada Mapenaling aktif
                                            </p>


                                            <p
                                                class="
                                                    text-xs
                                                    text-slate-400
                                                    mt-1
                                                "
                                            >
                                                Data WBP Mapenaling yang masih aktif akan tampil di sini.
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
                            Informasi Mapenaling
                        </h3>


                        <p
                            class="
                                text-xs
                                text-slate-500
                                mt-1
                                leading-relaxed
                            "
                        >
                            Mapenaling berlangsung selama 7 hari
                            sejak tanggal masuk WBP. Data yang telah
                            melewati tanggal selesai akan otomatis
                            dipindahkan ke History Mapenaling dan
                            dihapus dari halaman Mapenaling aktif.
                        </p>


                        <div
                            class="
                                flex
                                flex-wrap
                                gap-3
                                mt-4
                            "
                        >

                            {{-- BELUM SELESAI --}}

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


{{-- =============================================================
     JAVASCRIPT SEARCH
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
                    '#mapenalinkTable tbody tr'
                );


            rows.forEach(
                function(row) {

                    const text =
                        row.innerText
                            .toLowerCase();


                    if (
                        text.includes(keyword)
                    ) {

                        row.style.display = '';

                    } else {

                        row.style.display = 'none';

                    }

                }
            );

        }
    );

}

</script>


</body>

</html>