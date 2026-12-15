<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| RIWAYAT STATUS PENDAFTARAN (TABEL BARU)
|--------------------------------------------------------------------------
|
| Mencatat setiap perubahan status, siapa yang mengubah, dan kapan.
|
*/

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pendaftaran_status_histories')) {
            return;
        }

        Schema::create('pendaftaran_status_histories', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pendaftaran_id')
                ->constrained('pendaftarans')
                ->cascadeOnDelete();

            $table->string('status_lama', 30)
                ->nullable();

            $table->string('status_baru', 30);

            $table->text('keterangan')
                ->nullable();

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('created_at');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_status_histories');
    }
};
