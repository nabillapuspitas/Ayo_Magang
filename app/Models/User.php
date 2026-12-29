<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements MustVerifyEmail
{
    /*
    | Level pengguna:
    | - end user  : peserta (role = mahasiswa; jenis_peserta mahasiswa / siswa_smk)
    | - admin     : staf pengelola magang
    | - superadmin: admin + kelola akun admin & pengaturan sistem
    */
    public const ROLE_ADMIN = 'admin';
    public const ROLE_SUPERADMIN = 'superadmin';
    public const ROLE_PENGELOLA = ['admin', 'superadmin'];

    use HasFactory, Notifiable;


    /**
     * =====================================================
     * MASS ASSIGNMENT
     * =====================================================
     *
     * Sistem mendukung dua jenis peserta magang:
     *
     * 1. Mahasiswa
     * 2. Siswa SMK
     *
     * Pembagian dilakukan menggunakan:
     *
     * role
     * jenis_peserta
     *
     * role:
     * - admin
     * - mahasiswa
     *
     * jenis_peserta:
     * - mahasiswa
     * - siswa_smk
     */
    protected $fillable = [

        // =================================================
        // DATA AKUN
        // =================================================

        'name',

        'email',

        'password',

        'role',


        // =================================================
        // JENIS PESERTA
        // =================================================

        'jenis_peserta',


        // =================================================
        // IDENTITAS MAHASISWA
        // =================================================
        //
        // Digunakan jika:
        //
        // jenis_peserta = mahasiswa
        //
        // NIM terisi.
        //

        'nim',


        // =================================================
        // IDENTITAS SISWA SMK
        // =================================================
        //
        // Digunakan jika:
        //
        // jenis_peserta = siswa_smk
        //
        // NISN dan kelas terisi.
        //

        'nisn',

        'kelas',


        // =================================================
        // DATA PENDIDIKAN
        // =================================================

        'asal_instansi',

        'jenjang',

        'jurusan',

        'semester',


        // =================================================
        // KONTAK & FOTO
        // =================================================

        'no_hp',

        'alamat',

        'foto_profil',
    ];


    /**
     * =====================================================
     * HIDDEN
     * =====================================================
     *
     * Field sensitif tidak ditampilkan ketika model
     * diubah menjadi array atau JSON.
     */
    protected $hidden = [

        'password',

        'remember_token',
    ];


    /**
     * =====================================================
     * CASTS
     * =====================================================
     */
    protected function casts(): array
    {
        return [

            // Waktu verifikasi email
            'email_verified_at' => 'datetime',

            // Password otomatis di-hash Laravel
            'password' => 'hashed',

            // Semester berupa integer
            'semester' => 'integer',
        ];
    }


    /**
     * =====================================================
     * RELASI PENDAFTARAN
     * =====================================================
     *
     * Satu user dapat memiliki banyak pendaftaran magang.
     *
     * users
     *    ↓
     * pendaftarans
     */
    public function pendaftarans(): HasMany
    {
        return $this->hasMany(
            Pendaftaran::class,
            'user_id'
        );
    }


    /**
     * =====================================================
     * RELASI NOTIFIKASI
     * =====================================================
     *
     * Satu user dapat memiliki banyak notifikasi.
     *
     * Digunakan oleh:
     *
     * $user->notifications()
     *
     * Contoh:
     *
     * $user->notifications()
     *     ->latest()
     *     ->get();
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(
            Notification::class,
            'user_id'
        );
    }


    /**
     * =====================================================
     * CEK ROLE ADMIN
     * =====================================================
     *
     * Menghasilkan true jika:
     *
     * role = admin
     */
    /**
     * Verifikasi akun mengikuti metode yang dipilih Super Admin
     * (email, WhatsApp, Telegram, atau manual).
     */
    public function sendEmailVerificationNotification(): void
    {
        app(\App\Services\VerifikasiAkunService::class)->kirim($this);
    }


    public function isAdmin(): bool
    {
        return in_array($this->role, self::ROLE_PENGELOLA, true);
    }


    /**
     * =====================================================
     * CEK SUPERADMIN
     * =====================================================
     *
     * Superadmin = admin + boleh mengelola akun admin
     * (tambah, hapus, ubah level) dan pengaturan sistem.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }


    /**
     * Query: semua pengelola (admin & superadmin).
     */
    public function scopePengelola($query)
    {
        return $query->whereIn('role', self::ROLE_PENGELOLA);
    }


    /**
     * =====================================================
     * CEK ROLE PESERTA
     * =====================================================
     *
     * Semua peserta magang menggunakan:
     *
     * role = mahasiswa
     *
     * baik:
     *
     * - Mahasiswa
     * - Siswa SMK
     *
     * Jenis peserta dibedakan menggunakan:
     *
     * jenis_peserta
     *
     * Method ini tetap menggunakan nama
     * isMahasiswa() karena middleware peserta
     * yang sudah ada menggunakan method tersebut.
     */
    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }


    /**
     * =====================================================
     * CEK JENIS PESERTA MAHASISWA
     * =====================================================
     *
     * true jika:
     *
     * jenis_peserta = mahasiswa
     */
    public function isPesertaMahasiswa(): bool
    {
        return $this->jenis_peserta === 'mahasiswa';
    }


    /**
     * =====================================================
     * CEK JENIS PESERTA SISWA SMK
     * =====================================================
     *
     * true jika:
     *
     * jenis_peserta = siswa_smk
     */
    public function isSiswaSMK(): bool
    {
        return $this->jenis_peserta === 'siswa_smk';
    }


    /**
     * =====================================================
     * LABEL JENIS PESERTA
     * =====================================================
     *
     * Digunakan untuk menampilkan:
     *
     * Mahasiswa
     * Siswa SMK
     */
    public function jenisPesertaLabel(): string
    {
        return match ($this->jenis_peserta) {

            'mahasiswa' => 'Mahasiswa',

            'siswa_smk' => 'Siswa SMK',

            default => 'Peserta Magang',
        };
    }


    /**
     * =====================================================
     * NOMOR IDENTITAS PESERTA
     * =====================================================
     *
     * Mahasiswa:
     * NIM
     *
     * Siswa SMK:
     * NISN
     */
    public function nomorIdentitas(): ?string
    {
        if ($this->isSiswaSMK()) {

            return $this->nisn;
        }

        return $this->nim;
    }


    /**
     * =====================================================
     * LABEL NOMOR IDENTITAS
     * =====================================================
     *
     * Mahasiswa → NIM
     * Siswa SMK → NISN
     */
    public function labelNomorIdentitas(): string
    {
        if ($this->isSiswaSMK()) {

            return 'NISN';
        }

        return 'NIM';
    }


    /**
     * =====================================================
     * LABEL ASAL INSTANSI
     * =====================================================
     *
     * Mahasiswa:
     * Asal Perguruan Tinggi
     *
     * Siswa SMK:
     * Asal Sekolah
     */
    public function labelAsalInstansi(): string
    {
        if ($this->isSiswaSMK()) {

            return 'Asal Sekolah';
        }

        return 'Asal Perguruan Tinggi';
    }


    /**
     * =====================================================
     * LABEL JURUSAN
     * =====================================================
     *
     * Mahasiswa:
     * Program Studi
     *
     * Siswa SMK:
     * Kompetensi Keahlian / Jurusan
     */
    public function labelJurusan(): string
    {
        if ($this->isSiswaSMK()) {

            return 'Kompetensi Keahlian / Jurusan';
        }

        return 'Program Studi';
    }


    /**
     * =====================================================
     * LABEL DATA PENDIDIKAN
     * =====================================================
     *
     * Mahasiswa:
     * Semester
     *
     * Siswa SMK:
     * Kelas
     */
    public function pendidikanLabel(): string
    {
        if ($this->isSiswaSMK()) {

            return 'Kelas';
        }

        return 'Semester';
    }


    /**
     * =====================================================
     * NILAI DATA PENDIDIKAN
     * =====================================================
     *
     * Mahasiswa:
     * Semester 6
     *
     * Siswa SMK:
     * XI RPL 1
     */
    public function pendidikanValue(): ?string
    {
        if ($this->isSiswaSMK()) {

            return $this->kelas;
        }

        if ($this->semester === null) {

            return null;
        }

        return 'Semester ' . $this->semester;
    }


    /**
     * =====================================================
     * INFORMASI PESERTA
     * =====================================================
     *
     * Helper untuk mendapatkan data utama peserta
     * dalam satu array.
     *
     * Bisa digunakan oleh:
     *
     * - Dashboard
     * - Profile
     * - Status
     * - Admin
     * - Detail pendaftaran
     */
    public function pesertaInfo(): array
    {
        return [

            'jenis' =>
                $this->jenisPesertaLabel(),

            'nomor_identitas' =>
                $this->nomorIdentitas(),

            'label_nomor_identitas' =>
                $this->labelNomorIdentitas(),

            'asal_instansi' =>
                $this->asal_instansi,

            'label_instansi' =>
                $this->labelAsalInstansi(),

            'jurusan' =>
                $this->jurusan,

            'label_jurusan' =>
                $this->labelJurusan(),

            'pendidikan' =>
                $this->pendidikanValue(),

            'label_pendidikan' =>
                $this->pendidikanLabel(),

            'no_hp' =>
                $this->no_hp,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | KELOLA AKUN
    |--------------------------------------------------------------------------
    */

    public function roleLabel(): string
    {
        if ($this->isSuperAdmin()) {
            return 'Super Admin';
        }

        if ($this->isAdmin()) {
            return 'Admin';
        }

        return $this->jenisPesertaLabel();
    }

    /**
     * Nomor WhatsApp dalam format internasional (62xxxxxxxx).
     */
    public function nomorWhatsApp(): ?string
    {
        return \App\Services\WhatsAppService::formatNomor($this->no_hp);
    }

    /**
     * Email reset password dalam Bahasa Indonesia.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(
            new \App\Notifications\ResetPasswordIndonesia($token)
        );
    }
}
