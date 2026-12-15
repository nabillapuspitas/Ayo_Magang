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
        'jurusan_terkait',
        'is_active',
        'kuota_penuh',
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
            'jurusan_terkait' =>
                'array',
            'kuota_penuh' =>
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


    /*
    |--------------------------------------------------------------------------
    | KUOTA & JURUSAN (PERBAIKAN NO. 5 & 6)
    |--------------------------------------------------------------------------
    */

    public function isKuotaPenuh(): bool
    {
        return (bool) $this->kuota_penuh;
    }

    public function isKuotaTersedia(): bool
    {
        return !$this->isKuotaPenuh();
    }

    public function kuotaLabel(): string
    {
        return $this->isKuotaPenuh()
            ? 'Kuota Penuh'
            : 'Kuota Tersedia';
    }

    /**
     * Daftar jurusan terkait yang sudah dibersihkan.
     */
    public function daftarJurusan(): array
    {
        return collect($this->jurusan_terkait ?? [])
            ->map(fn ($item) => trim((string) $item))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Apakah jurusan peserta cocok dengan divisi ini.
     *
     * Cocok jika salah satu jurusan terkait terkandung di jurusan
     * peserta, atau sebaliknya. Contoh: "Informatika" cocok dengan
     * "S1 Teknik Informatika".
     */
    public function cocokDenganJurusan(?string $jurusan): bool
    {
        $jurusanPeserta = self::normalisasiJurusan($jurusan);

        if ($jurusanPeserta === '') {
            return false;
        }

        foreach ($this->daftarJurusan() as $item) {

            $kata = self::normalisasiJurusan($item);

            if ($kata === '') {
                continue;
            }

            if (
                str_contains($jurusanPeserta, $kata)
                ||
                str_contains($kata, $jurusanPeserta)
            ) {
                return true;
            }
        }

        return false;
    }

    public static function normalisasiJurusan(?string $value): string
    {
        $value = mb_strtolower((string) $value);
        $value = preg_replace('/[^a-z0-9 ]+/u', ' ', $value);
        $value = preg_replace('/\s+/', ' ', $value);

        return trim($value);
    }

    /**
     * Jumlah peserta yang sedang menempati divisi
     * (menunggu verifikasi, perlu perbaikan, atau sedang magang).
     */
    public function jumlahPesertaAktif(): int
    {
        return $this->pendaftarans()
            ->whereIn('status', [
                'verifikasi',
                'perlu_perbaikan',
                'diterima',
            ])
            ->count();
    }
}
