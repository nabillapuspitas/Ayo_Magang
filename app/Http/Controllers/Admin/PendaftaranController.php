<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Notification;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Services\PemberitahuanService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    /**
     * =====================================================
     * DAFTAR PENDAFTARAN
     * =====================================================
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

                // Daftar setelah pencarian & filter (status, divisi, tanggal)
                'daftarPendaftaran' => $this->terapkanFilter($pendaftarans, $request),
                'divisions' => Division::query()->orderBy('name')->get(),
                'filters' => $request->only([
                    'q',
                    'status',
                    'division_id',
                    'ditempatkan_oleh',
                    'tanggal_mulai',
                    'tanggal_akhir',
                ]),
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
            'statusHistories.pengubah',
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

                // Pilihan divisi untuk penetapan oleh Sekretariat
                'divisiPilihan' => Division::query()
                    ->where('is_active', true)
                    ->orderBy('name')
                    ->get(),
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

        /*
         * Catatan admin WAJIB untuk keputusan diterima, ditolak,
         * dan perlu perbaikan, agar peserta tahu alasan/informasinya.
         * (Verifikasi dan Selesai Magang boleh tanpa catatan.)
         */
        if (
            in_array($statusBaru, ['perlu_perbaikan', 'diterima', 'ditolak'], true)
            && ($catatanBaru === null || $catatanBaru === '')
        ) {

            $pesan = match ($statusBaru) {

                'perlu_perbaikan' =>
                    'Catatan admin wajib diisi agar peserta mengetahui bagian dokumen yang harus diperbaiki.',

                'diterima' =>
                    'Catatan admin wajib diisi ketika peserta dinyatakan diterima.',

                'ditolak' =>
                    'Catatan admin wajib diisi agar peserta mengetahui alasan pendaftaran ditolak.',

                default =>
                    'Catatan admin wajib diisi untuk setiap keputusan.',
            };


            throw ValidationException::withMessages([
                'catatan_admin' => $pesan,
            ]);
        }


                /*
         * =================================================
         * DIVISI WAJIB DITETAPKAN SEBELUM DITERIMA
         * =================================================
         */

        if (
            $statusBaru === 'diterima'
            &&
            $pendaftaran->division_id === null
        ) {
            throw ValidationException::withMessages([
                'status' =>
                    'Tetapkan divisi penempatan peserta terlebih dahulu sebelum menerima pendaftaran.',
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

                // simpan catatan bila diisi (wajib untuk diterima, ditolak, perlu perbaikan)
                if ($catatanBaru !== null && $catatanBaru !== '') {
                    $dataUpdate['catatan_admin'] = $catatanBaru;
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
                 * Catat riwayat perubahan status
                 */
                $pendaftaran->catatRiwayat(
                    $statusLama,
                    $statusBaru,
                    $catatanBaru ?: null,
                    auth()->id()
                );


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
                        self::pesanSelesai($pendaftaran),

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
                            'ditolak',
                            'selesai',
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

                /*
         * =================================================
         * KONFIRMASI PENERIMAAN KE EMAIL & WHATSAPP
         * (PERBAIKAN NO. 2)
         * =================================================
         */

        if (
            $statusBaru === 'diterima'
            &&
            $statusLama !== 'diterima'
        ) {
            $hasil = $this->kirimKonfirmasiPenerimaan(
                $pendaftaran,
                false
            );

            $pesanSukses .= ' ' . PemberitahuanService::ringkasan($hasil);
        }

        /*
         * Perlu perbaikan & ditolak: dikirim juga ke email & WhatsApp
         * lengkap dengan catatan admin (notifikasi website sudah dibuat di atas).
         */
        if (
            in_array($statusBaru, ['perlu_perbaikan', 'ditolak'], true)
            &&
            $statusLama !== $statusBaru
        ) {
            $perluPerbaikan = $statusBaru === 'perlu_perbaikan';

            $hasil = app(PemberitahuanService::class)->kirim(
                $pendaftaran,
                $perluPerbaikan ? 'perlu_perbaikan' : 'pendaftaran_ditolak',
                $perluPerbaikan ? 'Dokumen Perlu Diperbaiki' : 'Hasil Pendaftaran Magang',
                ($perluPerbaikan
                    ? 'Surat pengantar Anda perlu diperbaiki atau dilengkapi. Silakan baca catatan admin di bawah ini, lalu unggah ulang dokumen yang sudah diperbaiki di menu Status Pendaftaran.'
                    : 'Terima kasih telah mendaftar magang di Diskominfo Kabupaten Grobogan. Mohon maaf, pendaftaran Anda belum dapat kami terima. Anda dapat mengajukan pendaftaran magang kembali melalui website.')
                    . "\n\nCatatan Admin:\n" . $catatanBaru,
                null,
                null,
                false
            );

            $pesanSukses .= ' ' . PemberitahuanService::ringkasan($hasil);
        }

        /*
         * Ucapan terima kasih saat magang selesai, dikirim juga
         * ke email & WhatsApp peserta (notifikasi website sudah dibuat di atas).
         */
        if (
            $statusBaru === 'selesai'
            &&
            $statusLama !== 'selesai'
        ) {
            $pesanSelesai = self::pesanSelesai($pendaftaran->fresh(['division']));

            if ($catatanBaru) {
                $pesanSelesai .= "\n\nCatatan Admin:\n" . $catatanBaru;
            }

            $hasil = app(PemberitahuanService::class)->kirim(
                $pendaftaran,
                'magang_selesai',
                'Program Magang Selesai',
                $pesanSelesai,
                null,
                null,
                false
            );

            $pesanSukses .= ' ' . PemberitahuanService::ringkasan($hasil);
        }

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


    /*
    |--------------------------------------------------------------------------
    | KEMBALIKAN UNTUK PERBAIKAN
    |--------------------------------------------------------------------------
    |
    | Route admin.pendaftaran.kembalikan sudah ada di routes/web.php tetapi
    | method-nya belum dibuat. Sekarang diarahkan ke updateStatus.
    |
    */

    public function kembalikanUntukPerbaikan(
        Request $request,
        Pendaftaran $pendaftaran
    ): RedirectResponse {
        $request->merge([
            'status' => 'perlu_perbaikan',
        ]);

        return $this->updateStatus(
            $request,
            $pendaftaran
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TETAPKAN DIVISI OLEH SEKRETARIAT (PERBAIKAN NO. 6)
    |--------------------------------------------------------------------------
    */

    public function tetapkanDivisi(
        Request $request,
        Pendaftaran $pendaftaran
    ): RedirectResponse {
        if ($pendaftaran->isFinal()) {
            return back()->with(
                'error',
                'Divisi tidak dapat diubah karena status pendaftaran sudah final.'
            );
        }

        $validated = $request->validate(
            [
                'division_id' => [
                    'required',
                    'integer',
                    'exists:divisions,id',
                ],
            ],
            [
                'division_id.required' =>
                    'Divisi penempatan wajib dipilih.',
                'division_id.exists' =>
                    'Divisi yang dipilih tidak valid.',
            ]
        );

        $division = Division::findOrFail($validated['division_id']);

        $divisiLama = $pendaftaran->division?->name;

        DB::transaction(function () use ($pendaftaran, $division, $divisiLama) {

            $pendaftaran->update([
                'division_id' => $division->id,
                'ditempatkan_oleh' => 'sekretariat',
            ]);

            $pendaftaran->catatRiwayat(
                $pendaftaran->status,
                $pendaftaran->status,
                $divisiLama
                    ? 'Sekretariat memindahkan penempatan dari ' . $divisiLama . ' ke ' . $division->name . '.'
                    : 'Sekretariat menetapkan penempatan di ' . $division->name . '.',
                auth()->id()
            );

            Notification::create([
                'user_id' => $pendaftaran->user_id,
                'type' => 'penempatan_divisi',
                'title' => 'Divisi Penempatan Ditetapkan',
                'message' => 'Sekretariat menetapkan divisi penempatan magang Anda di ' . $division->name . '.',
                'related_id' => $pendaftaran->id,
                'related_type' => Pendaftaran::class,
                'channel' => 'website',
                'sent_at' => now(),
                'read_at' => null,
            ]);
        });

        $pesan = 'Divisi penempatan berhasil ditetapkan: ' . $division->name . '.';

        if ($division->isKuotaPenuh()) {
            $pesan .= ' Catatan: divisi ini sedang ditandai kuota penuh.';
        }

        return redirect()
            ->route('admin.pendaftaran.detail', $pendaftaran)
            ->with('success', $pesan);
    }


    /*
    |--------------------------------------------------------------------------
    | KIRIM ULANG KONFIRMASI PENERIMAAN (PERBAIKAN NO. 2)
    |--------------------------------------------------------------------------
    */

    public function kirimKonfirmasi(
        Pendaftaran $pendaftaran
    ): RedirectResponse {
        if (!$pendaftaran->isDiterima()) {
            return back()->with(
                'error',
                'Konfirmasi penerimaan hanya dapat dikirim untuk pendaftaran berstatus Diterima.'
            );
        }

        $hasil = $this->kirimKonfirmasiPenerimaan($pendaftaran, true);

        return redirect()
            ->route('admin.pendaftaran.detail', $pendaftaran)
            ->with(
                ($hasil['email'] || $hasil['whatsapp']) ? 'success' : 'error',
                'Konfirmasi penerimaan dikirim ulang. ' . PemberitahuanService::ringkasan($hasil)
            );
    }


    /*
    |--------------------------------------------------------------------------
    | UNGGAH & KIRIM SURAT BALASAN (PERBAIKAN NO. 3)
    |--------------------------------------------------------------------------
    */

    public function kirimSuratBalasan(
        Request $request,
        Pendaftaran $pendaftaran
    ): RedirectResponse {
        if (!$pendaftaran->bisaUnggahSuratBalasan()) {
            return back()->with(
                'error',
                'Surat balasan hanya dapat dikirim untuk pendaftaran berstatus Diterima atau Selesai.'
            );
        }

        $request->validate(
            $this->aturanFilePdf('surat_balasan'),
            $this->pesanFilePdf('surat_balasan', 'Surat balasan')
        );

        $path = $this->simpanDokumen(
            $request,
            'surat_balasan',
            'surat-balasan',
            $pendaftaran->surat_balasan
        );

        $pendaftaran->update([
            'surat_balasan' => $path,
            'surat_balasan_dikirim_at' => now(),
        ]);

        $pendaftaran->catatRiwayat(
            $pendaftaran->status,
            $pendaftaran->status,
            'Surat balasan diunggah dan dikirim ke peserta.',
            auth()->id()
        );

        $hasil = app(PemberitahuanService::class)->kirim(
            $pendaftaran->fresh('user'),
            'surat_balasan',
            'Surat Balasan Magang',
            'Surat balasan resmi dari Diskominfo Kabupaten Grobogan untuk pendaftaran magang Anda sudah tersedia. Surat dapat diunduh dari halaman Status Pendaftaran.',
            [
                'path' => $path,
                'name' => 'Surat-Balasan-' . $this->namaFile($pendaftaran) . '.pdf',
            ]
        );

        return redirect()
            ->route('admin.pendaftaran.detail', $pendaftaran)
            ->with(
                'success',
                'Surat balasan berhasil diunggah. ' . PemberitahuanService::ringkasan($hasil)
            );
    }


    /*
    |--------------------------------------------------------------------------
    | UNGGAH & KIRIM SERTIFIKAT (PERBAIKAN NO. 4)
    |--------------------------------------------------------------------------
    */

    public function kirimSertifikat(
        Request $request,
        Pendaftaran $pendaftaran
    ): RedirectResponse {
        if (!$pendaftaran->bisaUnggahSertifikat()) {
            return back()->with(
                'error',
                'Sertifikat hanya dapat dikirim untuk pendaftaran berstatus Selesai.'
            );
        }

        $request->validate(
            $this->aturanFilePdf('sertifikat'),
            $this->pesanFilePdf('sertifikat', 'Sertifikat')
        );

        $path = $this->simpanDokumen(
            $request,
            'sertifikat',
            'sertifikat',
            $pendaftaran->sertifikat
        );

        $pendaftaran->update([
            'sertifikat' => $path,
            'sertifikat_dikirim_at' => now(),
        ]);

        $pendaftaran->catatRiwayat(
            $pendaftaran->status,
            $pendaftaran->status,
            'Sertifikat magang diunggah dan dikirim ke peserta.',
            auth()->id()
        );

        $hasil = app(PemberitahuanService::class)->kirim(
            $pendaftaran->fresh('user'),
            'sertifikat',
            'Sertifikat Magang',
            'Terima kasih telah menyelesaikan program magang di Diskominfo Kabupaten Grobogan. Sertifikat magang Anda sudah tersedia dan dapat diunduh dari dashboard.',
            [
                'path' => $path,
                'name' => 'Sertifikat-Magang-' . $this->namaFile($pendaftaran) . '.pdf',
            ]
        );

        return redirect()
            ->route('admin.pendaftaran.detail', $pendaftaran)
            ->with(
                'success',
                'Sertifikat berhasil diunggah. ' . PemberitahuanService::ringkasan($hasil)
            );
    }


    /*
    |--------------------------------------------------------------------------
    | UNDUH DOKUMEN (ADMIN)
    |--------------------------------------------------------------------------
    */

    public function unduhDokumen(
        Pendaftaran $pendaftaran,
        string $jenis
    ): StreamedResponse {
        return self::responsUnduh($pendaftaran, $jenis);
    }


    /**
     * Dipakai juga oleh route unduh peserta.
     */
    public static function responsUnduh(
        Pendaftaran $pendaftaran,
        string $jenis
    ): StreamedResponse {
        /*
        | Surat pengantar tersimpan di disk privat "local" (unggahan lama
        | mungkin masih di "public"). Dibuka lewat route ini
        | (bukan /storage/...) agar tetap bisa dibuka walau folder
        | public/storage belum dibuat dengan "php artisan storage:link",
        | dan hanya pemilik pendaftaran atau admin yang bisa membukanya.
        */
        if ($jenis === 'surat-pengantar') {
            $path = $pendaftaran->surat_pengantar;
            $disk = $pendaftaran->diskSuratPengantar();

            if (!$path || !$disk) {
                abort(404, 'Surat pengantar tidak ditemukan.');
            }

            $ext = pathinfo($path, PATHINFO_EXTENSION) ?: 'pdf';
            $nama = 'Surat-Pengantar-'
                . \Illuminate\Support\Str::slug($pendaftaran->user?->name ?? 'peserta')
                . '.' . $ext;

            return Storage::disk($disk)->response($path, $nama, [], 'inline');
        }

        $kolom = match ($jenis) {
            'surat-balasan' => 'surat_balasan',
            'sertifikat' => 'sertifikat',
            default => abort(404),
        };

        $path = $pendaftaran->{$kolom};

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'Dokumen belum tersedia.');
        }

        $nama = ($jenis === 'sertifikat' ? 'Sertifikat-Magang-' : 'Surat-Balasan-')
            . \Illuminate\Support\Str::slug($pendaftaran->user?->name ?? 'peserta')
            . '.pdf';

        return Storage::disk('local')->download($path, $nama);
    }


    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    /**
     * @return array{website: bool, email: bool, whatsapp: bool}
     */
    private function kirimKonfirmasiPenerimaan(
        Pendaftaran $pendaftaran,
        bool $denganNotifikasiWebsite
    ): array {
        $pendaftaran->loadMissing(['user', 'division']);

        $pesan = 'Selamat! Pendaftaran magang Anda di Diskominfo Kabupaten Grobogan telah DITERIMA.' .
            "\n\nDivisi penempatan: " . $pendaftaran->namaPenempatan() .
            ($pendaftaran->catatan_admin
                ? "\n\nCatatan admin:\n" . $pendaftaran->catatan_admin
                : '') .
            "\n\nSurat balasan resmi akan dikirim terpisah.";

        $hasil = app(PemberitahuanService::class)->kirim(
            $pendaftaran,
            'konfirmasi_penerimaan',
            'Konfirmasi Penerimaan Magang',
            $pesan,
            null,
            null,
            $denganNotifikasiWebsite
        );

        if ($hasil['email'] || $hasil['whatsapp']) {
            $pendaftaran->forceFill([
                'konfirmasi_terkirim_at' => now(),
            ])->save();
        }

        return $hasil;
    }

    private function aturanFilePdf(string $field): array
    {
        return [
            $field => [
                'required',
                'file',
                'mimes:pdf',
                'max:5120',
            ],
        ];
    }

    private function pesanFilePdf(string $field, string $label): array
    {
        return [
            $field . '.required' => $label . ' wajib diunggah.',
            $field . '.file' => 'File ' . strtolower($label) . ' tidak valid.',
            $field . '.mimes' => $label . ' harus berformat PDF.',
            $field . '.max' => 'Ukuran file melebihi 5 MB.',
        ];
    }

    /**
     * Simpan di disk "local" (storage/app/private) supaya tidak bisa
     * dibuka langsung lewat URL, hanya lewat route unduh.
     */
    private function simpanDokumen(
        Request $request,
        string $field,
        string $folder,
        ?string $fileLama
    ): string {
        $path = $request
            ->file($field)
            ->store($folder, 'local');

        if ($fileLama && Storage::disk('local')->exists($fileLama)) {
            Storage::disk('local')->delete($fileLama);
        }

        return $path;
    }

    private function namaFile(Pendaftaran $pendaftaran): string
    {
        return \Illuminate\Support\Str::slug(
            $pendaftaran->user?->name ?? ('pendaftaran-' . $pendaftaran->id)
        );
    }

    /**
     * Pencarian & filter halaman daftar pendaftaran.
     */
    private function terapkanFilter($pendaftarans, Request $request)
    {
        $q = mb_strtolower(trim((string) $request->query('q')));
        $status = $request->query('status');
        $divisionId = $request->query('division_id');
        $oleh = $request->query('ditempatkan_oleh');
        $mulai = $request->query('tanggal_mulai');
        $akhir = $request->query('tanggal_akhir');

        return $pendaftarans
            ->when($q !== '', fn ($items) => $items->filter(function ($p) use ($q) {
                $teks = mb_strtolower(implode(' ', [
                    $p->user?->name,
                    $p->user?->email,
                    $p->user?->asal_instansi,
                    $p->user?->jurusan,
                    $p->nim,
                    $p->nisn,
                ]));

                return str_contains($teks, $q);
            }))
            ->when($status === 'belum_sertifikat', fn ($items) => $items->filter(fn ($p) => $p->menungguSertifikat()))
            ->when($status && $status !== 'belum_sertifikat', fn ($items) => $items->where('status', $status))
            ->when($divisionId === 'belum', fn ($items) => $items->whereNull('division_id'))
            ->when($divisionId && $divisionId !== 'belum', fn ($items) => $items->where('division_id', (int) $divisionId))
            ->when($oleh, fn ($items) => $items->where('ditempatkan_oleh', $oleh))
            ->when($mulai, fn ($items) => $items->filter(
                fn ($p) => $p->created_at && $p->created_at->toDateString() >= $mulai
            ))
            ->when($akhir, fn ($items) => $items->filter(
                fn ($p) => $p->created_at && $p->created_at->toDateString() <= $akhir
            ))
            ->values();
    }

    /**
     * Pesan terima kasih untuk peserta yang selesai magang.
     */
    public static function pesanSelesai(Pendaftaran $pendaftaran): string
    {
        $pendaftaran->loadMissing('division');

        $tempat = $pendaftaran->division?->name
            ? $pendaftaran->division->name . ', Diskominfo Kabupaten Grobogan'
            : 'Diskominfo Kabupaten Grobogan';

        return 'Terima kasih telah menyelesaikan program magang di '
            . $tempat
            . '. Semoga pengalaman selama magang bermanfaat untuk studi dan karier Anda.'
            . "\n\nSertifikat magang akan dikirim melalui website dan dapat diunduh di menu Status Pendaftaran. "
            . 'Jika ada pertanyaan, silakan hubungi admin Diskominfo melalui kontak yang tertera di website.';
    }
}
