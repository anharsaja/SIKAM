<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Tambah Register F - SIKAM
    </title>

    {{-- =========================================================
         TAILWIND CSS
    ========================================================== --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- =========================================================
         FONT AWESOME
    ========================================================== --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- =========================================================
         STYLE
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

        textarea {
            resize: vertical;
        }

        .hidden-section {
            display: none;
        }

        .readonly-input {
            background-color: #f1f5f9;
            cursor: not-allowed;
        }
    </style>

</head>


<body class="
        bg-slate-100
        font-sans
        antialiased
        text-slate-800
    ">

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
        ">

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
                ">

                    <div
                        class="
                        logo
                        flex
                        items-center
                        gap-3
                        w-full
                    ">

                        <div
                            class="
                            logo-dashboard
                            flex
                            items-center
                            justify-center
                            flex-shrink-0
                        ">

                            <i
                                class="
                                fa-solid
                                fa-shield-halved
                            "></i>

                        </div>


                        <div>

                            <h2
                                class="
                                text-white
                                text-2xl
                                font-extrabold
                                leading-none
                                tracking-tight
                            ">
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
                            ">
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


                    {{-- DASHBOARD --}}

                    <a href="{{ route('dashboard') }}"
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
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}
                    ">

                        <i
                            class="
                            fa-solid
                            fa-chart-pie
                            w-5
                            text-center
                        "></i>

                        <span>
                            Dashboard
                        </span>

                    </a>


                    {{-- REGISTER F --}}

                    <a href="{{ route('register-f.index') }}"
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

                        {{ request()->routeIs('register-f.index') ||
                        request()->routeIs('register-f.create') ||
                        request()->routeIs('register-f.edit') ||
                        request()->routeIs('register-f.show')
                            ? 'bg-blue-600 text-white'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}
                    ">

                        <i
                            class="
                            fa-solid
                            fa-file-shield
                            w-5
                            text-center
                        "></i>

                        <span>
                            Register F
                        </span>

                    </a>


                    {{-- HISTORY REGISTER F --}}

                    <a href="{{ route('register-f.history') }}"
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
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}
                    ">

                        <i
                            class="
                            fa-solid
                            fa-clock-rotate-left
                            w-5
                            text-center
                        "></i>

                        <span>
                            History Register F
                        </span>

                    </a>


                    {{-- MAPENALING --}}

                    <a href="{{ route('mapenalink.index') }}"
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

                        {{ request()->routeIs('mapenalink.index') ||
                        request()->routeIs('mapenalink.create') ||
                        request()->routeIs('mapenalink.edit')
                            ? 'bg-blue-600 text-white'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}
                    ">

                        <i
                            class="
                            fa-solid
                            fa-user-group
                            w-5
                            text-center
                        "></i>

                        <span>
                            Mapenaling
                        </span>

                    </a>


                    {{-- HISTORY MAPENALING --}}

                    <a href="{{ route('mapenalink.history') }}"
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
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}
                    ">

                        <i
                            class="
                            fa-solid
                            fa-box-archive
                            w-5
                            text-center
                        "></i>

                        <span>
                            History Mapenaling
                        </span>

                    </a>

                </nav>

            </div>


            {{-- =========================================================
             SIDEBAR FOOTER
        ========================================================== --}}

            <div
                class="
                border-t
                border-slate-800
                pt-4
                px-2
            ">

                <div
                    class="
                    flex
                    items-center
                    justify-between
                    text-sm
                    text-slate-400
                ">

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
                    ">
                        Online
                    </span>

                </div>

            </div>

        </aside>


        {{-- =========================================================
         MAIN
    ========================================================== --}}

        <div class="
            flex-1
            flex
            flex-col
            overflow-x-hidden
        ">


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
            ">

                <div>

                    <h1
                        class="
                        text-2xl
                        font-bold
                        text-white
                    ">
                        Register F
                    </h1>

                    <p
                        class="
                        text-sm
                        text-slate-400
                        mt-0.5
                    ">
                        Data pelanggaran dan hukuman tata tertib WBP
                    </p>

                </div>


                @php
                    $hariIni = \Carbon\Carbon::now();
                @endphp

                <div
                    class="
                    flex
                    items-center
                    space-x-4
                ">

                    <div
                        class="
                        text-right
                        hidden
                        sm:block
                    ">

                        <strong
                            class="
                            block
                            text-sm
                            text-white
                        ">
                            {{ $hariIni->translatedFormat('d F Y') }}
                        </strong>

                        <span
                            class="
                            block
                            text-[11px]
                            text-slate-400
                        ">
                            {{ $hariIni->translatedFormat('l') }}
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
                 BREADCRUMB
            ================================================== --}}

                <div
                    class="
                    flex
                    items-center
                    gap-2
                    text-xs
                    text-slate-500
                ">

                    <a href="{{ route('register-f.index') }}"
                        class="
                        hover:text-blue-600
                        transition
                    ">
                        Register F
                    </a>

                    <i
                        class="
                        fa-solid
                        fa-chevron-right
                        text-[9px]
                        text-slate-400
                    "></i>

                    <span
                        class="
                        font-medium
                        text-slate-700
                    ">
                        Tambah Data
                    </span>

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
                    max-w-5xl
                    mx-auto
                    w-full
                ">


                    {{-- FORM HEADER --}}

                    <div
                        class="
                        bg-slate-900
                        text-white
                        px-6
                        py-5
                        flex
                        items-center
                        gap-4
                    ">

                        <div
                            class="
                            w-11
                            h-11
                            rounded-lg
                            bg-blue-600
                            flex
                            items-center
                            justify-center
                            flex-shrink-0
                        ">

                            <i
                                class="
                                fa-solid
                                fa-file-circle-plus
                                text-lg
                            "></i>

                        </div>

                        <div>

                            <h2
                                class="
                                text-lg
                                font-bold
                            ">
                                Form Register F
                            </h2>

                            <p
                                class="
                                text-xs
                                text-slate-400
                                mt-0.5
                            ">
                                Lengkapi data pelanggaran WBP
                            </p>

                        </div>

                    </div>


                    {{-- =================================================
                     FORM
                ================================================== --}}

                    <form action="{{ route('register-f.store') }}" method="POST" class="p-6 md:p-8"
                        id="registerFForm">

                        @csrf


                        {{-- =================================================
                         ERROR VALIDASI
                    ================================================== --}}

                        @if ($errors->any())

                            <div
                                class="
                                mb-6
                                bg-red-50
                                border
                                border-red-200
                                text-red-700
                                rounded-lg
                                px-4
                                py-3
                                flex
                                items-start
                                gap-3
                                text-sm
                            ">

                                <i
                                    class="
                                    fa-solid
                                    fa-circle-exclamation
                                    mt-0.5
                                "></i>

                                <div>

                                    @foreach ($errors->all() as $error)
                                        <div>
                                            {{ $error }}
                                        </div>
                                    @endforeach

                                </div>

                            </div>

                        @endif


                        {{-- =================================================
                         DATA WBP
                    ================================================== --}}

                        <div class="mb-8">

                            <div
                                class="
                                flex
                                items-center
                                gap-3
                                border-b
                                border-slate-200
                                pb-3
                                mb-6
                            ">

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
                                ">

                                    <i
                                        class="
                                        fa-solid
                                        fa-user
                                    "></i>

                                </div>

                                <div>

                                    <h3
                                        class="
                                        text-sm
                                        font-bold
                                        text-slate-900
                                    ">
                                        Data WBP
                                    </h3>

                                    <p
                                        class="
                                        text-[10px]
                                        text-slate-400
                                    ">
                                        Informasi identitas WBP
                                    </p>

                                </div>

                            </div>


                            {{-- NAMA WBP --}}

                            <div>

                                <label for="nama_wbp"
                                    class="
                                    block
                                    text-xs
                                    font-semibold
                                    text-slate-700
                                    mb-2
                                ">

                                    Nama WBP

                                    <span class="text-red-500">
                                        *
                                    </span>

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
                                    "></i>

                                    <input type="text" id="nama_wbp" name="nama_wbp" required
                                        value="{{ old('nama_wbp') }}" placeholder="Masukkan nama WBP"
                                        class="
                                        w-full
                                        bg-slate-50
                                        border
                                        border-slate-200
                                        rounded-lg
                                        pl-9
                                        pr-4
                                        py-3
                                        text-sm
                                        text-slate-700
                                        placeholder-slate-400
                                        focus:outline-none
                                        focus:ring-2
                                        focus:ring-blue-500
                                        focus:border-blue-500
                                        transition
                                    ">

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                         DATA PELANGGARAN
                    ================================================== --}}

                        <div class="mb-8">

                            <div
                                class="
                                flex
                                items-center
                                gap-3
                                border-b
                                border-slate-200
                                pb-3
                                mb-6
                            ">

                                <div
                                    class="
                                    w-9
                                    h-9
                                    bg-amber-50
                                    text-amber-600
                                    rounded-lg
                                    flex
                                    items-center
                                    justify-center
                                ">

                                    <i
                                        class="
                                        fa-solid
                                        fa-triangle-exclamation
                                    "></i>

                                </div>

                                <div>

                                    <h3
                                        class="
                                        text-sm
                                        font-bold
                                        text-slate-900
                                    ">
                                        Data Pelanggaran
                                    </h3>

                                    <p
                                        class="
                                        text-[10px]
                                        text-slate-400
                                    ">
                                        Informasi kejadian dan jenis pelanggaran
                                    </p>

                                </div>

                            </div>


                            {{-- TANGGAL + JENIS --}}

                            <div
                                class="
                                grid
                                grid-cols-1
                                md:grid-cols-2
                                gap-5
                                mb-6
                            ">

                                {{-- TANGGAL KEJADIAN --}}

                                <div>

                                    <label for="tanggal_kejadian"
                                        class="
                                        block
                                        text-xs
                                        font-semibold
                                        text-slate-700
                                        mb-2
                                    ">

                                        Tanggal Kejadian

                                        <span class="text-red-500">
                                            *
                                        </span>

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
                                        "></i>

                                        <input type="date" id="tanggal_kejadian" name="tanggal_kejadian" required
                                            value="{{ old('tanggal_kejadian') }}"
                                            class="
                                            w-full
                                            bg-slate-50
                                            border
                                            border-slate-200
                                            rounded-lg
                                            pl-9
                                            pr-4
                                            py-3
                                            text-sm
                                            text-slate-700
                                            focus:outline-none
                                            focus:ring-2
                                            focus:ring-blue-500
                                            focus:border-blue-500
                                        ">

                                    </div>

                                </div>


                                {{-- JENIS PELANGGARAN --}}

                                <div>

                                    <label for="jenis_pelanggaran"
                                        class="
                                        block
                                        text-xs
                                        font-semibold
                                        text-slate-700
                                        mb-2
                                    ">

                                        Jenis Pelanggaran

                                        <span class="text-red-500">
                                            *
                                        </span>

                                    </label>

                                    <div class="relative">

                                        <i
                                            class="
                                            fa-solid
                                            fa-scale-balanced
                                            absolute
                                            left-3
                                            top-1/2
                                            -translate-y-1/2
                                            text-slate-400
                                            text-xs
                                            z-10
                                        "></i>

                                        <select id="jenis_pelanggaran" name="jenis_pelanggaran" required
                                            class="
                                            w-full
                                            appearance-none
                                            bg-slate-50
                                            border
                                            border-slate-200
                                            rounded-lg
                                            pl-9
                                            pr-10
                                            py-3
                                            text-sm
                                            text-slate-700
                                            focus:outline-none
                                            focus:ring-2
                                            focus:ring-blue-500
                                            focus:border-blue-500
                                            transition
                                        ">

                                            <option value="">
                                                Pilih Tingkat Pelanggaran
                                            </option>

                                            <option value="ringan"
                                                {{ old('jenis_pelanggaran') == 'ringan' ? 'selected' : '' }}>
                                                Pelanggaran Ringan
                                            </option>

                                            <option value="sedang"
                                                {{ old('jenis_pelanggaran') == 'sedang' ? 'selected' : '' }}>
                                                Pelanggaran Sedang
                                            </option>

                                            <option value="berat"
                                                {{ old('jenis_pelanggaran') == 'berat' ? 'selected' : '' }}>
                                                Pelanggaran Berat
                                            </option>

                                        </select>

                                        <i
                                            class="
                                            fa-solid
                                            fa-chevron-down
                                            absolute
                                            right-4
                                            top-1/2
                                            -translate-y-1/2
                                            text-slate-400
                                            text-xs
                                            pointer-events-none
                                        "></i>

                                    </div>

                                    <p
                                        class="
                                        text-[10px]
                                        text-slate-400
                                        mt-1.5
                                    ">
                                        Pilih tingkat pelanggaran WBP.
                                    </p>

                                </div>

                            </div>


                            {{-- KRONOLOGI --}}

                            <div>

                                <label for="kronologi"
                                    class="
                                    block
                                    text-xs
                                    font-semibold
                                    text-slate-700
                                    mb-2
                                ">

                                    Kronologi Kejadian

                                    <span class="text-red-500">
                                        *
                                    </span>

                                </label>

                                <textarea id="kronologi" name="kronologi" rows="6" required
                                    placeholder="Masukkan kronologi kejadian secara lengkap"
                                    class="
                                    w-full
                                    bg-slate-50
                                    border
                                    border-slate-200
                                    rounded-lg
                                    px-4
                                    py-3
                                    text-sm
                                    text-slate-700
                                    placeholder-slate-400
                                    focus:outline-none
                                    focus:ring-2
                                    focus:ring-blue-500
                                    focus:border-blue-500
                                    resize-y
                                ">{{ old('kronologi') }}</textarea>

                            </div>

                        </div>


                        {{-- =========================================================
                         PELANGGARAN BERAT
                    ========================================================== --}}

                        <div id="bagianBerat"
                            class="
                            hidden-section
                            mb-8
                            bg-red-50
                            border
                            border-red-100
                            rounded-xl
                            p-6
                        ">

                            <div
                                class="
                                flex
                                items-start
                                gap-4
                                mb-6
                            ">

                                <div
                                    class="
                                    w-10
                                    h-10
                                    bg-red-100
                                    text-red-600
                                    rounded-lg
                                    flex
                                    items-center
                                    justify-center
                                    flex-shrink-0
                                ">

                                    <i
                                        class="
                                        fa-solid
                                        fa-gavel
                                    "></i>

                                </div>

                                <div>

                                    <h3
                                        class="
                                        text-sm
                                        font-bold
                                        text-red-800
                                    ">
                                        Ketentuan Pelanggaran Berat
                                    </h3>

                                    <p
                                        class="
                                        text-[10px]
                                        text-red-600
                                        mt-1
                                    ">
                                        Hukuman berat mengikuti ketentuan yang telah ditetapkan.
                                    </p>

                                </div>

                            </div>


                            {{-- INFO HUKUMAN --}}

                            <div class="space-y-3 mb-6">

                                <div
                                    class="
                                    bg-white
                                    border
                                    border-red-100
                                    rounded-lg
                                    px-4
                                    py-3
                                    flex
                                    items-center
                                    gap-3
                                ">

                                    <span
                                        class="
                                        w-7
                                        h-7
                                        bg-red-50
                                        text-red-600
                                        rounded-full
                                        flex
                                        items-center
                                        justify-center
                                        text-xs
                                        font-bold
                                    ">
                                        1
                                    </span>

                                    <div>

                                        <p
                                            class="
                                            text-xs
                                            font-semibold
                                            text-slate-700
                                        ">
                                            Tutupan Sunyi
                                        </p>

                                        <p
                                            class="
                                            text-[10px]
                                            text-slate-400
                                        ">
                                            12 hari
                                        </p>

                                    </div>

                                </div>


                                <div
                                    class="
                                    bg-white
                                    border
                                    border-red-100
                                    rounded-lg
                                    px-4
                                    py-3
                                    flex
                                    items-center
                                    gap-3
                                ">

                                    <span
                                        class="
                                        w-7
                                        h-7
                                        bg-red-50
                                        text-red-600
                                        rounded-full
                                        flex
                                        items-center
                                        justify-center
                                        text-xs
                                        font-bold
                                    ">
                                        2
                                    </span>

                                    <div>

                                        <p
                                            class="
                                            text-xs
                                            font-semibold
                                            text-slate-700
                                        ">
                                            Tidak boleh kunjungan, wartel, dan belanja koperasi
                                        </p>

                                        <p
                                            class="
                                            text-[10px]
                                            text-slate-400
                                        ">
                                            12 hari setelah tutupan sunyi
                                        </p>

                                    </div>

                                </div>


                                <div
                                    class="
                                    bg-white
                                    border
                                    border-red-100
                                    rounded-lg
                                    px-4
                                    py-3
                                    flex
                                    items-center
                                    gap-3
                                ">

                                    <span
                                        class="
                                        w-7
                                        h-7
                                        bg-red-50
                                        text-red-600
                                        rounded-full
                                        flex
                                        items-center
                                        justify-center
                                        text-xs
                                        font-bold
                                    ">
                                        3
                                    </span>

                                    <div>

                                        <p
                                            class="
                                            text-xs
                                            font-semibold
                                            text-slate-700
                                        ">
                                            Pembinaan Kebersihan
                                        </p>

                                        <p
                                            class="
                                            text-[10px]
                                            text-slate-400
                                        ">
                                            30 hari dan tetap mengikuti kegiatan pembinaan
                                        </p>

                                    </div>

                                </div>

                            </div>


                            {{-- TANGGAL MULAI TUTUPAN --}}

                            <div>

                                <label for="tanggal_mulai_berat"
                                    class="
                                    block
                                    text-xs
                                    font-semibold
                                    text-slate-700
                                    mb-2
                                ">

                                    Tanggal Mulai Tutupan Sunyi

                                    <span class="text-red-500">
                                        *
                                    </span>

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
                                    "></i>

                                    <input type="date" id="tanggal_mulai_berat" name="tanggal_mulai_hukuman"
                                        class="
                                        w-full
                                        bg-white
                                        border
                                        border-red-200
                                        rounded-lg
                                        pl-9
                                        pr-4
                                        py-3
                                        text-sm
                                        text-slate-700
                                        focus:outline-none
                                        focus:ring-2
                                        focus:ring-red-400
                                        focus:border-red-400
                                    ">

                                </div>

                            </div>


                            {{-- HASIL BERAT --}}

                            <div id="hasilBerat"
                                class="
                                hidden
                                mt-6
                                space-y-4
                            ">

                                <div
                                    class="
                                    grid
                                    grid-cols-1
                                    md:grid-cols-2
                                    gap-4
                                ">

                                    <div>

                                        <label
                                            class="
                                            block
                                            text-[10px]
                                            font-semibold
                                            text-slate-600
                                            mb-2
                                        ">
                                            Selesai Tutupan Sunyi
                                        </label>

                                        <input type="date" id="hasil_selesai_tutupan" readonly
                                            class="
                                            w-full
                                            readonly-input
                                            border
                                            border-slate-200
                                            rounded-lg
                                            px-4
                                            py-3
                                            text-sm
                                            text-slate-700
                                        ">

                                    </div>


                                    <div>

                                        <label
                                            class="
                                            block
                                            text-[10px]
                                            font-semibold
                                            text-slate-600
                                            mb-2
                                        ">
                                            Mulai Larangan Kunjungan/Wartel/Koperasi
                                        </label>

                                        <input type="date" id="hasil_mulai_larangan" readonly
                                            class="
                                            w-full
                                            readonly-input
                                            border
                                            border-slate-200
                                            rounded-lg
                                            px-4
                                            py-3
                                            text-sm
                                            text-slate-700
                                        ">

                                    </div>


                                    <div>

                                        <label
                                            class="
                                            block
                                            text-[10px]
                                            font-semibold
                                            text-slate-600
                                            mb-2
                                        ">
                                            Selesai Larangan Kunjungan/Wartel/Koperasi
                                        </label>

                                        <input type="date" id="hasil_selesai_larangan" readonly
                                            class="
                                            w-full
                                            readonly-input
                                            border
                                            border-slate-200
                                            rounded-lg
                                            px-4
                                            py-3
                                            text-sm
                                            text-slate-700
                                        ">

                                    </div>


                                    <div>

                                        <label
                                            class="
                                            block
                                            text-[10px]
                                            font-semibold
                                            text-slate-600
                                            mb-2
                                        ">
                                            Selesai Pembinaan Kebersihan
                                        </label>

                                        <input type="date" id="hasil_selesai_pembinaan" readonly
                                            class="
                                            w-full
                                            readonly-input
                                            border
                                            border-slate-200
                                            rounded-lg
                                            px-4
                                            py-3
                                            text-sm
                                            text-slate-700
                                        ">

                                    </div>

                                </div>


                                <div
                                    class="
                                    bg-white
                                    border
                                    border-red-200
                                    rounded-lg
                                    p-4
                                ">

                                    <label
                                        class="
                                        block
                                        text-xs
                                        font-bold
                                        text-red-700
                                        mb-2
                                    ">
                                        Selesai Register F
                                    </label>

                                    <input type="date" id="hasil_selesai_register_f_berat" readonly
                                        class="
                                        w-full
                                        readonly-input
                                        border
                                        border-red-200
                                        rounded-lg
                                        px-4
                                        py-3
                                        text-sm
                                        font-semibold
                                        text-red-700
                                    ">

                                    <p
                                        class="
                                        text-[10px]
                                        text-red-500
                                        mt-2
                                    ">
                                        Dihitung dari selesai tutupan sunyi + 13 bulan.
                                    </p>

                                </div>

                            </div>

                        </div>


                        {{-- =========================================================
                        BAGIAN PELANGGARAN SEDANG / RINGAN
                    ========================================================== --}}

                        <div id="bagianSedangRingan"
                            class="
                            hidden-section
                            mb-8
                            bg-amber-50
                            border
                            border-amber-100
                            rounded-xl
                            p-6
                        ">

                            <div
                                class="
                                flex
                                items-start
                                gap-4
                                mb-6
                            ">

                                <div
                                    class="
                                    w-10
                                    h-10
                                    bg-amber-100
                                    text-amber-600
                                    rounded-lg
                                    flex
                                    items-center
                                    justify-center
                                    flex-shrink-0
                                ">
                                    <i class="fa-solid fa-scale-balanced"></i>
                                </div>

                                <div>

                                    <h3
                                        class="
                                        text-sm
                                        font-bold
                                        text-amber-800
                                    ">
                                        Ketentuan Hukuman
                                    </h3>

                                    <p
                                        class="
                                        text-[10px]
                                        text-amber-600
                                        mt-1
                                    ">
                                        Tambahkan satu atau lebih ketentuan hukuman.
                                        Setiap ketentuan memiliki jumlah hari dan tanggal mulai masing-masing.
                                    </p>

                                </div>

                            </div>


                            {{-- =====================================================
                            LIST HUKUMAN
                        ====================================================== --}}

                            <div id="containerHukuman" class="space-y-5">

                                {{-- HUKUMAN PERTAMA --}}

                                <div
                                    class="
                                    hukuman-item
                                    bg-white
                                    border
                                    border-amber-200
                                    rounded-xl
                                    p-5
                                    relative
                                ">

                                    <div
                                        class="
                                        flex
                                        items-center
                                        justify-between
                                        mb-5
                                    ">

                                        <div
                                            class="
                                            flex
                                            items-center
                                            gap-2
                                        ">

                                            <span
                                                class="
                                                nomor-hukuman
                                                w-7
                                                h-7
                                                rounded-full
                                                bg-amber-100
                                                text-amber-700
                                                flex
                                                items-center
                                                justify-center
                                                text-xs
                                                font-bold
                                            ">
                                                1
                                            </span>

                                            <span
                                                class="
                                                judul-hukuman
                                                text-xs
                                                font-bold
                                                text-slate-700
                                            ">
                                                Ketentuan Hukuman 1
                                            </span>

                                        </div>

                                    </div>


                                    {{-- KETENTUAN HUKUMAN --}}

                                    <div class="mb-5">

                                        <label
                                            class="
                                            block
                                            text-xs
                                            font-semibold
                                            text-slate-700
                                            mb-2
                                        ">

                                            Ketentuan Hukuman

                                            <span class="text-red-500">
                                                *
                                            </span>

                                        </label>

                                        <div class="relative">

                                            <i
                                                class="
                                                fa-solid
                                                fa-list-check
                                                absolute
                                                left-3
                                                top-1/2
                                                -translate-y-1/2
                                                text-slate-400
                                                text-xs
                                                z-10
                                            "></i>

                                            <select name="parameter_hukuman[]"
                                                class="
                                                parameter-hukuman
                                                w-full
                                                appearance-none
                                                bg-white
                                                border
                                                border-amber-200
                                                rounded-lg
                                                pl-9
                                                pr-10
                                                py-3
                                                text-sm
                                                text-slate-700
                                                focus:outline-none
                                                focus:ring-2
                                                focus:ring-amber-400
                                                focus:border-amber-400
                                            ">

                                                <option value="">
                                                    Pilih Ketentuan Hukuman
                                                </option>

                                                <option value="larangan_kunjungan_wartel_koperasi">
                                                    Tidak mendapat kunjungan, tidak diperbolehkan menggunakan wartel,
                                                    dan tidak diperbolehkan belanja koperasi
                                                </option>

                                                <option value="kebersihan">
                                                    Melaksanakan pembinaan kebersihan
                                                </option>

                                            </select>

                                            <i
                                                class="
                                                fa-solid
                                                fa-chevron-down
                                                absolute
                                                right-4
                                                top-1/2
                                                -translate-y-1/2
                                                text-slate-400
                                                text-xs
                                                pointer-events-none
                                            "></i>

                                        </div>

                                    </div>


                                    {{-- JUMLAH + TANGGAL --}}

                                    <div
                                        class="
                                        grid
                                        grid-cols-1
                                        md:grid-cols-2
                                        gap-5
                                    ">

                                        {{-- JUMLAH HARI --}}

                                        <div>

                                            <label
                                                class="
                                                block
                                                text-xs
                                                font-semibold
                                                text-slate-700
                                                mb-2
                                            ">

                                                Jumlah Hari Hukuman

                                                <span class="text-red-500">
                                                    *
                                                </span>

                                            </label>

                                            <div class="relative">

                                                <i
                                                    class="
                                                    fa-solid
                                                    fa-hashtag
                                                    absolute
                                                    left-3
                                                    top-1/2
                                                    -translate-y-1/2
                                                    text-slate-400
                                                    text-xs
                                                "></i>

                                                <input type="number" name="jumlah_hari[]" min="1"
                                                    class="
                                                    jumlah-hari
                                                    w-full
                                                    bg-white
                                                    border
                                                    border-amber-200
                                                    rounded-lg
                                                    pl-9
                                                    pr-4
                                                    py-3
                                                    text-sm
                                                    text-slate-700
                                                    focus:outline-none
                                                    focus:ring-2
                                                    focus:ring-amber-400
                                                    focus:border-amber-400
                                                "
                                                    placeholder="Masukkan jumlah hari">

                                            </div>

                                        </div>


                                        {{-- TANGGAL MULAI --}}

                                        <div>

                                            <label
                                                class="
                                                block
                                                text-xs
                                                font-semibold
                                                text-slate-700
                                                mb-2
                                            ">

                                                Tanggal Mulai Hukuman

                                                <span class="text-red-500">
                                                    *
                                                </span>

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
                                                "></i>

                                                <input type="date" name="tanggal_mulai_hukuman[]"
                                                    class="
                                                    tanggal-mulai-hukuman
                                                    w-full
                                                    bg-white
                                                    border
                                                    border-amber-200
                                                    rounded-lg
                                                    pl-9
                                                    pr-4
                                                    py-3
                                                    text-sm
                                                    text-slate-700
                                                    focus:outline-none
                                                    focus:ring-2
                                                    focus:ring-amber-400
                                                    focus:border-amber-400
                                                ">

                                            </div>

                                        </div>

                                    </div>


                                    {{-- HASIL TANGGAL SELESAI --}}

                                    <div
                                        class="
                                        hasil-hukuman
                                        hidden
                                        mt-5
                                        bg-emerald-50
                                        border
                                        border-emerald-100
                                        rounded-lg
                                        p-4
                                    ">

                                        <label
                                            class="
                                            block
                                            text-xs
                                            font-semibold
                                            text-slate-700
                                            mb-2
                                        ">
                                            Tanggal Selesai Hukuman
                                        </label>

                                        <input type="date"
                                            class="
                                            tanggal-selesai-hukuman
                                            w-full
                                            bg-slate-100
                                            border
                                            border-slate-200
                                            rounded-lg
                                            px-4
                                            py-3
                                            text-sm
                                            font-semibold
                                            text-emerald-700
                                        "
                                            readonly>

                                    </div>


                                    {{-- HAPUS --}}

                                    <button type="button"
                                        class="
                                        btn-hapus-hukuman
                                        hidden
                                        mt-4
                                        text-xs
                                        text-red-600
                                        hover:text-red-700
                                        font-semibold
                                        items-center
                                        gap-2
                                    ">

                                        <i class="fa-solid fa-trash"></i>

                                        Hapus Ketentuan

                                    </button>

                                </div>

                            </div>


                            {{-- =====================================================
                            BUTTON TAMBAH HUKUMAN
                        ====================================================== --}}

                            <button type="button" id="btnTambahHukuman"
                                class="
                                mt-5
                                w-full
                                border-2
                                border-dashed
                                border-amber-300
                                hover:border-amber-400
                                hover:bg-amber-100
                                text-amber-700
                                rounded-lg
                                py-3
                                text-xs
                                font-semibold
                                flex
                                items-center
                                justify-center
                                gap-2
                                transition
                            ">

                                <i class="fa-solid fa-plus"></i>

                                Tambah Ketentuan Hukuman

                            </button>

                        </div>


                        {{-- =================================================
                         KETERANGAN
                    ================================================== --}}

                        <div class="mb-8">

                            <div
                                class="
                                flex
                                items-center
                                gap-3
                                border-b
                                border-slate-200
                                pb-3
                                mb-6
                            ">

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
                                ">

                                    <i
                                        class="
                                        fa-solid
                                        fa-circle-info
                                    "></i>

                                </div>

                                <div>

                                    <h3
                                        class="
                                        text-sm
                                        font-bold
                                        text-slate-900
                                    ">
                                        Keterangan
                                    </h3>

                                    <p
                                        class="
                                        text-[10px]
                                        text-slate-400
                                    ">
                                        Informasi tambahan mengenai Register F
                                    </p>

                                </div>

                            </div>


                            <textarea id="keterangan" name="keterangan" rows="4"
                                placeholder="Masukkan keterangan tambahan jika diperlukan"
                                class="
                                w-full
                                bg-slate-50
                                border
                                border-slate-200
                                rounded-lg
                                px-4
                                py-3
                                text-sm
                                text-slate-700
                                placeholder-slate-400
                                focus:outline-none
                                focus:ring-2
                                focus:ring-blue-500
                                focus:border-blue-500
                                resize-y
                            ">{{ old('keterangan') }}</textarea>

                        </div>


                        {{-- =================================================
                         BUTTON
                    ================================================== --}}

                        <div
                            class="
                            pt-6
                            border-t
                            border-slate-200
                            flex
                            flex-col-reverse
                            sm:flex-row
                            sm:justify-end
                            gap-3
                        ">

                            <a href="{{ route('register-f.index') }}"
                                class="
                                bg-white
                                hover:bg-slate-50
                                border
                                border-slate-200
                                text-slate-600
                                text-xs
                                font-semibold
                                px-5
                                py-3
                                rounded-lg
                                flex
                                items-center
                                justify-center
                                gap-2
                                transition
                            ">

                                <i
                                    class="
                                    fa-solid
                                    fa-arrow-left
                                "></i>

                                Batal

                            </a>


                            <button type="submit"
                                class="
                                bg-blue-600
                                hover:bg-blue-700
                                text-white
                                text-xs
                                font-semibold
                                px-5
                                py-3
                                rounded-lg
                                flex
                                items-center
                                justify-center
                                gap-2
                                transition
                                shadow-sm
                            ">

                                <i
                                    class="
                                    fa-solid
                                    fa-floppy-disk
                                "></i>

                                Simpan Register F

                            </button>

                        </div>

                    </form>

                </div>


                {{-- =================================================
                 INFORMATION
            ================================================== --}}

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
                ">

                    <div
                        class="
                        flex
                        items-start
                        gap-4
                    ">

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
                        ">

                            <i
                                class="
                                fa-solid
                                fa-circle-info
                            "></i>

                        </div>


                        <div>

                            <h3
                                class="
                                font-bold
                                text-slate-900
                                text-sm
                            ">
                                Informasi Register F
                            </h3>

                            <p
                                class="
                                text-xs
                                text-slate-500
                                mt-1
                                leading-relaxed
                            ">

                                Field yang bertanda
                                <span
                                    class="
                                    text-red-500
                                    font-semibold
                                ">
                                    *
                                </span>
                                wajib diisi.

                                Untuk
                                <strong>
                                    Pelanggaran Berat
                                </strong>
                                sistem menggunakan ketentuan tutupan sunyi
                                12 hari, larangan kunjungan/wartel/koperasi
                                12 hari, dan pembinaan kebersihan 30 hari.

                                <strong>
                                    Selesai Register F
                                </strong>
                                dihitung dari selesai tutupan sunyi
                                ditambah 13 bulan.

                                Untuk
                                <strong>
                                    Pelanggaran Sedang dan Ringan
                                </strong>
                                setiap ketentuan hukuman dapat ditambahkan
                                dan masing-masing mempunyai jumlah hari serta
                                tanggal mulai sendiri.

                            </p>


                            <div
                                class="
                                flex
                                flex-wrap
                                gap-3
                                mt-4
                            ">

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
                                ">

                                    <i
                                        class="
                                        fa-solid
                                        fa-circle
                                        mr-1
                                    "></i>

                                    Pelanggaran Ringan

                                </span>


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
                                ">

                                    <i
                                        class="
                                        fa-solid
                                        fa-circle
                                        mr-1
                                    "></i>

                                    Pelanggaran Sedang

                                </span>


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
                                ">

                                    <i
                                        class="
                                        fa-solid
                                        fa-circle
                                        mr-1
                                    "></i>

                                    Pelanggaran Berat

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </main>

        </div>

    </div>


    {{-- =========================================================
     JAVASCRIPT
========================================================== --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const jenisPelanggaran =
                document.getElementById('jenis_pelanggaran');

            const bagianBerat =
                document.getElementById('bagianBerat');

            const bagianSedangRingan =
                document.getElementById('bagianSedangRingan');

            const tanggalMulaiBerat =
                document.getElementById('tanggal_mulai_berat');

            const hasilBerat =
                document.getElementById('hasilBerat');

            const hasilSelesaiTutupan =
                document.getElementById('hasil_selesai_tutupan');

            const hasilMulaiLarangan =
                document.getElementById('hasil_mulai_larangan');

            const hasilSelesaiLarangan =
                document.getElementById('hasil_selesai_larangan');

            const hasilSelesaiPembinaan =
                document.getElementById('hasil_selesai_pembinaan');

            const hasilSelesaiRegisterFBerat =
                document.getElementById(
                    'hasil_selesai_register_f_berat'
                );

            const containerHukuman =
                document.getElementById('containerHukuman');

            const tambahHukuman =
                document.getElementById('btnTambahHukuman');

            const form =
                document.getElementById('registerFForm');


            /*
            |--------------------------------------------------------------------------
            | FORMAT DATE
            |--------------------------------------------------------------------------
            */

            function formatDate(date) {

                const year =
                    date.getFullYear();

                const month =
                    String(
                        date.getMonth() + 1
                    ).padStart(2, '0');

                const day =
                    String(
                        date.getDate()
                    ).padStart(2, '0');

                return `${year}-${month}-${day}`;
            }


            /*
            |--------------------------------------------------------------------------
            | PARSE DATE
            |--------------------------------------------------------------------------
            */

            function parseDate(value) {

                if (!value) {
                    return null;
                }

                const parts =
                    value.split('-');

                return new Date(
                    Number(parts[0]),
                    Number(parts[1]) - 1,
                    Number(parts[2])
                );
            }


            /*
            |--------------------------------------------------------------------------
            | TAMBAH HARI
            |--------------------------------------------------------------------------
            */

            function addDays(date, days) {

                const result =
                    new Date(date.getTime());

                result.setDate(
                    result.getDate() + days
                );

                return result;
            }


            /*
            |--------------------------------------------------------------------------
            | TAMBAH BULAN
            |--------------------------------------------------------------------------
            */

            function addMonths(date, months) {

                const result =
                    new Date(date.getTime());

                result.setMonth(
                    result.getMonth() + months
                );

                return result;
            }


            /*
            |--------------------------------------------------------------------------
            | UPDATE JENIS PELANGGARAN
            |--------------------------------------------------------------------------
            */

            function updateJenisPelanggaran() {

                const jenis =
                    jenisPelanggaran.value;

                bagianBerat.classList.add(
                    'hidden-section'
                );

                bagianSedangRingan.classList.add(
                    'hidden-section'
                );


                if (jenis === 'berat') {

                    bagianBerat.classList.remove(
                        'hidden-section'
                    );

                    return;
                }


                if (
                    jenis === 'sedang' ||
                    jenis === 'ringan'
                ) {

                    bagianSedangRingan.classList.remove(
                        'hidden-section'
                    );

                }

            }


            /*
            |--------------------------------------------------------------------------
            | HITUNG BERAT
            |--------------------------------------------------------------------------
            */

            function hitungBerat() {

                const value =
                    tanggalMulaiBerat.value;

                if (!value) {

                    hasilBerat.classList.add(
                        'hidden'
                    );

                    return;
                }

                const tanggalMulai =
                    parseDate(value);


                /*
                | TUTUPAN SUNYI 12 HARI
                */

                const selesaiTutupan =
                    addDays(
                        tanggalMulai,
                        11
                    );


                /*
                | LARANGAN DIMULAI BESOKNYA
                */

                const mulaiLarangan =
                    addDays(
                        selesaiTutupan,
                        1
                    );


                /*
                | LARANGAN 12 HARI
                */

                const selesaiLarangan =
                    addDays(
                        mulaiLarangan,
                        11
                    );


                /*
                | PEMBINAAN 30 HARI
                */

                const selesaiPembinaan =
                    addDays(
                        mulaiLarangan,
                        29
                    );


                /*
                | SELESAI REGISTER F
                | SELESAI TUTUPAN + 13 BULAN
                */

                const selesaiRegisterF =
                    addMonths(
                        selesaiTutupan,
                        13
                    );


                hasilSelesaiTutupan.value =
                    formatDate(
                        selesaiTutupan
                    );

                hasilMulaiLarangan.value =
                    formatDate(
                        mulaiLarangan
                    );

                hasilSelesaiLarangan.value =
                    formatDate(
                        selesaiLarangan
                    );

                hasilSelesaiPembinaan.value =
                    formatDate(
                        selesaiPembinaan
                    );

                hasilSelesaiRegisterFBerat.value =
                    formatDate(
                        selesaiRegisterF
                    );


                hasilBerat.classList.remove(
                    'hidden'
                );

            }


            /*
            |--------------------------------------------------------------------------
            | HITUNG SETIAP HUKUMAN
            |--------------------------------------------------------------------------
            */

            function hitungItemHukuman(item) {

                const jumlah =
                    item.querySelector(
                        'input[name="jumlah_hari[]"]'
                    );

                const tanggal =
                    item.querySelector(
                        'input[name="tanggal_mulai_hukuman[]"]'
                    );

                const hasilBox =
                    item.querySelector(
                        '.hasil-hukuman'
                    );

                /*
                | PERBAIKAN:
                | HTML menggunakan .tanggal-selesai-hukuman
                | bukan .hasil-selesai
                */

                const hasilSelesai =
                    item.querySelector(
                        '.tanggal-selesai-hukuman'
                    );


                if (
                    !jumlah ||
                    !tanggal ||
                    !hasilBox ||
                    !hasilSelesai
                ) {
                    return;
                }


                const hari =
                    parseInt(
                        jumlah.value,
                        10
                    );


                if (
                    !tanggal.value ||
                    !hari ||
                    hari < 1
                ) {

                    hasilBox.classList.add(
                        'hidden'
                    );

                    hasilSelesai.value = '';

                    return;
                }


                const tanggalMulai =
                    parseDate(
                        tanggal.value
                    );


                /*
                | HARI PERTAMA = HARI KE-1
                |
                | 1 September + 4 hari hukuman
                | = 4 September
                */

                const tanggalSelesai =
                    addDays(
                        tanggalMulai,
                        hari - 1
                    );


                hasilSelesai.value =
                    formatDate(
                        tanggalSelesai
                    );


                hasilBox.classList.remove(
                    'hidden'
                );

            }


            /*
            |--------------------------------------------------------------------------
            | PASANG EVENT KE ITEM
            |--------------------------------------------------------------------------
            */

            function pasangEventHukuman(item) {

                const jumlah =
                    item.querySelector(
                        'input[name="jumlah_hari[]"]'
                    );

                const tanggal =
                    item.querySelector(
                        'input[name="tanggal_mulai_hukuman[]"]'
                    );


                if (jumlah) {

                    jumlah.addEventListener(
                        'input',
                        function() {

                            hitungItemHukuman(
                                item
                            );

                        }
                    );

                }


                if (tanggal) {

                    tanggal.addEventListener(
                        'change',
                        function() {

                            hitungItemHukuman(
                                item
                            );

                        }
                    );

                }

            }


            /*
            |--------------------------------------------------------------------------
            | UPDATE NOMOR URUT HUKUMAN
            |--------------------------------------------------------------------------
            */

            function updateNomorHukuman() {

                const semua =
                    containerHukuman.querySelectorAll(
                        '.hukuman-item'
                    );


                semua.forEach(
                    function(item, index) {

                        const nomor =
                            item.querySelector(
                                '.nomor-hukuman'
                            );

                        const judul =
                            item.querySelector(
                                '.judul-hukuman'
                            );

                        const tombolHapus =
                            item.querySelector(
                                '.btn-hapus-hukuman'
                            );


                        if (nomor) {

                            nomor.textContent =
                                index + 1;

                        }


                        if (judul) {

                            judul.textContent =
                                'Ketentuan Hukuman ' +
                                (index + 1);

                        }


                        /*
                        | HANYA TAMPILKAN HAPUS
                        | JIKA ADA LEBIH DARI 1 ITEM
                        */

                        if (tombolHapus) {

                            if (semua.length > 1) {

                                tombolHapus.classList.remove(
                                    'hidden'
                                );

                                tombolHapus.classList.add(
                                    'flex'
                                );

                            } else {

                                tombolHapus.classList.add(
                                    'hidden'
                                );

                                tombolHapus.classList.remove(
                                    'flex'
                                );

                            }

                        }

                    }
                );

            }


            /*
            |--------------------------------------------------------------------------
            | TAMBAH HUKUMAN
            |--------------------------------------------------------------------------
            */

            tambahHukuman.addEventListener(
                'click',
                function() {

                    const itemPertama =
                        containerHukuman.querySelector(
                            '.hukuman-item'
                        );


                    if (!itemPertama) {
                        return;
                    }


                    const itemBaru =
                        itemPertama.cloneNode(
                            true
                        );


                    /*
                    | KOSONGKAN SELECT
                    */

                    const select =
                        itemBaru.querySelector(
                            'select[name="parameter_hukuman[]"]'
                        );

                    if (select) {

                        select.value = '';

                    }


                    /*
                    | KOSONGKAN JUMLAH HARI
                    */

                    const jumlah =
                        itemBaru.querySelector(
                            'input[name="jumlah_hari[]"]'
                        );

                    if (jumlah) {

                        jumlah.value = '';

                    }


                    /*
                    | KOSONGKAN TANGGAL MULAI
                    */

                    const tanggal =
                        itemBaru.querySelector(
                            'input[name="tanggal_mulai_hukuman[]"]'
                        );

                    if (tanggal) {

                        tanggal.value = '';

                    }


                    /*
                    | KOSONGKAN HASIL TANGGAL SELESAI
                    */

                    const hasilBox =
                        itemBaru.querySelector(
                            '.hasil-hukuman'
                        );

                    const hasilSelesai =
                        itemBaru.querySelector(
                            '.tanggal-selesai-hukuman'
                        );


                    if (hasilBox) {

                        hasilBox.classList.add(
                            'hidden'
                        );

                    }


                    if (hasilSelesai) {

                        hasilSelesai.value = '';

                    }


                    /*
                    | TOMBOL HAPUS HASIL CLONE
                    */

                    const tombolHapus =
                        itemBaru.querySelector(
                            '.btn-hapus-hukuman'
                        );


                    if (tombolHapus) {

                        tombolHapus.classList.remove(
                            'hidden'
                        );

                        tombolHapus.classList.add(
                            'flex'
                        );


                        tombolHapus.addEventListener(
                            'click',
                            function() {

                                itemBaru.remove();

                                updateNomorHukuman();

                            }
                        );

                    }


                    /*
                    | TAMBAHKAN ITEM
                    */

                    containerHukuman.appendChild(
                        itemBaru
                    );


                    /*
                    | PASANG EVENT
                    */

                    pasangEventHukuman(
                        itemBaru
                    );


                    /*
                    | UPDATE NOMOR
                    */

                    updateNomorHukuman();

                }
            );


            /*
            |--------------------------------------------------------------------------
            | PASANG TOMBOL HAPUS ITEM PERTAMA
            |--------------------------------------------------------------------------
            */

            containerHukuman
                .querySelectorAll(
                    '.btn-hapus-hukuman'
                )
                .forEach(
                    function(tombol) {

                        tombol.addEventListener(
                            'click',
                            function() {

                                const item =
                                    tombol.closest(
                                        '.hukuman-item'
                                    );

                                if (item) {

                                    item.remove();

                                    updateNomorHukuman();

                                }

                            }
                        );

                    }
                );


            /*
            |--------------------------------------------------------------------------
            | EVENT BERAT
            |--------------------------------------------------------------------------
            */

            tanggalMulaiBerat.addEventListener(
                'change',
                function() {

                    hitungBerat();

                }
            );


            /*
            |--------------------------------------------------------------------------
            | EVENT JENIS PELANGGARAN
            |--------------------------------------------------------------------------
            */

            jenisPelanggaran.addEventListener(
                'change',
                function() {

                    updateJenisPelanggaran();

                }
            );


            /*
            |--------------------------------------------------------------------------
            | EVENT HUKUMAN PERTAMA
            |--------------------------------------------------------------------------
            */

            const hukumanPertama =
                containerHukuman.querySelector(
                    '.hukuman-item'
                );


            if (hukumanPertama) {

                pasangEventHukuman(
                    hukumanPertama
                );

            }


            /*
            |--------------------------------------------------------------------------
            | VALIDASI SUBMIT
            |--------------------------------------------------------------------------
            */

            form.addEventListener(
                'submit',
                function(event) {

                    const jenis =
                        jenisPelanggaran.value;


                    /*
                    |=========================================================
                    | BERAT
                    |=========================================================
                    */

                    if (jenis === 'berat') {

                        if (
                            !tanggalMulaiBerat.value
                        ) {

                            event.preventDefault();

                            alert(
                                'Silakan masukkan tanggal mulai tutupan sunyi.'
                            );

                            return;
                        }

                    }


                    /*
                    |=========================================================
                    | SEDANG / RINGAN
                    |=========================================================
                    */

                    if (
                        jenis === 'sedang' ||
                        jenis === 'ringan'
                    ) {

                        const semuaHukuman =
                            containerHukuman.querySelectorAll(
                                '.hukuman-item'
                            );


                        if (
                            semuaHukuman.length === 0
                        ) {

                            event.preventDefault();

                            alert(
                                'Minimal harus ada satu ketentuan hukuman.'
                            );

                            return;
                        }


                        let valid = true;


                        semuaHukuman.forEach(
                            function(item) {

                                const parameter =
                                    item.querySelector(
                                        'select[name="parameter_hukuman[]"]'
                                    );

                                const jumlah =
                                    item.querySelector(
                                        'input[name="jumlah_hari[]"]'
                                    );

                                const tanggal =
                                    item.querySelector(
                                        'input[name="tanggal_mulai_hukuman[]"]'
                                    );


                                if (
                                    !parameter ||
                                    !parameter.value
                                ) {

                                    valid = false;

                                }


                                if (
                                    !jumlah ||
                                    !jumlah.value ||
                                    parseInt(
                                        jumlah.value,
                                        10
                                    ) < 1
                                ) {

                                    valid = false;

                                }


                                if (
                                    !tanggal ||
                                    !tanggal.value
                                ) {

                                    valid = false;

                                }

                            }
                        );


                        if (!valid) {

                            event.preventDefault();

                            alert(
                                'Setiap ketentuan hukuman wajib diisi lengkap: ketentuan hukuman, jumlah hari, dan tanggal mulai hukuman.'
                            );

                            return;
                        }

                    }

                }
            );


            /*
            |--------------------------------------------------------------------------
            | LOAD AWAL
            |--------------------------------------------------------------------------
            */

            updateJenisPelanggaran();


            /*
            | UPDATE NOMOR AWAL
            */

            updateNomorHukuman();


            if (
                jenisPelanggaran.value ===
                'berat'
            ) {

                if (
                    tanggalMulaiBerat.value
                ) {

                    hitungBerat();

                }

            }


            /*
            |--------------------------------------------------------------------------
            | HITUNG OLD VALUE UNTUK HUKUMAN
            |--------------------------------------------------------------------------
            */

            containerHukuman
                .querySelectorAll('.hukuman-item')
                .forEach(
                    function(item) {

                        hitungItemHukuman(
                            item
                        );

                    }
                );

        });
    </script>

</body>

</html>
