<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alumni extends Model
{
    use HasFactory;

    /**
     * =====================================================
     * MASS ASSIGNMENT
     * =====================================================
     *
     * Model Alumni saat ini hanya digunakan sebagai
     * representasi data alumni lama/relasi yang mungkin
     * masih tersimpan di database.
     *
     * Untuk halaman Informasi Alumni yang terbaru,
     * data alumni diambil langsung dari:
     *
     * Pendaftaran
     *      ↓
     * status = selesai
     *      ↓
     * User + Division
     *
     * Oleh karena itu model ini tidak lagi digunakan
     * untuk proses tambah/edit/hapus alumni.
     */
    protected $fillable = [
        'pendaftaran_id',
        'photo',
        'current_activity',
        'testimonial',
        'is_active',
    ];


    /**
     * =====================================================
     * CASTS
     * =====================================================
     */
    protected function casts(): array
    {
        return [
            'pendaftaran_id' => 'integer',
            'is_active' => 'boolean',
        ];
    }


    /**
     * =====================================================
     * RELASI PENDAFTARAN
     * =====================================================
     *
     * Satu data Alumni berhubungan dengan satu
     * data Pendaftaran.
     *
     * Alumni
     *      ↓
     * Pendaftaran
     */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(
            Pendaftaran::class,
            'pendaftaran_id'
        );
    }


    /**
     * =====================================================
     * CEK STATUS AKTIF
     * =====================================================
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }


    /**
     * =====================================================
     * CEK STATUS NONAKTIF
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
     * Catatan:
     * Untuk sistem Alumni otomatis terbaru,
     * status alumni sebenarnya ditentukan dari:
     *
     * pendaftarans.status = selesai
     *
     * Method ini dipertahankan untuk kompatibilitas
     * dengan data/model lama.
     */
    public function statusLabel(): string
    {
        return $this->is_active
            ? 'Aktif'
            : 'Nonaktif';
    }


    /**
     * =====================================================
     * CEK PENDAFTARAN SELESAI
     * =====================================================
     *
     * Digunakan untuk memastikan data Pendaftaran
     * memang telah menyelesaikan program magang.
     */
    public function isCompleted(): bool
    {
        return $this->pendaftaran?->status === 'selesai';
    }


    /**
     * =====================================================
     * NAMA PESERTA
     * =====================================================
     *
     * Sumber:
     *
     * Alumni
     *   ↓
     * Pendaftaran
     *   ↓
     * User
     *   ↓
     * name
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->pendaftaran
            ?->user
            ?->name
            ?? '-';
    }


    /**
     * =====================================================
     * EMAIL PESERTA
     * =====================================================
     *
     * Sumber:
     *
     * users.email
     */
    public function getDisplayEmailAttribute(): string
    {
        return $this->pendaftaran
            ?->user
            ?->email
            ?? '-';
    }


    /**
     * =====================================================
     * JENIS PESERTA
     * =====================================================
     *
     * Sumber:
     *
     * users.jenis_peserta
     *
     * Nilai:
     * - mahasiswa
     * - siswa_smk
     */
    public function getDisplayJenisPesertaAttribute(): string
    {
        $jenisPeserta = $this->pendaftaran
            ?->user
            ?->jenis_peserta;

        return match ($jenisPeserta) {

            'mahasiswa' => 'Mahasiswa',

            'siswa_smk' => 'Siswa SMK',

            default => '-',

        };
    }


    /**
     * =====================================================
     * LABEL ASAL INSTITUSI
     * =====================================================
     *
     * Label ditentukan berdasarkan jenis peserta.
     *
     * Mahasiswa
     *   → Asal Perguruan Tinggi
     *
     * Siswa SMK
     *   → Asal Sekolah
     */
    public function getDisplayInstitutionLabelAttribute(): string
    {
        $jenisPeserta = $this->pendaftaran
            ?->user
            ?->jenis_peserta;

        return match ($jenisPeserta) {

            'mahasiswa' => 'Asal Perguruan Tinggi',

            'siswa_smk' => 'Asal Sekolah',

            default => 'Asal Institusi',

        };
    }


    /**
     * =====================================================
     * ASAL INSTITUSI
     * =====================================================
     *
     * Data diambil langsung dari:
     *
     * users.asal_instansi
     *
     * Tidak lagi menggunakan:
     *
     * ❌ alumnis.institution
     * ❌ asal_kampus
     * ❌ asal_sekolah
     */
    public function getDisplayInstitutionAttribute(): string
    {
        return $this->pendaftaran
            ?->user
            ?->asal_instansi
            ?? '-';
    }


    /**
     * =====================================================
     * DIVISI PESERTA
     * =====================================================
     *
     * Sumber:
     *
     * Alumni
     *   ↓
     * Pendaftaran
     *   ↓
     * Division
     *   ↓
     * name
     */
    public function getDisplayDivisionAttribute(): string
    {
        return $this->pendaftaran
            ?->division
            ?->name
            ?? '-';
    }


    /**
     * =====================================================
     * TAHUN SELESAI MAGANG
     * =====================================================
     *
     * Tahun selesai diambil dari:
     *
     * pendaftarans.updated_at
     *
     * Karena Alumni hanya berasal dari Pendaftaran
     * yang berstatus "selesai".
     */
    public function getGraduationYearAttribute(): ?int
    {
        return $this->pendaftaran
            ?->updated_at
            ?->year;
    }


    /**
     * =====================================================
     * TANGGAL SELESAI MAGANG
     * =====================================================
     */
    public function getCompletionDateAttribute()
    {
        return $this->pendaftaran
            ?->updated_at;
    }


    /**
     * =====================================================
     * STATUS PENDAFTARAN
     * =====================================================
     *
     * Mengembalikan status pendaftaran peserta.
     */
    public function getRegistrationStatusAttribute(): string
    {
        return $this->pendaftaran
            ?->status
            ?? '-';
    }
}