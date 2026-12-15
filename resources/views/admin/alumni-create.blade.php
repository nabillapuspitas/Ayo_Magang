@extends('layouts.admin')

@section('admin-content')

<div class="alumni-form-page">
    @include('partials.form-page-ui', [
        'kicker' => 'Informasi Alumni',
        'judul' => 'Lengkapi data alumni baru',
        'deskripsi' => 'Tambahkan informasi alumni yang telah menyelesaikan program magang di Diskominfo Kabupaten Grobogan.',
        'kembali' => route('admin.alumni.index'),
        'kembaliLabel' => 'Kembali ke Informasi Alumni',
    ])

    <div class="fp-layout">
        <aside class="fp-aside">
            <p class="fp-aside-title">Langkah Pengisian</p>
            <ol class="fp-steps" id="fpSteps"></ol>
            <div class="fp-aside-tip">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
                <span>Kolom bertanda <b style="color:#DC2626">*</b> wajib diisi. Data alumni yang aktif akan tampil di halaman utama.</span>
            </div>
        </aside>

        <div class="fp-main">


    @if ($errors->any())
        <div class="alert-error">
            <strong>Data belum dapat disimpan.</strong>
            <span>Periksa kembali kolom yang masih belum valid.</span>
        </div>
    @endif

    <form action="{{ route('admin.alumni.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
       {{-- ini adalah comment agar tidak jalan di blade
        <section class="form-card">
            <div class="section-heading">
                <h2>Data Peserta</h2>
                <p>Pilih peserta yang akan ditambahkan sebagai alumni.</p>
            </div>
        
            <div class="form-group">
                <label for="pendaftaran_id">Peserta Alumni <span>*</span></label>
                <select id="pendaftaran_id" name="pendaftaran_id" class="@error('pendaftaran_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Peserta --</option>
                    @foreach ($pendaftarans as $pendaftaran)
                        <option value="{{ $pendaftaran->id }}" @selected((string) old('pendaftaran_id') === (string) $pendaftaran->id)>
                            {{ $pendaftaran->user?->name ?? 'Nama tidak tersedia' }}
                            — {{ $pendaftaran->user?->asal_instansi ?? 'Institusi tidak tersedia' }}
                            @if($pendaftaran->division) — {{ $pendaftaran->division->name }} @endif
                        </option>
                    @endforeach
                </select>
                @error('pendaftaran_id') <small class="error-text">{{ $message }}</small> @enderror
                <small class="help-text">Pilih peserta yang telah menyelesaikan program magang.</small>
            </div>
        </section>
        --}}
        
        <section class="form-card">
            <div class="section-heading">
                <h2>Data Peserta</h2>
                <p>Ambil dari pendaftaran yang sudah selesai, atau isi manual untuk alumni lama.</p>
            </div>
        
            @php
                $sumberLama = old('sumber', ($pendaftaranSelesai ?? collect())->isNotEmpty() ? 'pendaftaran' : 'manual');
            @endphp

            <div class="status-options af-source">
                <label class="status-option">
                    <input type="radio" name="sumber" value="pendaftaran" @checked($sumberLama === 'pendaftaran') @disabled(($pendaftaranSelesai ?? collect())->isEmpty())>
                    <span>
                        <strong>Dari pendaftaran selesai</strong>
                        <small>
                            @if(($pendaftaranSelesai ?? collect())->isEmpty())
                                Belum ada pendaftaran berstatus Selesai yang belum menjadi alumni.
                            @else
                                {{ $pendaftaranSelesai->count() }} peserta siap dijadikan alumni. Nama & divisi terisi otomatis.
                            @endif
                        </small>
                    </span>
                </label>
                <label class="status-option">
                    <input type="radio" name="sumber" value="manual" @checked($sumberLama === 'manual')>
                    <span>
                        <strong>Alumni lama (isi manual)</strong>
                        <small>Untuk alumni yang tidak memiliki data pendaftaran di website.</small>
                    </span>
                </label>
            </div>

            <div class="form-group af-field-pendaftaran" style="margin-top:18px">
                <label for="pendaftaran_id">Peserta <span>*</span></label>
                <select id="pendaftaran_id" name="pendaftaran_id" class="@error('pendaftaran_id') is-invalid @enderror">
                    <option value="">-- Pilih peserta yang sudah selesai magang --</option>
                    @foreach(($pendaftaranSelesai ?? collect()) as $p)
                        <option value="{{ $p->id }}"
                                data-nama="{{ $p->user?->name }}"
                                data-divisi="{{ $p->division?->name }}"
                                @selected((string) old('pendaftaran_id') === (string) $p->id)>
                            {{ $p->user?->name ?? 'Tanpa nama' }}
                            — {{ $p->user?->asal_instansi ?? '-' }}
                            @if($p->division) — {{ $p->division->name }} @endif
                        </option>
                    @endforeach
                </select>
                @error('pendaftaran_id') <small class="error-text">{{ $message }}</small> @enderror
                <small class="help-text" id="afDivisiInfo">Divisi alumni diambil otomatis dari data pendaftarannya.</small>
            </div>

            <div class="form-group af-field-manual" style="margin-top:18px">
                <label for="nama">Nama Alumni <span>*</span></label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    class="@error('nama') is-invalid @enderror"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama lengkap alumni"
                >
                @error('nama')
                    <small class="error-text">{{ $message }}</small>
                @enderror
                <small class="help-text">Untuk alumni lama, pilih juga divisinya di bagian berikutnya.</small>
            </div>

            <script>
            document.addEventListener('DOMContentLoaded', function () {
                var radios = document.querySelectorAll('input[name="sumber"]');
                var pilih = document.getElementById('pendaftaran_id');
                var nama = document.getElementById('nama');
                var divisi = document.getElementById('division_id');
                var info = document.getElementById('afDivisiInfo');
                var blokP = document.querySelector('.af-field-pendaftaran');
                var blokM = document.querySelector('.af-field-manual');

                function terapkan() {
                    var dariDaftar = (document.querySelector('input[name="sumber"]:checked') || {}).value === 'pendaftaran';
                    blokP.style.display = dariDaftar ? '' : 'none';
                    blokM.style.display = dariDaftar ? 'none' : '';
                    pilih.required = dariDaftar;
                    nama.required = !dariDaftar;
                    if (dariDaftar) {
                        nama.value = '';
                        if (divisi) { divisi.value = ''; divisi.disabled = true; }
                        var opt = pilih.options[pilih.selectedIndex];
                        info.textContent = opt && opt.dataset.divisi
                            ? 'Divisi otomatis: ' + opt.dataset.divisi + '.'
                            : 'Divisi alumni diambil otomatis dari data pendaftarannya.';
                    } else {
                        pilih.value = '';
                        if (divisi) { divisi.disabled = false; }
                    }
                    pilih.dispatchEvent(new Event('change', { bubbles: true, cancelable: false }));
                }

                radios.forEach(function (r) { r.addEventListener('change', terapkan); });
                pilih.addEventListener('change', function () {
                    var opt = pilih.options[pilih.selectedIndex];
                    if (opt && opt.dataset.divisi) { info.textContent = 'Divisi otomatis: ' + opt.dataset.divisi + '.'; }
                });
                terapkan();
            });
            </script>
        </section>
        
        <section class="form-card">
            <div class="section-heading">
                <h2>Informasi Selama Magang</h2>
                <p>Data ini dapat dikelola secara khusus untuk informasi alumni.</p>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="division_id">Divisi</label>
                    <select id="division_id" name="division_id" class="@error('division_id') is-invalid @enderror">
                        <option value="">-- Gunakan Divisi dari Pendaftaran --</option>
                        @foreach ($divisions as $division)
                            <option value="{{ $division->id }}" @selected((string) old('division_id') === (string) $division->id)>
                                {{ $division->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('division_id') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="current_activity">Aktivitas Saat Ini</label>
                    <input type="text" id="current_activity" name="current_activity" value="{{ old('current_activity') }}" placeholder="Contoh: Mahasiswa, Bekerja, Wirausaha" class="@error('current_activity') is-invalid @enderror">
                    @error('current_activity') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group full-width">
                    <label for="internship_activity">Saat Magang Mengerjakan Apa?</label>
                    <textarea id="internship_activity" name="internship_activity" rows="5" placeholder="Tuliskan pekerjaan, tugas, proyek, atau kegiatan yang dikerjakan selama magang." class="@error('internship_activity') is-invalid @enderror">{{ old('internship_activity') }}</textarea>
                    @error('internship_activity') <small class="error-text">{{ $message }}</small> @enderror
                </div>
            </div>
        </section>

        <section class="form-card">
            <div class="section-heading">
                <h2>Foto dan Testimoni</h2>
                <p>Tambahkan informasi pendukung untuk profil alumni.</p>
            </div>

            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="photo">Foto Alumni</label>
                    <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="@error('photo') is-invalid @enderror">
                    @error('photo') <small class="error-text">{{ $message }}</small> @enderror
                    <small class="help-text">Format: JPG, JPEG, PNG, atau WEBP.</small>
                </div>

                <div class="form-group full-width">
                    <label for="testimonial">Testimoni Alumni</label>
                    <textarea id="testimonial" name="testimonial" rows="6" placeholder="Tuliskan pengalaman atau kesan alumni selama mengikuti program magang." class="@error('testimonial') is-invalid @enderror">{{ old('testimonial') }}</textarea>
                    @error('testimonial') <small class="error-text">{{ $message }}</small> @enderror
                </div>
            </div>
        </section>

        <section class="form-card">
            <div class="section-heading">
                <h2>Status Tampilan</h2>
                <p>Tentukan status aktif data alumni.</p>
            </div>

            <div class="status-options">
                <label class="status-option">
                    <input type="radio" name="is_active" value="1" @checked(old('is_active', '1') === '1')>
                    <span><strong>Aktif</strong><small>Data alumni aktif dan dapat ditampilkan.</small></span>
                </label>
                <label class="status-option">
                    <input type="radio" name="is_active" value="0" @checked(old('is_active') === '0')>
                    <span><strong>Nonaktif</strong><small>Data alumni tetap tersimpan tetapi berstatus nonaktif.</small></span>
                </label>
            </div>
            @error('is_active') <small class="error-text">{{ $message }}</small> @enderror
        </section>

        <div class="form-actions">
            <span class="fp-actions-note" id="fpActionsNote"></span>
            <a href="{{ route('admin.alumni.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">+ Simpan Data Alumni</button>
        </div>
    </form>
        </div>
    </div>
</div>

<style>
.alumni-form-page{max-width:1100px;margin:0 auto;padding:28px}.page-header{margin-bottom:26px}.back-link{display:inline-block;margin-bottom:18px;color:#64748b;font-size:14px;font-weight: 600;text-decoration:none}.back-link:hover{color:#2563eb}.eyebrow{margin:0 0 5px;color:#2563eb;font-size:11px;font-weight: 700;letter-spacing:.12em}.page-header h1{margin:0;color:#0f172a;font-size:28px;font-weight: 700}.page-header>p:last-child{margin:7px 0 0;color:#64748b;font-size:14px}.alert-error{display:flex;flex-direction:column;gap:3px;margin-bottom:20px;padding:16px 18px;color:#991b1b;background:#fef2f2;border:1px solid #fecaca;border-radius:14px}.alert-error span{font-size:13px}.form-card{margin-bottom:20px;padding:24px;background:#fff;border:1px solid #e2e8f0;border-radius:20px;box-shadow:0 10px 30px rgba(15,23,42,.04)}.section-heading{margin-bottom:22px}.section-heading h2{margin:0;color:#1e293b;font-size:17px;font-weight: 700}.section-heading p{margin:5px 0 0;color:#64748b;font-size:13px}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}.form-group{display:flex;flex-direction:column;gap:8px}.full-width{grid-column:1/-1}.form-group label{color:#334155;font-size:13px;font-weight: 700}.form-group label span{color:#dc2626}.form-group input,.form-group select,.form-group textarea{width:100%;box-sizing:border-box;padding:12px 14px;color:#1e293b;background:#fff;border:1px solid #cbd5e1;border-radius:11px;outline:0;font:inherit;transition:.2s}.form-group textarea{resize:vertical;line-height:1.6}.form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:#2563eb;box-shadow:0 0 0 4px rgba(37,99,235,.1)}.is-invalid{border-color:#dc2626!important}.error-text{color:#dc2626;font-size:12px;font-weight: 600}.help-text{color:#64748B;font-size:12px;line-height:1.5}.status-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.status-option{display:flex;gap:12px;align-items:flex-start;padding:16px;cursor:pointer;border:1px solid #e2e8f0;border-radius:14px}.status-option:hover{border-color:#93c5fd;background:#f8fbff}.status-option input{width:17px;height:17px;margin-top:2px}.status-option strong,.status-option small{display:block}.status-option strong{color:#334155;font-size:14px}.status-option small{margin-top:4px;color:#64748B;font-size:12px;line-height:1.5}.current-photo{display:flex;align-items:center;gap:12px;margin-top:10px;padding:10px;color:#64748b;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;font-size:12px;font-weight: 600}.current-photo img{width:58px;height:58px;object-fit:cover;border-radius:10px;border:1px solid #e2e8f0}.form-actions{display:flex;justify-content:flex-end;gap:12px;padding-top:4px}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 18px;border-radius:11px;font-size:13px;font-weight: 700;text-decoration:none;cursor:pointer}.btn-secondary{color:#475569;background:#fff;border:1px solid #cbd5e1}.btn-primary{color:#fff;border:1px solid #2563eb;background:var(--ds-gradient);box-shadow:0 10px 20px rgba(37,99,235,.18)}@media(max-width:768px){.alumni-form-page{padding:18px}.form-grid,.status-options{grid-template-columns:1fr}.full-width{grid-column:auto}.form-actions{flex-direction:column-reverse}.btn{width:100%}}
</style>


@endsection
