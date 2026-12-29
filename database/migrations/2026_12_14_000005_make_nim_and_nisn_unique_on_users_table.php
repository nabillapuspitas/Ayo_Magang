<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| NIM DAN NISN UNIK
|--------------------------------------------------------------------------
|
| Supaya satu orang tidak memiliki lebih dari satu akun.
|
| Jika di database sudah ada NIM/NISN yang sama pada beberapa akun,
| index unik tidak dipasang dan daftar data ganda ditampilkan.
| Rapikan data tersebut lewat menu Akun Peserta, lalu jalankan:
|
|   php artisan migrate:refresh --path=database/migrations/2026_12_14_000005_make_nim_and_nisn_unique_on_users_table.php
|
| Pengecekan ganda pada form registrasi tetap berjalan walaupun
| index belum terpasang.
|
*/

return new class extends Migration
{
    public function up(): void
    {
        foreach (['nim', 'nisn'] as $column) {

            DB::table('users')
                ->where($column, '')
                ->update([
                    $column => null,
                ]);

            $duplicates = DB::table('users')
                ->select($column)
                ->whereNotNull($column)
                ->groupBy($column)
                ->havingRaw('COUNT(*) > 1')
                ->pluck($column);

            if ($duplicates->isNotEmpty()) {

                echo PHP_EOL .
                    '  [PERINGATAN] Index unik ' . strtoupper($column) .
                    ' tidak dipasang karena ada data ganda: ' .
                    $duplicates->implode(', ') .
                    PHP_EOL;

                continue;
            }

            Schema::table('users', function (Blueprint $table) use ($column) {
                $table->unique($column, 'users_' . $column . '_unique');
            });
        }
    }

    public function down(): void
    {
        foreach (['nim', 'nisn'] as $column) {
            try {
                Schema::table('users', function (Blueprint $table) use ($column) {
                    $table->dropUnique('users_' . $column . '_unique');
                });
            } catch (\Throwable $e) {
                // index memang tidak terpasang
            }
        }
    }
};
