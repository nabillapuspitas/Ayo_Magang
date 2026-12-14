<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel notifications.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {

            // =====================================================
            // IDENTITAS
            // =====================================================

            $table->id();


            // =====================================================
            // USER PENERIMA NOTIFIKASI
            // =====================================================
            //
            // Bisa berupa:
            //
            // - Admin
            // - Mahasiswa
            //

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();


            // =====================================================
            // JENIS NOTIFIKASI
            // =====================================================
            //
            // Contoh:
            //
            // pendaftaran_baru
            // status_pendaftaran
            // dokumen_diperbarui
            // informasi
            //

            $table->string('type');


            // =====================================================
            // ISI NOTIFIKASI
            // =====================================================

            $table->string('title');

            $table->text('message');


            // =====================================================
            // DATA TERKAIT
            // =====================================================
            //
            // related_id + related_type digunakan agar
            // notifikasi dapat terhubung dengan data tertentu.
            //
            // Contoh:
            //
            // related_id   = ID pendaftaran
            // related_type = App\Models\Pendaftaran
            //

            $table->unsignedBigInteger('related_id')
                ->nullable();

            $table->string('related_type')
                ->nullable();


            // =====================================================
            // STATUS DIBACA
            // =====================================================

            $table->timestamp('read_at')
                ->nullable();


            // =====================================================
            // TIMESTAMP
            // =====================================================

            $table->timestamps();


            // =====================================================
            // INDEX
            // =====================================================

            $table->index([
                'related_type',
                'related_id',
            ]);

            $table->index('type');

            $table->index('read_at');
        });
    }

    /**
     * Menghapus tabel notifications.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};