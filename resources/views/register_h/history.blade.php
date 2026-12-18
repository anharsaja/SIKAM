@extends('register_h.layout')
@section('title', 'Histori Register H')
@section('content')
<div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
    <div class="rounded-xl bg-slate-900 p-5 text-white shadow-sm">
        <div class="flex items-start justify-between"><div><span class="text-xs font-bold uppercase tracking-wider text-slate-400">Histori Register H</span><h2 class="mt-1 text-3xl font-extrabold">{{ number_format($records->total()) }}</h2></div><span class="rounded-lg bg-blue-600 p-2.5"><i class="fa-solid fa-file-circle-check text-lg"></i></span></div>
        <span class="mt-3 block text-[11px] text-slate-400">{{ $isAdmin ? 'Seluruh Register H yang telah selesai' : 'Register H aktif dan yang telah selesai' }}</span>
    </div>
    <div class="rounded-xl bg-slate-900 p-5 text-white shadow-sm">
        <div class="flex items-start justify-between"><div><span class="text-xs font-bold uppercase tracking-wider text-slate-400">Status Data</span><h2 class="mt-2 text-lg font-extrabold">{{ $isAdmin ? 'Selesai' : 'Aktif & Selesai' }}</h2></div><span class="rounded-lg bg-emerald-600 p-2.5"><i class="fa-solid fa-circle-check text-lg"></i></span></div>
        <span class="mt-3 block text-[11px] text-emerald-400">{{ $isAdmin ? 'Data dipindahkan otomatis setelah masa hukuman berakhir' : 'Hukuman yang sedang berlangsung dan telah selesai ditampilkan' }}</span>
    </div>
    <div class="rounded-xl bg-slate-900 p-5 text-white shadow-sm">
        <div class="flex items-start justify-between"><div><span class="text-xs font-bold uppercase tracking-wider text-slate-400">Administrasi</span><h2 class="mt-2 text-lg font-extrabold">Histori Register H</h2></div><span class="rounded-lg bg-indigo-600 p-2.5"><i class="fa-solid fa-folder-open text-lg"></i></span></div>
        <span class="mt-3 block text-[11px] text-slate-400">Arsip pelanggaran ringan dan sedang</span>
    </div>
</div>

<section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div><h2 class="text-lg font-bold text-slate-900">Histori Register H</h2><p class="mt-1 text-xs text-slate-500">{{ $isAdmin ? 'Daftar Register H yang telah selesai' : 'Daftar Register H aktif dan yang telah selesai' }}</p></div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <form method="GET" action="{{ route('register-h.history') }}" class="relative">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama WBP..." class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-4 text-xs text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:w-64">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-slate-400"></i>
                </form>
                <a href="{{ route('register-h.index') }}" class="flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-blue-700"><i class="fa-solid fa-arrow-left"></i>Register H Aktif</a>
            </div>
        </div>
    </div>
    @include('register_h.records', ['isHistory' => true])
</section>
@include('register_h.info', ['isHistory' => true])
@endsection
