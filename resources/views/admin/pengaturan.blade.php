@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')

@section('page-title', 'Pengaturan Sistem')

@section('content')

@include('partials.pengaturan-style')

<div class="ps-wrap">

    @include('partials.panel-banner', [
        'kicker' => 'Pengaturan Sistem',
        'judul' => 'Atur portal magang',
        'deskripsi' => 'Khusus Super Admin: buka atau tutup pendaftaran dan ubah informasi kontak yang tampil di beranda.',
    ])

    @if(session('success'))
        <div class="ps-flash ok">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="ps-flash err">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="ps-wrap">
        @csrf
        @method('PUT')

        <div class="ps-grid">

            {{-- PENDAFTARAN --}}
            <section class="ps-card lebar">
                <div class="ps-head">
                    <span class="ps-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/><path d="m9 15 2 2 4-4"/></svg></span>
                    <div>
                        <h2 class="ps-judul">Pendaftaran Magang</h2>
                        <p class="ps-sub">Saat ditutup, peserta tidak bisa mengirim pendaftaran baru. Pendaftaran yang sudah masuk tetap diproses.</p>
                    </div>
                </div>
                <div class="ps-body">
                    @php($dibuka = old('pendaftaran_dibuka', $errors->any() ? null : $p['pendaftaran_dibuka']) === '1')
                    <div class="ps-saklar">
                        <div>
                            <b>Terima pendaftaran baru</b>
                            <small>Matikan bila kuota periode ini sudah penuh atau pendaftaran belum dibuka.</small>
                            <span class="ps-status {{ $p['pendaftaran_dibuka'] === '1' ? 'buka' : 'tutup' }}">
                                <i></i>{{ $p['pendaftaran_dibuka'] === '1' ? 'Saat ini DIBUKA' : 'Saat ini DITUTUP' }}
                            </span>
                        </div>
                        <label class="ps-toggle" aria-label="Terima pendaftaran baru">
                            <input type="checkbox" name="pendaftaran_dibuka" value="1" @checked($dibuka)>
                            <span></span>
                        </label>
                    </div>

                    <div class="ps-field">
                        <label for="pesan_pendaftaran_ditutup">Pesan saat pendaftaran ditutup</label>
                        <textarea id="pesan_pendaftaran_ditutup" name="pesan_pendaftaran_ditutup" maxlength="300">{{ old('pesan_pendaftaran_ditutup', $p['pesan_pendaftaran_ditutup']) }}</textarea>
                        @error('pesan_pendaftaran_ditutup') <div class="ps-err">{{ $message }}</div> @enderror
                    </div>
                </div>
            </section>

            {{-- VERIFIKASI AKUN --}}
            <section class="ps-card lebar">
                <div class="ps-head">
                    <span class="ps-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v6c0 5 3.4 8.4 8 9 4.6-.6 8-4 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg></span>
                    <div>
                        <h2 class="ps-judul">Verifikasi Akun Peserta</h2>
                        <p class="ps-sub">Pilih satu metode yang aktif. Jika satu layanan bermasalah (mis. port SMTP ditutup), ganti ke metode lain.</p>
                    </div>
                </div>
                <div class="ps-body">
                    @php($metodeAktif = old('metode_verifikasi', $p['metode_verifikasi']))
                    <div class="ps-metode">
                        @foreach($metodeVerifikasi as $kode => $label)
                            @php($st = $statusVerifikasi[$kode])
                            <label class="ps-metode-opsi">
                                <input type="radio" name="metode_verifikasi" value="{{ $kode }}" @checked($metodeAktif === $kode)>
                                <span>
                                    <b>{{ $label }}
                                        <i class="ps-siap {{ $st['siap'] ? 'ya' : 'tidak' }}">{{ $st['siap'] ? 'Siap' : 'Belum siap' }}</i>
                                    </b>
                                    <small>{{ $st['catatan'] }}</small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('metode_verifikasi') <div class="ps-err">{{ $message }}</div> @enderror

                    @if(\App\Services\VerifikasiAkunService::telegramSiap())
                        <div>
                            <button type="submit" form="formWebhookTelegram" class="ps-btn ps-btn-light">Hubungkan Webhook Telegram</button>
                        </div>
                    @endif
                </div>
            </section>

            {{-- WHATSAPP ADMIN --}}
            <section class="ps-card lebar">
                <div class="ps-head">
                    <span class="ps-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01"/></svg></span>
                    <div>
                        <h2 class="ps-judul">Notifikasi WhatsApp Admin</h2>
                        <p class="ps-sub">Admin menerima WhatsApp saat ada pendaftaran baru atau dokumen perbaikan yang perlu diperiksa.</p>
                    </div>
                </div>
                <div class="ps-body">
                    @php($waAktif = old('wa_admin_aktif', $errors->any() ? null : $p['wa_admin_aktif']) === '1')
                    <div class="ps-saklar">
                        <div>
                            <b>Kirim WhatsApp ke admin</b>
                            <small>{{ $waSiap ? 'Layanan WhatsApp (Fonnte) sudah aktif di server.' : 'Layanan WhatsApp (Fonnte) belum aktif di server, sehingga pesan belum bisa terkirim.' }}</small>
                            <span class="ps-status {{ $p['wa_admin_aktif'] === '1' ? 'buka' : 'tutup' }}">
                                <i></i>{{ $p['wa_admin_aktif'] === '1' ? 'Saat ini AKTIF' : 'Saat ini NONAKTIF' }}
                            </span>
                        </div>
                        <label class="ps-toggle" aria-label="Kirim WhatsApp ke admin">
                            <input type="checkbox" name="wa_admin_aktif" value="1" @checked($waAktif)>
                            <span></span>
                        </label>
                    </div>

                    <div class="ps-field">
                        <label for="wa_admin_nomor">Nomor WhatsApp admin (penerima)</label>
                        <input type="tel" id="wa_admin_nomor" name="wa_admin_nomor" value="{{ old('wa_admin_nomor', $p['wa_admin_nomor']) }}" maxlength="20" placeholder="Contoh: 081234567890">
                        <small>Gunakan nomor yang berbeda dari nomor pengirim di Fonnte.</small>
                        @error('wa_admin_nomor') <div class="ps-err">{{ $message }}</div> @enderror
                    </div>
                </div>
            </section>

            {{-- KONTAK --}}
            <section class="ps-card">
                <div class="ps-head">
                    <span class="ps-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>
                    <div>
                        <h2 class="ps-judul">Kontak Kantor</h2>
                        <p class="ps-sub">Tampil di bagian kontak beranda.</p>
                    </div>
                </div>
                <div class="ps-body">
                    @foreach([
                        ['kontak_alamat', 'Alamat kantor', 'text'],
                        ['kontak_alamat_sub', 'Kabupaten, provinsi & kode pos', 'text'],
                        ['kontak_telepon', 'Telepon kantor', 'text'],
                        ['kontak_email', 'Email kantor', 'email'],
                    ] as [$k, $label, $tipe])
                        <div class="ps-field">
                            <label for="{{ $k }}">{{ $label }}</label>
                            <input type="{{ $tipe }}" id="{{ $k }}" name="{{ $k }}" value="{{ old($k, $p[$k]) }}" maxlength="255">
                            @error($k) <div class="ps-err">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- JAM LAYANAN --}}
            <section class="ps-card">
                <div class="ps-head">
                    <span class="ps-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                    <div>
                        <h2 class="ps-judul">Jam Layanan</h2>
                        <p class="ps-sub">Jam operasional yang tampil di beranda.</p>
                    </div>
                </div>
                <div class="ps-body">
                    <div class="ps-dua">
                        @foreach([['jam_layanan_hari', 'Hari layanan'], ['jam_layanan_jam', 'Jam']] as [$k, $label])
                            <div class="ps-field">
                                <label for="{{ $k }}">{{ $label }}</label>
                                <input type="text" id="{{ $k }}" name="{{ $k }}" value="{{ old($k, $p[$k]) }}" maxlength="80">
                                @error($k) <div class="ps-err">{{ $message }}</div> @enderror
                            </div>
                        @endforeach
                    </div>
                    <div class="ps-field">
                        <label for="jam_layanan_catatan">Catatan</label>
                        <input type="text" id="jam_layanan_catatan" name="jam_layanan_catatan" value="{{ old('jam_layanan_catatan', $p['jam_layanan_catatan']) }}" maxlength="160">
                        @error('jam_layanan_catatan') <div class="ps-err">{{ $message }}</div> @enderror
                    </div>
                </div>
            </section>
        </div>

        <div class="ps-aksi">
            <button type="submit" class="ps-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                Simpan Pengaturan
            </button>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.pengaturan.telegram') }}" id="formWebhookTelegram">
        @csrf
    </form>
</div>

@endsection
