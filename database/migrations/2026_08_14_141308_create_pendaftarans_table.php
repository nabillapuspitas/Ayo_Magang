<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * =====================================================
     * MEMBUAT TABEL PENDAFTARANS
     * =====================================================
     */
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {

            // =====================================================
            // IDENTITAS PENDAFTARAN
            // =====================================================

            $table->id();


            // =====================================================
            // RELASI KE PESERTA
            // =====================================================

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();


            // =====================================================
            // RELASI KE DIVISI
            // =====================================================

            $table->foreignId('division_id')
                ->constrained('divisions')
                ->restrictOnDelete();


            // =====================================================
            // DATA PESERTA SAAT MENDAFTAR
            // =====================================================
            //
            // Data ini menjadi snapshot ketika pendaftaran
            // dikirim.
            //

            $table->string('nim');

            $table->unsignedTinyInteger('semester');

            $table->string('no_hp');


            // =====================================================
            // DOKUMEN PENDAFTARAN
            // =====================================================
            //
            // Dokumen wajib diunggah oleh peserta.
            //
            // Format yang didukung:
            // - PDF
            // - ZIP
            // - RAR
            //

            $table->string('surat_pengantar');


            // =====================================================
            // STATUS PENDAFTARAN
            // =====================================================
            //
            // verifikasi
            // = pendaftaran sedang diperiksa oleh admin.
            //   Peserta tidak dapat membuat pendaftaran baru.
            //
            // perlu_perbaikan
            // = dokumen atau data pendaftaran perlu diperbaiki.
            //   Peserta wajib memperbaiki dan mengirim ulang
            //   dokumen sebelum dapat diproses kembali.
            //
            // diterima
            // = peserta diterima dan sedang menjalani magang.
            //   Peserta tidak dapat membuat pendaftaran baru.
            //
            // selesai
            // = peserta telah menyelesaikan kegiatan magang.
            //   Peserta dapat membuat pendaftaran baru.
            //
            // ditolak
            // = pendaftaran ditolak oleh admin.
            //   Peserta dapat mengajukan pendaftaran kembali.
            //

            $table->enum('status', [
                'verifikasi',
                'perlu_perbaikan',
                'diterima',
                'selesai',
                'ditolak',
            ])->default('verifikasi');


            // =====================================================
            // CATATAN ADMIN
            // =====================================================
            //
            // Digunakan untuk memberikan informasi kepada peserta.
            //
            // Catatan wajib diisi ketika:
            // - Peserta diterima.
            // - Pendaftaran dikembalikan untuk diperbaiki.
            //

            $table->text('catatan_admin')
                ->nullable();


            // =====================================================
            // TIMESTAMP
            // =====================================================

            $table->timestamps();


            // =====================================================
            // INDEX
            // =====================================================

            $table->index('status');

            $table->index('created_at');

        });
    }


    /**
     * =====================================================
     * MENGHAPUS TABEL PENDAFTARANS
     * =====================================================
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};