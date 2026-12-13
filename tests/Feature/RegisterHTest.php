<?php

namespace Tests\Feature;

use App\Models\HistoryRegisterH;
use App\Models\HistoryRegisterF;
use App\Models\RegisterF;
use App\Models\RegisterH;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterHTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create([
            'username' => 'testadmin',
            'fullname' => 'Test Admin',
            'role' => 'admin',
        ]));
    }

    public function test_register_h_saves_light_or_medium_penalties_and_calculated_dates(): void
    {
        $response = $this->post(route('register-h.store'), [
            'nama_wbp' => 'WBP Test',
            'kronologi' => 'Kronologi singkat',
            'tanggal_kejadian' => '2026-12-01',
            'jenis_pelanggaran' => 'ringan',
            'parameter_hukuman' => ['kunjungan', 'kebersihan'],
            'jumlah_hari' => [3, 2],
            'tanggal_mulai_hukuman' => ['2026-12-20', '2026-12-25'],
            'keterangan' => 'Catatan',
        ]);

        $response->assertRedirect(route('register-h.index'));
        $this->assertDatabaseHas('register_h', [
            'nama_wbp' => 'WBP Test',
            'jenis_pelanggaran' => 'ringan',
        ]);

        $record = RegisterH::firstOrFail();
        $this->assertSame('2026-12-20', $record->tanggal_mulai_hukuman->format('Y-m-d'));
        $this->assertSame('2026-12-26', $record->tanggal_selesai_hukuman->format('Y-m-d'));
        $this->assertSame('2026-12-26', $record->tanggal_selesai_register_h->format('Y-m-d'));
        $this->assertCount(2, $record->rincian_hukuman);
    }

    public function test_register_h_rejects_heavy_violations(): void
    {
        $response = $this->from('/register-h/create')->post(route('register-h.store'), [
            'nama_wbp' => 'WBP Test',
            'tanggal_kejadian' => '2026-12-01',
            'jenis_pelanggaran' => 'berat',
            'parameter_hukuman' => ['kunjungan'],
            'jumlah_hari' => [1],
            'tanggal_mulai_hukuman' => ['2026-12-20'],
        ]);

        $response->assertSessionHasErrors('jenis_pelanggaran');
        $this->assertDatabaseCount('register_h', 0);
    }

    public function test_expired_register_h_is_moved_to_history(): void
    {
        $record = RegisterH::create([
            'nama_wbp' => 'WBP Selesai',
            'tanggal_kejadian' => '2026-01-01',
            'jenis_pelanggaran' => 'sedang',
            'hukuman_tata_tertib' => 'Sudah selesai',
            'rincian_hukuman' => [],
            'tanggal_mulai_hukuman' => '2026-01-01',
            'tanggal_selesai_hukuman' => '2026-01-02',
            'tanggal_selesai_register_h' => '2026-01-02',
        ]);

        $this->get(route('register-h.index'))->assertOk();

        $this->assertDatabaseMissing('register_h', ['id' => $record->id]);
        $this->assertDatabaseHas('history_register_h', [
            'register_h_id' => $record->id,
            'nama_wbp' => 'WBP Selesai',
        ]);
        $this->assertCount(1, HistoryRegisterH::all());
    }

    public function test_register_f_rejects_light_and_medium_categories(): void
    {
        $response = $this->from('/register-f/create')->post(route('register-f.store'), [
            'nama_wbp' => 'WBP Test',
            'tanggal_kejadian' => '2026-12-01',
            'jenis_pelanggaran' => 'sedang',
        ]);

        $response->assertSessionHasErrors('jenis_pelanggaran');
        $this->assertDatabaseCount('register_f', 0);
    }

    public function test_dashboard_and_register_h_pages_render_the_shared_sidebar(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Histori Register H');

        $this->get(route('register-h.index'))
            ->assertOk()
            ->assertSee('Register H');

        $this->get(route('register-h.history'))
            ->assertOk()
            ->assertSee('Histori Register H');

        $this->get(route('register-h.create'))
            ->assertOk()
            ->assertSee('Pilih tingkat pelanggaran');

        $this->get(route('register-f.index'))->assertOk();
        $this->get(route('register-f.history'))->assertOk();
        $this->get(route('register-f.create'))->assertOk();
        $this->get(route('mapenalink.index'))->assertOk();
        $this->get(route('mapenalink.history'))->assertOk();
        $this->get(route('mapenalink.create'))->assertOk();
    }

    public function test_dashboard_shows_monthly_register_h_counts_from_active_and_history_records(): void
    {
        $year = now()->year;

        RegisterH::create([
            'nama_wbp' => 'WBP Aktif',
            'tanggal_kejadian' => "{$year}-01-10",
            'jenis_pelanggaran' => 'ringan',
        ]);

        HistoryRegisterH::create([
            'nama_wbp' => 'WBP Histori',
            'tanggal_kejadian' => "{$year}-01-15",
            'jenis_pelanggaran' => 'sedang',
        ]);

        RegisterH::create([
            'nama_wbp' => 'WBP Tahun Lalu',
            'tanggal_kejadian' => ($year - 1) . '-01-20',
            'jenis_pelanggaran' => 'ringan',
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Rekapitulasi Bulanan H')
            ->assertSee('Perbandingan Register F dan H per Bulan')
            ->assertSee("label: 'Register F'", false)
            ->assertSee("label: 'Register H'", false)
            ->assertSee("onclick=\"lihatDetailBulan(1, 'January', 'H')\"", false)
            ->assertSee('Selesai Register')
            ->assertViewHas('rekapRegisterH', function (array $rekapRegisterH): bool {
                return $rekapRegisterH[1] === 2
                    && $rekapRegisterH[2] === 0;
            })
            ->assertViewHas('detailRegisterHBulanan', function (array $details): bool {
                return array_column($details[1], 'sumber') === [
                    'Aktif',
                    'History',
                ];
            });
    }

    public function test_dashboard_register_f_monthly_details_show_kronologi_for_active_and_history(): void
    {
        $year = now()->year;

        RegisterF::create([
            'nama_wbp' => 'WBP F Aktif',
            'kronologi' => 'Kronologi F aktif',
            'tanggal_kejadian' => "{$year}-01-10",
            'jenis_pelanggaran' => 'berat',
        ]);

        HistoryRegisterF::create([
            'nama_wbp' => 'WBP F Histori',
            'kronologi' => 'Kronologi F histori',
            'tanggal_kejadian' => "{$year}-01-15",
            'jenis_pelanggaran' => 'berat',
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('detailRegisterBulanan', function (array $details): bool {
                return ($details[1][0]['kronologi'] ?? null) === 'Kronologi F aktif'
                    && ($details[1][1]['kronologi'] ?? null) === 'Kronologi F histori';
            });
    }
}
