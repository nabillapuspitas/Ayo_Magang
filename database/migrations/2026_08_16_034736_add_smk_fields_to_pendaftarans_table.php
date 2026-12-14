<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan field yang dibutuhkan
     * untuk mahasiswa dan siswa SMK.
     */
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {

            // NISN khusus siswa SMK
            $table->string('nisn', 50)
                ->nullable()
                ->after('nim');

            // Kelas khusus siswa SMK
            $table->string('kelas', 30)
                ->nullable()
                ->after('semester');
        });
    }


    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {

            $table->dropColumn([
                'nisn',
                'kelas',
            ]);

        });
    }
};