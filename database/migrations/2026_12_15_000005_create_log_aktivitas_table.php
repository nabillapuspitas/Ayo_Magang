<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Riwayat aktivitas pengelola (admin & superadmin).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('log_aktivitas')) {
            return;
        }

        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pelaku')->nullable();
            $table->string('peran', 20)->nullable();
            $table->string('kategori', 30);
            $table->string('aksi');
            $table->string('objek')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['kategori', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
