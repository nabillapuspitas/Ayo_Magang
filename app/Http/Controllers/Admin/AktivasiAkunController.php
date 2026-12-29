<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\HapusAkunService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Akun Peserta: aktivasi akun tanpa kode OTP atau tautan email, dan hapus akun.
 *
 * Dapat dipakai Admin dan Super Admin. Semua akun peserta ditampilkan beserta
 * statusnya. Bypass hanya untuk akun yang belum aktif, sedangkan hapus berlaku
 * untuk semua akun peserta. Akun Admin dan Super Admin diatur di menu Akun
 * Pengelola (khusus Super Admin).
 */
class AktivasiAkunController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $status = in_array($request->query('status'), ['belum', 'aktif'], true) ? $request->query('status') : '';

        $jenis = in_array($request->query('jenis'), ['mahasiswa', 'siswa_smk'], true) ? $request->query('jenis') : '';

        $peserta = User::query()->whereNotIn('role', User::ROLE_PENGELOLA);

        $akun = (clone $peserta)
            ->when($jenis !== '', fn ($query) => $query->where('jenis_peserta', $jenis))
            ->withCount('pendaftarans')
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
            'jenis' => $jenis,
            'totalPeserta' => (clone $peserta)->count(),
            'totalBelumAktif' => (clone $peserta)->whereNull('email_verified_at')->count(),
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

    public function destroy(User $akun, HapusAkunService $penghapus): RedirectResponse
    {
        if ($akun->isAdmin()) {
            return redirect()->route('admin.aktivasi')->with('error', 'Akun pengelola tidak dapat dihapus dari halaman ini.');
        }

        $nama = $akun->name;

        $penghapus->hapus($akun);

        return redirect()
            ->route('admin.aktivasi')
            ->with('success', 'Akun ' . $nama . ' beserta datanya berhasil dihapus.');
    }
}
