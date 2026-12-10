<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - SIKAM</title>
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
                <p class="mt-3 text-sm leading-7 text-slate-300">Daftar sebagai pengguna untuk melihat riwayat Register F, Register H, dan Mapenalink.</p>
            </div>
        </section>
        <section class="flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-2xl font-bold text-slate-900">Registrasi Akun</h2>
                <p class="mt-1 text-sm text-slate-500">Akun baru memiliki akses lihat pada halaman history.</p>
                @if ($errors->any())
                    <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><div class="font-semibold">Periksa kembali data berikut:</div>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
                @endif
                <form action="{{ route('register.store') }}" method="POST" class="mt-6 grid gap-5 sm:grid-cols-2">
                    @csrf
                    <label class="block text-xs font-semibold text-slate-700">Username *<input type="text" name="username" value="{{ old('username') }}" required maxlength="100" placeholder="contoh: petugas1" class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></label>
                    <label class="block text-xs font-semibold text-slate-700">Nama Lengkap *<input type="text" name="fullname" value="{{ old('fullname') }}" required maxlength="255" placeholder="Nama lengkap" class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></label>
                    <label class="block text-xs font-semibold text-slate-700 sm:col-span-2">Email *<input type="email" name="email" value="{{ old('email') }}" required maxlength="255" placeholder="nama@email.com" class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></label>
                    <label class="block text-xs font-semibold text-slate-700">Password *<input type="password" name="password" required minlength="4" autocomplete="new-password" class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></label>
                    <label class="block text-xs font-semibold text-slate-700">Konfirmasi Password *<input type="password" name="password_confirmation" required minlength="4" autocomplete="new-password" class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></label>
                    <label class="block text-xs font-semibold text-slate-700 sm:col-span-2">Alamat (opsional)<textarea name="address" rows="3" maxlength="255" placeholder="Alamat pengguna" class="mt-2 w-full resize-y rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('address') }}</textarea></label>
                    <div class="flex flex-col-reverse gap-3 sm:col-span-2 sm:flex-row sm:justify-end">
                        <a href="{{ route('login') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-3 text-center text-xs font-semibold text-slate-700">Sudah punya akun</a>
                        <button type="submit" class="rounded-lg bg-blue-600 px-5 py-3 text-xs font-bold text-white hover:bg-blue-700"><i class="fa-solid fa-user-plus mr-2"></i>Daftar</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
