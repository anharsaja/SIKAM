<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('register_h', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wbp');
            $table->text('kronologi')->nullable();
            $table->date('tanggal_kejadian');
            $table->string('jenis_pelanggaran', 20);
            $table->text('hukuman_tata_tertib')->nullable();
            $table->json('rincian_hukuman')->nullable();
            $table->date('tanggal_mulai_hukuman')->nullable();
            $table->date('tanggal_selesai_hukuman')->nullable();
            $table->date('tanggal_selesai_register_h')->nullable();
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('source_register_f_id')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('history_register_h', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('register_h_id')->nullable()->index();
            $table->unsignedBigInteger('source_register_f_history_id')->nullable()->index();
            $table->string('nama_wbp')->nullable();
            $table->text('kronologi')->nullable();
            $table->date('tanggal_kejadian')->nullable();
            $table->string('jenis_pelanggaran', 20)->nullable();
            $table->text('hukuman_tata_tertib')->nullable();
            $table->json('rincian_hukuman')->nullable();
            $table->date('tanggal_mulai_hukuman')->nullable();
            $table->date('tanggal_selesai_hukuman')->nullable();
            $table->date('tanggal_selesai_register_h')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamp('tanggal_dipindahkan')->nullable();
        });

        $activeRows = DB::table('register_f')
            ->whereIn('jenis_pelanggaran', ['ringan', 'sedang'])
            ->orderBy('id')
            ->get();

        foreach ($activeRows as $row) {
            DB::table('register_h')->insert([
                'nama_wbp' => $row->nama_wbp,
                'kronologi' => $row->kronologi,
                'tanggal_kejadian' => $row->tanggal_kejadian,
                'jenis_pelanggaran' => $row->jenis_pelanggaran,
                'hukuman_tata_tertib' => $row->hukuman_tata_tertib,
                'rincian_hukuman' => null,
                'tanggal_mulai_hukuman' => $row->tanggal_mulai_hukuman,
                'tanggal_selesai_hukuman' => $row->tanggal_selesai_hukuman,
                'tanggal_selesai_register_h' => $row->tanggal_selesai_register_f,
                'keterangan' => $row->keterangan,
                'source_register_f_id' => $row->id,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ]);
        }

        if ($activeRows->isNotEmpty()) {
            DB::table('register_f')->whereIn('id', $activeRows->pluck('id'))->delete();
        }

        $historyRows = DB::table('history_register_f')
            ->where(function ($query) {
                $query->whereIn('jenis_pelanggaran', ['ringan', 'sedang'])
                    ->orWhere(function ($unknown) {
                        $unknown->whereNull('jenis_pelanggaran')
                            ->where('hukuman_tata_tertib', 'not like', 'Tutupan sunyi selama 12%');
                    });
            })
            ->orderBy('id')
            ->get();

        foreach ($historyRows as $row) {
            DB::table('history_register_h')->insert([
                'register_h_id' => null,
                'source_register_f_history_id' => $row->id,
                'nama_wbp' => $row->nama_wbp,
                'kronologi' => $row->kronologi,
                'tanggal_kejadian' => $row->tanggal_kejadian,
                'jenis_pelanggaran' => $row->jenis_pelanggaran,
                'hukuman_tata_tertib' => $row->hukuman_tata_tertib,
                'rincian_hukuman' => null,
                'tanggal_mulai_hukuman' => $row->tanggal_mulai_hukuman,
                'tanggal_selesai_hukuman' => $row->tanggal_selesai_hukuman,
                'tanggal_selesai_register_h' => $row->tanggal_selesai_register_f,
                'keterangan' => $row->keterangan,
                'tanggal_dipindahkan' => $row->tanggal_dipindahkan,
            ]);
        }

        if ($historyRows->isNotEmpty()) {
            DB::table('history_register_f')->whereIn('id', $historyRows->pluck('id'))->delete();
        }
    }

    public function down(): void
    {
        $activeIdMap = [];

        foreach (DB::table('register_h')->orderBy('id')->get() as $row) {
            $values = [
                'nama_wbp' => $row->nama_wbp,
                'kronologi' => $row->kronologi,
                'tanggal_kejadian' => $row->tanggal_kejadian,
                'jenis_pelanggaran' => $row->jenis_pelanggaran,
                'hukuman_tata_tertib' => $row->hukuman_tata_tertib,
                'tanggal_mulai_hukuman' => $row->tanggal_mulai_hukuman,
                'tanggal_selesai_hukuman' => $row->tanggal_selesai_hukuman,
                'tanggal_selesai_register_f' => $row->tanggal_selesai_register_h,
                'keterangan' => $row->keterangan,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ];

            if ($row->source_register_f_id && !DB::table('register_f')->where('id', $row->source_register_f_id)->exists()) {
                $values['id'] = $row->source_register_f_id;
                DB::table('register_f')->insert($values);
                $activeIdMap[$row->id] = $row->source_register_f_id;
            } else {
                $activeIdMap[$row->id] = DB::table('register_f')->insertGetId($values);
            }
        }

        foreach (DB::table('history_register_h')->orderBy('id')->get() as $row) {
            $values = [
                'register_f_id' => $activeIdMap[$row->register_h_id] ?? null,
                'nama_wbp' => $row->nama_wbp,
                'kronologi' => $row->kronologi,
                'tanggal_kejadian' => $row->tanggal_kejadian,
                'jenis_pelanggaran' => $row->jenis_pelanggaran,
                'hukuman_tata_tertib' => $row->hukuman_tata_tertib,
                'tanggal_mulai_hukuman' => $row->tanggal_mulai_hukuman,
                'tanggal_selesai_hukuman' => $row->tanggal_selesai_hukuman,
                'tanggal_selesai_register_f' => $row->tanggal_selesai_register_h,
                'keterangan' => $row->keterangan,
                'tanggal_dipindahkan' => $row->tanggal_dipindahkan,
            ];

            if ($row->source_register_f_history_id && !DB::table('history_register_f')->where('id', $row->source_register_f_history_id)->exists()) {
                $values['id'] = $row->source_register_f_history_id;
                DB::table('history_register_f')->insert($values);
            } else {
                DB::table('history_register_f')->insert($values);
            }
        }

        Schema::dropIfExists('history_register_h');
        Schema::dropIfExists('register_h');
    }
};
