<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {

            /*
             * =====================================================
             * DATA MAHASISWA
             * =====================================================
             *
             * NIM hanya wajib untuk mahasiswa.
             *
             * Untuk siswa SMK:
             *
             * nim = null
             *
             */

            $table->string('nim')
                ->nullable()
                ->change();


            /*
             * =====================================================
             * SEMESTER MAHASISWA
             * =====================================================
             *
             * Semester hanya digunakan oleh mahasiswa.
             *
             * Untuk siswa SMK:
             *
             * semester = null
             *
             */

            $table->unsignedTinyInteger('semester')
                ->nullable()
                ->change();
        });
    }


    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {

            /*
             * Kembalikan nim menjadi NOT NULL.
             */
            $table->string('nim')
                ->nullable(false)
                ->change();


            /*
             * Kembalikan semester menjadi NOT NULL.
             */
            $table->unsignedTinyInteger('semester')
                ->nullable(false)
                ->change();
        });
    }
};