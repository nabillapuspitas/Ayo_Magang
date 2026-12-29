<?php

namespace App\Http\Middleware;

use App\Models\LogAktivitas;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mencatat setiap aksi admin yang berhasil (POST/PUT/DELETE)
 * ke tabel log_aktivitas, tanpa mengubah controller.
 */
class CatatAktivitasAdmin
{
    /** nama route => [kategori, aksi] */
    private const PETA = [
        'admin.pendaftaran.status' => ['pendaftaran', 'Mengubah status pendaftaran'],
        'admin.pendaftaran.divisi' => ['pendaftaran', 'Menetapkan divisi peserta'],
        'admin.pendaftaran.kembalikan' => ['pendaftaran', 'Mengembalikan berkas untuk perbaikan'],
        'admin.pendaftaran.konfirmasi' => ['pendaftaran', 'Mengirim konfirmasi penerimaan'],
        'admin.pendaftaran.surat-balasan' => ['pendaftaran', 'Mengirim surat balasan'],
        'admin.pendaftaran.surat_balasan' => ['pendaftaran', 'Mengirim surat balasan'],
        'admin.pendaftaran.sertifikat' => ['pendaftaran', 'Mengirim sertifikat'],
        'admin.divisi.store' => ['divisi', 'Menambah divisi'],
        'admin.divisi.update' => ['divisi', 'Mengubah data divisi'],
        'admin.divisi.destroy' => ['divisi', 'Menghapus divisi'],
        'admin.divisi.toggle' => ['divisi', 'Mengubah status aktif divisi'],
        'admin.divisi.kuota' => ['divisi', 'Mengubah tanda kuota divisi'],
        'admin.alumni.store' => ['alumni', 'Menambah data alumni'],
        'admin.alumni.update' => ['alumni', 'Mengubah data alumni'],
        'admin.alumni.destroy' => ['alumni', 'Menghapus data alumni'],
        'admin.akun.store' => ['akun', 'Menambah akun pengelola'],
        'admin.akun.destroy' => ['akun', 'Menghapus akun'],
        'admin.akun.level' => ['akun', 'Mengubah level akun'],
        'admin.akun.password' => ['akun', 'Mengatur ulang password akun'],
        'admin.akun.verifikasi' => ['akun', 'Mengaktifkan akun peserta secara manual'],
        'admin.aktivasi.update' => ['akun', 'Mengaktifkan akun peserta secara manual'],
        'admin.aktivasi.destroy' => ['akun', 'Menghapus akun peserta yang belum aktif'],
        'admin.pengaturan.telegram' => ['pengaturan', 'Menghubungkan webhook Telegram'],
        'admin.akun-saya.password' => ['akun', 'Mengganti password sendiri'],
        'admin.pengaturan.update' => ['pengaturan', 'Mengubah pengaturan sistem'],
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // simpan nama objek sebelum diproses (agar data yang dihapus tetap tercatat)
        $objek = $this->namaObjek($request);

        $response = $next($request);

        $nama = $request->route()?->getName();

        if ($request->isMethod('GET') || ! isset(self::PETA[$nama]) || ! $this->berhasil($request, $response)) {
            return $response;
        }

        [$kategori, $aksi] = self::PETA[$nama];

        if ($nama === 'admin.pendaftaran.status' && $request->filled('status')) {
            $aksi .= ' menjadi "' . str_replace('_', ' ', (string) $request->input('status')) . '"';
        }

        if ($nama === 'admin.akun.level' && $request->filled('level')) {
            $aksi .= ' menjadi ' . ($request->input('level') === 'superadmin' ? 'Super Admin' : 'Admin');
        }

        if ($nama === 'admin.pengaturan.update') {
            $objek = 'Pendaftaran ' . ($request->boolean('pendaftaran_dibuka') ? 'dibuka' : 'ditutup')
                . '; verifikasi akun: ' . (\App\Services\VerifikasiAkunService::METODE[$request->input('metode_verifikasi')] ?? 'Email')
                . '; WhatsApp admin: ' . ($request->boolean('wa_admin_aktif') ? 'aktif' : 'nonaktif');
        }

        if (in_array($nama, ['admin.divisi.store', 'admin.alumni.store', 'admin.akun.store'], true)) {
            $objek = $request->input('name') ?? $request->input('nama') ?? $objek;
        }

        LogAktivitas::catat($request->user(), $kategori, $aksi, $objek, $request->ip());

        return $response;
    }

    private function berhasil(Request $request, Response $response): bool
    {
        if (! $response instanceof RedirectResponse || ! $request->hasSession()) {
            return $response->isSuccessful();
        }

        // hanya flash yang baru dibuat di request ini (bukan sisa request sebelumnya)
        $flashBaru = (array) $request->session()->get('_flash.new', []);

        return ! in_array('error', $flashBaru, true) && ! in_array('errors', $flashBaru, true);
    }

    private function namaObjek(Request $request): ?string
    {
        foreach ((array) $request->route()?->parameters() as $param) {
            if (! $param instanceof Model) {
                continue;
            }

            if (method_exists($param, 'user') && $param->user) {
                return $param->user->name;
            }

            return $param->name ?? $param->nama ?? ('#' . $param->getKey());
        }

        return null;
    }
}
