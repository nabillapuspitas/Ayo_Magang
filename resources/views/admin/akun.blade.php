@extends('layouts.admin')

@section('title', 'Kelola Akun')

@section('page-title', 'Kelola Akun')

@section('content')

<style>

/* =========================================================
   KELOLA AKUN (PERBAIKAN NO. 10)
========================================================= */

.akun-page {
    min-height: calc(100vh - 76px);
    padding: 26px 32px 42px;
    background: linear-gradient(180deg, #f8fafc 0%, #f4f7fb 100%);
}

.akun-container {
    width: 100%;
    max-width: 1380px;
    margin: 0 auto;
}

.akun-hero {
    margin-bottom: 18px;
}

.akun-eyebrow {
    color: #2563eb;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
}

.akun-title {
    margin: 4px 0 0;
    color: #0f172a;
    font-size: 24px;
    font-weight: 700;
}

.akun-description {
    margin: 6px 0 0;
    color: #64748b;
    font-size: 13px;
}

.akun-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 18px;
}

.akun-stat {
    padding: 16px 18px;
    border: 1px solid #dfe7f0;
    border-radius: 14px;
    background: #ffffff;
}

.akun-stat-value {
    color: #0f172a;
    font-size: 24px;
    font-weight: 700;
}

.akun-stat-label {
    color: #64748b;
    font-size: 12px;
}

.akun-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 340px;
    gap: 18px;
    align-items: start;
}

.akun-card {
    overflow: hidden;
    border: 1px solid #dfe7f0;
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 5px 18px rgba(15, 23, 42, .03);
}

.akun-card-header {
    padding: 15px 18px;
    border-bottom: 1px solid #edf1f5;
}

.akun-card-title {
    margin: 0;
    color: #26364f;
    font-size: 15px;
    font-weight: 700;
}

.akun-card-subtitle {
    margin: 4px 0 0;
    color: #64748b;
    font-size: 13px;
}

.akun-card-body {
    padding: 16px 18px;
}

.akun-filter {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    padding: 14px 18px;
    border-bottom: 1px solid #edf1f5;
    background: #fbfcfe;
}

.akun-filter input,
.akun-filter select,
.akun-field input {
    height: 38px;
    padding: 0 10px;
    border: 1px solid #d7e0ea;
    border-radius: 9px;
    background: #ffffff;
    color: #334155;
    font-family: var(--ds-font);
    font-size: 12px;
}

.akun-filter input {
    flex: 1 1 220px;
}

.akun-btn {
    height: 38px;
    padding: 0 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid transparent;
    border-radius: 9px;
    font-family: var(--ds-font);
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.akun-btn.primary { background: #2563eb; color: #ffffff; }
.akun-btn.light { background: #ffffff; border-color: #d7e0ea; color: #475569; }
.akun-btn.danger { height: 32px; padding: 0 12px; background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
.akun-btn.block { width: 100%; margin-top: 6px; }

.akun-table-wrap {
    overflow-x: auto;
}

.akun-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}

.akun-table th {
    padding: 11px 14px;
    background: #f8fafc;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
    text-align: left;
    white-space: nowrap;
}

.akun-table td {
    padding: 12px 14px;
    border-top: 1px solid #f1f5f9;
    color: #334155;
    vertical-align: middle;
}

.akun-name {
    min-width: 150px;
    color: #0f172a;
    font-weight: 700;
}

.akun-email {
    color: #64748b;
    font-size: 11px;
}

.akun-chip {
    display: inline-block;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.akun-chip.admin { background: #EFF6FF; color: #0F3D7A; }
.akun-chip.super { background: linear-gradient(135deg, #0B3A78, #2563EB); color: #FFFFFF; }
.akun-row-actions { display: inline-flex; flex-direction: column; align-items: flex-end; gap: 6px; }
.akun-row-actions .akun-btn { white-space: nowrap; }
.akun-level-form { margin: 0; }
.akun-btn.level { gap: 5px; height: 32px; padding: 0 11px; font-size: 11.5px; background: #EFF6FF; color: #1D4ED8; border: 1px solid #DBEAFE; }
.akun-btn.level:hover { background: #DBEAFE; }
.akun-level-pilihan { display: grid; gap: 8px; }
.akun-level-opsi { display: flex; gap: 10px; align-items: flex-start; padding: 10px 12px; border: 1.5px solid #E6EBF3; border-radius: 14px; cursor: pointer; }
.akun-level-opsi:has(input:checked) { border-color: #2563EB; background: #EFF6FF; }
.akun-field .akun-level-opsi input { width: 16px; height: 16px; flex: 0 0 16px; margin: 3px 0 0; padding: 0; accent-color: #2563EB; box-shadow: none; }
.akun-field label.akun-level-opsi { display: flex !important; flex-direction: row; align-items: flex-start; font-weight: 400; margin: 0; }
.akun-level-opsi b { display: block; color: #0F172A; font-size: 13.5px; }
.akun-level-opsi small { display: block; margin-top: 2px; color: #64748B; font-size: 12px; line-height: 1.45; }
.akun-chip.peserta { background: #f1f5f9; color: #475569; }
.akun-chip.ok { background: #f0fdf4; color: #15803d; }
.akun-chip.warn { background: #fff7ed; color: #c2410c; }

.akun-field {
    margin-bottom: 12px;
}

.akun-field label {
    display: block;
    margin-bottom: 5px;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
}

.akun-field input {
    width: 100%;
}

.akun-error {
    margin-top: 4px;
    color: #b91c1c;
    font-size: 11px;
}

.akun-flash {
    margin-bottom: 14px;
    padding: 12px 14px;
    border-radius: 10px;
    font-size: 12px;
}

.akun-flash.success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
.akun-flash.error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }

.akun-empty {
    padding: 28px 18px;
    color: #64748b;
    font-size: 13px;
    text-align: center;
}

.akun-pagination {
    padding: 12px 18px;
    border-top: 1px solid #edf1f5;
}

.akun-pagination .pagination {
    display: flex;
    gap: 8px;
    margin: 0;
    padding: 0;
    list-style: none;
    font-size: 12px;
}

.akun-pagination .pagination a,
.akun-pagination .pagination span {
    display: inline-block;
    padding: 6px 12px;
    border: 1px solid #d7e0ea;
    border-radius: 8px;
    color: #475569;
    text-decoration: none;
}

.akun-pagination .pagination .disabled span {
    color: #cbd5e1;
}

.akun-note {
    margin-top: 10px;
    color: #64748B;
    font-size: 11px;
    line-height: 1.6;
}

/* Modal konfirmasi hapus */
.akun-modal {
    position: fixed;
    inset: 0;
    z-index: 1000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15, 23, 42, .45);
}

.akun-modal.show { display: flex; }

.akun-modal-box {
    width: 100%;
    max-width: 420px;
    padding: 22px;
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 20px 24px rgba(15, 23, 42, .25);
}

.akun-modal-title {
    margin: 0;
    color: #0f172a;
    font-size: 16px;
    font-weight: 700;
}

.akun-modal-text {
    margin: 8px 0 0;
    color: #475569;
    font-size: 13px;
    line-height: 1.6;
}

.akun-modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 18px;
}

@media (max-width: 1100px) {
    .akun-grid { grid-template-columns: 1fr; }
}

@media (max-width: 640px) {
    .akun-page { padding: 18px 14px 32px; }
    .akun-stats { grid-template-columns: 1fr; }
}

</style>

<div class="akun-page">

    <div class="akun-container">

        @include('partials.panel-banner', [
            'kicker' => 'Kelola Akun',
            'judul' => 'Akun pengguna portal magang',
            'deskripsi' => 'Khusus Super Admin: kelola akun peserta, Admin, dan Super Admin, termasuk mengubah level akun pengelola.',
            'aksi' => [
                ['label' => 'Tambah Akun Pengelola', 'url' => '#tambah-admin', 'utama' => true, 'ikon' => 'plus'],
            ],
        ])

        <section class="akun-hero">
            <div class="akun-eyebrow">Admin</div>
            <h1 class="akun-title">Kelola Akun</h1>
            <p class="akun-description">
                Lihat daftar akun, tambah akun admin baru, dan hapus akun yang tidak dipakai
                tanpa harus mengubah database secara langsung.
            </p>
        </section>

        @if(session('success'))
            <div class="akun-flash success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="akun-flash error">{{ session('error') }}</div>
        @endif

        <div class="akun-stats">
            <div class="akun-stat">
                <div class="akun-stat-value">{{ $totalAdmin }}</div>
                <div class="akun-stat-label">Akun Pengelola ({{ $totalSuperAdmin }} Super Admin)</div>
            </div>
            <div class="akun-stat">
                <div class="akun-stat-value">{{ $totalPeserta }}</div>
                <div class="akun-stat-label">Akun Peserta</div>
            </div>
            <div class="akun-stat">
                <div class="akun-stat-value">{{ $totalBelumVerifikasi }}</div>
                <div class="akun-stat-label">Peserta Belum Verifikasi Email</div>
            </div>
        </div>

        <div class="akun-grid">

            {{-- ================= DAFTAR AKUN ================= --}}
            <section class="akun-card">

                <div class="akun-card-header">
                    <h2 class="akun-card-title">Daftar Akun</h2>
                    <p class="akun-card-subtitle">
                        Menampilkan {{ $akun->total() }} akun.
                    </p>
                </div>

                <form method="GET" action="{{ route('admin.akun') }}" class="akun-filter">
                    <input
                        type="search"
                        name="q"
                        value="{{ $filters['q'] }}"
                        placeholder="Cari nama, email, NIM, atau NISN"
                    >

                    <select name="role">
                        <option value="">Semua jenis akun</option>
                        <option value="superadmin" @selected($filters['role'] === 'superadmin')>Super Admin</option>
                        <option value="admin" @selected($filters['role'] === 'admin')>Admin</option>
                        <option value="mahasiswa" @selected($filters['role'] === 'mahasiswa')>Mahasiswa</option>
                        <option value="siswa_smk" @selected($filters['role'] === 'siswa_smk')>Siswa SMK</option>
                    </select>

                    <button type="submit" class="akun-btn primary">Cari</button>

                    @if($filters['q'] !== '' || $filters['role'])
                        <a href="{{ route('admin.akun') }}" class="akun-btn light">Reset</a>
                    @endif
                </form>

                @if($akun->isEmpty())

                    <div class="akun-empty">
                        Tidak ada akun yang sesuai.
                    </div>

                @else

                    <div class="akun-table-wrap">

                        <table class="akun-table">

                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Jenis</th>
                                    <th>NIM / NISN</th>
                                    <th>Email</th>
                                    <th>Pendaftaran</th>
                                    <th>Dibuat</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($akun as $item)

                                    <tr>

                                        <td>
                                            <div class="akun-name">
                                                {{ $item->name }}
                                                @if($item->id === auth()->id())
                                                    <span class="akun-chip ok">Anda</span>
                                                @endif
                                            </div>
                                            <div class="akun-email">{{ $item->email }}</div>
                                        </td>

                                        <td>
                                            <span class="akun-chip {{ $item->isSuperAdmin() ? 'super' : ($item->isAdmin() ? 'admin' : 'peserta') }}">
                                                {{ $item->roleLabel() }}
                                            </span>
                                        </td>

                                        <td>{{ $item->isAdmin() ? '-' : ($item->nomorIdentitas() ?: '-') }}</td>

                                        <td>
                                            @if($item->email_verified_at)
                                                <span class="akun-chip ok">Terverifikasi</span>
                                            @else
                                                <span class="akun-chip warn">Belum verifikasi</span>
                                            @endif
                                        </td>

                                        <td>{{ $item->isAdmin() ? '-' : $item->pendaftarans_count }}</td>

                                        <td>{{ $item->created_at?->format('d/m/Y') ?? '-' }}</td>

                                        <td style="text-align:right;">
                                            @if($item->id !== auth()->id())
                                                <div class="akun-row-actions">
                                                @if($item->isAdmin())
                                                    <form method="POST" action="{{ route('admin.akun.level', $item) }}" class="akun-level-form">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="level" value="{{ $item->isSuperAdmin() ? 'admin' : 'superadmin' }}">
                                                        <button type="submit" class="akun-btn level" title="{{ $item->isSuperAdmin() ? 'Ubah level menjadi Admin' : 'Ubah level menjadi Super Admin' }}">
                                                            @if($item->isSuperAdmin())
                                                                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M6 13l6 6 6-6"/></svg> Jadikan Admin
                                                            @else
                                                                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg> Jadikan Super Admin
                                                            @endif
                                                        </button>
                                                    </form>
                                                    <button type="button" class="akun-btn level" data-reset-url="{{ route('admin.akun.password', $item) }}" data-reset-nama="{{ $item->name }}">
                                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg> Reset Password
                                                    </button>
                                                @endif
                                                @if(! $item->isAdmin() && ! $item->email_verified_at)
                                                    <form method="POST" action="{{ route('admin.akun.verifikasi', $item) }}" class="akun-level-form">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" class="akun-btn level" title="Aktifkan akun tanpa verifikasi">
                                                            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg> Aktifkan
                                                        </button>
                                                    </form>
                                                @endif
                                                <button
                                                    type="button"
                                                    class="akun-btn danger"
                                                    data-hapus-url="{{ route('admin.akun.destroy', $item) }}"
                                                    data-hapus-nama="{{ $item->name }}"
                                                    data-hapus-jumlah="{{ $item->pendaftarans_count }}"
                                                >
                                                    Hapus
                                                </button>
                                                </div>
                                            @endif
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    @if($akun->hasPages())
                        <div class="akun-pagination">
                            {{ $akun->links('pagination::simple-default') }}
                        </div>
                    @endif

                @endif

            </section>


            {{-- ================= TAMBAH ADMIN ================= --}}
            <section class="akun-card" id="tambah-admin">

                <div class="akun-card-header">
                    <h2 class="akun-card-title">Tambah Akun Pengelola</h2>
                    <p class="akun-card-subtitle">
                        Akun Admin atau Super Admin baru langsung aktif tanpa verifikasi email.
                    </p>
                </div>

                <div class="akun-card-body">

                    <form method="POST" action="{{ route('admin.akun.store') }}">
                        @csrf

                        <div class="akun-field">
                            <label for="name">Nama</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name', 'tambahAdmin')
                                <div class="akun-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="akun-field">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email', 'tambahAdmin')
                                <div class="akun-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="akun-field">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" required>
                            @error('password', 'tambahAdmin')
                                <div class="akun-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="akun-field">
                            <label for="password_confirmation">Ulangi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" required>
                        </div>

                        <div class="akun-field">
                            <label>Level Akun</label>
                            <div class="akun-level-pilihan">
                                <label class="akun-level-opsi">
                                    <input type="radio" name="level" value="admin" @checked(old('level', 'admin') === 'admin')>
                                    <span><b>Admin</b><small>Verifikasi pendaftaran, kelola divisi, alumni, notifikasi, laporan</small></span>
                                </label>
                                <label class="akun-level-opsi">
                                    <input type="radio" name="level" value="superadmin" @checked(old('level') === 'superadmin')>
                                    <span><b>Super Admin</b><small>Semua hak Admin + kelola akun admin & pengaturan sistem</small></span>
                                </label>
                            </div>
                            @error('level', 'tambahAdmin')
                                <div class="akun-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="akun-btn primary block">
                            Tambah Akun
                        </button>

                        <p class="akun-note">
                            Akun peserta dibuat sendiri oleh peserta melalui halaman registrasi.
                        </p>
                    </form>

                </div>

            </section>

        </div>

    </div>

</div>


{{-- ================= MODAL RESET PASSWORD ================= --}}
<div class="akun-modal {{ $errors->resetPassword->any() ? 'show' : '' }}" id="resetModal" role="dialog" aria-modal="true" aria-labelledby="resetJudul">
    <div class="akun-modal-box">
        <h3 class="akun-modal-title" id="resetJudul">Reset password</h3>
        <p class="akun-modal-text" id="resetTeks" style="margin-bottom:14px">Buat password baru untuk akun pengelola ini.</p>

        <form method="POST" id="resetForm" action="{{ old('reset_url') }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="reset_url" id="resetUrl" value="{{ old('reset_url') }}">

            <div class="akun-field">
                <label for="reset_password">Password baru</label>
                <input type="password" id="reset_password" name="password" minlength="8" autocomplete="new-password" required>
                @error('password', 'resetPassword')
                    <div class="akun-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="akun-field">
                <label for="reset_password_confirmation">Ulangi password baru</label>
                <input type="password" id="reset_password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" required>
            </div>

            <div class="akun-modal-actions">
                <button type="button" class="akun-btn light" id="resetBatal">Batal</button>
                <button type="submit" class="akun-btn primary">Simpan Password</button>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL KONFIRMASI HAPUS ================= --}}
<div class="akun-modal" id="hapusModal" role="dialog" aria-modal="true" aria-labelledby="hapusJudul">
    <div class="akun-modal-box">
        <h3 class="akun-modal-title" id="hapusJudul">Hapus akun?</h3>
        <p class="akun-modal-text" id="hapusTeks"></p>

        <form method="POST" id="hapusForm">
            @csrf
            @method('DELETE')

            <div class="akun-modal-actions">
                <button type="button" class="akun-btn light" id="hapusBatal">Batal</button>
                <button type="submit" class="akun-btn primary" style="background:#dc2626;">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('hapusModal');
    const form = document.getElementById('hapusForm');
    const teks = document.getElementById('hapusTeks');

    document.querySelectorAll('[data-hapus-url]').forEach(function (button) {
        button.addEventListener('click', function () {
            const jumlah = parseInt(button.dataset.hapusJumlah || '0', 10);

            form.action = button.dataset.hapusUrl;
            teks.textContent = 'Akun "' + button.dataset.hapusNama + '" akan dihapus permanen.' +
                (jumlah > 0
                    ? ' ' + jumlah + ' data pendaftaran milik akun ini juga ikut terhapus.'
                    : '');

            modal.classList.add('show');
        });
    });

    const resetModal = document.getElementById('resetModal');
    const resetForm = document.getElementById('resetForm');

    document.querySelectorAll('[data-reset-url]').forEach(function (button) {
        button.addEventListener('click', function () {
            resetForm.reset();
            resetForm.action = button.dataset.resetUrl;
            document.getElementById('resetUrl').value = button.dataset.resetUrl;
            document.getElementById('resetTeks').textContent =
                'Buat password baru untuk akun "' + button.dataset.resetNama + '". Minimal 8 karakter.';
            resetModal.classList.add('show');
            setTimeout(function () { document.getElementById('reset_password').focus(); }, 50);
        });
    });

    document.getElementById('resetBatal').addEventListener('click', function () {
        resetModal.classList.remove('show');
    });

    resetModal.addEventListener('click', function (event) {
        if (event.target === resetModal) {
            resetModal.classList.remove('show');
        }
    });

    document.getElementById('hapusBatal').addEventListener('click', function () {
        modal.classList.remove('show');
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.classList.remove('show');
        }
    });
});
</script>

@endsection
