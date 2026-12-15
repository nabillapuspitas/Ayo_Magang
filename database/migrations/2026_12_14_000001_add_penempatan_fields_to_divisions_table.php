<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| PERBAIKAN NO. 5 & 6
|--------------------------------------------------------------------------
|
| jurusan_terkait : daftar jurusan yang sesuai untuk divisi (JSON array)
| kuota_penuh     : tanda dari admin bahwa divisi tidak menerima
|                   penempatan baru
|
*/

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('divisions', function (Blueprint $table) {

            if (!Schema::hasColumn('divisions', 'jurusan_terkait')) {
                $table->json('jurusan_terkait')
                    ->nullable()
                    ->after('benefits');
            }

            if (!Schema::hasColumn('divisions', 'kuota_penuh')) {
                $table->boolean('kuota_penuh')
                    ->default(false)
                    ->after('is_active');
            }

        });
    }

    public function down(): void
    {
        Schema::table('divisions', function (Blueprint $table) {
            $table->dropColumn([
                'jurusan_terkait',
                'kuota_penuh',
            ]);
        });
    }
};
