<?php

namespace App\Http\Controllers;

use App\Models\HistoryRegisterH;
use App\Models\RegisterH;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Pagination\LengthAwarePaginator;

class RegisterHController extends Controller
{
    private const PENALTY_NAMES = [
        'kunjungan' => 'Tidak mendapat kunjungan',
        'wartel' => 'Tidak diperbolehkan menggunakan wartel',
        'koperasi' => 'Tidak diperbolehkan belanja koperasi',
        'larangan_kunjungan_wartel_koperasi' => 'Tidak diperbolehkan wartel, menerima kunjungan, dan belanja koperasi',
        'kebersihan' => 'Melaksanakan pembinaan kebersihan',
        'sel_pengasingan' => 'Dimasukan ke dalam sel pengasingan',
    ];

    private function archiveExpired(): void
    {
        RegisterH::whereNotNull('tanggal_selesai_register_h')
            ->where('tanggal_selesai_register_h', '<=', Carbon::today()->toDateString())
            ->orderBy('id')
            ->chunkById(100, function ($records) {
                foreach ($records as $record) {
                    DB::transaction(function () use ($record) {
                        HistoryRegisterH::firstOrCreate(
                            ['register_h_id' => $record->id],
                            [
                                'nama_wbp' => $record->nama_wbp,
                                'kronologi' => $record->kronologi,
                                'tanggal_kejadian' => $record->tanggal_kejadian,
                                'jenis_pelanggaran' => $record->jenis_pelanggaran,
                                'hukuman_tata_tertib' => $record->hukuman_tata_tertib,
                                'rincian_hukuman' => $record->rincian_hukuman,
                                'tanggal_mulai_hukuman' => $record->tanggal_mulai_hukuman,
                                'tanggal_selesai_hukuman' => $record->tanggal_selesai_hukuman,
                                'tanggal_selesai_register_h' => $record->tanggal_selesai_register_h,
                                'keterangan' => $record->keterangan,
                                'tanggal_dipindahkan' => now(),
                            ]
                        );

                        RegisterH::whereKey($record->id)->delete();
                    });
                }
            });
    }

    private function prepareRecord(array $validated): array
    {
        $parameters = $validated['parameter_hukuman'];
        $days = $validated['jumlah_hari'];
        $startDates = $validated['tanggal_mulai_hukuman'];

        if (count($parameters) !== count($days) || count($parameters) !== count($startDates)) {
            throw ValidationException::withMessages([
                'parameter_hukuman' => 'Setiap hukuman harus memiliki jumlah hari dan tanggal mulai.',
            ]);
        }

        $details = [];
        $sentences = [];
        $firstStart = null;
        $lastEnd = null;

        foreach ($parameters as $index => $parameter) {
            $start = Carbon::parse($startDates[$index]);
            $end = $start->copy()->addDays((int) $days[$index] - 1);
            $name = self::PENALTY_NAMES[$parameter];

            $details[] = [
                'parameter' => $parameter,
                'nama' => $name,
                'hari' => (int) $days[$index],
                'tanggal_mulai' => $start->format('Y-m-d'),
                'tanggal_selesai' => $end->format('Y-m-d'),
            ];
            $sentences[] = sprintf(
                '%s selama %d hari, tanggal %s s/d %s.',
                $name,
                (int) $days[$index],
                $start->format('j/n/Y'),
                $end->format('j/n/Y')
            );

            if ($firstStart === null || $start->lt($firstStart)) {
                $firstStart = $start->copy();
            }
            if ($lastEnd === null || $end->gt($lastEnd)) {
                $lastEnd = $end->copy();
            }
        }

        return [
            'nama_wbp' => $validated['nama_wbp'],
            'kronologi' => $validated['kronologi'] ?? null,
            'tanggal_kejadian' => $validated['tanggal_kejadian'],
            'jenis_pelanggaran' => $validated['jenis_pelanggaran'],
            'hukuman_tata_tertib' => implode(PHP_EOL . PHP_EOL, $sentences),
            'rincian_hukuman' => $details,
            'tanggal_mulai_hukuman' => $firstStart->format('Y-m-d'),
            'tanggal_selesai_hukuman' => $lastEnd->format('Y-m-d'),
            'tanggal_selesai_register_h' => $lastEnd->format('Y-m-d'),
            'keterangan' => $validated['keterangan'] ?? null,
        ];
    }

    private function validateRecord(Request $request): array
    {
        $validated = $request->validate([
            'nama_wbp' => ['required', 'string', 'max:255'],
            'kronologi' => ['nullable', 'string'],
            'tanggal_kejadian' => ['required', 'date'],
            'jenis_pelanggaran' => ['required', 'in:ringan,sedang'],
            'keterangan' => ['nullable', 'string'],
            'parameter_hukuman' => ['required', 'array', 'min:1'],
            'parameter_hukuman.*' => ['required', 'in:kunjungan,wartel,koperasi,larangan_kunjungan_wartel_koperasi,kebersihan,sel_pengasingan'],
            'jumlah_hari' => ['required', 'array', 'min:1'],
            'jumlah_hari.*' => ['required', 'integer', 'min:1'],
            'tanggal_mulai_hukuman' => ['required', 'array', 'min:1'],
            'tanggal_mulai_hukuman.*' => ['required', 'date_format:Y-m-d'],
        ]);

        return $this->prepareRecord($validated);
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Akses khusus administrator.');
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();
        $this->archiveExpired();
        $search = trim((string) $request->query('search', ''));
        $query = RegisterH::query();

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('nama_wbp', 'like', "%{$search}%")
                    ->orWhere('kronologi', 'like', "%{$search}%")
                    ->orWhere('hukuman_tata_tertib', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $records = $query->orderByDesc('tanggal_kejadian')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('register_h.index', [
            'records' => $records,
            'search' => $search,
            'activeCount' => RegisterH::count(),
            'historyCount' => HistoryRegisterH::count(),
        ]);
    }

    public function history(Request $request)
    {
        $this->archiveExpired();
        $search = trim((string) $request->query('search', ''));
        $isAdmin = auth()->user()?->isAdmin() ?? false;

        $historyQuery = HistoryRegisterH::query();
        $searchQuery = function ($builder) use ($search): void {
            if ($search === '') {
                return;
            }

            $builder->where(function ($query) use ($search) {
                $query->where('nama_wbp', 'like', "%{$search}%")
                    ->orWhere('kronologi', 'like', "%{$search}%")
                    ->orWhere('hukuman_tata_tertib', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        };
        $searchQuery($historyQuery);

        if ($isAdmin) {
            $records = $historyQuery->orderByDesc('tanggal_dipindahkan')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString();
        } else {
            $activeQuery = RegisterH::query();
            $searchQuery($activeQuery);

            $active = $activeQuery->get()->map(function ($record) {
                $record->_is_history = false;
                return $record;
            });
            $history = $historyQuery->get()->map(function ($record) {
                $record->_is_history = true;
                return $record;
            });

            $records = $active->concat($history)
                ->sortByDesc(fn ($record) => $record->tanggal_kejadian?->timestamp ?? 0)
                ->values();

            $page = LengthAwarePaginator::resolveCurrentPage();
            $perPage = 10;
            $records = new LengthAwarePaginator(
                $records->slice(($page - 1) * $perPage, $perPage)->values(),
                $records->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        }

        return view('register_h.history', compact('records', 'search', 'isAdmin'));
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('register_h.form', ['registerH' => null]);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();
        RegisterH::create($this->validateRecord($request));

        return redirect()->route('register-h.index')->with('success', 'Data Register H berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        return view('register_h.detail', [
            'record' => RegisterH::findOrFail($id),
            'isHistory' => false,
        ]);
    }

    public function showHistory(int $id)
    {
        return view('register_h.detail', [
            'record' => HistoryRegisterH::findOrFail($id),
            'isHistory' => true,
        ]);
    }

    public function edit(int $id)
    {
        $this->ensureAdmin();

        return view('register_h.form', ['registerH' => RegisterH::findOrFail($id)]);
    }

    public function update(Request $request, int $id)
    {
        $this->ensureAdmin();
        $record = RegisterH::findOrFail($id);
        $record->update($this->validateRecord($request));
        $this->archiveExpired();

        return redirect()->route('register-h.index')->with('success', 'Data Register H berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->ensureAdmin();
        RegisterH::findOrFail($id)->delete();

        return redirect()->route('register-h.index')->with('success', 'Data Register H berhasil dihapus.');
    }

    public function destroyHistory(int $id)
    {
        $this->ensureAdmin();
        HistoryRegisterH::findOrFail($id)->delete();

        return redirect()->route('register-h.history')->with('success', 'Riwayat Register H berhasil dihapus.');
    }
}
