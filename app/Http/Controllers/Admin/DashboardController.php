<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Pendaftaran;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * =====================================================
     * DASHBOARD ADMIN
     * =====================================================
     *
     * Menampilkan ringkasan sistem program magang.
     */
    public function index(): View
    {
        /*
         * =====================================================
         * STATISTIK PROGRES PESERTA MAGANG
         * =====================================================
         */

        // Menunggu verifikasi admin
        $pendaftaranVerifikasi = Pendaftaran::query()
            ->where('status', 'verifikasi')
            ->count();


        // Dikembalikan kepada peserta untuk diperbaiki
        $pendaftaranPerluPerbaikan = Pendaftaran::query()
            ->where('status', 'perlu_perbaikan')
            ->count();


        // Peserta diterima dan sedang menjalani magang
        $pendaftaranDiterima = Pendaftaran::query()
            ->where('status', 'diterima')
            ->count();


        // Peserta telah menyelesaikan magang
        $pesertaSelesai = Pendaftaran::query()
            ->where('status', 'selesai')
            ->count();


        // Pendaftaran ditolak
        $pendaftaranDitolak = Pendaftaran::query()
            ->where('status', 'ditolak')
            ->count();


        /*
         * =====================================================
         * TOTAL PENDAFTARAN
         * =====================================================
         */

        $totalPendaftaran = Pendaftaran::count();


        /*
         * =====================================================
         * STATISTIK DIVISI
         * =====================================================
         */

        $totalDivisi = Division::count();

        $divisiAktif = Division::query()
            ->where('is_active', true)
            ->count();


        /*
         * =====================================================
         * PENDAFTARAN TERBARU
         * =====================================================
         */

        $pendaftaranTerbaru = Pendaftaran::query()
            ->with([
                'user',
                'division',
            ])
            ->latest()
            ->take(5)
            ->get();


        /*
         * =====================================================
         * KIRIM DATA KE VIEW
         * =====================================================
         */

        return view('admin.dashboard', [

            /*
             * USER LOGIN
             */

            'user' => auth()->user(),


            /*
             * TOTAL
             */

            'totalPendaftaran' => $totalPendaftaran,


            /*
             * PROGRES PESERTA MAGANG
             */

            'pendaftaranVerifikasi' => $pendaftaranVerifikasi,

            'pendaftaranPerluPerbaikan' => $pendaftaranPerluPerbaikan,

            'pendaftaranDiterima' => $pendaftaranDiterima,

            'pesertaSelesai' => $pesertaSelesai,

            'pendaftaranDitolak' => $pendaftaranDitolak,


            /*
             * STATISTIK DIVISI
             */

            'totalDivisi' => $totalDivisi,

            'divisiAktif' => $divisiAktif,


            /*
             * PENDAFTARAN TERBARU
             */

            'pendaftaranTerbaru' => $pendaftaranTerbaru,

            // Gambar 32: status kuota setiap divisi
            'statusKuota' => Division::query()
                ->where('is_active', true)
                ->withCount([
                    'pendaftarans as peserta_aktif' => fn ($q) => $q->whereIn('status', ['verifikasi', 'perlu_perbaikan', 'diterima']),
                ])
                ->orderBy('name')
                ->get(),

            'menungguPenempatan' => Pendaftaran::query()
                ->whereNull('division_id')
                ->whereIn('status', ['verifikasi', 'perlu_perbaikan'])
                ->count(),

            // Gambar 32: pendaftar per bulan (6 bulan terakhir)
            'pendaftarPerBulan' => $this->pendaftarPerBulan(),

        ]);
    }


    /**
     * Jumlah pendaftar 6 bulan terakhir untuk grafik dashboard.
     *
     * @return array<int, array{label: string, total: int}>
     */
    private function pendaftarPerBulan(): array
    {
        $bulanIndo = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $mulai = now()->startOfMonth()->subMonths(5);

        $tanggal = Pendaftaran::query()
            ->where('created_at', '>=', $mulai)
            ->pluck('created_at');

        $hasil = [];

        for ($i = 0; $i < 6; $i++) {
            $bulan = $mulai->copy()->addMonths($i);

            $hasil[] = [
                'label' => $bulanIndo[$bulan->month - 1],
                'total' => $tanggal->filter(
                    fn ($t) => $t && $t->format('Y-m') === $bulan->format('Y-m')
                )->count(),
            ];
        }

        return $hasil;
    }
}
