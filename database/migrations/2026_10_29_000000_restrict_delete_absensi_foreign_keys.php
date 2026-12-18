<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropForeign(['sesi_absensi_id']);
            $table->dropForeign(['mahasiswa_id']);
            $table->foreign('sesi_absensi_id')->references('id')->on('sesi_absensi')->restrictOnDelete();
            $table->foreign('mahasiswa_id')->references('id')->on('mahasiswa')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropForeign(['sesi_absensi_id']);
            $table->dropForeign(['mahasiswa_id']);
            $table->foreign('sesi_absensi_id')->references('id')->on('sesi_absensi')->cascadeOnDelete();
            $table->foreign('mahasiswa_id')->references('id')->on('mahasiswa')->cascadeOnDelete();
        });
    }
};
