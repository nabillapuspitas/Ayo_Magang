<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| KOLOM ALUMNI MANUAL
|--------------------------------------------------------------------------
|
| Model Alumni sudah memakai kolom nama, division_id, dan
| internship_activity, tetapi kolom tersebut belum ada di migration.
| Migration ini hanya menambahkan kolom yang belum ada, sehingga aman
| dijalankan pada database yang kolomnya sudah dibuat manual.
|
| division_id hanya diisi untuk alumni lama yang tidak memiliki
| data pendaftaran di website.
|
*/

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {

            if (!Schema::hasColumn('alumnis', 'nama')) {
                $table->string('nama')
                    ->nullable()
                    ->after('pendaftaran_id');
            }

            if (!Schema::hasColumn('alumnis', 'division_id')) {
                $table->foreignId('division_id')
                    ->nullable()
                    ->after('nama')
                    ->constrained('divisions')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('alumnis', 'internship_activity')) {
                $table->text('internship_activity')
                    ->nullable()
                    ->after('photo');
            }

        });
    }

    public function down(): void
    {
        // Tidak menghapus kolom karena kolom ini mungkin sudah ada
        // sebelum migration ini dibuat.
    }
};
