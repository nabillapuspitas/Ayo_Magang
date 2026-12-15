<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Level pengguna: end user (peserta), admin, superadmin.
 * Kolom `role` sudah bertipe string, jadi cukup menjadikan
 * admin pertama (id terkecil) sebagai Super Admin bila belum ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('users')->where('role', 'superadmin')->exists()) {
            return;
        }

        $adminPertama = DB::table('users')->where('role', 'admin')->orderBy('id')->value('id');

        if ($adminPertama) {
            DB::table('users')->where('id', $adminPertama)->update(['role' => 'superadmin']);
        }
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'superadmin')->update(['role' => 'admin']);
    }
};
