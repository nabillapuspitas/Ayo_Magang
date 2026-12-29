<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pengaturan Sistem — khusus Super Admin.
 */
class PengaturanController extends Controller
{
    public function index(): View
    {
        return view('admin.pengaturan', [
            'user' => auth()->user(),
            'p' => Pengaturan::semua(),
            'metodeVerifikasi' => \App\Services\VerifikasiAkunService::METODE,
            'waSiap' => app(\App\Services\WhatsAppService::class)->aktif(),
            'statusVerifikasi' => \App\Services\VerifikasiAkunService::status(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pendaftaran_dibuka' => ['nullable', 'in:1'],
            'pesan_pendaftaran_ditutup' => ['nullable', 'string', 'max:300'],
            'metode_verifikasi' => ['nullable', 'in:email,whatsapp,telegram,manual'],
            'wa_admin_aktif' => ['nullable', 'in:1'],
            'wa_admin_nomor' => ['nullable', 'required_if:wa_admin_aktif,1', 'string', 'max:20', 'regex:/^(\+?62|0)8[0-9\s\-]{7,15}$/'],
            'kontak_alamat' => ['required', 'string', 'max:255'],
            'kontak_alamat_sub' => ['nullable', 'string', 'max:255'],
            'kontak_telepon' => ['required', 'string', 'max:40', 'regex:/^[0-9()+\-\s]+$/'],
            'kontak_email' => ['required', 'email', 'max:255'],
            'jam_layanan_hari' => ['required', 'string', 'max:80'],
            'jam_layanan_jam' => ['required', 'string', 'max:80'],
            'jam_layanan_catatan' => ['nullable', 'string', 'max:160'],
        ], [
            'wa_admin_nomor.required_if' => 'Isi nomor WhatsApp admin, atau matikan pemberitahuannya.',
            'wa_admin_nomor.regex' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.',
            'kontak_alamat.required' => 'Alamat kantor wajib diisi.',
            'kontak_telepon.required' => 'Telepon kantor wajib diisi.',
            'kontak_telepon.regex' => 'Telepon hanya boleh berisi angka, spasi, tanda kurung, + atau -.',
            'kontak_email.required' => 'Email kantor wajib diisi.',
            'kontak_email.email' => 'Format email tidak valid.',
            'jam_layanan_hari.required' => 'Hari layanan wajib diisi.',
            'jam_layanan_jam.required' => 'Jam layanan wajib diisi.',
            'metode_verifikasi.required' => 'Pilih satu metode verifikasi akun.',
            'metode_verifikasi.in' => 'Metode verifikasi tidak dikenal.',
        ]);

        $data['metode_verifikasi'] = $data['metode_verifikasi'] ?? Pengaturan::nilai('metode_verifikasi', 'email');

        if ($data['metode_verifikasi'] === 'telegram' && ! \App\Services\VerifikasiAkunService::telegramSiap()) {
            return back()->withInput()->withErrors([
                'metode_verifikasi' => 'Telegram belum bisa dipilih: isi TELEGRAM_BOT_TOKEN dan TELEGRAM_BOT_USERNAME di .env terlebih dahulu.',
            ]);
        }

        $data['pendaftaran_dibuka'] = $request->boolean('pendaftaran_dibuka') ? '1' : '0';

        $data['wa_admin_aktif'] = $request->boolean('wa_admin_aktif') ? '1' : '0';
        $data['wa_admin_nomor'] = preg_replace('/[^0-9+]/', '', (string) ($data['wa_admin_nomor'] ?? ''));

        Pengaturan::simpan($data);

        return redirect()
            ->route('admin.pengaturan')
            ->with('success', 'Pengaturan sistem berhasil disimpan.');
    }

    public function hubungkanTelegram(\App\Services\VerifikasiAkunService $verifikasi): RedirectResponse
    {
        $hasil = $verifikasi->hubungkanWebhook();

        return redirect()
            ->route('admin.pengaturan')
            ->with($hasil['ok'] ? 'success' : 'error', $hasil['pesan']);
    }
}
