<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/*
|--------------------------------------------------------------------------
| RIWAYAT STATUS PENDAFTARAN
|--------------------------------------------------------------------------
|
| Setiap perubahan status pendaftaran dicatat di sini:
| status lama, status baru, siapa yang mengubah, dan kapan.
|
*/

class PendaftaranStatusHistory extends Model
{
    protected $table = 'pendaftaran_status_histories';

    protected $fillable = [
        'pendaftaran_id',
        'status_lama',
        'status_baru',
        'keterangan',
        'changed_by',
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function statusLamaLabel(): string
    {
        return Pendaftaran::labelStatus($this->status_lama);
    }

    public function statusBaruLabel(): string
    {
        return Pendaftaran::labelStatus($this->status_baru);
    }

    public function namaPengubah(): string
    {
        if ($this->changed_by === null) {
            return 'Sistem';
        }

        return $this->pengubah?->name ?? 'Akun dihapus';
    }
}
