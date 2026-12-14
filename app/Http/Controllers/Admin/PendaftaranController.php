<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    /**
     * =====================================================
     * DAFTAR PENDAFTARAN
     * =====================================================
     */
    public function index(): View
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
         * STATISTIK STATUS
         * =================================================
         */

        $totalPendaftar = $pendaftarans->count();

        $menungguVerifikasi = $pendaftarans
            ->where('status', 'verifikasi')
            ->count();

        $perluPerbaikan = $pendaftarans
            ->where('status', 'perlu_perbaikan')
            ->count();

        $diterima = $pendaftarans
            ->where('status', 'diterima')
            ->count();

        $ditolak = $pendaftarans
            ->where('status', 'ditolak')
            ->count();

        $selesai = $pendaftarans
            ->where('status', 'selesai')
            ->count();


        /*
         * =================================================
         * STATISTIK JENIS PESERTA
         * =================================================
         */

        $totalMahasiswa = $pendaftarans
            ->filter(function (Pendaftaran $pendaftaran) {
                return $pendaftaran->user?->jenis_peserta === 'mahasiswa';
            })
            ->count();

        $totalSiswaSmk = $pendaftarans
            ->filter(function (Pendaftaran $pendaftaran) {
                return $pendaftaran->user?->jenis_peserta === 'siswa_smk';
            })
            ->count();


        /*
         * =================================================
         * RETURN VIEW
         * =================================================
         */

        return view(
            'admin.pendaftaran',
            [
                'user' => auth()->user(),

                'pendaftarans' => $pendaftarans,

                'totalPendaftar' => $totalPendaftar,

                'menungguVerifikasi' => $menungguVerifikasi,

                'perluPerbaikan' => $perluPerbaikan,

                'diterima' => $diterima,

                'ditolak' => $ditolak,

                'selesai' => $selesai,

                'totalMahasiswa' => $totalMahasiswa,

                'totalSiswaSmk' => $totalSiswaSmk,
            ]
        );
    }


    /**
     * =====================================================
     * DETAIL PENDAFTARAN
     * =====================================================
     */
    public function show(
        Pendaftaran $pendaftaran
    ): View {

        /*
         * =================================================
         * LOAD RELASI
         * =================================================
         */

        $pendaftaran->load([
            'user',
            'division',
        ]);


        /*
         * =================================================
         * RETURN VIEW
         * =================================================
         */

        return view(
            'admin.pendaftaran-detail',
            [
                'user' => auth()->user(),

                'pendaftaran' => $pendaftaran,
            ]
        );
    }


    /**
     * =====================================================
     * UPDATE STATUS PENDAFTARAN
     * =====================================================
     *
     * ALUR:
     *
     * verifikasi
     *      ├── perlu_perbaikan
     *      │        │
     *      │        └── peserta upload ulang
     *      │                 │
     *      │                 └── verifikasi
     *      │
     *      ├── diterima
     *      │        │
     *      │        └── selesai
     *      │
     *      └── ditolak
     *
     */
    public function updateStatus(
        Request $request,
        Pendaftaran $pendaftaran
    ): RedirectResponse {

        /*
         * =================================================
         * CEK STATUS FINAL
         * =================================================
         */

        if (
            in_array(
                $pendaftaran->status,
                [
                    'selesai',
                    'ditolak',
                ],
                true
            )
        ) {
            return redirect()
                ->route(
                    'admin.pendaftaran.detail',
                    $pendaftaran
                )
                ->with(
                    'error',
                    'Status pendaftaran ini sudah final dan tidak dapat diubah lagi.'
                );
        }


        /*
         * =================================================
         * VALIDASI REQUEST
         * =================================================
         */

        $validated = $request->validate(
            [
                'status' => [
                    'required',
                    'in:verifikasi,perlu_perbaikan,diterima,ditolak,selesai',
                ],

                'catatan_admin' => [
                    'nullable',
                    'string',
                    'max:2000',
                ],
            ],
            [
                'status.required' =>
                    'Status wajib dipilih.',

                'status.in' =>
                    'Status pendaftaran tidak valid.',

                'catatan_admin.max' =>
                    'Catatan admin maksimal 2000 karakter.',
            ]
        );


        /*
         * =================================================
         * STATUS LAMA DAN STATUS BARU
         * =================================================
         */

        $statusLama = $pendaftaran->status;

        $statusBaru = $validated['status'];

        $catatanBaru = isset($validated['catatan_admin'])
            ? trim($validated['catatan_admin'])
            : null;


        /*
         * =================================================
         * VALIDASI ALUR PERUBAHAN STATUS
         * =================================================
         */

        $statusAllowed = match ($statusLama) {

            /*
             * Pendaftaran sedang diverifikasi.
             *
             * Admin dapat:
             *
             * - tetap verifikasi
             * - kembalikan untuk perbaikan
             * - terima
             * - tolak
             */
            'verifikasi' => [
                'verifikasi',
                'perlu_perbaikan',
                'diterima',
                'ditolak',
            ],


            /*
             * Menunggu peserta memperbaiki dokumen.
             *
             * Admin tidak dapat mengubah status.
             * Peserta yang akan upload ulang dan
             * status otomatis kembali ke verifikasi.
             */
            'perlu_perbaikan' => [
                'perlu_perbaikan',
            ],


            /*
             * Peserta sedang menjalani magang.
             *
             * Admin hanya dapat:
             *
             * - tetap diterima
             * - selesai
             */
            'diterima' => [
                'diterima',
                'selesai',
            ],


            default => [],
        };


        /*
         * =================================================
         * CEK PERUBAHAN STATUS
         * =================================================
         */

        if (
            !in_array(
                $statusBaru,
                $statusAllowed,
                true
            )
        ) {
            throw ValidationException::withMessages([
                'status' =>
                    'Perubahan status tidak sesuai dengan alur pendaftaran yang berlaku.',
            ]);
        }


        /*
         * =================================================
         * CATATAN ADMIN WAJIB
         * =================================================
         *
         * Wajib ketika:
         *
         * - perlu_perbaikan
         * - diterima
         */

        if (
            in_array(
                $statusBaru,
                [
                    'perlu_perbaikan',
                    'diterima',
                ],
                true
            )
            &&
            empty($catatanBaru)
        ) {

            $pesan = match ($statusBaru) {

                'perlu_perbaikan' =>
                    'Catatan admin wajib diisi agar peserta mengetahui bagian dokumen yang harus diperbaiki.',

                'diterima' =>
                    'Catatan admin wajib diisi ketika peserta dinyatakan diterima.',

                default =>
                    'Catatan admin wajib diisi.',
            };


            throw ValidationException::withMessages([
                'catatan_admin' => $pesan,
            ]);
        }


        /*
         * =================================================
         * SIMPAN PERUBAHAN
         * =================================================
         */

        DB::transaction(
            function () use (
                $pendaftaran,
                $statusLama,
                $statusBaru,
                $catatanBaru
            ) {

                /*
                 * =============================================
                 * DATA UPDATE
                 * =============================================
                 */

                $dataUpdate = [
                    'status' => $statusBaru,
                ];


                /*
                 * =============================================
                 * SIMPAN CATATAN ADMIN
                 * =============================================
                 */

                if (
                    in_array(
                        $statusBaru,
                        [
                            'perlu_perbaikan',
                            'diterima',
                        ],
                        true
                    )
                ) {
                    $dataUpdate['catatan_admin'] =
                        $catatanBaru;
                }


                /*
                 * =============================================
                 * UPDATE DATABASE
                 * =============================================
                 */

                $pendaftaran->update(
                    $dataUpdate
                );


                /*
                 * =============================================
                 * JIKA STATUS TIDAK BERUBAH
                 * =============================================
                 */

                if ($statusLama === $statusBaru) {
                    return;
                }


                /*
                 * =============================================
                 * LABEL STATUS
                 * =============================================
                 */

                $statusText = match ($statusBaru) {

                    'verifikasi' =>
                        'Menunggu Verifikasi',

                    'perlu_perbaikan' =>
                        'Perlu Perbaikan Dokumen',

                    'diterima' =>
                        'Diterima / Sedang Magang',

                    'ditolak' =>
                        'Ditolak',

                    'selesai' =>
                        'Selesai Magang',

                    default =>
                        'Diperbarui',
                };


                /*
                 * =============================================
                 * PESAN NOTIFIKASI
                 * =============================================
                 */

                $message = match ($statusBaru) {

                    'verifikasi' =>
                        'Pendaftaran magang Anda sedang menunggu proses verifikasi admin.',

                    'perlu_perbaikan' =>
                        'Dokumen surat pengantar Anda perlu diperbaiki atau dilengkapi. Silakan periksa catatan dari admin, kemudian unggah kembali dokumen yang telah diperbaiki.',

                    'diterima' =>
                        'Selamat! Pendaftaran magang Anda telah diterima oleh Diskominfo Kabupaten Grobogan.',

                    'ditolak' =>
                        'Pendaftaran magang Anda ditolak oleh admin. Anda dapat mengajukan pendaftaran magang kembali.',

                    'selesai' =>
                        'Selamat! Anda telah menyelesaikan program magang di Diskominfo Kabupaten Grobogan. Terima kasih atas partisipasi dan kontribusi Anda selama mengikuti program magang.',

                    default =>
                        'Status pendaftaran magang Anda telah diperbarui.',
                };


                /*
                 * =============================================
                 * TAMBAHKAN CATATAN ADMIN KE NOTIFIKASI
                 * =============================================
                 */

                if (
                    in_array(
                        $statusBaru,
                        [
                            'perlu_perbaikan',
                            'diterima',
                        ],
                        true
                    )
                    &&
                    !empty($catatanBaru)
                ) {
                    $message .=
                        "\n\nCatatan Admin:\n" .
                        $catatanBaru;
                }


                /*
                 * =============================================
                 * BUAT NOTIFIKASI PESERTA
                 * =============================================
                 */

                Notification::create([
                    'user_id' =>
                        $pendaftaran->user_id,

                    'type' =>
                        'pendaftaran_status',

                    'title' =>
                        'Status Pendaftaran: ' .
                        $statusText,

                    'message' =>
                        $message,

                    'related_id' =>
                        $pendaftaran->id,

                    'related_type' =>
                        Pendaftaran::class,

                    'read_at' =>
                        null,
                ]);
            }
        );


        /*
         * =================================================
         * PESAN SUKSES
         * =================================================
         */

        $pesanSukses = match ($statusBaru) {

            'perlu_perbaikan' =>
                'Pendaftaran berhasil dikembalikan kepada peserta untuk perbaikan dokumen.',

            'diterima' =>
                'Peserta berhasil diterima dan catatan admin telah dikirimkan.',

            'ditolak' =>
                'Status pendaftaran berhasil diperbarui menjadi ditolak.',

            'selesai' =>
                'Peserta berhasil ditandai telah menyelesaikan program magang.',

            default =>
                'Status pendaftaran berhasil diperbarui.',
        };


        /*
         * =================================================
         * REDIRECT
         * =================================================
         */

        return redirect()
            ->route(
                'admin.pendaftaran.detail',
                $pendaftaran
            )
            ->with(
                'success',
                $pesanSukses
            );
    }
}