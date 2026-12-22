@extends('layouts.admin')

@section('admin-content')

<div class="alumni-form-page">
    @include('partials.form-page-ui', [
        'kicker' => 'Informasi Alumni',
        'judul' => 'Perbarui data alumni',
        'deskripsi' => 'Perbarui informasi alumni tanpa mengubah data dasar akun peserta.',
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
            <strong>Data belum dapat diperbarui.</strong>
            <span>Periksa kembali kolom yang masih belum valid.</span>
        </div>
    @endif

    <form action="{{ route('admin.alumni.update', $alumni) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="form-card">
        <div class="section-heading">
            <h2>Data Peserta</h2>
            <p>Peserta yang terhubung dengan data alumni.</p>
        </div>
    
        <div class="form-group">
            @if ($alumni->isManual())
                {{-- Alumni lama tanpa data pendaftaran: nama dan tahun bisa diubah --}}
                <label for="nama">Nama Alumni <span>*</span></label>
                <input type="text" id="nama" name="nama" maxlength="200" class="@error('nama') is-invalid @enderror" value="{{ old('nama', $alumni->nama) }}" required>
                @error('nama') <small class="error-text">{{ $message }}</small> @enderror
        </div>

        <div class="form-group" style="margin-top:18px">
                <label for="tahun_magang">Tahun Magang <span>*</span></label>
                <input type="number" id="tahun_magang" name="tahun_magang" min="2000" max="{{ now()->year }}" inputmode="numeric" class="@error('tahun_magang') is-invalid @enderror" value="{{ old('tahun_magang', $alumni->tahun_magang) }}" placeholder="Contoh: 2024" required>
                @error('tahun_magang') <small class="error-text">{{ $message }}</small> @enderror
            @elseif ($alumni->nama)
                {{-- TAMPILAN 1: Jika alumnis.nama ADA ISINYA --}}
                <label for="nama_display">Nama Peserta Alumni <span>*</span></label>
                <input 
                    type="text" 
                    id="nama_display" 
                    class="form-control" 
                    value="{{ $alumni->nama }}" 
                    readonly 
                    disabled
                >
                
                {{-- Hidden input agar pendaftaran_id tetap terkirim saat form di-submit --}}
                <input 
                    type="hidden" 
                    name="pendaftaran_id" 
                    value="{{ old('pendaftaran_id', $alumni->pendaftaran_id) }}"
                >
                <small class="help-text">Nama alumni diambil langsung dari data alumni terpilih.</small>
            @else
                {{-- TAMPILAN 2: Jika alumnis.nama NULL --}}
                <label for="pendaftaran_id">Peserta Alumni <span>*</span></label>
                <select 
                    id="pendaftaran_id" 
                    name="pendaftaran_id" 
                    class="@error('pendaftaran_id') is-invalid @enderror" 
                    required
                >
                    <option value="">-- Pilih Peserta --</option>
                    @foreach ($pendaftarans as $pendaftaran)
                        <option 
                            value="{{ $pendaftaran->id }}" 
                            @selected((string) old('pendaftaran_id', $alumni->pendaftaran_id) === (string) $pendaftaran->id)
                        >
                            {{ $pendaftaran->user?->name ?? 'Nama tidak tersedia' }} 
                            — {{ $pendaftaran->user?->asal_instansi ?? 'Institusi tidak tersedia' }} 
                            @if($pendaftaran->division) — {{ $pendaftaran->division->name }} @endif
                        </option>
                    @endforeach
                </select>
                @error('pendaftaran_id') 
                    <small class="error-text">{{ $message }}</small> 
                @enderror
            @endif
        </div>
    </section>

        <section class="form-card">
            <div class="section-heading"><h2>Informasi Selama Magang</h2><p>Divisi dan kegiatan dapat diperbarui oleh admin.</p></div>
            <div class="form-grid">
                <div class="form-group">
                    <label for="division_id">Divisi</label>
                    <select id="division_id" name="division_id" class="@error('division_id') is-invalid @enderror">
                        <option value="">{{ $alumni->isManual() ? '-- Pilih Divisi --' : '-- Gunakan Divisi dari Pendaftaran --' }}</option>
                        @foreach ($divisions as $division)
                            <option value="{{ $division->id }}" @selected((string) old('division_id', $alumni->division_id) === (string) $division->id)>{{ $division->name }}</option>
                        @endforeach
                    </select>
                    @error('division_id') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="current_activity">Aktivitas Saat Ini</label>
                    <input type="text" id="current_activity" name="current_activity" value="{{ old('current_activity', $alumni->current_activity) }}" placeholder="Contoh: Mahasiswa, Bekerja, Wirausaha" class="@error('current_activity') is-invalid @enderror">
                    @error('current_activity') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group full-width">
                    <label for="internship_activity">Saat Magang Mengerjakan Apa?</label>
                    <textarea id="internship_activity" name="internship_activity" rows="5" placeholder="Tuliskan pekerjaan, tugas, proyek, atau kegiatan selama magang." class="@error('internship_activity') is-invalid @enderror">{{ old('internship_activity', $alumni->internship_activity) }}</textarea>
                    @error('internship_activity') <small class="error-text">{{ $message }}</small> @enderror
                </div>
            </div>
        </section>

        <section class="form-card">
            <div class="section-heading"><h2>Foto dan Testimoni</h2><p>Perbarui informasi pendukung profil alumni.</p></div>
            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="photo">Ganti Foto Alumni</label>
                    <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="@error('photo') is-invalid @enderror">
                    @error('photo') <small class="error-text">{{ $message }}</small> @enderror
                    @if($alumni->photo)
                        <div class="current-photo">
                            <img src="{{ $alumni->photo_url }}" alt="{{ $alumni->display_name }}">
                            <span>Foto saat ini. Upload file baru jika ingin menggantinya.</span>
                        </div>
                    @endif
                </div>

                <div class="form-group full-width">
                    <label for="testimonial">Testimoni Alumni</label>
                    <textarea id="testimonial" name="testimonial" rows="6" placeholder="Tuliskan pengalaman atau kesan alumni selama mengikuti program magang." class="@error('testimonial') is-invalid @enderror">{{ old('testimonial', $alumni->testimonial) }}</textarea>
                    @error('testimonial') <small class="error-text">{{ $message }}</small> @enderror
                </div>
            </div>
        </section>

        <section class="form-card">
            <div class="section-heading"><h2>Status Tampilan</h2><p>Tentukan status aktif data alumni.</p></div>
            <div class="status-options">
                <label class="status-option">
                    <input type="radio" name="is_active" value="1" @checked((string) old('is_active', $alumni->is_active ? '1' : '0') === '1')>
                    <span><strong>Aktif</strong><small>Data alumni aktif dan dapat ditampilkan.</small></span>
                </label>
                <label class="status-option">
                    <input type="radio" name="is_active" value="0" @checked((string) old('is_active', $alumni->is_active ? '1' : '0') === '0')>
                    <span><strong>Nonaktif</strong><small>Data alumni tetap tersimpan tetapi berstatus nonaktif.</small></span>
                </label>
            </div>
            @error('is_active') <small class="error-text">{{ $message }}</small> @enderror
        </section>

        <div class="form-actions">
            <span class="fp-actions-note" id="fpActionsNote"></span>
            <a href="{{ route('admin.alumni.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
        </div>
    </div>
</div>

<style>
.alumni-form-page{max-width:1100px;margin:0 auto;padding:28px}.page-header{margin-bottom:26px}.back-link{display:inline-block;margin-bottom:18px;color:#64748b;font-size:14px;font-weight: 600;text-decoration:none}.back-link:hover{color:#2563eb}.eyebrow{margin:0 0 5px;color:#2563eb;font-size:11px;font-weight: 700;letter-spacing:.12em}.page-header h1{margin:0;color:#0f172a;font-size:28px;font-weight: 700}.page-header>p:last-child{margin:7px 0 0;color:#64748b;font-size:14px}.alert-error{display:flex;flex-direction:column;gap:3px;margin-bottom:20px;padding:16px 18px;color:#991b1b;background:#fef2f2;border:1px solid #fecaca;border-radius:14px}.alert-error span{font-size:13px}.form-card{margin-bottom:20px;padding:24px;background:#fff;border:1px solid #e2e8f0;border-radius:20px;box-shadow:0 10px 30px rgba(15,23,42,.04)}.section-heading{margin-bottom:22px}.section-heading h2{margin:0;color:#1e293b;font-size:17px;font-weight: 700}.section-heading p{margin:5px 0 0;color:#64748b;font-size:13px}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}.form-group{display:flex;flex-direction:column;gap:8px}.full-width{grid-column:1/-1}.form-group label{color:#334155;font-size:13px;font-weight: 700}.form-group label span{color:#dc2626}.form-group input,.form-group select,.form-group textarea{width:100%;box-sizing:border-box;padding:12px 14px;color:#1e293b;background:#fff;border:1px solid #cbd5e1;border-radius:11px;outline:0;font:inherit;transition:.2s}.form-group textarea{resize:vertical;line-height:1.6}.form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:#2563eb;box-shadow:0 0 0 4px rgba(37,99,235,.1)}.is-invalid{border-color:#dc2626!important}.error-text{color:#dc2626;font-size:12px;font-weight: 600}.help-text{color:#64748B;font-size:12px;line-height:1.5}.status-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.status-option{display:flex;gap:12px;align-items:flex-start;padding:16px;cursor:pointer;border:1px solid #e2e8f0;border-radius:14px}.status-option:hover{border-color:#93c5fd;background:#f8fbff}.status-option input{width:17px;height:17px;margin-top:2px}.status-option strong,.status-option small{display:block}.status-option strong{color:#334155;font-size:14px}.status-option small{margin-top:4px;color:#64748B;font-size:12px;line-height:1.5}.current-photo{display:flex;align-items:center;gap:12px;margin-top:10px;padding:10px;color:#64748b;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;font-size:12px;font-weight: 600}.current-photo img{width:58px;height:58px;object-fit:cover;border-radius:10px;border:1px solid #e2e8f0}.form-actions{display:flex;justify-content:flex-end;gap:12px;padding-top:4px}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 18px;border-radius:11px;font-size:13px;font-weight: 700;text-decoration:none;cursor:pointer}.btn-secondary{color:#475569;background:#fff;border:1px solid #cbd5e1}.btn-primary{color:#fff;border:1px solid #2563eb;background:var(--ds-gradient);box-shadow:0 10px 20px rgba(37,99,235,.18)}@media(max-width:768px){.alumni-form-page{padding:18px}.form-grid,.status-options{grid-template-columns:1fr}.full-width{grid-column:auto}.form-actions{flex-direction:column-reverse}.btn{width:100%}}
</style>


@endsection
