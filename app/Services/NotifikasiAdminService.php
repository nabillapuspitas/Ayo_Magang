<?php

namespace App\Services;

use App\Models\Pendaftaran;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Log;
use Throwable;

/*
|--------------------------------------------------------------------------
| WHATSAPP KE ADMIN
|--------------------------------------------------------------------------
|
| Memberi tahu admin lewat WhatsApp saat ada pendaftaran baru atau
| dokumen perbaikan. Nomor tujuan diisi Super Admin di menu
| Pengaturan Sistem. Nomor pengirim mengikuti token Fonnte di .env.
|
| Pesan dikirim setelah halaman peserta selesai diproses, sehingga
| pendaftaran tetap tersimpan walaupun WhatsApp gagal terkirim.
| NIM/NISN dan nomor HP peserta sengaja tidak ditulis di pesan.
|
*/

class NotifikasiAdminService
{
    public static function aktif(): bool
    {
        return Pengaturan::nilai('wa_admin_aktif') === '1'
            && filled(Pengaturan::nilai('wa_admin_nomor'));
    }

    public function pendaftaranBaru(Pendaftaran $pendaftaran): void
    {
        $this->kirim($pendaftaran, 'Pendaftaran Magang Baru', 'Ada pendaftaran magang baru yang perlu diperiksa.');
    }

    public function dokumenDiperbaiki(Pendaftaran $pendaftaran): void
    {
        $this->kirim($pendaftaran, 'Dokumen Pendaftaran Diperbarui', 'Peserta sudah mengunggah ulang dokumen. Mohon diperiksa kembali.');
    }

    private function kirim(Pendaftaran $pendaftaran, string $judul, string $pembuka): void
    {
        if (! self::aktif()) {
            return;
        }

        $nomor = Pengaturan::nilai('wa_admin_nomor');
        $id = $pendaftaran->id;

        dispatch(function () use ($id, $judul, $pembuka, $nomor) {
            try {
                $data = Pendaftaran::with(['user', 'division'])->find($id);

                if (! $data) {
                    return;
                }

                app(WhatsAppService::class)->kirim($nomor, implode("\n", [
                    '*' . $judul . '*',
                    '',
                    $pembuka,
                    '',
                    'Nama: ' . ($data->user?->name ?? '-'),
                    'Asal: ' . ($data->user?->asal_instansi ?: '-'),
                    'Jurusan: ' . ($data->user?->jurusan ?: '-'),
                    'Penempatan: ' . ($data->division?->name ?? 'Menunggu penetapan Sekretariat'),
                    '',
                    'Periksa pendaftaran:',
                    route('admin.pendaftaran.detail', $id),
                    '',
                    '_Portal Magang Diskominfo Kabupaten Grobogan_',
                ]));
            } catch (Throwable $e) {
                Log::error('[WhatsApp admin] ' . $e->getMessage());
            }
        })->afterResponse();
    }
}
