<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIKAM</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <main class="grid min-h-screen lg:grid-cols-2">
        <section class="hidden items-center justify-center bg-slate-900 p-12 text-white lg:flex">
            <div class="max-w-md">
                <div class="mb-6 flex h-20 w-20 items-center justify-center rounded-2xl bg-blue-600 text-4xl shadow-xl"><i class="fa-solid fa-shield-halved"></i></div>
                <h1 class="text-4xl font-bold">SIKAM</h1>
                <p class="mt-3 text-sm leading-7 text-slate-300">Sistem Informasi Keamanan dan Ketertiban.<br>Kelola data pelanggaran dan riwayat tata tertib WBP.</p>
            </div>
        </section>
        <section class="flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="mb-8 flex items-center gap-4 lg:hidden">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-600 text-xl text-white"><i class="fa-solid fa-shield-halved"></i></div>
                    <div><h1 class="text-xl font-bold text-slate-900">SIKAM</h1><p class="text-[10px] text-slate-500">Sistem Informasi Keamanan dan Ketertiban</p></div>
                </div>
                <h2 class="text-2xl font-bold text-slate-900">Masuk ke SIKAM</h2>
                <p class="mt-1 text-sm text-slate-500">Gunakan akun administrator atau pengguna.</p>

                @if ($errors->any())
                    <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    <label class="block text-xs font-semibold text-slate-700">Username
                        <div class="relative mt-2"><i class="fa-solid fa-user absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i><input type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="Masukkan username" class="w-full rounded-lg border border-slate-200 bg-slate-50 py-3 pl-9 pr-4 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></div>
                    </label>
                    <label class="block text-xs font-semibold text-slate-700">Password
                        <div class="relative mt-2"><i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i><input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password" class="w-full rounded-lg border border-slate-200 bg-slate-50 py-3 pl-9 pr-4 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></div>
                    </label>
                    <label class="flex items-center gap-2 text-xs text-slate-600"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-blue-600"> Ingat saya</label>
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-blue-700"><i class="fa-solid fa-right-to-bracket"></i> Masuk</button>
                </form>
                <p class="mt-6 text-center text-xs text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-700">Daftar sekarang</a></p>
            </div>
        </section>
    </main>
</body>
</html>
