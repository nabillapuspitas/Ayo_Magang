<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Division extends Model
{
    use HasFactory;


    /**
     * =====================================================
     * MASS ASSIGNMENT
     * =====================================================
     *
     * Field yang boleh diisi melalui mass assignment.
     */
    protected $fillable = [

        'name',

        'slug',

        'category',

        'image',

        'hero_description',

        'program_description',

        'duties',

        'qualification',

        'requirements',

        'benefits',

        'is_active',

    ];


    /**
     * =====================================================
     * CASTS
     * =====================================================
     *
     * Field JSON otomatis diubah menjadi array.
     *
     * is_active otomatis menjadi boolean.
     */
    protected function casts(): array
    {
        return [

            'duties' =>
                'array',

            'qualification' =>
                'array',

            'requirements' =>
                'array',

            'benefits' =>
                'array',

            'is_active' =>
                'boolean',

        ];
    }


    /**
     * =====================================================
     * RELASI PENDAFTARAN
     * =====================================================
     *
     * Satu divisi dapat memiliki banyak
     * pendaftaran magang.
     *
     * Contoh:
     *
     * $division->pendaftarans
     */
    public function pendaftarans(): HasMany
    {
        return $this->hasMany(
            Pendaftaran::class,
            'division_id'
        );
    }


    /**
     * =====================================================
     * CEK DIVISI AKTIF
     * =====================================================
     *
     * Digunakan untuk mengecek apakah divisi
     * masih dapat dipilih oleh peserta.
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }


    /**
     * =====================================================
     * CEK DIVISI NONAKTIF
     * =====================================================
     */
    public function isInactive(): bool
    {
        return $this->is_active === false;
    }


    /**
     * =====================================================
     * LABEL STATUS
     * =====================================================
     *
     * Digunakan untuk menampilkan:
     *
     * Aktif
     * Nonaktif
     */
    public function statusLabel(): string
    {
        return $this->is_active
            ? 'Aktif'
            : 'Nonaktif';
    }


    /**
     * =====================================================
     * JUMLAH PENDAFTAR
     * =====================================================
     *
     * Menghitung jumlah seluruh pendaftaran
     * pada divisi ini.
     */
    public function jumlahPendaftar(): int
    {
        return $this->pendaftarans()->count();
    }


    /**
     * =====================================================
     * JUMLAH PENDAFTAR MENUNGGU VERIFIKASI
     * =====================================================
     *
     * Hanya pendaftaran dengan status:
     *
     * verifikasi
     *
     * yang dianggap masih aktif.
     */
    public function jumlahMenungguVerifikasi(): int
    {
        return $this->pendaftarans()
            ->where('status', 'verifikasi')
            ->count();
    }


    /**
     * =====================================================
     * JUMLAH PENDAFTAR DITERIMA
     * =====================================================
     */
    public function jumlahDiterima(): int
    {
        return $this->pendaftarans()
            ->where('status', 'diterima')
            ->count();
    }


    /**
     * =====================================================
     * JUMLAH PENDAFTAR DITOLAK
     * =====================================================
     */
    public function jumlahDitolak(): int
    {
        return $this->pendaftarans()
            ->where('status', 'ditolak')
            ->count();
    }
}