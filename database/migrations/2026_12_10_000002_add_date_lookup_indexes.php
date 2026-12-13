<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('register_f', function (Blueprint $table) {
            $table->index('tanggal_kejadian');
            $table->index('tanggal_selesai_register_f');
        });

        Schema::table('history_register_f', function (Blueprint $table) {
            $table->index('tanggal_kejadian');
            $table->index('tanggal_dipindahkan');
        });

        Schema::table('register_h', function (Blueprint $table) {
            $table->index('tanggal_kejadian');
            $table->index('tanggal_selesai_register_h');
        });

        Schema::table('history_register_h', function (Blueprint $table) {
            $table->index('tanggal_kejadian');
            $table->index('tanggal_dipindahkan');
        });

        Schema::table('mapenalink', function (Blueprint $table) {
            $table->index('tanggal_masuk');
            $table->index('tanggal_selesai');
        });

        Schema::table('history_mapenalink', function (Blueprint $table) {
            $table->index('tanggal_masuk');
            $table->index('tanggal_dipindahkan');
        });
    }

    public function down(): void
    {
        Schema::table('register_f', function (Blueprint $table) {
            $table->dropIndex(['tanggal_kejadian']);
            $table->dropIndex(['tanggal_selesai_register_f']);
        });

        Schema::table('history_register_f', function (Blueprint $table) {
            $table->dropIndex(['tanggal_kejadian']);
            $table->dropIndex(['tanggal_dipindahkan']);
        });

        Schema::table('register_h', function (Blueprint $table) {
            $table->dropIndex(['tanggal_kejadian']);
            $table->dropIndex(['tanggal_selesai_register_h']);
        });

        Schema::table('history_register_h', function (Blueprint $table) {
            $table->dropIndex(['tanggal_kejadian']);
            $table->dropIndex(['tanggal_dipindahkan']);
        });

        Schema::table('mapenalink', function (Blueprint $table) {
            $table->dropIndex(['tanggal_masuk']);
            $table->dropIndex(['tanggal_selesai']);
        });

        Schema::table('history_mapenalink', function (Blueprint $table) {
            $table->dropIndex(['tanggal_masuk']);
            $table->dropIndex(['tanggal_dipindahkan']);
        });
    }
};
