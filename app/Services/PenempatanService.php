<?php

namespace App\Services;

use App\Models\Division;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| PENEMPATAN DIVISI OTOMATIS (PERBAIKAN NO. 6)
|--------------------------------------------------------------------------
|
| Alur (Gambar 4):
| 1. Cari divisi aktif yang daftar jurusan terkaitnya cocok dengan
|    jurusan peserta.
| 2. Ambil hanya divisi yang tidak ditandai "kuota penuh".
| 3. Jika ada beberapa, pilih divisi dengan peserta aktif paling sedikit
|    supaya penempatan merata.
| 4. Jika tidak ada yang cocok / semua penuh, kembalikan null:
|    penempatan diserahkan ke Sekretariat.
|
*/

class PenempatanService
{
    public function cariDivisi(User $user): ?Division
    {
        $jurusan = $user->jurusan;

        if (blank($jurusan)) {
            return null;
        }

        $cocok = Division::query()
            ->where('is_active', true)
            ->where('kuota_penuh', false)
            ->orderBy('name')
            ->get()
            ->filter(fn (Division $division) => $division->cocokDenganJurusan($jurusan));

        if ($cocok->isEmpty()) {
            return null;
        }

        return $cocok
            ->sortBy(fn (Division $division) => $division->jumlahPesertaAktif())
            ->first();
    }

    /**
     * Alasan penempatan diserahkan ke Sekretariat, untuk ditampilkan
     * ke peserta dan admin.
     */
    public function alasanTidakDitempatkan(User $user): string
    {
        if (blank($user->jurusan)) {
            return 'Jurusan belum diisi di profil.';
        }

        $adaYangCocok = Division::query()
            ->where('is_active', true)
            ->get()
            ->contains(fn (Division $division) => $division->cocokDenganJurusan($user->jurusan));

        return $adaYangCocok
            ? 'Kuota divisi yang sesuai jurusan sedang penuh.'
            : 'Belum ada divisi yang sesuai dengan jurusan peserta.';
    }
}
