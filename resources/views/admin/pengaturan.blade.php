@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')

@section('page-title', 'Pengaturan Sistem')

@section('content')

<style>
.ps-wrap { display: grid; gap: 18px; }
.ps-flash { padding: 12px 16px; border-radius: 14px; font-size: 13.5px; font-weight: 600; }
.ps-flash.ok { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }
.ps-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; align-items: start; }
.ps-card { background: #FFFFFF; border: 1px solid #E6EBF3; border-radius: 22px; box-shadow: 0 10px 30px -18px rgba(15, 23, 42, .25); overflow: hidden; }
.ps-card.lebar { grid-column: 1 / -1; }
.ps-head { display: flex; gap: 14px; align-items: center; padding: 18px 22px; border-bottom: 1px solid #EEF2F7; }
.ps-ikon { width: 42px; height: 42px; flex: 0 0 42px; display: grid; place-items: center; border-radius: 14px; background: linear-gradient(135deg, #1D4ED8, #3B82F6); color: #FFFFFF; }
.ps-ikon svg { width: 20px; height: 20px; }
.ps-judul { margin: 0; font-size: 15.5px; font-weight: 700; color: #0F172A; }
.ps-sub { margin: 3px 0 0; font-size: 12.5px; color: #64748B; }
.ps-body { padding: 18px 22px 22px; display: grid; gap: 14px; }
.ps-field label { display: block; margin-bottom: 6px; font-size: 12.5px; font-weight: 600; color: #334155; }
.ps-field input, .ps-field textarea { width: 100%; padding: 10px 12px; border: 1.5px solid #E2E8F0; border-radius: 12px; font: inherit; font-size: 13.5px; color: #0F172A; background: #F8FAFC; transition: border-color .2s, background .2s; }
.ps-field textarea { min-height: 78px; resize: vertical; }
.ps-field input:focus, .ps-field textarea:focus { outline: none; border-color: #2563EB; background: #FFFFFF; box-shadow: 0 0 0 4px rgba(37, 99, 235, .12); }
.ps-field .ps-err { margin-top: 5px; font-size: 12px; color: #DC2626; }
.ps-dua { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

.ps-saklar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 16px 18px; border-radius: 16px; background: #F8FAFC; border: 1.5px solid #E2E8F0; }
.ps-saklar b { display: block; font-size: 14px; color: #0F172A; }
.ps-saklar small { display: block; margin-top: 3px; font-size: 12.5px; color: #64748B; }
.ps-status { display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
.ps-status.buka { background: #DCFCE7; color: #15803D; }
.ps-status.tutup { background: #FEE2E2; color: #B91C1C; }
.ps-status i { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.ps-toggle { position: relative; width: 52px; height: 30px; flex: 0 0 52px; }
.ps-toggle input { position: absolute; opacity: 0; inset: 0; cursor: pointer; z-index: 1; margin: 0; }
.ps-toggle span { position: absolute; inset: 0; border-radius: 999px; background: #CBD5E1; transition: background .25s; }
.ps-toggle span::after { content: ""; position: absolute; top: 3px; left: 3px; width: 24px; height: 24px; border-radius: 50%; background: #FFFFFF; box-shadow: 0 2px 6px rgba(15, 23, 42, .25); transition: transform .25s; }
.ps-toggle input:checked + span { background: #2563EB; }
.ps-toggle input:checked + span::after { transform: translateX(22px); }
.ps-toggle input:focus-visible + span { box-shadow: 0 0 0 4px rgba(37, 99, 235, .25); }

.ps-aksi { display: flex; justify-content: flex-end; gap: 10px; }
.ps-btn { display: inline-flex; align-items: center; gap: 8px; height: 44px; padding: 0 22px; border: 0; border-radius: 999px; background: #2563EB; color: #FFFFFF; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; box-shadow: 0 10px 24px -10px rgba(37, 99, 235, .7); }
.ps-btn:hover { background: #1D4ED8; }
.ps-btn svg { width: 16px; height: 16px; }

@media (max-width: 900px) { .ps-grid, .ps-dua { grid-template-columns: 1fr; } }
</style>

<div class="ps-wrap">

    @include('partials.panel-banner', [
        'kicker' => 'Pengaturan Sistem',
        'judul' => 'Atur portal magang',
        'deskripsi' => 'Khusus Super Admin: buka atau tutup pendaftaran dan ubah informasi kontak yang tampil di beranda.',
    ])

    @if(session('success'))
        <div class="ps-flash ok">{{ session('success') }}</div>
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
</div>

@endsection
