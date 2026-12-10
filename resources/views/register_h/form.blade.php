@extends('register_h.layout')

@php
    $isEdit = $registerH !== null;
    $oldParameters = old('parameter_hukuman');
    if (is_array($oldParameters)) {
        $oldDays = old('jumlah_hari', []);
        $oldDates = old('tanggal_mulai_hukuman', []);
        $penaltyItems = [];
        foreach ($oldParameters as $i => $parameter) {
            $penaltyItems[] = [
                'parameter' => $parameter,
                'hari' => $oldDays[$i] ?? '',
                'tanggal_mulai' => $oldDates[$i] ?? '',
            ];
        }
    } else {
        $penaltyItems = $registerH?->rincian_hukuman ?: [[
            'parameter' => 'kunjungan',
            'hari' => '',
            'tanggal_mulai' => '',
        ]];
    }
@endphp

@section('title', $isEdit ? 'Edit Register H' : 'Tambah Register H')

@push('head')
    <script src="{{ asset('js/register-h-form.js') }}" defer></script>
@endpush

@section('content')
<div class="mx-auto w-full max-w-5xl space-y-6">
    <div class="flex items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('register-h.index') }}" class="transition hover:text-blue-600">Register H</a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
        <span class="font-medium text-slate-700">{{ $isEdit ? 'Edit Data' : 'Tambah Data' }}</span>
    </div>

    <div class="flex items-center gap-4 rounded-xl bg-slate-900 px-6 py-5 text-white shadow-sm">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-blue-600"><i class="fa-solid fa-file-circle-plus text-lg"></i></div>
        <div><h2 class="text-lg font-bold">Form Register H</h2><p class="mt-0.5 text-xs text-slate-400">Lengkapi data pelanggaran ringan atau sedang</p></div>
        <a href="{{ route('register-h.index') }}" class="ml-auto rounded-lg bg-slate-800 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-slate-700">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
            <div>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        </div>
    @endif

    <form id="registerHForm" method="POST" action="{{ $isEdit ? route('register-h.update', $registerH->id) : route('register-h.store') }}" class="space-y-6">
        @csrf
        @if ($isEdit) @method('PUT') @endif
        <section class="panel-card">
            <h2 class="section-title border-b border-slate-200 pb-3">Data kejadian</h2>
            <div class="grid gap-5 md:grid-cols-2">
                <label class="form-label">Nama WBP
                    <input class="form-input" name="nama_wbp" value="{{ old('nama_wbp', $registerH?->nama_wbp) }}" required maxlength="255">
                </label>
                <label class="form-label">Tanggal kejadian
                    <input class="form-input" type="date" name="tanggal_kejadian" value="{{ old('tanggal_kejadian', $registerH?->tanggal_kejadian?->format('Y-m-d')) }}" required>
                </label>
                <label class="form-label">Jenis pelanggaran
                    <select class="form-input" name="jenis_pelanggaran" required>
                        <option value="">Pilih tingkat pelanggaran</option>
                        <option value="ringan" @selected(old('jenis_pelanggaran', $registerH?->jenis_pelanggaran) === 'ringan')>Pelanggaran ringan</option>
                        <option value="sedang" @selected(old('jenis_pelanggaran', $registerH?->jenis_pelanggaran) === 'sedang')>Pelanggaran sedang</option>
                    </select>
                </label>
                <label class="form-label md:row-span-2">Kronologi
                    <textarea class="form-input min-h-32" name="kronologi" rows="4">{{ old('kronologi', $registerH?->kronologi) }}</textarea>
                </label>
                <label class="form-label md:col-span-1">Keterangan
                    <textarea class="form-input min-h-24" name="keterangan" rows="3">{{ old('keterangan', $registerH?->keterangan) }}</textarea>
                </label>
            </div>
        </section>

        <section class="panel-card">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-4">
                <div>
                    <h2 class="section-title mb-1">Rincian hukuman</h2>
                    <p class="text-xs text-slate-500">Tiap ketentuan memiliki jumlah hari dan tanggal mulai sendiri.</p>
                </div>
                <button type="button" id="addPenalty" class="rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-blue-700"><i class="fa-solid fa-plus mr-1"></i>Tambah hukuman</button>
            </div>
            <div id="penaltyRows" class="space-y-4">
                @foreach ($penaltyItems as $index => $item)
                    <div class="penalty-row rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <div class="mb-3 flex items-center justify-between">
                            <h3 class="penalty-title text-sm font-semibold text-slate-800">Hukuman {{ $index + 1 }}</h3>
                            <button type="button" class="remove-penalty rounded px-2 py-1 text-xs font-semibold text-red-600 hover:bg-red-50 {{ $loop->first ? 'invisible' : '' }}">Hapus</button>
                        </div>
                        <div class="grid gap-4 md:grid-cols-3">
                            <label class="form-label">Ketentuan
                                <select class="form-input" name="parameter_hukuman[]" required>
                                    <option value="">Pilih hukuman</option>
                                    @foreach ([
                                        'kunjungan' => 'Tidak mendapat kunjungan',
                                        'wartel' => 'Tidak diperbolehkan menggunakan wartel',
                                        'koperasi' => 'Tidak diperbolehkan belanja koperasi',
                                        'larangan_kunjungan_wartel_koperasi' => 'Larangan kunjungan, wartel, dan koperasi',
                                        'kebersihan' => 'Pembinaan kebersihan',
                                    ] as $value => $label)
                                        <option value="{{ $value }}" @selected(($item['parameter'] ?? '') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="form-label">Jumlah hari
                                <input class="form-input penalty-days" type="number" name="jumlah_hari[]" min="1" value="{{ $item['hari'] ?? '' }}" required>
                            </label>
                            <label class="form-label">Tanggal mulai
                                <input class="form-input penalty-start" type="date" name="tanggal_mulai_hukuman[]" value="{{ $item['tanggal_mulai'] ?? '' }}" required>
                            </label>
                        </div>
                        <p class="penalty-end mt-3 text-xs font-semibold text-emerald-700" aria-live="polite"></p>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="flex justify-end gap-3">
            <a href="{{ route('register-h.index') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-3 text-xs font-semibold text-slate-700">Batal</a>
            <button class="rounded-lg bg-blue-600 px-6 py-3 text-xs font-bold text-white shadow hover:bg-blue-700" type="submit">{{ $isEdit ? 'Simpan perubahan' : 'Simpan Register H' }}</button>
        </div>
    </form>
</div>
@endsection
