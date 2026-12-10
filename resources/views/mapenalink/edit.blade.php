<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Edit Mapenaling - SIKAM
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

        body {
            min-height: 100vh;
        }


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
           LOGO DASHBOARD
           UKURAN LAYAR KECIL
           SAMA PERSIS DENGAN DASHBOARD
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

                    {{-- ICON / LOGO DI KIRI --}}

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


                    {{-- TULISAN DI SEBELAH KANAN LOGO --}}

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


            {{-- =================================================
                 JUDUL HEADER
            ================================================== --}}

            <div>

                <h1
                    class="
                        text-xl
                        font-bold
                        text-white
                    "
                >
                    Edit Mapenaling
                </h1>


                <p
                    class="
                        text-xs
                        text-slate-400
                    "
                >
                    Perbarui data WBP Mapenaling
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
                 PAGE HEADER
            ================================================== --}}

            <div
                class="
                    flex
                    items-center
                    justify-between
                "
            >

                <div>

                    <h2
                        class="
                            text-lg
                            font-bold
                            text-slate-900
                        "
                    >
                        Form Edit Mapenaling
                    </h2>


                    <p
                        class="
                            text-xs
                            text-slate-500
                            mt-1
                        "
                    >
                        Silakan perbarui informasi WBP di bawah ini.
                    </p>

                </div>


                {{-- KEMBALI --}}

                <a
                    href="{{ route('mapenalink.index') }}"
                    class="
                        bg-white
                        border
                        border-slate-200
                        hover:bg-slate-50
                        text-slate-600
                        text-xs
                        font-semibold
                        px-4
                        py-2.5
                        rounded-lg
                        flex
                        items-center
                        gap-2
                        transition
                        shadow-sm
                    "
                >

                    <i
                        class="fa-solid fa-arrow-left"
                    ></i>

                    Kembali

                </a>

            </div>



            {{-- =================================================
                 FORM CARD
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


                {{-- =================================================
                     FORM HEADER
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
                            items-center
                            gap-3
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
                            "
                        >

                            <i
                                class="
                                    fa-solid
                                    fa-user-pen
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
                                Data WBP
                            </h3>


                            <p
                                class="
                                    text-xs
                                    text-slate-500
                                    mt-1
                                "
                            >
                                Edit informasi Mapenaling
                            </p>

                        </div>

                    </div>

                </div>



                {{-- =================================================
                     FORM BODY
                ================================================== --}}

                <div class="p-6">


                    {{-- =================================================
                         ERROR VALIDASI
                    ================================================== --}}

                    @if($errors->any())

                        <div
                            class="
                                mb-6
                                bg-red-50
                                border
                                border-red-200
                                text-red-700
                                px-4
                                py-3
                                rounded-lg
                                text-xs
                                flex
                                items-start
                                gap-3
                            "
                        >

                            <i
                                class="
                                    fa-solid
                                    fa-circle-exclamation
                                    mt-0.5
                                "
                            ></i>


                            <ul class="space-y-1">

                                @foreach($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    @endif



                    {{-- =================================================
                         PESAN ERROR SESSION
                    ================================================== --}}

                    @if(session('error'))

                        <div
                            class="
                                mb-6
                                bg-red-50
                                border
                                border-red-200
                                text-red-700
                                px-4
                                py-3
                                rounded-lg
                                text-xs
                                flex
                                items-center
                                gap-3
                            "
                        >

                            <i
                                class="
                                    fa-solid
                                    fa-circle-exclamation
                                "
                            ></i>


                            <span>
                                {{ session('error') }}
                            </span>

                        </div>

                    @endif



                    {{-- =================================================
                         FORM
                    ================================================== --}}

                    <form
                        action="{{ route('mapenalink.update', $mapenalink->id) }}"
                        method="POST"
                        class="space-y-6"
                    >

                        @csrf

                        @method('PUT')



                        {{-- =================================================
                             NAMA WBP
                        ================================================== --}}

                        <div>

                            <label
                                for="nama_wbp"
                                class="
                                    block
                                    text-xs
                                    font-bold
                                    text-slate-700
                                    mb-2
                                "
                            >

                                Nama WBP

                                <span class="text-red-500">
                                    *
                                </span>

                            </label>


                            <div class="relative">

                                <div
                                    class="
                                        absolute
                                        left-3
                                        top-1/2
                                        -translate-y-1/2
                                        text-slate-400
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


                                <input
                                    type="text"
                                    id="nama_wbp"
                                    name="nama_wbp"
                                    value="{{ old('nama_wbp', $mapenalink->nama_wbp) }}"
                                    required
                                    autocomplete="off"
                                    class="
                                        w-full
                                        bg-slate-50
                                        border
                                        border-slate-200
                                        text-sm
                                        text-slate-700
                                        rounded-lg
                                        pl-9
                                        pr-4
                                        py-3
                                        focus:outline-none
                                        focus:ring-2
                                        focus:ring-blue-500
                                        focus:border-blue-500
                                        transition
                                    "
                                >

                            </div>

                        </div>



                        {{-- =================================================
                             TANGGAL MASUK
                        ================================================== --}}

                        <div>

                            <label
                                for="tanggal_masuk"
                                class="
                                    block
                                    text-xs
                                    font-bold
                                    text-slate-700
                                    mb-2
                                "
                            >

                                Tanggal Masuk

                                <span class="text-red-500">
                                    *
                                </span>

                            </label>


                            <div class="relative">

                                <div
                                    class="
                                        absolute
                                        left-3
                                        top-1/2
                                        -translate-y-1/2
                                        text-slate-400
                                        pointer-events-none
                                    "
                                >

                                    <i
                                        class="
                                            fa-regular
                                            fa-calendar
                                            text-xs
                                        "
                                    ></i>

                                </div>


                                <input
                                    type="date"
                                    id="tanggal_masuk"
                                    name="tanggal_masuk"
                                    value="{{ old(
                                        'tanggal_masuk',
                                        \Carbon\Carbon::parse($mapenalink->tanggal_masuk)->format('Y-m-d')
                                    ) }}"
                                    required
                                    class="
                                        w-full
                                        bg-slate-50
                                        border
                                        border-slate-200
                                        text-sm
                                        text-slate-700
                                        rounded-lg
                                        pl-9
                                        pr-4
                                        py-3
                                        focus:outline-none
                                        focus:ring-2
                                        focus:ring-blue-500
                                        focus:border-blue-500
                                        transition
                                    "
                                >

                            </div>


                            <p
                                class="
                                    text-[10px]
                                    text-slate-400
                                    mt-2
                                "
                            >

                                <i
                                    class="
                                        fa-solid
                                        fa-circle-info
                                        mr-1
                                    "
                                ></i>

                                Tanggal selesai akan dihitung otomatis
                                7 hari setelah tanggal masuk.

                            </p>

                        </div>



                        {{-- =================================================
                             TANGGAL SELESAI
                        ================================================== --}}

                        <div>

                            <label
                                class="
                                    block
                                    text-xs
                                    font-bold
                                    text-slate-700
                                    mb-2
                                "
                            >
                                Tanggal Selesai
                            </label>


                            <div
                                class="
                                    bg-blue-50
                                    border
                                    border-blue-100
                                    rounded-lg
                                    px-4
                                    py-3
                                    flex
                                    items-center
                                    gap-3
                                "
                            >

                                <div
                                    class="
                                        w-8
                                        h-8
                                        bg-blue-600
                                        text-white
                                        rounded-lg
                                        flex
                                        items-center
                                        justify-center
                                    "
                                >

                                    <i
                                        class="
                                            fa-solid
                                            fa-calendar-check
                                            text-xs
                                        "
                                    ></i>

                                </div>


                                <div>

                                    <p
                                        id="tanggalSelesaiPreview"
                                        class="
                                            text-sm
                                            font-bold
                                            text-blue-700
                                        "
                                    >
                                        -
                                    </p>


                                    <p
                                        class="
                                            text-[10px]
                                            text-blue-500
                                        "
                                    >
                                        Otomatis 7 hari setelah tanggal masuk
                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- =================================================
                             DARI / ASAL
                        ================================================== --}}

                        <div>

                            <label
                                for="asal"
                                class="
                                    block
                                    text-xs
                                    font-bold
                                    text-slate-700
                                    mb-2
                                "
                            >

                                Dari

                                <span class="text-red-500">
                                    *
                                </span>

                            </label>


                            <div class="relative">

                                <div
                                    class="
                                        absolute
                                        left-3
                                        top-1/2
                                        -translate-y-1/2
                                        text-slate-400
                                    "
                                >

                                    <i
                                        class="
                                            fa-solid
                                            fa-location-dot
                                            text-xs
                                        "
                                    ></i>

                                </div>


                                <input
                                    type="text"
                                    id="asal"
                                    name="asal"
                                    value="{{ old('asal', $mapenalink->asal) }}"
                                    required
                                    autocomplete="off"
                                    class="
                                        w-full
                                        bg-slate-50
                                        border
                                        border-slate-200
                                        text-sm
                                        text-slate-700
                                        rounded-lg
                                        pl-9
                                        pr-4
                                        py-3
                                        focus:outline-none
                                        focus:ring-2
                                        focus:ring-blue-500
                                        focus:border-blue-500
                                        transition
                                    "
                                >

                            </div>

                        </div>



                        {{-- =================================================
                             GARIS
                        ================================================== --}}

                        <div
                            class="
                                border-t
                                border-slate-100
                                pt-6
                            "
                        >


                            {{-- =================================================
                                 BUTTON
                            ================================================== --}}

                            <div
                                class="
                                    flex
                                    flex-col-reverse
                                    sm:flex-row
                                    sm:justify-end
                                    gap-3
                                "
                            >


                                {{-- BATAL --}}

                                <a
                                    href="{{ route('mapenalink.index') }}"
                                    class="
                                        bg-white
                                        border
                                        border-slate-200
                                        hover:bg-slate-50
                                        text-slate-600
                                        text-xs
                                        font-semibold
                                        px-5
                                        py-2.5
                                        rounded-lg
                                        flex
                                        items-center
                                        justify-center
                                        gap-2
                                        transition
                                    "
                                >

                                    <i
                                        class="
                                            fa-solid
                                            fa-xmark
                                        "
                                    ></i>

                                    Batal

                                </a>


                                {{-- UPDATE --}}

                                <button
                                    type="submit"
                                    class="
                                        bg-blue-600
                                        hover:bg-blue-700
                                        text-white
                                        text-xs
                                        font-semibold
                                        px-5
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
                                            fa-floppy-disk
                                        "
                                    ></i>

                                    Update Data

                                </button>

                            </div>

                        </div>


                    </form>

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

                            Perubahan tanggal masuk akan otomatis
                            menghitung ulang tanggal selesai
                            Mapenaling menjadi 7 hari setelah
                            tanggal masuk.

                        </p>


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
                                        fa-calendar-check
                                        mr-1
                                    "
                                ></i>

                                Selesai otomatis +7 hari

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

                                Data tersimpan otomatis

                            </span>

                        </div>

                    </div>

                </div>

            </div>


        </main>

    </div>

</div>



{{-- =============================================================
     JAVASCRIPT
     PREVIEW TANGGAL SELESAI +7 HARI
============================================================== --}}

<script>

function hitungTanggalSelesai() {

    const tanggalMasuk =
        document.getElementById(
            'tanggal_masuk'
        );


    const preview =
        document.getElementById(
            'tanggalSelesaiPreview'
        );


    if (!tanggalMasuk || !preview) {

        return;

    }


    if (!tanggalMasuk.value) {

        preview.textContent = '-';

        return;

    }


    const tanggal =
        new Date(
            tanggalMasuk.value + 'T00:00:00'
        );


    tanggal.setDate(
        tanggal.getDate() + 7
    );


    const hari =
        String(
            tanggal.getDate()
        ).padStart(2, '0');


    const bulan =
        String(
            tanggal.getMonth() + 1
        ).padStart(2, '0');


    const tahun =
        tanggal.getFullYear();


    preview.textContent =
        hari + '/' + bulan + '/' + tahun;

}



/* =========================================================
   TAMPILKAN SAAT HALAMAN DIBUKA
========================================================= */

hitungTanggalSelesai();



/* =========================================================
   UPDATE SAAT TANGGAL DIUBAH
========================================================= */

const tanggalMasuk =
    document.getElementById(
        'tanggal_masuk'
    );


if (tanggalMasuk) {

    tanggalMasuk.addEventListener(
        'change',
        hitungTanggalSelesai
    );

}

</script>


</body>

</html>