<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| ISI JURUSAN TERKAIT SETIAP DIVISI
|--------------------------------------------------------------------------
|
| Mengisi kolom jurusan_terkait untuk divisi Diskominfo Grobogan agar
| peserta dapat ditempatkan otomatis sesuai jurusan.
|
| - Hanya mengisi divisi yang jurusan terkaitnya MASIH KOSONG,
|   jadi isian yang sudah diubah admin tidak ditimpa.
| - Divisi dikenali dari namanya.
| - Pencocokan memakai "mengandung kata", jadi "Informatika" juga cocok
|   dengan "S1 Teknik Informatika" / "Manajemen Informatika".
|   Karena itu kata yang terlalu umum (mis. "Komunikasi", "Manajemen")
|   sengaja tidak dipakai agar tidak salah tempat.
|
*/

return new class extends Migration
{
    private function daftar(): array
    {
        return [
            // urutan penting: e-government dicek sebelum teknologi informasi
            'egov' => [
                'cocok' => ['e-government', 'e government', 'statistik', 'sistem informasi'],
                'jurusan' => [
                    'Informatika',
                    'Teknik Informatika',
                    'Sistem Informasi',
                    'Ilmu Komputer',
                    'Rekayasa Perangkat Lunak',
                    'Manajemen Informatika',
                    'Statistika',
                    'Statistik',
                    'Sains Data',
                    'Data Science',
                    'Matematika',
                    'Aktuaria',
                ],
            ],
            'ti' => [
                'cocok' => ['persandian', 'teknologi informasi'],
                'jurusan' => [
                    'Teknologi Informasi',
                    'Teknik Komputer',
                    'Teknik Komputer dan Jaringan',
                    'Teknik Jaringan',
                    'Sistem Komputer',
                    'Teknik Elektro',
                    'Teknik Telekomunikasi',
                    'Keamanan Siber',
                    'Cyber Security',
                    'Kriptografi',
                    'Rekayasa Keamanan Siber',
                    'Sistem Informasi Jaringan dan Aplikasi',
                ],
            ],
            'ikp' => [
                'cocok' => ['komunikasi publik', 'informasi dan komunikasi', 'informasi & komunikasi'],
                'jurusan' => [
                    'Ilmu Komunikasi',
                    'Komunikasi Massa',
                    'Komunikasi dan Penyiaran Islam',
                    'Jurnalistik',
                    'Hubungan Masyarakat',
                    'Public Relations',
                    'Penyiaran',
                    'Broadcasting',
                    'Desain Komunikasi Visual',
                    'Desain Grafis',
                    'Multimedia',
                    'Produksi Film',
                    'Sastra Indonesia',
                    'Bahasa dan Sastra Indonesia',
                    'Ilmu Perpustakaan',
                ],
            ],
            'sekretariat' => [
                'cocok' => ['sekretariat'],
                'jurusan' => [
                    'Administrasi Perkantoran',
                    'Manajemen Perkantoran',
                    'Otomatisasi dan Tata Kelola Perkantoran',
                    'Manajemen Perkantoran dan Layanan Bisnis',
                    'Administrasi Publik',
                    'Administrasi Negara',
                    'Administrasi Bisnis',
                    'Ilmu Pemerintahan',
                    'Ilmu Administrasi',
                    'Akuntansi',
                    'Akuntansi dan Keuangan Lembaga',
                    'Ekonomi',
                    'Manajemen Keuangan',
                    'Manajemen Sumber Daya Manusia',
                    'Kearsipan',
                    'Ilmu Hukum',
                ],
            ],
        ];
    }

    public function up(): void
    {
        if (!Schema::hasTable('divisions') || !Schema::hasColumn('divisions', 'jurusan_terkait')) {
            return;
        }

        $daftar = $this->daftar();

        foreach (DB::table('divisions')->get(['id', 'name', 'jurusan_terkait']) as $divisi) {
            $isiLama = json_decode((string) $divisi->jurusan_terkait, true);

            if (is_array($isiLama) && count(array_filter($isiLama)) > 0) {
                continue; // sudah diisi admin, jangan ditimpa
            }

            $nama = mb_strtolower((string) $divisi->name);

            foreach ($daftar as $aturan) {
                foreach ($aturan['cocok'] as $kata) {
                    if (str_contains($nama, $kata)) {
                        DB::table('divisions')
                            ->where('id', $divisi->id)
                            ->update(['jurusan_terkait' => json_encode($aturan['jurusan'], JSON_UNESCAPED_UNICODE)]);

                        continue 3;
                    }
                }
            }
        }
    }

    public function down(): void
    {
        // Tidak menghapus isian agar data admin tidak hilang.
    }
};
