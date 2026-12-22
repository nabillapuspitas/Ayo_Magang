<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Tahun magang untuk alumni lama (manual) yang tidak memiliki data
| pendaftaran. Alumni dari pendaftaran memakai tanggal saat magang
| ditandai selesai, jadi kolom ini dibiarkan kosong.
*/

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('alumnis', 'tahun_magang')) {
            Schema::table('alumnis', function (Blueprint $table) {
                $table->unsignedSmallInteger('tahun_magang')->nullable()->after('nama');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('alumnis', 'tahun_magang')) {
            Schema::table('alumnis', function (Blueprint $table) {
                $table->dropColumn('tahun_magang');
            });
        }
    }
};
