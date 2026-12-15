<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'nama_pelaku', 'peran', 'kategori', 'aksi', 'objek', 'ip'];

    protected $casts = ['created_at' => 'datetime'];

    public const KATEGORI = [
        'pendaftaran' => 'Pendaftaran',
        'divisi' => 'Divisi',
        'alumni' => 'Alumni',
        'akun' => 'Akun',
        'pengaturan' => 'Pengaturan',
        'masuk' => 'Login',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function catat(?User $user, string $kategori, string $aksi, ?string $objek = null, ?string $ip = null): void
    {
        try {
            static::query()->create([
                'user_id' => $user?->id,
                'nama_pelaku' => $user?->name,
                'peran' => $user?->roleLabel(),
                'kategori' => $kategori,
                'aksi' => $aksi,
                'objek' => $objek ? mb_substr($objek, 0, 250) : null,
                'ip' => $ip,
            ]);
        } catch (\Throwable) {
            // pencatatan tidak boleh mengganggu proses utama
        }
    }
}
