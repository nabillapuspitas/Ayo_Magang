@extends('layouts.admin')

@section('title', 'Laporan Pendaftaran')

@section('page-title', 'Laporan Pendaftaran')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | PERHITUNGAN KOMPOSISI PESERTA
    |--------------------------------------------------------------------------
    */

    $totalPeserta = max($totalPendaftaran, 1);

    $persentaseMahasiswa = round(
        ($totalMahasiswa / $totalPeserta) * 100
    );

    $persentaseSiswaSmk = round(
        ($totalSiswaSmk / $totalPeserta) * 100
    );


    /*
    |--------------------------------------------------------------------------
    | DATA STATUS
    |--------------------------------------------------------------------------
    */

    $statusData = [

        'verifikasi' => [
            'label' => 'Menunggu Verifikasi',
            'class' => 'waiting',
        ],

        'perlu_perbaikan' => [
            'label' => 'Perlu Perbaikan',
            'class' => 'revision',
        ],

        'diterima' => [
            'label' => 'Sedang Magang',
            'class' => 'accepted',
        ],

        'selesai' => [
            'label' => 'Magang Selesai',
            'class' => 'completed',
        ],

        'ditolak' => [
            'label' => 'Ditolak',
            'class' => 'rejected',
        ],

    ];
@endphp


<style>

/* =========================================================
   LAPORAN PENDAFTARAN
========================================================= */

.laporan-page {
    min-height: calc(100vh - 76px);
    padding: 28px 30px 40px;
    background: #f6f8fc;
}

.laporan-container {
    width: 100%;
    max-width: 1280px;
    margin: 0 auto;
}


/* =========================================================
   HEADER / HERO
========================================================= */

.laporan-hero {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 22px;
}

.laporan-eyebrow {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 7px;
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
}

.laporan-eyebrow::before {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #2563eb;
    content: "";
}

.laporan-title {
    margin: 0;
    color: #26364f;
    font-size: clamp(25px, 3vw, 32px);
    font-weight: 700;
    letter-spacing: -0.02em;
}

.laporan-description {
    max-width: 720px;
    margin: 8px 0 0;
    color: #64748b;
    font-size: 13px;
    line-height: 1.7;
}

.laporan-date {
    min-width: 160px;
    padding: 14px 16px;
    border: 1px solid #dbe5f0;
    border-radius: 14px;
    background: #ffffff;
    box-shadow: 0 5px 18px rgba(15, 23, 42, .03);
}

.laporan-date-label {
    color: #64748B;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
}

.laporan-date-value {
    margin-top: 5px;
    color: #334155;
    font-size: 13px;
    font-weight: 700;
}


/* =========================================================
   SECTION
========================================================= */

.laporan-section {
    margin-top: 24px;
}

.laporan-section-header {
    margin-bottom: 12px;
}

.laporan-section-title {
    margin: 0;
    color: #334155;
    font-size: 15px;
    font-weight: 700;
}

.laporan-section-description {
    margin: 5px 0 0;
    color: #64748B;
    font-size: 11px;
}


/* =========================================================
   STATISTIK UTAMA
========================================================= */

.laporan-stat-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.laporan-stat-card {
    position: relative;
    overflow: hidden;
    min-height: 145px;
    padding: 18px;
    border: 1px solid #dfe7f0;
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 5px 18px rgba(15, 23, 42, .025);
}

.laporan-stat-card::after {
    position: absolute;
    right: -34px;
    bottom: -42px;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    opacity: .55;
    content: "";
    display: none;
}

.laporan-stat-card.total::after {
    background: #dbeafe;
}

.laporan-stat-card.process::after {
    background: #fef3c7;
}

.laporan-stat-card.active::after {
    background: #d1fae5;
}

.laporan-stat-card.completed::after {
    background: #DBEAFE;
}

.laporan-stat-icon {
    width: 37px;
    height: 37px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 700;
}

.total .laporan-stat-icon {
    background: #eff6ff;
    color: #2563eb;
}

.process .laporan-stat-icon {
    background: #fffbeb;
    color: #d97706;
}

.active .laporan-stat-icon {
    background: #ecfdf5;
    color: #059669;
}

.completed .laporan-stat-icon {
    background: #EFF6FF;
    color: #0F3D7A;
}

.laporan-stat-label {
    margin-top: 14px;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
}

.laporan-stat-value {
    margin-top: 3px;
    color: #26364f;
    font-size: 27px;
    font-weight: 700;
    line-height: 1;
}

.laporan-stat-description {
    margin-top: 9px;
    color: #64748B;
    font-size: 12px;
    line-height: 1.5;
}


/* =========================================================
   KOMPOSISI PESERTA
========================================================= */

.laporan-peserta-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.laporan-peserta-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px;
    border: 1px solid #dfe7f0;
    border-radius: 15px;
    background: #ffffff;
}

.laporan-peserta-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 17px;
}

.laporan-peserta-icon.smk {
    background: #EFF6FF;
    color: #0F3D7A;
}

.laporan-peserta-content {
    flex: 1;
}

.laporan-peserta-label {
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
}

.laporan-peserta-value {
    margin-top: 4px;
    color: #26364f;
    font-size: 21px;
    font-weight: 700;
}

.laporan-peserta-percent {
    min-width: 52px;
    padding: 6px 9px;
    border-radius: 999px;
    background: #f8fafc;
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    text-align: center;
}


/* =========================================================
   RIWAYAT PENDAFTARAN
========================================================= */

.laporan-card {
    overflow: hidden;
    border: 1px solid #dfe7f0;
    border-radius: 17px;
    background: #ffffff;
    box-shadow: 0 5px 18px rgba(15, 23, 42, .025);
}

.laporan-card-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    padding: 18px;
    border-bottom: 1px solid #edf1f5;
}

.laporan-card-title {
    margin: 0;
    color: #334155;
    font-size: 15px;
    font-weight: 700;
}

.laporan-card-description {
    margin: 5px 0 0;
    color: #64748B;
    font-size: 11px;
}

.laporan-count {
    padding: 7px 10px;
    border-radius: 999px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.laporan-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.laporan-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

.laporan-table thead {
    background: #f8fafc;
}

.laporan-table th {
    padding: 12px 14px;
    border-bottom: 1px solid #edf1f5;
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .05em;
    text-align: left;
    text-transform: uppercase;
}

.laporan-table td {
    padding: 14px;
    border-bottom: 1px solid #edf1f5;
    color: #475569;
    font-size: 12px;
    vertical-align: middle;
}

.laporan-table tbody tr:last-child td {
    border-bottom: 0;
}

.laporan-table tbody tr:hover {
    background: #fafcff;
}

.laporan-name {
    color: #334155;
    font-weight: 700;
}

.laporan-email {
    display: block;
    margin-top: 3px;
    color: #64748B;
    font-size: 12px;
}

.laporan-peserta-badge {
    display: inline-flex;
    padding: 6px 9px;
    border-radius: 999px;
    background: #f1f5f9;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
}

.laporan-status-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}

.laporan-status-badge.waiting {
    background: #fffbeb;
    color: #b45309;
}

.laporan-status-badge.revision {
    background: #fff7ed;
    color: #c2410c;
}

.laporan-status-badge.accepted {
    background: #ecfdf5;
    color: #047857;
}

.laporan-status-badge.completed {
    background: #EFF6FF;
    color: #0F3D7A;
}

.laporan-status-badge.rejected {
    background: #fef2f2;
    color: #b91c1c;
}

.laporan-empty {
    padding: 45px 20px;
    color: #64748B;
    font-size: 13px;
    text-align: center;
}


/* =========================================================
   FOOTER
========================================================= */

.laporan-footer {
    margin-top: 25px;
    color: #64748B;
    font-size: 12px;
    text-align: center;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1100px) {

    .laporan-stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}

@media (max-width: 700px) {

    .laporan-page {
        padding: 20px 14px 35px;
    }

    .laporan-hero {
        flex-direction: column;
    }

    .laporan-date {
        width: 100%;
    }

    .laporan-stat-grid,
    .laporan-peserta-grid {
        grid-template-columns: 1fr;
    }

    .laporan-card-header {
        flex-direction: column;
    }

}


/* =========================================================
   PERBAIKAN NO. 9: FILTER & EKSPOR
========================================================= */

.laporan-filter {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 12px;
    padding: 16px 18px;
}

.laporan-filter-field {
    flex: 1 1 160px;
}

.laporan-filter-field label {
    display: block;
    margin-bottom: 5px;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
}

.laporan-filter-field input,
.laporan-filter-field select {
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

.laporan-filter-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.laporan-btn {
    height: 38px;
    padding: 0 14px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-family: var(--ds-font);
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
}

.laporan-btn.primary { background: #2563eb; color: #ffffff; }
.laporan-btn.light { background: #ffffff; border-color: #d7e0ea; color: #475569; }
.laporan-btn.pdf { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
.laporan-btn.excel { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }

.laporan-flash {
    margin-bottom: 14px;
    padding: 12px 14px;
    border-radius: 10px;
    font-size: 12px;
}

.laporan-flash.error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
.laporan-flash.success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }

.laporan-filter-info {
    padding: 0 18px 14px;
    color: #64748b;
    font-size: 11px;
}

</style>


<div class="laporan-page">

    <div class="laporan-container">

        @include('partials.panel-banner', [
            'kicker' => 'Laporan Pendaftaran',
            'judul' => 'Rekap & arsip program magang',
            'deskripsi' => 'Saring berdasarkan periode, divisi, dan status, lalu ekspor ke PDF atau Excel untuk arsip dinas.',
            'aksi' => [
                ['label' => 'Ekspor PDF', 'url' => route('admin.laporan.pdf', array_filter($filters ?? [])), 'utama' => true, 'ikon' => 'unduh'],
                ['label' => 'Ekspor Excel', 'url' => route('admin.laporan.excel', array_filter($filters ?? [])), 'ikon' => 'unduh'],
            ],
        ])


        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <section class="laporan-hero">

            <div>

                <div class="laporan-eyebrow">
                    Laporan Admin
                </div>

                <h1 class="laporan-title">
                    Laporan Pendaftaran
                </h1>

                <p class="laporan-description">
                    Pantau seluruh riwayat pendaftaran magang, status peserta,
                    serta komposisi peserta yang melakukan pengajuan melalui
                    Sekretariat.
                </p>

            </div>


            <div class="laporan-date">

                <div class="laporan-date-label">
                    Data Terakhir
                </div>

                <div class="laporan-date-value">
                    {{ now()->locale('id')->translatedFormat('d F Y') }}
                </div>

            </div>

        </section>


        {{-- =====================================================
             FILTER & EKSPOR (PERBAIKAN NO. 9)
        ====================================================== --}}

        @if(session('error'))
            <div class="laporan-flash error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="laporan-flash error">{{ $errors->first() }}</div>
        @endif

        <section class="laporan-section">

            <div class="laporan-card">

                <div class="laporan-card-header">
                    <div>
                        <h2 class="laporan-card-title">
                            Filter &amp; Ekspor Laporan
                        </h2>
                        <p class="laporan-card-description">
                            Pilih periode, divisi, dan status, lalu ekspor ke PDF atau Excel untuk arsip dinas.
                        </p>
                    </div>
                </div>

                <form
                    method="GET"
                    action="{{ route('admin.laporan') }}"
                    class="laporan-filter"
                    id="laporanFilter"
                >

                    <div class="laporan-filter-field">
                        <label for="tanggal_mulai">Dari Tanggal</label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}">
                    </div>

                    <div class="laporan-filter-field">
                        <label for="tanggal_akhir">Sampai Tanggal</label>
                        <input type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{ $filters['tanggal_akhir'] ?? '' }}">
                    </div>

                    <div class="laporan-filter-field">
                        <label for="division_id">Divisi</label>
                        <select id="division_id" name="division_id">
                            <option value="">Semua divisi</option>
                            <option value="belum" @selected(($filters['division_id'] ?? '') === 'belum')>Belum ditempatkan</option>
                            @foreach($divisions as $divisi)
                                <option value="{{ $divisi->id }}" @selected((string) ($filters['division_id'] ?? '') === (string) $divisi->id)>
                                    {{ $divisi->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="laporan-filter-field">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="">Semua status</option>
                            @foreach([
                                'verifikasi' => 'Menunggu Verifikasi',
                                'perlu_perbaikan' => 'Perlu Perbaikan',
                                'diterima' => 'Diterima',
                                'selesai' => 'Selesai',
                                'ditolak' => 'Ditolak',
                            ] as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="laporan-filter-actions">

                        <button type="submit" class="laporan-btn primary">
                            Tampilkan
                        </button>

                        @if(array_filter($filters ?? []))
                            <a href="{{ route('admin.laporan') }}" class="laporan-btn light">
                                Reset
                            </a>
                        @endif

                        <a
                            href="{{ route('admin.laporan.pdf', array_filter($filters ?? [])) }}"
                            class="laporan-btn pdf"
                        >
                            Ekspor PDF
                        </a>

                        <a
                            href="{{ route('admin.laporan.excel', array_filter($filters ?? [])) }}"
                            class="laporan-btn excel"
                        >
                            Ekspor Excel
                        </a>

                    </div>

                </form>

                <div class="laporan-filter-info">
                    Data yang ditampilkan dan diekspor: <strong>{{ $keteranganFilter }}</strong>.
                    Tekan <em>Tampilkan</em> dulu bila filter baru diubah, agar ekspor memakai filter tersebut.
                </div>

            </div>

        </section>


        {{-- =====================================================
             STATISTIK UTAMA
        ====================================================== --}}

        <section>

            <div class="laporan-stat-grid">


                {{-- TOTAL PENDAFTARAN --}}

                <div class="laporan-stat-card total">

                    <div class="laporan-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2.5"/><path d="M8 8h8M8 12h8M8 16h5"/></svg></div>

                    <div class="laporan-stat-label">
                        Total Pendaftaran
                    </div>

                    <div class="laporan-stat-value">
                        {{ $totalPendaftaran }}
                    </div>

                    <div class="laporan-stat-description">
                        Seluruh pengajuan yang tercatat
                    </div>

                </div>


                {{-- SEDANG DIPROSES --}}

                <div class="laporan-stat-card process">

                    <div class="laporan-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div>

                    <div class="laporan-stat-label">
                        Sedang Diproses
                    </div>

                    <div class="laporan-stat-value">
                        {{ $totalVerifikasi + $totalPerbaikan }}
                    </div>

                    <div class="laporan-stat-description">
                        Menunggu verifikasi atau perbaikan
                    </div>

                </div>


                {{-- SEDANG MAGANG --}}

                <div class="laporan-stat-card active">

                    <div class="laporan-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c3 2 9 2 12 0v-5.5"/></svg></div>

                    <div class="laporan-stat-label">
                        Sedang Magang
                    </div>

                    <div class="laporan-stat-value">
                        {{ $totalDiterima }}
                    </div>

                    <div class="laporan-stat-description">
                        Peserta yang sedang menjalani magang
                    </div>

                </div>


                {{-- MAGANG SELESAI --}}

                <div class="laporan-stat-card completed">

                    <div class="laporan-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 7 5-3 5 3-1.5-7"/></svg></div>

                    <div class="laporan-stat-label">
                        Magang Selesai
                    </div>

                    <div class="laporan-stat-value">
                        {{ $totalSelesai }}
                    </div>

                    <div class="laporan-stat-description">
                        Peserta yang telah menyelesaikan magang
                    </div>

                </div>


            </div>

        </section>


        {{-- =====================================================
             KOMPOSISI PESERTA
        ====================================================== --}}

        <section class="laporan-section">

            <div class="laporan-section-header">

                <h2 class="laporan-section-title">
                    Komposisi Peserta
                </h2>

                <p class="laporan-section-description">
                    Perbandingan jenis peserta yang mengajukan magang melalui Sekretariat.
                </p>

            </div>


            <div class="laporan-peserta-grid">


                {{-- MAHASISWA --}}

                <div class="laporan-peserta-card">

                    <div class="laporan-peserta-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c3 2 9 2 12 0v-5.5"/><path d="M22 8v6"/></svg></div>

                    <div class="laporan-peserta-content">

                        <div class="laporan-peserta-label">
                            Mahasiswa
                        </div>

                        <div class="laporan-peserta-value">
                            {{ $totalMahasiswa }}
                        </div>

                    </div>

                    <div class="laporan-peserta-percent">
                        {{ $persentaseMahasiswa }}%
                    </div>

                </div>


                {{-- SISWA SMK --}}

                <div class="laporan-peserta-card">

                    <div class="laporan-peserta-icon smk"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5V5a2 2 0 0 1 2-2h12v16H6a2 2 0 0 0-2 2Z"/><path d="M4 19.5A2 2 0 0 1 6 21h12"/><path d="M9 7h6"/></svg></div>

                    <div class="laporan-peserta-content">

                        <div class="laporan-peserta-label">
                            Siswa SMK
                        </div>

                        <div class="laporan-peserta-value">
                            {{ $totalSiswaSmk }}
                        </div>

                    </div>

                    <div class="laporan-peserta-percent">
                        {{ $persentaseSiswaSmk }}%
                    </div>

                </div>


            </div>

        </section>


        {{-- =====================================================
             REKAP PER DIVISI (PERBAIKAN NO. 9)
        ====================================================== --}}

        <section class="laporan-section">

            <div class="laporan-card">

                <div class="laporan-card-header">
                    <div>
                        <h2 class="laporan-card-title">
                            Rekap per Divisi
                        </h2>
                        <p class="laporan-card-description">
                            Jumlah pendaftaran setiap divisi berdasarkan status.
                        </p>
                    </div>
                </div>

                <div class="laporan-table-wrapper">

                    <table class="laporan-table">

                        <thead>
                            <tr>
                                <th>Divisi</th>
                                <th>Total</th>
                                <th>Verifikasi</th>
                                <th>Perlu Perbaikan</th>
                                <th>Diterima</th>
                                <th>Selesai</th>
                                <th>Ditolak</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($rekapDivisi as $item)
                                <tr>
                                    <td><strong>{{ $item['name'] }}</strong></td>
                                    <td>{{ $item['total'] }}</td>
                                    <td>{{ $item['verifikasi'] }}</td>
                                    <td>{{ $item['perbaikan'] }}</td>
                                    <td>{{ $item['diterima'] }}</td>
                                    <td>{{ $item['selesai'] }}</td>
                                    <td>{{ $item['ditolak'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>

            </div>

        </section>


        {{-- =====================================================
             RIWAYAT PENDAFTARAN
        ====================================================== --}}

        <section class="laporan-section">

            <div class="laporan-card">


                <div class="laporan-card-header">

                    <div>

                        <h2 class="laporan-card-title">
                            Riwayat Pendaftaran
                        </h2>

                        <p class="laporan-card-description">
                            Data pengajuan magang sesuai filter yang dipilih.
                        </p>

                    </div>


                    <div class="laporan-count">

                        {{ $pendaftarans->count() }}
                        Pendaftaran

                    </div>

                </div>


                @if($pendaftarans->count())

                    <div class="laporan-table-wrapper">

                        <table class="laporan-table">

                            <thead>

                                <tr>

                                    <th>ID</th>

                                    <th>Peserta</th>

                                    <th>Jenis Peserta</th>

                                    <th>Status</th>

                                    <th>Tanggal Pendaftaran</th>

                                </tr>

                            </thead>


                            <tbody>

                                @foreach($pendaftarans as $pendaftaran)

                                    @php

                                        $status =
                                            $statusData[$pendaftaran->status]
                                            ?? [
                                                'label' => 'Tidak Diketahui',
                                                'class' => 'waiting',
                                            ];

                                    @endphp


                                    <tr>


                                        {{-- ID --}}

                                        <td>

                                            <strong>
                                                #{{ $pendaftaran->id }}
                                            </strong>

                                        </td>


                                        {{-- PESERTA --}}

                                        <td>

                                            <span class="laporan-name">

                                                {{
                                                    $pendaftaran->user?->name
                                                    ?? '-'
                                                }}

                                            </span>

                                            <span class="laporan-email">

                                                {{
                                                    $pendaftaran->user?->email
                                                    ?? '-'
                                                }}

                                            </span>

                                        </td>


                                        {{-- JENIS PESERTA --}}

                                        <td>

                                            @if(
                                                $pendaftaran->user?->jenis_peserta
                                                === 'mahasiswa'
                                            )

                                                <span class="laporan-peserta-badge">
                                                    Mahasiswa
                                                </span>

                                            @elseif(
                                                $pendaftaran->user?->jenis_peserta
                                                === 'siswa_smk'
                                            )

                                                <span class="laporan-peserta-badge">
                                                    Siswa SMK
                                                </span>

                                            @else

                                                <span class="laporan-peserta-badge">
                                                    -
                                                </span>

                                            @endif

                                        </td>


                                        {{-- STATUS --}}

                                        <td>

                                            <span
                                                class="
                                                    laporan-status-badge
                                                    {{ $status['class'] }}
                                                "
                                            >

                                                {{ $status['label'] }}

                                            </span>

                                        </td>


                                        {{-- TANGGAL --}}

                                        <td>

                                            {{
                                                $pendaftaran->created_at
                                                    ?->locale('id')->translatedFormat('d M Y, H:i')
                                                ?? '-'
                                            }}

                                        </td>


                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="laporan-empty">

                        Belum ada data pendaftaran magang melalui Sekretariat.

                    </div>

                @endif


            </div>

        </section>

    </div>

</div>

@endsection