<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mapenalink', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wbp');
            $table->date('tanggal_masuk');
            $table->date('tanggal_selesai');
            $table->string('asal');
            $table->timestamps();
        });

        Schema::create('history_mapenalink', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mapenalink_id')->nullable();
            $table->string('nama_wbp')->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->string('asal')->nullable();
            $table->string('status')->nullable();
            $table->timestamp('tanggal_dipindahkan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('history_mapenalink');
        Schema::dropIfExists('mapenalink');
    }
};
