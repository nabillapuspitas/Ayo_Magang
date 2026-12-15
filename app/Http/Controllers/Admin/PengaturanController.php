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
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pendaftaran_dibuka' => ['nullable', 'in:1'],
            'pesan_pendaftaran_ditutup' => ['nullable', 'string', 'max:300'],
            'kontak_alamat' => ['required', 'string', 'max:255'],
            'kontak_alamat_sub' => ['nullable', 'string', 'max:255'],
            'kontak_telepon' => ['required', 'string', 'max:40', 'regex:/^[0-9()+\-\s]+$/'],
            'kontak_email' => ['required', 'email', 'max:255'],
            'jam_layanan_hari' => ['required', 'string', 'max:80'],
            'jam_layanan_jam' => ['required', 'string', 'max:80'],
            'jam_layanan_catatan' => ['nullable', 'string', 'max:160'],
        ], [
            'kontak_alamat.required' => 'Alamat kantor wajib diisi.',
            'kontak_telepon.required' => 'Telepon kantor wajib diisi.',
            'kontak_telepon.regex' => 'Telepon hanya boleh berisi angka, spasi, tanda kurung, + atau -.',
            'kontak_email.required' => 'Email kantor wajib diisi.',
            'kontak_email.email' => 'Format email tidak valid.',
            'jam_layanan_hari.required' => 'Hari layanan wajib diisi.',
            'jam_layanan_jam.required' => 'Jam layanan wajib diisi.',
        ]);

        $data['pendaftaran_dibuka'] = $request->boolean('pendaftaran_dibuka') ? '1' : '0';

        Pengaturan::simpan($data);

        return redirect()
            ->route('admin.pengaturan')
            ->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
