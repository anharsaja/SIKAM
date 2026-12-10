<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Edit Register F - SIKAM
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <style>

        textarea {
            resize: vertical;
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

        @media (max-width: 768px) {

            .logo-dashboard {

                width: 60px;
                height: 60px;
                min-width: 60px;
                font-size: 1.5rem;

            }

        }

        .hukuman-preview {

            white-space: pre-line;
            line-height: 1.7;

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


        {{-- FOOTER --}}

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
                    Edit Register F
                </h1>


                <p
                    class="
                        text-sm
                        text-slate-400
                        mt-0.5
                    "
                >
                    Mengubah data pelanggaran dan hukuman tata tertib WBP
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


            <div
                class="
                    bg-white
                    rounded-xl
                    shadow-sm
                    border
                    border-slate-200
                    overflow-hidden
                    max-w-5xl
                    mx-auto
                    w-full
                "
            >


                {{-- FORM HEADER --}}

                <div
                    class="
                        bg-slate-900
                        text-white
                        px-6
                        py-5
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
                                bg-blue-600
                                rounded-lg
                                flex
                                items-center
                                justify-center
                            "
                        >

                            <i class="fa-solid fa-pen-to-square"></i>

                        </div>


                        <div>

                            <h2
                                class="
                                    font-bold
                                    text-lg
                                "
                            >
                                Edit Data Register F
                            </h2>


                            <p
                                class="
                                    text-xs
                                    text-slate-400
                                    mt-1
                                "
                            >
                                Perbarui informasi Register F WBP
                            </p>

                        </div>

                    </div>

                </div>



                {{-- FORM BODY --}}

                <div
                    class="
                        p-6
                        md:p-8
                    "
                >


                    {{-- ERROR --}}

                    @if ($errors->any())

                        <div
                            class="
                                bg-red-50
                                border
                                border-red-200
                                text-red-700
                                rounded-lg
                                p-4
                                mb-6
                            "
                        >

                            <p
                                class="
                                    text-xs
                                    font-bold
                                    mb-2
                                "
                            >
                                Data belum dapat disimpan
                            </p>


                            <ul
                                class="
                                    list-disc
                                    list-inside
                                    text-xs
                                "
                            >

                                @foreach ($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    @endif



                    <form
                        method="POST"
                        action="{{ route('register-f.update', $registerF->id) }}"
                        id="registerForm"
                    >

                        @csrf

                        @method('PUT')



                        {{-- =================================================
                             DATA WBP
                        ================================================== --}}

                        <div
                            class="
                                flex
                                items-center
                                gap-3
                                border-b
                                border-slate-200
                                pb-3
                                mb-6
                            "
                        >

                            <div
                                class="
                                    w-9
                                    h-9
                                    bg-blue-50
                                    text-blue-600
                                    rounded-lg
                                    flex
                                    items-center
                                    justify-center
                                "
                            >

                                <i class="fa-solid fa-user"></i>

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


                                <span
                                    class="
                                        text-[10px]
                                        text-slate-400
                                    "
                                >
                                    Informasi dasar WBP
                                </span>

                            </div>

                        </div>



                        {{-- NAMA WBP --}}

                        <div class="mb-6">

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

                                <span class="text-red-500">*</span>

                            </label>


                            <div class="relative">

                                <i
                                    class="
                                        fa-solid
                                        fa-user
                                        absolute
                                        left-3
                                        top-1/2
                                        -translate-y-1/2
                                        text-slate-400
                                        text-xs
                                    "
                                ></i>


                                <input
                                    type="text"
                                    id="nama_wbp"
                                    name="nama_wbp"
                                    value="{{ old('nama_wbp', $registerF->nama_wbp) }}"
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
                                    "
                                >

                            </div>

                        </div>



                        {{-- =================================================
                             DATA KEJADIAN
                        ================================================== --}}

                        <div
                            class="
                                flex
                                items-center
                                gap-3
                                border-b
                                border-slate-200
                                pb-3
                                mb-6
                            "
                        >

                            <div
                                class="
                                    w-9
                                    h-9
                                    bg-blue-50
                                    text-blue-600
                                    rounded-lg
                                    flex
                                    items-center
                                    justify-center
                                "
                            >

                                <i class="fa-solid fa-file-lines"></i>

                            </div>


                            <div>

                                <h3
                                    class="
                                        font-bold
                                        text-slate-900
                                        text-sm
                                    "
                                >
                                    Data Kejadian
                                </h3>


                                <span
                                    class="
                                        text-[10px]
                                        text-slate-400
                                    "
                                >
                                    Informasi mengenai pelanggaran
                                </span>

                            </div>

                        </div>



                        {{-- KRONOLOGI --}}

                        <div class="mb-6">

                            <label
                                for="kronologi"
                                class="
                                    block
                                    text-xs
                                    font-bold
                                    text-slate-700
                                    mb-2
                                "
                            >
                                Kronologi Kejadian
                            </label>


                            <textarea
                                id="kronologi"
                                name="kronologi"

                                class="
                                    w-full
                                    bg-slate-50
                                    border
                                    border-slate-200
                                    text-xs
                                    text-slate-700
                                    rounded-lg
                                    px-4
                                    py-3
                                    min-h-[120px]
                                    leading-relaxed
                                    focus:outline-none
                                    focus:ring-2
                                    focus:ring-blue-500
                                "
                            >{{ old('kronologi', $registerF->kronologi) }}</textarea>

                        </div>



                        {{-- TANGGAL KEJADIAN --}}

                        <div class="mb-6">

                            <label
                                for="tanggal_kejadian"
                                class="
                                    block
                                    text-xs
                                    font-bold
                                    text-slate-700
                                    mb-2
                                "
                            >

                                Tanggal Kejadian

                                <span class="text-red-500">*</span>

                            </label>


                            <input
                                type="date"
                                id="tanggal_kejadian"
                                name="tanggal_kejadian"

                                value="{{ old(
                                    'tanggal_kejadian',
                                    $registerF->tanggal_kejadian
                                        ? \Carbon\Carbon::parse(
                                            $registerF->tanggal_kejadian
                                        )->format('Y-m-d')
                                        : ''
                                ) }}"

                                required

                                class="
                                    w-full
                                    bg-slate-50
                                    border
                                    border-slate-200
                                    text-xs
                                    text-slate-700
                                    rounded-lg
                                    px-4
                                    py-3
                                    focus:outline-none
                                    focus:ring-2
                                    focus:ring-blue-500
                                "
                            >

                        </div>



                        {{-- =================================================
                             HUKUMAN TATA TERTIB
                        ================================================== --}}

                        <div
                            class="
                                flex
                                items-center
                                gap-3
                                border-b
                                border-slate-200
                                pb-3
                                mb-6
                            "
                        >

                            <div
                                class="
                                    w-9
                                    h-9
                                    bg-blue-50
                                    text-blue-600
                                    rounded-lg
                                    flex
                                    items-center
                                    justify-center
                                "
                            >

                                <i class="fa-solid fa-gavel"></i>

                            </div>


                            <div>

                                <h3
                                    class="
                                        font-bold
                                        text-slate-900
                                        text-sm
                                    "
                                >
                                    Hukuman Tata Tertib
                                </h3>


                                <span
                                    class="
                                        text-[10px]
                                        text-slate-400
                                    "
                                >
                                    Pilih jenis pelanggaran dan parameter hukuman
                                </span>

                            </div>

                        </div>



                        {{-- JENIS PELANGGARAN --}}

                        <div class="mb-6">

                            <label
                                for="jenis_pelanggaran"
                                class="
                                    block
                                    text-xs
                                    font-bold
                                    text-slate-700
                                    mb-2
                                "
                            >

                                Jenis Pelanggaran

                                <span class="text-red-500">*</span>

                            </label>


                            <select
                                id="jenis_pelanggaran"
                                name="jenis_pelanggaran"
                                required

                                class="
                                    w-full
                                    bg-slate-50
                                    border
                                    border-slate-200
                                    text-xs
                                    text-slate-700
                                    rounded-lg
                                    px-4
                                    py-3
                                    focus:outline-none
                                    focus:ring-2
                                    focus:ring-blue-500
                                "
                            >

                                <option value="">
                                    -- Pilih Jenis Pelanggaran --
                                </option>


                                <option
                                    value="ringan"
                                    {{ old(
                                        'jenis_pelanggaran',
                                        $registerF->jenis_pelanggaran ?? ''
                                    ) == 'ringan' ? 'selected' : '' }}
                                >
                                    Pelanggaran Ringan
                                </option>


                                <option
                                    value="sedang"
                                    {{ old(
                                        'jenis_pelanggaran',
                                        $registerF->jenis_pelanggaran ?? ''
                                    ) == 'sedang' ? 'selected' : '' }}
                                >
                                    Pelanggaran Sedang
                                </option>


                                <option
                                    value="berat"
                                    {{ old(
                                        'jenis_pelanggaran',
                                        $registerF->jenis_pelanggaran ?? ''
                                    ) == 'berat' ? 'selected' : '' }}
                                >
                                    Pelanggaran Berat
                                </option>

                            </select>

                        </div>



                        {{-- =================================================
                             PARAMETER SEDANG / RINGAN
                        ================================================== --}}

                        <div
                            id="parameterWrapper"
                            class="mb-6 hidden"
                        >

                            <label
                                for="jenis_hukuman"
                                class="
                                    block
                                    text-xs
                                    font-bold
                                    text-slate-700
                                    mb-2
                                "
                            >

                                Parameter Hukuman

                                <span class="text-red-500">*</span>

                            </label>


                            <select
                                id="jenis_hukuman"
                                name="jenis_hukuman"

                                class="
                                    w-full
                                    bg-slate-50
                                    border
                                    border-slate-200
                                    text-xs
                                    text-slate-700
                                    rounded-lg
                                    px-4
                                    py-3
                                    focus:outline-none
                                    focus:ring-2
                                    focus:ring-blue-500
                                "
                            >

                                <option value="">
                                    -- Pilih Parameter Hukuman --
                                </option>


                                <option
                                    value="kunjungan"
                                    {{ old(
                                        'jenis_hukuman',
                                        $registerF->jenis_hukuman ?? ''
                                    ) == 'kunjungan' ? 'selected' : '' }}
                                >
                                    Tidak Diperbolehkan Kunjungan
                                </option>


                                <option
                                    value="wartel"
                                    {{ old(
                                        'jenis_hukuman',
                                        $registerF->jenis_hukuman ?? ''
                                    ) == 'wartel' ? 'selected' : '' }}
                                >
                                    Tidak Diperbolehkan Wartel
                                </option>


                                <option
                                    value="koperasi"
                                    {{ old(
                                        'jenis_hukuman',
                                        $registerF->jenis_hukuman ?? ''
                                    ) == 'koperasi' ? 'selected' : '' }}
                                >
                                    Tidak Diperbolehkan Belanja Koperasi
                                </option>


                                <option
                                    value="kebersihan"
                                    {{ old(
                                        'jenis_hukuman',
                                        $registerF->jenis_hukuman ?? ''
                                    ) == 'kebersihan' ? 'selected' : '' }}
                                >
                                    Pembinaan Kebersihan
                                </option>

                            </select>

                        </div>



                        {{-- JUMLAH HARI --}}

                        <div
                            id="jumlahHariWrapper"
                            class="mb-6 hidden"
                        >

                            <label
                                for="jumlah_hari"
                                class="
                                    block
                                    text-xs
                                    font-bold
                                    text-slate-700
                                    mb-2
                                "
                            >

                                Jumlah Hari Hukuman

                                <span class="text-red-500">*</span>

                            </label>


                            <div class="relative">

                                <input
                                    type="number"
                                    id="jumlah_hari"
                                    name="jumlah_hari"

                                    value="{{ old(
                                        'jumlah_hari',
                                        $registerF->jumlah_hari ?? ''
                                    ) }}"

                                    min="1"

                                    placeholder="Masukkan jumlah hari"

                                    class="
                                        w-full
                                        bg-slate-50
                                        border
                                        border-slate-200
                                        text-xs
                                        text-slate-700
                                        rounded-lg
                                        px-4
                                        py-3
                                        focus:outline-none
                                        focus:ring-2
                                        focus:ring-blue-500
                                    "
                                >

                            </div>


                            <p
                                class="
                                    text-[10px]
                                    text-slate-400
                                    mt-1.5
                                "
                            >
                                Contoh: 6 hari dari tanggal 1 Mei berarti
                                selesai pada tanggal 6 Mei.
                            </p>

                        </div>



                        {{-- TANGGAL MULAI --}}

                        <div class="mb-6">

                            <label
                                for="tanggal_mulai_sel"
                                class="
                                    block
                                    text-xs
                                    font-bold
                                    text-slate-700
                                    mb-2
                                "
                            >

                                Tanggal Mulai Hukuman

                                <span class="text-red-500">*</span>

                            </label>


                            <div class="relative">

                                <i
                                    class="
                                        fa-regular
                                        fa-calendar
                                        absolute
                                        left-3
                                        top-1/2
                                        -translate-y-1/2
                                        text-slate-400
                                        text-xs
                                    "
                                ></i>


                                <input
                                    type="date"
                                    id="tanggal_mulai_sel"
                                    name="tanggal_mulai_sel"

                                    value="{{ old(
                                        'tanggal_mulai_sel',
                                        $registerF->tanggal_mulai_hukuman
                                            ? \Carbon\Carbon::parse(
                                                $registerF->tanggal_mulai_hukuman
                                            )->format('Y-m-d')
                                            : ''
                                    ) }}"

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
                                    "
                                >

                            </div>

                        </div>



                        {{-- PREVIEW --}}

                        <div
                            class="
                                mb-6
                                bg-slate-50
                                border
                                border-slate-200
                                rounded-xl
                                overflow-hidden
                            "
                        >

                            <div
                                class="
                                    bg-slate-900
                                    text-white
                                    px-5
                                    py-3
                                    flex
                                    items-center
                                    gap-2
                                "
                            >

                                <i class="fa-solid fa-file-shield"></i>


                                <span
                                    class="
                                        text-xs
                                        font-bold
                                    "
                                >
                                    Hukuman Tata Tertib Dilaksanakan
                                </span>

                            </div>


                            <div class="p-5">

                                <div
                                    id="hukumanPreview"
                                    class="
                                        hukuman-preview
                                        text-xs
                                        text-slate-700
                                    "
                                >
                                    Silakan pilih jenis pelanggaran dan
                                    tanggal mulai hukuman.
                                </div>

                            </div>

                        </div>



                        {{-- HIDDEN --}}

                        <input
                            type="hidden"
                            name="hukuman_tata_tertib"
                            id="hukuman_tata_tertib"
                            value="{{ old(
                                'hukuman_tata_tertib',
                                $registerF->hukuman_tata_tertib
                            ) }}"
                        >


                        <input
                            type="hidden"
                            name="tanggal_mulai_hukuman"
                            id="tanggal_mulai_hukuman"
                            value="{{ old(
                                'tanggal_mulai_hukuman',
                                $registerF->tanggal_mulai_hukuman
                            ) }}"
                        >


                        <input
                            type="hidden"
                            name="tanggal_selesai_hukuman"
                            id="tanggal_selesai_hukuman"
                            value="{{ old(
                                'tanggal_selesai_hukuman',
                                $registerF->tanggal_selesai_hukuman
                            ) }}"
                        >



                        {{-- TANGGAL SELESAI REGISTER F --}}

                        <div class="mb-6">

                            <label
                                for="tanggal_selesai_register_f"
                                class="
                                    block
                                    text-xs
                                    font-bold
                                    text-slate-700
                                    mb-2
                                "
                            >

                                Tanggal Selesai Register F

                                <span class="text-red-500">*</span>

                            </label>


                            <div class="relative">

                                <i
                                    class="
                                        fa-solid
                                        fa-calendar-check
                                        absolute
                                        left-3
                                        top-1/2
                                        -translate-y-1/2
                                        text-slate-400
                                        text-xs
                                    "
                                ></i>


                                <input
                                    type="date"
                                    id="tanggal_selesai_register_f"
                                    name="tanggal_selesai_register_f"

                                    value="{{ old(
                                        'tanggal_selesai_register_f',
                                        $registerF->tanggal_selesai_register_f
                                            ? \Carbon\Carbon::parse(
                                                $registerF->tanggal_selesai_register_f
                                            )->format('Y-m-d')
                                            : ''
                                    ) }}"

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
                                    "
                                >

                            </div>

                        </div>



                        {{-- =================================================
                             KETERANGAN
                        ================================================== --}}

                        <div
                            class="
                                flex
                                items-center
                                gap-3
                                border-b
                                border-slate-200
                                pb-3
                                mb-6
                            "
                        >

                            <div
                                class="
                                    w-9
                                    h-9
                                    bg-blue-50
                                    text-blue-600
                                    rounded-lg
                                    flex
                                    items-center
                                    justify-center
                                "
                            >

                                <i class="fa-solid fa-circle-info"></i>

                            </div>


                            <div>

                                <h3
                                    class="
                                        font-bold
                                        text-slate-900
                                        text-sm
                                    "
                                >
                                    Keterangan
                                </h3>


                                <span
                                    class="
                                        text-[10px]
                                        text-slate-400
                                    "
                                >
                                    Informasi tambahan Register F
                                </span>

                            </div>

                        </div>


                        <div class="mb-6">

                            <label
                                for="keterangan"
                                class="
                                    block
                                    text-xs
                                    font-bold
                                    text-slate-700
                                    mb-2
                                "
                            >
                                Keterangan
                            </label>


                            <textarea
                                id="keterangan"
                                name="keterangan"

                                placeholder="Tambahkan keterangan jika diperlukan..."

                                class="
                                    w-full
                                    bg-slate-50
                                    border
                                    border-slate-200
                                    text-xs
                                    text-slate-700
                                    rounded-lg
                                    px-4
                                    py-3
                                    min-h-[100px]
                                    leading-relaxed
                                    focus:outline-none
                                    focus:ring-2
                                    focus:ring-blue-500
                                "
                            >{{ old('keterangan', $registerF->keterangan) }}</textarea>

                        </div>



                        {{-- BUTTON --}}

                        <div
                            class="
                                flex
                                flex-col
                                sm:flex-row
                                justify-end
                                gap-3
                                border-t
                                border-slate-200
                                pt-6
                                mt-8
                            "
                        >

                            <a
                                href="{{ route('register-f.index') }}"

                                class="
                                    bg-slate-600
                                    hover:bg-slate-700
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

                                Kembali ke Register F

                            </a>


                            <button
                                type="submit"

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

                                <i class="fa-solid fa-floppy-disk"></i>

                                Simpan Perubahan

                            </button>

                        </div>


                    </form>

                </div>

            </div>



            {{-- INFORMASI --}}

            <div
                class="
                    bg-white
                    rounded-xl
                    p-6
                    shadow-sm
                    border
                    border-slate-200
                    max-w-5xl
                    mx-auto
                    w-full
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

                        <i class="fa-solid fa-circle-info"></i>

                    </div>


                    <div>

                        <h3
                            class="
                                font-bold
                                text-slate-900
                                text-sm
                            "
                        >
                            Informasi Edit Register F
                        </h3>


                        <p
                            class="
                                text-xs
                                text-slate-500
                                mt-1
                                leading-relaxed
                            "
                        >

                            Pilih jenis pelanggaran. Untuk pelanggaran
                            sedang dan ringan, pilih parameter hukuman
                            serta jumlah hari. Sistem akan menghitung
                            tanggal selesai hukuman secara otomatis.
                            Untuk pelanggaran berat, sistem akan menghitung
                            tutupan sunyi, larangan kunjungan/wartel/koperasi,
                            pembinaan kebersihan, serta periode Register F.

                        </p>

                    </div>

                </div>

            </div>


        </main>

    </div>

</div>



{{-- =============================================================
     JAVASCRIPT
============================================================== --}}

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        const jenisPelanggaran =
            document.getElementById(
                'jenis_pelanggaran'
            );


        const parameterWrapper =
            document.getElementById(
                'parameterWrapper'
            );


        const jumlahHariWrapper =
            document.getElementById(
                'jumlahHariWrapper'
            );


        const jenisHukuman =
            document.getElementById(
                'jenis_hukuman'
            );


        const jumlahHari =
            document.getElementById(
                'jumlah_hari'
            );


        const tanggalMulaiSel =
            document.getElementById(
                'tanggal_mulai_sel'
            );


        const hukumanPreview =
            document.getElementById(
                'hukumanPreview'
            );


        const hukumanInput =
            document.getElementById(
                'hukuman_tata_tertib'
            );


        const tanggalMulaiInput =
            document.getElementById(
                'tanggal_mulai_hukuman'
            );


        const tanggalSelesaiInput =
            document.getElementById(
                'tanggal_selesai_hukuman'
            );


        const tanggalSelesaiRegister =
            document.getElementById(
                'tanggal_selesai_register_f'
            );



        /* =========================================================
           FORMAT TANGGAL
        ========================================================== */

        function formatTanggal(tanggal) {

            if (!tanggal) {
                return '';
            }

            const date =
                new Date(
                    tanggal + 'T00:00:00'
                );

            const hari =
                String(
                    date.getDate()
                ).padStart(2, '0');

            const bulan =
                String(
                    date.getMonth() + 1
                ).padStart(2, '0');

            const tahun =
                date.getFullYear();

            return (
                hari +
                '/' +
                bulan +
                '/' +
                tahun
            );

        }



        /* =========================================================
           TAMBAH HARI
        ========================================================== */

        function tambahHari(
            tanggal,
            jumlah
        ) {

            const date =
                new Date(
                    tanggal + 'T00:00:00'
                );

            date.setDate(
                date.getDate() + jumlah
            );

            const tahun =
                date.getFullYear();

            const bulan =
                String(
                    date.getMonth() + 1
                ).padStart(2, '0');

            const hari =
                String(
                    date.getDate()
                ).padStart(2, '0');

            return (
                tahun +
                '-' +
                bulan +
                '-' +
                hari
            );

        }



        /* =========================================================
           TAMBAH BULAN
        ========================================================== */

        function tambahBulan(
            tanggal,
            jumlah
        ) {

            const date =
                new Date(
                    tanggal + 'T00:00:00'
                );

            date.setMonth(
                date.getMonth() + jumlah
            );

            const tahun =
                date.getFullYear();

            const bulan =
                String(
                    date.getMonth() + 1
                ).padStart(2, '0');

            const hari =
                String(
                    date.getDate()
                ).padStart(2, '0');

            return (
                tahun +
                '-' +
                bulan +
                '-' +
                hari
            );

        }



        /* =========================================================
           RENTANG HARI
           
           1 hari = tanggal awal sampai tanggal awal.
           6 hari = tanggal awal + 5.
        ========================================================== */

        function rentang(
            tanggal,
            jumlahHari
        ) {

            return {

                mulai: tanggal,

                selesai:
                    tambahHari(
                        tanggal,
                        jumlahHari - 1
                    )

            };

        }



        /* =========================================================
           NAMA PARAMETER
        ========================================================== */

        function namaParameter(
            parameter
        ) {

            const daftar = {

                kunjungan:
                    'Tidak diperbolehkan menerima kunjungan',

                wartel:
                    'Tidak diperbolehkan menggunakan wartel',

                koperasi:
                    'Tidak diperbolehkan belanja koperasi',

                kebersihan:
                    'Melaksanakan pembinaan kebersihan'

            };

            return daftar[parameter] || '';

        }



        /* =========================================================
           GENERATE RINGAN / SEDANG
        ========================================================== */

        function generateSedangRingan(
            jenis,
            tanggal,
            parameter,
            hari
        ) {

            const periode =
                rentang(
                    tanggal,
                    hari
                );


            const label =
                jenis === 'sedang'
                    ? 'PELANGGARAN SEDANG'
                    : 'PELANGGARAN RINGAN';


            const teks =

                label +
                '\n\n' +

                namaParameter(
                    parameter
                ) +

                ' selama ' +

                hari +

                ' (' +

                angkaKeTeks(hari) +

                ') hari terhitung mulai tanggal ' +

                formatTanggal(
                    periode.mulai
                ) +

                ' s/d ' +

                formatTanggal(
                    periode.selesai
                ) +

                '.';


            return {

                teks: teks,

                mulai: periode.mulai,

                selesai: periode.selesai

            };

        }



        /* =========================================================
           ANGKA KE TEKS
        ========================================================== */

        function angkaKeTeks(
            angka
        ) {

            const angkaTeks = {

                1: 'satu',
                2: 'dua',
                3: 'tiga',
                4: 'empat',
                5: 'lima',
                6: 'enam',
                7: 'tujuh',
                8: 'delapan',
                9: 'sembilan',
                10: 'sepuluh',
                11: 'sebelas',
                12: 'dua belas',
                13: 'tiga belas',
                14: 'empat belas',
                15: 'lima belas',
                16: 'enam belas',
                17: 'tujuh belas',
                18: 'delapan belas',
                19: 'sembilan belas',
                20: 'dua puluh',
                21: 'dua puluh satu',
                22: 'dua puluh dua',
                23: 'dua puluh tiga',
                24: 'dua puluh empat',
                25: 'dua puluh lima',
                26: 'dua puluh enam',
                27: 'dua puluh tujuh',
                28: 'dua puluh delapan',
                29: 'dua puluh sembilan',
                30: 'tiga puluh'
            };

            return (
                angkaTeks[angka] ||
                angka
            );

        }



        /* =========================================================
           GENERATE BERAT
        ========================================================== */

        function generateBerat(
            tanggal
        ) {

            /*
             * TUTUPAN SUNYI
             * 12 hari termasuk tanggal awal
             */

            const tutupan =
                rentang(
                    tanggal,
                    12
                );


            /*
             * LARANGAN
             * Dimulai sehari setelah tutupan
             */

            const laranganMulai =
                tambahHari(
                    tutupan.selesai,
                    1
                );


            const larangan =
                rentang(
                    laranganMulai,
                    12
                );


            /*
             * PEMBINAAN KEBERSIHAN
             * 30 hari
             */

            const kebersihan =
                rentang(
                    laranganMulai,
                    30
                );


            /*
             * SELESAI REGISTER F
             *
             * Selesai tutupan sunyi
             * + 13 bulan
             */

            const selesaiRegister =
                tambahBulan(
                    tutupan.selesai,
                    13
                );


            const teks =

                'PELANGGARAN BERAT\n\n' +

                'Tutupan sunyi selama 12 (dua belas) hari terhitung mulai tanggal ' +

                formatTanggal(
                    tutupan.mulai
                ) +

                ' s/d ' +

                formatTanggal(
                    tutupan.selesai
                ) +

                '.\n\n' +

                'TIDAK DIPERBOLEHKAN WARTEL, MENERIMA KUNJUNGAN, dan BELANJA KOPERASI selama 12 (dua belas) hari terhitung mulai tanggal ' +

                formatTanggal(
                    larangan.mulai
                ) +

                ' s/d tanggal ' +

                formatTanggal(
                    larangan.selesai
                ) +

                '.\n\n' +

                'Melaksanakan pembinaan kebersihan selama 30 (tiga puluh) hari mulai tanggal ' +

                formatTanggal(
                    kebersihan.mulai
                ) +

                ' s/d ' +

                formatTanggal(
                    kebersihan.selesai
                ) +

                ' serta tetap mengikuti kegiatan pembinaan.';


            return {

                teks: teks,

                mulai: tutupan.mulai,

                selesai:
                    kebersihan.selesai,

                selesaiRegister:
                    selesaiRegister

            };

        }



        /* =========================================================
           UPDATE TAMPILAN FIELD
        ========================================================== */

        function updateFieldVisibility() {

            const jenis =
                jenisPelanggaran.value;


            if (
                jenis === 'sedang' ||
                jenis === 'ringan'
            ) {

                parameterWrapper.classList.remove(
                    'hidden'
                );

                jumlahHariWrapper.classList.remove(
                    'hidden'
                );

                jenisHukuman.required = true;

                jumlahHari.required = true;

            } else {

                parameterWrapper.classList.add(
                    'hidden'
                );

                jumlahHariWrapper.classList.add(
                    'hidden'
                );

                jenisHukuman.required = false;

                jumlahHari.required = false;

            }

        }



        /* =========================================================
           UPDATE HUKUMAN
        ========================================================== */

        function updateHukuman() {

            const jenis =
                jenisPelanggaran.value;


            const tanggal =
                tanggalMulaiSel.value;


            updateFieldVisibility();


            if (
                !jenis ||
                !tanggal
            ) {

                hukumanPreview.innerHTML =

                    '<span class="text-slate-400">' +

                    'Silakan pilih jenis pelanggaran dan tanggal mulai hukuman.' +

                    '</span>';

                return;

            }


            let hasil = null;



            /* =====================================================
               BERAT
            ===================================================== */

            if (
                jenis === 'berat'
            ) {

                hasil =
                    generateBerat(
                        tanggal
                    );

            }



            /* =====================================================
               SEDANG / RINGAN
            ===================================================== */

            else {

                const parameter =
                    jenisHukuman.value;

                const hari =
                    parseInt(
                        jumlahHari.value
                    );


                if (
                    !parameter ||
                    !hari ||
                    hari < 1
                ) {

                    hukumanPreview.innerHTML =

                        '<span class="text-slate-400">' +

                        'Silakan pilih parameter hukuman dan masukkan jumlah hari.' +

                        '</span>';

                    return;

                }


                hasil =
                    generateSedangRingan(
                        jenis,
                        tanggal,
                        parameter,
                        hari
                    );

            }



            /* =====================================================
               PREVIEW
            ===================================================== */

            hukumanPreview.textContent =
                hasil.teks;



            /* =====================================================
               HIDDEN FIELD
            ===================================================== */

            hukumanInput.value =
                hasil.teks;


            tanggalMulaiInput.value =
                hasil.mulai;


            tanggalSelesaiInput.value =
                hasil.selesai;



            /* =====================================================
               SELESAI REGISTER F
            ===================================================== */

            if (
                jenis === 'berat'
            ) {

                tanggalSelesaiRegister.value =
                    hasil.selesaiRegister;

            } else {

                tanggalSelesaiRegister.value =
                    hasil.selesai;

            }

        }



        /* =========================================================
           EVENT
        ========================================================== */

        jenisPelanggaran.addEventListener(
            'change',
            updateHukuman
        );


        jenisHukuman.addEventListener(
            'change',
            updateHukuman
        );


        jumlahHari.addEventListener(
            'input',
            updateHukuman
        );


        tanggalMulaiSel.addEventListener(
            'change',
            updateHukuman
        );



        /* =========================================================
           LOAD DATA EDIT
        ========================================================== */

        updateFieldVisibility();


        /*
         * Jangan langsung menimpa tanggal selesai Register F
         * ketika halaman edit dibuka kalau user belum mengubah
         * data hukuman.
         *
         * Preview tetap dibuat berdasarkan data yang tersedia.
         */

        if (
            jenisPelanggaran.value &&
            tanggalMulaiSel.value
        ) {

            const jenis =
                jenisPelanggaran.value;


            if (
                jenis === 'berat'
            ) {

                const hasil =
                    generateBerat(
                        tanggalMulaiSel.value
                    );


                hukumanPreview.textContent =
                    hasil.teks;

            }

            else if (
                jenis === 'sedang' ||
                jenis === 'ringan'
            ) {

                if (
                    jenisHukuman.value &&
                    jumlahHari.value
                ) {

                    const hasil =
                        generateSedangRingan(
                            jenis,
                            tanggalMulaiSel.value,
                            jenisHukuman.value,
                            parseInt(
                                jumlahHari.value
                            )
                        );


                    hukumanPreview.textContent =
                        hasil.teks;

                }

                else if (
                    hukumanInput.value
                ) {

                    hukumanPreview.textContent =
                        hukumanInput.value;

                }

            }

        }

    }

);

</script>


</body>

</html>