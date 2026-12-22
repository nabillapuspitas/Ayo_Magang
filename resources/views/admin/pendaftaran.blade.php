@extends('layouts.admin')

@section('title', 'Pendaftaran Magang')

@section('page-title', 'Pendaftaran Magang')

@section('admin-content')

@php
    /*
    |--------------------------------------------------------------------------
    | STATISTIK PENDAFTARAN
    |--------------------------------------------------------------------------
    |
    | Statistik dihitung langsung dari data pendaftaran yang tersedia.
    | Dengan begitu tidak perlu mengubah controller hanya untuk
    | menambahkan statistik status baru.
    |
    */

    $totalPendaftaran = $pendaftarans->count();

    $pendaftaranVerifikasi = $pendaftarans
        ->where('status', 'verifikasi')
        ->count();

    $pendaftaranPerluPerbaikan = $pendaftarans
        ->where('status', 'perlu_perbaikan')
        ->count();

    $pendaftaranDiterima = $pendaftarans
        ->where('status', 'diterima')
        ->count();

    $pendaftaranSelesai = $pendaftarans
        ->where('status', 'selesai')
        ->count();

    $pendaftaranDitolak = $pendaftarans
        ->where('status', 'ditolak')
        ->count();
@endphp


<style>

/* =========================================================
   PENDAFTARAN MAGANG
========================================================= */

.pendaftaran-page {
    width: 100%;
}


/* =========================================================
   HEADER
========================================================= */

.pendaftaran-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 24px;
}

.pendaftaran-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 8px;
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
}

.pendaftaran-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, .10);
}

.pendaftaran-title {
    margin: 0;
    color: #172033;
    font-size: 25px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.pendaftaran-description {
    margin: 8px 0 0;
    color: #7d8798;
    font-size: 11px;
    line-height: 1.6;
}


/* =========================================================
   STATISTICS
========================================================= */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 25px;
}

.stat-card {
    position: relative;
    overflow: hidden;
    min-height: 135px;
    padding: 17px;
    border: 1px solid #e5e9f0;
    border-radius: 15px;
    background: #ffffff;
    box-shadow: 0 5px 20px rgba(15, 23, 42, .025);
    transition: all .2s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(15, 23, 42, .06);
}

.stat-card::after {
    content: "";
    position: absolute;
    right: -40px;
    bottom: -50px;
    width: 115px;
    height: 115px;
    border-radius: 50%;
    background: var(--stat-soft);
    display: none;
}

.stat-top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.stat-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: var(--stat-soft);
    color: var(--stat-color);
}

.stat-icon svg {
    width: 18px;
    height: 18px;
}

.stat-badge {
    padding: 5px 8px;
    border-radius: 999px;
    background: var(--stat-soft);
    color: var(--stat-color);
    font-size: 11px;
    font-weight: 700;
}

.stat-number {
    position: relative;
    z-index: 1;
    margin-top: 16px;
    color: #172033;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.stat-label {
    position: relative;
    z-index: 1;
    margin-top: 6px;
    color: #8791a2;
    font-size: 12px;
    font-weight: 700;
}


/* =========================================================
   CARD
========================================================= */

.pendaftaran-card {
    overflow: hidden;
    border: 1px solid #e4e8ef;
    border-radius: 15px;
    background: #ffffff;
    box-shadow: 0 5px 20px rgba(15, 23, 42, .025);
}

.pendaftaran-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 18px 19px;
    border-bottom: 1px solid #edf0f4;
}

.card-title {
    margin: 0;
    color: #202b3d;
    font-size: 16px;
    font-weight: 700;
}

.card-description {
    margin: 4px 0 0;
    color: #9aa3b2;
    font-size: 12px;
}


/* =========================================================
   TABLE
========================================================= */

.table-container {
    overflow-x: auto;
}

.pendaftaran-table {
    width: 100%;
    border-collapse: collapse;
}

.pendaftaran-table thead {
    background: #fafbfc;
}

.pendaftaran-table th {
    padding: 12px 17px;
    border-bottom: 1px solid #e8ecf1;
    color: #929baa;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .055em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.pendaftaran-table td {
    padding: 14px 17px;
    border-bottom: 1px solid #f0f2f5;
    color: #4e5b6f;
    font-size: 12px;
    vertical-align: middle;
}

.pendaftaran-table tbody tr {
    transition: background .15s ease;
}

.pendaftaran-table tbody tr:hover {
    background: #fbfcff;
}

.pendaftaran-table tbody tr:last-child td {
    border-bottom: none;
}


/* =========================================================
   PESERTA
========================================================= */

.participant {
    display: flex;
    align-items: center;
    gap: 9px;
}

.participant-avatar {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border: 1px solid #dbe7fa;
    border-radius: 10px;
    background: #eef5ff;
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
}

.participant-name {
    display: block;
    color: #263247;
    font-size: 12px;
    font-weight: 700;
}

.participant-email {
    display: block;
    max-width: 180px;
    margin-top: 3px;
    overflow: hidden;
    color: #9aa3b2;
    font-size: 11px;
    text-overflow: ellipsis;
    white-space: nowrap;
}


/* =========================================================
   STATUS
========================================================= */

.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.status-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
}


/* VERIFIKASI */

.status-verifikasi {
    background: #fff8e6;
    color: #b77900;
}

.status-verifikasi .status-dot {
    background: #f59e0b;
}


/* PERLU PERBAIKAN */

.status-perbaikan {
    background: #fff4e8;
    color: #c2410c;
}

.status-perbaikan .status-dot {
    background: #f97316;
}


/* DITERIMA */

.status-diterima {
    background: #edf9f1;
    color: #15803d;
}

.status-diterima .status-dot {
    background: #22c55e;
}


/* SELESAI */

.status-selesai {
    background: #eff6ff;
    color: #2563eb;
}

.status-selesai .status-dot {
    background: #3b82f6;
}


/* DITOLAK */

.status-ditolak {
    background: #fff0f0;
    color: #c62828;
}

.status-ditolak .status-dot {
    background: #ef4444;
}


/* =========================================================
   ACTION
========================================================= */

.action-button {
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 32px;
    padding: 0 11px;
    border: 1px solid #dbe7fa;
    border-radius: 8px;
    background: #f8fbff;
    color: #2563eb;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    transition: all .18s ease;
}

.action-button:hover {
    border-color: #93c5fd;
    background: #eff6ff;
}


/* =========================================================
   EMPTY
========================================================= */

.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 260px;
    padding: 30px;
    text-align: center;
}

.empty-icon {
    width: 56px;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 13px;
    border-radius: 16px;
    background: #f8fafc;
    color: #64748B;
}

.empty-icon svg {
    width: 24px;
    height: 24px;
}

.empty-title {
    color: #334155;
    font-size: 12px;
    font-weight: 700;
}

.empty-description {
    margin-top: 5px;
    color: #9aa3b2;
    font-size: 12px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1400px) {

    .stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }

}

@media (max-width: 800px) {

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .pendaftaran-header {
        align-items: flex-start;
        flex-direction: column;
    }

}

@media (max-width: 500px) {

    .stats-grid {
        grid-template-columns: 1fr;
    }

}


/* =========================================================
   PERBAIKAN: FILTER & KOLOM DITEMPATKAN OLEH
========================================================= */

.pendaftaran-filter {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
    gap: 10px;
    align-items: end;
    padding: 16px 20px;
    border-bottom: 1px solid #edf1f5;
    background: #fbfcfe;
}

.pendaftaran-filter label {
    display: block;
    margin-bottom: 5px;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
}

.pendaftaran-filter input,
.pendaftaran-filter select {
    width: 100%;
    height: 38px;
    padding: 0 10px;
    border: 1px solid #d7e0ea;
    border-radius: 9px;
    background: #ffffff;
    color: #334155;
    font-family: var(--ds-font);
    font-size: 12px;
}

.pendaftaran-filter > div:first-child {
    grid-column: span 2;
}

.pendaftaran-filter-actions {
    display: flex;
    gap: 8px;
}

.pendaftaran-filter-actions button,
.pendaftaran-filter-actions a {
    flex: 1;
    justify-content: center;
}

@media (max-width: 640px) {
    .pendaftaran-filter > div:first-child {
        grid-column: auto;
    }
}

.pendaftaran-filter-actions button,
.pendaftaran-filter-actions a {
    height: 38px;
    padding: 0 14px;
    display: inline-flex;
    align-items: center;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
}

.pendaftaran-filter-actions button {
    border: 0;
    background: #2563eb;
    color: #ffffff;
}

.pendaftaran-filter-actions a {
    border: 1px solid #d7e0ea;
    background: #ffffff;
    color: #475569;
}

.placement-chip {
    display: inline-block;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.placement-chip.sistem { background: #eff6ff; color: #1d4ed8; }
.placement-chip.sekretariat { background: #EFF6FF; color: #0F3D7A; }
.placement-chip.menunggu { background: #fff7ed; color: #c2410c; }

.filter-result-info {
    padding: 10px 20px;
    color: #64748b;
    font-size: 12px;
}


</style>


<div class="pendaftaran-page">

    @php
        $perluTindakanBanner = $pendaftarans->whereIn('status', ['verifikasi', 'perlu_perbaikan'])->count();
        $menungguPenempatanBanner = $pendaftarans->whereNull('division_id')->whereIn('status', ['verifikasi', 'perlu_perbaikan'])->count();
        $belumSertifikatBanner = $pendaftarans->filter->menungguSertifikat()->count();
    @endphp
    @include('partials.panel-banner', [
        'kicker' => 'Administrasi Magang',
        'judul' => 'Verifikasi pendaftaran peserta',
        'deskripsi' => 'Periksa berkas, tetapkan divisi bila diserahkan ke Sekretariat, lalu putuskan status pendaftaran.',
        'stats' => [
            ['nilai' => $perluTindakanBanner, 'label' => 'Perlu tindakan', 'sorot' => $perluTindakanBanner > 0],
            ['nilai' => $menungguPenempatanBanner, 'label' => 'Menunggu penempatan'],
            ['nilai' => $belumSertifikatBanner, 'label' => 'Belum ada sertifikat', 'sorot' => $belumSertifikatBanner > 0],
        ],
        'aksi' => [
            ['label' => 'Lihat yang menunggu', 'url' => route('admin.pendaftaran', ['status' => 'verifikasi']), 'utama' => true, 'ikon' => 'panah'],
            ['label' => 'Penempatan Sekretariat', 'url' => route('admin.pendaftaran', ['division_id' => 'belum']), 'ikon' => 'saring'],
        ],
    ])


    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <div class="pendaftaran-header">

        <div>

            <div class="pendaftaran-eyebrow">

                <span class="pendaftaran-eyebrow-dot"></span>

                Administrasi Magang

            </div>


            <h1 class="pendaftaran-title">
                Pendaftaran Magang
            </h1>


            <p class="pendaftaran-description">
                Pantau dan kelola seluruh proses pendaftaran peserta magang.
            </p>

        </div>

    </div>



    {{-- =========================================================
         STATISTIK
    ========================================================== --}}

    <div class="stats-grid">


        {{-- TOTAL PENDAFTARAN --}}

        <div
            class="stat-card"
            style="
                --stat-color:#2563eb;
                --stat-soft:#eff6ff;
            "
        >

            <div class="stat-top">

                <div class="stat-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    >
                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <path d="M8 8h8"/>
                        <path d="M8 12h8"/>
                        <path d="M8 16h5"/>
                    </svg>

                </div>

                <span class="stat-badge">
                    Total
                </span>

            </div>


            <div class="stat-number">
                {{ $totalPendaftaran }}
            </div>


            <div class="stat-label">
                Total Pendaftaran
            </div>

        </div>



        {{-- MENUNGGU VERIFIKASI --}}

        <div
            class="stat-card"
            style="
                --stat-color:#d97706;
                --stat-soft:#fff8e8;
            "
        >

            <div class="stat-top">

                <div class="stat-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    >
                        <circle cx="12" cy="12" r="8"/>
                        <path d="M12 8v4l2.5 2"/>
                    </svg>

                </div>

                <span class="stat-badge">
                    Menunggu
                </span>

            </div>


            <div class="stat-number">
                {{ $pendaftaranVerifikasi }}
            </div>


            <div class="stat-label">
                Menunggu Verifikasi
            </div>

        </div>



        {{-- PERLU PERBAIKAN --}}

        <div
            class="stat-card"
            style="
                --stat-color:#ea580c;
                --stat-soft:#fff4e8;
            "
        >

            <div class="stat-top">

                <div class="stat-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M12 3a9 9 0 1 0 9 9"/>
                        <path d="M21 3v6h-6"/>
                    </svg>

                </div>

                <span class="stat-badge">
                    Perbaikan
                </span>

            </div>


            <div class="stat-number">
                {{ $pendaftaranPerluPerbaikan }}
            </div>


            <div class="stat-label">
                Perlu Perbaikan
            </div>

        </div>



        {{-- SEDANG MAGANG --}}

        <div
            class="stat-card"
            style="
                --stat-color:#16a34a;
                --stat-soft:#effaf2;
            "
        >

            <div class="stat-top">

                <div class="stat-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="m5 12 4 4L19 6"/>
                    </svg>

                </div>

                <span class="stat-badge">
                    Aktif
                </span>

            </div>


            <div class="stat-number">
                {{ $pendaftaranDiterima }}
            </div>


            <div class="stat-label">
                Sedang Magang
            </div>

        </div>



        {{-- SELESAI MAGANG --}}

        <div
            class="stat-card"
            style="
                --stat-color:#2563eb;
                --stat-soft:#eff6ff;
            "
        >

            <div class="stat-top">

                <div class="stat-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>

                </div>

                <span class="stat-badge">
                    Selesai
                </span>

            </div>


            <div class="stat-number">
                {{ $pendaftaranSelesai }}
            </div>


            <div class="stat-label">
                Selesai Magang
            </div>

        </div>



        {{-- DITOLAK --}}

        <div
            class="stat-card"
            style="
                --stat-color:#dc2626;
                --stat-soft:#fff1f1;
            "
        >

            <div class="stat-top">

                <div class="stat-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    >
                        <circle cx="12" cy="12" r="8"/>
                        <path d="M9 9l6 6"/>
                        <path d="m15 9-6 6"/>
                    </svg>

                </div>

                <span class="stat-badge">
                    Ditolak
                </span>

            </div>


            <div class="stat-number">
                {{ $pendaftaranDitolak }}
            </div>


            <div class="stat-label">
                Pendaftaran Ditolak
            </div>

        </div>


    </div>



    {{-- =========================================================
         TABEL PENDAFTARAN
    ========================================================== --}}

    <div class="pendaftaran-card">


        <div class="pendaftaran-card-header">

            <div>

                <h2 class="card-title">
                    Daftar Pendaftaran
                </h2>

                <p class="card-description">
                    Seluruh data peserta yang melakukan pendaftaran magang.
                </p>

            </div>

        </div>


        {{-- FILTER (PERBAIKAN: Gambar 33) --}}
        <form
            method="GET"
            action="{{ route('admin.pendaftaran') }}"
            class="pendaftaran-filter"
        >

            <div>
                <label for="q">Cari</label>
                <input
                    type="search"
                    id="q"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Nama, email, instansi, NIM/NISN"
                >
            </div>

            <div>
                <label for="f_status">Status</label>
                <select id="f_status" name="status">
                    <option value="">Semua status</option>
                    @foreach([
                        'verifikasi' => 'Menunggu Verifikasi',
                        'perlu_perbaikan' => 'Perlu Perbaikan',
                        'diterima' => 'Diterima',
                        'selesai' => 'Selesai',
                        'belum_sertifikat' => 'Belum ada sertifikat',
                        'ditolak' => 'Ditolak',
                    ] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="f_divisi">Divisi</label>
                <select id="f_divisi" name="division_id">
                    <option value="">Semua divisi</option>
                    <option value="belum" @selected(($filters['division_id'] ?? '') === 'belum')>Belum ditempatkan</option>
                    @foreach($divisions as $divisi)
                        <option value="{{ $divisi->id }}" @selected((string) ($filters['division_id'] ?? '') === (string) $divisi->id)>{{ $divisi->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="f_oleh">Ditempatkan Oleh</label>
                <select id="f_oleh" name="ditempatkan_oleh">
                    <option value="">Semua</option>
                    <option value="sistem" @selected(($filters['ditempatkan_oleh'] ?? '') === 'sistem')>Sistem</option>
                    <option value="sekretariat" @selected(($filters['ditempatkan_oleh'] ?? '') === 'sekretariat')>Sekretariat</option>
                </select>
            </div>

            <div>
                <label for="f_mulai">Dari Tanggal</label>
                <input type="date" id="f_mulai" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}">
            </div>

            <div>
                <label for="f_akhir">Sampai Tanggal</label>
                <input type="date" id="f_akhir" name="tanggal_akhir" value="{{ $filters['tanggal_akhir'] ?? '' }}">
            </div>

            <div class="pendaftaran-filter-actions">
                <button type="submit">Terapkan</button>
                @if(array_filter($filters ?? []))
                    <a href="{{ route('admin.pendaftaran') }}">Reset</a>
                @endif
            </div>

        </form>

        @if(array_filter($filters ?? []))
            <div class="filter-result-info">
                Menampilkan {{ $daftarPendaftaran->count() }} dari {{ $pendaftarans->count() }} pendaftaran.
            </div>
        @endif




        @if($daftarPendaftaran->isEmpty())


            <div class="empty-state">

                <div class="empty-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    >
                        <rect x="5" y="3" width="14" height="18" rx="2"/>
                        <path d="M9 8h6"/>
                        <path d="M9 12h6"/>
                        <path d="M9 16h3"/>
                    </svg>

                </div>


                <div class="empty-title">
                    {{ array_filter($filters ?? []) ? 'Tidak Ada Data yang Sesuai' : 'Belum Ada Pendaftaran' }}
                </div>


                <div class="empty-description">
                    {{ array_filter($filters ?? []) ? 'Coba ubah kata kunci atau filter.' : 'Belum terdapat peserta yang melakukan pendaftaran magang.' }}
                </div>

            </div>


        @else


            <div class="table-container">

                <table class="pendaftaran-table">


                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Peserta</th>

                            <th>Divisi</th>

                            <th>Ditempatkan Oleh</th>

                            <th>Status</th>

                            <th>Tanggal Daftar</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>


                        @foreach($daftarPendaftaran as $index => $pendaftaran)

                            <tr>


                                {{-- NOMOR --}}

                                <td>
                                    {{ $index + 1 }}
                                </td>



                                {{-- PESERTA --}}

                                <td>

                                    <div class="participant">

                                        <div class="participant-avatar">

                                            {{
                                                strtoupper(
                                                    substr(
                                                        $pendaftaran->user?->name ?? 'P',
                                                        0,
                                                        1
                                                    )
                                                )
                                            }}

                                        </div>


                                        <div>

                                            <span class="participant-name">

                                                {{
                                                    $pendaftaran->user?->name
                                                    ?? 'Nama Tidak Ada'
                                                }}

                                            </span>


                                            <span class="participant-email">

                                                {{
                                                    $pendaftaran->user?->email
                                                    ?? '-'
                                                }}

                                            </span>

                                        </div>

                                    </div>

                                </td>



                                {{-- DIVISI --}}

                                <td>

                                    {{
                                        $pendaftaran->division?->name
                                        ?? 'Belum ditempatkan'
                                    }}

                                </td>


                                {{-- DITEMPATKAN OLEH --}}

                                <td>

                                    @if($pendaftaran->division_id === null)
                                        <span class="placement-chip menunggu">Menunggu Sekretariat</span>
                                    @elseif($pendaftaran->ditempatkan_oleh === 'sistem')
                                        <span class="placement-chip sistem">Sistem</span>
                                    @elseif($pendaftaran->ditempatkan_oleh === 'sekretariat')
                                        <span class="placement-chip sekretariat">Sekretariat</span>
                                    @else
                                        -
                                    @endif

                                </td>



                                {{-- STATUS --}}

                                <td>


                                    @if($pendaftaran->status === 'verifikasi')

                                        <span class="status-pill status-verifikasi">

                                            <span class="status-dot"></span>

                                            Menunggu Verifikasi

                                        </span>


                                    @elseif(
                                        $pendaftaran->status
                                        === 'perlu_perbaikan'
                                    )

                                        <span class="status-pill status-perbaikan">

                                            <span class="status-dot"></span>

                                            Perlu Perbaikan

                                        </span>


                                    @elseif(
                                        $pendaftaran->status
                                        === 'diterima'
                                    )

                                        <span class="status-pill status-diterima">

                                            <span class="status-dot"></span>

                                            Sedang Magang

                                        </span>


                                    @elseif(
                                        $pendaftaran->status
                                        === 'selesai'
                                    )

                                        <span class="status-pill status-selesai">

                                            <span class="status-dot"></span>

                                            Selesai Magang

                                        </span>

                                        @if($pendaftaran->menungguSertifikat())
                                            <a
                                                href="{{ route('admin.pendaftaran.detail', $pendaftaran) }}"
                                                class="status-pill status-perbaikan"
                                                style="margin-top: 6px; text-decoration: none;"
                                                title="Unggah sertifikat peserta ini"
                                            >
                                                <span class="status-dot"></span>
                                                Belum ada sertifikat
                                            </a>
                                        @endif



                                    @elseif(
                                        $pendaftaran->status
                                        === 'ditolak'
                                    )

                                        <span class="status-pill status-ditolak">

                                            <span class="status-dot"></span>

                                            Ditolak

                                        </span>


                                    @else

                                        <span class="status-pill status-verifikasi">

                                            <span class="status-dot"></span>

                                            {{
                                                ucfirst(
                                                    str_replace(
                                                        '_',
                                                        ' ',
                                                        $pendaftaran->status
                                                    )
                                                )
                                            }}

                                        </span>

                                    @endif


                                </td>



                                {{-- TANGGAL --}}

                                <td>

                                    {{
                                        $pendaftaran->created_at
                                            ? $pendaftaran->created_at
                                                ->locale('id')->translatedFormat('d M Y, H:i')
                                            : '-'
                                    }}

                                </td>



                                {{-- AKSI --}}

                                <td>

                                    <a
                                        href="{{ route('admin.pendaftaran.detail', $pendaftaran) }}"
                                        class="action-button"
                                    >

                                        Lihat Detail

                                    </a>

                                </td>


                            </tr>

                        @endforeach


                    </tbody>


                </table>

            </div>


        @endif


    </div>


</div>

@endsection