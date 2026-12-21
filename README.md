# Portal Magang Diskominfo Kabupaten Grobogan

Website pendaftaran dan pengelolaan peserta magang Dinas Komunikasi dan Informatika (Diskominfo) Kabupaten Grobogan. Website ini dikembangkan sebagai bagian dari penelitian skripsi di Program Studi Informatika, Universitas Muhammadiyah Surakarta.

## Fitur utama

**Peserta (mahasiswa dan siswa SMK)**
- Registrasi akun dengan verifikasi email, dan fitur lupa password
- Melihat informasi divisi beserta status kuotanya
- Mengajukan pendaftaran magang dan mengunggah surat pengantar (PDF); divisi ditentukan otomatis sesuai jurusan
- Memantau status pendaftaran dan menerima notifikasi di website, email, dan WhatsApp
- Mengunduh surat balasan dan sertifikat magang

**Admin**
- Memverifikasi pendaftaran dan menetapkan penempatan divisi (Sekretariat)
- Mengelola data divisi, kuota, dan alumni
- Mengirim konfirmasi penerimaan, surat balasan, dan sertifikat
- Melihat laporan dan mengekspornya ke PDF atau Excel

**Super Admin**
- Semua hak Admin
- Mengelola akun: tambah, hapus, ubah level, dan atur ulang password
- Pengaturan sistem: buka/tutup pendaftaran, kontak kantor, jam layanan
- Melihat riwayat aktivitas pengelola

## Teknologi

- Laravel 13, PHP 8.3 ke atas (diuji sampai PHP 8.5)
- MySQL / MariaDB
- Email melalui SMTP, WhatsApp melalui Fonnte
- Dompdf dan PhpSpreadsheet untuk ekspor laporan

## Pemasangan

Langkah pemasangan di server, pengaturan `.env` untuk produksi, dan cara pembaruan ada di [PANDUAN-DEPLOY.md](PANDUAN-DEPLOY.md).

Ringkasnya untuk pengembangan lokal:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

File `.env` berisi data rahasia (password database, email, dan token WhatsApp) dan tidak disimpan di repositori ini.

## Pengujian

```bash
php artisan test
```
