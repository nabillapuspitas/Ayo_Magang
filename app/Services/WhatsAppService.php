<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| PENGIRIMAN WHATSAPP (PERBAIKAN NO. 2, 3, 4)
|--------------------------------------------------------------------------
|
| Memakai layanan Fonnte (https://fonnte.com), layanan WhatsApp gateway
| yang umum dipakai di Indonesia. Atur di file .env:
|
|   WHATSAPP_DRIVER=fonnte
|   FONNTE_TOKEN=token-dari-dashboard-fonnte
|
| Jika WHATSAPP_DRIVER=log (bawaan), pesan tidak dikirim, hanya dicatat
| di storage/logs/laravel.log. Cocok untuk uji coba di XAMPP.
|
*/

class WhatsAppService
{
    public function aktif(): bool
    {
        return config('services.whatsapp.driver') === 'fonnte'
            && filled(config('services.whatsapp.fonnte_token'));
    }

    /**
     * Kirim pesan. Mengembalikan true jika berhasil dikirim
     * (atau dicatat ke log saat mode log).
     */
    public function kirim(?string $nomor, string $pesan): bool
    {
        $target = self::formatNomor($nomor);

        if (!$target) {
            return false;
        }

        if (config('services.whatsapp.driver') !== 'fonnte') {

            Log::info('[WhatsApp - mode log] Pesan ke ' . $target, [
                'pesan' => $pesan,
            ]);

            return true;
        }

        if (!$this->aktif()) {
            Log::warning('[WhatsApp] FONNTE_TOKEN belum diisi di .env');

            return false;
        }

        try {

            $response = Http::timeout(15)
                ->asForm()
                ->withHeaders([
                    'Authorization' => config('services.whatsapp.fonnte_token'),
                ])
                ->post('https://api.fonnte.com/send', [
                    'target' => $target,
                    'message' => $pesan,
                    'countryCode' => '62',
                ]);

            $berhasil = $response->successful()
                && $response->json('status') === true;

            if (!$berhasil) {
                Log::warning('[WhatsApp] Gagal mengirim ke ' . $target, [
                    'response' => $response->body(),
                ]);
            }

            return $berhasil;

        } catch (\Throwable $e) {

            Log::error('[WhatsApp] ' . $e->getMessage());

            return false;
        }
    }

    /**
     * 0812-3456-789 / +62 812 3456 789 / 812345 -> 62812345...
     */
    public static function formatNomor(?string $nomor): ?string
    {
        $angka = preg_replace('/\D+/', '', (string) $nomor);

        if ($angka === '' || strlen($angka) < 9) {
            return null;
        }

        if (str_starts_with($angka, '0')) {
            $angka = '62' . substr($angka, 1);
        } elseif (str_starts_with($angka, '8')) {
            $angka = '62' . $angka;
        }

        return $angka;
    }
}
