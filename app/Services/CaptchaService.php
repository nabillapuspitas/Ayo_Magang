<?php

namespace App\Services;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| CAPTCHA HITUNGAN (contoh: 3 + 5 = ?)
|--------------------------------------------------------------------------
|
| Jawaban disimpan terenkripsi di formulir, sehingga tetap benar walaupun
| pengguna membuka beberapa tab. Setiap soal hanya berlaku untuk satu kali
| kirim dan kedaluwarsa setelah 30 menit.
|
*/

class CaptchaService
{
    private const MENIT_BERLAKU = 30;

    public static function aktif(): bool
    {
        return (bool) config('services.captcha.aktif', true);
    }

    /**
     * @return array{soal: string, token: string}
     */
    public function buat(): array
    {
        $a = random_int(1, 9);
        $b = random_int(1, 9);

        return [
            'soal' => $a . ' + ' . $b . ' =',
            'token' => Crypt::encryptString(json_encode([
                'id' => (string) Str::uuid(),
                'jawaban' => $a + $b,
                'sampai' => now()->addMinutes(self::MENIT_BERLAKU)->timestamp,
            ])),
        ];
    }

    /**
     * Mengembalikan pesan kesalahan, atau null jika jawabannya benar.
     */
    public function periksa(mixed $token, mixed $jawaban): ?string
    {
        if (! is_string($jawaban) || trim($jawaban) === '') {
            return 'Jawaban hitungan keamanan wajib diisi.';
        }

        $data = null;

        if (is_string($token)) {
            try {
                $data = json_decode(Crypt::decryptString($token), true);
            } catch (DecryptException) {
                // token rusak atau diubah: diperlakukan seperti soal kedaluwarsa
            }
        }

        // Cache::add gagal bila soal sudah pernah dipakai
        if (
            ! is_array($data)
            || ! isset($data['id'], $data['jawaban'], $data['sampai'])
            || $data['sampai'] < now()->timestamp
            || ! Cache::add('captcha:' . $data['id'], 1, now()->addMinutes(self::MENIT_BERLAKU + 1))
        ) {
            return 'Soal keamanan sudah tidak berlaku. Silakan jawab soal yang baru.';
        }

        return trim($jawaban) === (string) $data['jawaban']
            ? null
            : 'Jawaban hitungan keamanan salah. Silakan jawab soal yang baru.';
    }
}
