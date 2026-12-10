<section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="flex items-start gap-4">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
            <i class="fa-solid fa-circle-info"></i>
        </div>
        <div>
            <h2 class="text-sm font-bold text-slate-900">Informasi {{ $isHistory ? 'Histori ' : '' }}Register H</h2>
            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                {{ $isHistory ? 'Halaman ini menampilkan arsip Register H yang telah selesai berdasarkan tanggal selesai hukuman.' : 'Halaman ini menampilkan Register H yang masih aktif. Masa hukuman dan tanggal selesai dihitung berdasarkan setiap rincian hukuman.' }}
                Register H khusus untuk pelanggaran ringan dan sedang; pelanggaran berat dikelola di Register F.
            </p>
            <div class="mt-4 flex flex-wrap gap-3">
                <span class="rounded-lg border border-blue-100 bg-blue-50 px-3 py-1.5 text-[10px] font-semibold text-blue-700"><i class="fa-solid fa-circle mr-1"></i>Pelanggaran Ringan</span>
                <span class="rounded-lg border border-amber-100 bg-amber-50 px-3 py-1.5 text-[10px] font-semibold text-amber-700"><i class="fa-solid fa-circle mr-1"></i>Pelanggaran Sedang</span>
                <span class="rounded-lg border border-emerald-100 bg-emerald-50 px-3 py-1.5 text-[10px] font-semibold text-emerald-700"><i class="fa-solid fa-circle-check mr-1"></i>{{ $isHistory ? 'Selesai' : 'Sedang Berjalan' }}</span>
            </div>
        </div>
    </div>
</section>
