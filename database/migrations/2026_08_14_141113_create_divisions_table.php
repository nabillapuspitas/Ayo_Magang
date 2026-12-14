<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel divisions.
     */
    public function up(): void
    {
        Schema::create('divisions', function (Blueprint $table) {

            // =====================================================
            // IDENTITAS DIVISI
            // =====================================================

            $table->id();

            $table->string('name');

            $table->string('slug')
                ->unique();

            $table->string('category')
                ->nullable();


            // =====================================================
            // GAMBAR
            // =====================================================

            $table->string('image')
                ->nullable();


            // =====================================================
            // INFORMASI DIVISI
            // =====================================================

            $table->text('hero_description')
                ->nullable();

            $table->text('program_description')
                ->nullable();


            // =====================================================
            // DETAIL PROGRAM MAGANG
            // =====================================================
            //
            // Disimpan sebagai JSON agar satu divisi dapat
            // memiliki beberapa item.
            //

            $table->json('duties')
                ->nullable();

            $table->json('qualification')
                ->nullable();

            $table->json('requirements')
                ->nullable();

            $table->json('benefits')
                ->nullable();


            // =====================================================
            // STATUS DIVISI
            // =====================================================

            $table->boolean('is_active')
                ->default(true);


            // =====================================================
            // TIMESTAMP
            // =====================================================

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel divisions.
     */
    public function down(): void
    {
        Schema::dropIfExists('divisions');
    }
};