<?php

namespace App\Console\Commands;

use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\PendaftaranController;
use App\Models\Division;
use App\Models\Notification;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/*
|--------------------------------------------------------------------------
| UJI ALUR MAGANG LEWAT TERMINAL
|--------------------------------------------------------------------------
|
| Menjalankan alur lengkap tanpa membuka browser, memakai kode yang sama
| dengan website (controller, penempatan otomatis, email, WhatsApp):
|
|   1. Daftar akun peserta + kirim email verifikasi
|   2. Verifikasi email
|   3. Kirim pendaftaran (surat pengantar PDF contoh)
|   4. Penempatan divisi (otomatis / ditetapkan Sekretariat)
|   5. Admin menerima pendaftaran  -> konfirmasi email + WhatsApp
|   6. Admin mengirim surat balasan -> email + WhatsApp + website
|   7. Admin menandai magang selesai
|   8. Admin mengirim sertifikat    -> email + WhatsApp + website
|
| Contoh:
|   php artisan magang:uji-alur emailmu@gmail.com 081234567890
|   php artisan magang:uji-alur emailmu@gmail.com 081234567890 --jurusan="Ilmu Komunikasi"
|   php artisan magang:uji-alur emailmu@gmail.com 081234567890 --hapus
|
*/

class UjiAlurMagang extends Command
{
    protected $signature = 'magang:uji-alur
        {email : Email tujuan (email verifikasi, konfirmasi, surat balasan, sertifikat dikirim ke sini)}
        {wa : Nomor WhatsApp tujuan, mis. 081234567890}
        {--nama=Peserta Uji Coba : Nama peserta uji}
        {--jurusan=Teknik Informatika : Jurusan peserta (menentukan penempatan otomatis)}
        {--sampai=sertifikat : Berhenti di tahap: daftar, pendaftaran, diterima, surat-balasan, selesai, sertifikat}
        {--hapus : Hapus akun uji beserta datanya setelah selesai}';

    protected $description = 'Uji alur lengkap pendaftaran magang dari terminal (daftar akun sampai sertifikat)';

    private int $langkah = 0;

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));
        $wa = trim($this->argument('wa'));
        $tahapAkhir = $this->option('sampai');
        $urutan = ['daftar', 'pendaftaran', 'diterima', 'surat-balasan', 'selesai', 'sertifikat'];

        if (! in_array($tahapAkhir, $urutan, true)) {
            $this->error('Pilihan --sampai tidak dikenal. Gunakan: ' . implode(', ', $urutan));

            return self::FAILURE;
        }

        $admin = User::pengelola()->orderBy('id')->first();

        if (! $admin) {
            $this->error('Belum ada akun admin. Buat dulu lewat seeder atau halaman Akun Pengelola.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error("Email {$email} sudah terdaftar. Pakai email lain, atau hapus akunnya dulu di Akun Peserta.");

            return self::FAILURE;
        }

        $this->newLine();
        $this->line('  <fg=blue;options=bold>UJI ALUR PORTAL MAGANG DISKOMINFO GROBOGAN</>');
        $this->line('  Email: ' . config('mail.default') . ' · WhatsApp: ' . config('services.whatsapp.driver') . ' · Admin: ' . $admin->email);
        $this->newLine();

        $password = 'magang' . random_int(1000, 9999);
        $peserta = null;

        try {
            /* 1. DAFTAR AKUN ------------------------------------------------ */
            $peserta = User::create([
                'name' => $this->option('nama'),
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'mahasiswa',
                'jenis_peserta' => 'mahasiswa',
                'nim' => 'UJI' . now()->format('ymdHis'),
                'asal_instansi' => 'Universitas Uji Coba',
                'jenjang' => 'S1',
                'jurusan' => $this->option('jurusan'),
                'semester' => 6,
                'no_hp' => $wa,
                'alamat' => 'Alamat uji coba, Kabupaten Grobogan',
            ]);

            $this->jalankan('Daftar akun peserta & kirim email verifikasi', function () use ($peserta) {
                $peserta->sendEmailVerificationNotification();

                return "akun #{$peserta->id} dibuat, email verifikasi dikirim ke {$peserta->email}";
            });

            /* 2. VERIFIKASI EMAIL -------------------------------------------- */
            $this->jalankan('Verifikasi email', function () use ($peserta) {
                $peserta->markEmailAsVerified();

                return 'ditandai terverifikasi (sama seperti mengklik tautan di email)';
            });

            if ($tahapAkhir === 'daftar') {
                return $this->selesai($peserta, $password);
            }

            /* 3. KIRIM PENDAFTARAN ------------------------------------------- */
            $this->jalankan('Kirim pendaftaran + surat pengantar (PDF contoh)', function () use ($peserta) {
                $this->panggil($peserta, PendaftaranController::class, 'store', [
                    'nim' => $peserta->nim,
                    'semester' => $peserta->semester,
                    'no_hp' => $peserta->no_hp,
                    'tanggal_mulai' => now()->addWeek()->toDateString(),
                    'tanggal_selesai' => now()->addWeeks(9)->toDateString(),
                ], [
                    'surat_pengantar' => $this->pdfContoh('Surat Pengantar Magang (contoh uji coba)'),
                ]);

                $p = $peserta->pendaftarans()->latest('id')->firstOrFail();

                return "pendaftaran #{$p->id} terkirim, status: " . Pendaftaran::labelStatus($p->status);
            });

            $pendaftaran = $peserta->pendaftarans()->latest('id')->firstOrFail();

            /* 4. PENEMPATAN -------------------------------------------------- */
            $this->jalankan('Penempatan divisi', function () use ($admin, $pendaftaran) {
                if ($pendaftaran->division_id) {
                    return 'otomatis sesuai jurusan → ' . $pendaftaran->division->name;
                }

                $divisi = Division::where('is_active', true)->where('kuota_penuh', false)->orderBy('id')->first()
                    ?? Division::where('is_active', true)->orderBy('id')->firstOrFail();

                $this->panggil($admin, AdminPendaftaranController::class, 'tetapkanDivisi', ['division_id' => $divisi->id], [], $pendaftaran);

                return 'tidak ada divisi yang cocok/kuota penuh → ditetapkan Sekretariat: ' . $pendaftaran->fresh()->division?->name;
            });

            if ($tahapAkhir === 'pendaftaran') {
                return $this->selesai($peserta, $password);
            }

            /* 5. DITERIMA ---------------------------------------------------- */
            $this->jalankan('Admin menerima pendaftaran (konfirmasi email + WhatsApp)', function () use ($admin, $pendaftaran) {
                $this->panggil($admin, AdminPendaftaranController::class, 'updateStatus', [
                    'status' => 'diterima',
                    'catatan_admin' => 'Selamat! Silakan hadir di kantor Diskominfo Kabupaten Grobogan sesuai jadwal. (uji coba)',
                ], [], $pendaftaran);

                return 'status: ' . Pendaftaran::labelStatus($pendaftaran->fresh()->status)
                    . ($pendaftaran->fresh()->konfirmasi_terkirim_at ? ', konfirmasi terkirim' : '');
            });

            if ($tahapAkhir === 'diterima') {
                return $this->selesai($peserta, $password);
            }

            /* 6. SURAT BALASAN ----------------------------------------------- */
            $this->jalankan('Admin mengirim surat balasan (email + WhatsApp + website)', function () use ($admin, $pendaftaran) {
                $this->panggil($admin, AdminPendaftaranController::class, 'kirimSuratBalasan', [], [
                    'surat_balasan' => $this->pdfContoh('Surat Balasan Magang (contoh uji coba)'),
                ], $pendaftaran);

                return $pendaftaran->fresh()->punyaSuratBalasan() ? 'surat balasan tersimpan & terkirim' : 'surat balasan belum tersimpan';
            });

            if ($tahapAkhir === 'surat-balasan') {
                return $this->selesai($peserta, $password);
            }

            /* 7. SELESAI ----------------------------------------------------- */
            $this->jalankan('Admin menandai magang selesai', function () use ($admin, $pendaftaran) {
                $this->panggil($admin, AdminPendaftaranController::class, 'updateStatus', [
                    'status' => 'selesai',
                    'catatan_admin' => 'Terima kasih telah menyelesaikan magang. (uji coba)',
                ], [], $pendaftaran);

                return 'status: ' . Pendaftaran::labelStatus($pendaftaran->fresh()->status);
            });

            if ($tahapAkhir === 'selesai') {
                return $this->selesai($peserta, $password);
            }

            /* 8. SERTIFIKAT -------------------------------------------------- */
            $this->jalankan('Admin mengirim sertifikat (email + WhatsApp + website)', function () use ($admin, $pendaftaran) {
                $this->panggil($admin, AdminPendaftaranController::class, 'kirimSertifikat', [], [
                    'sertifikat' => $this->pdfContoh('Sertifikat Magang (contoh uji coba)'),
                ], $pendaftaran);

                return $pendaftaran->fresh()->punyaSertifikat() ? 'sertifikat tersimpan & terkirim' : 'sertifikat belum tersimpan';
            });

            return $this->selesai($peserta, $password);
        } catch (\Throwable $e) {
            $this->newLine();
            $this->error('  Berhenti: ' . $e->getMessage());

            if ($peserta && $this->option('hapus')) {
                $this->hapus($peserta);
            }

            return self::FAILURE;
        }
    }

    /**
     * Jalankan satu langkah dan tampilkan hasilnya.
     */
    private function jalankan(string $judul, callable $aksi): void
    {
        $this->langkah++;
        $this->output->write(sprintf('  <fg=gray>%d.</> %s … ', $this->langkah, $judul));

        $hasil = $aksi();

        $this->line('<fg=green>✔</>');
        $this->line('     <fg=gray>' . $hasil . '</>');
    }

    /**
     * Panggil method controller seolah-olah dari website.
     */
    private function panggil(User $sebagai, string $controller, string $method, array $data, array $file = [], ?Pendaftaran $pendaftaran = null): void
    {
        $request = Request::create('/uji-alur', 'POST', $data, [], $file);
        $request->setUserResolver(fn () => $sebagai);
        $request->setLaravelSession(app('session')->driver('array'));

        app()->instance('request', $request);
        Auth::setUser($sebagai);

        try {
            $response = $pendaftaran
                ? app($controller)->{$method}($request, $pendaftaran->fresh())
                : app($controller)->{$method}($request);
        } catch (ValidationException $e) {
            throw new \RuntimeException(collect($e->errors())->flatten()->implode(' '));
        }

        $pesanGagal = method_exists($response, 'getSession') && $response->getSession()
            ? $response->getSession()->get('error')
            : null;

        if ($pesanGagal) {
            throw new \RuntimeException($pesanGagal);
        }
    }

    /**
     * Buat file PDF contoh untuk diunggah.
     */
    private function pdfContoh(string $judul): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'uji') . '.pdf';

        if (class_exists(\Dompdf\Dompdf::class)) {
            $pdf = new \Dompdf\Dompdf();
            $pdf->loadHtml('<h2 style="font-family:sans-serif">' . e($judul) . '</h2><p style="font-family:sans-serif">Dibuat otomatis oleh perintah <b>php artisan magang:uji-alur</b> pada ' . now()->format('d-m-Y H:i') . '.</p>');
            $pdf->render();
            file_put_contents($path, $pdf->output());
        } else {
            file_put_contents($path, "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 595 842]>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF");
        }

        return new UploadedFile($path, \Illuminate\Support\Str::slug($judul) . '.pdf', 'application/pdf', null, true);
    }

    private function selesai(User $peserta, string $password): int
    {
        $peserta->refresh();
        $pendaftaran = $peserta->pendaftarans()->with('statusHistories')->latest('id')->first();

        $this->newLine();
        $this->line('  <fg=blue;options=bold>RINGKASAN</>');

        $kanal = Notification::where('user_id', $peserta->id)
            ->selectRaw('channel, count(*) as jumlah')
            ->groupBy('channel')
            ->pluck('jumlah', 'channel');

        $this->table(['Saluran', 'Jumlah pemberitahuan'], collect(['website', 'email', 'whatsapp'])
            ->map(fn ($c) => [ucfirst($c), $kanal[$c] ?? 0])->all());

        if ($pendaftaran) {
            $this->line('  Riwayat status:');
            foreach ($pendaftaran->statusHistories()->reorder('id')->get() as $r) {
                $this->line('   · ' . $r->created_at?->format('H:i:s') . '  '
                    . ($r->status_lama ? Pendaftaran::labelStatus($r->status_lama) . ' → ' : '')
                    . Pendaftaran::labelStatus($r->status_baru)
                    . ($r->keterangan ? '  <fg=gray>(' . $r->keterangan . ')</>' : ''));
            }
        }

        $this->newLine();
        $this->line('  Cek juga: inbox ' . $peserta->email . ' dan WhatsApp ' . $peserta->no_hp
            . (config('services.whatsapp.driver') === 'log' ? ' (mode log → lihat storage/logs/laravel.log)' : ''));

        if ($this->option('hapus')) {
            $this->hapus($peserta);
        } else {
            $this->line('  Akun uji tetap tersimpan, bisa dilihat di browser:');
            $this->line("    login peserta : <options=bold>{$peserta->email}</> / <options=bold>{$password}</>");
            $this->line('    hapus nanti   : Akun Peserta di panel admin, atau jalankan ulang dengan --hapus');
        }

        $this->newLine();

        return self::SUCCESS;
    }

    private function hapus(User $peserta): void
    {
        $peserta->load('pendaftarans');

        foreach ($peserta->pendaftarans as $p) {
            if ($p->surat_pengantar) {
                Storage::disk('local')->delete($p->surat_pengantar);
                Storage::disk('public')->delete($p->surat_pengantar);
            }
            foreach (['surat_balasan', 'sertifikat'] as $kolom) {
                if ($p->{$kolom}) {
                    Storage::disk('local')->delete($p->{$kolom});
                }
            }
        }

        Notification::where('user_id', $peserta->id)->delete();
        $peserta->delete();

        $this->line('  <fg=yellow>Akun uji beserta datanya sudah dihapus.</>');
    }
}
