<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Notification;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Notifications\ResetPasswordIndonesia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| UJI PERBAIKAN WEBSITE MAGANG
|--------------------------------------------------------------------------
|
| Jalankan: php artisan test --filter=PerbaikanWebsiteTest
|
*/

class PerbaikanWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');
        Mail::fake();

        // anggap WhatsApp (Fonnte) aktif, tetapi tidak benar-benar mengirim
        config(['services.whatsapp.driver' => 'fonnte', 'services.whatsapp.fonnte_token' => 'token-tes']);
        \Illuminate\Support\Facades\Http::fake(['api.fonnte.com/*' => \Illuminate\Support\Facades\Http::response(['status' => true])]);
    }

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin Kominfo',
        ]);
    }

    private function superAdmin(): User
    {
        return User::factory()->create([
            'role' => 'superadmin',
            'name' => 'Super Admin Kominfo',
        ]);
    }

    private function peserta(array $atribut = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'mahasiswa',
            'jenis_peserta' => 'mahasiswa',
            'nim' => (string) fake()->unique()->numerify('L200######'),
            'asal_instansi' => 'Universitas Muhammadiyah Surakarta',
            'jenjang' => 'S1',
            'jurusan' => 'S1 Informatika',
            'semester' => 7,
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Melati No. 5, Purwodadi, Grobogan',
        ], $atribut));
    }

    private function divisi(array $atribut = []): Division
    {
        static $n = 0;
        $n++;

        return Division::create(array_merge([
            'name' => 'Divisi ' . $n,
            'slug' => 'divisi-' . $n,
            'is_active' => true,
            'kuota_penuh' => false,
            'jurusan_terkait' => [],
        ], $atribut));
    }

    private function kirimPendaftaran(User $peserta)
    {
        return $this->actingAs($peserta)->post(route('mahasiswa.pendaftaran.store'), [
            'nim' => $peserta->nim,
            'semester' => 7,
            'no_hp' => $peserta->no_hp,
            'tanggal_mulai' => now()->addWeek()->toDateString(),
            'tanggal_selesai' => now()->addWeeks(9)->toDateString(),
            'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
        ]);
    }

    /* ---------------------------------------------------------------
     | No. 6 — penempatan otomatis sesuai jurusan
     * --------------------------------------------------------------- */

    public function test_peserta_ditempatkan_otomatis_sesuai_jurusan(): void
    {
        $this->divisi(['name' => 'Sekretariat', 'jurusan_terkait' => ['Administrasi']]);
        $aptika = $this->divisi(['name' => 'Aplikasi Informatika', 'jurusan_terkait' => ['Informatika', 'Sistem Informasi']]);

        $peserta = $this->peserta();

        $this->kirimPendaftaran($peserta)->assertRedirect(route('mahasiswa.status'));

        $pendaftaran = Pendaftaran::first();

        $this->assertSame($aptika->id, $pendaftaran->division_id);
        $this->assertSame('sistem', $pendaftaran->ditempatkan_oleh);
        $this->assertSame(1, $pendaftaran->statusHistories()->count());
    }

    public function test_kuota_penuh_diserahkan_ke_sekretariat(): void
    {
        $this->divisi(['name' => 'Aplikasi Informatika', 'jurusan_terkait' => ['Informatika'], 'kuota_penuh' => true]);

        $this->kirimPendaftaran($this->peserta())->assertRedirect(route('mahasiswa.status'));

        $pendaftaran = Pendaftaran::first();

        $this->assertNull($pendaftaran->division_id);
        $this->assertNull($pendaftaran->ditempatkan_oleh);
    }

    public function test_pendaftaran_tetap_bisa_tanpa_divisi_sekretariat(): void
    {
        // dulu gagal bila divisi "Kesekretariatan" tidak ada
        $this->kirimPendaftaran($this->peserta())->assertSessionHasNoErrors();

        $this->assertSame(1, Pendaftaran::count());
    }

    public function test_admin_menetapkan_divisi_dan_status_diterima_mengirim_konfirmasi(): void
    {
        $admin = $this->admin();
        $divisi = $this->divisi(['name' => 'Persandian']);
        $peserta = $this->peserta(['jurusan' => 'Akuntansi']);

        $this->kirimPendaftaran($peserta);
        $pendaftaran = Pendaftaran::first();
        $this->assertNull($pendaftaran->division_id);

        // tidak bisa diterima sebelum divisi ditetapkan
        $this->actingAs($admin)
            ->put(route('admin.pendaftaran.status', $pendaftaran), [
                'status' => 'diterima',
                'catatan_admin' => 'Selamat',
            ])
            ->assertSessionHasErrors('status');

        $this->actingAs($admin)
            ->put(route('admin.pendaftaran.divisi', $pendaftaran), ['division_id' => $divisi->id])
            ->assertSessionHas('success');

        $pendaftaran->refresh();
        $this->assertSame('sekretariat', $pendaftaran->ditempatkan_oleh);

        $this->actingAs($admin)
            ->put(route('admin.pendaftaran.status', $pendaftaran), [
                'status' => 'diterima',
                'catatan_admin' => 'Hadir hari Senin pukul 08.00',
            ])
            ->assertSessionHas('success');

        $pendaftaran->refresh();

        $this->assertSame('diterima', $pendaftaran->status);
        $this->assertNotNull($pendaftaran->konfirmasi_terkirim_at);
        Mail::assertSent(\App\Mail\PemberitahuanPeserta::class);

        $kanal = Notification::where('user_id', $peserta->id)->pluck('channel')->all();
        $this->assertContains('email', $kanal);
        $this->assertContains('whatsapp', $kanal);
        $this->assertContains('website', $kanal);

        // riwayat: daftar, penetapan divisi, diterima
        $this->assertSame(3, $pendaftaran->statusHistories()->count());
    }

    /* ---------------------------------------------------------------
     | No. 3 & 4 — surat balasan dan sertifikat
     * --------------------------------------------------------------- */

    public function test_surat_balasan_dan_sertifikat(): void
    {
        $admin = $this->admin();
        $peserta = $this->peserta();
        $lain = $this->peserta();

        $pendaftaran = Pendaftaran::create([
            'user_id' => $peserta->id,
            'division_id' => $this->divisi()->id,
            'ditempatkan_oleh' => 'sistem',
            'nim' => $peserta->nim,
            'semester' => 7,
            'no_hp' => $peserta->no_hp,
            'surat_pengantar' => 'surat-pengantar/a.pdf',
            'status' => 'diterima',
        ]);

        // sertifikat belum boleh (status belum selesai)
        $this->actingAs($admin)
            ->post(route('admin.pendaftaran.sertifikat', $pendaftaran), [
                'sertifikat' => UploadedFile::fake()->create('s.pdf', 50, 'application/pdf'),
            ])
            ->assertSessionHas('error');

        // bukan PDF ditolak
        $this->actingAs($admin)
            ->post(route('admin.pendaftaran.surat-balasan', $pendaftaran), [
                'surat_balasan' => UploadedFile::fake()->create('s.docx', 50),
            ])
            ->assertSessionHasErrors('surat_balasan');

        // lebih dari 5 MB ditolak
        $this->actingAs($admin)
            ->post(route('admin.pendaftaran.surat-balasan', $pendaftaran), [
                'surat_balasan' => UploadedFile::fake()->create('besar.pdf', 6000, 'application/pdf'),
            ])
            ->assertSessionHasErrors('surat_balasan');

        $this->actingAs($admin)
            ->post(route('admin.pendaftaran.surat-balasan', $pendaftaran), [
                'surat_balasan' => UploadedFile::fake()->create('balasan.pdf', 80, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        $pendaftaran->refresh();
        Storage::disk('local')->assertExists($pendaftaran->surat_balasan);

        $this->actingAs($peserta)
            ->get(route('mahasiswa.dokumen.unduh', [$pendaftaran, 'surat-balasan']))
            ->assertOk();

        $this->actingAs($lain)
            ->get(route('mahasiswa.dokumen.unduh', [$pendaftaran, 'surat-balasan']))
            ->assertForbidden();

        $this->actingAs($peserta)
            ->get(route('mahasiswa.dokumen.unduh', [$pendaftaran, 'sertifikat']))
            ->assertNotFound();

        $pendaftaran->update(['status' => 'selesai']);

        $this->actingAs($admin)
            ->post(route('admin.pendaftaran.sertifikat', $pendaftaran), [
                'sertifikat' => UploadedFile::fake()->create('sertifikat.pdf', 80, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        $this->actingAs($peserta)
            ->get(route('mahasiswa.dokumen.unduh', [$pendaftaran, 'sertifikat']))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.pendaftaran.dokumen', [$pendaftaran, 'sertifikat']))
            ->assertOk();

        Mail::assertSent(\App\Mail\PemberitahuanPeserta::class, 2);
    }

    /* ---------------------------------------------------------------
     | No. 5 — kuota divisi
     * --------------------------------------------------------------- */

    public function test_admin_menandai_kuota_dan_jurusan_divisi(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.divisi.store'), [
                'name' => 'Statistik',
                'is_active' => 1,
                'jurusan_terkait' => "Statistika, Matematika\nSains Data",
            ])
            ->assertRedirect(route('admin.divisi'));

        $divisi = Division::where('name', 'Statistik')->first();
        $this->assertSame(['Statistika', 'Matematika', 'Sains Data'], $divisi->jurusan_terkait);
        $this->assertFalse($divisi->kuota_penuh);

        $this->actingAs($admin)->put(route('admin.divisi.kuota', $divisi));
        $this->assertTrue($divisi->fresh()->kuota_penuh);
    }

    /* ---------------------------------------------------------------
     | No. 8 — lupa password
     * --------------------------------------------------------------- */

    public function test_lupa_password_dan_reset(): void
    {
        NotificationFacade::fake();

        $peserta = $this->peserta(['email' => 'nabilla@example.com']);

        $this->get(route('password.request'))->assertOk();

        $this->post(route('password.email'), ['email' => 'nabilla@example.com'])
            ->assertSessionHas('status');

        // email tidak terdaftar: pesan sama, tidak membocorkan
        $this->post(route('password.email'), ['email' => 'tidakada@example.com'])
            ->assertSessionHas('status');

        NotificationFacade::assertSentTo($peserta, ResetPasswordIndonesia::class);

        $token = Password::createToken($peserta);

        $this->get(route('password.reset', ['token' => $token, 'email' => $peserta->email]))->assertOk();

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $peserta->email,
            'password' => 'passwordBaru123',
            'password_confirmation' => 'passwordBaru123',
        ])->assertRedirect(route('login'));

        $this->post(route('login.post'), [
            'email' => $peserta->email,
            'password' => 'passwordBaru123',
        ])->assertRedirect(route('mahasiswa.dashboard'));
    }

    /* ---------------------------------------------------------------
     | Registrasi — NIM unik & nomor WhatsApp wajib
     * --------------------------------------------------------------- */

    public function test_registrasi_menolak_nim_ganda(): void
    {
        $this->peserta(['nim' => 'L200210001']);

        $this->post(route('register.post'), [
            'name' => 'Akun Kedua',
            'email' => 'kedua@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'jenis_peserta' => 'mahasiswa',
            'asal_instansi' => 'UMS',
            'jurusan' => 'Informatika',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Mawar No. 1, Purwodadi',
            'nim' => 'L200210001',
            'jenjang' => 'S1',
            'semester' => 5,
        ])->assertSessionHasErrors('nim');

        $this->post(route('register.post'), [
            'name' => 'Akun Ketiga',
            'email' => 'ketiga@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'jenis_peserta' => 'mahasiswa',
            'asal_instansi' => 'UMS',
            'jurusan' => 'Informatika',
            'nim' => 'L200210099',
            'jenjang' => 'S1',
            'semester' => 5,
        ])->assertSessionHasErrors('no_hp');
    }

    /* ---------------------------------------------------------------
     | No. 10 — kelola akun
     * --------------------------------------------------------------- */

    public function test_kelola_akun(): void
    {
        $super = $this->superAdmin();
        $uji = $this->peserta(['name' => 'Akun Uji Coba']);

        // Akun Pengelola hanya berisi Admin & Super Admin; peserta ada di Akun Peserta
        $this->actingAs($super)->get(route('admin.akun'))->assertOk()
            ->assertSee('Akun Pengelola')->assertSee($super->email)->assertDontSee('Akun Uji Coba');
        $this->actingAs($super)->get(route('admin.aktivasi'))->assertOk()
            ->assertSee('Akun Uji Coba')->assertDontSee($super->email);
        $this->actingAs($super)->get(route('admin.aktivasi', ['jenis' => 'siswa_smk']))->assertDontSee('Akun Uji Coba');
        $this->actingAs($super)->get(route('admin.aktivasi', ['jenis' => 'mahasiswa']))->assertSee('Akun Uji Coba');

        $this->actingAs($super)->post(route('admin.akun.store'), [
            'name' => 'Admin Baru',
            'email' => 'adminbaru@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.akun'));

        $baru = User::where('email', 'adminbaru@example.com')->first();
        $this->assertTrue($baru->isAdmin());
        $this->assertFalse($baru->isSuperAdmin());

        $this->actingAs($super)->post(route('admin.akun.store'), [
            'name' => 'Super Baru',
            'email' => 'superbaru@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'level' => 'superadmin',
        ])->assertRedirect(route('admin.akun'));
        $this->assertTrue(User::where('email', 'superbaru@example.com')->first()->isSuperAdmin());

        $this->actingAs($super)->delete(route('admin.akun.destroy', $uji))->assertSessionHas('error');
        $this->assertModelExists($uji);
        $this->actingAs($super)->delete(route('admin.akun.destroy', $baru))->assertSessionHas('success');
        $this->assertModelMissing($baru);

        $this->actingAs($super)->delete(route('admin.akun.destroy', $super))->assertSessionHas('error');
        $this->assertModelExists($super);
    }

    private function aturMetode(string $metode): void
    {
        \App\Models\Pengaturan::simpan(['metode_verifikasi' => $metode]);
    }

    private function daftarBaru(): User
    {
        $this->post(route('register'), [
            'jenis_peserta' => 'mahasiswa',
            'name' => 'Peserta Verifikasi',
            'email' => 'verif@example.com',
            'nim' => 'L200999001',
            'asal_instansi' => 'Universitas Muhammadiyah Surakarta',
            'jenjang' => 'S1',
            'jurusan' => 'Informatika',
            'semester' => 5,
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Mawar No. 1, Purwodadi, Grobogan',
            'password' => 'Rahasia123',
            'password_confirmation' => 'Rahasia123',
        ])->assertRedirect(route('verification.notice'));

        return User::where('email', 'verif@example.com')->firstOrFail();
    }

    public function test_catatan_admin_wajib_untuk_diterima_ditolak_perbaikan(): void
    {
        $this->divisi();
        $peserta = $this->peserta();
        $this->kirimPendaftaran($peserta)->assertSessionHasNoErrors();
        $p = Pendaftaran::firstOrFail();
        $admin = $this->admin();

        foreach (['ditolak', 'diterima', 'perlu_perbaikan'] as $status) {
            $this->actingAs($admin)
                ->put(route('admin.pendaftaran.status', $p), ['status' => $status, 'catatan_admin' => '   '])
                ->assertSessionHasErrors('catatan_admin');
        }
        $this->assertSame('verifikasi', $p->fresh()->status);

        // verifikasi (tetap) boleh tanpa catatan
        $this->actingAs($admin)
            ->put(route('admin.pendaftaran.status', $p), ['status' => 'verifikasi'])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->put(route('admin.pendaftaran.status', $p), ['status' => 'ditolak', 'catatan_admin' => 'Kuota periode ini sudah penuh.'])
            ->assertSessionHasNoErrors();
        $this->assertSame('ditolak', $p->fresh()->status);
        $this->assertSame('Kuota periode ini sudah penuh.', $p->fresh()->catatan_admin);

        // selesai magang boleh tanpa catatan (tombol "Tandai Magang Selesai")
        $p2 = Pendaftaran::create([
            'user_id' => $this->peserta()->id, 'division_id' => $p->division_id, 'no_hp' => '081234567890',
            'surat_pengantar' => 'surat-pengantar/b.pdf', 'status' => 'diterima', 'catatan_admin' => 'Diterima.',
        ]);
        $this->actingAs($admin)
            ->put(route('admin.pendaftaran.status', $p2), ['status' => 'selesai'])
            ->assertSessionHasNoErrors();
        $this->assertSame('selesai', $p2->fresh()->status);
        $this->assertSame('Diterima.', $p2->fresh()->catatan_admin);

        // ucapan terima kasih otomatis ke website, email, dan WhatsApp
        $this->assertDatabaseHas('notifications', [
            'user_id' => $p2->user_id, 'type' => 'pendaftaran_status',
        ]);
        $this->assertStringContainsString(
            'Terima kasih telah menyelesaikan program magang di Diskominfo Kabupaten Grobogan. Semoga',
            \App\Models\Notification::where('user_id', $p2->user_id)->where('type', 'pendaftaran_status')->latest('id')->value('message')
        );
        $this->assertDatabaseHas('notifications', ['user_id' => $p2->user_id, 'type' => 'magang_selesai', 'channel' => 'whatsapp']);
        $this->assertDatabaseMissing('notifications', ['user_id' => $p2->user_id, 'type' => 'magang_selesai', 'channel' => 'website']);
    }

    public function test_perlu_perbaikan_dan_ditolak_dikirim_ke_email_dan_whatsapp(): void
    {
        $admin = $this->admin();
        $kasus = [
            'perlu_perbaikan' => ['perlu_perbaikan', 'Tanda tangan surat belum ada.'],
            'ditolak' => ['pendaftaran_ditolak', 'Kuota periode ini penuh.'],
        ];

        foreach ($kasus as $status => [$type, $catatan]) {
            $peserta = $this->peserta();
            $p = Pendaftaran::create([
                'user_id' => $peserta->id, 'no_hp' => '081234567890',
                'surat_pengantar' => 'surat-pengantar/b.pdf', 'status' => 'verifikasi',
            ]);

            $this->actingAs($admin)
                ->put(route('admin.pendaftaran.status', $p), ['status' => $status, 'catatan_admin' => $catatan])
                ->assertSessionHasNoErrors();

            Mail::assertSent(
                \App\Mail\PemberitahuanPeserta::class,
                fn ($m) => $m->hasTo($peserta->email) && str_contains($m->pesan, $catatan)
            );
            foreach (['email', 'whatsapp'] as $saluran) {
                $this->assertSame(1, \App\Models\Notification::where('user_id', $peserta->id)
                    ->where('type', $type)->where('channel', $saluran)->count());
            }
            // notifikasi website tetap satu, tidak dobel
            $this->assertSame(1, \App\Models\Notification::where('user_id', $peserta->id)
                ->where(fn ($q) => $q->whereNull('channel')->orWhere('channel', 'website'))->count());
        }
        Mail::assertSent(\App\Mail\PemberitahuanPeserta::class, 2);
    }

    public function test_whatsapp_belum_aktif_tidak_dilaporkan_terkirim(): void
    {
        config(['services.whatsapp.driver' => 'log']);
        $peserta = $this->peserta();
        $p = Pendaftaran::create([
            'user_id' => $peserta->id, 'no_hp' => '081234567890',
            'surat_pengantar' => 'surat-pengantar/b.pdf', 'status' => 'verifikasi',
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.pendaftaran.status', $p), ['status' => 'ditolak', 'catatan_admin' => 'Kuota penuh.']);

        $pesan = session('success');
        $this->assertStringContainsString('juga ke email.', $pesan);
        $this->assertStringContainsString('Pengiriman WhatsApp belum diaktifkan', $pesan);
        $this->assertDatabaseMissing('notifications', ['user_id' => $peserta->id, 'channel' => 'whatsapp']);
    }

    public function test_login_berhasil_diarahkan_sesuai_peran(): void
    {
        $sandi = ['password' => bcrypt('Benar12345')];
        $peserta = $this->peserta($sandi);
        $admin = User::factory()->create($sandi + ['role' => 'admin']);
        $super = User::factory()->create($sandi + ['role' => 'superadmin']);

        foreach ([
            [$peserta, 'mahasiswa.dashboard'],
            [$admin, 'admin.dashboard'],
            [$super, 'admin.dashboard'],
        ] as [$user, $tujuan]) {
            $this->post(route('login.post'), ['email' => $user->email, 'password' => 'Benar12345'])
                ->assertRedirect(route($tujuan));
            $this->assertAuthenticatedAs($user);
            $this->get(route($tujuan))->assertOk();
            $this->post(route('logout'));
            $this->assertGuest();
        }

        // peserta tidak bisa membuka panel admin
        $this->actingAs($peserta);
        $this->assertNotSame(200, $this->get(route('admin.dashboard'))->getStatusCode());
    }

    public function test_divisi_yang_punya_pendaftar_tidak_bisa_dihapus(): void
    {
        $dipakai = $this->divisi();
        $kosong = Division::create(['name' => 'Bidang Kosong', 'slug' => 'bidang-kosong', 'is_active' => true]);
        Pendaftaran::create([
            'user_id' => $this->peserta()->id, 'division_id' => $dipakai->id, 'no_hp' => '081234567890',
            'surat_pengantar' => 'surat-pengantar/b.pdf', 'status' => 'verifikasi',
        ]);
        $this->actingAs($this->admin());

        $this->delete(route('admin.divisi.destroy', $dipakai))->assertSessionHas('error');
        $this->assertModelExists($dipakai);

        $this->delete(route('admin.divisi.destroy', $kosong))->assertSessionHas('success');
        $this->assertModelMissing($kosong);
    }

    public function test_login_dikunci_setelah_lima_kali_salah(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'password' => bcrypt('Benar12345')]);
        $lain = User::factory()->create(['role' => 'admin', 'password' => bcrypt('Benar12345')]);

        // login benar menghapus hitungan salah sebelumnya
        for ($i = 0; $i < 4; $i++) {
            $this->post(route('login.post'), ['email' => $user->email, 'password' => 'salah']);
        }
        $this->post(route('login.post'), ['email' => $user->email, 'password' => 'Benar12345']);
        $this->assertAuthenticatedAs($user);
        $this->post(route('logout'));

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.post'), ['email' => $user->email, 'password' => 'salah'])
                ->assertSessionHasErrors(['email' => 'Email atau password tidak sesuai.']);
        }

        // password benar pun ditolak selama terkunci
        $this->post(route('login.post'), ['email' => $user->email, 'password' => 'Benar12345'])
            ->assertSessionHasErrors(['email' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam 5 menit.']);
        $this->assertGuest();

        // akun lain tidak ikut terkunci
        $this->post(route('login.post'), ['email' => $lain->email, 'password' => 'Benar12345']);
        $this->assertAuthenticatedAs($lain);
        $this->post(route('logout'));

        $this->travel(6)->minutes();
        $this->post(route('login.post'), ['email' => $user->email, 'password' => 'Benar12345']);
        $this->assertAuthenticatedAs($user);
    }

    public function test_keterangan_dokumen_mengikuti_kondisi_sebenarnya(): void
    {
        $this->divisi();
        $peserta = $this->peserta();
        $admin = $this->admin();
        $p = Pendaftaran::create([
            'user_id' => $peserta->id, 'no_hp' => '081234567890',
            'surat_pengantar' => 'surat-pengantar/b.pdf', 'status' => 'selesai',
        ]);
        $lain = Pendaftaran::create([
            'user_id' => $this->peserta()->id, 'no_hp' => '081234567890',
            'surat_pengantar' => 'surat-pengantar/c.pdf', 'status' => 'diterima',
        ]);
        $filter = route('admin.pendaftaran', ['status' => 'belum_sertifikat']);

        $this->actingAs($peserta)->get(route('mahasiswa.status'))->assertOk()
            ->assertSee('Sertifikat disiapkan')->assertDontSee('Sertifikat terbit')
            ->assertSee('Surat balasan disiapkan')->assertDontSee('Surat balasan dikirim');
        $this->actingAs($admin)->get($filter)->assertOk()
            ->assertSee('Unggah sertifikat peserta ini')
            ->assertSee(route('admin.pendaftaran.detail', $p))
            ->assertDontSee(route('admin.pendaftaran.detail', $lain));

        $p->update(['sertifikat' => 'sertifikat/a.pdf', 'surat_balasan' => 'surat-balasan/a.pdf']);

        $this->actingAs($peserta)->get(route('mahasiswa.status'))->assertOk()
            ->assertSee('Sertifikat terbit')->assertDontSee('Sertifikat disiapkan')
            ->assertSee('Surat balasan dikirim');
        $this->actingAs($admin)->get($filter)->assertOk()
            ->assertDontSee('Unggah sertifikat peserta ini')
            ->assertDontSee(route('admin.pendaftaran.detail', $p));
    }

    public function test_verifikasi_email_tetap_default(): void
    {
        \Illuminate\Support\Facades\Notification::fake();
        $user = $this->daftarBaru();
        \Illuminate\Support\Facades\Notification::assertSentTo($user, \Illuminate\Auth\Notifications\VerifyEmail::class);
        $this->get(route('verification.notice'))->assertOk()->assertSee('Verifikasi Email Anda');
    }

    public function test_verifikasi_lewat_whatsapp_otp(): void
    {
        $this->aturMetode('whatsapp');
        \Illuminate\Support\Facades\Notification::fake();

        $kode = null;
        $wa = \Mockery::mock(\App\Services\WhatsAppService::class)->makePartial();
        $wa->shouldReceive('kirim')->andReturnUsing(function ($nomor, $pesan) use (&$kode) {
            preg_match('/\*(\d{6})\*/', $pesan, $m);
            $kode = $m[1] ?? null;
            return true;
        });
        $this->app->instance(\App\Services\WhatsAppService::class, $wa);

        $user = $this->daftarBaru();
        \Illuminate\Support\Facades\Notification::assertNothingSentTo($user);
        $this->assertNotNull($kode);
        $this->assertFalse($user->fresh()->hasVerifiedEmail());

        $this->get(route('verification.notice'))->assertOk()->assertSee('Verifikasi Akun lewat WhatsApp');
        $this->get(route('mahasiswa.dashboard'))->assertRedirect(route('verification.notice'));

        $salah = $kode === '111111' ? '222222' : '111111';
        $this->post(route('verification.otp'), ['kode' => $salah])->assertSessionHasErrors('kode');
        $this->assertFalse($user->fresh()->hasVerifiedEmail());

        $this->post(route('verification.otp'), ['kode' => $kode])->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_verifikasi_telegram_dan_manual(): void
    {
        config(['services.telegram.token' => '123:ABC', 'services.telegram.username' => 'MagangGroboganBot']);
        \Illuminate\Support\Facades\Http::fake(['api.telegram.org/*' => \Illuminate\Support\Facades\Http::response(['ok' => true])]);
        $this->aturMetode('telegram');

        $user = $this->daftarBaru();
        $halaman = $this->get(route('verification.notice'))->assertOk()->assertSee('t.me/MagangGroboganBot?start=', false);
        preg_match('/start=([A-Za-z0-9]{32})/', $halaman->getContent(), $m);

        // rahasia webhook salah ditolak
        $this->postJson('/telegram/webhook/salah', ['message' => ['text' => '/start ' . $m[1], 'chat' => ['id' => 9]]])->assertNotFound();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());

        $this->postJson(route('telegram.webhook', \App\Services\VerifikasiAkunService::rahasiaWebhook()), [
            'message' => ['text' => '/start ' . $m[1], 'chat' => ['id' => 9]],
        ])->assertOk();
        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        // manual: super admin mendapat notifikasi dan mengaktifkan akun
        auth()->logout();
        $super = $this->superAdmin();
        $this->aturMetode('manual');
        $this->post(route('register'), [
            'jenis_peserta' => 'mahasiswa', 'name' => 'Peserta Manual', 'email' => 'manual@example.com',
            'nim' => 'L200999002', 'asal_instansi' => 'UMS', 'jenjang' => 'S1', 'jurusan' => 'Informatika',
            'semester' => 5, 'no_hp' => '081234567891', 'alamat' => 'Jl. Mawar No. 1, Purwodadi', 'password' => 'Rahasia123', 'password_confirmation' => 'Rahasia123',
        ]);
        $manual = User::where('email', 'manual@example.com')->firstOrFail();
        $this->get(route('verification.notice'))->assertSee('Menunggu Aktivasi Akun');
        $this->assertDatabaseHas('notifications', ['user_id' => $super->id, 'type' => 'akun_menunggu_aktivasi']);

        $this->actingAs($super)->put(route('admin.aktivasi.update', $manual))->assertSessionHas('success');
        $this->assertTrue($manual->fresh()->hasVerifiedEmail());

        // pengaturan: telegram tidak bisa dipilih bila token kosong
        config(['services.telegram.token' => null]);
        $this->actingAs($super)->put(route('admin.pengaturan.update'), [
            'metode_verifikasi' => 'telegram', 'kontak_alamat' => 'Jl. A', 'kontak_telepon' => '0292 1',
            'kontak_email' => 'a@b.id', 'jam_layanan_hari' => 'Senin', 'jam_layanan_jam' => '08.00',
        ])->assertSessionHasErrors('metode_verifikasi');
        $this->actingAs($super)->get(route('admin.pengaturan'))->assertOk()->assertSee('Verifikasi Akun Peserta');
    }

    public function test_akun_saya_dan_riwayat_aktivitas(): void
    {
        $super = $this->superAdmin();
        $admin = $this->admin();
        $dicatat = User::factory()->create(['role' => 'admin', 'name' => 'Admin Dicatat']);

        // semua pengelola bisa ganti password sendiri
        $this->actingAs($admin)->get(route('admin.akun-saya'))->assertOk()->assertSee('Ganti Password');
        $this->actingAs($admin)->put(route('admin.akun-saya.password'), [
            'current_password' => 'salah123', 'password' => 'BaruSekali123', 'password_confirmation' => 'BaruSekali123',
        ])->assertSessionHasErrors('current_password');
        $this->actingAs($admin)->put(route('admin.akun-saya.password'), [
            'current_password' => 'password', 'password' => 'BaruSekali123', 'password_confirmation' => 'BaruSekali123',
        ])->assertSessionHas('success');
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('BaruSekali123', $admin->fresh()->password));

        // riwayat hanya super admin
        $this->actingAs($admin)->get(route('admin.riwayat'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertDontSee('href="' . route('admin.riwayat') . '"', false);

        // aksi berhasil tercatat, aksi gagal tidak
        $this->actingAs($super)->delete(route('admin.akun.destroy', $dicatat))->assertSessionHas('success');
        $this->actingAs($super)->delete(route('admin.akun.destroy', $super))->assertSessionHas('error');

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $super->id, 'kategori' => 'akun', 'aksi' => 'Menghapus akun pengelola', 'objek' => 'Admin Dicatat',
        ]);
        $this->assertDatabaseHas('log_aktivitas', ['user_id' => $admin->id, 'aksi' => 'Mengganti password sendiri']);
        $this->assertSame(2, \App\Models\LogAktivitas::count());

        $this->actingAs($super)->get(route('admin.riwayat'))->assertOk()
            ->assertSee('Menghapus akun')->assertSee('Admin Dicatat');
        $this->actingAs($super)->get(route('admin.riwayat', ['kategori' => 'pengaturan']))->assertOk()
            ->assertDontSee('Admin Dicatat');
    }

    public function test_seeder_admin_tidak_memakai_password_bawaan(): void
    {
        $this->seed(\Database\Seeders\AdminSeeder::class);

        $akun = User::where('email', 'admin@diskominfo.grobogan.go.id')->first();
        $this->assertTrue($akun->isSuperAdmin());
        $this->assertFalse(\Illuminate\Support\Facades\Hash::check('admin123', $akun->password));
        $this->assertFalse(\Illuminate\Support\Facades\Hash::check('admin12345', $akun->password));

        // dijalankan ulang tidak mengubah password
        $akun->forceFill(['password' => 'PasswordStaf99'])->save();
        $this->seed(\Database\Seeders\AdminSeeder::class);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('PasswordStaf99', $akun->fresh()->password));
    }

    public function test_pengaturan_sistem_dan_reset_password(): void
    {
        $super = $this->superAdmin();
        $admin = $this->admin();
        $peserta = $this->peserta();

        // admin biasa tidak boleh membuka pengaturan
        $this->actingAs($admin)->get(route('admin.pengaturan'))->assertForbidden();
        $this->actingAs($admin)->put(route('admin.akun.password', $super), [
            'password' => 'passbaru123', 'password_confirmation' => 'passbaru123',
        ])->assertForbidden();

        $this->actingAs($super)->get(route('admin.dashboard'))->assertSee(route('admin.pengaturan'));
        $this->actingAs($super)->get(route('admin.pengaturan'))->assertOk()->assertSee('Pendaftaran Magang');

        // tutup pendaftaran + ubah kontak
        $this->actingAs($super)->put(route('admin.pengaturan.update'), [
            'pesan_pendaftaran_ditutup' => 'Kuota periode Januari sudah penuh.',
            'kontak_alamat' => 'Jl. Uji Coba No. 1',
            'kontak_alamat_sub' => 'Grobogan',
            'kontak_telepon' => '(0292) 123456',
            'kontak_email' => 'uji@grobogan.go.id',
            'jam_layanan_hari' => 'Senin – Kamis',
            'jam_layanan_jam' => 'Tutup pukul 14.00 WIB',
            'jam_layanan_catatan' => '',
        ])->assertRedirect(route('admin.pengaturan'))->assertSessionHas('success');

        $this->assertFalse(\App\Models\Pengaturan::pendaftaranDibuka());

        $this->get('/')->assertOk()
            ->assertSee('Pendaftaran Sedang Ditutup')
            ->assertSee('Kuota periode Januari sudah penuh.')
            ->assertSee('Jl. Uji Coba No. 1')
            ->assertSee('uji@grobogan.go.id')
            ->assertSee('Senin – Kamis');

        $this->actingAs($peserta)->get(route('mahasiswa.pendaftaran'))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error', 'Kuota periode Januari sudah penuh.');
        $this->actingAs($peserta)->post(route('mahasiswa.pendaftaran.store'), [])
            ->assertRedirect(route('mahasiswa.dashboard'));

        // buka lagi
        $this->actingAs($super)->put(route('admin.pengaturan.update'), [
            'pendaftaran_dibuka' => '1',
            'kontak_alamat' => 'Jl. Uji Coba No. 1',
            'kontak_telepon' => '(0292) 123456',
            'kontak_email' => 'uji@grobogan.go.id',
            'jam_layanan_hari' => 'Senin – Kamis',
            'jam_layanan_jam' => 'Tutup pukul 14.00 WIB',
        ]);
        $this->assertTrue(\App\Models\Pengaturan::pendaftaranDibuka());
        $this->actingAs($peserta)->get(route('mahasiswa.pendaftaran'))->assertOk();

        // validasi
        $this->actingAs($super)->put(route('admin.pengaturan.update'), [
            'kontak_alamat' => '', 'kontak_telepon' => 'abc', 'kontak_email' => 'bukan-email',
            'jam_layanan_hari' => 'x', 'jam_layanan_jam' => 'y',
        ])->assertSessionHasErrors(['kontak_alamat', 'kontak_telepon', 'kontak_email']);

        // reset password admin
        $this->actingAs($super)->put(route('admin.akun.password', $admin), [
            'password' => 'passbaru123', 'password_confirmation' => 'passbaru123',
        ])->assertSessionHas('success');
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('passbaru123', $admin->fresh()->password));

        $this->actingAs($super)->put(route('admin.akun.password', $peserta), [
            'password' => 'passbaru123', 'password_confirmation' => 'passbaru123',
        ])->assertSessionHas('error');
        $this->actingAs($super)->put(route('admin.akun.password', $super), [
            'password' => 'passbaru123', 'password_confirmation' => 'passbaru123',
        ])->assertSessionHas('error');
        $this->actingAs($super)->put(route('admin.akun.password', $admin), [
            'password' => 'pendek', 'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password', null, 'resetPassword');
    }

    private function simpanPengaturan(User $super, array $tambahan)
    {
        return $this->actingAs($super)->put(route('admin.pengaturan.update'), array_merge([
            'pendaftaran_dibuka' => '1', 'metode_verifikasi' => 'email', 'kontak_alamat' => 'Jl. A', 'kontak_telepon' => '0292 1',
            'kontak_email' => 'a@b.id', 'jam_layanan_hari' => 'Senin', 'jam_layanan_jam' => '08.00',
        ], $tambahan));
    }

    private function pesanKe(string $nomor): \Illuminate\Support\Collection
    {
        return \Illuminate\Support\Facades\Http::recorded(fn ($r) => str_contains($r->url(), 'fonnte') && $r['target'] === $nomor)
            ->map(fn ($x) => $x[0]['message'])->values();
    }

    public function test_whatsapp_admin_saat_pendaftaran_baru_dan_perbaikan(): void
    {
        $super = $this->superAdmin();
        $this->divisi();

        // bawaan nonaktif: tidak ada pesan ke admin
        $this->kirimPendaftaran($this->peserta())->assertSessionHas('success');
        \Illuminate\Support\Facades\Http::assertNothingSent();

        // nomor wajib dan harus valid bila diaktifkan
        $this->simpanPengaturan($super, ['wa_admin_aktif' => '1', 'wa_admin_nomor' => ''])->assertSessionHasErrors('wa_admin_nomor');
        $this->simpanPengaturan($super, ['wa_admin_aktif' => '1', 'wa_admin_nomor' => '12345'])->assertSessionHasErrors('wa_admin_nomor');
        $this->simpanPengaturan($super, ['wa_admin_aktif' => '1', 'wa_admin_nomor' => '0899-1111-2222'])->assertSessionHas('success');
        $this->actingAs($super)->get(route('admin.pengaturan'))->assertOk()->assertSee('089911112222')->assertSee('Saat ini AKTIF');

        // pendaftaran baru
        $peserta = $this->peserta(['name' => 'Peserta Wa']);
        $this->kirimPendaftaran($peserta)->assertSessionHas('success');
        $pendaftaran = Pendaftaran::where('user_id', $peserta->id)->first();

        $pesan = $this->pesanKe('6289911112222');
        $this->assertCount(1, $pesan);
        $this->assertStringContainsString('Pendaftaran Magang Baru', $pesan[0]);
        $this->assertStringContainsString('Peserta Wa', $pesan[0]);
        $this->assertStringContainsString(route('admin.pendaftaran.detail', $pendaftaran), $pesan[0]);
        $this->assertStringNotContainsString($peserta->nim, $pesan[0]);
        $this->assertStringNotContainsString($peserta->no_hp, $pesan[0]);

        // unggah ulang perbaikan
        $pendaftaran->update(['status' => 'perlu_perbaikan', 'catatan_admin' => 'Lengkapi']);
        $this->actingAs($peserta)->put(route('mahasiswa.pendaftaran.perbaikan', $pendaftaran), [
            'surat_pengantar' => UploadedFile::fake()->create('baru.pdf', 100, 'application/pdf'),
        ])->assertSessionHas('success');
        $this->assertStringContainsString('Dokumen Pendaftaran Diperbarui', $this->pesanKe('6289911112222')->last());

        // dimatikan lagi
        $this->simpanPengaturan($super, ['wa_admin_nomor' => '089911112222'])->assertSessionHas('success');
        $this->kirimPendaftaran($this->peserta(['name' => 'Peserta Tanpa Wa']))->assertSessionHas('success');
        // unique(): dalam tes, callback afterResponse permintaan sebelumnya ikut dijalankan ulang
        $semua = $this->pesanKe('6289911112222')->unique();
        $this->assertCount(2, $semua);
        $this->assertStringNotContainsString('Peserta Tanpa Wa', $semua->implode(' '));
    }

    public function test_pendaftaran_tetap_tersimpan_saat_whatsapp_admin_gagal(): void
    {
        \App\Models\Pengaturan::simpan(['wa_admin_aktif' => '1', 'wa_admin_nomor' => '089911112222']);
        $this->mock(\App\Services\WhatsAppService::class)->shouldReceive('kirim')->once()->andThrow(new \RuntimeException('putus'));
        $this->divisi();
        $peserta = $this->peserta();

        $this->kirimPendaftaran($peserta)->assertRedirect(route('mahasiswa.status'))->assertSessionHas('success');
        $this->assertDatabaseHas('pendaftarans', ['user_id' => $peserta->id, 'status' => 'verifikasi']);
    }

    public function test_alamat_asal_di_registrasi_profil_detail_dan_laporan(): void
    {
        // wajib saat registrasi
        $data = [
            'name' => 'Tanpa Alamat', 'email' => 'tanpa@example.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'jenis_peserta' => 'siswa_smk', 'asal_instansi' => 'SMK 1', 'jurusan' => 'RPL', 'no_hp' => '081234567890', 'nisn' => '0011', 'kelas' => 'XI',
        ];
        $this->get(route('register'))->assertOk()->assertSee('Alamat Asal');
        $this->post(route('register.post'), $data)->assertSessionHasErrors('alamat');
        $this->post(route('register.post'), $data + ['alamat' => 'Desa Getasrejo, Kec. Grobogan'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'tanpa@example.com', 'alamat' => 'Desa Getasrejo, Kec. Grobogan']);

        // akun lama tanpa alamat diarahkan ke profil dulu
        $this->divisi();
        $lama = $this->peserta(['alamat' => null]);
        $this->actingAs($lama)->get(route('mahasiswa.pendaftaran'))->assertRedirect(route('mahasiswa.profile'))->assertSessionHas('error');
        $this->kirimPendaftaran($lama)->assertRedirect(route('mahasiswa.profile'));
        $this->assertSame(0, Pendaftaran::count());

        $profil = ['name' => $lama->name, 'email' => $lama->email, 'asal_instansi' => 'UMS', 'jurusan' => 'Informatika', 'no_hp' => '081234567890', 'nim' => $lama->nim];
        $this->actingAs($lama)->put(route('mahasiswa.profile.update'), $profil + ['alamat' => '=Jl. Kenanga No. 9, Purwodadi'])->assertSessionHasNoErrors();
        $lama->refresh();
        $this->assertSame('=Jl. Kenanga No. 9, Purwodadi', $lama->alamat);
        $this->actingAs($lama)->get(route('mahasiswa.profile'))->assertOk()->assertSee('Jl. Kenanga No. 9');
        $this->actingAs($lama)->put(route('mahasiswa.profile.update'), $profil + ['alamat' => ''])->assertSessionHasErrors('alamat');

        $this->kirimPendaftaran($lama)->assertRedirect(route('mahasiswa.status'));
        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.pendaftaran.detail', Pendaftaran::first()))->assertOk()->assertSee('Jl. Kenanga No. 9');

        if (class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class)) {
            $berkas = tempnam(sys_get_temp_dir(), 'xls');
            file_put_contents($berkas, $this->actingAs($admin)->get(route('admin.laporan.excel'))->assertOk()->getContent());
            $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx')->load($berkas)->getSheet(0);
            $this->assertSame(['No. HP', 'Alamat Asal', 'Divisi'], [$sheet->getCell('I5')->getValue(), $sheet->getCell('J5')->getValue(), $sheet->getCell('K5')->getValue()]);
            $this->assertSame('=Jl. Kenanga No. 9, Purwodadi', $sheet->getCell('J6')->getValue());
            $this->assertSame('s', $sheet->getCell('J6')->getDataType());
        }
    }

    public function test_admin_dan_super_admin_mengaktifkan_akun_tanpa_otp(): void
    {
        $admin = $this->admin();
        $belum = $this->peserta(['name' => 'Belum Aktif', 'email_verified_at' => null]);
        $lain = $this->peserta(['name' => 'Belum Aktif Dua', 'email_verified_at' => null]);
        $aktif = $this->peserta(['name' => 'Peserta Lama']);

        $this->actingAs($admin)->get(route('admin.aktivasi'))->assertOk()
            ->assertSeeInOrder(['Belum Aktif', 'Peserta Lama'])
            ->assertDontSee('Bypass verifikasi akun Peserta Lama')->assertSee('Hapus akun Peserta Lama');

        $this->actingAs($admin)->put(route('admin.aktivasi.update', $belum))->assertSessionHas('success');
        $this->assertTrue($belum->fresh()->hasVerifiedEmail());
        $this->actingAs($belum->fresh())->get(route('mahasiswa.dashboard'))->assertOk();

        // akun yang sudah di-bypass tetap tampil, tanpa tombol aksi
        $this->actingAs($admin)->get(route('admin.aktivasi'))->assertSee($belum->email)
            ->assertDontSee('Bypass verifikasi akun ' . $belum->name . '"', false);
        $this->actingAs($admin)->get(route('admin.aktivasi', ['status' => 'aktif']))->assertSee($belum->email)->assertDontSee($lain->email);
        $this->actingAs($admin)->get(route('admin.aktivasi', ['status' => 'belum']))->assertSee($lain->email)->assertDontSee($belum->email);
        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id, 'kategori' => 'akun', 'aksi' => 'Mengaktifkan akun peserta secara manual', 'objek' => 'Belum Aktif',
        ]);

        $this->actingAs($this->superAdmin())->put(route('admin.aktivasi.update', $lain))->assertSessionHas('success');
        $this->assertTrue($lain->fresh()->hasVerifiedEmail());

        // akun aktif dan akun pengelola ditolak; peserta tidak punya akses; Akun Pengelola tetap khusus Super Admin
        $this->actingAs($admin)->put(route('admin.aktivasi.update', $aktif))->assertSessionHas('error');
        $pengelola = User::factory()->create(['role' => 'admin', 'email_verified_at' => null]);
        $this->actingAs($admin)->put(route('admin.aktivasi.update', $pengelola))->assertSessionHas('error');
        $this->assertFalse($pengelola->fresh()->hasVerifiedEmail());
        $this->actingAs($aktif)->put(route('admin.aktivasi.update', $aktif))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.akun'))->assertForbidden();
    }

    public function test_admin_dan_super_admin_menghapus_akun_peserta(): void
    {
        $admin = $this->admin();

        foreach ([$admin, $this->superAdmin()] as $i => $pengelola) {
            $belum = $this->peserta(['name' => 'Salah Daftar ' . $i, 'email_verified_at' => null]);

            $this->actingAs($pengelola)->get(route('admin.aktivasi'))->assertOk()
                ->assertSee('Bypass Verifikasi')->assertSee('Hapus akun Salah Daftar ' . $i);
            $this->actingAs($pengelola)->delete(route('admin.aktivasi.destroy', $belum))->assertSessionHas('success');
            $this->assertModelMissing($belum);
            $this->assertDatabaseHas('log_aktivitas', [
                'user_id' => $pengelola->id, 'aksi' => 'Menghapus akun peserta', 'objek' => 'Salah Daftar ' . $i,
            ]);
        }

        // akun yang sudah di-bypass atau aktif tetap bisa dihapus, termasuk data pendaftaran dan berkasnya
        foreach ([$admin, $this->superAdmin()] as $pengelola) {
            $akun = $this->peserta(['email_verified_at' => null]);
            $this->actingAs($pengelola)->put(route('admin.aktivasi.update', $akun))->assertSessionHas('success');
            $this->kirimPendaftaran($akun->fresh());
            $pendaftaran = $akun->pendaftarans()->firstOrFail();
            $berkas = $pendaftaran->surat_pengantar;
            $ada = fn () => Storage::disk('local')->exists($berkas) || Storage::disk('public')->exists($berkas);
            $this->assertTrue($ada());

            $this->actingAs($pengelola)->get(route('admin.aktivasi'))->assertSee('1 data pendaftaran beserta berkasnya');
            $this->actingAs($pengelola)->delete(route('admin.aktivasi.destroy', $akun))->assertSessionHas('success');
            $this->assertModelMissing($akun);
            $this->assertModelMissing($pendaftaran);
            $this->assertFalse($ada());
        }

        // akun pengelola tidak bisa dihapus dari sini, dan peserta tidak punya akses
        $pengelolaLain = $this->admin();
        $this->actingAs($admin)->delete(route('admin.aktivasi.destroy', $pengelolaLain))->assertSessionHas('error');
        $this->assertModelExists($pengelolaLain);

        $aktif = $this->peserta();
        $belum = $this->peserta(['email_verified_at' => null]);
        $this->actingAs($aktif)->delete(route('admin.aktivasi.destroy', $belum))->assertForbidden();
        $this->assertModelExists($belum);
    }

    public function test_level_superadmin(): void
    {
        $super = $this->superAdmin();
        $admin = $this->admin();
        $peserta = $this->peserta();

        // Admin biasa tetap bisa kerja di panel, tapi tidak bisa kelola akun.
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertDontSee('href="' . route('admin.akun') . '"', false);
        $this->actingAs($admin)->get(route('admin.akun'))->assertForbidden();
        $this->actingAs($admin)->post(route('admin.akun.store'), [
            'name' => 'X', 'email' => 'x@example.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.akun.destroy', $peserta))->assertForbidden();
        $this->assertModelExists($peserta);

        // Peserta tidak bisa masuk panel admin.
        $this->actingAs($peserta)->get(route('admin.dashboard'))->assertForbidden();

        // Super admin melihat menu & bisa ubah level.
        $this->actingAs($super)->get(route('admin.dashboard'))->assertOk()->assertSee(route('admin.akun'))->assertSee('Super Admin');

        $this->actingAs($super)->put(route('admin.akun.level', $admin), ['level' => 'superadmin'])->assertSessionHas('success');
        $this->assertTrue($admin->fresh()->isSuperAdmin());

        $this->actingAs($super)->put(route('admin.akun.level', $admin), ['level' => 'admin'])->assertSessionHas('success');
        $this->assertFalse($admin->fresh()->isSuperAdmin());

        // Tidak bisa menurunkan diri sendiri / super admin terakhir, dan peserta tidak bisa dijadikan admin lewat sini.
        $this->actingAs($super)->put(route('admin.akun.level', $super), ['level' => 'admin'])->assertSessionHas('error');
        $this->assertTrue($super->fresh()->isSuperAdmin());
        $this->actingAs($super)->put(route('admin.akun.level', $peserta), ['level' => 'superadmin'])->assertSessionHas('error');
        $this->assertFalse($peserta->fresh()->isAdmin());

        // Super admin terakhir tidak bisa dihapus (oleh super admin lain yang lalu diturunkan).
        $lain = $this->superAdmin();
        $this->actingAs($lain)->put(route('admin.akun.level', $super), ['level' => 'admin'])->assertSessionHas('success');
        $this->actingAs($lain)->delete(route('admin.akun.destroy', $lain))->assertSessionHas('error');
        $this->assertModelExists($lain);
    }

    /* ---------------------------------------------------------------
     | No. 9 — laporan & ekspor
     * --------------------------------------------------------------- */

    public function test_laporan_filter_dan_ekspor(): void
    {
        $admin = $this->admin();
        $divisi = $this->divisi(['jurusan_terkait' => ['Informatika']]);
        $this->kirimPendaftaran($this->peserta());

        $this->actingAs($admin)
            ->get(route('admin.laporan', ['division_id' => $divisi->id, 'status' => 'verifikasi']))
            ->assertOk()
            ->assertSee('Rekap per Divisi');

        $pdf = $this->actingAs($admin)->get(route('admin.laporan.pdf', ['status' => 'verifikasi']));
        $excel = $this->actingAs($admin)->get(route('admin.laporan.excel'));

        if (class_exists(\Dompdf\Dompdf::class)) {
            $pdf->assertOk()->assertHeader('content-type', 'application/pdf');
        } else {
            $pdf->assertSessionHas('error');
        }

        if (class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class)) {
            $excel->assertOk();
            $this->assertStringContainsString('spreadsheetml', $excel->headers->get('content-type'));
        } else {
            $excel->assertSessionHas('error');
        }
    }

    public function test_notifikasi_live_untuk_popup(): void
    {
        $peserta = $this->peserta();

        $lama = Notification::create([
            'user_id' => $peserta->id, 'type' => 'pendaftaran_status',
            'title' => 'Lama', 'message' => 'Pesan lama', 'channel' => 'website',
        ]);

        $this->actingAs($peserta)->getJson(route('notifikasi.live'))
            ->assertOk()
            ->assertJson(['unread' => 1, 'latest_id' => $lama->id]);

        Notification::create([
            'user_id' => $peserta->id, 'type' => 'pendaftaran_status',
            'title' => 'Status Pendaftaran: Diterima', 'message' => 'Selamat!', 'channel' => 'website',
        ]);

        // catatan email/WA tidak ikut muncul sebagai pop-up
        Notification::create([
            'user_id' => $peserta->id, 'type' => 'konfirmasi_penerimaan',
            'title' => 'Dikirim ke WA', 'message' => 'x', 'channel' => 'whatsapp', 'read_at' => now(),
        ]);

        $this->actingAs($peserta)->getJson(route('notifikasi.live', ['after' => $lama->id]))
            ->assertOk()
            ->assertJsonPath('unread', 2)
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('items.0.title', 'Status Pendaftaran: Diterima');

        $this->getJson(route('notifikasi.live'))->assertOk();
        auth()->logout();
        $this->getJson(route('notifikasi.live'))->assertUnauthorized();
    }

    public function test_klik_notifikasi_langsung_terbaca_dan_diarahkan(): void
    {
        $peserta = $this->peserta();
        $lain = $this->peserta();

        $n = Notification::create([
            'user_id' => $peserta->id, 'type' => 'pendaftaran_status',
            'title' => 'Status', 'message' => 'Diterima', 'channel' => 'website',
            'related_type' => Pendaftaran::class, 'related_id' => 1,
        ]);

        $this->actingAs($lain)->get(route('mahasiswa.notifikasi.buka', $n))->assertForbidden();
        $this->assertNull($n->fresh()->read_at);

        $this->actingAs($peserta)->get(route('mahasiswa.notifikasi.buka', $n))
            ->assertRedirect(route('mahasiswa.status'));
        $this->assertNotNull($n->fresh()->read_at);

        $admin = $this->admin();
        $na = Notification::create([
            'user_id' => $admin->id, 'type' => 'pendaftaran_baru',
            'title' => 'Baru', 'message' => 'x', 'channel' => 'website',
        ]);
        $this->actingAs($admin)->get(route('admin.notifikasi.buka', $na))
            ->assertRedirect(route('admin.notifikasi'));
        $this->assertNotNull($na->fresh()->read_at);

        $this->actingAs($admin)->get(route('admin.notifikasi'))
            ->assertOk()
            ->assertSee(route('admin.notifikasi.buka', $na), false);
    }

    public function test_surat_pengantar_bisa_dibuka_tanpa_storage_link(): void
    {
        $this->divisi();
        $peserta = $this->peserta();
        $this->kirimPendaftaran($peserta)->assertSessionHasNoErrors();
        $p = Pendaftaran::firstOrFail();

        // tersimpan di disk privat, tidak di disk publik (/storage/...)
        Storage::disk('local')->assertExists($p->surat_pengantar);
        Storage::disk('public')->assertMissing($p->surat_pengantar);
        $this->get('/storage/' . $p->surat_pengantar)->assertNotFound();

        $this->actingAs($peserta)
            ->get(route('mahasiswa.dokumen.unduh', [$p, 'surat-pengantar']))
            ->assertOk();

        // unggahan lama yang masih di disk publik tetap bisa dibuka
        Storage::disk('local')->move($p->surat_pengantar, 'tmp.pdf');
        Storage::disk('public')->put($p->surat_pengantar, Storage::disk('local')->get('tmp.pdf'));
        $this->actingAs($peserta)
            ->get(route('mahasiswa.dokumen.unduh', [$p, 'surat-pengantar']))
            ->assertOk();

        // migrasi memindahkan file lama ke disk privat
        (include database_path('migrations/2026_12_21_000001_pindahkan_surat_pengantar_ke_privat.php'))->up();
        Storage::disk('public')->assertMissing($p->surat_pengantar);
        Storage::disk('local')->assertExists($p->surat_pengantar);

        $this->actingAs($this->admin())
            ->get(route('admin.pendaftaran.dokumen', [$p, 'surat-pengantar']))
            ->assertOk();

        $this->actingAs($this->peserta())
            ->get(route('mahasiswa.dokumen.unduh', [$p, 'surat-pengantar']))
            ->assertForbidden();

        // berkas selain PDF ditolak sesuai rancangan
        $baru = $this->peserta();
        $this->actingAs($baru)->post(route('mahasiswa.pendaftaran.store'), [
            'nim' => $baru->nim, 'semester' => 7, 'no_hp' => $baru->no_hp,
            'surat_pengantar' => UploadedFile::fake()->create('surat.zip', 100, 'application/zip'),
        ])->assertSessionHasErrors('surat_pengantar');
    }

    public function test_jurusan_terkait_divisi_terisi_otomatis(): void
    {
        $ti = Division::create(['name' => 'Bidang Teknologi Informasi & Persandian', 'slug' => 'ti', 'is_active' => true]);
        $egov = Division::create(['name' => 'Bidang Sistem Informasi, E-Government & Statistik', 'slug' => 'egov', 'is_active' => true]);
        $ikp = Division::create(['name' => 'Bidang Pengelolaan Informasi dan Komunikasi Publik', 'slug' => 'ikp', 'is_active' => true]);
        $sek = Division::create(['name' => 'Sekretariat', 'slug' => 'sek', 'is_active' => true]);
        $manual = Division::create(['name' => 'Sekretariat Lama', 'slug' => 'sek-2', 'is_active' => true, 'jurusan_terkait' => ['Hukum']]);

        (include database_path('migrations/2026_12_15_000001_isi_jurusan_terkait_divisi.php'))->up();

        $this->assertTrue($egov->fresh()->cocokDenganJurusan('S1 Teknik Informatika'));
        $this->assertTrue($egov->fresh()->cocokDenganJurusan('Statistika'));
        $this->assertTrue($ti->fresh()->cocokDenganJurusan('Teknik Komputer dan Jaringan'));
        $this->assertFalse($ti->fresh()->cocokDenganJurusan('S1 Teknik Informatika'));
        $this->assertTrue($ikp->fresh()->cocokDenganJurusan('Ilmu Komunikasi'));
        $this->assertFalse($ikp->fresh()->cocokDenganJurusan('Teknik Telekomunikasi'));
        $this->assertTrue($sek->fresh()->cocokDenganJurusan('Administrasi Perkantoran'));
        $this->assertSame(['Hukum'], $manual->fresh()->daftarJurusan());
    }

    public function test_alumni_manual_bisa_diedit_dan_dicari(): void
    {
        $divisi = $this->divisi();
        $this->actingAs($this->admin());

        // tahun wajib untuk alumni manual
        $this->post(route('admin.alumni.store'), ['nama' => 'Budi Lama'])->assertSessionHasErrors('tahun_magang');
        $this->post(route('admin.alumni.store'), ['nama' => 'Budi Lama', 'tahun_magang' => 2021, 'is_active' => 1])
            ->assertSessionHasNoErrors();
        $alumni = \App\Models\Alumni::firstOrFail();
        $this->assertSame(2021, $alumni->graduation_year);

        $this->get(route('admin.alumni.edit', $alumni))->assertOk()->assertSee('name="nama"', false)->assertSee('value="2021"', false);
        $this->put(route('admin.alumni.update', $alumni), [
            'nama' => 'Budi Santoso', 'tahun_magang' => 2020, 'division_id' => $divisi->id, 'current_activity' => 'Bekerja', 'is_active' => 1,
        ])->assertSessionHasNoErrors();
        $alumni->refresh();
        $this->assertSame(['Budi Santoso', 2020, 'Bekerja', $divisi->id, null],
            [$alumni->nama, $alumni->tahun_magang, $alumni->current_activity, $alumni->division_id, $alumni->pendaftaran_id]);

        $this->put(route('admin.alumni.update', $alumni), ['nama' => '', 'tahun_magang' => 1800])
            ->assertSessionHasErrors(['nama', 'tahun_magang']);

        $lihat = fn (array $q) => $this->get(route('admin.alumni.index', $q))->assertOk();
        $lihat(['search' => 'Santoso'])->assertSee('Budi Santoso');
        $lihat(['search' => 'Tidak Ada'])->assertDontSee('Budi Santoso');
        $lihat(['year' => 2020])->assertSee('Budi Santoso');
        $lihat(['year' => now()->year])->assertDontSee('Budi Santoso');
        $this->get(route('home'))->assertOk()->assertSee('data-alumni-year="2020"', false);
    }

    public function test_tahun_alumni_mengikuti_tanggal_selesai_bukan_unggah_sertifikat(): void
    {
        $divisi = $this->divisi();
        $admin = $this->admin();
        $this->travelTo('2026-12-20 09:00:00');
        $peserta = $this->peserta();
        $p = Pendaftaran::create([
            'user_id' => $peserta->id, 'division_id' => $divisi->id, 'no_hp' => '081234567890',
            'surat_pengantar' => 'surat-pengantar/b.pdf', 'status' => 'diterima',
        ]);
        $this->actingAs($admin)->put(route('admin.pendaftaran.status', $p), ['status' => 'selesai']);

        $this->travelTo('2027-01-15 09:00:00');
        $this->actingAs($admin)->post(route('admin.pendaftaran.sertifikat', $p), [
            'sertifikat' => UploadedFile::fake()->create('s.pdf', 50, 'application/pdf'),
        ])->assertSessionHasNoErrors();
        $this->assertSame(2027, $p->fresh()->updated_at->year);

        $this->actingAs($admin)->post(route('admin.alumni.store'), ['pendaftaran_id' => $p->id, 'is_active' => 1])
            ->assertSessionHasNoErrors();
        $alumni = \App\Models\Alumni::with('pendaftaran.riwayatSelesai')->firstOrFail();
        $this->assertSame(2026, $alumni->graduation_year);

        // edit alumni dari pendaftaran tetap berjalan
        $this->actingAs($admin)->put(route('admin.alumni.update', $alumni), [
            'pendaftaran_id' => $p->id, 'current_activity' => 'Kuliah', 'is_active' => 1,
        ])->assertSessionHasNoErrors();
        $this->assertSame('Kuliah', $alumni->fresh()->current_activity);
        $this->actingAs($admin)->get(route('admin.alumni.index', ['year' => 2026]))->assertSee($peserta->name);
    }

    public function test_alumni_dari_pendaftaran_selesai_atau_manual(): void
    {
        $admin = $this->admin();
        $divisi = $this->divisi();
        $peserta = $this->peserta(['name' => 'Alumni Baru']);
        $this->kirimPendaftaran($peserta);
        $p = Pendaftaran::firstOrFail();

        // belum selesai -> ditolak
        $this->actingAs($admin)->post(route('admin.alumni.store'), ['pendaftaran_id' => $p->id, 'is_active' => 1])
            ->assertSessionHasErrors('pendaftaran_id');

        $p->update(['status' => 'selesai']);

        $this->actingAs($admin)->get(route('admin.alumni.create'))->assertOk()->assertSee('Alumni Baru');

        $this->actingAs($admin)->post(route('admin.alumni.store'), ['pendaftaran_id' => $p->id, 'is_active' => 1])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('alumnis', ['pendaftaran_id' => $p->id, 'nama' => 'Alumni Baru']);

        // tidak boleh dobel
        $this->actingAs($admin)->post(route('admin.alumni.store'), ['pendaftaran_id' => $p->id])
            ->assertSessionHasErrors('pendaftaran_id');

        // alumni lama manual
        $this->actingAs($admin)->post(route('admin.alumni.store'), ['nama' => 'Alumni 2019', 'tahun_magang' => 2019, 'division_id' => $divisi->id, 'is_active' => 1])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('alumnis', ['nama' => 'Alumni 2019', 'division_id' => $divisi->id, 'pendaftaran_id' => null]);

        // tanpa keduanya -> error
        $this->actingAs($admin)->post(route('admin.alumni.store'), [])->assertSessionHasErrors('nama');
    }

    public function test_waktu_ditampilkan_dalam_wib(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-22 04:05:00', 'UTC'));

        $p = Pendaftaran::create([
            'user_id' => $this->peserta()->id, 'no_hp' => '081234567890',
            'surat_pengantar' => 'surat-pengantar/b.pdf', 'status' => 'verifikasi',
        ]);
        $this->actingAs($this->admin())->get(route('admin.pendaftaran.detail', $p))->assertSee('22/12/2026 11:05');
        $this->get(route('admin.pendaftaran'))->assertSee('22 Des 2026, 11:05');

        // data lama (UTC) digeser 7 jam sekali oleh migrasi
        DB::table('pendaftarans')->where('id', $p->id)->update(['created_at' => '2026-12-21 20:30:00', 'konfirmasi_terkirim_at' => null]);
        $migrasi = require database_path('migrations/2026_12_22_000002_ubah_waktu_utc_ke_wib.php');
        $migrasi->up();
        $this->assertSame('2026-12-22 03:30:00', $p->fresh()->created_at->format('Y-m-d H:i:s'));
        $this->assertNull($p->fresh()->konfirmasi_terkirim_at);
        $migrasi->down();
        $this->assertSame('2026-12-21 20:30:00', $p->fresh()->created_at->format('Y-m-d H:i:s'));
    }

    public function test_foto_profil_tampil_di_menu(): void
    {
        $peserta = $this->peserta();
        $this->actingAs($peserta)->get(route('mahasiswa.dashboard'))->assertOk()->assertDontSee('storage/foto-profil');

        $peserta->forceFill(['foto_profil' => 'foto-profil/a.jpg'])->save();
        $isi = $this->get(route('mahasiswa.dashboard'))->assertOk()->getContent();
        $this->assertSame(2, substr_count($isi, 'storage/foto-profil/a.jpg'));
    }

    public function test_halaman_admin_tetap_terbuka_saat_data_lebih_dari_satu_halaman(): void
    {
        $super = $this->superAdmin();

        for ($i = 1; $i <= 40; $i++) {
            $akun = $this->peserta(['name' => 'Peserta ' . $i, 'email' => "banyak{$i}@uji.test", 'nim' => 'BANYAK' . $i]);
            \App\Models\LogAktivitas::catat($super, 'akun', 'Aksi uji ' . $i, $akun->name, '127.0.0.1');
        }

        for ($i = 1; $i <= 20; $i++) {
            User::factory()->create(['role' => 'admin', 'name' => 'Pengelola ' . $i]);
        }

        foreach (['admin.akun', 'admin.aktivasi', 'admin.riwayat'] as $rute) {
            $this->actingAs($super)->get(route($rute))->assertOk()->assertSee('Berikutnya');
            $this->actingAs($super)->get(route($rute, ['page' => 2]))->assertOk()->assertSee('Sebelumnya');
        }

        // pencarian tetap terbawa saat pindah halaman
        $this->actingAs($super)
            ->get(route('admin.aktivasi', ['q' => 'Peserta', 'page' => 2]))
            ->assertOk()
            ->assertSee('q=Peserta', false);
    }

    public function test_halaman_error_ramah(): void
    {
        $this->get('/halaman-yang-tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }

    public function test_gambar_publik_tampil_walau_storage_link_belum_ada(): void
    {
        Storage::disk('public')->put('divisions/contoh.jpg', 'gambar');
        Storage::disk('public')->put('surat-pengantar/rahasia.pdf', 'pdf');

        $this->get('/storage/divisions/contoh.jpg')->assertOk();
        $this->get('/storage/surat-pengantar/rahasia.pdf')->assertNotFound();
        $this->get('/storage/divisions/../surat-pengantar/rahasia.pdf')->assertNotFound();
    }

    public function test_template_pdf_laporan_bisa_dirender(): void
    {
        $this->kirimPendaftaran($this->peserta());

        $html = view('admin.laporan-pdf', [
            'pendaftarans' => Pendaftaran::with(['user', 'division'])->get(),
            'totalPendaftaran' => 1,
            'totalVerifikasi' => 1,
            'totalPerbaikan' => 0,
            'totalDiterima' => 0,
            'totalSelesai' => 0,
            'totalDitolak' => 0,
            'totalMahasiswa' => 1,
            'totalSiswaSmk' => 0,
            'rekapDivisi' => collect([[
                'name' => 'Belum ditempatkan', 'total' => 1, 'verifikasi' => 1,
                'perbaikan' => 0, 'diterima' => 0, 'selesai' => 0, 'ditolak' => 0,
            ]]),
            'keteranganFilter' => 'Semua data',
            'dicetakOleh' => 'Admin',
            'dicetakPada' => now(),
        ])->render();

        $this->assertStringContainsString('LAPORAN PENDAFTARAN MAGANG', $html);
        $this->assertStringContainsString('Belum ditempatkan', $html);
    }

    /* ---------------------------------------------------------------
     | Semua halaman tetap bisa dibuka
     * --------------------------------------------------------------- */

    public function test_halaman_utama_bisa_dibuka(): void
    {
        $admin = $this->admin();
        $divisi = $this->divisi(['jurusan_terkait' => ['Informatika'], 'kuota_penuh' => true]);
        $peserta = $this->peserta();

        $pendaftaran = Pendaftaran::create([
            'user_id' => $peserta->id,
            'division_id' => null,
            'nim' => $peserta->nim,
            'semester' => 7,
            'no_hp' => $peserta->no_hp,
            'surat_pengantar' => 'surat-pengantar/a.pdf',
            'status' => 'verifikasi',
        ]);
        $pendaftaran->catatRiwayat(null, 'verifikasi', 'Uji', $peserta->id);

        foreach (['home', 'login', 'register', 'password.request'] as $route) {
            $this->get(route($route))->assertOk();
        }

        $this->get(route('home'))
            ->assertSee('Kuota Penuh')
            ->assertSee('Lihat Detail Divisi')
            ->assertSee('Penempatan Divisi')
            ->assertDontSee('Sedang Magang');

        // detail divisi untuk pengunjung (tanpa login)
        $this->get(route('divisi.publik', $divisi))
            ->assertOk()
            ->assertSee($divisi->name)
            ->assertSee('Informatika')
            ->assertSee('Daftar Magang Sekarang');

        $nonaktif = $this->divisi(['is_active' => false]);
        $this->get(route('divisi.publik', $nonaktif))->assertNotFound();

        foreach ([
            route('admin.dashboard'),
            route('admin.divisi'),
            route('admin.pendaftaran'),
            route('admin.pendaftaran', ['division_id' => 'belum', 'q' => 'ums']),
            route('admin.pendaftaran.detail', $pendaftaran),
            route('admin.laporan'),
            route('admin.notifikasi'),
            route('admin.alumni.index'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        $this->actingAs($admin)
            ->get(route('admin.pendaftaran.detail', $pendaftaran))
            ->assertSee('Tetapkan Divisi (Sekretariat)')
            ->assertSee('Riwayat Status');

        foreach ([
            route('mahasiswa.dashboard'),
            route('mahasiswa.divisi'),
            route('mahasiswa.divisi.detail', $divisi),
            route('mahasiswa.pendaftaran'),
            route('mahasiswa.status'),
            route('mahasiswa.notifikasi'),
            route('mahasiswa.profile'),
        ] as $url) {
            $this->actingAs($peserta)->get($url)->assertOk();
        }

        $this->actingAs($peserta)
            ->get(route('mahasiswa.status'))
            ->assertSee('Menunggu Sekretariat');
    }

    /* ---------------------------------------------------------------
     | Rencana tanggal mulai dan selesai magang
     * --------------------------------------------------------------- */

    public function test_tanggal_magang_wajib_dan_tersimpan(): void
    {
        $peserta = $this->peserta();
        $data = [
            'nim' => $peserta->nim, 'semester' => 7, 'no_hp' => $peserta->no_hp,
            'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
        ];
        $kirim = fn (array $tanggal) => $this->actingAs($peserta)
            ->post(route('mahasiswa.pendaftaran.store'), array_merge($data, $tanggal));

        $this->actingAs($peserta)->get(route('mahasiswa.pendaftaran'))
            ->assertOk()->assertSee('name="tanggal_mulai"', false)->assertSee('name="tanggal_selesai"', false);

        $kirim([])->assertSessionHasErrors(['tanggal_mulai', 'tanggal_selesai']);
        $kirim(['tanggal_mulai' => now()->subDay()->toDateString(), 'tanggal_selesai' => now()->addMonth()->toDateString()])
            ->assertSessionHasErrors('tanggal_mulai');
        $kirim(['tanggal_mulai' => now()->addWeek()->toDateString(), 'tanggal_selesai' => now()->addDay()->toDateString()])
            ->assertSessionHasErrors('tanggal_selesai');
        $this->assertSame(0, Pendaftaran::count());

        $this->kirimPendaftaran($peserta)->assertRedirect(route('mahasiswa.status'));

        $p = Pendaftaran::first();
        $periode = now()->addWeek()->format('d/m/Y') . ' s.d. ' . now()->addWeeks(9)->format('d/m/Y');
        $this->assertSame($periode, $p->periodeMagang());

        $this->actingAs($peserta)->get(route('mahasiswa.status'))->assertOk()->assertSee($periode);
        $this->actingAs($this->admin())->get(route('admin.pendaftaran.detail', $p))->assertOk()->assertSee($periode);

        // pendaftaran lama tanpa tanggal tetap dapat dibuka
        $p->update(['tanggal_mulai' => null, 'tanggal_selesai' => null]);
        $this->actingAs($this->admin())->get(route('admin.pendaftaran.detail', $p))->assertOk()->assertSee('Rencana Periode Magang');
    }

    /* ---------------------------------------------------------------
     | Captcha hitungan
     * --------------------------------------------------------------- */

    public function test_captcha_hitungan_di_login_registrasi_dan_lupa_password(): void
    {
        config(['services.captcha.aktif' => true]);
        $peserta = $this->peserta(['password' => bcrypt('Benar12345')]);

        $soal = function (string $rute): array {
            $html = $this->get(route($rute))->assertOk()->getContent();
            $this->assertSame(1, preg_match('/(\d) \+ (\d) =/', $html, $angka));
            $this->assertSame(1, preg_match('/name="captcha_token" value="([^"]+)"/', $html, $token));

            return ['captcha' => (string) ($angka[1] + $angka[2]), 'captcha_token' => $token[1]];
        };
        $masuk = fn (array $captcha) => $this->from(route('login'))
            ->post(route('login.post'), ['email' => $peserta->email, 'password' => 'Benar12345'] + $captcha);

        // kosong, salah, dan token palsu ditolak walaupun password benar
        $masuk([])->assertRedirect(route('login'))->assertSessionHasErrors('captcha')
            ->assertSessionHasInput('email', $peserta->email)->assertSessionMissing('_old_input.password');
        $masuk(['captcha' => '99'] + $soal('login'))->assertSessionHasErrors('captcha');
        $masuk(['captcha' => '5', 'captcha_token' => 'palsu'])->assertSessionHasErrors('captcha');
        $masuk(['captcha' => ['5'], 'captcha_token' => ['x']])->assertSessionHasErrors('captcha');

        // soal kedaluwarsa
        $lama = $soal('login');
        $this->travel(31)->minutes();
        $masuk($lama)->assertSessionHasErrors('captcha');
        $this->travelBack();
        $this->assertGuest();

        // dua tab: soal pertama tetap berlaku, tetapi hanya sekali
        $pertama = $soal('login');
        $soal('login');
        $masuk($pertama)->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs($peserta);
        $this->post(route('logout'));
        $masuk($pertama)->assertSessionHasErrors('captcha');
        $this->assertGuest();

        // registrasi dan lupa password
        $this->post(route('register.post'), ['name' => 'Tanpa Captcha'])->assertSessionHasErrors('captcha');
        $this->post(route('register.post'), ['name' => 'Dengan Captcha'] + $soal('register'))
            ->assertSessionDoesntHaveErrors('captcha')->assertSessionHasErrors('email');
        $this->post(route('password.email'), ['email' => $peserta->email])->assertSessionHasErrors('captcha');
        $this->post(route('password.email'), ['email' => $peserta->email] + $soal('password.request'))
            ->assertSessionHasNoErrors()->assertSessionHas('status');
    }

    public function test_captcha_dapat_dimatikan(): void
    {
        config(['services.captcha.aktif' => false]);

        $this->get(route('login'))->assertOk()->assertDontSee('captcha_token');
    }
}
