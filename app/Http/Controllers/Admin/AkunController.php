<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/*
|--------------------------------------------------------------------------
| KELOLA AKUN PENGGUNA (PERBAIKAN NO. 10)
|--------------------------------------------------------------------------
|
| Admin dapat melihat daftar akun, menambah akun admin baru, dan
| menghapus akun yang tidak dipakai (misalnya akun uji coba) tanpa
| mengubah database secara langsung.
|
*/

class AkunController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $role = $request->query('role');

        $akun = User::query()
            ->withCount('pendaftarans')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', '%' . $q . '%')
                        ->orWhere('email', 'like', '%' . $q . '%')
                        ->orWhere('nim', 'like', '%' . $q . '%')
                        ->orWhere('nisn', 'like', '%' . $q . '%');
                });
            })
            ->when($role === 'superadmin', fn ($query) => $query->where('role', User::ROLE_SUPERADMIN))
            ->when($role === 'admin', fn ($query) => $query->where('role', User::ROLE_ADMIN))
            ->when($role === 'mahasiswa', fn ($query) => $query->whereNotIn('role', User::ROLE_PENGELOLA)->where('jenis_peserta', 'mahasiswa'))
            ->when($role === 'siswa_smk', fn ($query) => $query->whereNotIn('role', User::ROLE_PENGELOLA)->where('jenis_peserta', 'siswa_smk'))
            ->orderByRaw("CASE WHEN role = 'superadmin' THEN 0 WHEN role = 'admin' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.akun', [
            'user' => auth()->user(),
            'akun' => $akun,
            'filters' => [
                'q' => $q,
                'role' => $role,
            ],
            'totalSuperAdmin' => User::where('role', User::ROLE_SUPERADMIN)->count(),
            'totalAdmin' => User::pengelola()->count(),
            'totalPeserta' => User::whereNotIn('role', User::ROLE_PENGELOLA)->count(),
            'totalBelumVerifikasi' => User::whereNotIn('role', User::ROLE_PENGELOLA)->whereNull('email_verified_at')->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('tambahAdmin', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'level' => ['nullable', 'in:admin,superadmin'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $admin = new User();
        $admin->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => ($validated['level'] ?? 'admin') === 'superadmin' ? User::ROLE_SUPERADMIN : User::ROLE_ADMIN,
            'jenis_peserta' => 'mahasiswa',
            'email_verified_at' => now(),
        ])->save();

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Akun ' . $admin->roleLabel() . ' ' . $admin->name . ' berhasil ditambahkan.');
    }

    public function destroy(User $akun): RedirectResponse
    {
        if ($akun->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai.');
        }

        if ($akun->isSuperAdmin() && User::where('role', User::ROLE_SUPERADMIN)->count() <= 1) {
            return back()->with('error', 'Super Admin terakhir tidak dapat dihapus.');
        }

        if ($akun->isAdmin() && User::pengelola()->count() <= 1) {
            return back()->with('error', 'Akun admin terakhir tidak dapat dihapus.');
        }

        $nama = $akun->name;

        /*
        | Kumpulkan file milik akun sebelum data dihapus.
        | Data pendaftaran ikut terhapus (cascade).
        */
        $akun->load('pendaftarans.alumni');

        $filePublik = collect([$akun->foto_profil])
            ->merge($akun->pendaftarans->pluck('surat_pengantar'))
            ->merge($akun->pendaftarans->pluck('alumni.photo'))
            ->filter();

        $filePrivat = $akun->pendaftarans
            ->pluck('surat_pengantar')
            ->merge($akun->pendaftarans->pluck('surat_balasan'))
            ->merge($akun->pendaftarans->pluck('sertifikat'))
            ->filter();

        DB::transaction(function () use ($akun) {
            $akun->delete();
        });

        $filePublik->each(fn ($path) => Storage::disk('public')->delete($path));
        $filePrivat->each(fn ($path) => Storage::disk('local')->delete($path));

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Akun ' . $nama . ' beserta data pendaftarannya berhasil dihapus.');
    }

    /**
     * Ubah level akun pengelola: Admin <-> Super Admin.
     */
    public function ubahLevel(Request $request, User $akun): RedirectResponse
    {
        $validated = $request->validate([
            'level' => ['required', 'in:admin,superadmin'],
        ]);

        if (! $akun->isAdmin()) {
            return back()->with('error', 'Level hanya dapat diubah untuk akun admin.');
        }

        if ($akun->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah level akun yang sedang dipakai.');
        }

        if ($akun->isSuperAdmin()
            && $validated['level'] === 'admin'
            && User::where('role', User::ROLE_SUPERADMIN)->count() <= 1) {
            return back()->with('error', 'Harus ada minimal satu Super Admin.');
        }

        $akun->forceFill([
            'role' => $validated['level'] === 'superadmin' ? User::ROLE_SUPERADMIN : User::ROLE_ADMIN,
        ])->save();

        return redirect()
            ->route('admin.akun')
            ->with('success', $akun->name . ' sekarang berlevel ' . $akun->roleLabel() . '.');
    }

    /**
     * Super Admin mengatur ulang password akun Admin / Super Admin lain.
     */
    public function resetPassword(Request $request, User $akun): RedirectResponse
    {
        if (! $akun->isAdmin()) {
            return back()->with('error', 'Password peserta diatur ulang sendiri lewat menu "Lupa password".');
        }

        if ($akun->id === auth()->id()) {
            return back()->with('error', 'Ubah password akun Anda sendiri melalui halaman profil.');
        }

        $validated = $request->validateWithBag('resetPassword', [
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $akun->forceFill(['password' => $validated['password']])->save();

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Password ' . $akun->name . ' berhasil diatur ulang. Sampaikan password baru secara langsung ke yang bersangkutan.');
    }

    /**
     * Super Admin mengaktifkan akun peserta tanpa verifikasi email/WA/Telegram.
     */
    public function verifikasiManual(User $akun): RedirectResponse
    {
        if ($akun->isAdmin()) {
            return back()->with('error', 'Akun pengelola tidak memerlukan verifikasi.');
        }

        if ($akun->hasVerifiedEmail()) {
            return back()->with('error', 'Akun ' . $akun->name . ' sudah terverifikasi.');
        }

        $akun->markEmailAsVerified();

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Akun ' . $akun->name . ' berhasil diaktifkan.');
    }
}
