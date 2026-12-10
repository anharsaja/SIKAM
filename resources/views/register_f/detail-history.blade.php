<!DOCTYPE html>

<html lang="id">

<head>

```
<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    Detail History Register F - SIKAM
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
       SCROLL TABLE
    ========================================================== */

    .table-scroll {
        scrollbar-width: thin;
        scrollbar-color:
            #cbd5e1
            #f1f5f9;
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
       LOGO DASHBOARD
       SAMA DENGAN DASHBOARD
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
       LOGO DASHBOARD
       UKURAN LAYAR KECIL
    ========================================================== */

    @media (max-width: 768px) {

        .logo-dashboard {
            width: 60px;
            height: 60px;
            min-width: 60px;
            font-size: 1.5rem;
        }

    }

</style>
```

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

```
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
             SAMA PERSIS DENGAN DASHBOARD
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


                {{-- TULISAN SIKAM --}}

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
                        || request()->routeIs('register-f.history.show')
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

                    {{ request()->routeIs('mapenalink.*')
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

        {{-- HEADER KIRI --}}

        <div>

            <h1
                class="
                    text-xl
                    font-bold
                    text-white
                "
            >
                Detail History Register F
            </h1>

            <p
                class="
                    text-xs
                    text-slate-400
                "
            >
                Riwayat pelanggaran WBP:

                <strong
                    class="
                        text-slate-200
                    "
                >
                    {{ $namaWbp }}
                </strong>

            </p>

        </div>


        {{-- HEADER KANAN --}}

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
         CONTENT
    ====================================================== --}}

    <main
        class="
            p-8
            space-y-8
        "
    >


        {{-- =================================================
             KEMBALI
        ================================================== --}}

        <div>

            <a
                href="{{ route('register-f.history') }}"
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

                <i
                    class="
                        fa-solid
                        fa-arrow-left
                    "
                ></i>

                Kembali ke History Register F

            </a>

        </div>


        {{-- =================================================
             TOTAL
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
                                {{ $namaWbp }}
                            </strong>

                        </p>

                    </div>


                    {{-- PILIH TAHUN --}}

                    <form method="GET">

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
                                $tahunSekarang = now()->year;
                            @endphp

                            @for(
                                $t = $tahunSekarang - 5;
                                $t <= $tahunSekarang + 1;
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
                                    {{ $bulan }}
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
                        {{ $namaWbp }}
                    </strong>

                </p>

            </div>


            {{-- =================================================
                 TABLE RIWAYAT
            ================================================== --}}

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
                                Mulai Hukuman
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
                            as $index => $row
                        )

                            @php

                                /*
                                |--------------------------------------------------------------------------
                                | TENTUKAN JENIS PELANGGARAN
                                |--------------------------------------------------------------------------
                                |
                                | Data baru akan membaca jenis_pelanggaran.
                                | Untuk data history lama yang belum mempunyai
                                | jenis_pelanggaran, digunakan fallback dari isi hukuman.
                                |
                                */

                                $jenis = strtolower(
                                    trim($row->jenis_pelanggaran ?? '')
                                );

                                $hukumanText = strtolower(
                                    $row->hukuman_tata_tertib ?? ''
                                );

                                if ($jenis === '') {

                                    if (
                                        str_contains(
                                            $hukumanText,
                                            'tutupan sunyi'
                                        )
                                    ) {

                                        $jenis = 'berat';

                                    } elseif (
                                        str_contains(
                                            $hukumanText,
                                            'sel pengasingan'
                                        )
                                    ) {

                                        $jenis = 'ringan';

                                    } else {

                                        $jenis = 'sedang';

                                    }

                                }


                                /*
                                |--------------------------------------------------------------------------
                                | NAMA JENIS
                                |--------------------------------------------------------------------------
                                */

                                $namaJenis = match ($jenis) {

                                    'berat' => 'Pelanggaran Berat',

                                    'sedang' => 'Pelanggaran Sedang',

                                    'ringan' => 'Pelanggaran Ringan',

                                    default => 'Pelanggaran Sedang',

                                };


                                /*
                                |--------------------------------------------------------------------------
                                | TANGGAL MULAI
                                |--------------------------------------------------------------------------
                                */

                                $tanggalMulai = null;

                                if (
                                    !empty(
                                        $row->tanggal_mulai_hukuman
                                    )
                                ) {

                                    $tanggalMulai =
                                        \Carbon\Carbon::parse(
                                            $row->tanggal_mulai_hukuman
                                        );

                                }


                                /*
                                |--------------------------------------------------------------------------
                                | PERHITUNGAN PELANGGARAN BERAT
                                |--------------------------------------------------------------------------
                                |
                                | Tutupan sunyi = 12 hari
                                | Selesai tutupan = mulai + 11 hari
                                |
                                | Larangan kunjungan, wartel, koperasi
                                | = 12 hari setelah tutupan
                                |
                                | Pembinaan kebersihan = 30 hari
                                |
                                | Selesai Register F =
                                | selesai tutupan + 13 bulan
                                |
                                */

                                $tanggalSelesaiTutupan = null;
                                $tanggalMulaiLarangan = null;
                                $tanggalSelesaiLarangan = null;
                                $tanggalSelesaiKebersihan = null;
                                $tanggalSelesaiRegisterF = null;

                                if (
                                    $jenis === 'berat'
                                    && $tanggalMulai
                                ) {

                                    // Tutupan sunyi 12 hari
                                    $tanggalSelesaiTutupan =
                                        $tanggalMulai
                                            ->copy()
                                            ->addDays(11);


                                    // Hari berikutnya setelah tutupan
                                    $tanggalMulaiLarangan =
                                        $tanggalSelesaiTutupan
                                            ->copy()
                                            ->addDay();


                                    // Larangan 12 hari
                                    $tanggalSelesaiLarangan =
                                        $tanggalMulaiLarangan
                                            ->copy()
                                            ->addDays(11);


                                    // Pembinaan kebersihan 30 hari
                                    $tanggalSelesaiKebersihan =
                                        $tanggalMulaiLarangan
                                            ->copy()
                                            ->addDays(29);


                                    // Register F = selesai tutupan + 13 bulan
                                    $tanggalSelesaiRegisterF =
                                        $tanggalSelesaiTutupan
                                            ->copy()
                                            ->addMonths(13);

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
                                    {{ $index + 1 }}
                                </td>


                                {{-- TANGGAL KEJADIAN --}}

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

                                    @if($jenis === 'berat')

                                        <span
                                            class="
                                                inline-flex
                                                items-center
                                                gap-1.5
                                                bg-red-100
                                                text-red-700
                                                px-3
                                                py-1.5
                                                rounded-lg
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

                                            {{ $namaJenis }}

                                        </span>

                                    @elseif($jenis === 'sedang')

                                        <span
                                            class="
                                                inline-flex
                                                items-center
                                                gap-1.5
                                                bg-amber-100
                                                text-amber-700
                                                px-3
                                                py-1.5
                                                rounded-lg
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

                                            {{ $namaJenis }}

                                        </span>

                                    @else

                                        <span
                                            class="
                                                inline-flex
                                                items-center
                                                gap-1.5
                                                bg-blue-100
                                                text-blue-700
                                                px-3
                                                py-1.5
                                                rounded-lg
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

                                            {{ $namaJenis }}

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


                                {{-- =================================================
                                     HUKUMAN TATA TERTIB
                                ================================================== --}}

                                <td
                                    class="
                                        p-4
                                        hukuman-cell
                                    "
                                >

                                    @if($jenis === 'berat' && $tanggalMulai)

                                        <div class="space-y-3">

                                            {{-- TUTUPAN SUNYI --}}

                                            <div>

                                                <div
                                                    class="
                                                        font-bold
                                                        text-red-700
                                                    "
                                                >
                                                    Tutupan Sunyi
                                                </div>

                                                <div
                                                    class="
                                                        text-[11px]
                                                        text-slate-500
                                                        mt-0.5
                                                    "
                                                >

                                                    12 hari

                                                    <br>

                                                    {{ $tanggalMulai->format('d/m/Y') }}
                                                    -
                                                    {{ $tanggalSelesaiTutupan->format('d/m/Y') }}

                                                </div>

                                            </div>


                                            {{-- LARANGAN --}}

                                            <div>

                                                <div
                                                    class="
                                                        font-bold
                                                        text-amber-700
                                                    "
                                                >
                                                    Larangan Kunjungan,
                                                    Wartel & Koperasi
                                                </div>

                                                <div
                                                    class="
                                                        text-[11px]
                                                        text-slate-500
                                                        mt-0.5
                                                    "
                                                >

                                                    12 hari

                                                    <br>

                                                    {{ $tanggalMulaiLarangan->format('d/m/Y') }}
                                                    -
                                                    {{ $tanggalSelesaiLarangan->format('d/m/Y') }}

                                                </div>

                                            </div>


                                            {{-- PEMBINAAN KEBERSIHAN --}}

                                            <div>

                                                <div
                                                    class="
                                                        font-bold
                                                        text-blue-700
                                                    "
                                                >
                                                    Pembinaan Kebersihan
                                                </div>

                                                <div
                                                    class="
                                                        text-[11px]
                                                        text-slate-500
                                                        mt-0.5
                                                    "
                                                >

                                                    30 hari

                                                    <br>

                                                    {{ $tanggalMulaiLarangan->format('d/m/Y') }}
                                                    -
                                                    {{ $tanggalSelesaiKebersihan->format('d/m/Y') }}

                                                    <br>

                                                    <span
                                                        class="
                                                            text-slate-400
                                                        "
                                                    >
                                                        Tetap mengikuti
                                                        kegiatan pembinaan
                                                    </span>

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


                                {{-- =================================================
                                     MULAI HUKUMAN
                                ================================================== --}}

                                <td class="p-4">

                                    @if($tanggalMulai)

                                        {{ $tanggalMulai->format('d/m/Y') }}

                                    @else

                                        -

                                    @endif

                                </td>


                                {{-- =================================================
                                     SELESAI HUKUMAN
                                ================================================== --}}

                                <td class="p-4">

                                    @if(
                                        $jenis === 'berat'
                                        && $tanggalSelesaiKebersihan
                                    )

                                        {{ $tanggalSelesaiKebersihan->format('d/m/Y') }}

                                    @elseif(
                                        !empty(
                                            $row->tanggal_selesai_hukuman
                                        )
                                    )

                                        {{ \Carbon\Carbon::parse(
                                            $row->tanggal_selesai_hukuman
                                        )->format('d/m/Y') }}

                                    @else

                                        -

                                    @endif

                                </td>


                                {{-- =================================================
                                     SELESAI REGISTER F
                                ================================================== --}}

                                <td class="p-4">

                                    @if(
                                        $jenis === 'berat'
                                        && $tanggalSelesaiRegisterF
                                    )

                                        <span
                                            class="
                                                font-bold
                                                text-blue-700
                                            "
                                        >
                                            {{ $tanggalSelesaiRegisterF->format('d/m/Y') }}
                                        </span>

                                        <div
                                            class="
                                                text-[9px]
                                                text-slate-400
                                                mt-1
                                            "
                                        >
                                            Selesai tutupan + 13 bulan
                                        </div>

                                    @elseif(
                                        !empty(
                                            $row->tanggal_selesai_register_f
                                        )
                                    )

                                        {{ \Carbon\Carbon::parse(
                                            $row->tanggal_selesai_register_f
                                        )->format('d/m/Y') }}

                                    @else

                                        -

                                    @endif

                                </td>


                                {{-- =================================================
                                     STATUS DATA
                                ================================================== --}}

                                <td class="p-4">

                                    @if(
                                        ($row->sumber ?? '')
                                        === 'Aktif'
                                    )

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

                                    @else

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

                                        {{ $row->keterangan }}

                                    @else

                                        -

                                    @endif

                                </td>

                            </tr>


                        @empty

                            {{-- =================================================
                                 DATA KOSONG
                            ================================================== --}}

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

                {{-- ICON --}}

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


                {{-- TEXT --}}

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


                    {{-- =================================================
                         KETERANGAN JENIS PELANGGARAN
                    ================================================== --}}

                    <div
                        class="
                            flex
                            flex-wrap
                            gap-3
                            mt-4
                        "
                    >

                        {{-- BERAT --}}

                        <span
                            class="
                                bg-red-50
                                text-red-700
                                border
                                border-red-100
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
                                    fa-triangle-exclamation
                                    mr-1
                                "
                            ></i>

                            Pelanggaran Berat

                        </span>


                        {{-- SEDANG --}}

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
                                    fa-circle-exclamation
                                    mr-1
                                "
                            ></i>

                            Pelanggaran Sedang

                        </span>


                        {{-- RINGAN --}}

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
                                    fa-circle-info
                                    mr-1
                                "
                            ></i>

                            Pelanggaran Ringan

                        </span>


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

</body>

</html>
