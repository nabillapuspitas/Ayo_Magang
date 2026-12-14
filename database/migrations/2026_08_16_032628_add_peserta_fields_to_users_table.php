<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan field untuk membedakan
     * mahasiswa dan siswa SMK.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            /*
             * Jenis peserta magang:
             *
             * mahasiswa
             * siswa_smk
             *
             * Default mahasiswa supaya
             * data user lama tetap kompatibel.
             */
            $table->string('jenis_peserta')
                ->default('mahasiswa')
                ->after('role');

            /*
             * NISN khusus siswa SMK.
             *
             * Nullable karena mahasiswa
             * tidak menggunakan NISN.
             */
            $table->string('nisn')
                ->nullable()
                ->after('nim');

            /*
             * Kelas khusus siswa SMK.
             *
             * Contoh:
             * X RPL
             * XI RPL
             * XII TKJ
             */
            $table->string('kelas')
                ->nullable()
                ->after('nisn');
        });
    }


    /**
     * Menghapus field ketika migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'jenis_peserta',
                'nisn',
                'kelas',
            ]);

        });
    }
};