<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        History Register F - SIKAM
    </title>


    {{-- =========================================================
         TAILWIND CSS
    ========================================================== --}}

    @vite(['resources/css/app.css', 'resources/js/app.js'])


    {{-- =========================================================
         FONT AWESOME
    ========================================================== --}}

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    {{-- =========================================================
         LOGO DASHBOARD
         SAMA PERSIS DENGAN DASHBOARD
    ========================================================== --}}

    <style>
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
                0 8px 20px rgba(37,
                    99,
                    235,
                    0.25);

        }

        @media (max-width: 768px) {

            .logo-dashboard {

                width: 60px;

                height: 60px;

                min-width: 60px;

                font-size: 1.5rem;

            }

        }
    </style>

</head>


<body class="
        bg-slate-100
        font-sans
        antialiased
        text-slate-800
    ">


    <div class="
        flex
        min-h-screen
    ">


        {{-- =========================================================
         SIDEBAR
         SESUAI DASHBOARD
    ========================================================== --}}

        @include('layouts.sidebar')



        {{-- =========================================================
         MAIN CONTENT
    ========================================================== --}}

        <div class="
            flex-1
            flex
            flex-col
            overflow-x-hidden
        ">


            {{-- =====================================================
             HEADER
             SAMA DENGAN DASHBOARD
        ====================================================== --}}

            <header
                class="
                bg-white
                border-b
                border-slate-200
                px-8
                py-4
                flex
                justify-between
                items-center
                sticky
                top-0
                z-10
                shadow-sm
            ">

                <div>

                    <h1
                        class="
                        text-xl
                        font-bold
                        text-slate-900
                    ">
                        History Register F
                    </h1>


                    <p
                        class="
                        text-xs
                        text-slate-500
                    ">
                        Arsip data Register F yang telah selesai
                    </p>

                </div>



                <div
                    class="
                    flex
                    items-center
                    space-x-4
                ">


                    {{-- TANGGAL --}}

                    <span
                        class="
                        bg-blue-50
                        text-blue-700
                        text-xs
                        font-semibold
                        px-3
                        py-1.5
                        rounded-full
                        border
                        border-blue-200
                    ">

                        <i
                            class="
                            fa-regular
                            fa-calendar-check
                            mr-1
                        "></i>

                        {{ now()->translatedFormat('d M Y') }}

                    </span>



                    {{-- PETUGAS --}}

                    <div
                        class="
                        flex
                        items-center
                        space-x-2
                        border-l
                        border-slate-200
                        pl-4
                    ">

                        <div
                            class="
                            w-8
                            h-8
                            rounded-full
                            bg-slate-700
                            text-white
                            flex
                            items-center
                            justify-center
                            font-bold
                            text-xs
                        ">
                            A
                        </div>


                        <span
                            class="
                            text-sm
                            font-semibold
                            text-slate-700
                        ">
                            Petugas Kamtib
                        </span>

                    </div>

                </div>

            </header>



            {{-- =====================================================
             CONTENT
        ====================================================== --}}

            <main class="
                p-8
                space-y-6
            ">


                {{-- =================================================
                 STAT CARD
            ================================================== --}}

                <div
                    class="
                    grid
                    grid-cols-1
                    md:grid-cols-3
                    gap-6
                ">


                    {{-- TOTAL HISTORY --}}

                    <div
                        class="
                        bg-slate-900
                        text-white
                        rounded-xl
                        p-5
                        shadow-sm
                    ">

                        <div
                            class="
                            flex
                            justify-between
                            items-start
                        ">

                            <div>

                                <span
                                    class="
                                    text-xs
                                    uppercase
                                    font-bold
                                    tracking-wider
                                    text-slate-400
                                ">
                                    Total History Register F
                                </span>


                                <h2
                                    class="
                                    text-3xl
                                    font-extrabold
                                    mt-1
                                ">
                                    {{ number_format($total) }}
                                </h2>

                            </div>


                            <div
                                class="
                                p-2.5
                                bg-blue-600
                                rounded-lg
                                text-white
                            ">

                                <i
                                    class="
                                    fa-solid
                                    fa-box-archive
                                    text-lg
                                "></i>

                            </div>

                        </div>


                        <span
                            class="
                            text-[11px]
                            text-slate-400
                            mt-3
                            block
                        ">
                            Total Register F yang telah selesai
                        </span>

                    </div>



                    {{-- STATUS --}}

                    <div
                        class="
                        bg-white
                        border
                        border-slate-200
                        rounded-xl
                        p-5
                        shadow-sm
                    ">

                        <div
                            class="
                            flex
                            justify-between
                            items-start
                        ">

                            <div>

                                <span
                                    class="
                                    text-xs
                                    uppercase
                                    font-bold
                                    tracking-wider
                                    text-slate-400
                                ">
                                    Status
                                </span>


                                <h2
                                    class="
                                    text-xl
                                    font-extrabold
                                    mt-2
                                    text-emerald-600
                                ">
                                    Selesai
                                </h2>

                            </div>


                            <div
                                class="
                                p-2.5
                                bg-emerald-100
                                text-emerald-600
                                rounded-lg
                            ">

                                <i
                                    class="
                                    fa-solid
                                    fa-circle-check
                                    text-lg
                                "></i>

                            </div>

                        </div>


                        <span
                            class="
                            text-[11px]
                            text-slate-400
                            mt-3
                            block
                        ">
                            Data sudah masuk ke history
                        </span>

                    </div>



                    {{-- INFORMASI --}}

                    <div
                        class="
                        bg-white
                        border
                        border-slate-200
                        rounded-xl
                        p-5
                        shadow-sm
                    ">

                        <div
                            class="
                            flex
                            justify-between
                            items-start
                        ">

                            <div>

                                <span
                                    class="
                                    text-xs
                                    uppercase
                                    font-bold
                                    tracking-wider
                                    text-slate-400
                                ">
                                    Arsip
                                </span>


                                <h2
                                    class="
                                    text-xl
                                    font-extrabold
                                    mt-2
                                    text-blue-600
                                ">
                                    Register F
                                </h2>

                            </div>


                            <div
                                class="
                                p-2.5
                                bg-blue-100
                                text-blue-600
                                rounded-lg
                            ">

                                <i
                                    class="
                                    fa-solid
                                    fa-folder-open
                                    text-lg
                                "></i>

                            </div>

                        </div>


                        <span
                            class="
                            text-[11px]
                            text-slate-400
                            mt-3
                            block
                        ">
                            Riwayat pencatatan Kamtib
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
                ">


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
                    ">

                        <div>

                            <h2
                                class="
                                font-bold
                                text-slate-900
                                text-lg
                            ">
                                Data History Register F
                            </h2>


                            <p
                                class="
                                text-xs
                                text-slate-500
                                mt-1
                            ">
                                Daftar Register F yang telah selesai
                            </p>

                        </div>



                        {{-- SEARCH --}}

                        <form method="GET" action="{{ route('register-f.history') }}" class="relative">

                            <input type="text" name="search" value="{{ $search }}"
                                placeholder="Cari nama WBP..."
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
                            ">


                            <i
                                class="
                                fa-solid
                                fa-magnifying-glass
                                absolute
                                left-3
                                top-3
                                text-slate-400
                                text-xs
                            "></i>

                        </form>

                    </div>



                    {{-- =================================================
                     TABLE WRAPPER
                ================================================== --}}

                    <div class="overflow-x-auto">

                        <table
                            class="
                            w-full
                            text-left
                            text-xs
                            text-slate-600
                        ">

                            <thead
                                class="
                                bg-slate-900
                                text-white
                                font-semibold
                                uppercase
                                text-[10px]
                            ">

                                <tr>

                                    <th class="p-4">
                                        No
                                    </th>

                                    <th class="p-4">
                                        Nama WBP
                                    </th>

                                    <th class="p-4">
                                        Kronologi
                                    </th>

                                    <th class="p-4">
                                        Tanggal Kejadian
                                    </th>

                                    <th class="p-4">
                                        Hukuman
                                    </th>

                                    <th class="p-4">
                                        Mulai Hukuman
                                    </th>

                                    <th class="p-4">
                                        Selesai Hukuman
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
                            ">


                                @forelse($historyRegisterF
                                as $index => $row)
                                    <tr
                                        class="
                                        hover:bg-slate-50
                                        transition
                                    ">


                                        {{-- NO --}}

                                        <td
                                            class="
                                            p-4
                                            font-bold
                                            text-slate-800
                                        ">

                                            {{ $index + 1 }}

                                        </td>



                                        {{-- NAMA --}}

                                        <td
                                            class="
                                            p-4
                                            {{-- min-w-[160px] --}}
                                            min-w-40
                                        ">

                                            <div
                                                class="
                                                font-semibold
                                                text-slate-900
                                            ">

                                                {{ $row->nama_wbp ?? '-' }}

                                            </div>

                                        </td>



                                        {{-- KRONOLOGI --}}

                                        <td
                                            class="
                                            p-4
                                            {{-- min-w-[220px] --}}
                                            min-w-55
                                            {{-- max-w-[300px] --}}
                                            max-w-75
                                        ">

                                            <div class="line-clamp-3">

                                                {!! nl2br(e($row->kronologi ?? '-')) !!}

                                            </div>

                                        </td>



                                        {{-- TANGGAL KEJADIAN --}}

                                        <td
                                            class="
                                            p-4
                                            whitespace-nowrap
                                        ">

                                            @if (!empty($row->tanggal_kejadian))
                                                {{ \Carbon\Carbon::parse($row->tanggal_kejadian)->format('d/m/Y') }}
                                            @elseif(!empty($row->tanggal_dipindahkan))
                                                {{ \Carbon\Carbon::parse($row->tanggal_dipindahkan)->format('d/m/Y') }}
                                            @else
                                                -
                                            @endif

                                        </td>



                                        {{-- HUKUMAN --}}

                                        <td
                                            class="
                                            p-4
                                            {{-- min-w-[180px] --}}
                                            min-w-45
                                        ">

                                            {!! nl2br(e($row->hukuman_tata_tertib ?? '-')) !!}

                                        </td>



                                        {{-- MULAI HUKUMAN --}}

                                        <td
                                            class="
                                            p-4
                                            whitespace-nowrap
                                        ">

                                            @if (!empty($row->tanggal_mulai_hukuman))
                                                {{ \Carbon\Carbon::parse($row->tanggal_mulai_hukuman)->format('d/m/Y') }}
                                            @else
                                                -
                                            @endif

                                        </td>



                                        {{-- SELESAI HUKUMAN --}}

                                        <td
                                            class="
                                            p-4
                                            whitespace-nowrap
                                        ">

                                            @if (!empty($row->tanggal_selesai_hukuman))
                                                {{ \Carbon\Carbon::parse($row->tanggal_selesai_hukuman)->format('d/m/Y') }}
                                            @else
                                                -
                                            @endif

                                        </td>



                                        {{-- SELESAI REGISTER F --}}

                                        <td
                                            class="
                                            p-4
                                            whitespace-nowrap
                                            font-semibold
                                            text-blue-600
                                        ">

                                            @if (!empty($row->tanggal_selesai_register_f))
                                                {{ \Carbon\Carbon::parse($row->tanggal_selesai_register_f)->format('d/m/Y') }}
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
                                            ">

                                                <i
                                                    class="
                                                    fa-solid
                                                    fa-circle-check
                                                    text-[9px]
                                                "></i>

                                                Selesai

                                            </span>

                                        </td>



                                        {{-- KETERANGAN --}}

                                        <td
                                            class="
                                            p-4
                                            {{-- min-w-[160px] --}}
                                            min-w-40
                                        ">

                                            @if (!empty($row->keterangan))
                                                {{ $row->keterangan }}
                                            @else
                                                -
                                            @endif

                                        </td>



                                        {{-- AKSI --}}

                                        <td
                                            class="
                                            p-4
                                            text-center
                                        ">

                                            <div
                                                class="
                                                flex
                                                items-center
                                                justify-center
                                                gap-1.5
                                            ">


                                                {{-- DETAIL --}}

                                                <a href="{{ route('register-f.history.show', $row->id) }}"
                                                    class="
                                                    bg-blue-600
                                                    hover:bg-blue-700
                                                    text-white
                                                    font-bold
                                                    text-[11px]
                                                    px-3
                                                    py-1.5
                                                    rounded-lg
                                                    transition
                                                ">

                                                    <i
                                                        class="
                                                        fa-solid
                                                        fa-eye
                                                        mr-1
                                                    "></i>

                                                    Detail

                                                </a>



                                                {{-- HAPUS --}}

                                                <form method="POST"
                                                    action="{{ route('register-f.history.destroy', $row->id) }}"
                                                    onsubmit="
                                                    return confirm(
                                                        'Yakin ingin menghapus history Register F ini?'
                                                    )
                                                ">

                                                    @csrf

                                                    @method('DELETE')


                                                    <button type="submit"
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
                                                    ">

                                                        <i
                                                            class="
                                                            fa-solid
                                                            fa-trash
                                                            mr-1
                                                        "></i>

                                                        Hapus

                                                    </button>

                                                </form>


                                            </div>

                                        </td>


                                    </tr>


                                @empty


                                    {{-- DATA KOSONG --}}

                                    <tr>

                                        <td colspan="11" class="p-10 text-center">

                                            <div
                                                class="
                                                flex
                                                flex-col
                                                items-center
                                                justify-center
                                                text-slate-400
                                            ">

                                                <i
                                                    class="
                                                    fa-solid
                                                    fa-box-open
                                                    text-4xl
                                                    mb-3
                                                "></i>


                                                <p
                                                    class="
                                                    font-semibold
                                                    text-slate-500
                                                ">
                                                    Belum ada History Register F
                                                </p>


                                                <span
                                                    class="
                                                    text-xs
                                                    mt-1
                                                ">
                                                    Data Register F yang selesai
                                                    akan muncul di sini.
                                                </span>

                                            </div>

                                        </td>

                                    </tr>
                                @endforelse


                            </tbody>

                        </table>

                    </div>

                </div>


            </main>

        </div>

    </div>


</body>

</html>
