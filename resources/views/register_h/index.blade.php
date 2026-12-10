@extends('register_h.layout')
@section('title', 'Register H Aktif')
@section('content')
<div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
    <div class="rounded-xl bg-slate-900 p-5 text-white shadow-sm">
        <div class="flex items-start justify-between"><div><span class="text-xs font-bold uppercase tracking-wider text-slate-400">Register H Aktif</span><h2 class="mt-1 text-3xl font-extrabold">{{ number_format($activeCount) }}</h2></div><span class="rounded-lg bg-blue-600 p-2.5"><i class="fa-solid fa-file-circle-exclamation text-lg"></i></span></div>
        <span class="mt-3 block text-[11px] text-slate-400">Pelanggaran ringan dan sedang yang masih aktif</span>
    </div>
    <div class="rounded-xl bg-slate-900 p-5 text-white shadow-sm">
        <div class="flex items-start justify-between"><div><span class="text-xs font-bold uppercase tracking-wider text-slate-400">Status Data</span><h2 class="mt-2 text-lg font-extrabold">Aktif</h2></div><span class="rounded-lg bg-emerald-600 p-2.5"><i class="fa-solid fa-circle-check text-lg"></i></span></div>
        <span class="mt-3 block text-[11px] text-emerald-400">Status ditentukan dari tanggal selesai hukuman</span>
    </div>
    <div class="rounded-xl bg-slate-900 p-5 text-white shadow-sm">
        <div class="flex items-start justify-between"><div><span class="text-xs font-bold uppercase tracking-wider text-slate-400">Administrasi</span><h2 class="mt-2 text-lg font-extrabold">Register H</h2></div><span class="rounded-lg bg-indigo-600 p-2.5"><i class="fa-solid fa-folder-open text-lg"></i></span></div>
        <span class="mt-3 block text-[11px] text-slate-400">{{ number_format($historyCount) }} data sudah masuk histori</span>
    </div>
</div>

<section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div><h2 class="text-lg font-bold text-slate-900">Data Register H</h2><p class="mt-1 text-xs text-slate-500">Daftar Register H yang masih aktif</p></div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <form method="GET" action="{{ route('register-h.index') }}" class="relative">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama WBP..." class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-4 text-xs text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:w-64">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-slate-400"></i>
                </form>
                <a href="{{ route('register-h.create') }}" class="flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-blue-700"><i class="fa-solid fa-plus"></i>Tambah Register H</a>
            </div>
        </div>
    </div>
    @include('register_h.records', ['isHistory' => false])
</section>
@include('register_h.info', ['isHistory' => false])
@endsection
