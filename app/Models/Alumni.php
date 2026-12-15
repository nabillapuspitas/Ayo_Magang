<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alumni extends Model
{
    use HasFactory;


    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    |
    | Kolom yang dapat diisi melalui proses tambah dan edit
    | oleh admin.
    |
    */

    protected $fillable = [
        'pendaftaran_id',
        'nama',
        'division_id',
        'photo',
        'internship_activity',
        'current_activity',
        'testimonial',
        'is_active',
    ];


    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'pendaftaran_id' => 'integer',
            'division_id' => 'integer',
            'is_active' => 'boolean',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI PENDAFTARAN
    |--------------------------------------------------------------------------
    |
    | Satu Alumni dapat terhubung dengan satu data
    | Pendaftaran.
    |
    | Alumni
    |    ↓
    | Pendaftaran
    |
    */

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(
            Pendaftaran::class,
            'pendaftaran_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI DIVISI
    |--------------------------------------------------------------------------
    |
    | Divisi pada data Alumni dapat dipilih dan diubah
    | oleh admin tanpa mengubah riwayat divisi pada
    | Pendaftaran.
    |
    | Alumni
    |    ↓
    | Division
    |
    */

    public function division(): BelongsTo
    {
        return $this->belongsTo(
            Division::class,
            'division_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CEK STATUS AKTIF
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }


    /*
    |--------------------------------------------------------------------------
    | CEK STATUS NONAKTIF
    |--------------------------------------------------------------------------
    */

    public function isInactive(): bool
    {
        return !$this->isActive();
    }


    /*
    |--------------------------------------------------------------------------
    | LABEL STATUS
    |--------------------------------------------------------------------------
    */

    public function statusLabel(): string
    {
        return $this->isActive()
            ? 'Aktif'
            : 'Nonaktif';
    }


    /*
    |--------------------------------------------------------------------------
    | CEK PENDAFTARAN SELESAI
    |--------------------------------------------------------------------------
    |
    | Jika alumni terhubung dengan Pendaftaran, method ini
    | memastikan status pendaftaran sudah selesai.
    |
    | Alumni manual tanpa pendaftaran tetap dapat dikelola
    | oleh admin.
    |
    */

    public function isCompleted(): bool
    {
        if (!$this->pendaftaran) {
            return false;
        }

        return $this->pendaftaran->status === 'selesai';
    }


    /*
    |--------------------------------------------------------------------------
    | NAMA PESERTA
    |--------------------------------------------------------------------------
    */
    /*
    public function getDisplayNameAttribute(): string
    {
        return $this->pendaftaran
            ?->user
            ?->name
            ?? '-';
    }
    */
    // 1. Accessor Nama Alumni
    public function getDisplayNameAttribute()
    {
        // Jika pendaftaran_id NULL atau kolom nama di tabel alumnis terisi, utamakan $this->nama
        if (!empty($this->nama)) {
            return $this->nama;
        }
    
        // Fallback ke relasi pendaftaran -> user jika pendaftaran_id ada
        return $this->pendaftaran?->user?->name 
            ?? $this->pendaftaran?->nama 
            ?? '-';
    }

    /*
    |--------------------------------------------------------------------------
    | EMAIL PESERTA
    |--------------------------------------------------------------------------
    */

    public function getDisplayEmailAttribute(): string
    {
        return $this->pendaftaran
            ?->user
            ?->email
            ?? '-';
    }


    /*
    |--------------------------------------------------------------------------
    | JENIS PESERTA
    |--------------------------------------------------------------------------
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


    /*
    |--------------------------------------------------------------------------
    | LABEL ASAL INSTITUSI
    |--------------------------------------------------------------------------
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


    /*
    |--------------------------------------------------------------------------
    | ASAL INSTITUSI
    |--------------------------------------------------------------------------
    */

    public function getDisplayInstitutionAttribute(): string
    {
        return $this->pendaftaran
            ?->user
            ?->asal_instansi
            ?? '-';
    }


    /*
    |--------------------------------------------------------------------------
    | DIVISI ALUMNI
    |--------------------------------------------------------------------------
    |
    | Prioritas:
    |
    | 1. division_id pada tabel alumnis
    | 2. division_id dari Pendaftaran
    |
    */

    public function getDisplayDivisionAttribute(): string
    {
        /*
        | Perbaikan: divisi alumni diambil otomatis dari data
        | pendaftarannya. Divisi manual hanya dipakai untuk alumni
        | lama yang tidak memiliki data pendaftaran di website.
        */
        if ($this->pendaftaran?->division) {
            return $this->pendaftaran->division->name;
        }

        if ($this->division) {
            return $this->division->name;
        }

        return '-';
    }


    /*
    |--------------------------------------------------------------------------
    | SAAT MAGANG MENGERJAKAN APA
    |--------------------------------------------------------------------------
    */

    public function getDisplayInternshipActivityAttribute(): string
    {
        return filled($this->internship_activity)
            ? $this->internship_activity
            : '-';
    }


    /*
    |--------------------------------------------------------------------------
    | AKTIVITAS SAAT INI
    |--------------------------------------------------------------------------
    */

    public function getDisplayCurrentActivityAttribute(): string
    {
        return filled($this->current_activity)
            ? $this->current_activity
            : '-';
    }


    /*
    |--------------------------------------------------------------------------
    | TAHUN SELESAI MAGANG
    |--------------------------------------------------------------------------
    |
    | Diambil dari tanggal update Pendaftaran.
    |
    */
    
    /*
    public function getGraduationYearAttribute(): ?int
    {
        return $this->pendaftaran
            ?->updated_at
            ?->year;
    }

    */
    
    // 2. Accessor Tahun Alumni
    /*
    public function getGraduationYearAttribute()
    {
        // Jika kolom graduation_year / tahun di tabel alumnis terisi, pakai itu
        if (!empty($this->attributes['updated_at'])) {
            return $this->attributes['updated_at'];
        }
    
        // Jika kosong tapi ada pendaftaran, ambil tahun pendaftaran
        if ($this->pendaftaran?->created_at) {
            return $this->pendaftaran->created_at->format('Y');
        }
    
        // Fallback jika tetap tidak ada
        return $this->created_at ? $this->created_at->format('Y') : '-';
    }
    */
    
    /**
     * ACCESSOR TAHUN ALUMNI
     *
     * Logika Penentuan Tahun:
     * 1. Jika terhubung ke tabel pendaftarans -> Ambil tahun dari pendaftarans.updated_at.
     * 2. Jika alumni manual (pendaftaran_id NULL) -> Ambil tahun dari alumnis.created_at.
     */
    public function getGraduationYearAttribute()
    {
        // 1. Jika ada relasi pendaftaran & memiliki data updated_at
        if ($this->pendaftaran?->updated_at) {
            return $this->pendaftaran->updated_at->format('Y');
        }
    
        // 2. Fallback untuk alumni manual: Ambil tahun dari created_at milik tabel alumnis
        if ($this->created_at) {
            return $this->created_at->format('Y');
        }
    
        // 3. Cadangan akhir jika data tanggal tidak tersedia
        return '-';
    }
    
    
    
    /*
    |--------------------------------------------------------------------------
    | TANGGAL SELESAI MAGANG
    |--------------------------------------------------------------------------
    */

    public function getCompletionDateAttribute()
    {
        return $this->pendaftaran
            ?->updated_at;
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    public function getRegistrationStatusAttribute(): string
    {
        return $this->pendaftaran
            ?->status
            ?? '-';
    }


    /*
    |--------------------------------------------------------------------------
    | URL FOTO ALUMNI
    |--------------------------------------------------------------------------
    */

    public function getPhotoUrlAttribute(): ?string
    {
        if (blank($this->photo)) {
            return null;
        }

        return asset(
            'storage/' . $this->photo
        );
    }
}
