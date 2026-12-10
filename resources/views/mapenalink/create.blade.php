<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Tambah Mapenaling - SIKAM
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
           DATE INPUT
        ========================================================== */

        input[type="date"]::-webkit-calendar-picker-indicator {

            cursor: pointer;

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
         SAMA DENGAN DASHBOARD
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

            <nav
                class="space-y-1"
            >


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

            {{-- JUDUL --}}

            <div>

                <h1
                    class="
                        text-xl
                        font-bold
                        text-white
                    "
                >
                    Tambah Mapenaling
                </h1>


                <p
                    class="
                        text-xs
                        text-slate-400
                        mt-1
                    "
                >
                    Tambahkan data WBP ke dalam Mapenaling
                </p>

            </div>


            {{-- =================================================
                 TANGGAL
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
                 JUDUL HALAMAN
            ================================================== --}}

            <div>

                <h2
                    class="
                        text-lg
                        font-bold
                        text-slate-900
                    "
                >
                    Input Data Mapenaling
                </h2>


                <p
                    class="
                        text-xs
                        text-slate-500
                        mt-1
                    "
                >
                    Masukkan data WBP dengan lengkap dan benar.
                </p>

            </div>


            {{-- =================================================
                 PESAN ERROR VALIDASI
            ================================================== --}}

            @if ($errors->any())

                <div
                    class="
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
                        max-w-4xl
                    "
                >

                    <i
                        class="
                            fa-solid
                            fa-circle-exclamation
                            mt-0.5
                        "
                    ></i>


                    <div>

                        <p
                            class="
                                font-semibold
                                mb-1
                            "
                        >
                            Data belum dapat disimpan.
                        </p>


                        <ul
                            class="
                                list-disc
                                list-inside
                                space-y-1
                            "
                        >

                            @foreach ($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                </div>

            @endif


            {{-- =================================================
                 PESAN SUCCESS
            ================================================== --}}

            @if (session('success'))

                <div
                    class="
                        bg-emerald-50
                        border
                        border-emerald-200
                        text-emerald-700
                        px-4
                        py-3
                        rounded-lg
                        text-xs
                        flex
                        items-center
                        gap-2
                        max-w-4xl
                    "
                >

                    <i
                        class="
                            fa-solid
                            fa-circle-check
                        "
                    ></i>

                    <span>
                        {{ session('success') }}
                    </span>

                </div>

            @endif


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
                    max-w-4xl
                "
            >


                {{-- =================================================
                     HEADER CARD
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
                                    fa-user-plus
                                "
                            ></i>

                        </div>


                        <div>

                            <h3
                                class="
                                    font-bold
                                    text-slate-900
                                    text-base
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
                                Lengkapi informasi berikut.
                            </p>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     FORM
                ================================================== --}}

                <form
                    method="POST"
                    action="{{ route('mapenalink.store') }}"
                    class="p-6"
                >

                    @csrf


                    {{-- =================================================
                         NAMA WBP
                    ================================================== --}}

                    <div
                        class="mb-5"
                    >

                        <label
                            for="nama_wbp"
                            class="
                                block
                                text-xs
                                font-semibold
                                text-slate-700
                                mb-2
                            "
                        >

                            Nama WBP

                            <span
                                class="text-red-500"
                            >
                                *
                            </span>

                        </label>


                        <div
                            class="relative"
                        >

                            <div
                                class="
                                    absolute
                                    inset-y-0
                                    left-0
                                    pl-3
                                    flex
                                    items-center
                                    pointer-events-none
                                "
                            >

                                <i
                                    class="
                                        fa-solid
                                        fa-user
                                        text-slate-400
                                        text-xs
                                    "
                                ></i>

                            </div>


                            <input
                                type="text"
                                name="nama_wbp"
                                id="nama_wbp"
                                value="{{ old('nama_wbp') }}"
                                placeholder="Masukkan nama WBP"
                                required
                                autocomplete="off"
                                class="
                                    w-full
                                    bg-slate-50
                                    border
                                    border-slate-200
                                    text-xs
                                    text-slate-700
                                    rounded-lg
                                    pl-9
                                    pr-4
                                    py-3
                                    focus:outline-none
                                    focus:ring-2
                                    focus:ring-blue-500
                                    focus:border-blue-500
                                "
                            >

                        </div>

                    </div>


                    {{-- =================================================
                         TANGGAL MASUK
                    ================================================== --}}

                    <div
                        class="mb-5"
                    >

                        <label
                            for="tanggalMasuk"
                            class="
                                block
                                text-xs
                                font-semibold
                                text-slate-700
                                mb-2
                            "
                        >

                            Tanggal Masuk

                            <span
                                class="text-red-500"
                            >
                                *
                            </span>

                        </label>


                        <div
                            class="relative"
                        >

                            <div
                                class="
                                    absolute
                                    inset-y-0
                                    left-0
                                    pl-3
                                    flex
                                    items-center
                                    pointer-events-none
                                "
                            >

                                <i
                                    class="
                                        fa-regular
                                        fa-calendar
                                        text-slate-400
                                        text-xs
                                    "
                                ></i>

                            </div>


                            <input
                                type="date"
                                name="tanggal_masuk"
                                id="tanggalMasuk"
                                value="{{ old('tanggal_masuk') }}"
                                required
                                class="
                                    w-full
                                    bg-slate-50
                                    border
                                    border-slate-200
                                    text-xs
                                    text-slate-700
                                    rounded-lg
                                    pl-9
                                    pr-4
                                    py-3
                                    focus:outline-none
                                    focus:ring-2
                                    focus:ring-blue-500
                                    focus:border-blue-500
                                "
                            >

                        </div>

                    </div>


                    {{-- =================================================
                         TANGGAL SELESAI
                    ================================================== --}}

                    <div
                        class="mb-5"
                    >

                        <label
                            for="tanggalSelesai"
                            class="
                                block
                                text-xs
                                font-semibold
                                text-slate-700
                                mb-2
                            "
                        >
                            Tanggal Selesai
                        </label>


                        <div
                            class="relative"
                        >

                            <div
                                class="
                                    absolute
                                    inset-y-0
                                    left-0
                                    pl-3
                                    flex
                                    items-center
                                    pointer-events-none
                                "
                            >

                                <i
                                    class="
                                        fa-regular
                                        fa-calendar-check
                                        text-slate-400
                                        text-xs
                                    "
                                ></i>

                            </div>


                            <input
                                type="date"
                                id="tanggalSelesai"
                                readonly
                                class="
                                    w-full
                                    bg-slate-100
                                    border
                                    border-slate-200
                                    text-xs
                                    text-slate-500
                                    rounded-lg
                                    pl-9
                                    pr-4
                                    py-3
                                    cursor-not-allowed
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

                            Otomatis dihitung 7 hari setelah tanggal masuk.

                        </p>

                    </div>


                    {{-- =================================================
                         ASAL
                    ================================================== --}}

                    <div
                        class="mb-6"
                    >

                        <label
                            for="asal"
                            class="
                                block
                                text-xs
                                font-semibold
                                text-slate-700
                                mb-2
                            "
                        >

                            Dari

                            <span
                                class="text-red-500"
                            >
                                *
                            </span>

                        </label>


                        <div
                            class="relative"
                        >

                            <div
                                class="
                                    absolute
                                    inset-y-0
                                    left-0
                                    pl-3
                                    flex
                                    items-center
                                    pointer-events-none
                                "
                            >

                                <i
                                    class="
                                        fa-solid
                                        fa-building
                                        text-slate-400
                                        text-xs
                                    "
                                ></i>

                            </div>


                            <input
                                type="text"
                                name="asal"
                                id="asal"
                                value="{{ old('asal') }}"
                                placeholder="Contoh: Rutan Porong"
                                required
                                autocomplete="off"
                                class="
                                    w-full
                                    bg-slate-50
                                    border
                                    border-slate-200
                                    text-xs
                                    text-slate-700
                                    rounded-lg
                                    pl-9
                                    pr-4
                                    py-3
                                    focus:outline-none
                                    focus:ring-2
                                    focus:ring-blue-500
                                    focus:border-blue-500
                                "
                            >

                        </div>

                    </div>


                    {{-- =================================================
                         BUTTON
                    ================================================== --}}

                    <div
                        class="
                            flex
                            items-center
                            justify-between
                            pt-5
                            border-t
                            border-slate-100
                        "
                    >


                        {{-- KEMBALI --}}

                        <a
                            href="{{ route('mapenalink.index') }}"
                            class="
                                text-slate-500
                                hover:text-slate-700
                                text-xs
                                font-semibold
                                flex
                                items-center
                                gap-2
                                transition
                            "
                        >

                            <i
                                class="
                                    fa-solid
                                    fa-arrow-left
                                "
                            ></i>

                            Kembali

                        </a>


                        {{-- ACTION --}}

                        <div
                            class="
                                flex
                                items-center
                                gap-3
                            "
                        >

                            {{-- BATAL --}}

                            <a
                                href="{{ route('mapenalink.index') }}"
                                class="
                                    bg-slate-100
                                    hover:bg-slate-200
                                    text-slate-600
                                    text-xs
                                    font-semibold
                                    px-4
                                    py-2.5
                                    rounded-lg
                                    transition
                                "
                            >
                                Batal
                            </a>


                            {{-- SIMPAN --}}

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

                                Simpan Data

                            </button>

                        </div>

                    </div>

                </form>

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
                    max-w-4xl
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

                            MAPENALINK digunakan untuk mencatat
                            data WBP yang sedang menjalani proses
                            masa pengenalan lingkungan. Tanggal
                            selesai akan dihitung otomatis 7 hari
                            setelah tanggal masuk.

                        </p>

                    </div>

                </div>

            </div>


        </main>

    </div>

</div>


{{-- =============================================================
     JAVASCRIPT
     HITUNG TANGGAL SELESAI OTOMATIS +7 HARI
============================================================== --}}

<script>

const tanggalMasuk =
    document.getElementById('tanggalMasuk');

const tanggalSelesai =
    document.getElementById('tanggalSelesai');


if (tanggalMasuk && tanggalSelesai) {

    tanggalMasuk.addEventListener(
        'change',
        function () {

            if (!this.value) {

                tanggalSelesai.value = '';

                return;

            }


            const tanggal =
                new Date(
                    this.value + 'T00:00:00'
                );


            tanggal.setDate(
                tanggal.getDate() + 7
            );


            const tahun =
                tanggal.getFullYear();


            const bulan =
                String(
                    tanggal.getMonth() + 1
                ).padStart(2, '0');


            const hari =
                String(
                    tanggal.getDate()
                ).padStart(2, '0');


            tanggalSelesai.value =
                `${tahun}-${bulan}-${hari}`;

        }
    );


    {{-- =========================================================
         JIKA OLD INPUT MASIH ADA
         HITUNG KEMBALI TANGGAL SELESAI
    ========================================================== --}}

    if (tanggalMasuk.value) {

        tanggalMasuk.dispatchEvent(
            new Event('change')
        );

    }

}

</script>


</body>

</html>