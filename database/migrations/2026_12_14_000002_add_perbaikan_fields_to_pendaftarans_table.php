<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| PERBAIKAN NO. 2, 3, 4, 6
|--------------------------------------------------------------------------
|
| division_id            : boleh kosong sampai peserta ditempatkan
| ditempatkan_oleh       : 'sistem' (otomatis sesuai jurusan) atau
|                          'sekretariat' (ditetapkan admin)
| konfirmasi_terkirim_at : waktu konfirmasi penerimaan dikirim
| surat_balasan          : file PDF surat balasan
| sertifikat             : file PDF sertifikat magang
|
*/

return new class extends Migration
{
        public function up(): void
    {
        /*
        | Ubah division_id menjadi boleh kosong.
        | Pemeriksaan foreign key dimatikan sebentar supaya MySQL/MariaDB
        | (XAMPP) mengizinkan perubahan kolom yang memiliki relasi.
        */
        Schema::disableForeignKeyConstraints();

        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->foreignId('division_id')
                ->nullable()
                ->change();
        });

        Schema::enableForeignKeyConstraints();

        Schema::table('pendaftarans', function (Blueprint $table) {

            if (!Schema::hasColumn('pendaftarans', 'ditempatkan_oleh')) {
                $table->string('ditempatkan_oleh', 20)
                    ->nullable()
                    ->after('division_id');
            }

            if (!Schema::hasColumn('pendaftarans', 'konfirmasi_terkirim_at')) {
                $table->timestamp('konfirmasi_terkirim_at')
                    ->nullable()
                    ->after('catatan_admin');
            }

            if (!Schema::hasColumn('pendaftarans', 'surat_balasan')) {
                $table->string('surat_balasan')
                    ->nullable()
                    ->after('konfirmasi_terkirim_at');
            }

            if (!Schema::hasColumn('pendaftarans', 'surat_balasan_dikirim_at')) {
                $table->timestamp('surat_balasan_dikirim_at')
                    ->nullable()
                    ->after('surat_balasan');
            }

            if (!Schema::hasColumn('pendaftarans', 'sertifikat')) {
                $table->string('sertifikat')
                    ->nullable()
                    ->after('surat_balasan_dikirim_at');
            }

            if (!Schema::hasColumn('pendaftarans', 'sertifikat_dikirim_at')) {
                $table->timestamp('sertifikat_dikirim_at')
                    ->nullable()
                    ->after('sertifikat');
            }

        });

        /*
        | Pendaftaran lama seluruhnya masuk melalui Bagian Kesekretariatan.
        */
        DB::table('pendaftarans')
            ->whereNotNull('division_id')
            ->whereNull('ditempatkan_oleh')
            ->update([
                'ditempatkan_oleh' => 'sekretariat',
            ]);
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropColumn([
                'ditempatkan_oleh',
                'konfirmasi_terkirim_at',
                'surat_balasan',
                'surat_balasan_dikirim_at',
                'sertifikat',
                'sertifikat_dikirim_at',
            ]);
        });
    }
};
