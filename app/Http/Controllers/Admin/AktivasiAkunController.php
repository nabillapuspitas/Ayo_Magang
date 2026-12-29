<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Aktivasi akun peserta tanpa kode OTP atau tautan email.
 *
 * Dapat dipakai Admin dan Super Admin. Semua akun peserta ditampilkan beserta
 * statusnya, tetapi aksi hanya tersedia untuk akun yang belum terverifikasi. Akun yang salah daftar juga bisa dihapus dari sini selama
 * belum aktif dan belum punya pendaftaran. Hapus akun lain, ubah level, dan
 * reset password tetap hanya di Kelola Akun (Super Admin).
 */
class AktivasiAkunController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $status = in_array($request->query('status'), ['belum', 'aktif'], true) ? $request->query('status') : '';

        $akun = User::query()
            ->whereNotIn('role', User::ROLE_PENGELOLA)
            ->when($status === 'belum', fn ($query) => $query->whereNull('email_verified_at'))
            ->when($status === 'aktif', fn ($query) => $query->whereNotNull('email_verified_at'))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    foreach (['name', 'email', 'nim', 'nisn', 'no_hp'] as $kolom) {
                        $sub->orWhere($kolom, 'like', '%' . $q . '%');
                    }
                });
            })
            // akun yang belum aktif selalu di atas, lalu yang paling baru
            ->orderByRaw('CASE WHEN email_verified_at IS NULL THEN 0 ELSE 1 END')
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.aktivasi-akun', [
            'user' => auth()->user(),
            'akun' => $akun,
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function update(User $akun): RedirectResponse
    {
        if ($akun->isAdmin()) {
            return redirect()->route('admin.aktivasi')->with('error', 'Akun pengelola tidak memerlukan aktivasi.');
        }

        if ($akun->hasVerifiedEmail()) {
            return redirect()->route('admin.aktivasi')->with('error', 'Akun ' . $akun->name . ' sudah aktif.');
        }

        $akun->markEmailAsVerified();

        return redirect()
            ->route('admin.aktivasi')
            ->with('success', 'Akun ' . $akun->name . ' berhasil diaktifkan. Peserta sudah bisa login.');
    }

    public function destroy(User $akun): RedirectResponse
    {
        if ($akun->isAdmin()) {
            return redirect()->route('admin.aktivasi')->with('error', 'Akun pengelola tidak dapat dihapus dari halaman ini.');
        }

        if ($akun->hasVerifiedEmail()) {
            return redirect()->route('admin.aktivasi')->with('error', 'Akun ' . $akun->name . ' sudah aktif, sehingga hanya dapat dihapus Super Admin di Kelola Akun.');
        }

        if ($akun->pendaftarans()->exists()) {
            return redirect()->route('admin.aktivasi')->with('error', 'Akun ' . $akun->name . ' sudah memiliki pendaftaran, sehingga hanya dapat dihapus Super Admin di Kelola Akun.');
        }

        $nama = $akun->name;
        $foto = $akun->foto_profil;

        $akun->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('admin.aktivasi')
            ->with('success', 'Akun ' . $nama . ' berhasil dihapus.');
    }
}
