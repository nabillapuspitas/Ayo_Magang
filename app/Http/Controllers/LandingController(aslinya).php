<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Division;
use App\Models\Pendaftaran;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * =====================================================
     * HALAMAN UTAMA PUBLIK
     * =====================================================
     *
     * Menampilkan seluruh data landing page dari database.
     * Tidak menggunakan data dummy.
     */
    public function index(): View
    {
        /*
        |--------------------------------------------------------------------------
        | DATA DIVISI
        |--------------------------------------------------------------------------
        |
        | Hanya mengambil divisi yang aktif untuk
        | ditampilkan pada halaman publik.
        */

        $divisions = Division::query()
            ->where('is_active', true)
            ->orderBy('name', 'asc')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK DIVISI
        |--------------------------------------------------------------------------
        |
        | Variabel ini tetap digunakan pada bagian
        | Tentang Program di landing page.
        */

        $totalDivisi = Division::query()
            ->count();


        $divisiAktif = Division::query()
            ->where('is_active', true)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK PENDAFTARAN
        |--------------------------------------------------------------------------
        */

        $totalPendaftar = Pendaftaran::query()
            ->count();


        $totalDiterima = Pendaftaran::query()
            ->where('status', 'selesai')
            ->count();


        $totalVerifikasi = Pendaftaran::query()
            ->where('status', 'verifikasi')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL PESERTA SEDANG MAGANG
        |--------------------------------------------------------------------------
        |
        | Mengambil jumlah pendaftaran dengan status
        | sedang magang.
        */

        $totalSedangMagang = Pendaftaran::query()
            ->where('status', 'sedang_magang')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | HERO DIVISION
        |--------------------------------------------------------------------------
        |
        | Mengambil divisi aktif pertama yang memiliki gambar
        | untuk digunakan pada bagian hero landing page.
        */

        $heroDivision = $divisions->first(
            fn ($division) => filled($division->image)
        );


        /*
        |--------------------------------------------------------------------------
        | DATA ALUMNI UNTUK LANDING PAGE
        |--------------------------------------------------------------------------
        |
        | Data alumni diambil langsung dari tabel alumnis,
        | yaitu data yang dikelola melalui halaman
        | Informasi Alumni pada admin.
        |
        | Struktur relasi:
        |
        | Alumni
        |   -> Pendaftaran
        |       -> User
        |       -> Division
        |
        | Data dari tabel alumnis:
        |
        | - photo
        | - current_activity
        | - institution
        | - testimonial
        | - is_active
        |
        | Data peserta dari relasi:
        |
        | - Nama
        | - Email
        | - Jenis peserta
        | - Divisi
        | - Tahun selesai
        |
        | Hanya alumni dengan status tampil aktif
        | yang akan muncul di landing page.
        */

        $alumnis = Alumni::query()
            ->with([
                'pendaftaran.user',
                'pendaftaran.division',
            ])
            ->where('is_active', true)
            ->whereHas(
                'pendaftaran',
                function ($query) {
                    $query->where(
                        'status',
                        'selesai'
                    );
                }
            )
            ->latest('created_at')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | TOTAL ALUMNI
        |--------------------------------------------------------------------------
        |
        | Total alumni yang benar-benar ditampilkan pada
        | landing page.
        */

        $totalAlumni = $alumnis->count();


        /*
        |--------------------------------------------------------------------------
        | DATA TAHUN ALUMNI
        |--------------------------------------------------------------------------
        |
        | Mengikuti alur Informasi Alumni Admin.
        |
        | Tahun alumni diambil dari updated_at pada data
        | pendaftaran karena tabel alumnis tidak memiliki
        | kolom graduation_year.
        */

        $yearsAlumni = $alumnis
            ->map(function ($alumni) {
                return $alumni
                    ->pendaftaran
                    ?->updated_at
                    ?->year;
            })
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();


        /*
        |--------------------------------------------------------------------------
        | TAHUN ALUMNI TERBARU
        |--------------------------------------------------------------------------
        */

        $tahunAlumniTerbaru = $yearsAlumni->first();


        /*
        |--------------------------------------------------------------------------
        | TAHUN ALUMNI TERTUA
        |--------------------------------------------------------------------------
        |
        | Digunakan apabila landing page ingin menampilkan
        | alumni dalam rentang 2 tahun terakhir.
        */

        $tahunAlumniTertua = $tahunAlumniTerbaru
            ? $tahunAlumniTerbaru - 1
            : null;


        /*
        |--------------------------------------------------------------------------
        | TOTAL ALUMNI PUBLIK
        |--------------------------------------------------------------------------
        */

        $totalAlumniPublik = $totalAlumni;


        /*
        |--------------------------------------------------------------------------
        | DATA DIVISI ALUMNI
        |--------------------------------------------------------------------------
        |
        | Mengambil divisi dari relasi pendaftaran.
        |
        | Hanya divisi yang benar-benar memiliki alumni aktif
        | yang dimasukkan ke dalam data ini.
        */

        $alumniDivisions = $alumnis
            ->map(function ($alumni) {
                return $alumni
                    ->pendaftaran
                    ?->division;
            })
            ->filter()
            ->unique('id')
            ->sortBy('name')
            ->values();


        /*
        |--------------------------------------------------------------------------
        | RETURN LANDING PAGE
        |--------------------------------------------------------------------------
        */

        return view(
            'landing',
            compact(
                'divisions',
                'totalDivisi',
                'divisiAktif',
                'totalPendaftar',
                'totalDiterima',
                'totalVerifikasi',
                'totalSedangMagang',
                'heroDivision',

                /*
                | Data Alumni
                */

                'alumnis',
                'totalAlumni',
                'yearsAlumni',
                'tahunAlumniTerbaru',
                'tahunAlumniTertua',
                'totalAlumniPublik',
                'alumniDivisions'
            )
        );
    }
}
