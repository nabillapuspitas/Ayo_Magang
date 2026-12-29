<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Pengaturan sistem yang bisa diubah Super Admin.
 * Pakai: Pengaturan::nilai('kontak_telepon')
 */
class Pengaturan extends Model
{
    protected $fillable = ['kunci', 'nilai'];

    public const BAWAAN = [
        'pendaftaran_dibuka' => '1',
        'metode_verifikasi' => 'email',
        'wa_admin_aktif' => '0',
        'wa_admin_nomor' => '',
        'pesan_pendaftaran_ditutup' => 'Pendaftaran magang sedang ditutup sementara. Silakan cek kembali nanti.',
        'kontak_alamat' => 'Jl. Mayjend Sutoyo Siswomiharjo No. 48, Jetis Timur, Purwodadi',
        'kontak_alamat_sub' => 'Kabupaten Grobogan, Jawa Tengah 58111',
        'kontak_telepon' => '(0292) 421059',
        'kontak_email' => 'diskominfo@grobogan.go.id',
        'jam_layanan_hari' => 'Senin – Jumat',
        'jam_layanan_jam' => 'Tutup pukul 15.30 WIB',
        'jam_layanan_catatan' => 'Sabtu, Minggu & Hari Libur Nasional Tutup',
    ];

    private const CACHE = 'pengaturan_sistem';

    /** Semua pengaturan (bawaan ditimpa nilai dari database). */
    public static function semua(): array
    {
        // digabung lagi dengan bawaan agar cache lama tetap aman setelah ada pengaturan baru
        return array_merge(self::BAWAAN, Cache::rememberForever(self::CACHE, function () {
            try {
                if (! Schema::hasTable('pengaturans')) {
                    return self::BAWAAN;
                }

                $db = static::query()->pluck('nilai', 'kunci')->all();
            } catch (Throwable) {
                $db = [];
            }

            return array_merge(self::BAWAAN, array_intersect_key($db, self::BAWAAN));
        }));
    }

    public static function nilai(string $kunci, ?string $cadangan = null): ?string
    {
        $semua = static::semua();

        return ($semua[$kunci] ?? '') !== '' ? $semua[$kunci] : ($cadangan ?? (self::BAWAAN[$kunci] ?? null));
    }

    public static function pendaftaranDibuka(): bool
    {
        return static::semua()['pendaftaran_dibuka'] === '1';
    }

    public static function simpan(array $data): void
    {
        foreach (array_intersect_key($data, self::BAWAAN) as $kunci => $nilai) {
            static::query()->updateOrCreate(['kunci' => $kunci], ['nilai' => (string) $nilai]);
        }

        Cache::forget(self::CACHE);
    }
}
