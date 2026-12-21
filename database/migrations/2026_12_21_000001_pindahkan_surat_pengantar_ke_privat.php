<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Surat pengantar berisi data pribadi peserta, jadi dipindahkan dari
 * disk "public" (bisa dibuka lewat /storage/...) ke disk privat "local".
 * Setelah ini surat hanya bisa dibuka lewat route dokumen yang
 * memeriksa pemilik pendaftaran atau admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        $publik = Storage::disk('public');
        $privat = Storage::disk('local');

        foreach ($publik->files('surat-pengantar') as $path) {
            if (! $privat->exists($path)) {
                $privat->put($path, $publik->get($path));
            }

            $publik->delete($path);
        }

        // Di Windows/XAMPP folder public/storage kadang berupa salinan
        // (bukan symlink). Hapus juga salinan surat pengantar di sana.
        $salinan = public_path('storage/surat-pengantar');

        if (is_dir($salinan) && ! is_link(public_path('storage'))) {
            File::deleteDirectory($salinan);
        }
    }

    public function down(): void
    {
        $publik = Storage::disk('public');
        $privat = Storage::disk('local');

        foreach ($privat->files('surat-pengantar') as $path) {
            if (! $publik->exists($path)) {
                $publik->put($path, $privat->get($path));
            }
        }
    }
};
