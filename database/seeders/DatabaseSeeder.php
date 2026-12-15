<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database aplikasi.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        User::updateOrCreate(
            [
                'email' => 'admin@diskominfo.grobogan.go.id',
            ],
            [
                'name' => 'Administrator Diskominfo',
                'password' => Hash::make('admin12345'),
                'role' => 'superadmin',

                'nim' => null,
                'asal_instansi' => null,
                'jenjang' => null,
                'jurusan' => null,
                'semester' => null,
                'no_hp' => null,
                'foto_profil' => null,
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | DIVISI MAGANG
        |--------------------------------------------------------------------------
        */

        $this->call([
            DivisionSeeder::class,
        ]);
    }
}