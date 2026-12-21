# Panduan Serah Terima & Pemasangan di Server

Portal Magang Diskominfo Kabupaten Grobogan (Laravel 13, PHP 8.3 – 8.5, MySQL).

## 1. Kebutuhan server

- PHP 8.3 atau lebih baru (sudah diuji sampai PHP 8.5), dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `curl`, `gd`, `zip`, `xml`, `fileinfo`.
- Composer 2.
- MySQL 8 / MariaDB 10.6 ke atas.
- Web server (Apache / Nginx) dengan *document root* ke folder `public/`.
- `cacert.pem` terpasang di `php.ini` (`curl.cainfo` dan `openssl.cafile`) agar email & WhatsApp bisa terkirim.

## 2. Langkah pemasangan

```bash
git clone https://github.com/nabillapuspitas/Ayo_Magang.git
cd Ayo_Magang
composer install --no-dev --optimize-autoloader

cp .env.production.example .env      # lalu isi nilai <...>
php artisan key:generate

php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force   # catat password sementara yang tampil
php artisan db:seed --class=DivisionSeeder --force

php artisan storage:link
php artisan optimize
```

Pastikan folder `storage/` dan `bootstrap/cache/` dapat ditulis oleh web server.

## 3. Wajib setelah pemasangan

1. Login dengan akun Super Admin, buka **Akun Saya** (klik nama di kiri bawah), lalu ganti password sementara.
2. Buka **Pengaturan Sistem**, periksa kontak kantor, jam layanan, dan status pendaftaran.
3. Buka **Kelola Akun**, lalu tambahkan akun staf (level Admin). Hapus akun uji coba bila ada.
4. Coba kirim satu pendaftaran percobaan untuk memastikan email & WhatsApp terkirim, lalu hapus akunnya.

Lupa password Super Admin? Jalankan di server:

```bash
php artisan magang:ganti-password admin@diskominfo.grobogan.go.id
```

## 4. Pengaturan `.env` produksi yang penting

| Kunci | Nilai | Alasan |
|---|---|---|
| `APP_ENV` | `production` | Mode produksi |
| `APP_DEBUG` | `false` | Pesan error teknis tidak tampil ke pengunjung |
| `APP_URL` | alamat domain asli (https) | Tautan di email & WhatsApp benar |
| `SESSION_SECURE_COOKIE` | `true` | Cookie login hanya lewat HTTPS |
| `MAIL_*` | akun email dinas / App Password Gmail | Pengiriman email |
| `WHATSAPP_DRIVER`, `FONNTE_TOKEN` | `fonnte` + token | Notifikasi WhatsApp |

File `.env` berisi rahasia (password database, App Password email, token WhatsApp): jangan dibagikan dan jangan di-commit ke GitHub.

## 5. Metode verifikasi akun peserta

Super Admin memilih **satu** metode di **Pengaturan Sistem → Verifikasi Akun Peserta**. Metode lain menjadi cadangan bila satu layanan bermasalah.

| Metode | Kebutuhan | Catatan |
|---|---|---|
| Email | `MAIL_*` di `.env`, port SMTP (587/465) terbuka di server | Bawaan |
| WhatsApp (kode OTP) | `WHATSAPP_DRIVER=fonnte` dan `FONNTE_TOKEN` | Lewat HTTPS (port 443), kode 6 angka berlaku 10 menit |
| Telegram bot | `TELEGRAM_BOT_TOKEN` dan `TELEGRAM_BOT_USERNAME`, website sudah HTTPS | Setelah memilih Telegram, klik **Hubungkan Webhook Telegram** sekali |
| Manual | Tidak ada | Super Admin menekan **Aktifkan** di Kelola Akun |

Membuat bot Telegram: buka @BotFather di Telegram, kirim `/newbot`, beri nama dan username bot (berakhiran `bot`), lalu salin token ke `.env`.

## 6. Level pengguna

| Hak akses | Peserta | Admin | Super Admin |
|---|:-:|:-:|:-:|
| Registrasi, kirim pendaftaran, lihat status | ✓ | | |
| Unduh surat balasan & sertifikat | ✓ | | |
| Verifikasi pendaftaran, tetapkan divisi | | ✓ | ✓ |
| Kelola divisi, alumni, notifikasi, laporan | | ✓ | ✓ |
| Ganti password sendiri (Akun Saya) | lewat Lupa Password | ✓ | ✓ |
| Kelola akun (tambah, hapus, ubah level, reset password) | | | ✓ |
| Pengaturan sistem (buka/tutup pendaftaran, kontak, metode verifikasi) | | | ✓ |
| Riwayat aktivitas pengelola | | | ✓ |

## 7. Pembaruan aplikasi

```bash
php artisan down
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear && php artisan optimize
php artisan up
```
