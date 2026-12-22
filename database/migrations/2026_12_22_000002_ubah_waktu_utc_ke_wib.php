<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
| Zona waktu aplikasi diganti dari UTC ke Asia/Jakarta (WIB).
| Waktu yang sudah tersimpan masih UTC, jadi digeser 7 jam sekali saja
| supaya data lama dan data baru memakai jam yang sama.
*/

return new class extends Migration
{
    private const KOLOM = [
        'users' => ['email_verified_at', 'created_at', 'updated_at'],
        'divisions' => ['created_at', 'updated_at'],
        'pendaftarans' => [
            'konfirmasi_terkirim_at', 'surat_balasan_dikirim_at', 'sertifikat_dikirim_at',
            'created_at', 'updated_at',
        ],
        'pendaftaran_status_histories' => ['created_at', 'updated_at'],
        'notifications' => ['read_at', 'sent_at', 'created_at', 'updated_at'],
        'alumnis' => ['created_at', 'updated_at'],
        'pengaturans' => ['created_at', 'updated_at'],
        'log_aktivitas' => ['created_at'],
        'password_reset_tokens' => ['created_at'],
    ];

    public function up(): void
    {
        $this->geser(7);
    }

    public function down(): void
    {
        $this->geser(-7);
    }

    private function geser(int $jam): void
    {
        $sqlite = DB::connection()->getDriverName() === 'sqlite';

        // satu transaksi: berhasil semua atau tidak sama sekali
        DB::transaction(function () use ($jam, $sqlite) {
            foreach (self::KOLOM as $tabel => $kolom) {
                if (! Schema::hasTable($tabel)) {
                    continue;
                }

                $ubah = [];

                foreach ($kolom as $k) {
                    if (Schema::hasColumn($tabel, $k)) {
                        $ubah[$k] = DB::raw($sqlite
                            ? "datetime({$k}, '{$jam} hours')"
                            : "DATE_ADD({$k}, INTERVAL {$jam} HOUR)");
                    }
                }

                if ($ubah) {
                    DB::table($tabel)->update($ubah);
                }
            }
        });
    }
};
