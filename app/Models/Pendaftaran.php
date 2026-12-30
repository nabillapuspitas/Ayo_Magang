<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pendaftaran extends Model
{
    use HasFactory;

    /**
     * =====================================================
     * NAMA TABEL
     * =====================================================
     */
    protected $table = 'pendaftarans';


    /**
     * =====================================================
     * MASS ASSIGNMENT
     * =====================================================
     */
    protected $fillable = [

        /*
         * =================================================
         * RELASI
         * =================================================
         */

        'user_id',

        /*
         * Division ID digunakan untuk menyimpan
         * bagian / divisi penempatan peserta.
         *
         * Pada saat pendaftaran awal:
         * peserta otomatis didaftarkan melalui
         * Bagian Kesekretariatan (KESEK).
         *
         * Setelah proses verifikasi, peserta dapat
         * ditempatkan pada divisi sesuai keputusan
         * dari Bagian Kesekretariatan.
         */

        'division_id',

        // 'sistem' atau 'sekretariat'
        'ditempatkan_oleh',


        /*
         * =================================================
         * IDENTITAS MAHASISWA
         * =================================================
         */

        'nim',


        /*
         * =================================================
         * IDENTITAS SISWA SMK
         * =================================================
         */

        'nisn',


        /*
         * =================================================
         * DATA PENDIDIKAN
         * =================================================
         */

        'semester',

        'kelas',


        /*
         * =================================================
         * KONTAK
         * =================================================
         */

        'no_hp',


        /*
         * =================================================
         * DOKUMEN PENDAFTARAN
         * =================================================
         *
         * Dokumen wajib diunggah saat pendaftaran.
         *
         * Format yang diperbolehkan:
         *
         * - PDF
         * - ZIP
         * - RAR
         */

        'surat_pengantar',

        // rencana periode magang
        'tanggal_mulai',
        'tanggal_selesai',


        /*
         * =================================================
         * STATUS PENDAFTARAN
         * =================================================
         *
         * Alur utama:
         *
         * verifikasi
         *      ↓
         * perlu_perbaikan
         *      ↓
         * verifikasi
         *
         * atau:
         *
         * verifikasi
         *      ↓
         * diterima
         *      ↓
         * selesai
         *
         * atau:
         *
         * verifikasi
         *      ↓
         * ditolak
         */

        'status',


        /*
         * =================================================
         * CATATAN ADMIN
         * =================================================
         *
         * Digunakan untuk:
         *
         * - Memberikan catatan apabila dokumen
         *   perlu diperbaiki.
         *
         * - Memberikan informasi penerimaan.
         *
         * - Memberikan informasi penempatan
         *   peserta apabila diperlukan.
         */

        'catatan_admin',

        // Konfirmasi penerimaan, surat balasan, sertifikat
        'konfirmasi_terkirim_at',
        'surat_balasan',
        'surat_balasan_dikirim_at',
        'sertifikat',
        'sertifikat_dikirim_at',
    ];


    /**
     * =====================================================
     * CASTS
     * =====================================================
     */
    protected function casts(): array
    {
        return [

            'semester' => 'integer',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'konfirmasi_terkirim_at' => 'datetime',
            'surat_balasan_dikirim_at' => 'datetime',
            'sertifikat_dikirim_at' => 'datetime',

        ];
    }


    /**
     * =====================================================
     * RELASI USER
     * =====================================================
     *
     * Setiap data pendaftaran dimiliki oleh
     * satu pengguna / peserta magang.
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
     * RELASI DIVISI
     * =====================================================
     *
     * Menunjukkan divisi / bagian tempat
     * peserta tercatat atau ditempatkan.
     *
     * Pada pendaftaran awal, peserta
     * diarahkan melalui Bagian Kesekretariatan.
     *
     * Penempatan akhir dapat ditentukan oleh
     * Bagian Kesekretariatan sesuai kebutuhan.
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(
            Division::class,
            'division_id'
        );
    }


    /**
     * =====================================================
     * RELASI ALUMNI
     * =====================================================
     *
     * Satu data Pendaftaran dapat memiliki
     * satu data Alumni.
     *
     * Relasi ini digunakan untuk mengetahui
     * apakah pendaftaran yang telah selesai
     * sudah ditambahkan ke data Alumni.
     *
     * Pendaftaran
     *      ↓
     *    hasOne
     *      ↓
     *    Alumni
     */
    public function alumni(): HasOne
    {
        return $this->hasOne(
            Alumni::class,
            'pendaftaran_id'
        );
    }


    /**
     * =====================================================
     * CEK PENDAFTARAN MASIH AKTIF
     * =====================================================
     *
     * Pendaftaran dianggap masih aktif apabila:
     *
     * - Masih menunggu verifikasi.
     * - Dokumen perlu diperbaiki.
     * - Sudah diterima dan sedang menjalani magang.
     *
     * Peserta dengan status tersebut tidak dapat
     * membuat pendaftaran baru.
     */
    public function isAktif(): bool
    {
        return in_array(
            $this->status,
            [
                'verifikasi',
                'perlu_perbaikan',
                'diterima',
            ],
            true
        );
    }


    /**
     * =====================================================
     * CEK PERLU PERBAIKAN
     * =====================================================
     *
     * Status diberikan apabila terdapat dokumen
     * atau data pendaftaran yang perlu diperbaiki.
     */
    public function isPerluPerbaikan(): bool
    {
        return $this->status === 'perlu_perbaikan';
    }


    /**
     * =====================================================
     * CEK STATUS VERIFIKASI
     * =====================================================
     *
     * Pendaftaran sedang menunggu pemeriksaan
     * dari admin / Bagian Kesekretariatan.
     */
    public function isVerifikasi(): bool
    {
        return $this->status === 'verifikasi';
    }


    /**
     * =====================================================
     * CEK STATUS DITERIMA
     * =====================================================
     *
     * Peserta telah diterima untuk mengikuti
     * program magang dan sedang menjalani
     * kegiatan magang.
     */
    public function isDiterima(): bool
    {
        return $this->status === 'diterima';
    }


    /**
     * =====================================================
     * CEK STATUS SELESAI MAGANG
     * =====================================================
     *
     * Peserta telah menyelesaikan seluruh
     * kegiatan magang.
     */
    public function isSelesai(): bool
    {
        return $this->status === 'selesai';
    }


    /**
     * =====================================================
     * CEK STATUS DITOLAK
     * =====================================================
     *
     * Peserta dapat melakukan pendaftaran kembali
     * apabila pendaftaran sebelumnya ditolak.
     */
    public function isDitolak(): bool
    {
        return $this->status === 'ditolak';
    }


    /**
     * =====================================================
     * CEK PENDAFTARAN SUDAH FINAL
     * =====================================================
     *
     * Status final:
     *
     * - selesai
     * - ditolak
     */
    public function isFinal(): bool
    {
        return in_array(
            $this->status,
            [
                'selesai',
                'ditolak',
            ],
            true
        );
    }


    /**
     * =====================================================
     * CEK PESERTA BOLEH MENDAFTAR KEMBALI
     * =====================================================
     *
     * Peserta dapat membuat pendaftaran baru
     * apabila pendaftaran sebelumnya berstatus:
     *
     * - selesai
     * - ditolak
     */
    public function bisaDaftarKembali(): bool
    {
        return in_array(
            $this->status,
            [
                'selesai',
                'ditolak',
            ],
            true
        );
    }


    /**
     * =====================================================
     * CEK PESERTA DAPAT MENGIRIM ULANG DOKUMEN
     * =====================================================
     *
     * Dokumen hanya dapat dikirim ulang ketika
     * status pendaftaran adalah perlu_perbaikan.
     */
    public function bisaKirimUlangDokumen(): bool
    {
        return $this->status === 'perlu_perbaikan';
    }


    /**
     * =====================================================
     * LABEL STATUS
     * =====================================================
     */
    public function statusLabel(): string
    {
        return match ($this->status) {

            'verifikasi' =>
                'Menunggu Verifikasi',

            'perlu_perbaikan' =>
                'Perlu Perbaikan',

            'diterima' =>
                'Sedang Magang',

            'selesai' =>
                'Selesai Magang',

            'ditolak' =>
                'Ditolak',

            default =>
                'Tidak Diketahui',

        };
    }


    /**
     * =====================================================
     * LABEL JENIS PESERTA
     * =====================================================
     */
    public function jenisPesertaLabel(): string
    {
        return $this->user?->jenisPesertaLabel()
            ?? 'Peserta Magang';
    }


    /**
     * =====================================================
     * NOMOR IDENTITAS PESERTA
     * =====================================================
     *
     * Mahasiswa:
     * - NIM
     *
     * Siswa SMK:
     * - NISN
     */
    public function nomorIdentitas(): ?string
    {
        if ($this->user?->isSiswaSMK()) {
            return $this->nisn;
        }

        return $this->nim;
    }


    /**
     * =====================================================
     * LABEL NOMOR IDENTITAS
     * =====================================================
     */
    public function labelNomorIdentitas(): string
    {
        if ($this->user?->isSiswaSMK()) {
            return 'NISN';
        }

        return 'NIM';
    }


    /**
     * =====================================================
     * DATA PENDIDIKAN PESERTA
     * =====================================================
     *
     * Mahasiswa:
     * Semester X
     *
     * Siswa SMK:
     * Kelas
     */
    public function pendidikan(): ?string
    {
        if ($this->user?->isSiswaSMK()) {
            return $this->kelas;
        }

        if ($this->semester !== null) {
            return 'Semester ' . $this->semester;
        }

        return null;
    }


    /**
     * =====================================================
     * LABEL PENDIDIKAN
     * =====================================================
     */
    public function labelPendidikan(): string
    {
        if ($this->user?->isSiswaSMK()) {
            return 'Kelas';
        }

        return 'Semester';
    }


    /**
     * =====================================================
     * LABEL ASAL INSTANSI
     * =====================================================
     */
    public function labelAsalInstansi(): string
    {
        if ($this->user?->isSiswaSMK()) {
            return 'Asal Sekolah';
        }

        return 'Asal Perguruan Tinggi';
    }


    /**
     * =====================================================
     * LABEL JURUSAN
     * =====================================================
     */
    public function labelJurusan(): string
    {
        if ($this->user?->isSiswaSMK()) {
            return 'Kompetensi Keahlian / Jurusan';
        }

        return 'Program Studi';
    }


    /**
     * =====================================================
     * CEK PESERTA MAHASISWA
     * =====================================================
     */
    public function isMahasiswa(): bool
    {
        return $this->user?->isPesertaMahasiswa()
            ?? false;
    }


    /**
     * =====================================================
     * CEK PESERTA SISWA SMK
     * =====================================================
     */
    public function isSiswaSMK(): bool
    {
        return $this->user?->isSiswaSMK()
            ?? false;
    }


    /**
     * =====================================================
     * NOMOR IDENTITAS + LABEL
     * =====================================================
     *
     * Contoh:
     *
     * NIM: L200220001
     *
     * atau:
     *
     * NISN: 1234567890
     */
    public function identitasLengkap(): string
    {
        $label = $this->labelNomorIdentitas();

        $nomor = $this->nomorIdentitas();

        if (!$nomor) {
            return $label . ': -';
        }

        return $label . ': ' . $nomor;
    }


    /**
     * =====================================================
     * PENDIDIKAN + LABEL
     * =====================================================
     */
    public function pendidikanLengkap(): string
    {
        $label = $this->labelPendidikan();

        $pendidikan = $this->pendidikan();

        if (!$pendidikan) {
            return $label . ': -';
        }

        /*
         * Untuk mahasiswa, method pendidikan()
         * sudah menghasilkan format:
         *
         * Semester X
         */

        if ($this->isMahasiswa()) {
            return $pendidikan;
        }

        /*
         * Untuk siswa SMK.
         */

        return $label . ': ' . $pendidikan;
    }


    /**
     * =====================================================
     * CEK PENDAFTARAN MASUK MELALUI KESEK
     * =====================================================
     *
     * Helper ini dapat digunakan apabila
     * diperlukan untuk mengecek apakah
     * pendaftaran saat ini masih tercatat
     * pada Bagian Kesekretariatan.
     */
    public function melaluiKesekretariatan(): bool
    {
        if (!$this->relationLoaded('division')) {
            $this->load('division');
        }

        return $this->division !== null
            && str_contains(
                strtolower($this->division->name),
                'kesek'
            );
    }


    /**
     * =====================================================
     * NAMA PENEMPATAN
     * =====================================================
     *
     * Mengembalikan nama divisi yang saat ini
     * tercatat pada data pendaftaran.
     */
    public function namaPenempatan(): string
    {
        if (!$this->relationLoaded('division')) {
            $this->load('division');
        }

        return $this->division?->name
            ?? 'Menunggu penempatan dari Sekretariat';
    }


    /*
    |--------------------------------------------------------------------------
    | RIWAYAT STATUS
    |--------------------------------------------------------------------------
    */

    public function statusHistories(): HasMany
    {
        return $this->hasMany(
            PendaftaranStatusHistory::class,
            'pendaftaran_id'
        )->latest('id');
    }

    public function riwayatSelesai(): HasOne
    {
        // saat status berubah menjadi selesai (bukan catatan unggah sertifikat)
        return $this->hasOne(PendaftaranStatusHistory::class, 'pendaftaran_id')
            ->where('status_baru', 'selesai')
            ->where(fn ($q) => $q->whereNull('status_lama')->orWhere('status_lama', '!=', 'selesai'))
            ->oldest('id');
    }

    /**
     * Tanggal admin menandai magang selesai. Data lama yang belum punya
     * riwayat status memakai updated_at.
     */
    public function tanggalSelesai(): ?\Illuminate\Support\Carbon
    {
        if ($this->status !== 'selesai') {
            return null;
        }

        return $this->riwayatSelesai?->created_at ?? $this->updated_at;
    }

    /**
     * Catat perubahan status ke tabel riwayat.
     */
    public function catatRiwayat(
        ?string $statusLama,
        string $statusBaru,
        ?string $keterangan = null,
        ?int $changedBy = null
    ): PendaftaranStatusHistory {
        return PendaftaranStatusHistory::create([
            'pendaftaran_id' => $this->id,
            'status_lama' => $statusLama,
            'status_baru' => $statusBaru,
            'keterangan' => $keterangan,
            'changed_by' => $changedBy,
        ]);
    }

    public static function labelStatus(?string $status): string
    {
        return match ($status) {
            'verifikasi' => 'Menunggu Verifikasi',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'diterima' => 'Diterima',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
            null, '' => '-',
            default => ucfirst(str_replace('_', ' ', $status)),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | PENEMPATAN DIVISI (PERBAIKAN NO. 6)
    |--------------------------------------------------------------------------
    */

    public function sudahDitempatkan(): bool
    {
        return $this->division_id !== null;
    }

    public function menungguPenempatanSekretariat(): bool
    {
        return $this->division_id === null;
    }

    public function ditempatkanOlehLabel(): string
    {
        if ($this->division_id === null) {
            return 'Menunggu Sekretariat';
        }

        return match ($this->ditempatkan_oleh) {
            'sistem' => 'Sistem',
            'sekretariat' => 'Sekretariat',
            default => '-',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | DOKUMEN DARI ADMIN (SURAT BALASAN & SERTIFIKAT)
    |--------------------------------------------------------------------------
    */

    public function punyaSuratBalasan(): bool
    {
        return filled($this->surat_balasan);
    }

    public function punyaSertifikat(): bool
    {
        return filled($this->sertifikat);
    }

    public function bisaUnggahSuratBalasan(): bool
    {
        return in_array($this->status, ['diterima', 'selesai'], true);
    }

    /**
     * Magang sudah selesai, tetapi sertifikat belum diunggah admin.
     */
    public function menungguSertifikat(): bool
    {
        return $this->status === 'selesai' && !$this->punyaSertifikat();
    }

    public function bisaUnggahSertifikat(): bool
    {
        return $this->status === 'selesai';
    }

    public function konfirmasiSudahTerkirim(): bool
    {
        return $this->konfirmasi_terkirim_at !== null;
    }

    /**
     * Disk tempat surat pengantar tersimpan.
     * Unggahan baru disimpan di disk privat ("local");
     * unggahan lama mungkin masih di disk "public".
     */
    public function diskSuratPengantar(): ?string
    {
        if (! $this->surat_pengantar) {
            return null;
        }

        foreach (['local', 'public'] as $disk) {
            if (\Illuminate\Support\Facades\Storage::disk($disk)->exists($this->surat_pengantar)) {
                return $disk;
            }
        }

        return null;
    }


    /**
     * Rencana periode magang, contoh: 05/01/2027 s.d. 05/03/2027.
     */
    public function periodeMagang(): string
    {
        if (! $this->tanggal_mulai || ! $this->tanggal_selesai) {
            return '-';
        }

        return $this->tanggal_mulai->format('d/m/Y')
            . ' s.d. '
            . $this->tanggal_selesai->format('d/m/Y');
    }
}
