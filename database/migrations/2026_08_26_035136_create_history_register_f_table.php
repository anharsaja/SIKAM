<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('history_register_f', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('register_f_id')->nullable();
            $table->string('nama_wbp')->nullable();
            $table->text('kronologi')->nullable();
            $table->date('tanggal_kejadian')->nullable();
            $table->string('jenis_pelanggaran')->nullable();
            $table->text('hukuman_tata_tertib')->nullable();
            $table->date('tanggal_mulai_hukuman')->nullable();
            $table->date('tanggal_selesai_hukuman')->nullable();
            $table->date('tanggal_selesai_register_f')->nullable();
            $table->text('keterangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('history_register_f');
    }
};
