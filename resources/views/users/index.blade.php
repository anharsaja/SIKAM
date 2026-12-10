<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - SIKAM</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased" data-open-add-user="{{ $errors->any() && old('username') ? 'true' : 'false' }}">
<div class="flex min-h-screen">
    @include('layouts.sidebar')
    <div class="min-w-0 flex-1 overflow-x-hidden">
        <header class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-700 bg-slate-900 px-6 py-4 sm:px-8">
            <div><h1 class="text-2xl font-bold text-white">Manajemen User</h1><p class="mt-0.5 text-sm text-slate-400">Kelola akun administrator dan pengguna</p></div>
            <div class="hidden text-right sm:block"><strong class="block text-sm text-white">{{ now()->translatedFormat('d F Y') }}</strong><span class="block text-[11px] text-slate-400">{{ now()->translatedFormat('l') }}</span></div>
        </header>
        <main class="space-y-6 p-6 sm:p-8">
            @if (session('success'))<div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"><i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><i class="fa-solid fa-circle-exclamation mr-2"></i>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif

            <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)]">
                <section class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-col gap-4 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div><h2 class="text-sm font-bold text-slate-900">Daftar User</h2><p class="mt-1 text-[10px] text-slate-400">Total {{ $users->total() }} akun terdaftar</p></div>
                        <div class="flex flex-col gap-3 sm:flex-row">
                            <form method="GET" action="{{ route('users.index') }}" class="relative"><i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i><input name="search" value="{{ $search }}" placeholder="Cari username atau nama" class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3 text-xs sm:w-64"></form>
                            <button type="button" id="openAddUserModal" class="flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-700"><i class="fa-solid fa-plus"></i>Tambah User Baru</button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[780px] text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500"><tr><th class="px-5 py-3 font-semibold">User</th><th class="px-5 py-3 font-semibold">Username</th><th class="px-5 py-3 font-semibold">Email</th><th class="px-5 py-3 font-semibold">Role</th><th class="px-5 py-3 text-center font-semibold">Aksi</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">
                            @forelse($users as $user)
                                <tr class="align-top"><td class="px-5 py-4"><strong class="block text-slate-800">{{ $user->fullname }}</strong><span class="text-[10px] text-slate-400">{{ $user->address ?: 'Alamat belum diisi' }}</span></td><td class="px-5 py-4 font-semibold text-slate-700">{{ $user->username }}</td><td class="px-5 py-4 text-slate-600">{{ $user->email }}</td><td class="px-5 py-4"><span class="rounded px-2 py-1 text-[10px] font-bold {{ $user->isAdmin() ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600' }}">{{ strtoupper($user->role) }}</span></td><td class="px-5 py-4"><div class="flex justify-center gap-2"><details class="relative"><summary class="flex h-8 w-8 cursor-pointer list-none items-center justify-center rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100" title="Edit"><i class="fa-solid fa-pen"></i></summary><div class="absolute right-0 z-20 mt-2 w-[340px] rounded-xl border border-slate-200 bg-white p-4 shadow-xl"><h3 class="mb-3 text-sm font-bold">Edit {{ $user->username }}</h3><form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-3">@csrf @method('PUT')<label class="block text-[10px] font-semibold">Username<input name="username" value="{{ $user->username }}" required class="mt-1 w-full rounded border border-slate-200 px-3 py-2"></label><label class="block text-[10px] font-semibold">Nama Lengkap<input name="fullname" value="{{ $user->fullname }}" required class="mt-1 w-full rounded border border-slate-200 px-3 py-2"></label><label class="block text-[10px] font-semibold">Email<input type="email" name="email" value="{{ $user->email }}" required class="mt-1 w-full rounded border border-slate-200 px-3 py-2"></label><label class="block text-[10px] font-semibold">Alamat<input name="address" value="{{ $user->address }}" class="mt-1 w-full rounded border border-slate-200 px-3 py-2"></label><label class="block text-[10px] font-semibold">Role<select name="role" class="mt-1 w-full rounded border border-slate-200 px-3 py-2"><option value="user" @selected($user->role === 'user')>User</option><option value="admin" @selected($user->role === 'admin')>Admin</option></select></label><label class="block text-[10px] font-semibold">Password Baru (opsional)<input type="password" name="password" class="mt-1 w-full rounded border border-slate-200 px-3 py-2"></label><label class="block text-[10px] font-semibold">Konfirmasi Password<input type="password" name="password_confirmation" class="mt-1 w-full rounded border border-slate-200 px-3 py-2"></label><button class="w-full rounded-lg bg-blue-600 py-2 text-xs font-bold text-white">Simpan</button></form></div></details>@if(! auth()->user()->is($user))<form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">@csrf @method('DELETE')<button class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-700 hover:bg-red-100" title="Hapus"><i class="fa-solid fa-trash"></i></button></form>@endif</div></td></tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">Tidak ada user ditemukan.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($users->hasPages())<div class="border-t border-slate-200 px-5 py-4">{{ $users->links() }}</div>@endif
                </section>
            </div>
        </main>
    </div>
</div>

<div id="addUserModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/60 p-4" aria-modal="true" role="dialog">
    <div class="max-h-[calc(100vh-2rem)] w-full max-w-xl overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex items-center justify-between bg-slate-900 px-5 py-4 text-white">
            <div class="flex items-center gap-3"><div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600"><i class="fa-solid fa-user-plus"></i></div><div><h2 class="text-sm font-bold">Tambah User Baru</h2><p class="text-[10px] text-slate-400">Buat akun administrator atau pengguna</p></div></div>
            <button type="button" id="closeAddUserModal" class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form action="{{ route('users.store') }}" method="POST" class="grid gap-4 p-5 sm:grid-cols-2">
            @csrf
            <label class="block text-xs font-semibold text-slate-700">Username *<input name="username" value="{{ old('username') }}" required maxlength="100" class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500"></label>
            <label class="block text-xs font-semibold text-slate-700">Nama Lengkap *<input name="fullname" value="{{ old('fullname') }}" required maxlength="255" class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500"></label>
            <label class="block text-xs font-semibold text-slate-700 sm:col-span-2">Email *<input type="email" name="email" value="{{ old('email') }}" required maxlength="255" class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500"></label>
            <label class="block text-xs font-semibold text-slate-700 sm:col-span-2">Alamat<textarea name="address" rows="2" maxlength="255" class="mt-2 w-full resize-y rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500">{{ old('address') }}</textarea></label>
            <label class="block text-xs font-semibold text-slate-700">Role *<select name="role" required class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm"><option value="user" @selected(old('role', 'user') === 'user')>User</option><option value="admin" @selected(old('role') === 'admin')>Admin</option></select></label>
            <div></div>
            <label class="block text-xs font-semibold text-slate-700">Password *<input type="password" name="password" required minlength="4" class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500"></label>
            <label class="block text-xs font-semibold text-slate-700">Konfirmasi Password *<input type="password" name="password_confirmation" required minlength="4" class="mt-2 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500"></label>
            <div class="flex flex-col-reverse gap-3 sm:col-span-2 sm:flex-row sm:justify-end"><button type="button" id="cancelAddUserModal" class="rounded-lg border border-slate-300 px-5 py-3 text-xs font-semibold text-slate-700">Batal</button><button type="submit" class="flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-xs font-bold text-white hover:bg-blue-700"><i class="fa-solid fa-plus"></i>Tambah User</button></div>
        </form>
    </div>
</div>
</body>
</html>
