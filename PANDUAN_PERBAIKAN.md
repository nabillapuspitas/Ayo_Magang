# Panduan Memasang Perbaikan Website Magang Diskominfo

Isi paket ini adalah file yang **diubah** dan file **baru** untuk perbaikan nomor 2 sampai 10 sesuai dokumen *Rancangan Perbaikan Website Magang Diskominfo*. Struktur foldernya sama dengan folder project `ayomagang`.

## Langkah pemasangan (XAMPP, Windows)

1. **Backup dulu.** Ekspor database lewat phpMyAdmin dan salin folder `C:\xampp\htdocs\ayomagang`. Kalau project sudah di GitHub, pastikan tidak ada perubahan yang belum di-commit.
2. **Salin isi paket** ke `C:\xampp\htdocs\ayomagang`, lalu pilih *Replace* jika diminta menimpa file.
   Abaikan file `PANDUAN_PERBAIKAN.md`, file ini tidak perlu disalin.
3. **Pasang paket ekspor PDF/Excel** (sekali saja). Buka terminal di folder project, lalu jalankan:
   ```bash
   composer require dompdf/dompdf phpoffice/phpspreadsheet
   ```
   Kalau ada error ekstensi `zip` atau `gd`, buka `C:\xampp\php\php.ini`, hapus tanda `;` di depan `extension=zip` dan `extension=gd`, lalu restart Apache.
4. **Jalankan migration**:
   ```bash
   php artisan migrate
   ```
   Migration hanya menambah kolom dan tabel baru, jadi data lama tidak dihapus.
   Kalau muncul peringatan `Index unik NIM/NISN tidak dipasang karena ada data ganda`, berarti ada beberapa akun dengan NIM/NISN yang sama. Hapus akun ganda lewat menu **Kelola Akun**, lalu jalankan perintah yang tertulis di komentar file migration `2026_12_14_000005_...`.
5. **Tambahkan pengaturan ini ke `.env`**:
   ```env
   # WhatsApp: "log" = hanya dicatat di storage/logs/laravel.log (uji coba)
   #           "fonnte" = benar-benar dikirim lewat https://fonnte.com
   WHATSAPP_DRIVER=log
   FONNTE_TOKEN=
   ```
   Pastikan pengaturan `MAIL_...` di `.env` sudah benar (misalnya SMTP Gmail dengan App Password). Email konfirmasi, surat balasan, sertifikat, dan lupa password dikirim lewat pengaturan ini.
6. **Bersihkan cache**:
   ```bash
   php artisan optimize:clear
   ```
7. **Isi data divisi.** Buka **Admin → Kelola Divisi → Edit**, lalu isi kolom **Jurusan Terkait** untuk setiap divisi (contoh: `Informatika, Sistem Informasi, Teknik Komputer`).
   Divisi yang kolom ini kosong tidak akan menerima penempatan otomatis.

## Daftar perbaikan

| No | Perbaikan | Tempat di website |
|----|-----------|-------------------|
| 2 | Konfirmasi penerimaan ke email dan WhatsApp | Terkirim otomatis saat admin memilih **Diterima**. Ada tombol *Kirim Ulang* di detail pendaftaran |
| 3 | Surat balasan (PDF) | Admin: detail pendaftaran (status Diterima/Selesai). Peserta: halaman Status dan Dashboard |
| 4 | Sertifikat (PDF) | Admin: detail pendaftaran (status Selesai). Peserta: halaman Status dan Dashboard |
| 5 | Status kuota divisi | Admin: tombol *Tandai Kuota Penuh/Tersedia* di Kelola Divisi. Tampil di beranda dan halaman divisi |
| 6 | Penempatan otomatis sesuai jurusan | Sistem mencari divisi yang cocok dan belum penuh. Kalau tidak ada, admin menetapkan divisi di detail pendaftaran |
| 7 | Header tetap terlihat saat digulir | Halaman beranda |
| 8 | Lupa password | Link di halaman login. Tautan reset berlaku 60 menit |
| 9 | Ekspor laporan PDF/Excel | Admin → Laporan: pilih filter, klik *Tampilkan*, lalu *Ekspor PDF/Excel* |
| 10 | Kelola akun | Menu baru **Admin → Kelola Akun** |

Tambahan:
- **Riwayat status**: setiap perubahan status dicatat (tabel `pendaftaran_status_histories`) dan tampil di detail pendaftaran admin.
- **Notifikasi** peserta diberi tanda saluran: Website, Email, atau WhatsApp.
- **Registrasi**: NIM/NISN tidak boleh dipakai dua akun, dan nomor WhatsApp wajib diisi.
- **Daftar pendaftaran admin**: ada pencarian, filter, dan kolom *Ditempatkan Oleh*.
- **Alumni**: divisi diambil otomatis dari data pendaftaran. Isian divisi manual hanya dipakai untuk alumni lama.
- **Bug lama yang diperbaiki**: route `admin.pendaftaran.kembalikan` sebelumnya mengarah ke method yang tidak ada.

## Catatan

- File surat balasan dan sertifikat disimpan di `storage/app/private` (bukan folder publik), jadi hanya peserta pemiliknya dan admin yang bisa mengunduh.
- Perbaikan no. 1 (server sering bermasalah) bukan perubahan kode, jadi tidak ada di paket ini.
- Untuk menjalankan pengujian otomatis: `php artisan test --filter=PerbaikanWebsiteTest`.
