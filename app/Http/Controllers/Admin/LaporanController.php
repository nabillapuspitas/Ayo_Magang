<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * =====================================================
     * LAPORAN PENDAFTARAN MAGANG
     * =====================================================
     *
     * Menampilkan statistik dan rekap seluruh pendaftaran
     * magang yang tercatat dalam sistem.
     *
     * Status pendaftaran:
     * - verifikasi
     * - perlu_perbaikan
     * - diterima
     * - selesai
     * - ditolak
     */
    public function index(Request $request): View
    {
        /*
         * =================================================
         * AMBIL DATA PENDAFTARAN
         * =================================================
         */

        $pendaftarans = Pendaftaran::query()
            ->with([
                'user',
                'division',
            ])
            ->latest()
            ->get();


        /*
         * =================================================
         * TOTAL PENDAFTARAN
         * =================================================
         */

        $totalPendaftaran = $pendaftarans->count();


        /*
         * =================================================
         * TOTAL BERDASARKAN STATUS
         * =================================================
         */

        // Menunggu verifikasi admin
        $totalVerifikasi = $pendaftarans
            ->where('status', 'verifikasi')
            ->count();


        // Dikembalikan untuk diperbaiki
        $totalPerbaikan = $pendaftarans
            ->where('status', 'perlu_perbaikan')
            ->count();


        // Peserta sedang menjalani magang
        $totalDiterima = $pendaftarans
            ->where('status', 'diterima')
            ->count();


        // Peserta telah menyelesaikan magang
        $totalSelesai = $pendaftarans
            ->where('status', 'selesai')
            ->count();


        // Pendaftaran ditolak
        $totalDitolak = $pendaftarans
            ->where('status', 'ditolak')
            ->count();


        /*
         * =================================================
         * TOTAL SEDANG DIPROSES
         * =================================================
         *
         * Digunakan jika di Blade ingin menampilkan
         * gabungan pendaftaran yang masih dalam proses:
         *
         * - Menunggu Verifikasi
         * - Perlu Perbaikan
         */

        $totalDiproses = $totalVerifikasi + $totalPerbaikan;


        /*
         * =================================================
         * BERDASARKAN JENIS PESERTA
         * =================================================
         */

        $totalMahasiswa = $pendaftarans
            ->filter(function ($pendaftaran) {
                return $pendaftaran->user?->jenis_peserta === 'mahasiswa';
            })
            ->count();


        $totalSiswaSmk = $pendaftarans
            ->filter(function ($pendaftaran) {
                return $pendaftaran->user?->jenis_peserta === 'siswa_smk';
            })
            ->count();


        /*
         * =================================================
         * DATA DIVISI
         * =================================================
         *
         * Tetap mengambil seluruh divisi agar divisi yang
         * belum memiliki pendaftaran juga dapat dihitung.
         */

        $divisions = Division::query()
            ->orderBy('name')
            ->get();


        /*
         * =================================================
         * REKAP PENDAFTARAN PER DIVISI
         * =================================================
         */

        $rekapDivisi = $divisions
            ->map(function ($division) use ($pendaftarans) {

                $items = $pendaftarans
                    ->where('division_id', $division->id);

                return [
                    'id' => $division->id,

                    'name' => $division->name,

                    'total' => $items->count(),

                    'verifikasi' => $items
                        ->where('status', 'verifikasi')
                        ->count(),

                    'perbaikan' => $items
                        ->where('status', 'perlu_perbaikan')
                        ->count(),

                    'diterima' => $items
                        ->where('status', 'diterima')
                        ->count(),

                    'selesai' => $items
                        ->where('status', 'selesai')
                        ->count(),

                    'ditolak' => $items
                        ->where('status', 'ditolak')
                        ->count(),
                ];
            })
            ->values();


        /*
         * =================================================
         * RETURN VIEW
         * =================================================
         */

        return view('admin.laporan', [

            'user' => auth()->user(),

            'pendaftarans' => $pendaftarans,

            // Total keseluruhan
            'totalPendaftaran' => $totalPendaftaran,

            // Statistik status
            'totalVerifikasi' => $totalVerifikasi,

            'totalPerbaikan' => $totalPerbaikan,

            'totalDiproses' => $totalDiproses,

            'totalDiterima' => $totalDiterima,

            'totalSelesai' => $totalSelesai,

            'totalDitolak' => $totalDitolak,

            // Jenis peserta
            'totalMahasiswa' => $totalMahasiswa,

            'totalSiswaSmk' => $totalSiswaSmk,

            // Rekap divisi
            'rekapDivisi' => $rekapDivisi,

            'divisions' => $divisions,

        ]);
    }
}