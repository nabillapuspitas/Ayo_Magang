<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumniController extends Controller
{
    /**
     * Menampilkan informasi alumni secara otomatis.
     *
     * Alumni = peserta magang yang pendaftarannya
     * memiliki status "selesai".
     *
     * Tidak ada proses tambah, edit, atau hapus alumni.
     */
    public function index(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | QUERY ALUMNI
        |--------------------------------------------------------------------------
        |
        | Data langsung diambil dari tabel pendaftarans.
        | Data nama, email, jenis peserta, dan asal institusi
        | berasal dari relasi User.
        | Data divisi berasal dari relasi Division.
        |
        */

        $query = Pendaftaran::query()
            ->with([
                'user',
                'division',
            ])
            ->where('status', 'selesai');


        /*
        |--------------------------------------------------------------------------
        | PENCARIAN
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request
                ->string('search')
                ->toString();

            $query->where(function ($q) use ($search) {

                $q->whereHas('user', function ($userQuery) use ($search) {

                    $userQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere(
                            'asal_instansi',
                            'like',
                            "%{$search}%"
                        );

                })->orWhereHas('division', function ($divisionQuery) use ($search) {

                    $divisionQuery->where(
                        'name',
                        'like',
                        "%{$search}%"
                    );

                });
            });
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER TAHUN
        |--------------------------------------------------------------------------
        */

        if ($request->filled('year')) {

            $year = (int) $request->input('year');

            $query->whereYear(
                'updated_at',
                $year
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER JENIS PESERTA
        |--------------------------------------------------------------------------
        */

        if ($request->filled('jenis_peserta')) {

            $jenisPeserta = $request->input('jenis_peserta');

            $query->whereHas('user', function ($q) use ($jenisPeserta) {

                $q->where(
                    'jenis_peserta',
                    $jenisPeserta
                );

            });
        }


        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $alumnis = $query
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | DAFTAR TAHUN ALUMNI
        |--------------------------------------------------------------------------
        */

        $years = Pendaftaran::query()
            ->where('status', 'selesai')
            ->whereNotNull('updated_at')
            ->get(['updated_at'])
            ->map(function ($item) {

                return $item->updated_at?->year;

            })
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();


        /*
        |--------------------------------------------------------------------------
        | TOTAL ALUMNI
        |--------------------------------------------------------------------------
        */

        $totalAlumni = Pendaftaran::query()
            ->where('status', 'selesai')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL MAHASISWA
        |--------------------------------------------------------------------------
        */

        $totalMahasiswa = Pendaftaran::query()
            ->where('status', 'selesai')
            ->whereHas('user', function ($q) {

                $q->where(
                    'jenis_peserta',
                    'mahasiswa'
                );

            })
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL SISWA SMK
        |--------------------------------------------------------------------------
        */

        $totalSiswaSMK = Pendaftaran::query()
            ->where('status', 'selesai')
            ->whereHas('user', function ($q) {

                $q->where(
                    'jenis_peserta',
                    'siswa_smk'
                );

            })
            ->count();


        /*
        |--------------------------------------------------------------------------
        | ALUMNI 2 TAHUN TERAKHIR
        |--------------------------------------------------------------------------
        */

        $recentAlumni = Pendaftaran::query()
            ->where('status', 'selesai')
            ->where(
                'updated_at',
                '>=',
                now()->subYears(2)
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK ALUMNI PER DIVISI
        |--------------------------------------------------------------------------
        */

        $alumniPerDivisi = Pendaftaran::query()
            ->with('division')
            ->where('status', 'selesai')
            ->get()
            ->groupBy(function ($pendaftaran) {

                return $pendaftaran
                    ->division
                    ?->name
                    ?? 'Divisi Tidak Diketahui';

            })
            ->map(function ($items, $name) {

                return [
                    'name' => $name,
                    'total' => $items->count(),
                ];

            })
            ->sortByDesc('total')
            ->values();


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('admin.alumni', [

            'alumnis' => $alumnis,

            'years' => $years,

            'totalAlumni' => $totalAlumni,

            'totalMahasiswa' => $totalMahasiswa,

            'totalSiswaSMK' => $totalSiswaSMK,

            'recentAlumni' => $recentAlumni,

            'alumniPerDivisi' => $alumniPerDivisi,

            'title' => 'Informasi Alumni',

            'pageTitle' => 'Informasi Alumni',

        ]);
    }
}
