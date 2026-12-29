<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Alamat asal peserta. Kosong untuk akun lama; peserta diminta
| melengkapinya di Profil sebelum mengirim pendaftaran magang.
*/
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'alamat')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('alamat', 500)->nullable()->after('no_hp');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'alamat')) {
            Schema::table('users', fn (Blueprint $table) => $table->dropColumn('alamat'));
        }
    }
};
