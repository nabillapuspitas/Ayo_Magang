<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel alumni.
     */
    public function up(): void
    {
        Schema::create('alumnis', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | INFORMASI ALUMNI
            |--------------------------------------------------------------------------
            */

            $table->string('name');

            $table->year('graduation_year');

            $table->string('division')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | FOTO ALUMNI
            |--------------------------------------------------------------------------
            */

            $table->string('photo')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | AKTIVITAS SETELAH PROGRAM
            |--------------------------------------------------------------------------
            */

            $table->string('current_activity')
                ->nullable();

            $table->string('institution')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | TESTIMONI
            |--------------------------------------------------------------------------
            */

            $table->text('testimonial')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | STATUS TAMPIL
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_active')
                ->default(true);


            /*
            |--------------------------------------------------------------------------
            | TIMESTAMP
            |--------------------------------------------------------------------------
            */

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel alumni.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};