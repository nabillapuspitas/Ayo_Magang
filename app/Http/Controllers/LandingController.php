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
        | Mengambil divisi yang aktif untuk ditampilkan
        | pada halaman publik.
        |
        */

        $divisions = Division::query()
            ->where('is_active', true)
            ->orderBy('name', 'asc')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK DIVISI
        |--------------------------------------------------------------------------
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


        /*
        |--------------------------------------------------------------------------
        | TOTAL PESERTA SELESAI MAGANG
        |--------------------------------------------------------------------------
        */

        $totalDiterima = Pendaftaran::query()
            ->where('status', 'selesai')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL PENDAFTAR VERIFIKASI
        |--------------------------------------------------------------------------
        */

        $totalVerifikasi = Pendaftaran::query()
            ->where('status', 'verifikasi')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL PESERTA SEDANG MAGANG
        |--------------------------------------------------------------------------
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
        |
        */

        $heroDivision = $divisions->first(
            fn ($division) => filled($division->image)
        );


        /*
        |--------------------------------------------------------------------------
        | DATA ALUMNI UNTUK LANDING PAGE
        |--------------------------------------------------------------------------
        |
        | Data alumni LANGSUNG diambil dari tabel alumnis.
        |
        | Tabel alumnis merupakan sumber utama informasi
        | alumni yang dikelola oleh Admin melalui menu:
        |
        | Admin
        |   ↓
        | Informasi Alumni
        |   ↓
        | tabel alumnis
        |   ↓
        | Landing Page
        |
        | Data yang dikelola admin:
        |
        | - division_id
        | - internship_activity
        | - photo
        | - current_activity
        | - testimonial
        | - is_active
        |
        | Data dasar peserta berasal dari:
        |
        | Alumni
        |   ↓
        | Pendaftaran
        |   ↓
        | User
        |
        | Hanya alumni dengan status aktif yang akan
        | ditampilkan pada halaman publik.
        |
        */

        $alumnis = Alumni::query()

            /*
            |--------------------------------------------------------------------------
            | LOAD RELASI
            |--------------------------------------------------------------------------
            |
            | division
            |      → divisi yang dipilih atau diedit admin
            |
            | pendaftaran.user
            |      → nama, email, jenis peserta, institusi
            |
            | pendaftaran.division
            |      → divisi asli saat peserta magang
            |        sebagai cadangan apabila admin belum
            |        memilih divisi alumni.
            |
            */

            ->with([
                'division',
                'pendaftaran.user',
                'pendaftaran.division',
                'pendaftaran.riwayatSelesai',
            ])

            /*
            |--------------------------------------------------------------------------
            | HANYA ALUMNI AKTIF
            |--------------------------------------------------------------------------
            */

            ->where('is_active', true)

            /*
            |--------------------------------------------------------------------------
            | PERBAIKAN: PENANGANAN ALUMNI MANUAL (pendaftaran_id NULL)
            |--------------------------------------------------------------------------
            |
            | Menampilkan alumni jika:
            | 1. pendaftaran_id bernilai NULL (alumni manual buatan admin), ATAU
            | 2. Memiliki relasi pendaftaran dengan status 'selesai'.
            |
            */

            ->where(function ($query) {
                $query->whereNull('pendaftaran_id')
                      ->orWhereHas('pendaftaran', function ($subQuery) {
                          $subQuery->where('status', 'selesai');
                      });
            })

            /*
            |--------------------------------------------------------------------------
            | URUTAN DATA
            |--------------------------------------------------------------------------
            */

            ->latest('created_at')

            ->get();


        /*
        |--------------------------------------------------------------------------
        | TOTAL ALUMNI PUBLIK
        |--------------------------------------------------------------------------
        |
        | Total alumni yang:
        |
        | 1. Sudah dibuat pada Informasi Alumni Admin
        | 2. Status alumni aktif
        | 3. Pendaftaran sudah selesai ATAU diinput manual (pendaftaran_id null)
        |
        */

        // $totalAlumni = $alumnis->count();

        /*
        |--------------------------------------------------------------------------
        | TOTAL ALUMNI PUBLIK
        |--------------------------------------------------------------------------
        |
        | Mengambil langsung total baris berdasarkan count(alumnis.id).
        | Hanya menghitung alumni yang berstatus aktif (is_active = true).
        |
        */
        /*
        $totalAlumni = Alumni::query()
            ->where('is_active', true)
            ->count('id'); // Menghitung langsung SELECT COUNT(id) FROM alumnis
          
         */  
        // hanya alumni berstatus tampil (sesuai rancangan 6.2)
        $totalAlumni = Alumni::query()->where('is_active', true)->count('id');
            
        /*
        |--------------------------------------------------------------------------
        | DATA TAHUN ALUMNI
        |--------------------------------------------------------------------------
        |
        | Menggunakan accessor graduation_year dari
        | Model Alumni.
        |
        */

        $yearsAlumni = $alumnis

            ->map(function ($alumni) {

                return $alumni->graduation_year;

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
        | Menggunakan accessor display_division dari
        | Model Alumni.
        |
        */

        $alumniDivisions = $alumnis

            ->map(function ($alumni) {

                return $alumni->display_division;

            })

            ->filter()

            ->unique()

            ->sort()

            ->values();


        /*
        |--------------------------------------------------------------------------
        | RETURN LANDING PAGE
        |--------------------------------------------------------------------------
        */

        return view(
            'landing',
            compact(

                /*
                |--------------------------------------------------------------------------
                | DATA DIVISI
                |--------------------------------------------------------------------------
                */

                'divisions',
                'totalDivisi',
                'divisiAktif',
                'heroDivision',


                /*
                |--------------------------------------------------------------------------
                | DATA PENDAFTARAN
                |--------------------------------------------------------------------------
                */

                'totalPendaftar',
                'totalDiterima',
                'totalVerifikasi',
                'totalSedangMagang',


                /*
                |--------------------------------------------------------------------------
                | DATA ALUMNI
                |--------------------------------------------------------------------------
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


    /*
    |--------------------------------------------------------------------------
    | DETAIL DIVISI UNTUK PENGUNJUNG
    |--------------------------------------------------------------------------
    |
    | Pengunjung yang belum login dapat melihat detail divisi beserta
    | status kuota dan jurusan yang sesuai (use case "Pengunjung").
    |
    */

    public function divisi(Division $division)
    {
        if (!$division->is_active) {
            abort(404);
        }

        $daftar = function ($value): array {
            if (is_array($value)) {
                return array_values(array_filter($value, fn ($item) => filled($item)));
            }

            return filled($value) ? [$value] : [];
        };

        return view('divisi-publik', [
            'division' => $division,
            'duties' => $daftar($division->duties),
            'qualification' => $daftar($division->qualification),
            'requirements' => $daftar($division->requirements),
            'benefits' => $daftar($division->benefits),
            'divisiLain' => Division::query()
                ->where('is_active', true)
                ->whereKeyNot($division->id)
                ->orderBy('name')
                ->get(),
        ]);
    }
}
