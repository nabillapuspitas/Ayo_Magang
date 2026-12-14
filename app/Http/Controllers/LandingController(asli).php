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
            |     → divisi yang dipilih atau diedit admin
            |
            | pendaftaran.user
            |     → nama, email, jenis peserta, institusi
            |
            | pendaftaran.division
            |     → divisi asli saat peserta magang
            |       sebagai cadangan apabila admin belum
            |       memilih divisi alumni.
            |
            */

            ->with([
                'division',
                'pendaftaran.user',
                'pendaftaran.division',
            ])

            /*
            |--------------------------------------------------------------------------
            | HANYA ALUMNI AKTIF
            |--------------------------------------------------------------------------
            */

            ->where('is_active', true)

            /*
            |--------------------------------------------------------------------------
            | HANYA PESERTA YANG SUDAH SELESAI MAGANG
            |--------------------------------------------------------------------------
            */

            ->whereHas(
                'pendaftaran',
                function ($query) {

                    $query->where(
                        'status',
                        'selesai'
                    );

                }
            )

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
        | 3. Pendaftaran sudah selesai
        |
        */

        $totalAlumni = $alumnis->count();


        /*
        |--------------------------------------------------------------------------
        | DATA TAHUN ALUMNI
        |--------------------------------------------------------------------------
        |
        | Menggunakan accessor graduation_year dari
        | Model Alumni.
        |
        | Model Alumni mengambil tahun dari:
        |
        | pendaftaran.updated_at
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
        | Prioritas divisi:
        |
        | 1. Divisi yang dipilih/diedit admin
        |
        |        alumnis.division_id
        |
        | 2. Divisi asli dari Pendaftaran
        |
        |        pendaftarans.division_id
        |
        | Dengan demikian apabila admin mengubah divisi
        | alumni melalui Informasi Alumni, perubahan tersebut
        | langsung digunakan pada Landing Page.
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
}