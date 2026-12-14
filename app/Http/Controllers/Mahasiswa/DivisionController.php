<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DivisionController extends Controller
{
    /**
     * =====================================================
     * DAFTAR INFORMASI DIVISI
     * =====================================================
     *
     * Menampilkan seluruh divisi yang masih aktif
     * kepada mahasiswa.
     *
     * Alur:
     *
     * Dashboard
     *     ↓
     * Informasi Divisi
     *     ↓
     * Daftar Divisi
     */
    public function index(): View
    {
        $divisions = Division::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('mahasiswa.divisi', [
            'user' => auth()->user(),
            'divisions' => $divisions,
        ]);
    }


    /**
     * =====================================================
     * DETAIL DIVISI
     * =====================================================
     *
     * Menampilkan informasi lengkap dari divisi
     * yang dipilih mahasiswa.
     *
     * Informasi yang dapat ditampilkan:
     *
     * - Nama divisi
     * - Kategori
     * - Deskripsi
     * - Program
     * - Tugas
     * - Kualifikasi
     * - Persyaratan
     * - Benefit
     */
    public function show(Division $division): View
    {
        /*
         * =================================================
         * CEK STATUS DIVISI
         * =================================================
         *
         * Mahasiswa hanya dapat melihat divisi
         * yang masih aktif.
         */
        if (!$division->is_active) {
            abort(404);
        }


        /*
         * =================================================
         * TAMPILKAN DETAIL DIVISI
         * =================================================
         */

        return view('mahasiswa.divisi-detail', [
            'user' => auth()->user(),
            'division' => $division,
        ]);
    }


    /**
     * =====================================================
     * MULAI PENDAFTARAN DARI DIVISI
     * =====================================================
     *
     * Method ini digunakan ketika mahasiswa menekan:
     *
     * "Daftar Magang di Divisi Ini"
     *
     * Alurnya:
     *
     * Informasi Divisi
     *        ↓
     * Detail Divisi
     *        ↓
     * Daftar Magang di Divisi Ini
     *        ↓
     * Form Pendaftaran
     *
     * Division ID akan dibawa ke halaman form.
     *
     * Contoh:
     *
     * /mahasiswa/pendaftaran?division_id=1
     */
    public function apply(
        Division $division
    ): RedirectResponse {

        /*
         * =================================================
         * CEK STATUS DIVISI
         * =================================================
         *
         * Jika divisi sudah dinonaktifkan oleh admin,
         * mahasiswa tidak boleh melakukan pendaftaran
         * melalui divisi tersebut.
         */
        if (!$division->is_active) {

            return redirect()
                ->route('mahasiswa.divisi')
                ->with(
                    'error',
                    'Divisi tersebut sudah tidak tersedia.'
                );
        }


        /*
         * =================================================
         * ARAHKAN KE FORM PENDAFTARAN
         * =================================================
         *
         * division_id dikirim melalui query parameter.
         *
         * Contoh hasil:
         *
         * /mahasiswa/pendaftaran?division_id=1
         */
        return redirect()->route(
            'mahasiswa.pendaftaran',
            [
                'division_id' => $division->id,
            ]
        );
    }
}