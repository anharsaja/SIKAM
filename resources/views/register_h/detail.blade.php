@extends('register_h.layout')

@php
    $penaltyItems = is_array($record->rincian_hukuman) ? $record->rincian_hukuman : [];
    $totalHariHukuman = 0;
    foreach ($penaltyItems as $item) {
        $totalHariHukuman += (int) ($item['hari'] ?? 0);
    }
@endphp

@section('title', $isHistory ? 'Detail Histori Register H' : 'Detail Register H')
@section('header-title', 'Detail Register H')
@section('header-subtitle', 'Riwayat pelanggaran dan hukuman tata tertib WBP')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <div class="mb-2 flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-lg border px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider {{ $isHistory ? 'border-slate-200 bg-slate-100 text-slate-600' : 'border-blue-100 bg-blue-50 text-blue-700' }}">
                    <i class="fa-solid {{ $isHistory ? 'fa-box-archive' : 'fa-circle-check' }}"></i>
                    {{ $isHistory ? 'Data arsip' : 'Data aktif' }} · Register H
                </span>
                @if ($record->jenis_pelanggaran === 'sedang')
                    <span class="rounded-lg border border-amber-100 bg-amber-50 px-3 py-1.5 text-[10px] font-bold text-amber-700">Pelanggaran Sedang</span>
                @else
                    <span class="rounded-lg border border-blue-100 bg-blue-50 px-3 py-1.5 text-[10px] font-bold text-blue-700">Pelanggaran Ringan</span>
                @endif
            </div>
            <h2 class="text-xl font-bold text-slate-900">Detail Register H</h2>
            <p class="mt-1 text-xs text-slate-500">Data pelanggaran dan hukuman untuk <strong class="text-slate-700">{{ $record->nama_wbp }}</strong></p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ $isHistory ? route('register-h.history') : route('register-h.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-700 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-slate-800">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            @if(auth()->user()?->isAdmin() && ! $isHistory)
                <a href="{{ route('register-h.edit', $record->id) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Data
                </a>
            @endif
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600"><i class="fa-regular fa-calendar"></i></span>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Tanggal kejadian</p>
                <p class="mt-1 text-sm font-bold text-slate-900">{{ $record->tanggal_kejadian?->format('d/m/Y') ?? '—' }}</p>
            </div>
        </article>
        <article class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600"><i class="fa-solid fa-scale-balanced"></i></span>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Jumlah ketentuan</p>
                <p class="mt-1 text-sm font-bold text-slate-900">{{ count($penaltyItems) }} ketentuan</p>
            </div>
        </article>
        <article class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600"><i class="fa-solid fa-hourglass-half"></i></span>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Total masa hukuman</p>
                <p class="mt-1 text-sm font-bold text-slate-900">{{ $totalHariHukuman > 0 ? $totalHariHukuman . ' hari' : '—' }}</p>
            </div>
        </article>
        <article class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-violet-50 text-violet-600"><i class="fa-solid fa-flag-checkered"></i></span>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Selesai Register H</p>
                <p class="mt-1 text-sm font-bold text-slate-900">{{ $record->tanggal_selesai_register_h?->format('d/m/Y') ?? '—' }}</p>
            </div>
        </article>
    </div>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center gap-3 border-b border-slate-100 p-6">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600"><i class="fa-solid fa-file-lines"></i></span>
            <div>
                <h3 class="text-lg font-bold text-slate-900">Informasi kejadian</h3>
                <p class="mt-1 text-xs text-slate-500">Identitas dan kronologi pelanggaran</p>
            </div>
        </div>
        <div class="grid gap-5 p-6 sm:grid-cols-2">
            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Nama WBP</p>
                <p class="mt-1 text-sm font-semibold text-slate-800">{{ $record->nama_wbp }}</p>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Jenis pelanggaran</p>
                <p class="mt-1 text-sm font-semibold text-slate-800">{{ ucfirst($record->jenis_pelanggaran ?: 'Tidak diketahui') }}</p>
            </div>

            <details open class="group rounded-xl border border-slate-200 sm:col-span-2">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-xl bg-slate-50 px-4 py-3 text-xs font-bold text-slate-700 transition hover:bg-slate-100">
                    <span class="inline-flex items-center gap-2"><i class="fa-solid fa-align-left text-blue-600"></i> Kronologi kejadian</span>
                    <span class="inline-flex items-center gap-2 text-[10px] font-semibold text-slate-500">Tampilkan / sembunyikan <i class="fa-solid fa-chevron-down transition-transform group-open:rotate-180"></i></span>
                </summary>
                <div class="whitespace-pre-line border-t border-slate-200 p-4 text-sm leading-relaxed text-slate-700">{{ $record->kronologi ?: 'Tidak ada kronologi yang tersimpan.' }}</div>
            </details>

            <details open class="group rounded-xl border border-slate-200 sm:col-span-2">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-xl bg-slate-50 px-4 py-3 text-xs font-bold text-slate-700 transition hover:bg-slate-100">
                    <span class="inline-flex items-center gap-2"><i class="fa-solid fa-circle-info text-blue-600"></i> Keterangan tambahan</span>
                    <span class="inline-flex items-center gap-2 text-[10px] font-semibold text-slate-500">Tampilkan / sembunyikan <i class="fa-solid fa-chevron-down transition-transform group-open:rotate-180"></i></span>
                </summary>
                <div class="whitespace-pre-line border-t border-slate-200 p-4 text-sm leading-relaxed text-slate-700">{{ $record->keterangan ?: 'Tidak ada keterangan tambahan.' }}</div>
            </details>
        </div>
    </section>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 p-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-50 text-amber-600"><i class="fa-solid fa-scale-balanced"></i></span>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Rincian hukuman</h3>
                        <p class="mt-1 text-xs text-slate-500">Detail durasi dan tanggal untuk setiap ketentuan</p>
                    </div>
                </div>
                <span class="rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">{{ count($penaltyItems) }}</span>
            </div>

            <div class="space-y-4 p-6">
                @forelse ($penaltyItems as $item)
                    @php
                        $tanggalMulaiItem = !empty($item['tanggal_mulai']) ? \Illuminate\Support\Carbon::parse($item['tanggal_mulai']) : null;
                        $tanggalSelesaiItem = !empty($item['tanggal_selesai']) ? \Illuminate\Support\Carbon::parse($item['tanggal_selesai']) : null;
                    @endphp
                    <article class="rounded-xl border border-amber-100 bg-amber-50/60 p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-xs font-bold text-amber-700">{{ $loop->iteration }}</span>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800">{{ $item['nama'] ?? $item['parameter'] ?? 'Ketentuan hukuman' }}</h4>
                                    @if (!empty($item['parameter']) && !empty($item['nama']))
                                        <p class="mt-1 text-[10px] text-slate-500">Kode: {{ $item['parameter'] }}</p>
                                    @endif
                                </div>
                            </div>
                            <span class="rounded-lg border border-amber-200 bg-white px-3 py-1.5 text-xs font-bold text-amber-700">{{ (int) ($item['hari'] ?? 0) }} hari</span>
                        </div>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-lg border border-slate-200 bg-white p-3">
                                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Tanggal mulai</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800">{{ $tanggalMulaiItem?->format('d/m/Y') ?? '—' }}</p>
                            </div>
                            <div class="rounded-lg border border-slate-200 bg-white p-3">
                                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Tanggal selesai</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800">{{ $tanggalSelesaiItem?->format('d/m/Y') ?? '—' }}</p>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                        <i class="fa-solid fa-circle-info text-xl text-slate-400"></i>
                        <p class="mt-2 text-sm font-semibold text-slate-700">Rincian hukuman tidak tersedia</p>
                    </div>
                @endforelse

                @if ($record->hukuman_tata_tertib)
                    <details open class="group rounded-xl border border-slate-200">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 bg-slate-50 px-4 py-3 text-xs font-bold text-slate-700 transition hover:bg-slate-100">
                            <span class="inline-flex items-center gap-2"><i class="fa-solid fa-list-check text-amber-600"></i> Ringkasan hukuman tersimpan</span>
                            <i class="fa-solid fa-chevron-down transition-transform group-open:rotate-180"></i>
                        </summary>
                        <div class="whitespace-pre-line border-t border-slate-200 p-4 text-sm leading-relaxed text-slate-700">{{ $record->hukuman_tata_tertib }}</div>
                    </details>
                @endif
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 p-6">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600"><i class="fa-solid fa-timeline"></i></span>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Masa hukuman</h3>
                    <p class="mt-1 text-xs text-slate-500">Jadwal utama pelaksanaan</p>
                </div>
            </div>
            <div class="space-y-5 p-6">
                <div class="relative border-l-2 border-blue-100 pl-5">
                    <span class="absolute -left-[7px] top-1 h-3 w-3 rounded-full border-2 border-white bg-blue-500 ring-2 ring-blue-100"></span>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Mulai hukuman</p>
                    <p class="mt-1 text-sm font-bold text-slate-900">{{ $record->tanggal_mulai_hukuman?->format('d/m/Y') ?? '—' }}</p>
                </div>
                <div class="relative border-l-2 border-blue-100 pl-5">
                    <span class="absolute -left-[7px] top-1 h-3 w-3 rounded-full border-2 border-white bg-amber-500 ring-2 ring-amber-100"></span>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Selesai hukuman</p>
                    <p class="mt-1 text-sm font-bold text-slate-900">{{ $record->tanggal_selesai_hukuman?->format('d/m/Y') ?? '—' }}</p>
                </div>
                <div class="relative pl-5">
                    <span class="absolute -left-[7px] top-1 h-3 w-3 rounded-full border-2 border-white bg-emerald-500 ring-2 ring-emerald-100"></span>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Selesai Register H</p>
                    <p class="mt-1 text-sm font-bold text-slate-900">{{ $record->tanggal_selesai_register_h?->format('d/m/Y') ?? '—' }}</p>
                </div>
                @if ($isHistory)
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Tanggal dipindahkan ke arsip</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $record->tanggal_dipindahkan?->format('d/m/Y H:i') ?? '—' }}</p>
                    </div>
                @endif
            </div>
        </section>
    </div>

    <section class="flex items-start gap-4 rounded-xl border border-blue-100 bg-blue-50 p-6">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-blue-600 shadow-sm"><i class="fa-solid fa-circle-info"></i></span>
        <div>
            <h3 class="text-sm font-bold text-blue-900">Informasi detail Register H</h3>
            <p class="mt-1 text-xs leading-relaxed text-blue-800">
                {{ $isHistory ? 'Data ini merupakan arsip Register H.' : 'Data ini masih aktif di Register H.' }}
                Gunakan bagian rincian hukuman untuk memeriksa durasi dan tanggal masing-masing ketentuan. Kronologi dan keterangan dapat dibuka atau diringkas dengan menekan judul bagiannya.
            </p>
        </div>
    </section>
</div>
@endsection
