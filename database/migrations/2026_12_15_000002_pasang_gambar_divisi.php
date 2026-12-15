<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| PASANG GAMBAR SETIAP DIVISI
|--------------------------------------------------------------------------
|
| Menyalin foto kegiatan dari database/assets/divisi ke storage publik
| (storage/app/public/divisions) lalu memasangnya sebagai gambar divisi.
| Divisi dikenali dari namanya. Gambar lama tidak dihapus dari storage.
| Admin tetap bisa mengganti gambar lewat Kelola Divisi > Edit.
|
*/

return new class extends Migration
{
    private function aturan(): array
    {
        // urutan penting: e-government dicek sebelum teknologi informasi
        return [
            'sistem-informasi-egov-statistik' => ['e-government', 'e government', 'statistik', 'sistem informasi'],
            'teknologi-informasi-persandian' => ['persandian', 'teknologi informasi'],
            'informasi-komunikasi-publik' => ['komunikasi publik', 'informasi dan komunikasi', 'informasi & komunikasi'],
            'sekretariat' => ['sekretariat'],
        ];
    }

    public function up(): void
    {
        if (! Schema::hasTable('divisions') || ! Schema::hasColumn('divisions', 'image')) {
            return;
        }

        foreach (DB::table('divisions')->get(['id', 'name']) as $divisi) {
            $nama = mb_strtolower((string) $divisi->name);

            foreach ($this->aturan() as $file => $kataKunci) {
                foreach ($kataKunci as $kata) {
                    if (! str_contains($nama, $kata)) {
                        continue;
                    }

                    $sumber = database_path("assets/divisi/{$file}.jpg");

                    if (! is_file($sumber)) {
                        continue 3;
                    }

                    $tujuan = "divisions/{$file}.jpg";
                    Storage::disk('public')->put($tujuan, file_get_contents($sumber));

                    DB::table('divisions')->where('id', $divisi->id)->update(['image' => $tujuan]);

                    continue 3;
                }
            }
        }
    }

    public function down(): void
    {
        // Gambar dibiarkan agar tampilan divisi tidak kosong.
    }
};
