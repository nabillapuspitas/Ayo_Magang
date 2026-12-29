<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/*
|--------------------------------------------------------------------------
| VERIFIKASI AKUN PESERTA
|--------------------------------------------------------------------------
|
| Super Admin memilih SATU metode yang aktif di Pengaturan Sistem:
| - email    : link verifikasi lewat email (SMTP)
| - whatsapp : kode OTP 6 digit lewat WhatsApp (Fonnte)
| - telegram : peserta menekan Start pada bot Telegram
| - manual   : akun diaktifkan Admin atau Super Admin dari menu Akun Peserta
|
| Metode lain menjadi cadangan bila salah satu bermasalah
| (mis. port SMTP server ditutup).
|
| Semua metode mengisi kolom users.email_verified_at sebagai tanda
| "akun terverifikasi", sehingga middleware `verified` tetap dipakai.
|
*/

class VerifikasiAkunService
{
    public const METODE = [
        'email' => 'Email',
        'whatsapp' => 'WhatsApp (kode OTP)',
        'telegram' => 'Telegram bot',
        'manual' => 'Manual oleh Super Admin',
    ];

    public const OTP_MENIT = 10;
    public const OTP_MAKS_PERCOBAAN = 5;
    public const TELEGRAM_MENIT = 60;

    public function __construct(private WhatsAppService $whatsApp)
    {
    }

    public static function metode(): string
    {
        $m = Pengaturan::nilai('metode_verifikasi', 'email');

        return array_key_exists($m, self::METODE) ? $m : 'email';
    }

    /* ---------------------------------------------------------------
     | Kesiapan setiap metode (untuk halaman Pengaturan Sistem)
     * --------------------------------------------------------------- */
    public static function status(): array
    {
        $mailer = config('mail.default');
        $smtpSiap = $mailer === 'smtp'
            ? filled(config('mail.mailers.smtp.host')) && filled(config('mail.mailers.smtp.username'))
            : ! in_array($mailer, ['log', 'array'], true);

        $waDriver = config('services.whatsapp.driver');
        $waSiap = $waDriver === 'fonnte' && filled(config('services.whatsapp.fonnte_token'));

        return [
            'email' => [
                'siap' => $smtpSiap,
                'catatan' => $smtpSiap
                    ? 'Pengaturan email (MAIL_*) sudah terisi. Pastikan port SMTP ' . (config('mail.mailers.smtp.port') ?: '587') . ' terbuka di server.'
                    : 'Pengaturan MAIL_* di .env belum lengkap, email hanya dicatat ke log.',
            ],
            'whatsapp' => [
                'siap' => $waSiap,
                'catatan' => $waSiap
                    ? 'Fonnte aktif. Kode dikirim ke nomor WhatsApp yang diisi saat registrasi.'
                    : ($waDriver === 'log'
                        ? 'Mode uji coba: kode hanya dicatat di storage/logs/laravel.log. Isi WHATSAPP_DRIVER=fonnte dan FONNTE_TOKEN di .env.'
                        : 'FONNTE_TOKEN di .env belum diisi.'),
            ],
            'telegram' => [
                'siap' => self::telegramSiap(),
                'catatan' => self::telegramSiap()
                    ? 'Bot @' . ltrim((string) config('services.telegram.username'), '@') . ' siap. Hubungkan webhook sekali setelah website online (HTTPS).'
                    : 'Isi TELEGRAM_BOT_TOKEN dan TELEGRAM_BOT_USERNAME di .env (token didapat dari @BotFather).',
            ],
            'manual' => [
                'siap' => true,
                'catatan' => 'Tidak memerlukan layanan luar. Admin atau Super Admin mengaktifkan akun dari menu Akun Peserta.',
            ],
        ];
    }

    public static function telegramSiap(): bool
    {
        return filled(config('services.telegram.token')) && filled(config('services.telegram.username'));
    }

    /* ---------------------------------------------------------------
     | Dipanggil saat registrasi & tombol "kirim ulang"
     * --------------------------------------------------------------- */
    public function kirim(User $user): array
    {
        return match (self::metode()) {
            'whatsapp' => $this->kirimOtp($user),
            'telegram' => ['ok' => true, 'pesan' => 'Buka bot Telegram lalu tekan Start untuk memverifikasi akun.'],
            'manual' => $this->beritahuPengelola($user),
            default => $this->kirimEmail($user),
        };
    }

    private function kirimEmail(User $user): array
    {
        $user->notify(new \Illuminate\Auth\Notifications\VerifyEmail());

        return ['ok' => true, 'pesan' => 'Link verifikasi telah dikirim ke email Anda.'];
    }

    /* ----------------------------- WhatsApp ------------------------ */
    private static function kunciOtp(User $user): string
    {
        return 'verifikasi_otp_' . $user->id;
    }

    public function kirimOtp(User $user): array
    {
        if (! WhatsAppService::formatNomor($user->no_hp)) {
            return ['ok' => false, 'pesan' => 'Nomor WhatsApp pada akun tidak valid. Hubungi admin Diskominfo untuk aktivasi akun.'];
        }

        $kode = (string) random_int(100000, 999999);

        Cache::put(self::kunciOtp($user), [
            'hash' => Hash::make($kode),
            'percobaan' => 0,
        ], now()->addMinutes(self::OTP_MENIT));

        $terkirim = $this->whatsApp->kirim(
            $user->no_hp,
            "Kode verifikasi akun Portal Magang Diskominfo Grobogan: *{$kode}*\n\n"
            . 'Kode berlaku ' . self::OTP_MENIT . " menit. Jangan berikan kode ini kepada siapa pun."
        );

        return $terkirim
            ? ['ok' => true, 'pesan' => 'Kode verifikasi telah dikirim ke WhatsApp ' . self::samarkan($user->no_hp) . '.']
            : ['ok' => false, 'pesan' => 'Kode verifikasi gagal dikirim ke WhatsApp. Coba kirim ulang beberapa saat lagi atau hubungi admin.'];
    }

    public function cekOtp(User $user, string $kode): array
    {
        $data = Cache::get(self::kunciOtp($user));

        if (! $data) {
            return ['ok' => false, 'pesan' => 'Kode sudah kedaluwarsa. Silakan kirim ulang kode verifikasi.'];
        }

        if ($data['percobaan'] >= self::OTP_MAKS_PERCOBAAN) {
            Cache::forget(self::kunciOtp($user));

            return ['ok' => false, 'pesan' => 'Terlalu banyak percobaan salah. Silakan kirim ulang kode verifikasi.'];
        }

        if (! Hash::check($kode, $data['hash'])) {
            $data['percobaan']++;
            Cache::put(self::kunciOtp($user), $data, now()->addMinutes(self::OTP_MENIT));
            $sisa = self::OTP_MAKS_PERCOBAAN - $data['percobaan'];

            return ['ok' => false, 'pesan' => 'Kode verifikasi salah.' . ($sisa > 0 ? " Sisa percobaan: {$sisa}." : '')];
        }

        Cache::forget(self::kunciOtp($user));
        $user->markEmailAsVerified();

        return ['ok' => true, 'pesan' => 'Akun berhasil diverifikasi. Selamat datang di Portal Magang!'];
    }

    public static function samarkan(?string $nomor): string
    {
        $n = preg_replace('/\D/', '', (string) $nomor);

        return strlen($n) > 6 ? substr($n, 0, 4) . str_repeat('•', strlen($n) - 7) . substr($n, -3) : $n;
    }

    /* ----------------------------- Telegram ------------------------ */
    public static function tautanTelegram(User $user): ?string
    {
        if (! self::telegramSiap()) {
            return null;
        }

        $kunci = 'verifikasi_tg_user_' . $user->id;
        $token = Cache::get($kunci);

        if (! $token) {
            $token = Str::random(32);
            Cache::put($kunci, $token, now()->addMinutes(self::TELEGRAM_MENIT));
            Cache::put('verifikasi_tg_token_' . $token, $user->id, now()->addMinutes(self::TELEGRAM_MENIT));
        }

        return 'https://t.me/' . ltrim((string) config('services.telegram.username'), '@') . '?start=' . $token;
    }

    public static function rahasiaWebhook(): string
    {
        return substr(hash('sha256', 'webhook|' . config('services.telegram.token') . '|' . config('app.key')), 0, 40);
    }

    /** Memproses pesan "/start TOKEN" dari Telegram. */
    public function prosesTelegram(array $update): void
    {
        $teks = (string) data_get($update, 'message.text', '');
        $chatId = data_get($update, 'message.chat.id');

        if (! $chatId || ! str_starts_with($teks, '/start')) {
            return;
        }

        $token = trim(substr($teks, 6));
        $userId = $token !== '' ? Cache::pull('verifikasi_tg_token_' . $token) : null;
        $user = $userId ? User::find($userId) : null;

        if (! $user) {
            $this->balasTelegram($chatId, 'Tautan verifikasi tidak valid atau sudah kedaluwarsa. Buka kembali halaman verifikasi di website lalu tekan tombol Telegram.');

            return;
        }

        Cache::forget('verifikasi_tg_user_' . $user->id);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        $this->balasTelegram($chatId, "Halo {$user->name}, akun Portal Magang Diskominfo Grobogan Anda berhasil diverifikasi. Silakan kembali ke website untuk melanjutkan pendaftaran.");
    }

    private function balasTelegram($chatId, string $teks): void
    {
        try {
            Http::timeout(10)->post('https://api.telegram.org/bot' . config('services.telegram.token') . '/sendMessage', [
                'chat_id' => $chatId,
                'text' => $teks,
            ]);
        } catch (Throwable $e) {
            Log::warning('[Telegram] gagal membalas: ' . $e->getMessage());
        }
    }

    public function hubungkanWebhook(): array
    {
        if (! self::telegramSiap()) {
            return ['ok' => false, 'pesan' => 'TELEGRAM_BOT_TOKEN dan TELEGRAM_BOT_USERNAME belum diisi di .env.'];
        }

        $url = route('telegram.webhook', self::rahasiaWebhook());

        if (! str_starts_with($url, 'https://')) {
            return ['ok' => false, 'pesan' => 'Telegram hanya menerima alamat HTTPS. Pastikan APP_URL di .env memakai https:// (website sudah online).'];
        }

        try {
            $res = Http::timeout(15)->post('https://api.telegram.org/bot' . config('services.telegram.token') . '/setWebhook', [
                'url' => $url,
                'allowed_updates' => ['message'],
            ]);

            return $res->json('ok')
                ? ['ok' => true, 'pesan' => 'Webhook Telegram berhasil dihubungkan.']
                : ['ok' => false, 'pesan' => 'Telegram menolak webhook: ' . ($res->json('description') ?? 'tidak diketahui')];
        } catch (Throwable $e) {
            return ['ok' => false, 'pesan' => 'Gagal menghubungi Telegram: ' . $e->getMessage()];
        }
    }

    /* ----------------------------- Manual -------------------------- */
    private function beritahuPengelola(User $user): array
    {
        foreach (User::where('role', User::ROLE_SUPERADMIN)->get() as $super) {
            Notification::create([
                'user_id' => $super->id,
                'type' => 'akun_menunggu_aktivasi',
                'title' => 'Akun Peserta Menunggu Aktivasi',
                'message' => $user->name . ' (' . $user->email . ') membuat akun baru dan menunggu aktivasi. Aktifkan melalui menu Akun Peserta.',
            ]);
        }

        return ['ok' => true, 'pesan' => 'Akun Anda menunggu aktivasi oleh admin Diskominfo.'];
    }
}
