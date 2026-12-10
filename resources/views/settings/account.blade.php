<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun - SIKAM</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
<div class="flex min-h-screen">
    @include('layouts.sidebar')
    <div class="min-w-0 flex-1 overflow-x-hidden">
        <header class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-700 bg-slate-900 px-6 py-4 sm:px-8">
            <div><h1 class="text-2xl font-bold text-white">Pengaturan Akun</h1><p class="mt-0.5 text-sm text-slate-400">Kelola identitas dan keamanan akun Anda</p></div>
            <div class="hidden text-right sm:block"><strong class="block text-sm text-white">{{ now()->translatedFormat('d F Y') }}</strong><span class="block text-[11px] text-slate-400">{{ now()->translatedFormat('l') }}</span></div>
        </header>
        <main class="space-y-6 p-6 sm:p-8">
            @if (session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"><i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><i class="fa-solid fa-circle-exclamation mr-2"></i>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            @endif

            <div class="mx-auto w-full max-w-5xl space-y-6">
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center gap-4 bg-slate-900 px-6 py-5 text-white">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-blue-600"><i class="fa-solid fa-user-gear text-lg"></i></div>
                        <div><h2 class="text-lg font-bold">Informasi Akun</h2><p class="mt-0.5 text-xs text-slate-400">Ubah username, identitas, alamat, atau password</p></div>
                    </div>
                    <form method="POST" action="{{ route('settings.account.update') }}" class="p-6 md:p-8">
                        @csrf @method('PUT')
                        <section class="mb-8">
                            <div class="mb-6 flex items-center gap-3 border-b border-slate-200 pb-3"><div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600"><i class="fa-solid fa-user"></i></div><div><h3 class="text-sm font-bold text-slate-900">Data Akun</h3><p class="text-[10px] text-slate-400">Informasi akun pribadi</p></div></div>
                            <div class="grid gap-5 md:grid-cols-2">
                                <label class="block text-xs font-semibold text-slate-700">Username <span class="text-red-500">*</span><input class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" type="text" name="username" value="{{ old('username', $user->username) }}" required maxlength="100"></label>
                                <label class="block text-xs font-semibold text-slate-700">Nama Lengkap <span class="text-red-500">*</span><input class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" type="text" name="fullname" value="{{ old('fullname', $user->fullname) }}" required maxlength="255"></label>
                                <label class="block text-xs font-semibold text-slate-700">Email <span class="text-red-500">*</span><input class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255"></label>
                                <label class="block text-xs font-semibold text-slate-700">Alamat<textarea class="mt-2 min-h-24 w-full resize-y rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" name="address" maxlength="255">{{ old('address', $user->address) }}</textarea></label>
                            </div>
                        </section>

                        <section class="mb-8 rounded-xl border border-amber-100 bg-amber-50 p-6">
                            <div class="mb-6 flex items-start gap-4"><div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700"><i class="fa-solid fa-lock"></i></div><div><h3 class="text-sm font-bold text-amber-800">Ganti Password</h3><p class="mt-1 text-[10px] text-amber-600">Kosongkan seluruh field password jika tidak ingin mengubah password.</p></div></div>
                            <div class="grid gap-5 md:grid-cols-3">
                                <label class="block text-xs font-semibold text-slate-700">Password Lama<input class="mt-2 w-full rounded-lg border border-amber-200 bg-white px-4 py-3 text-sm outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20" type="password" name="current_password" autocomplete="current-password"></label>
                                <label class="block text-xs font-semibold text-slate-700">Password Baru<input class="mt-2 w-full rounded-lg border border-amber-200 bg-white px-4 py-3 text-sm outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20" type="password" name="password" autocomplete="new-password"></label>
                                <label class="block text-xs font-semibold text-slate-700">Konfirmasi Password Baru<input class="mt-2 w-full rounded-lg border border-amber-200 bg-white px-4 py-3 text-sm outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20" type="password" name="password_confirmation" autocomplete="new-password"></label>
                            </div>
                        </section>
                        <div class="flex justify-end gap-3 border-t border-slate-200 pt-6"><a href="{{ auth()->user()->isAdmin() ? route('dashboard') : route('register-f.history') }}" class="rounded-lg border border-slate-200 bg-white px-5 py-3 text-xs font-semibold text-slate-600">Kembali</a><button type="submit" class="flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-xs font-semibold text-white hover:bg-blue-700"><i class="fa-solid fa-floppy-disk"></i>Simpan Pengaturan</button></div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
