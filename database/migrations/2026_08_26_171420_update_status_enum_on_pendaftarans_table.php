<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        // ALTER ... MODIFY hanya berlaku di MySQL/MariaDB
        if (!in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::statement("
            ALTER TABLE pendaftarans
            MODIFY COLUMN status ENUM(
                'verifikasi',
                'perlu_perbaikan',
                'diterima',
                'selesai',
                'ditolak'
            )
            NOT NULL
            DEFAULT 'verifikasi'
        ");
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        if (!in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        /*
         * Jika ada data dengan status perlu_perbaikan,
         * ubah terlebih dahulu agar rollback tidak error.
         */
        DB::table('pendaftarans')
            ->where('status', 'perlu_perbaikan')
            ->update([
                'status' => 'verifikasi',
            ]);

        DB::statement("
            ALTER TABLE pendaftarans
            MODIFY COLUMN status ENUM(
                'verifikasi',
                'diterima',
                'selesai',
                'ditolak'
            )
            NOT NULL
            DEFAULT 'verifikasi'
        ");
    }
};