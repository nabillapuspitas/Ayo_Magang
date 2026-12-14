<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan data profil dan role
     * pada tabel users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // =====================================================
            // ROLE USER
            // =====================================================
            //
            // admin    = administrator sistem
            // mahasiswa = peserta magang
            //

            $table->string('role')
                ->default('mahasiswa')
                ->after('password');


            // =====================================================
            // DATA AKADEMIK MAHASISWA
            // =====================================================

            $table->string('nim')
                ->nullable()
                ->after('role');

            $table->string('asal_instansi')
                ->nullable()
                ->after('nim');

            $table->string('jenjang')
                ->nullable()
                ->after('asal_instansi');

            $table->string('jurusan')
                ->nullable()
                ->after('jenjang');

            $table->unsignedTinyInteger('semester')
                ->nullable()
                ->after('jurusan');


            // =====================================================
            // DATA KONTAK
            // =====================================================

            $table->string('no_hp')
                ->nullable()
                ->after('semester');


            // =====================================================
            // FOTO PROFIL
            // =====================================================

            $table->string('foto_profil')
                ->nullable()
                ->after('no_hp');
        });
    }


    /**
     * Mengembalikan tabel users
     * ke kondisi sebelum migration ini.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'role',
                'nim',
                'asal_instansi',
                'jenjang',
                'jurusan',
                'semester',
                'no_hp',
                'foto_profil',
            ]);
        });
    }
};