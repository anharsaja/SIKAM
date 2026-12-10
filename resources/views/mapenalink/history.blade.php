<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        History Mapenaling - SIKAM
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
           LOGO DASHBOARD - LAYAR KECIL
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

        #historyMapenalingTable th,
        #historyMapenalingTable td {

            white-space: nowrap;

        }


        /* =========================================================
           SEARCH
        ========================================================== */

        #searchHistory {

            transition:
                border-color 0.2s ease,
                box-shadow 0.2s ease;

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


                {{-- =================================================
                     MAPENALINK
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

                        {{
                            request()->routeIs('mapenalink.index')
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
                     HISTORY MAPENALINK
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
                        text-xl
                        font-bold
                        text-white
                    "
                >
                    History Mapenaling
                </h1>


                <p
                    class="
                        text-xs
                        text-slate-400
                        mt-1
                    "
                >
                    Arsip WBP yang telah menyelesaikan masa Mapenaling
                </p>

            </div>


            {{-- KANAN HEADER --}}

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
             MAIN
        ====================================================== --}}

        <main
            class="
                p-8
                space-y-6
            "
        >


            {{-- =================================================
                 STATISTIC CARDS
            ================================================== --}}

            <div
                class="
                    grid
                    grid-cols-1
                    md:grid-cols-3
                    gap-6
                "
            >


                {{-- =================================================
                     TOTAL HISTORY
                ================================================== --}}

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
                                Total History
                            </span>


                            <h2
                                class="
                                    text-3xl
                                    font-extrabold
                                    mt-1
                                "
                            >
                                {{ number_format($history->count()) }}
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
                                    fa-box-archive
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
                        Seluruh WBP yang telah selesai
                    </span>

                </div>



                {{-- =================================================
                     STATUS HISTORY
                     SUDAH DISAMAKAN BIRU DONGKER
                ================================================== --}}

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
                                Status History
                            </span>


                            <h2
                                class="
                                    text-3xl
                                    font-extrabold
                                    mt-1
                                "
                            >
                                Selesai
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
                                    fa-circle-check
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
                        Masa Mapenaling telah berakhir
                    </span>

                </div>



                {{-- =================================================
                     TOTAL DATA
                     SUDAH DISAMAKAN BIRU DONGKER
                ================================================== --}}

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
                                Total Data
                            </span>


                            <h2
                                class="
                                    text-3xl
                                    font-extrabold
                                    mt-1
                                "
                            >
                                {{ number_format($history->count()) }}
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
                        Data History Mapenaling
                    </span>

                </div>


            </div>



            {{-- =================================================
                 TABLE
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


                {{-- TABLE HEADER --}}

                <div
                    class="
                        p-6
                        border-b
                        border-slate-200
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
                                font-bold
                                text-slate-900
                                text-lg
                            "
                        >
                            Data History Mapenaling
                        </h2>


                        <p
                            class="
                                text-xs
                                text-slate-500
                                mt-1
                            "
                        >
                            Daftar WBP yang telah menyelesaikan Mapenaling
                        </p>

                    </div>


                    {{-- SEARCH --}}

                    <div class="relative">

                        <input
                            type="text"
                            id="searchHistory"
                            placeholder="Cari nama WBP..."
                            autocomplete="off"
                            class="
                                w-64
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

                </div>



                {{-- TABLE --}}

                <div class="overflow-x-auto">

                    <table
                        id="historyMapenalingTable"
                        class="
                            w-full
                            text-left
                            text-xs
                            text-slate-600
                        "
                    >

                        <thead
                            class="
                                bg-slate-900
                                text-white
                                font-semibold
                                uppercase
                                text-[10px]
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
                                    Asal / Instansi
                                </th>

                                <th class="p-4">
                                    Tanggal Masuk
                                </th>

                                <th class="p-4">
                                    Tanggal Selesai
                                </th>

                                <th class="p-4">
                                    Status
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

                            @forelse(
                                $history
                                    ->sortByDesc(function ($row) {
                                        return $row->tanggal_masuk
                                            ? \Carbon\Carbon::parse($row->tanggal_masuk)->timestamp
                                            : 0;
                                    })
                                    ->values() as $index => $row
                            )

                                <tr
                                    class="
                                        history-row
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
                                        {{ $index + 1 }}
                                    </td>


                                    {{-- NAMA WBP --}}

                                    <td
                                        class="
                                            p-4
                                            min-w-[180px]
                                        "
                                    >

                                        <span
                                            class="
                                                font-semibold
                                                text-slate-900
                                            "
                                        >
                                            {{ $row->nama_wbp ?? '-' }}
                                        </span>

                                    </td>


                                    {{-- ASAL --}}

                                    <td
                                        class="
                                            p-4
                                            min-w-[170px]
                                        "
                                    >
                                        {{ $row->asal_instansi ?? $row->asal ?? '-' }}
                                    </td>


                                    {{-- TANGGAL MASUK --}}

                                    <td
                                        class="
                                            p-4
                                            whitespace-nowrap
                                        "
                                    >

                                        @if($row->tanggal_masuk)

                                            {{ \Carbon\Carbon::parse($row->tanggal_masuk)->format('d/m/Y') }}

                                        @else

                                            -

                                        @endif

                                    </td>


                                    {{-- TANGGAL SELESAI --}}

                                    <td
                                        class="
                                            p-4
                                            whitespace-nowrap
                                            font-semibold
                                            text-blue-600
                                        "
                                    >

                                        @if($row->tanggal_selesai)

                                            {{ \Carbon\Carbon::parse($row->tanggal_selesai)->format('d/m/Y') }}

                                        @elseif($row->tanggal_masuk)

                                            {{ \Carbon\Carbon::parse($row->tanggal_masuk)
                                                ->addDays(7)
                                                ->format('d/m/Y') }}

                                        @else

                                            -

                                        @endif

                                    </td>


                                    {{-- STATUS --}}

                                    <td class="p-4">

                                        <span
                                            class="
                                                bg-emerald-100
                                                text-emerald-700
                                                font-bold
                                                px-2.5
                                                py-1
                                                rounded
                                                text-[10px]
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


                                    {{-- AKSI --}}

                                    <td
                                        class="
                                            p-4
                                            text-center
                                        "
                                    >

                                        <form
                                            action="{{ route('mapenalink.history.destroy', $row->id) }}"
                                            method="POST"
                                            onsubmit="
                                                return confirm(
                                                    'Yakin ingin menghapus history Mapenaling ini?'
                                                );
                                            "
                                            class="inline"
                                        >

                                            @csrf

                                            @method('DELETE')


                                            <button
                                                type="submit"
                                                class="
                                                    bg-red-600
                                                    hover:bg-red-700
                                                    text-white
                                                    font-bold
                                                    text-[11px]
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

                                    </td>

                                </tr>


                            @empty

                                {{-- DATA KOSONG --}}

                                <tr id="emptyRow">

                                    <td
                                        colspan="8"
                                        class="
                                            p-10
                                            text-center
                                        "
                                    >

                                        <div
                                            class="
                                                flex
                                                flex-col
                                                items-center
                                                justify-center
                                                text-slate-400
                                            "
                                        >

                                            <i
                                                class="
                                                    fa-solid
                                                    fa-box-open
                                                    text-4xl
                                                    mb-3
                                                "
                                            ></i>


                                            <p
                                                class="
                                                    font-semibold
                                                    text-slate-500
                                                "
                                            >
                                                Belum ada History Mapenaling
                                            </p>


                                            <span
                                                class="
                                                    text-xs
                                                    mt-1
                                                "
                                            >
                                                Data Mapenaling yang selesai akan muncul di sini.
                                            </span>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse


                            {{-- DATA TIDAK DITEMUKAN --}}

                            <tr
                                id="noSearchResult"
                                style="display: none;"
                            >

                                <td
                                    colspan="8"
                                    class="
                                        p-10
                                        text-center
                                    "
                                >

                                    <div
                                        class="
                                            flex
                                            flex-col
                                            items-center
                                            justify-center
                                            text-slate-400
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
                                                    fa-magnifying-glass
                                                    text-slate-300
                                                    text-xl
                                                "
                                            ></i>

                                        </div>


                                        <p
                                            class="
                                                font-semibold
                                                text-slate-500
                                                text-sm
                                            "
                                        >
                                            Data tidak ditemukan
                                        </p>


                                        <span
                                            class="
                                                text-xs
                                                mt-1
                                            "
                                        >
                                            Nama WBP yang dicari tidak ada.
                                        </span>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>


        </main>

    </div>

</div>



{{-- =============================================================
     JAVASCRIPT SEARCH LANGSUNG
============================================================== --}}

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const searchInput =
            document.getElementById(
                'searchHistory'
            );


        const table =
            document.getElementById(
                'historyMapenalingTable'
            );


        const noSearchResult =
            document.getElementById(
                'noSearchResult'
            );


        if (
            !searchInput ||
            !table
        ) {

            return;

        }


        const rows =
            table.querySelectorAll(
                'tbody tr.history-row'
            );


        searchInput.addEventListener(
            'input',
            function () {

                const keyword =
                    this.value
                        .toLowerCase()
                        .trim();


                let jumlahDitemukan = 0;


                rows.forEach(
                    function (row) {

                        const text =
                            row.innerText
                                .toLowerCase();


                        if (
                            keyword === ''
                        ) {

                            row.style.display = '';

                            jumlahDitemukan++;

                            return;

                        }


                        if (
                            text.includes(
                                keyword
                            )
                        ) {

                            row.style.display = '';

                            jumlahDitemukan++;

                        }

                        else {

                            row.style.display = 'none';

                        }

                    }
                );


                if (
                    noSearchResult
                ) {

                    if (
                        keyword !== '' &&
                        jumlahDitemukan === 0 &&
                        rows.length > 0
                    ) {

                        noSearchResult.style.display =
                            '';

                    }

                    else {

                        noSearchResult.style.display =
                            'none';

                    }

                }

            }
        );

    }

);

</script>


</body>

</html>