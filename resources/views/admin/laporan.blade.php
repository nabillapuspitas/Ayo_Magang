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

        'perbaikan' => [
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
    font-size: 10px;
    font-weight: 800;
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
    font-weight: 900;
    letter-spacing: -.03em;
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
    color: #94a3b8;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .08em;
    text-transform: uppercase;
}

.laporan-date-value {
    margin-top: 5px;
    color: #334155;
    font-size: 13px;
    font-weight: 800;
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
    font-weight: 900;
}

.laporan-section-description {
    margin: 5px 0 0;
    color: #94a3b8;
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
    background: #e0e7ff;
}

.laporan-stat-icon {
    width: 37px;
    height: 37px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 800;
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
    background: #eef2ff;
    color: #4f46e5;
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
    font-weight: 900;
    line-height: 1;
}

.laporan-stat-description {
    margin-top: 9px;
    color: #94a3b8;
    font-size: 10px;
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
    background: #f5f3ff;
    color: #7c3aed;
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
    font-weight: 900;
}

.laporan-peserta-percent {
    min-width: 52px;
    padding: 6px 9px;
    border-radius: 999px;
    background: #f8fafc;
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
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
    font-weight: 900;
}

.laporan-card-description {
    margin: 5px 0 0;
    color: #94a3b8;
    font-size: 11px;
}

.laporan-count {
    padding: 7px 10px;
    border-radius: 999px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 10px;
    font-weight: 800;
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
    font-size: 9px;
    font-weight: 800;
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
    font-weight: 800;
}

.laporan-email {
    display: block;
    margin-top: 3px;
    color: #94a3b8;
    font-size: 10px;
}

.laporan-peserta-badge {
    display: inline-flex;
    padding: 6px 9px;
    border-radius: 999px;
    background: #f1f5f9;
    color: #475569;
    font-size: 10px;
    font-weight: 800;
}

.laporan-status-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 10px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 800;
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
    background: #eef2ff;
    color: #4338ca;
}

.laporan-status-badge.rejected {
    background: #fef2f2;
    color: #b91c1c;
}

.laporan-empty {
    padding: 45px 20px;
    color: #94a3b8;
    font-size: 13px;
    text-align: center;
}


/* =========================================================
   FOOTER
========================================================= */

.laporan-footer {
    margin-top: 25px;
    color: #94a3b8;
    font-size: 10px;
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

</style>


<div class="laporan-page">

    <div class="laporan-container">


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
                    {{ now()->translatedFormat('d F Y') }}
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

                    <div class="laporan-stat-icon">
                        ▣
                    </div>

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

                    <div class="laporan-stat-icon">
                        ◷
                    </div>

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

                    <div class="laporan-stat-icon">
                        ✓
                    </div>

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

                    <div class="laporan-stat-icon">
                        ✓
                    </div>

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

                    <div class="laporan-peserta-icon">
                        🎓
                    </div>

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

                    <div class="laporan-peserta-icon smk">
                        ♙
                    </div>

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
                            Seluruh data pengajuan magang yang tercatat melalui Sekretariat.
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
                                                    ?->translatedFormat('d M Y, H:i')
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