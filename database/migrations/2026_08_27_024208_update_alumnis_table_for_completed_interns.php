<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menyesuaikan tabel alumni agar terhubung
     * dengan data pendaftaran magang.
     */
    public function up(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | RELASI KE PENDAFTARAN
            |--------------------------------------------------------------------------
            */

            $table->foreignId('pendaftaran_id')
                ->nullable()
                ->after('id')
                ->unique()
                ->constrained('pendaftarans')
                ->cascadeOnDelete();

        });


        /*
        |--------------------------------------------------------------------------
        | HAPUS DATA YANG SEKARANG TIDAK DIGUNAKAN
        |--------------------------------------------------------------------------
        |
        | Data berikut nantinya diambil langsung dari:
        |
        | Pendaftaran -> User
        | Pendaftaran -> Division
        |
        */

        Schema::table('alumnis', function (Blueprint $table) {

            $table->dropColumn([
                'name',
                'graduation_year',
                'division',
            ]);

        });
    }


    /**
     * Mengembalikan struktur sebelumnya.
     */
    public function down(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {

            $table->string('name');

            $table->year('graduation_year');

            $table->string('division')
                ->nullable();

        });


        Schema::table('alumnis', function (Blueprint $table) {

            $table->dropForeign([
                'pendaftaran_id',
            ]);

            $table->dropUnique([
                'pendaftaran_id',
            ]);

            $table->dropColumn(
                'pendaftaran_id'
            );

        });
    }
};