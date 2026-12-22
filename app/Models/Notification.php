<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Notification extends Model
{
    use HasFactory;


    /**
     * =====================================================
     * NAMA TABEL
     * =====================================================
     */
    protected $table = 'notifications';


    /**
     * =====================================================
     * MASS ASSIGNMENT
     * =====================================================
     *
     * Field yang boleh diisi menggunakan:
     *
     * Notification::create()
     * Notification::update()
     */
    protected $fillable = [

        // User yang menerima notifikasi
        'user_id',

        // Jenis notifikasi
        //
        // Contoh:
        // pendaftaran_baru
        // pendaftaran_status
        'type',

        // Judul notifikasi
        'title',

        // Isi notifikasi
        'message',

        // ID data yang berkaitan
        'related_id',

        // Nama model yang berkaitan
        'related_type',

        // Saluran pengiriman: website / email / whatsapp
        'channel',

        // Waktu dikirim
        'sent_at',

        // Waktu notifikasi dibaca
        'read_at',
    ];


    /**
     * =====================================================
     * CASTS
     * =====================================================
     */
    protected function casts(): array
    {
        return [

            /*
             * read_at otomatis menjadi object Carbon.
             *
             * Jika NULL:
             * notifikasi belum dibaca.
             *
             * Jika berisi tanggal:
             * notifikasi sudah dibaca.
             */
            'read_at' => 'datetime',
            'sent_at' => 'datetime',
        ];
    }


    /**
     * =====================================================
     * RELASI USER
     * =====================================================
     *
     * Setiap notifikasi dimiliki oleh satu user.
     *
     * Contoh:
     *
     * $notification->user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }


    /**
     * =====================================================
     * RELASI DATA TERKAIT
     * =====================================================
     *
     * Menggunakan polymorphic relationship.
     *
     * Contoh:
     *
     * related_type =
     * App\Models\Pendaftaran
     *
     * related_id =
     * 15
     *
     * Maka:
     *
     * $notification->related
     *
     * akan mengarah ke:
     *
     * Pendaftaran dengan ID 15.
     */
    public function related(): MorphTo
    {
        return $this->morphTo();
    }


    /**
     * =====================================================
     * CEK NOTIFIKASI SUDAH DIBACA
     * =====================================================
     */
    public function isRead(): bool
    {
        return $this->read_at !== null;
    }


    /**
     * =====================================================
     * CEK NOTIFIKASI BELUM DIBACA
     * =====================================================
     */
    public function isUnread(): bool
    {
        return $this->read_at === null;
    }


    /**
     * =====================================================
     * TANDAI SEBAGAI SUDAH DIBACA
     * =====================================================
     *
     * Jika notifikasi belum dibaca,
     * maka read_at diisi dengan waktu sekarang.
     */
    public function markAsRead(): void
    {
        if ($this->isUnread()) {

            $this->update([
                'read_at' => now(),
            ]);
        }
    }


    /**
     * =====================================================
     * TANDAI SEBAGAI BELUM DIBACA
     * =====================================================
     *
     * Berguna jika suatu saat admin ingin
     * mengembalikan notifikasi menjadi unread.
     */
    public function markAsUnread(): void
    {
        if ($this->isRead()) {

            $this->update([
                'read_at' => null,
            ]);
        }
    }


    /**
     * =====================================================
     * CEK JENIS NOTIFIKASI
     * =====================================================
     *
     * Pendaftaran baru.
     */
    public function isPendaftaranBaru(): bool
    {
        return $this->type === 'pendaftaran_baru';
    }


    /**
     * =====================================================
     * CEK NOTIFIKASI STATUS PENDAFTARAN
     * =====================================================
     *
     * Digunakan ketika status pendaftaran berubah.
     */
    public function isPendaftaranStatus(): bool
    {
        return $this->type === 'pendaftaran_status';
    }


    /**
     * =====================================================
     * LABEL JENIS NOTIFIKASI
     * =====================================================
     *
     * Menghasilkan label yang lebih mudah
     * ditampilkan pada tampilan.
     */
    public function typeLabel(): string
    {
        return match ($this->type) {

            'pendaftaran_baru' =>
                'Pendaftaran Baru',

            'pendaftaran_status' =>
                'Status Pendaftaran',
            'dokumen_diperbaiki' =>
                'Dokumen Diperbaiki',
            'penempatan_divisi' =>
                'Penempatan Divisi',
            'konfirmasi_penerimaan' =>
                'Konfirmasi Penerimaan',
            'surat_balasan' =>
                'Surat Balasan',
            'sertifikat' =>
                'Sertifikat Magang',
            'perlu_perbaikan' =>
                'Perlu Perbaikan',
            'pendaftaran_ditolak' =>
                'Pendaftaran Ditolak',
            'magang_selesai' =>
                'Magang Selesai',

            default =>
                'Notifikasi',
        };
    }


    /**
     * =====================================================
     * LABEL STATUS BACA
     * =====================================================
     */
    public function readStatusLabel(): string
    {
        return $this->isUnread()
            ? 'Belum dibaca'
            : 'Sudah dibaca';
    }


    /**
     * =====================================================
     * CLASS STATUS BACA
     * =====================================================
     *
     * Bisa digunakan oleh Blade.
     *
     * Contoh:
     *
     * <div class="{{ $notification->readStatusClass() }}">
     */
    public function readStatusClass(): string
    {
        return $this->isUnread()
            ? 'unread'
            : 'read';
    }


    /**
     * =====================================================
     * RINGKASAN NOTIFIKASI
     * =====================================================
     *
     * Menghasilkan data sederhana untuk kebutuhan
     * dashboard atau API jika diperlukan.
     */
    public function summary(): array
    {
        return [

            'id' =>
                $this->id,

            'type' =>
                $this->type,

            'type_label' =>
                $this->typeLabel(),

            'title' =>
                $this->title,

            'message' =>
                $this->message,

            'is_read' =>
                $this->isRead(),

            'is_unread' =>
                $this->isUnread(),

            'read_at' =>
                $this->read_at,

            'created_at' =>
                $this->created_at,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | SALURAN PENGIRIMAN (WEBSITE / EMAIL / WHATSAPP)
    |--------------------------------------------------------------------------
    */

    public function channelLabel(): string
    {
        return match ($this->channel) {
            'email' => 'Email',
            'whatsapp' => 'WhatsApp',
            default => 'Website',
        };
    }

    public function channelClass(): string
    {
        return match ($this->channel) {
            'email' => 'channel-email',
            'whatsapp' => 'channel-whatsapp',
            default => 'channel-website',
        };
    }

    public function waktuKirim()
    {
        return $this->sent_at ?? $this->created_at;
    }
}
