<div class="overflow-x-auto">
    <table class="w-full min-w-275 text-left text-xs text-slate-600">
        <thead class="border-b border-slate-200 bg-slate-50 text-[10px] font-semibold uppercase text-slate-700">
            <tr>
                <th class="p-4">No</th>
                <th class="p-4">Nama WBP</th>
                <th class="p-4">Jenis Pelanggaran</th>
                <th class="p-4">Kronologi Kejadian</th>
                <th class="p-4">Tanggal Kejadian</th>
                <th class="p-4">Masa Hukuman</th>
                <th class="p-4">Selesai Register H</th>
                <th class="p-4">Status</th>
                <th class="p-4">Keterangan</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($records as $index => $record)
                <tr class="hover:bg-slate-50">
                    <td class="p-4">{{ $records->firstItem() + $index }}</td>
                    <td class="p-4 font-semibold text-slate-800">{{ $record->nama_wbp }}</td>
                    <td class="p-4"><span class="rounded px-2 py-1 text-[10px] font-bold {{ $record->jenis_pelanggaran === 'sedang' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700' }}">{{ ucfirst($record->jenis_pelanggaran ?: 'tidak diketahui') }}</span></td>
                    <td class="max-w-xs whitespace-pre-line p-4">{{ \Illuminate\Support\Str::limit($record->kronologi ?: '—', 100) }}</td>
                    <td class="whitespace-nowrap p-4">{{ $record->tanggal_kejadian?->format('d/m/Y') ?? '—' }}</td>
                    <td class="whitespace-nowrap p-4">{{ $record->tanggal_mulai_hukuman?->format('d/m/Y') ?? '—' }}<br><span class="text-slate-400">s/d</span> {{ $record->tanggal_selesai_hukuman?->format('d/m/Y') ?? '—' }}</td>
                    <td class="whitespace-nowrap p-4">{{ $record->tanggal_selesai_register_h?->format('d/m/Y') ?? '—' }}</td>
                    @php $recordIsHistory = isset($record->_is_history) ? (bool) $record->_is_history : $isHistory; @endphp
                    <td class="p-4"><span class="rounded px-2 py-1 text-[10px] font-semibold {{ $recordIsHistory ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ $recordIsHistory ? 'Selesai' : 'Sedang Berlangsung' }}</span>@if ($recordIsHistory)<div class="mt-1 whitespace-nowrap text-[10px] text-slate-400">{{ $record->tanggal_dipindahkan?->format('d/m/Y H:i') ?? '—' }}</div>@endif</td>
                    <td class="max-w-xs whitespace-pre-line p-4">{{ \Illuminate\Support\Str::limit($record->keterangan ?: '—', 80) }}</td>
                    <td class="p-4"><div class="flex items-center justify-center gap-2">
                        <a class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100" title="Detail" href="{{ $recordIsHistory ? route('register-h.history.show', $record->id) : route('register-h.show', $record->id) }}"><i class="fa-solid fa-eye"></i></a>
                        @if(auth()->user()?->isAdmin())
                        @unless ($isHistory)<a class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100" title="Edit" href="{{ route('register-h.edit', $record->id) }}"><i class="fa-solid fa-pen"></i></a>@endunless
                        <form method="POST" action="{{ $isHistory ? route('register-h.history.destroy', $record->id) : route('register-h.destroy', $record->id) }}" data-confirm-delete>@csrf @method('DELETE')<button class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-700 hover:bg-red-100" title="Hapus"><i class="fa-solid fa-trash"></i></button></form>
                        @endif
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="10" class="p-12 text-center text-slate-500">Belum ada data Register H.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="border-t border-slate-100 p-4">{{ $records->links() }}</div>
