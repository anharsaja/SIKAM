<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('register_f', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wbp');
            $table->text('kronologi')->nullable();
            $table->date('tanggal_kejadian');
            $table->string('jenis_pelanggaran', 20);
            $table->text('hukuman_tata_tertib')->nullable();
            $table->date('tanggal_mulai_hukuman')->nullable();
            $table->date('tanggal_selesai_hukuman')->nullable();
            $table->date('tanggal_selesai_register_f')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('register_f');
    }
};
