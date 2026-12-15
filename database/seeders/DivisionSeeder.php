<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DivisionSeeder extends Seeder
{
    /**
     * Seed data divisi magang Diskominfo.
     */
    public function run(): void
    {
        DB::table('divisions')->insert([
            [
                'name' => 'Bidang Teknologi Informasi & Persandian',
                'slug' => 'teknologi-informasi',
                'category' => 'Teknologi Informasi',
                'image' => 'divisions/ti.png',

                'hero_description' =>
                    'Pelajari pengelolaan infrastruktur teknologi informasi, jaringan komputer, keamanan informasi, serta layanan digital pemerintahan bersama Bidang Teknologi Informasi & Persandian.',

                'program_description' =>
                    'Program Magang pada Bidang Teknologi Informasi dan Persandian memberikan kesempatan kepada mahasiswa maupun siswa SMK untuk memperoleh pengalaman kerja secara langsung dalam pengelolaan infrastruktur teknologi informasi, jaringan komputer, keamanan informasi, pengembangan layanan digital pemerintahan, integrasi sistem, serta implementasi persandian sesuai tugas dan fungsi Bidang Teknologi Informasi dan Persandian Dinas Komunikasi dan Informatika Kabupaten Grobogan.',

                'duties' => json_encode([
                    'Membantu pengelolaan infrastruktur teknologi informasi.',
                    'Membantu pemeliharaan jaringan komputer dan internet.',
                    'Membantu pengembangan serta pemeliharaan website dan aplikasi.',
                    'Membantu pengelolaan keamanan informasi.',
                    'Membantu dokumentasi kegiatan bidang teknologi informasi.',
                ]),

                'qualification' => json_encode([
                    'Memahami dasar jaringan komputer atau pemrograman.',
                    'Mampu mengoperasikan komputer dengan baik.',
                    'Mampu bekerja sama dalam tim.',
                    'Memiliki semangat belajar dan bertanggung jawab.',
                ]),

                'requirements' => json_encode([
                    'Surat Pengantar dari Kampus ataupun Sekolah.',
                ]),

                'benefits' => json_encode([
                    'Sertifikat resmi dari Diskominfo Kabupaten Grobogan.',
                    'Pengalaman kerja nyata di lingkungan pemerintahan.',
                    'Pendampingan langsung oleh mentor profesional.',
                    'Meningkatkan kemampuan teknis dan profesional.',
                ]),

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Bidang Pengelolaan Informasi & Komunikasi Publik',
                'slug' => 'informasi-komunikasi-publik',
                'category' => 'Komunikasi Publik',
                'image' => 'divisions/ikp.png',

                'hero_description' =>
                    'Pelajari pengelolaan informasi publik, media komunikasi pemerintah, dokumentasi kegiatan, serta pelayanan informasi kepada masyarakat.',

                'program_description' =>
                    'Program Magang pada Bidang Pengelolaan Informasi dan Komunikasi Publik memberikan kesempatan kepada mahasiswa maupun siswa SMK untuk memperoleh pengalaman dalam penyusunan konten informasi publik, publikasi media pemerintah, dokumentasi kegiatan, pelayanan keterbukaan informasi publik, serta komunikasi pemerintah dengan masyarakat sesuai tugas dan fungsi Bidang Pengelolaan Informasi dan Komunikasi Publik.',

                'duties' => json_encode([
                    'Membantu penyusunan konten informasi publik.',
                    'Membantu dokumentasi kegiatan pemerintahan.',
                    'Membantu pengelolaan media sosial dan website.',
                    'Membantu publikasi informasi kepada masyarakat.',
                    'Membantu pelayanan komunikasi publik.',
                ]),

                'qualification' => json_encode([
                    'Memiliki kemampuan komunikasi yang baik.',
                    'Mampu membuat konten kreatif.',
                    'Mampu bekerja sama dalam tim.',
                    'Memiliki semangat belajar dan bertanggung jawab.',
                ]),

                'requirements' => json_encode([
                    'Surat Pengantar dari Kampus ataupun Sekolah.',
                ]),

                'benefits' => json_encode([
                    'Sertifikat resmi dari Diskominfo Kabupaten Grobogan.',
                    'Pengalaman di bidang komunikasi publik.',
                    'Pendampingan langsung oleh mentor.',
                    'Meningkatkan kemampuan komunikasi, kreativitas, dan public speaking.',
                ]),

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Bidang Sistem Informasi, E-Government & Statistik',
                'slug' => 'sistem-informasi',
                'category' => 'Sistem Informasi',
                'image' => 'divisions/statistik.png',

                'hero_description' =>
                    'Pelajari pengembangan aplikasi pemerintahan, implementasi e-Government, Smart City, serta pengelolaan data statistik sektoral.',

                'program_description' =>
                    'Program Magang pada Bidang Sistem Informasi, E-Government dan Statistik memberikan kesempatan kepada mahasiswa maupun siswa SMK untuk memperoleh pengalaman dalam pengembangan aplikasi pemerintahan, implementasi layanan e-Government, pengelolaan Smart City, statistik sektoral, serta transformasi digital di lingkungan Pemerintah Kabupaten Grobogan.',

                'duties' => json_encode([
                    'Membantu pengembangan aplikasi pemerintahan.',
                    'Membantu pemeliharaan sistem informasi.',
                    'Membantu implementasi layanan e-Government.',
                    'Membantu pengolahan data statistik sektoral.',
                    'Membantu dokumentasi aplikasi dan sistem.',
                ]),

                'qualification' => json_encode([
                    'Memahami dasar pemrograman atau analisis data.',
                    'Mampu mengoperasikan komputer dengan baik.',
                    'Mampu bekerja sama dalam tim.',
                    'Memiliki semangat belajar dan bertanggung jawab.',
                ]),

                'requirements' => json_encode([
                    'Surat Pengantar dari Kampus ataupun Sekolah.',
                ]),

                'benefits' => json_encode([
                    'Sertifikat resmi dari Diskominfo Kabupaten Grobogan.',
                    'Pengalaman pengembangan aplikasi pemerintahan.',
                    'Pendampingan langsung oleh mentor profesional.',
                    'Meningkatkan kemampuan di bidang sistem informasi dan transformasi digital.',
                ]),

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Sekretariat',
                'slug' => 'sekretariat',
                'category' => 'Administrasi',
                'image' => 'divisions/sekretariat.png',

                'hero_description' =>
                    'Pelajari administrasi perkantoran, tata kelola organisasi, pelayanan administrasi umum, serta pengelolaan surat menyurat di lingkungan Diskominfo.',

                'program_description' =>
                    'Program Magang pada Sekretariat memberikan kesempatan kepada mahasiswa maupun siswa SMK untuk memperoleh pengalaman kerja secara langsung dalam administrasi perkantoran, pengelolaan surat masuk dan surat keluar, pengarsipan dokumen, administrasi kepegawaian, pelayanan administrasi umum, serta mendukung kegiatan perencanaan dan keuangan di lingkungan Dinas Komunikasi dan Informatika Kabupaten Grobogan.',

                'duties' => json_encode([
                    'Membantu administrasi perkantoran.',
                    'Membantu pengelolaan surat masuk dan surat keluar.',
                    'Membantu pengarsipan dokumen.',
                    'Membantu penyusunan dokumen administrasi.',
                    'Membantu pelayanan administrasi umum.',
                ]),

                'qualification' => json_encode([
                    'Mampu mengoperasikan Microsoft Office.',
                    'Teliti dalam mengelola administrasi.',
                    'Mampu bekerja sama dalam tim.',
                    'Memiliki semangat belajar dan bertanggung jawab.',
                ]),

                'requirements' => json_encode([
                    'Surat Pengantar dari Kampus ataupun Sekolah.',
                ]),

                'benefits' => json_encode([
                    'Sertifikat resmi dari Diskominfo Kabupaten Grobogan.',
                    'Pengalaman administrasi di lingkungan pemerintahan.',
                    'Pendampingan langsung oleh mentor profesional.',
                    'Meningkatkan kemampuan administrasi perkantoran.',
                ]),

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // isi jurusan terkait setiap divisi (dipakai untuk penempatan otomatis)
        (include database_path('migrations/2026_12_15_000001_isi_jurusan_terkait_divisi.php'))->up();

        // pasang foto kegiatan setiap divisi
        (include database_path('migrations/2026_12_15_000002_pasang_gambar_divisi.php'))->up();
    }
}
