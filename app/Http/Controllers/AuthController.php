<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * =====================================================
     * REGISTER PESERTA MAGANG
     * =====================================================
     *
     * Sistem mendukung dua jenis peserta:
     *
     * 1. Mahasiswa
     * 2. Siswa SMK
     *
     * Struktur role:
     *
     * role = mahasiswa
     *
     * Sedangkan jenis peserta:
     *
     * jenis_peserta = mahasiswa
     * jenis_peserta = siswa_smk
     *
     * Dengan struktur ini, middleware peserta yang sudah
     * ada tetap dapat digunakan.
     */
    public function register(Request $request): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI DATA UMUM
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],

                'password' => [
                    'required',
                    'confirmed',
                    Password::min(8),
                ],

                'jenis_peserta' => [
                    'required',
                    'in:mahasiswa,siswa_smk',
                ],

                'asal_instansi' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'jurusan' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'no_hp' => [
                    'required',
                    'string',
                    'max:30',
                    'regex:/^(\+?62|0)8[0-9\s\-]{7,15}$/',
                ],

                'alamat' => [
                    'required',
                    'string',
                    'min:10',
                    'max:500',
                ],
            ],
            [
                'name.required' =>
                    'Nama lengkap wajib diisi.',

                'name.string' =>
                    'Nama lengkap harus berupa teks.',

                'name.max' =>
                    'Nama lengkap maksimal 255 karakter.',

                'email.required' =>
                    'Email wajib diisi.',

                'email.email' =>
                    'Format email tidak valid.',

                'email.max' =>
                    'Email maksimal 255 karakter.',

                'email.unique' =>
                    'Email sudah terdaftar. Silakan gunakan email lain.',

                'password.required' =>
                    'Password wajib diisi.',

                'password.confirmed' =>
                    'Konfirmasi password tidak sesuai.',

                'jenis_peserta.required' =>
                    'Jenis peserta wajib dipilih.',

                'jenis_peserta.in' =>
                    'Jenis peserta tidak valid.',

                'asal_instansi.required' =>
                    'Asal sekolah atau perguruan tinggi wajib diisi.',

                'asal_instansi.max' =>
                    'Asal instansi maksimal 255 karakter.',

                'jurusan.required' =>
                    'Jurusan atau kompetensi keahlian wajib diisi.',

                'jurusan.max' =>
                    'Jurusan atau kompetensi keahlian maksimal 255 karakter.',

                'no_hp.max' =>
                    'Nomor HP maksimal 30 karakter.',
                'no_hp.required' =>
                    'Nomor WhatsApp wajib diisi untuk menerima konfirmasi penerimaan.',
                'no_hp.regex' =>
                    'Nomor WhatsApp tidak valid. Contoh: 081234567890.',

                'alamat.required' =>
                    'Alamat asal wajib diisi.',
                'alamat.min' =>
                    'Tulis alamat asal dengan lengkap, minimal 10 karakter.',
                'alamat.max' =>
                    'Alamat asal maksimal 500 karakter.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | NILAI AWAL DATA PESERTA
        |--------------------------------------------------------------------------
        */

        $nim = null;

        $nisn = null;

        $kelas = null;

        $jenjang = null;

        $semester = null;


        /*
        |--------------------------------------------------------------------------
        | VALIDASI MAHASISWA
        |--------------------------------------------------------------------------
        */

        if ($validated['jenis_peserta'] === 'mahasiswa') {

            $studentData = $request->validate(
                [
                    'nim' => [
                        'required',
                        'string',
                        'max:50',
                        'unique:users,nim',
                    ],

                    'jenjang' => [
                        'required',
                        'string',
                        'max:100',
                    ],

                    'semester' => [
                        'required',
                        'integer',
                        'min:1',
                        'max:14',
                    ],
                ],
                [
                    'nim.required' =>
                        'NIM wajib diisi untuk mahasiswa.',

                    'nim.max' =>
                        'NIM maksimal 50 karakter.',
                    'nim.unique' =>
                        'NIM sudah terdaftar pada akun lain. Satu peserta hanya boleh memiliki satu akun.',

                    'jenjang.required' =>
                        'Jenjang pendidikan wajib dipilih.',

                    'jenjang.max' =>
                        'Jenjang pendidikan maksimal 100 karakter.',

                    'semester.required' =>
                        'Semester wajib dipilih.',

                    'semester.integer' =>
                        'Semester harus berupa angka.',

                    'semester.min' =>
                        'Semester minimal 1.',

                    'semester.max' =>
                        'Semester maksimal 14.',
                ]
            );


            $nim = $studentData['nim'];

            $jenjang = $studentData['jenjang'];

            $semester = $studentData['semester'];
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDASI SISWA SMK
        |--------------------------------------------------------------------------
        */

        if ($validated['jenis_peserta'] === 'siswa_smk') {

            $studentData = $request->validate(
                [
                    'nisn' => [
                        'required',
                        'string',
                        'max:50',
                        'unique:users,nisn',
                    ],

                    'kelas' => [
                        'required',
                        'in:X,XI,XII',
                    ],
                ],
                [
                    'nisn.required' =>
                        'NISN wajib diisi untuk siswa SMK.',

                    'nisn.max' =>
                        'NISN maksimal 50 karakter.',
                    'nisn.unique' =>
                        'NISN sudah terdaftar pada akun lain. Satu peserta hanya boleh memiliki satu akun.',

                    'kelas.required' =>
                        'Kelas wajib dipilih.',

                    'kelas.in' =>
                        'Kelas harus X, XI, atau XII.',
                ]
            );


            $nisn = $studentData['nisn'];

            $kelas = $studentData['kelas'];

            /*
             * Jenjang siswa SMK otomatis SMK.
             */
            $jenjang = 'SMK';

            /*
             * Siswa SMK tidak menggunakan semester.
             */
            $semester = null;
        }


        /*
        |--------------------------------------------------------------------------
        | MEMBUAT AKUN PESERTA
        |--------------------------------------------------------------------------
        */

        $user = User::create([

            /*
             * Data akun.
             */
            'name' => $validated['name'],

            'email' => $validated['email'],

            'password' => $validated['password'],


            /*
             * Role peserta tetap mahasiswa.
             *
             * Ini adalah ROLE sistem, bukan jenis peserta.
             */
            'role' => 'mahasiswa',


            /*
             * Jenis peserta sebenarnya.
             */
            'jenis_peserta' =>
                $validated['jenis_peserta'],


            /*
             * Identitas peserta.
             */
            'nim' => $nim,

            'nisn' => $nisn,

            'kelas' => $kelas,


            /*
             * Data pendidikan.
             */
            'asal_instansi' =>
                $validated['asal_instansi'],

            'jenjang' => $jenjang,

            'jurusan' =>
                $validated['jurusan'],

            'semester' => $semester,


            /*
             * Kontak.
             */
            'no_hp' =>
                $validated['no_hp'] ?? null,

            'alamat' =>
                $validated['alamat'],
        ]);


        /*
        |--------------------------------------------------------------------------
        | KIRIM EMAIL VERIFIKASI
        |--------------------------------------------------------------------------
        |
        | Event Registered akan memicu notifikasi verifikasi email
        | Laravel karena model User mengimplementasikan
        | Illuminate\Contracts\Auth\MustVerifyEmail.
        |
        */

        event(new Registered($user));


        /*
        |--------------------------------------------------------------------------
        | LOGIN OTOMATIS
        |--------------------------------------------------------------------------
        |
        | User tetap login agar dapat membuka halaman verifikasi.
        | Akses area mahasiswa tetap dilindungi middleware `verified`.
        |
        */

        Auth::login($user);

        $request->session()->regenerate();


        /*
        |--------------------------------------------------------------------------
        | REDIRECT KE HALAMAN VERIFIKASI
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('verification.notice')
            ->with(
                'success',
                [
                    'whatsapp' => 'Akun berhasil dibuat. Masukkan kode verifikasi yang dikirim ke WhatsApp Anda.',
                    'telegram' => 'Akun berhasil dibuat. Verifikasi akun melalui bot Telegram di bawah ini.',
                    'manual' => 'Akun berhasil dibuat dan sedang menunggu aktivasi oleh admin Diskominfo.',
                ][\App\Services\VerifikasiAkunService::metode()] ?? 'Akun berhasil dibuat. Silakan cek email Anda untuk melakukan verifikasi.'
            );
    }


    /**
     * =====================================================
     * LOGIN
     * =====================================================
     *
     * Login digunakan oleh:
     *
     * - Admin
     * - Mahasiswa
     * - Siswa SMK
     */
    public function login(Request $request): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI LOGIN
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate(
            [
                'email' => [
                    'required',
                    'email',
                ],

                'password' => [
                    'required',
                    'string',
                ],
            ],
            [
                'email.required' =>
                    'Email wajib diisi.',

                'email.email' =>
                    'Format email tidak valid.',

                'password.required' =>
                    'Password wajib diisi.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | REMEMBER ME
        |--------------------------------------------------------------------------
        */

        $remember = $request->boolean('remember');


        /*
        |--------------------------------------------------------------------------
        | PROSES LOGIN
        |--------------------------------------------------------------------------
        */

        // maksimal 5 kali salah per email & perangkat, lalu dikunci 5 menit
        $kunciLogin = 'login:' . sha1(Str::lower($validated['email']) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($kunciLogin, 5)) {

            $menit = max(1, (int) ceil(RateLimiter::availableIn($kunciLogin) / 60));

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' =>
                        'Terlalu banyak percobaan login. Silakan coba lagi dalam ' . $menit . ' menit.',
                ]);
        }

        if (
            !Auth::attempt(
                [
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                ],
                $remember
            )
        ) {

            RateLimiter::hit($kunciLogin, 300);

            return back()
                ->withInput(
                    $request->only('email')
                )
                ->withErrors([
                    'email' =>
                        'Email atau password tidak sesuai.',
                ]);
        }


        RateLimiter::clear($kunciLogin);


        /*
        |--------------------------------------------------------------------------
        | REGENERATE SESSION
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerate();


        /*
        |--------------------------------------------------------------------------
        | USER LOGIN
        |--------------------------------------------------------------------------
        */

        $user = $request->user();


        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        if ($user->isAdmin()) {

            \App\Models\LogAktivitas::catat($user, 'masuk', 'Masuk ke panel admin', null, $request->ip());

            return redirect()
                ->intended(
                    route('admin.dashboard')
                )
                ->with(
                    'success',
                    'Selamat datang, ' . $user->roleLabel() . '.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | PESERTA MAGANG
        |--------------------------------------------------------------------------
        |
        | Mahasiswa dan siswa SMK sama-sama memiliki:
        |
        | role = mahasiswa
        |
        | Jenis peserta dibedakan melalui:
        |
        | jenis_peserta
        |
        */

        if ($user->isMahasiswa()) {

            return redirect()
                ->intended(
                    route('mahasiswa.dashboard')
                )
                ->with(
                    'success',
                    'Selamat datang.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | ROLE TIDAK DIKENALI
        |--------------------------------------------------------------------------
        */

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();


        return redirect()
            ->route('login')
            ->withErrors([
                'email' =>
                    'Role akun tidak dikenali.',
            ]);
    }


    /**
     * =====================================================
     * LOGOUT
     * =====================================================
     */
    public function logout(Request $request): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | LOGOUT
        |--------------------------------------------------------------------------
        */

        Auth::logout();


        /*
        |--------------------------------------------------------------------------
        | INVALIDATE SESSION
        |--------------------------------------------------------------------------
        */

        $request->session()->invalidate();


        /*
        |--------------------------------------------------------------------------
        | REGENERATE CSRF TOKEN
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerateToken();


        /*
        |--------------------------------------------------------------------------
        | REDIRECT LOGIN
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Anda berhasil logout.'
            );
    }


    /**
     * =====================================================
     * UPDATE PROFILE PESERTA
     * =====================================================
     *
     * Mendukung:
     *
     * - Mahasiswa
     * - Siswa SMK
     *
     * Data umum:
     *
     * - Nama
     * - Email
     * - Asal instansi
     * - Jurusan
     * - No. HP
     * - Foto profil
     *
     * Mahasiswa:
     *
     * - NIM
     * - Jenjang
     * - Semester
     *
     * Siswa SMK:
     *
     * - NISN
     * - Kelas
     */
    public function updateProfile(
        Request $request
    ): RedirectResponse {

        $user = $request->user();


        /*
        |--------------------------------------------------------------------------
        | VALIDASI DATA UMUM
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',

                    Rule::unique('users', 'email')
                        ->ignore($user->id),
                ],

                'asal_instansi' => [
                    'nullable',
                    'string',
                    'max:255',
                ],

                'jurusan' => [
                    'nullable',
                    'string',
                    'max:255',
                ],

                'no_hp' => [
                    'nullable',
                    'string',
                    'max:30',
                ],

                // akun lama boleh menyimpan profil dulu, tetapi alamat yang sudah ada tidak bisa dikosongkan
                'alamat' => [
                    Rule::requiredIf(filled($user->alamat)),
                    'nullable',
                    'string',
                    'min:10',
                    'max:500',
                ],

                'foto_profil' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png',
                    'max:2048',
                ],
            ],
            [
                'name.required' =>
                    'Nama wajib diisi.',

                'name.max' =>
                    'Nama maksimal 255 karakter.',

                'email.required' =>
                    'Email wajib diisi.',

                'email.email' =>
                    'Format email tidak valid.',

                'email.unique' =>
                    'Email sudah digunakan oleh akun lain.',

                'asal_instansi.max' =>
                    'Asal instansi maksimal 255 karakter.',

                'jurusan.max' =>
                    'Jurusan maksimal 255 karakter.',

                'no_hp.max' =>
                    'Nomor HP maksimal 30 karakter.',

                'alamat.required' =>
                    'Alamat asal wajib diisi.',

                'alamat.min' =>
                    'Tulis alamat asal dengan lengkap, minimal 10 karakter.',

                'alamat.max' =>
                    'Alamat asal maksimal 500 karakter.',

                'foto_profil.image' =>
                    'File yang dipilih harus berupa gambar.',

                'foto_profil.mimes' =>
                    'Foto harus berformat JPG, JPEG, atau PNG.',

                'foto_profil.max' =>
                    'Ukuran foto maksimal 2 MB.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | UPDATE DATA UMUM
        |--------------------------------------------------------------------------
        */

        $user->name =
            $validated['name'];

        $user->email =
            $validated['email'];

        $user->asal_instansi =
            $validated['asal_instansi'] ?? null;

        $user->jurusan =
            $validated['jurusan'] ?? null;

        $user->no_hp =
            $validated['no_hp'] ?? null;

        $user->alamat =
            $validated['alamat'] ?? $user->alamat;


        /*
        |--------------------------------------------------------------------------
        | PROFILE MAHASISWA
        |--------------------------------------------------------------------------
        */

        if ($user->isPesertaMahasiswa()) {

            $studentData = $request->validate(
                [
                    'nim' => [
                        'nullable',
                        'string',
                        'max:50',
                        Rule::unique('users', 'nim')->ignore($user->id),
                    ],

                    'jenjang' => [
                        'nullable',
                        'string',
                        'max:100',
                    ],

                    'semester' => [
                        'nullable',
                        'integer',
                        'min:1',
                        'max:14',
                    ],
                ],
                [
                    'nim.max' =>
                        'NIM maksimal 50 karakter.',
                    'nim.unique' =>
                        'NIM sudah dipakai akun lain.',

                    'jenjang.max' =>
                        'Jenjang maksimal 100 karakter.',

                    'semester.integer' =>
                        'Semester harus berupa angka.',

                    'semester.min' =>
                        'Semester minimal 1.',

                    'semester.max' =>
                        'Semester maksimal 14.',
                ]
            );


            $user->nim =
                $studentData['nim'] ?? null;

            /*
             * Mahasiswa tidak menggunakan NISN.
             */
            $user->nisn = null;

            /*
             * Mahasiswa tidak menggunakan kelas SMK.
             */
            $user->kelas = null;

            $user->jenjang =
                $studentData['jenjang'] ?? null;

            $user->semester =
                $studentData['semester'] ?? null;
        }


        /*
        |--------------------------------------------------------------------------
        | PROFILE SISWA SMK
        |--------------------------------------------------------------------------
        */

        if ($user->isSiswaSMK()) {

            $studentData = $request->validate(
                [
                    'nisn' => [
                        'nullable',
                        'string',
                        'max:50',
                        Rule::unique('users', 'nisn')->ignore($user->id),
                    ],

                    'kelas' => [
                        'nullable',
                        'in:X,XI,XII',
                    ],
                ],
                [
                    'nisn.max' =>
                        'NISN maksimal 50 karakter.',
                    'nisn.unique' =>
                        'NISN sudah dipakai akun lain.',

                    'kelas.in' =>
                        'Kelas harus X, XI, atau XII.',
                ]
            );


            /*
             * Siswa SMK tidak menggunakan NIM.
             */
            $user->nim = null;

            $user->nisn =
                $studentData['nisn'] ?? null;

            $user->kelas =
                $studentData['kelas'] ?? null;

            /*
             * Jenjang siswa SMK selalu SMK.
             */
            $user->jenjang = 'SMK';

            /*
             * Siswa SMK tidak menggunakan semester.
             */
            $user->semester = null;
        }


        /*
        |--------------------------------------------------------------------------
        | UPLOAD FOTO PROFIL
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto_profil')) {

            /*
             * Hapus foto lama jika ada.
             */
            if (
                $user->foto_profil &&
                Storage::disk('public')->exists(
                    $user->foto_profil
                )
            ) {

                Storage::disk('public')->delete(
                    $user->foto_profil
                );
            }


            /*
             * Simpan foto baru.
             */
            $path = $request
                ->file('foto_profil')
                ->store(
                    'foto-profil',
                    'public'
                );


            $user->foto_profil = $path;
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN PERUBAHAN
        |--------------------------------------------------------------------------
        */

        $user->save();


        /*
        |--------------------------------------------------------------------------
        | KEMBALI KE PROFILE
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('mahasiswa.profile')
            ->with(
                'success',
                'Profil berhasil diperbarui.'
            );
    }
}