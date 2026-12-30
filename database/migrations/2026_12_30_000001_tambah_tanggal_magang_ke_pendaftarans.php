<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Rencana tanggal mulai dan selesai magang, diisi peserta saat mendaftar.
| Boleh kosong karena pendaftaran lama belum memiliki data ini.
*/
return new class extends Migration
{
    public function up(): void
    {
        foreach (['tanggal_mulai' => 'surat_pengantar', 'tanggal_selesai' => 'tanggal_mulai'] as $kolom => $setelah) {
            if (!Schema::hasColumn('pendaftarans', $kolom)) {
                Schema::table('pendaftarans', function (Blueprint $table) use ($kolom, $setelah) {
                    $table->date($kolom)->nullable()->after($setelah);
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['tanggal_mulai', 'tanggal_selesai'] as $kolom) {
            if (Schema::hasColumn('pendaftarans', $kolom)) {
                Schema::table('pendaftarans', fn (Blueprint $table) => $table->dropColumn($kolom));
            }
        }
    }
};
