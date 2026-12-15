<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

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

        $this->call([
            AdminSeeder::class,
        ]);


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