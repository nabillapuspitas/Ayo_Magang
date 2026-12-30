<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Notification;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Services\PenempatanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    /**
     * =====================================================
     * FORM PENDAFTARAN MAGANG
     * =====================================================
     *
     * Aturan:
     *
     * - Belum pernah mendaftar
     *      -> boleh daftar
     *
     * - Status verifikasi
     *      -> sedang menunggu verifikasi admin
     *      -> tidak boleh daftar lagi
     *
     * - Status perlu_perbaikan
     *      -> peserta harus memperbaiki dokumen
     *      -> tidak boleh daftar baru
     *
     * - Status diterima
     *      -> sedang menjalani magang
     *      -> tidak boleh daftar lagi
     *
     * - Status selesai
     *      -> boleh daftar lagi
     *
     * - Status ditolak
     *      -> boleh mengajukan kembali
     *
     * =====================================================
     * PENEMPATAN DIVISI
     * =====================================================
     *
     * Peserta tidak memilih divisi secara manual.
     *
     * Seluruh pendaftaran masuk melalui Bagian
     * Kesekretariatan. Setelah proses pendaftaran dan
     * verifikasi, peserta dapat ditempatkan pada divisi
     * atau bidang sesuai keputusan pihak Kesekretariatan.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! \App\Models\Pengaturan::pendaftaranDibuka()) {
            return redirect()
                ->route('mahasiswa.dashboard')
                ->with('error', \App\Models\Pengaturan::nilai('pesan_pendaftaran_ditutup'));
        }

        /*
         * =====================================================
         * CEK ROLE
         * =====================================================
         */

        if (!$user->isMahasiswa()) {
            abort(
                403,
                'Anda tidak memiliki akses ke halaman pendaftaran.'
            );
        }

        /*
         * =====================================================
         * PENDAFTARAN TERAKHIR
         * =====================================================
         */

        $pendaftaran = $user
            ->pendaftarans()
            ->with('division')
            ->latest()
            ->first();

        /*
         * =====================================================
         * CEK PENDAFTARAN YANG MASIH AKTIF
         * =====================================================
         */

        $pendaftaranAktif = $user
            ->pendaftarans()
            ->whereIn(
                'status',
                [
                    'verifikasi',
                    'perlu_perbaikan',
                    'diterima',
                ]
            )
            ->with('division')
            ->latest()
            ->first();

        // akun lama belum punya alamat asal: lengkapi dulu di Profil
        if (! $pendaftaranAktif && blank($user->alamat)) {
            return $this->mintaAlamat();
        }

        /*
         * =====================================================
         * AMBIL DIVISI AKTIF
         * =====================================================
         *
         * Data tetap dikirim ke view agar halaman dapat
         * menampilkan informasi Bagian Kesekretariatan.
         */

        $divisions = Division::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        /*
         * =====================================================
         * BAGIAN KESEKRETARIATAN
         * =====================================================
         *
         * Hanya divisi ini yang digunakan sebagai tujuan awal
         * pendaftaran. Peserta tidak dapat memilih divisi lain.
         */

        $kesekDivision = $divisions
            ->filter(function ($division) {
                return stripos(
                    $division->name ?? '',
                    'sekretariat'
                ) !== false;
            })
            ->first();

        /*
         * =====================================================
         * TAMPILKAN HALAMAN
         * =====================================================
         */

        return view(
            'mahasiswa.pendaftaran',
            [
                'user' => $user,
                'divisions' => $divisions,
                'pendaftaran' => $pendaftaran,
                'pendaftaranAktif' => $pendaftaranAktif,
                'selectedDivision' => $kesekDivision,
                'kesekDivision' => $kesekDivision,

                // Perkiraan penempatan sesuai jurusan (perbaikan no. 6)
                'perkiraanDivisi' => app(PenempatanService::class)->cariDivisi($user),
            ]
        );
    }


    /**
     * =====================================================
     * SIMPAN PENDAFTARAN MAGANG BARU
     * =====================================================
     *
     * division_id TIDAK diterima dari input pengguna.
     *
     * Bagian Kesekretariatan ditentukan langsung dari backend
     * agar pengguna tidak dapat memanipulasi request dan
     * memilih divisi lain.
     */
    public function store(
        Request $request
    ): RedirectResponse {
        $user = $request->user();

        if (! \App\Models\Pengaturan::pendaftaranDibuka()) {
            return redirect()
                ->route('mahasiswa.dashboard')
                ->with('error', \App\Models\Pengaturan::nilai('pesan_pendaftaran_ditutup'));
        }

        /*
         * =====================================================
         * CEK ROLE
         * =====================================================
         */

        if (!$user->isMahasiswa()) {
            abort(
                403,
                'Anda tidak memiliki akses untuk melakukan pendaftaran.'
            );
        }

        /*
         * =====================================================
         * CEK JENIS PESERTA
         * =====================================================
         */

        if (
            !$user->isPesertaMahasiswa()
            &&
            !$user->isSiswaSMK()
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'jenis_peserta' =>
                        'Jenis peserta tidak valid. Silakan lengkapi profil terlebih dahulu.',
                ]);
        }

        /*
         * =====================================================
         * CEK PENDAFTARAN YANG MASIH AKTIF
         * =====================================================
         */

        $existingPendaftaran = $user
            ->pendaftarans()
            ->whereIn(
                'status',
                [
                    'verifikasi',
                    'perlu_perbaikan',
                    'diterima',
                ]
            )
            ->latest()
            ->first();

        if ($existingPendaftaran) {
            $message = match (
                $existingPendaftaran->status
            ) {
                'verifikasi' =>
                    'Anda masih memiliki pendaftaran magang yang sedang menunggu verifikasi admin.',

                'perlu_perbaikan' =>
                    'Dokumen pendaftaran Anda perlu diperbaiki. Silakan upload ulang dokumen terlebih dahulu.',

                'diterima' =>
                    'Anda sedang menjalani program magang dan belum dapat melakukan pendaftaran baru.',

                default =>
                    'Anda masih memiliki pendaftaran magang yang aktif.',
            };

            return back()
                ->withInput()
                ->withErrors([
                    'pendaftaran' => $message,
                ]);
        }

        if (blank($user->alamat)) {
            return $this->mintaAlamat();
        }

        /*
         * =====================================================
         * PENEMPATAN OTOMATIS SESUAI JURUSAN (PERBAIKAN NO. 6)
         * =====================================================
         *
         * Peserta tidak memilih divisi. Sistem mencari divisi
         * yang sesuai jurusan dan kuotanya belum penuh.
         * Jika tidak ada, penempatan diserahkan ke Sekretariat
         * (division_id dibiarkan kosong).
         */

        $penempatan = app(PenempatanService::class);

        $division = $penempatan->cariDivisi($user);

        $alasanSekretariat = $division
            ? null
            : $penempatan->alasanTidakDitempatkan($user);

        /*
         * =====================================================
         * VALIDASI UMUM
         * =====================================================
         */

        $rules = [

            'no_hp' => [
                'required',
                'string',
                'max:30',
            ],

            /*
             * RENCANA PERIODE MAGANG
             */

            'tanggal_mulai' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'tanggal_selesai' => [
                'required',
                'date',
                'after:tanggal_mulai',
            ],

            /*
             * DOKUMEN WAJIB DIISI
             *
             * Format: PDF (sesuai rancangan perbaikan)
             */

            'surat_pengantar' => [
                'required',
                'file',
                'mimes:pdf',
                'max:5120',
            ],

        ];

        /*
         * =====================================================
         * VALIDASI MAHASISWA
         * =====================================================
         */

        if ($user->isPesertaMahasiswa()) {
            $rules['nim'] = [
                'required',
                'string',
                'max:50',
            ];

            $rules['semester'] = [
                'required',
                'integer',
                'min:1',
                'max:20',
            ];
        }

        /*
         * =====================================================
         * VALIDASI SISWA SMK
         * =====================================================
         */

        if ($user->isSiswaSMK()) {
            $rules['nisn'] = [
                'required',
                'string',
                'max:50',
            ];

            $rules['kelas'] = [
                'required',
                'string',
                'max:30',
            ];
        }

        /*
         * =====================================================
         * PESAN VALIDASI
         * =====================================================
         */

        $messages = [

            'nim.required' =>
                'NIM wajib diisi.',

            'nim.string' =>
                'NIM harus berupa teks.',

            'nim.max' =>
                'NIM maksimal 50 karakter.',

            'semester.required' =>
                'Semester wajib diisi.',

            'semester.integer' =>
                'Semester harus berupa angka.',

            'semester.min' =>
                'Semester minimal 1.',

            'semester.max' =>
                'Semester maksimal 20.',

            'nisn.required' =>
                'NISN wajib diisi.',

            'nisn.string' =>
                'NISN harus berupa teks.',

            'nisn.max' =>
                'NISN maksimal 50 karakter.',

            'kelas.required' =>
                'Kelas wajib diisi.',

            'kelas.string' =>
                'Kelas harus berupa teks.',

            'kelas.max' =>
                'Kelas maksimal 30 karakter.',

            'no_hp.required' =>
                'Nomor HP wajib diisi.',

            'no_hp.string' =>
                'Nomor HP tidak valid.',

            'no_hp.max' =>
                'Nomor HP maksimal 30 karakter.',

            'tanggal_mulai.required' =>
                'Tanggal mulai magang wajib diisi.',

            'tanggal_mulai.date' =>
                'Tanggal mulai magang tidak valid.',

            'tanggal_mulai.after_or_equal' =>
                'Tanggal mulai magang tidak boleh sebelum hari ini.',

            'tanggal_selesai.required' =>
                'Tanggal selesai magang wajib diisi.',

            'tanggal_selesai.date' =>
                'Tanggal selesai magang tidak valid.',

            'tanggal_selesai.after' =>
                'Tanggal selesai magang harus setelah tanggal mulai.',

            'surat_pengantar.required' =>
                'Dokumen pendaftaran wajib diunggah.',

            'surat_pengantar.file' =>
                'File dokumen tidak valid.',

            'surat_pengantar.mimes' =>
                'Dokumen harus dalam format PDF.',

            'surat_pengantar.max' =>
                'Ukuran dokumen maksimal 5 MB.',
        ];

        /*
         * =====================================================
         * JALANKAN VALIDASI
         * =====================================================
         */

        $validated = $request->validate(
            $rules,
            $messages
        );

        /*
         * =====================================================
         * UPLOAD DOKUMEN
         * =====================================================
         */

        $suratPengantarPath = $request
            ->file('surat_pengantar')
            ->store(
                'surat-pengantar',
                'local'
            );

        /*
         * =====================================================
         * SIAPKAN DATA PENDAFTARAN
         * =====================================================
         */

        $data = [

            'user_id' =>
                $user->id,

            'division_id' =>
                $division?->id,

            'ditempatkan_oleh' =>
                $division ? 'sistem' : null,

            'no_hp' =>
                $validated['no_hp'],

            'surat_pengantar' =>
                $suratPengantarPath,

            'tanggal_mulai' =>
                $validated['tanggal_mulai'],

            'tanggal_selesai' =>
                $validated['tanggal_selesai'],

            'status' =>
                'verifikasi',

            'catatan_admin' =>
                null,

            'nim' =>
                null,

            'nisn' =>
                null,

            'semester' =>
                null,

            'kelas' =>
                null,

        ];

        /*
         * =====================================================
         * DATA MAHASISWA
         * =====================================================
         */

        if ($user->isPesertaMahasiswa()) {
            $data['nim'] =
                $validated['nim'];

            $data['semester'] =
                $validated['semester'];
        }

        /*
         * =====================================================
         * DATA SISWA SMK
         * =====================================================
         */

        if ($user->isSiswaSMK()) {
            $data['nisn'] =
                $validated['nisn'];

            $data['kelas'] =
                $validated['kelas'];
        }

        /*
         * =====================================================
         * SIMPAN DATABASE + NOTIFIKASI
         * =====================================================
         */

        $pendaftaran = null;

        try {
            DB::transaction(
                function () use (
                    $data,
                    $user,
                    $division,
                    $alasanSekretariat,
                    &$pendaftaran
                ) {
                    $pendaftaran = Pendaftaran::create(
                        $data
                    );

                    $pendaftaran->catatRiwayat(
                        null,
                        'verifikasi',
                        $division
                            ? 'Pendaftaran dikirim. Ditempatkan otomatis di ' . $division->name . ' sesuai jurusan.'
                            : 'Pendaftaran dikirim. ' . $alasanSekretariat . ' Penempatan menunggu Sekretariat.',
                        $user->id
                    );

                    $admins = User::query()
                        ->whereIn('role', User::ROLE_PENGELOLA)
                        ->get();

                    $jenisPeserta =
                        $user->isSiswaSMK()
                            ? 'Siswa SMK'
                            : 'Mahasiswa';

                    foreach ($admins as $admin) {
                        Notification::create([

                            'user_id' =>
                                $admin->id,

                            'type' =>
                                'pendaftaran_baru',

                            'title' =>
                                'Pendaftaran Magang Baru',

                            'message' =>
                                $user->name .
                                ' (' .
                                $jenisPeserta .
                                ') mengirim pendaftaran magang. ' .
                                (
                                    $division
                                        ? 'Ditempatkan otomatis di "' . $division->name . '" sesuai jurusan.'
                                        : $alasanSekretariat . ' Mohon Sekretariat menetapkan divisi.'
                                ),

                            'related_id' =>
                                $pendaftaran->id,

                            'related_type' =>
                                Pendaftaran::class,

                            'read_at' =>
                                null,

                        ]);
                    }
                }
            );
        } catch (\Throwable $e) {
            Storage::disk('local')
                ->delete(
                    $suratPengantarPath
                );

            throw $e;
        }

        // WhatsApp ke admin (jika diaktifkan di Pengaturan Sistem)
        app(\App\Services\NotifikasiAdminService::class)->pendaftaranBaru($pendaftaran);

        /*
         * =====================================================
         * REDIRECT
         * =====================================================
         */

        return redirect()
            ->route(
                'mahasiswa.status'
            )
            ->with(
                'success',
                $division
                    ? 'Pendaftaran magang berhasil dikirim dan sedang menunggu verifikasi admin. Sesuai jurusan Anda, penempatan sementara di ' . $division->name . '.'
                    : 'Pendaftaran magang berhasil dikirim dan sedang menunggu verifikasi admin. Divisi penempatan akan ditentukan oleh Sekretariat.'
            );
    }


    /**
     * =====================================================
     * KIRIM ULANG DOKUMEN PERBAIKAN
     * =====================================================
     *
     * Alur:
     *
     * perlu_perbaikan
     *        ↓
     * peserta upload ulang dokumen
     *        ↓
     * verifikasi
     */
    public function kirimUlangPerbaikan(
        Request $request,
        Pendaftaran $pendaftaran
    ): RedirectResponse {

        $user = $request->user();

        /*
         * =====================================================
         * CEK PEMILIK PENDAFTARAN
         * =====================================================
         */

        if ($pendaftaran->user_id !== $user->id) {
            abort(
                403,
                'Anda tidak memiliki akses untuk memperbarui pendaftaran ini.'
            );
        }

        /*
         * =====================================================
         * CEK STATUS
         * =====================================================
         */

        if ($pendaftaran->status !== 'perlu_perbaikan') {
            return redirect()
                ->route(
                    'mahasiswa.status'
                )
                ->with(
                    'error',
                    'Dokumen hanya dapat diperbaiki ketika admin meminta perbaikan.'
                );
        }

        /*
         * =====================================================
         * VALIDASI DOKUMEN
         * =====================================================
         */

        $request->validate(
            [
                'surat_pengantar' => [
                    'required',
                    'file',
                    'mimes:pdf',
                    'max:5120',
                ],
            ],
            [
                'surat_pengantar.required' =>
                    'Dokumen perbaikan wajib diunggah.',

                'surat_pengantar.file' =>
                    'File dokumen tidak valid.',

                'surat_pengantar.mimes' =>
                    'Dokumen harus dalam format PDF.',

                'surat_pengantar.max' =>
                    'Ukuran dokumen maksimal 5 MB.',
            ]
        );

        /*
         * =====================================================
         * SIMPAN PATH DOKUMEN LAMA
         * =====================================================
         */

        $dokumenLama =
            $pendaftaran->surat_pengantar;

        /*
         * =====================================================
         * UPLOAD DOKUMEN BARU
         * =====================================================
         */

        $dokumenBaru = $request
            ->file('surat_pengantar')
            ->store(
                'surat-pengantar',
                'local'
            );

        try {
            DB::transaction(
                function () use (
                    $pendaftaran,
                    $dokumenBaru,
                    $user
                ) {

                    /*
                     * =================================================
                     * UPDATE PENDAFTARAN
                     * =================================================
                     */

                    $pendaftaran->catatRiwayat(
                        'perlu_perbaikan',
                        'verifikasi',
                        'Peserta mengunggah ulang surat pengantar yang sudah diperbaiki.',
                        $user->id
                    );

                    $pendaftaran->update([

                        'surat_pengantar' =>
                            $dokumenBaru,

                        'status' =>
                            'verifikasi',

                        'catatan_admin' =>
                            null,

                    ]);

                    /*
                     * =================================================
                     * NOTIFIKASI ADMIN
                     * =================================================
                     */

                    $admins = User::query()
                        ->whereIn('role', User::ROLE_PENGELOLA)
                        ->get();

                    foreach ($admins as $admin) {
                        Notification::create([

                            'user_id' =>
                                $admin->id,

                            'type' =>
                                'dokumen_diperbaiki',

                            'title' =>
                                'Dokumen Pendaftaran Diperbarui',

                            'message' =>
                                $user->name .
                                ' telah memperbaiki dan mengirim ulang dokumen pendaftaran magangnya. Silakan lakukan verifikasi kembali.',

                            'related_id' =>
                                $pendaftaran->id,

                            'related_type' =>
                                Pendaftaran::class,

                            'read_at' =>
                                null,

                        ]);
                    }
                }
            );
        } catch (\Throwable $e) {

            /*
             * Hapus dokumen baru jika proses gagal.
             */

            Storage::disk('local')
                ->delete(
                    $dokumenBaru
                );

            throw $e;
        }

        /*
         * =====================================================
         * HAPUS DOKUMEN LAMA
         * =====================================================
         */

        if ($dokumenLama) {
            // file lama bisa ada di disk privat (baru) atau publik (versi lama)
            Storage::disk('local')->delete($dokumenLama);
            Storage::disk('public')->delete($dokumenLama);
        }

        // WhatsApp ke admin (jika diaktifkan di Pengaturan Sistem)
        app(\App\Services\NotifikasiAdminService::class)->dokumenDiperbaiki($pendaftaran);

        /*
         * =====================================================
         * REDIRECT
         * =====================================================
         */

        return redirect()
            ->route(
                'mahasiswa.status'
            )
            ->with(
                'success',
                'Dokumen berhasil diperbaiki dan dikirim ulang. Pendaftaran Anda kembali menunggu verifikasi admin.'
            );
    }


    /**
     * =====================================================
     * ALIAS UPDATE DOKUMEN
     * =====================================================
     *
     * Disediakan agar jika masih ada route lama
     * yang memanggil updateDokumen(), sistem tetap berjalan.
     */
    public function updateDokumen(
        Request $request,
        Pendaftaran $pendaftaran
    ): RedirectResponse {

        return $this->kirimUlangPerbaikan(
            $request,
            $pendaftaran
        );
    }


    /**
     * =====================================================
     * UNDUH SURAT BALASAN / SERTIFIKAT (PERBAIKAN NO. 3 & 4)
     * =====================================================
     *
     * File disimpan privat, hanya pemilik pendaftaran yang
     * dapat mengunduhnya.
     */
    public function unduhDokumen(
        Request $request,
        Pendaftaran $pendaftaran,
        string $jenis
    ) {
        if ($pendaftaran->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke dokumen ini.');
        }

        return \App\Http\Controllers\Admin\PendaftaranController::responsUnduh(
            $pendaftaran,
            $jenis
        );
    }

    private function mintaAlamat(): RedirectResponse
    {
        return redirect()
            ->route('mahasiswa.profile')
            ->with('error', 'Lengkapi Alamat Asal di profil terlebih dahulu, lalu lanjutkan pendaftaran magang.');
    }
}
