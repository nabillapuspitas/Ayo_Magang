<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Ganti password akun pengelola dari terminal.
 * Contoh: php artisan magang:ganti-password admin@diskominfo.grobogan.go.id
 */
class GantiPasswordAdmin extends Command
{
    protected $signature = 'magang:ganti-password {email : Email akun admin / super admin}';

    protected $description = 'Ganti password akun Admin / Super Admin (password diketik tersembunyi)';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user || ! $user->isAdmin()) {
            $this->error('Akun admin dengan email tersebut tidak ditemukan.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password baru (min. 8 karakter, huruf + angka)');
        $ulang = (string) $this->secret('Ulangi password baru');

        $v = Validator::make(
            ['password' => $password, 'password_confirmation' => $ulang],
            ['password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()]],
            [
                'password.confirmed' => 'Konfirmasi password tidak sesuai.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.letters' => 'Password harus mengandung huruf.',
                'password.numbers' => 'Password harus mengandung angka.',
            ]
        );

        if ($v->fails()) {
            $this->error($v->errors()->first());

            return self::FAILURE;
        }

        $user->forceFill(['password' => $password])->save();

        $this->info("Password {$user->name} ({$user->roleLabel()}) berhasil diganti.");

        return self::SUCCESS;
    }
}
