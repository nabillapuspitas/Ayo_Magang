<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Akun Super Admin awal.
 *
 * Email & password diambil dari .env (ADMIN_EMAIL, ADMIN_PASSWORD).
 * Bila ADMIN_PASSWORD kosong, dibuat password acak dan ditampilkan sekali di terminal.
 * Akun yang sudah ada TIDAK diubah password-nya, jadi aman dijalankan ulang.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@diskominfo.grobogan.go.id');

        if (User::where('email', $email)->exists()) {
            $this->command?->info("Akun {$email} sudah ada, password tidak diubah.");

            return;
        }

        $password = (string) env('ADMIN_PASSWORD', '');
        $acak = $password === '';

        if ($acak) {
            $password = Str::password(14, symbols: false);
        }

        User::forceCreate([
            'name' => env('ADMIN_NAME', 'Administrator Diskominfo'),
            'email' => $email,
            'password' => $password,
            'role' => User::ROLE_SUPERADMIN,
            'jenis_peserta' => 'mahasiswa',
            'email_verified_at' => now(),
        ]);

        $this->command?->warn("Akun Super Admin dibuat: {$email}");

        if ($acak) {
            $this->command?->warn("Password sementara: {$password}");
            $this->command?->warn('Catat sekarang, lalu ganti lewat menu Akun Saya setelah login.');
        }
    }
}
