<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Aktivasi akun peserta tanpa kode OTP atau tautan email.
 *
 * Dapat dipakai Admin dan Super Admin, khusus akun peserta yang belum
 * terverifikasi. Hapus akun, ubah level, dan reset password tetap
 * hanya di Kelola Akun (Super Admin).
 */
class AktivasiAkunController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $akun = User::query()
            ->whereNotIn('role', User::ROLE_PENGELOLA)
            ->whereNull('email_verified_at')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    foreach (['name', 'email', 'nim', 'nisn', 'no_hp'] as $kolom) {
                        $sub->orWhere($kolom, 'like', '%' . $q . '%');
                    }
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.aktivasi-akun', [
            'user' => auth()->user(),
            'akun' => $akun,
            'q' => $q,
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
}
