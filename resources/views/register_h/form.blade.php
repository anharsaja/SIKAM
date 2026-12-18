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
            'parameter' => '',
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
<div class="space-y-6">
    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('register-h.index') }}" class="transition hover:text-blue-600">Register H</a>
        <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
        <span class="font-medium text-slate-700">{{ $isEdit ? 'Edit Data' : 'Tambah Data' }}</span>
    </div>

    {{-- Form card --}}
    <div class="mx-auto w-full max-w-5xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        {{-- Form header --}}
        <div class="flex items-center gap-4 bg-slate-900 px-6 py-5 text-white">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-blue-600">
                <i class="fa-solid {{ $isEdit ? 'fa-pen-to-square' : 'fa-file-circle-plus' }} text-lg"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold">{{ $isEdit ? 'Edit Register H' : 'Form Register H' }}</h2>
                <p class="mt-0.5 text-xs text-slate-400">Lengkapi data pelanggaran WBP</p>
            </div>
        </div>

        <form id="registerHForm" method="POST" action="{{ $isEdit ? route('register-h.update', $registerH->id) : route('register-h.store') }}" class="p-6 md:p-8">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            @if ($errors->any())
                <div class="mb-6 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Data WBP --}}
            <section class="mb-8">
                <div class="mb-6 flex items-center gap-3 border-b border-slate-200 pb-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Data WBP</h3>
                        <p class="text-[10px] text-slate-400">Informasi identitas WBP</p>
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-slate-700" for="nama_wbp">
                        Nama WBP <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <i class="fa-solid fa-user absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                        <input id="nama_wbp" type="text" name="nama_wbp" required maxlength="255"
                            value="{{ old('nama_wbp', $registerH?->nama_wbp) }}"
                            placeholder="Masukkan nama WBP"
                            class="w-full rounded-lg border border-slate-200 bg-slate-50 py-3 pl-9 pr-4 text-sm text-slate-700 placeholder-slate-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </section>

            {{-- Data pelanggaran --}}
            <section class="mb-8">
                <div class="mb-6 flex items-center gap-3 border-b border-slate-200 pb-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Data Pelanggaran</h3>
                        <p class="text-[10px] text-slate-400">Informasi kejadian dan jenis pelanggaran</p>
                    </div>
                </div>

                <div class="mb-6 grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-xs font-semibold text-slate-700" for="tanggal_kejadian">
                            Tanggal Kejadian <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-regular fa-calendar absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                            <input id="tanggal_kejadian" type="date" name="tanggal_kejadian" required
                                value="{{ old('tanggal_kejadian', $registerH?->tanggal_kejadian?->format('Y-m-d')) }}"
                                class="w-full rounded-lg border border-slate-200 bg-slate-50 py-3 pl-9 pr-4 text-sm text-slate-700 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-semibold text-slate-700" for="jenis_pelanggaran">
                            Jenis Pelanggaran <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-scale-balanced absolute left-3 top-1/2 z-10 -translate-y-1/2 text-xs text-slate-400"></i>
                            <select id="jenis_pelanggaran" name="jenis_pelanggaran" required class="w-full appearance-none rounded-lg border border-slate-200 bg-slate-50 py-3 pl-9 pr-10 text-sm text-slate-700 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Pilih Tingkat Pelanggaran</option>
                                <option value="ringan" @selected(old('jenis_pelanggaran', $registerH?->jenis_pelanggaran) === 'ringan')>Pelanggaran Ringan</option>
                                <option value="sedang" @selected(old('jenis_pelanggaran', $registerH?->jenis_pelanggaran) === 'sedang')>Pelanggaran Sedang</option>
                            </select>
                            <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                        </div>
                        <p class="mt-1.5 text-[10px] text-slate-400">Pilih tingkat pelanggaran ringan atau sedang.</p>
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-slate-700" for="kronologi">
                        Kronologi Kejadian <span class="text-red-500">*</span>
                    </label>
                    <textarea id="kronologi" name="kronologi" rows="6" required
                        placeholder="Masukkan kronologi kejadian secara lengkap"
                        class="w-full resize-y rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('kronologi', $registerH?->kronologi) }}</textarea>
                </div>
            </section>

            {{-- Rincian hukuman --}}
            <section class="mb-8 rounded-xl border border-amber-100 bg-amber-50 p-6">
                <div class="mb-6 flex items-start gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-600">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-amber-800">Ketentuan Hukuman</h3>
                        <p class="mt-1 text-[10px] text-amber-600">Tambahkan satu atau lebih ketentuan hukuman. Setiap ketentuan memiliki jumlah hari dan tanggal mulai masing-masing.</p>
                    </div>
                </div>

                <div id="penaltyRows" class="space-y-5">
                    @foreach ($penaltyItems as $index => $item)
                        <div class="penalty-row relative rounded-xl border border-amber-200 bg-white p-5">
                            <div class="mb-5 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-amber-100 text-xs font-bold text-amber-700">{{ $index + 1 }}</span>
                                    <span class="penalty-title text-xs font-bold text-slate-700">Ketentuan Hukuman {{ $index + 1 }}</span>
                                </div>
                            </div>

                            <div class="mb-5">
                                <label class="block text-xs font-semibold text-slate-700">
                                    Ketentuan Hukuman <span class="text-red-500">*</span>
                                    <div class="relative mt-2">
                                        <i class="fa-solid fa-list-check absolute left-3 top-1/2 z-10 -translate-y-1/2 text-xs text-slate-400"></i>
                                        <select name="parameter_hukuman[]" required class="w-full appearance-none rounded-lg border border-amber-200 bg-white py-3 pl-9 pr-10 text-sm text-slate-700 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400">
                                            <option value="">Pilih Ketentuan Hukuman</option>
                                            @foreach ([
                                                'kunjungan' => 'Tidak mendapat kunjungan',
                                                'wartel' => 'Tidak diperbolehkan menggunakan wartel',
                                                'koperasi' => 'Tidak diperbolehkan belanja koperasi',
                                                'larangan_kunjungan_wartel_koperasi' => 'Tidak diperbolehkan wartel, menerima kunjungan, dan belanja koperasi',
                                                'kebersihan' => 'Melaksanakan pembinaan kebersihan',
                                                'sel_pengasingan' => 'Dimasukan ke dalam sel pengasingan',
                                            ] as $value => $label)
                                                <option value="{{ $value }}" @selected(($item['parameter'] ?? '') === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                    </div>
                                </label>
                            </div>

                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                <label class="block text-xs font-semibold text-slate-700">
                                    Jumlah Hari Hukuman <span class="text-red-500">*</span>
                                    <div class="relative mt-2">
                                        <i class="fa-solid fa-hashtag absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                        <input type="number" name="jumlah_hari[]" min="1" required
                                            value="{{ $item['hari'] ?? '' }}" placeholder="Masukkan jumlah hari"
                                            class="penalty-days w-full rounded-lg border border-amber-200 bg-white py-3 pl-9 pr-4 text-sm text-slate-700 placeholder-slate-400 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400">
                                    </div>
                                </label>

                                <label class="block text-xs font-semibold text-slate-700">
                                    Tanggal Mulai Hukuman <span class="text-red-500">*</span>
                                    <div class="relative mt-2">
                                        <i class="fa-regular fa-calendar absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                        <input type="date" name="tanggal_mulai_hukuman[]" required
                                            value="{{ $item['tanggal_mulai'] ?? '' }}"
                                            class="penalty-start w-full rounded-lg border border-amber-200 bg-white py-3 pl-9 pr-4 text-sm text-slate-700 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400">
                                    </div>
                                </label>
                            </div>

                            <div class="penalty-end mt-5 hidden rounded-lg border border-emerald-100 bg-emerald-50 p-4 text-xs font-semibold text-emerald-700" aria-live="polite"></div>

                            <button type="button" class="remove-penalty mt-4 hidden items-center gap-2 text-xs font-semibold text-red-600 hover:text-red-700 {{ $loop->first ? '' : 'flex' }}">
                                <i class="fa-solid fa-trash"></i> Hapus Ketentuan
                            </button>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="addPenalty"
                    class="mt-5 flex w-full items-center justify-center gap-2 rounded-lg border-2 border-dashed border-amber-300 py-3 text-xs font-semibold text-amber-700 transition hover:border-amber-400 hover:bg-amber-100">
                    <i class="fa-solid fa-plus"></i> Tambah Ketentuan Hukuman
                </button>
            </section>

            {{-- Keterangan --}}
            <section class="mb-8">
                <div class="mb-6 flex items-center gap-3 border-b border-slate-200 pb-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Keterangan</h3>
                        <p class="text-[10px] text-slate-400">Informasi tambahan mengenai Register H</p>
                    </div>
                </div>

                <textarea id="keterangan" name="keterangan" rows="4"
                    placeholder="Masukkan keterangan tambahan jika diperlukan"
                    class="w-full resize-y rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('keterangan', $registerH?->keterangan) }}</textarea>
            </section>

            {{-- Actions --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('register-h.index') }}"
                    class="flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-5 py-3 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                    <i class="fa-solid fa-arrow-left"></i> Batal
                </a>
                <button type="submit"
                    class="flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    <i class="fa-solid fa-floppy-disk"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Register H' }}
                </button>
            </div>
        </form>
    </div>

    {{-- Information card --}}
    <div class="mx-auto w-full max-w-5xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-start gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                <i class="fa-solid fa-circle-info"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Informasi Register H</h3>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">
                    Field yang bertanda <span class="font-semibold text-red-500">*</span> wajib diisi. Register H khusus digunakan untuk
                    <strong>Pelanggaran Ringan dan Sedang</strong>. Setiap ketentuan hukuman dapat ditambahkan secara terpisah beserta jumlah hari dan tanggal mulai sendiri.
                </p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <span class="rounded-lg border border-blue-100 bg-blue-50 px-3 py-1.5 text-[10px] font-semibold text-blue-700"><i class="fa-solid fa-circle mr-1"></i>Pelanggaran Ringan</span>
                    <span class="rounded-lg border border-amber-100 bg-amber-50 px-3 py-1.5 text-[10px] font-semibold text-amber-700"><i class="fa-solid fa-circle mr-1"></i>Pelanggaran Sedang</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
