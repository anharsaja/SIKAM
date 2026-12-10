<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        SIKAM - Dashboard Admin
    </title>


    {{-- =========================================================
         TAILWIND CSS
    ========================================================== --}}

    <script src="https://cdn.tailwindcss.com"></script>


    {{-- =========================================================
         CHART JS
    ========================================================== --}}

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    {{-- =========================================================
         FONT AWESOME
    ========================================================== --}}

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <style>

        /* =========================================================
           HERO SIKAM
        ========================================================== */

        .hero-sikam {

            background:
                linear-gradient(
                    135deg,
                    #0f172a 0%,
                    #1e293b 100%
                );

            color: white;

            border-radius: 0.75rem;

            padding: 2rem;

            display: flex;

            align-items: center;

            gap: 1.5rem;

            box-shadow:
                0 1px 3px rgba(
                    0,
                    0,
                    0,
                    0.08
                );

            border: 1px solid #1e293b;

        }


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


        .hero-text h1 {

            margin: 0;

            font-size: 1.75rem;

            line-height: 1.2;

            font-weight: 800;

            color: white;

        }


        .hero-text h2 {

            margin-top: 0.25rem;

            margin-bottom: 0.5rem;

            font-size: 0.95rem;

            line-height: 1.4;

            font-weight: 600;

            color: #cbd5e1;

        }


        .hero-text p {

            margin: 0;

            max-width: 800px;

            font-size: 0.75rem;

            line-height: 1.6;

            color: #94a3b8;

        }


        /* =========================================================
           TABLE SCROLL
        ========================================================== */

        .table-scroll {

            scrollbar-width: thin;

        }


        /* =========================================================
           MODAL ANIMATION
        ========================================================== */

        #detailModal .modal-box {

            animation:
                modalMasuk
                0.2s
                ease-out;

        }


        @keyframes modalMasuk {

            from {

                opacity: 0;

                transform:
                    translateY(15px)
                    scale(0.98);

            }

            to {

                opacity: 1;

                transform:
                    translateY(0)
                    scale(1);

            }

        }


        /* =========================================================
           DETAIL TEXT
        ========================================================== */

        .detail-text {

            white-space:
                pre-line;

            line-height:
                1.6;

        }


        /* =========================================================
           RESPONSIVE HERO
        ========================================================== */

        @media (max-width: 640px) {

            .hero-sikam {

                flex-direction: column;

                align-items: flex-start;

                padding: 1.5rem;

            }


            .logo-dashboard {

                width: 60px;

                height: 60px;

                min-width: 60px;

                font-size: 1.5rem;

            }


            .hero-text h1 {

                font-size: 1.5rem;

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
        overflow-hidden
    "
>


<div
    class="
        flex
        h-screen
        overflow-hidden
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
                        logo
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


        {{-- FOOTER SIDEBAR --}}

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

                <span
                    class="text-xs"
                >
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
            h-screen
            flex
            flex-col
            overflow-y-auto
            overflow-x-hidden
        "
    >


        {{-- =========================================================
             HEADER
        ========================================================== --}}

        <header
            class="
                bg-slate-900
                border-b
                border-slate-800
                px-8
                py-4
                flex
                justify-between
                items-center
                sticky
                top-0
                z-10
                shadow-sm
            "
        >

            <div>

                <h1
                    class="
                        text-xl
                        font-bold
                        text-white
                    "
                >
                    Dashboard Overview
                </h1>


                <p
                    class="
                        text-xs
                        text-slate-400
                    "
                >
                    Ringkasan statistik Keamanan dan Ketertiban (Kamtib)
                </p>

            </div>


            {{-- =====================================================
                 TANGGAL
            ====================================================== --}}

            <div
                class="
                    text-right
                    leading-tight
                "
            >

                <div
                    class="
                        text-white
                        text-sm
                        font-bold
                    "
                >

                    {{ $hariIni->format('d F Y') }}

                </div>


                <div
                    class="
                        text-slate-400
                        text-xs
                        mt-1
                    "
                >

                    {{ $hariIni->format('l') }}

                </div>

            </div>

        </header>



        {{-- =========================================================
             CONTENT
        ========================================================== --}}

        <main
            class="
                p-8
                space-y-8
            "
        >


            {{-- =====================================================
                 HERO
            ====================================================== --}}

            <section class="hero-sikam">

                <div class="logo-dashboard">

                    <i class="fa-solid fa-shield-halved"></i>

                </div>


                <div class="hero-text">

                    <h1>
                        SIKAM
                    </h1>


                    <h2>
                        Sistem Informasi Keamanan dan Ketertiban
                    </h2>


                    <p>
                        Sistem informasi untuk membantu pengelolaan
                        data keamanan dan ketertiban, khususnya
                        MAPENALINK dan Register F secara terintegrasi.
                    </p>

                </div>

            </section>



            {{-- =====================================================
                 4 CARD
            ====================================================== --}}

            <div
                class="
                    grid
                    grid-cols-1
                    md:grid-cols-2
                    lg:grid-cols-4
                    gap-6
                "
            >


                {{-- TOTAL REGISTER F --}}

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
                                Total Register F
                            </span>


                            <h2
                                class="
                                    text-3xl
                                    font-extrabold
                                    mt-1
                                "
                            >
                                {{ number_format($totalRegisterSemua) }}
                            </h2>


                            <p
                                class="
                                    text-[10px]
                                    text-slate-400
                                    mt-2
                                "
                            >
                                Akumulasi seluruh catatan
                            </p>

                        </div>


                        <div
                            class="
                                p-2.5
                                bg-blue-600
                                rounded-lg
                            "
                        >

                            <i class="fa-solid fa-file-circle-plus"></i>

                        </div>

                    </div>

                </div>



                {{-- BULAN INI --}}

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
                                Register F Bulan Ini
                            </span>


                            <h2
                                class="
                                    text-3xl
                                    font-extrabold
                                    mt-1
                                "
                            >
                                {{ number_format($jumlahRegisterBulanIni) }}
                            </h2>


                            <p
                                class="
                                    text-[10px]
                                    text-emerald-400
                                    mt-2
                                "
                            >

                                Bulan
                                {{ $namaBulan[$hariIni->month] }}

                            </p>

                        </div>


                        <div
                            class="
                                p-2.5
                                bg-indigo-600
                                rounded-lg
                            "
                        >

                            <i class="fa-solid fa-calendar-days"></i>

                        </div>

                    </div>

                </div>



                {{-- MAPENALING BERJALAN --}}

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
                                Mapenaling Berjalan
                            </span>


                            <h2
                                class="
                                    text-3xl
                                    font-extrabold
                                    mt-1
                                "
                            >
                                {{ number_format($jumlahMapenalinkBelumSelesai) }}
                            </h2>


                            <p
                                class="
                                    text-[10px]
                                    text-amber-400
                                    mt-2
                                "
                            >
                                WBP belum selesai
                            </p>

                        </div>


                        <div
                            class="
                                p-2.5
                                bg-amber-500
                                rounded-lg
                            "
                        >

                            <i class="fa-solid fa-user-clock"></i>

                        </div>

                    </div>

                </div>



                {{-- TOTAL MAPENALING --}}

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
                                Total Mapenaling
                            </span>


                            <h2
                                class="
                                    text-3xl
                                    font-extrabold
                                    mt-1
                                "
                            >
                                {{ number_format($totalMapenalinkKeseluruhan) }}
                            </h2>


                            <p
                                class="
                                    text-[10px]
                                    text-slate-400
                                    mt-2
                                "
                            >
                                Total WBP terdata
                            </p>

                        </div>


                        <div
                            class="
                                p-2.5
                                bg-emerald-600
                                rounded-lg
                            "
                        >

                            <i class="fa-solid fa-users"></i>

                        </div>

                    </div>

                </div>

            </div>



            {{-- =====================================================
                 GRAFIK
            ====================================================== --}}

            <div
                class="
                    grid
                    grid-cols-1
                    lg:grid-cols-2
                    gap-6
                "
            >


                {{-- BAR CHART --}}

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
                            justify-between
                            items-center
                            mb-4
                        "
                    >

                        <div>

                            <h3
                                class="
                                    font-bold
                                    text-slate-900
                                "
                            >
                                Jumlah Register F per Bulan
                            </h3>


                            <p
                                class="
                                    text-xs
                                    text-slate-500
                                "
                            >
                                Statistik tren tahun {{ $hariIni->year }}
                            </p>

                        </div>


                        <span
                            class="
                                text-xs
                                font-semibold
                                text-blue-600
                                bg-blue-50
                                px-2.5
                                py-1
                                rounded
                            "
                        >
                            Tahun {{ $hariIni->year }}
                        </span>

                    </div>


                    <div class="h-64">

                        <canvas id="barChart"></canvas>

                    </div>

                </div>



                {{-- DOUGHNUT --}}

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

                    <div class="mb-4">

                        <h3
                            class="
                                font-bold
                                text-slate-900
                            "
                        >
                            Status Mapenaling
                        </h3>


                        <p
                            class="
                                text-xs
                                text-slate-500
                            "
                        >
                            Proporsi status Mapenaling saat ini
                        </p>

                    </div>


                    <div
                        class="
                            h-64
                            relative
                        "
                    >

                        <canvas id="doughnutChart"></canvas>

                    </div>

                </div>

            </div>



            {{-- =====================================================
                 REKAP BULANAN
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
                        justify-between
                        items-center
                        mb-4
                    "
                >

                    <div>

                        <h3
                            class="
                                font-bold
                                text-slate-900
                            "
                        >
                            Rekapitulasi Bulanan
                        </h3>


                        <p
                            class="
                                text-xs
                                text-slate-500
                            "
                        >
                            Data Register F tahun {{ $hariIni->year }}
                        </p>

                    </div>


                    <span
                        class="
                            text-[10px]
                            font-semibold
                            bg-blue-50
                            text-blue-600
                            px-2.5
                            py-1
                            rounded
                        "
                    >

                        {{ number_format($totalRegisterTahun) }}
                        Kejadian

                    </span>

                </div>



                {{-- TABLE --}}

                <div
                    class="
                        overflow-x-auto
                        max-h-[350px]
                        overflow-y-auto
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
                                sticky
                                top-0
                                z-[1]
                            "
                        >

                            <tr>

                                <th class="p-2.5">
                                    Bulan
                                </th>

                                <th class="p-2.5">
                                    Jumlah Kejadian
                                </th>

                                <th class="p-2.5">
                                    Status
                                </th>

                                <th class="p-2.5 text-right">
                                    Detail
                                </th>

                            </tr>

                        </thead>


                        <tbody
                            class="
                                divide-y
                                divide-slate-100
                            "
                        >

                            @foreach($rekapRegister as $bulan => $jumlah)

                                <tr
                                    class="
                                        hover:bg-slate-50
                                        transition
                                    "
                                >

                                    <td
                                        class="
                                            p-2.5
                                            font-medium
                                            text-slate-800
                                        "
                                    >

                                        {{ $namaBulan[$bulan] }}

                                    </td>


                                    <td
                                        class="
                                            p-2.5
                                            font-bold
                                            text-slate-900
                                        "
                                    >

                                        {{ number_format($jumlah) }}
                                        kali

                                    </td>


                                    <td class="p-2.5">

                                        @if($jumlah > 0)

                                            <span
                                                class="
                                                    bg-emerald-100
                                                    text-emerald-700
                                                    px-2
                                                    py-0.5
                                                    rounded
                                                    text-[10px]
                                                    font-semibold
                                                "
                                            >
                                                Tercatat
                                            </span>

                                        @else

                                            <span
                                                class="
                                                    bg-slate-100
                                                    text-slate-500
                                                    px-2
                                                    py-0.5
                                                    rounded
                                                    text-[10px]
                                                    font-semibold
                                                "
                                            >
                                                Tidak Ada
                                            </span>

                                        @endif

                                    </td>


                                    <td
                                        class="
                                            p-2.5
                                            text-right
                                        "
                                    >

                                        @if($jumlah > 0)

                                            <button
                                                type="button"
                                                onclick="lihatDetailBulan(
                                                    {{ $bulan }},
                                                    '{{ $namaBulan[$bulan] }}'
                                                )"
                                                class="
                                                    inline-flex
                                                    items-center
                                                    gap-1
                                                    text-blue-600
                                                    hover:text-blue-800
                                                    font-semibold
                                                    text-[10px]
                                                    transition
                                                "
                                            >

                                                Lihat Detail

                                                <i
                                                    class="
                                                        fa-solid
                                                        fa-arrow-right
                                                    "
                                                ></i>

                                            </button>

                                        @else

                                            <span
                                                class="
                                                    text-slate-300
                                                    text-[10px]
                                                "
                                            >
                                                -
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

    </div>

</div>



{{-- =============================================================
     MODAL DETAIL REGISTER F
============================================================== --}}

<div
    id="detailModal"
    class="
        fixed
        inset-0
        bg-slate-900/60
        backdrop-blur-sm
        hidden
        items-center
        justify-center
        z-50
        p-4
    "
>

    <div
        class="
            modal-box
            bg-white
            rounded-2xl
            shadow-2xl
            w-full
            max-w-5xl
            max-h-[90vh]
            overflow-hidden
        "
    >


        {{-- HEADER MODAL --}}

        <div
            class="
                bg-slate-900
                text-white
                px-6
                py-5
                flex
                justify-between
                items-center
            "
        >

            <div
                class="
                    flex
                    items-center
                    gap-3
                "
            >

                <div
                    class="
                        w-10
                        h-10
                        rounded-lg
                        bg-blue-600
                        flex
                        items-center
                        justify-center
                    "
                >

                    <i class="fa-solid fa-file-lines"></i>

                </div>


                <div>

                    <h2
                        id="detailJudul"
                        class="
                            text-lg
                            font-bold
                        "
                    >
                        Detail Register F
                    </h2>


                    <p
                        class="
                            text-xs
                            text-slate-400
                        "
                    >
                        Rincian data pelanggaran WBP
                    </p>

                </div>

            </div>


            <button
                type="button"
                onclick="tutupDetail()"
                class="
                    w-9
                    h-9
                    rounded-lg
                    bg-slate-800
                    hover:bg-red-500
                    text-slate-300
                    hover:text-white
                    transition
                "
            >

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>



        {{-- BODY MODAL --}}

        <div
            class="
                p-6
                overflow-y-auto
                max-h-[70vh]
            "
        >

            <div
                class="
                    bg-blue-50
                    border
                    border-blue-100
                    rounded-xl
                    p-4
                    mb-5
                    flex
                    items-center
                    gap-4
                "
            >

                <div
                    class="
                        w-11
                        h-11
                        bg-blue-600
                        text-white
                        rounded-lg
                        flex
                        items-center
                        justify-center
                    "
                >

                    <i class="fa-solid fa-chart-column"></i>

                </div>


                <div>

                    <p
                        class="
                            text-xs
                            text-slate-500
                        "
                    >
                        Jumlah kejadian
                    </p>


                    <p
                        id="detailJumlah"
                        class="
                            text-xl
                            font-extrabold
                            text-slate-900
                        "
                    >
                        0 kejadian
                    </p>

                </div>

            </div>


            {{-- ISI DETAIL --}}

            <div
                id="detailIsi"
                class="space-y-4"
            ></div>

        </div>



        {{-- FOOTER --}}

        <div
            class="
                border-t
                border-slate-200
                px-6
                py-4
                flex
                justify-end
            "
        >

            <button
                type="button"
                onclick="tutupDetail()"
                class="
                    bg-slate-100
                    hover:bg-slate-200
                    text-slate-700
                    text-xs
                    font-semibold
                    px-5
                    py-2.5
                    rounded-lg
                    transition
                "
            >
                Tutup
            </button>

        </div>

    </div>

</div>



{{-- =============================================================
     JAVASCRIPT
============================================================== --}}

<script>


    /* =============================================================
       DATA DETAIL DARI CONTROLLER
    ============================================================= */

    const detailRegisterBulanan =
        @json($detailRegisterBulanan);


    console.log(
        'DETAIL REGISTER BULANAN:',
        detailRegisterBulanan
    );



    /* =============================================================
       ESCAPE HTML
    ============================================================= */

    function escapeHtml(text) {

        const div =
            document.createElement('div');

        div.textContent =
            text ?? '';

        return div.innerHTML;

    }



    /* =============================================================
       FORMAT TANGGAL
    ============================================================= */

    function formatTanggal(tanggal) {

        if (!tanggal) {

            return '-';

        }


        const stringTanggal =
            String(tanggal);


        const parts =
            stringTanggal
                .substring(0, 10)
                .split('-');


        if (parts.length !== 3) {

            return stringTanggal;

        }


        return (
            parts[2]
            +
            '/'
            +
            parts[1]
            +
            '/'
            +
            parts[0]
        );

    }



    /* =============================================================
       LIHAT DETAIL BULAN
    ============================================================= */

    function lihatDetailBulan(
        bulan,
        namaBulan
    ) {

        console.log(
            'Bulan yang diklik:',
            bulan
        );


        console.log(
            'Data bulan:',
            detailRegisterBulanan[bulan]
        );


        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA BULAN
        |--------------------------------------------------------------------------
        */

        const data =
            detailRegisterBulanan[bulan]
            ||
            detailRegisterBulanan[String(bulan)]
            ||
            [];


        /*
        |--------------------------------------------------------------------------
        | JUDUL
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('detailJudul')
            .innerText =
                'Detail Register F - '
                +
                namaBulan
                +
                ' '
                +
                {{ $hariIni->year }};


        /*
        |--------------------------------------------------------------------------
        | JUMLAH
        |--------------------------------------------------------------------------
        */

        document
            .getElementById('detailJumlah')
            .innerText =
                data.length
                +
                ' kejadian';


        /*
        |--------------------------------------------------------------------------
        | CONTAINER
        |--------------------------------------------------------------------------
        */

        const container =
            document.getElementById(
                'detailIsi'
            );


        container.innerHTML = '';


        /*
        |--------------------------------------------------------------------------
        | JIKA KOSONG
        |--------------------------------------------------------------------------
        */

        if (data.length === 0) {

            container.innerHTML = `

                <div
                    class="
                        text-center
                        py-12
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
                            mx-auto
                            mb-4
                        "
                    >

                        <i
                            class="
                                fa-solid
                                fa-folder-open
                                text-xl
                            "
                        ></i>

                    </div>


                    <p
                        class="
                            text-sm
                            font-semibold
                            text-slate-600
                        "
                    >
                        Tidak ada data Register F
                    </p>


                    <p
                        class="
                            text-xs
                            text-slate-400
                            mt-1
                        "
                    >
                        Tidak terdapat kejadian pada bulan ini.
                    </p>

                </div>

            `;

        }


        /*
        |--------------------------------------------------------------------------
        | JIKA ADA DATA
        |--------------------------------------------------------------------------
        */

        else {

            data.forEach(
                function(row, index) {


                    const tanggalKejadian =
                        formatTanggal(
                            row.tanggal_kejadian
                        );


                    const tanggalMulai =
                        formatTanggal(
                            row.tanggal_mulai_hukuman
                        );


                    const tanggalSelesai =
                        formatTanggal(
                            row.tanggal_selesai_hukuman
                        );


                    const tanggalRegister =
                        formatTanggal(
                            row.tanggal_selesai_register_f
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | STATUS
                    |--------------------------------------------------------------------------
                    */

                    let statusHtml = '';


                    if (
                        row.sumber === 'History'
                    ) {

                        statusHtml = `

                            <span
                                class="
                                    bg-emerald-100
                                    text-emerald-700
                                    px-2.5
                                    py-1
                                    rounded
                                    text-[10px]
                                    font-semibold
                                "
                            >

                                <i
                                    class="
                                        fa-solid
                                        fa-check
                                        mr-1
                                    "
                                ></i>

                                Selesai

                            </span>

                        `;

                    }

                    else {

                        statusHtml = `

                            <span
                                class="
                                    bg-amber-100
                                    text-amber-700
                                    px-2.5
                                    py-1
                                    rounded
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

                        `;

                    }



                    /*
                    |--------------------------------------------------------------------------
                    | CARD DATA
                    |--------------------------------------------------------------------------
                    */

                    container.innerHTML += `

                        <div
                            class="
                                border
                                border-slate-200
                                rounded-xl
                                overflow-hidden
                                bg-white
                            "
                        >


                            {{-- HEADER CARD --}}

                            <div
                                class="
                                    bg-slate-50
                                    border-b
                                    border-slate-200
                                    px-5
                                    py-4
                                    flex
                                    justify-between
                                    items-center
                                    gap-4
                                "
                            >

                                <div
                                    class="
                                        flex
                                        items-center
                                        gap-3
                                    "
                                >

                                    <div
                                        class="
                                            w-9
                                            h-9
                                            bg-blue-600
                                            text-white
                                            rounded-lg
                                            flex
                                            items-center
                                            justify-center
                                            text-sm
                                            font-bold
                                            flex-shrink-0
                                        "
                                    >
                                        ${index + 1}
                                    </div>


                                    <div>

                                        <p
                                            class="
                                                text-sm
                                                font-bold
                                                text-slate-900
                                            "
                                        >
                                            ${escapeHtml(
                                                row.nama_wbp || '-'
                                            )}
                                        </p>


                                        <p
                                            class="
                                                text-[10px]
                                                text-slate-400
                                            "
                                        >
                                            WBP
                                        </p>

                                    </div>

                                </div>


                                ${statusHtml}

                            </div>



                            {{-- BODY CARD --}}

                            <div class="p-5">

                                <div
                                    class="
                                        grid
                                        grid-cols-1
                                        md:grid-cols-2
                                        gap-5
                                    "
                                >


                                    {{-- TANGGAL KEJADIAN --}}

                                    <div>

                                        <p
                                            class="
                                                text-[10px]
                                                uppercase
                                                font-bold
                                                tracking-wide
                                                text-slate-400
                                                mb-1
                                            "
                                        >
                                            Tanggal Kejadian
                                        </p>


                                        <p
                                            class="
                                                text-xs
                                                font-semibold
                                                text-slate-700
                                            "
                                        >

                                            <i
                                                class="
                                                    fa-regular
                                                    fa-calendar
                                                    text-blue-600
                                                    mr-1
                                                "
                                            ></i>

                                            ${tanggalKejadian}

                                        </p>

                                    </div>



                                    {{-- STATUS DATA --}}

                                    <div>

                                        <p
                                            class="
                                                text-[10px]
                                                uppercase
                                                font-bold
                                                tracking-wide
                                                text-slate-400
                                                mb-1
                                            "
                                        >
                                            Status Data
                                        </p>


                                        <p
                                            class="
                                                text-xs
                                                font-semibold
                                                text-slate-700
                                            "
                                        >

                                            ${escapeHtml(
                                                row.sumber || '-'
                                            )}

                                        </p>

                                    </div>



                                    {{-- MULAI HUKUMAN --}}

                                    <div>

                                        <p
                                            class="
                                                text-[10px]
                                                uppercase
                                                font-bold
                                                tracking-wide
                                                text-slate-400
                                                mb-1
                                            "
                                        >
                                            Mulai Hukuman
                                        </p>


                                        <p
                                            class="
                                                text-xs
                                                text-slate-700
                                            "
                                        >

                                            ${tanggalMulai}

                                        </p>

                                    </div>



                                    {{-- SELESAI HUKUMAN --}}

                                    <div>

                                        <p
                                            class="
                                                text-[10px]
                                                uppercase
                                                font-bold
                                                tracking-wide
                                                text-slate-400
                                                mb-1
                                            "
                                        >
                                            Selesai Hukuman
                                        </p>


                                        <p
                                            class="
                                                text-xs
                                                text-slate-700
                                            "
                                        >

                                            ${tanggalSelesai}

                                        </p>

                                    </div>



                                    {{-- SELESAI REGISTER --}}

                                    <div>

                                        <p
                                            class="
                                                text-[10px]
                                                uppercase
                                                font-bold
                                                tracking-wide
                                                text-slate-400
                                                mb-1
                                            "
                                        >
                                            Selesai Register F
                                        </p>


                                        <p
                                            class="
                                                text-xs
                                                text-slate-700
                                            "
                                        >

                                            ${tanggalRegister}

                                        </p>

                                    </div>



                                    {{-- HUKUMAN TATA TERTIB --}}

                                    <div
                                        class="
                                            md:col-span-2
                                        "
                                    >

                                        <p
                                            class="
                                                text-[10px]
                                                uppercase
                                                font-bold
                                                tracking-wide
                                                text-slate-400
                                                mb-1
                                            "
                                        >
                                            Hukuman Tata Tertib
                                        </p>


                                        <div
                                            class="
                                                bg-slate-50
                                                border
                                                border-slate-100
                                                rounded-lg
                                                p-3
                                                text-xs
                                                text-slate-600
                                                detail-text
                                            "
                                        >

                                            ${escapeHtml(
                                                row.hukuman_tata_tertib || '-'
                                            )}

                                        </div>

                                    </div>



                                    {{-- KRONOLOGI --}}

                                    <div
                                        class="
                                            md:col-span-2
                                        "
                                    >

                                        <p
                                            class="
                                                text-[10px]
                                                uppercase
                                                font-bold
                                                tracking-wide
                                                text-slate-400
                                                mb-1
                                            "
                                        >
                                            Kronologi Kejadian
                                        </p>


                                        <div
                                            class="
                                                bg-slate-50
                                                border
                                                border-slate-100
                                                rounded-lg
                                                p-3
                                                text-xs
                                                text-slate-600
                                                detail-text
                                            "
                                        >

                                            ${escapeHtml(
                                                row.kronologi || '-'
                                            )}

                                        </div>

                                    </div>



                                    {{-- KETERANGAN --}}

                                    <div
                                        class="
                                            md:col-span-2
                                        "
                                    >

                                        <p
                                            class="
                                                text-[10px]
                                                uppercase
                                                font-bold
                                                tracking-wide
                                                text-slate-400
                                                mb-1
                                            "
                                        >
                                            Keterangan
                                        </p>


                                        <div
                                            class="
                                                bg-white
                                                border
                                                border-slate-100
                                                rounded-lg
                                                p-3
                                                text-xs
                                                text-slate-600
                                                detail-text
                                            "
                                        >

                                            ${escapeHtml(
                                                row.keterangan || '-'
                                            )}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    `;

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | BUKA MODAL
        |--------------------------------------------------------------------------
        */

        const modal =
            document.getElementById(
                'detailModal'
            );


        modal.classList.remove(
            'hidden'
        );


        modal.classList.add(
            'flex'
        );

    }



    /* =============================================================
       TUTUP MODAL
    ============================================================= */

    function tutupDetail() {

        const modal =
            document.getElementById(
                'detailModal'
            );


        modal.classList.add(
            'hidden'
        );


        modal.classList.remove(
            'flex'
        );

    }



    /* =============================================================
       KLIK LUAR MODAL
    ============================================================= */

    document
        .getElementById('detailModal')
        .addEventListener(
            'click',
            function(event) {

                if (
                    event.target === this
                ) {

                    tutupDetail();

                }

            }
        );



    /* =============================================================
       ESC
    ============================================================= */

    document.addEventListener(
        'keydown',
        function(event) {

            if (
                event.key === 'Escape'
            ) {

                tutupDetail();

            }

        }
    );



    /* =============================================================
       DATA CHART
    ============================================================= */

    const chartLabels =
        @json(array_values($namaBulan));


    const chartData =
        @json(array_values($rekapRegister));



    /* =============================================================
       BAR CHART
    ============================================================= */

    const canvasBar =
        document.getElementById(
            'barChart'
        );


    if (canvasBar) {

        const ctxBar =
            canvasBar.getContext(
                '2d'
            );


        new Chart(
            ctxBar,
            {

                type: 'bar',


                data: {

                    labels:
                        chartLabels.map(
                            function(label) {

                                return label.substring(
                                    0,
                                    3
                                );

                            }
                        ),


                    datasets: [

                        {

                            label:
                                'Kejadian',

                            data:
                                chartData,

                            backgroundColor:
                                '#2563EB',

                            borderRadius:
                                6,

                            barThickness:
                                16

                        }

                    ]

                },


                options: {

                    responsive:
                        true,

                    maintainAspectRatio:
                        false,


                    plugins: {

                        legend: {

                            display:
                                false

                        }

                    },


                    scales: {

                        y: {

                            beginAtZero:
                                true,

                            ticks: {

                                precision:
                                    0

                            },

                            grid: {

                                color:
                                    '#F1F5F9'

                            }

                        },


                        x: {

                            grid: {

                                display:
                                    false

                            }

                        }

                    }

                }

            }
        );

    }



    /* =============================================================
       DOUGHNUT CHART
    ============================================================= */

    const canvasDoughnut =
        document.getElementById(
            'doughnutChart'
        );


    if (canvasDoughnut) {

        const ctxDoughnut =
            canvasDoughnut.getContext(
                '2d'
            );


        new Chart(
            ctxDoughnut,
            {

                type:
                    'doughnut',


                data: {

                    labels: [

                        'Sedang Berjalan',

                        'Selesai'

                    ],


                    datasets: [

                        {

                            data: [

                                {{ $jumlahMapenalinkBelumSelesai }},

                                {{ $jumlahMapenalinkSelesai }}

                            ],


                            backgroundColor: [

                                '#F59E0B',

                                '#10B981'

                            ],


                            borderWidth:
                                0

                        }

                    ]

                },


                options: {

                    responsive:
                        true,

                    maintainAspectRatio:
                        false,


                    plugins: {

                        legend: {

                            position:
                                'bottom',

                            labels: {

                                boxWidth:
                                    12,

                                font: {

                                    size:
                                        11

                                }

                            }

                        }

                    },


                    cutout:
                        '70%'

                }

            }

        );

    }

</script>


</body>

</html>