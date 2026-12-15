<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed akun administrator.
     */
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@diskominfo.grobogan.go.id',
            ],
            [
                'name' => 'Administrator Diskominfo',

                'password' => Hash::make('admin123'),

                'role' => 'superadmin',

                'jenis_peserta' => 'mahasiswa',

                'email_verified_at' => now(),
            ]
        );
    }
}