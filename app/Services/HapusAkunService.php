<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Menghapus akun beserta data pendaftaran (cascade) dan berkas miliknya.
 * Dipakai Akun Pengelola dan Akun Peserta.
 */
class HapusAkunService
{
    public function hapus(User $akun): void
    {
        // kumpulkan berkas sebelum data dihapus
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
    }
}
