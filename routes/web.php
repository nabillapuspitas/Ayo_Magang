<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;


/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\LandingController;


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;


/*
|--------------------------------------------------------------------------
| MAHASISWA / PESERTA
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Mahasiswa\DashboardController;
use App\Http\Controllers\Mahasiswa\DivisionController as MahasiswaDivisionController;


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\AktivasiAkunController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\AkunSayaController;
use App\Http\Controllers\Admin\RiwayatAktivitasController;


/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
|
| Halaman utama website publik.
|
*/

Route::get(
    '/',
    [LandingController::class, 'index']
)->name('home');


/*
|--------------------------------------------------------------------------
| DETAIL DIVISI (PUBLIK)
|--------------------------------------------------------------------------
|
| Bisa dibuka pengunjung tanpa login, dari tombol
| "Lihat Detail Divisi" di landing page.
|
*/

Route::get(
    '/divisi/{division:slug}',
    [LandingController::class, 'divisi']
)->name('divisi.publik');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get(
    '/login',
    function () {
        return view('auth.login');
    }
)->name('login');


Route::post(
    '/login',
    [AuthController::class, 'login']
)->name('login.post');


/*
|--------------------------------------------------------------------------
| REGISTER
|--------------------------------------------------------------------------
*/

Route::get(
    '/register',
    function () {
        return view('auth.register');
    }
)->name('register');


Route::post(
    '/register',
    [AuthController::class, 'register']
)->name('register.post');


/*
|--------------------------------------------------------------------------
| LUPA PASSWORD (PERBAIKAN NO. 8)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get(
        '/lupa-password',
        [PasswordResetController::class, 'create']
    )->name('password.request');

    Route::post(
        '/lupa-password',
        [PasswordResetController::class, 'store']
    )
        ->middleware('throttle:6,1')
        ->name('password.email');

    Route::get(
        '/reset-password/{token}',
        [PasswordResetController::class, 'edit']
    )->name('password.reset');

    Route::post(
        '/reset-password',
        [PasswordResetController::class, 'update']
    )->name('password.update');

});


/*
|--------------------------------------------------------------------------
| EMAIL VERIFICATION
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| HALAMAN VERIFIKASI EMAIL
|--------------------------------------------------------------------------
*/

Route::get(
    '/email/verify',
    function (Request $request) {

        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('mahasiswa.dashboard');
        }

        $metode = \App\Services\VerifikasiAkunService::metode();

        return view('auth.verify-email', [
            'metode' => $metode,
            'tautanTelegram' => $metode === 'telegram'
                ? \App\Services\VerifikasiAkunService::tautanTelegram($request->user())
                : null,
            'nomorSamar' => \App\Services\VerifikasiAkunService::samarkan($request->user()->no_hp),
        ]);

    }
)
    ->middleware('auth')
    ->name('verification.notice');


/*
|--------------------------------------------------------------------------
| VERIFIKASI EMAIL
|--------------------------------------------------------------------------
*/

Route::get(
    '/email/verify/{id}/{hash}',
    function (EmailVerificationRequest $request) {

        $request->fulfill();

        return redirect()
            ->route('mahasiswa.dashboard')
            ->with(
                'success',
                'Email berhasil diverifikasi. Selamat datang di Portal Magang!'
            );

    }
)
    ->middleware([
        'auth',
        'signed',
        'throttle:6,1',
    ])
    ->name('verification.verify');


/*
|--------------------------------------------------------------------------
| KIRIM ULANG EMAIL VERIFIKASI
|--------------------------------------------------------------------------
*/

Route::post(
    '/email/verification-notification',
    function (Request $request) {

        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('mahasiswa.dashboard');
        }

        $hasil = app(\App\Services\VerifikasiAkunService::class)
            ->kirim($request->user());

        return back()->with(
            $hasil['ok'] ? 'status' : 'gagal',
            $hasil['pesan']
        );

    }
)
    ->middleware([
        'auth',
        'throttle:6,1',
    ])
    ->name('verification.send');


/*
|--------------------------------------------------------------------------
| VERIFIKASI LEWAT KODE OTP WHATSAPP
|--------------------------------------------------------------------------
*/

Route::post('/verifikasi/otp', function (Request $request) {

    if ($request->user()->hasVerifiedEmail()) {
        return redirect()->route('mahasiswa.dashboard');
    }

    $request->validate(
        ['kode' => ['required', 'digits:6']],
        ['kode.required' => 'Kode verifikasi wajib diisi.', 'kode.digits' => 'Kode verifikasi terdiri atas 6 angka.']
    );

    $hasil = app(\App\Services\VerifikasiAkunService::class)
        ->cekOtp($request->user(), $request->input('kode'));

    return $hasil['ok']
        ? redirect()->route('mahasiswa.dashboard')->with('success', $hasil['pesan'])
        : back()->withErrors(['kode' => $hasil['pesan']]);

})
    ->middleware(['auth', 'throttle:10,1'])
    ->name('verification.otp');


/*
|--------------------------------------------------------------------------
| WEBHOOK BOT TELEGRAM (dipanggil server Telegram)
|--------------------------------------------------------------------------
*/

Route::post('/telegram/webhook/{rahasia}', function (Request $request, string $rahasia) {

    abort_unless(
        \App\Services\VerifikasiAkunService::telegramSiap()
            && hash_equals(\App\Services\VerifikasiAkunService::rahasiaWebhook(), $rahasia),
        404
    );

    app(\App\Services\VerifikasiAkunService::class)->prosesTelegram($request->all());

    return response()->json(['ok' => true]);

})
    ->middleware('throttle:60,1')
    ->name('telegram.webhook');


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post(
    '/logout',
    [AuthController::class, 'logout']
)
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| NOTIFIKASI LANGSUNG (POP-UP)
|--------------------------------------------------------------------------
*/

Route::get(
    '/notifikasi/live',
    \App\Http\Controllers\NotifikasiLiveController::class
)
    ->middleware(['auth', 'throttle:120,1'])
    ->name('notifikasi.live');


/*
|--------------------------------------------------------------------------
| AREA MAHASISWA / PESERTA
|--------------------------------------------------------------------------
|
| Semua peserta menggunakan area mahasiswa.
|
| Role:
| - mahasiswa
| - siswa_smk
|
*/

Route::middleware([
    'auth',
    'verified',
    'mahasiswa',
])
    ->prefix('mahasiswa')
    ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD MAHASISWA
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [DashboardController::class, 'index']
        )->name('mahasiswa.dashboard');


        /*
        |--------------------------------------------------------------------------
        | INFORMASI DIVISI
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/divisi',
            [MahasiswaDivisionController::class, 'index']
        )->name('mahasiswa.divisi');


        /*
        |--------------------------------------------------------------------------
        | DETAIL DIVISI
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/divisi/{division}',
            [MahasiswaDivisionController::class, 'show']
        )->name('mahasiswa.divisi.detail');


        /*
        |--------------------------------------------------------------------------
        | DAFTAR DARI DIVISI
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/divisi/{division}/daftar',
            [MahasiswaDivisionController::class, 'apply']
        )->name('mahasiswa.divisi.apply');


        /*
        |--------------------------------------------------------------------------
        | PROFILE
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/profile',
            function () {

                return view(
                    'mahasiswa.profile',
                    [
                        'user' => auth()->user(),
                    ]
                );

            }
        )->name('mahasiswa.profile');


        /*
        |--------------------------------------------------------------------------
        | UPDATE PROFILE
        |--------------------------------------------------------------------------
        */

        Route::put(
            '/profile',
            [AuthController::class, 'updateProfile']
        )->name('mahasiswa.profile.update');


        /*
        |--------------------------------------------------------------------------
        | PENDAFTARAN MAGANG
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pendaftaran',
            [PendaftaranController::class, 'create']
        )->name('mahasiswa.pendaftaran');


        Route::post(
            '/pendaftaran',
            [PendaftaranController::class, 'store']
        )->name('mahasiswa.pendaftaran.store');


        /*
        |--------------------------------------------------------------------------
        | KIRIM ULANG DOKUMEN PERBAIKAN
        |--------------------------------------------------------------------------
        */

                Route::put(
            '/pendaftaran/{pendaftaran}/perbaikan',
            [PendaftaranController::class, 'kirimUlangPerbaikan']
        )->name('mahasiswa.pendaftaran.perbaikan');


        /*
        |--------------------------------------------------------------------------
        | UNDUH SURAT BALASAN / SERTIFIKAT
        |--------------------------------------------------------------------------
        |
        | {jenis}: surat-balasan | sertifikat
        |
        */

        Route::get(
            '/pendaftaran/{pendaftaran}/dokumen/{jenis}',
            [PendaftaranController::class, 'unduhDokumen']
        )
            ->whereIn('jenis', ['surat-pengantar', 'surat-balasan', 'sertifikat'])
            ->name('mahasiswa.dokumen.unduh');


        /*
        |--------------------------------------------------------------------------
        | STATUS PENDAFTARAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/status',
            function () {

                $user = auth()->user();

                $pendaftaran = $user
                    ->pendaftarans()
                    ->with('division')
                    ->latest()
                    ->first();

                $notifications = $user
                    ->notifications()
                    ->latest()
                    ->take(5)
                    ->get();

                $unreadCount = $user
                    ->notifications()
                    ->whereNull('read_at')
                    ->count();

                return view(
                    'mahasiswa.status',
                    [
                        'user' => $user,
                        'pendaftaran' => $pendaftaran,
                        'notifications' => $notifications,
                        'unreadCount' => $unreadCount,
                    ]
                );

            }
        )->name('mahasiswa.status');


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI MAHASISWA
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/notifikasi',
            [NotificationController::class, 'index']
        )->name('mahasiswa.notifikasi');


        /*
        |--------------------------------------------------------------------------
        | TANDAI SATU NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        Route::put(
            '/notifikasi/{notification}/read',
            [NotificationController::class, 'markAsRead']
        )->name('mahasiswa.notifikasi.read');


        /* Buka notifikasi: tandai dibaca + arahkan ke halaman terkait */
        Route::get(
            '/notifikasi/{notification}/buka',
            [NotificationController::class, 'buka']
        )->name('mahasiswa.notifikasi.buka');


        /*
        |--------------------------------------------------------------------------
        | TANDAI SEMUA NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        Route::put(
            '/notifikasi/read-all',
            [NotificationController::class, 'markAllAsRead']
        )->name('mahasiswa.notifikasi.read.all');

    });


/*
|--------------------------------------------------------------------------
| AREA ADMIN
|--------------------------------------------------------------------------
|
| Semua route admin membutuhkan:
|
| 1. Login
| 2. Role admin
|
*/

Route::middleware([
    'auth',
    'admin',
    'catat.aktivitas',
])
    ->prefix('admin')
    ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [AdminDashboardController::class, 'index']
        )->name('admin.dashboard');


        /*
        |--------------------------------------------------------------------------
        | KELOLA DIVISI
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/divisi',
            [DivisionController::class, 'index']
        )->name('admin.divisi');


        Route::post(
            '/divisi',
            [DivisionController::class, 'store']
        )->name('admin.divisi.store');


        Route::put(
            '/divisi/{division}',
            [DivisionController::class, 'update']
        )->name('admin.divisi.update');


                Route::put(
            '/divisi/{division}/toggle',
            [DivisionController::class, 'toggleStatus']
        )->name('admin.divisi.toggle');


        Route::put(
            '/divisi/{division}/kuota',
            [DivisionController::class, 'toggleKuota']
        )->name('admin.divisi.kuota');


        Route::delete(
            '/divisi/{division}',
            [DivisionController::class, 'destroy']
        )->name('admin.divisi.destroy');


        /*
        |--------------------------------------------------------------------------
        | KELOLA PENDAFTARAN MAGANG
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pendaftaran',
            [AdminPendaftaranController::class, 'index']
        )->name('admin.pendaftaran');


        /*
        |--------------------------------------------------------------------------
        | DETAIL PENDAFTARAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pendaftaran/{pendaftaran}',
            [AdminPendaftaranController::class, 'show']
        )->name('admin.pendaftaran.detail');


        /*
        |--------------------------------------------------------------------------
        | UPDATE STATUS PENDAFTARAN
        |--------------------------------------------------------------------------
        */

        Route::put(
            '/pendaftaran/{pendaftaran}/status',
            [AdminPendaftaranController::class, 'updateStatus']
        )->name('admin.pendaftaran.status');


        /*
        |--------------------------------------------------------------------------
        | KEMBALIKAN DOKUMEN UNTUK PERBAIKAN
        |--------------------------------------------------------------------------
        */

                Route::put(
            '/pendaftaran/{pendaftaran}/kembalikan',
            [AdminPendaftaranController::class, 'kembalikanUntukPerbaikan']
        )->name('admin.pendaftaran.kembalikan');


        /*
        |--------------------------------------------------------------------------
        | PENEMPATAN, KONFIRMASI, SURAT BALASAN, SERTIFIKAT
        |--------------------------------------------------------------------------
        */

        Route::put(
            '/pendaftaran/{pendaftaran}/divisi',
            [AdminPendaftaranController::class, 'tetapkanDivisi']
        )->name('admin.pendaftaran.divisi');


        Route::post(
            '/pendaftaran/{pendaftaran}/konfirmasi',
            [AdminPendaftaranController::class, 'kirimKonfirmasi']
        )->name('admin.pendaftaran.konfirmasi');


        Route::post(
            '/pendaftaran/{pendaftaran}/surat-balasan',
            [AdminPendaftaranController::class, 'kirimSuratBalasan']
        )->name('admin.pendaftaran.surat-balasan');


        Route::post(
            '/pendaftaran/{pendaftaran}/sertifikat',
            [AdminPendaftaranController::class, 'kirimSertifikat']
        )->name('admin.pendaftaran.sertifikat');


        Route::get(
            '/pendaftaran/{pendaftaran}/dokumen/{jenis}',
            [AdminPendaftaranController::class, 'unduhDokumen']
        )
            ->whereIn('jenis', ['surat-pengantar', 'surat-balasan', 'sertifikat'])
            ->name('admin.pendaftaran.dokumen');


        /*
        |--------------------------------------------------------------------------
        | INFORMASI ALUMNI
        |--------------------------------------------------------------------------
        |
        | Admin dapat mengelola data alumni:
        |
        | ✓ Melihat data alumni
        | ✓ Menambah alumni secara manual
        | ✓ Menyimpan data alumni
        | ✓ Mengedit data alumni
        | ✓ Mengupdate data alumni
        | ✓ Menghapus data alumni
        |
        */


        /*
        |--------------------------------------------------------------------------
        | DAFTAR ALUMNI
        |--------------------------------------------------------------------------
        |
        | GET /admin/alumni
        |
        */

        Route::get(
            '/alumni',
            [AlumniController::class, 'index']
        )->name('admin.alumni.index');


        /*
        |--------------------------------------------------------------------------
        | FORM TAMBAH ALUMNI
        |--------------------------------------------------------------------------
        |
        | GET /admin/alumni/create
        |
        */

        Route::get(
            '/alumni/create',
            [AlumniController::class, 'create']
        )->name('admin.alumni.create');


        /*
        |--------------------------------------------------------------------------
        | SIMPAN ALUMNI
        |--------------------------------------------------------------------------
        |
        | POST /admin/alumni
        |
        */

        Route::post(
            '/alumni',
            [AlumniController::class, 'store']
        )->name('admin.alumni.store');


        /*
        |--------------------------------------------------------------------------
        | FORM EDIT ALUMNI
        |--------------------------------------------------------------------------
        |
        | GET /admin/alumni/{alumni}/edit
        |
        */

        Route::get(
            '/alumni/{alumni}/edit',
            [AlumniController::class, 'edit']
        )->name('admin.alumni.edit');


        /*
        |--------------------------------------------------------------------------
        | UPDATE ALUMNI
        |--------------------------------------------------------------------------
        |
        | PUT /admin/alumni/{alumni}
        |
        */

        Route::put(
            '/alumni/{alumni}',
            [AlumniController::class, 'update']
        )->name('admin.alumni.update');


        /*
        |--------------------------------------------------------------------------
        | HAPUS ALUMNI
        |--------------------------------------------------------------------------
        |
        | DELETE /admin/alumni/{alumni}
        |
        */

        Route::delete(
            '/alumni/{alumni}',
            [AlumniController::class, 'destroy']
        )->name('admin.alumni.destroy');


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/notifikasi',
            [AdminNotificationController::class, 'index']
        )->name('admin.notifikasi');


        /*
        |--------------------------------------------------------------------------
        | TANDAI SATU NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        Route::put(
            '/notifikasi/{notification}/read',
            [AdminNotificationController::class, 'markAsRead']
        )->name('admin.notifikasi.read');


        /* Buka notifikasi: tandai dibaca + arahkan ke halaman terkait */
        Route::get(
            '/notifikasi/{notification}/buka',
            [AdminNotificationController::class, 'buka']
        )->name('admin.notifikasi.buka');


        /*
        |--------------------------------------------------------------------------
        | TANDAI SEMUA NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        Route::put(
            '/notifikasi/read-all',
            [AdminNotificationController::class, 'markAllAsRead']
        )->name('admin.notifikasi.read.all');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN PENDAFTARAN
        |--------------------------------------------------------------------------
        */

                Route::get(
            '/laporan',
            [LaporanController::class, 'index']
        )->name('admin.laporan');


        Route::get(
            '/laporan/export/pdf',
            [LaporanController::class, 'exportPdf']
        )->name('admin.laporan.pdf');


        Route::get(
            '/laporan/export/excel',
            [LaporanController::class, 'exportExcel']
        )->name('admin.laporan.excel');


        /*
        |--------------------------------------------------------------------------
        | KELOLA AKUN (PERBAIKAN NO. 10) — khusus SUPER ADMIN
        |--------------------------------------------------------------------------
        */

        /*
        | AKUN SAYA — semua pengelola bisa mengganti password sendiri
        */
        Route::get('/akun-saya', [AkunSayaController::class, 'index'])
            ->name('admin.akun-saya');

        Route::put('/akun-saya/password', [AkunSayaController::class, 'updatePassword'])
            ->name('admin.akun-saya.password');

        /*
        | AKTIVASI AKUN — Admin dan Super Admin mengaktifkan akun peserta tanpa OTP
        */
        Route::get('/aktivasi-akun', [AktivasiAkunController::class, 'index'])
            ->name('admin.aktivasi');

        Route::put('/aktivasi-akun/{akun}', [AktivasiAkunController::class, 'update'])
            ->name('admin.aktivasi.update');

        Route::delete('/aktivasi-akun/{akun}', [AktivasiAkunController::class, 'destroy'])
            ->name('admin.aktivasi.destroy');

        Route::middleware('superadmin')->group(function () {

            Route::get('/akun', [AkunController::class, 'index'])
                ->name('admin.akun');

            Route::post('/akun', [AkunController::class, 'store'])
                ->name('admin.akun.store');

            Route::put('/akun/{akun}/level', [AkunController::class, 'ubahLevel'])
                ->name('admin.akun.level');

            Route::delete('/akun/{akun}', [AkunController::class, 'destroy'])
                ->name('admin.akun.destroy');

            Route::put('/akun/{akun}/password', [AkunController::class, 'resetPassword'])
                ->name('admin.akun.password');

            Route::put('/akun/{akun}/verifikasi', [AkunController::class, 'verifikasiManual'])
                ->name('admin.akun.verifikasi');

            Route::post('/pengaturan/telegram-webhook', [PengaturanController::class, 'hubungkanTelegram'])
                ->name('admin.pengaturan.telegram');

            Route::get('/pengaturan', [PengaturanController::class, 'index'])
                ->name('admin.pengaturan');

            Route::put('/pengaturan', [PengaturanController::class, 'update'])
                ->name('admin.pengaturan.update');

            Route::get('/riwayat-aktivitas', [RiwayatAktivitasController::class, 'index'])
                ->name('admin.riwayat');
        });

    });


/*
|--------------------------------------------------------------------------
| CADANGAN FILE PUBLIK (/storage/...)
|--------------------------------------------------------------------------
|
| Normalnya foto divisi, alumni, dan profil dibuka langsung lewat link
| public/storage (php artisan storage:link). Bila link itu belum ada atau
| rusak (sering terjadi di Windows/XAMPP), permintaan diteruskan ke sini
| dan file tetap ditampilkan dari storage/app/public.
| Hanya folder gambar publik yang dilayani; surat pengantar tidak.
|
*/

Route::get('/storage/{path}', function (string $path) {
    $folderPublik = ['divisions/', 'alumni/', 'foto-profil/'];

    abort_unless(
        \Illuminate\Support\Str::startsWith($path, $folderPublik)
        && ! str_contains($path, '..')
        && \Illuminate\Support\Facades\Storage::disk('public')->exists($path),
        404
    );

    return \Illuminate\Support\Facades\Storage::disk('public')->response($path, null, [
        'Cache-Control' => 'public, max-age=604800',
    ]);
})->where('path', '.*')->name('storage.publik');
