<?php

namespace App\Services;

use App\Mail\PemberitahuanPeserta;
use App\Models\Notification;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/*
|--------------------------------------------------------------------------
| PEMBERITAHUAN KE PESERTA (WEBSITE + EMAIL + WHATSAPP)
|--------------------------------------------------------------------------
|
| Dipakai untuk:
| - konfirmasi penerimaan (perbaikan no. 2)
| - surat balasan (perbaikan no. 3)
| - sertifikat (perbaikan no. 4)
|
| Setiap saluran yang berhasil dicatat di tabel notifications dengan
| kolom channel = website / email / whatsapp.
|
*/

class PemberitahuanService
{
    public function __construct(
        private WhatsAppService $whatsApp
    ) {
    }

    /**
     * @param  array{path?: string, name?: string}|null  $lampiran
     *         path relatif pada disk "local"
     * @return array{website: bool, email: bool, whatsapp: bool}
     */
    public function kirim(
        Pendaftaran $pendaftaran,
        string $type,
        string $judul,
        string $pesan,
        ?array $lampiran = null,
        ?string $pesanWhatsApp = null,
        bool $denganNotifikasiWebsite = true
    ): array {
        $user = $pendaftaran->user;

        $hasil = [
            'website' => false,
            'email' => false,
            'whatsapp' => false,
            // saluran yang belum diaktifkan di .env (pesan hanya dicatat ke log)
            'nonaktif' => [],
        ];

        $emailAktif = config('mail.default') !== 'log';

        if (!$emailAktif) {
            $hasil['nonaktif'][] = 'email';
        }

        if (!$this->whatsApp->aktif()) {
            $hasil['nonaktif'][] = 'whatsapp';
        }

        if (!$user) {
            return $hasil;
        }

        /*
        | 1. Notifikasi website
        */
        if ($denganNotifikasiWebsite) {
            $this->catat($pendaftaran, $type, $judul, $pesan, 'website');
        }

        $hasil['website'] = true;

        /*
        | 2. Email
        */
        try {

            Mail::to($user->email)->send(
                new PemberitahuanPeserta(
                    $user,
                    $judul,
                    $pesan,
                    $lampiran
                )
            );

            if ($emailAktif) {
                $hasil['email'] = true;

                $this->catat(
                    $pendaftaran,
                    $type,
                    $judul,
                    'Dikirim ke email ' . $user->email . '. ' . $pesan,
                    'email'
                );
            }

        } catch (\Throwable $e) {

            Log::error('[Email] Gagal mengirim ke ' . $user->email . ': ' . $e->getMessage());
        }

        /*
        | 3. WhatsApp
        */
        $teksWa = $pesanWhatsApp
            ?? ("*" . $judul . "*\n\n" . $pesan .
                "\n\nInformasi lengkap: " . route('mahasiswa.status') .
                "\n\n_Diskominfo Kabupaten Grobogan_");

        // saat mode log, kirim() hanya mencatat pesan: jangan dianggap terkirim
        if ($this->whatsApp->kirim($user->no_hp, $teksWa) && $this->whatsApp->aktif()) {

            $hasil['whatsapp'] = true;

            $this->catat(
                $pendaftaran,
                $type,
                $judul,
                'Dikirim ke WhatsApp ' . $user->no_hp . '. ' . $pesan,
                'whatsapp'
            );
        }

        return $hasil;
    }

    /**
     * Kalimat ringkas hasil pengiriman untuk pesan flash admin.
     */
    public static function ringkasan(array $hasil): string
    {
        $berhasil = [];
        $gagal = [];
        $nonaktif = [];

        foreach (['email' => 'email', 'whatsapp' => 'WhatsApp'] as $key => $label) {
            if ($hasil[$key] ?? false) {
                $berhasil[] = $label;
            } elseif (in_array($key, $hasil['nonaktif'] ?? [], true)) {
                $nonaktif[] = $label;
            } else {
                $gagal[] = $label;
            }
        }

        $teks = 'Notifikasi website terkirim';

        if ($berhasil) {
            $teks .= ', juga ke ' . implode(' dan ', $berhasil);
        }

        $teks .= '.';

        if ($gagal) {
            $teks .= ' Gagal dikirim ke ' . implode(' dan ', $gagal) .
                ' (periksa email/nomor WhatsApp peserta dan pengaturan .env).';
        }

        if ($nonaktif) {
            $teks .= ' Pengiriman ' . implode(' dan ', $nonaktif) .
                ' belum diaktifkan di pengaturan .env, jadi pesan belum sampai ke peserta.';
        }

        return $teks;
    }

    private function catat(
        Pendaftaran $pendaftaran,
        string $type,
        string $judul,
        string $pesan,
        string $channel
    ): void {
        Notification::create([
            'user_id' => $pendaftaran->user_id,
            'type' => $type,
            'title' => $judul,
            'message' => $pesan,
            'related_id' => $pendaftaran->id,
            'related_type' => Pendaftaran::class,
            'channel' => $channel,
            'sent_at' => now(),
            // catatan email/WA langsung dianggap terbaca supaya
            // jumlah notifikasi belum dibaca tidak berlipat
            'read_at' => $channel === 'website' ? null : now(),
        ]);
    }
}
