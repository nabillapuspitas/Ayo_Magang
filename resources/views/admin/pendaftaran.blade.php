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
    font-size: 9px;
    font-weight: 850;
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
    font-weight: 900;
    letter-spacing: -.045em;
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
    font-size: 8px;
    font-weight: 850;
}

.stat-number {
    position: relative;
    z-index: 1;
    margin-top: 16px;
    color: #172033;
    font-size: 26px;
    font-weight: 900;
    letter-spacing: -.04em;
}

.stat-label {
    position: relative;
    z-index: 1;
    margin-top: 6px;
    color: #8791a2;
    font-size: 9px;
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
    font-size: 13px;
    font-weight: 850;
}

.card-description {
    margin: 4px 0 0;
    color: #9aa3b2;
    font-size: 9px;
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
    font-size: 8px;
    font-weight: 850;
    letter-spacing: .055em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.pendaftaran-table td {
    padding: 14px 17px;
    border-bottom: 1px solid #f0f2f5;
    color: #4e5b6f;
    font-size: 9px;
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
    font-size: 10px;
    font-weight: 900;
}

.participant-name {
    display: block;
    color: #263247;
    font-size: 10px;
    font-weight: 800;
}

.participant-email {
    display: block;
    max-width: 180px;
    margin-top: 3px;
    overflow: hidden;
    color: #9aa3b2;
    font-size: 8px;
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
    font-size: 8px;
    font-weight: 800;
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
    font-size: 8px;
    font-weight: 800;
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
    color: #94a3b8;
}

.empty-icon svg {
    width: 24px;
    height: 24px;
}

.empty-title {
    color: #334155;
    font-size: 12px;
    font-weight: 850;
}

.empty-description {
    margin-top: 5px;
    color: #9aa3b2;
    font-size: 9px;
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

</style>


<div class="pendaftaran-page">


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



        @if($pendaftarans->isEmpty())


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
                    Belum Ada Pendaftaran
                </div>


                <div class="empty-description">
                    Belum terdapat peserta yang melakukan pendaftaran magang.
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

                            <th>Status</th>

                            <th>Tanggal Daftar</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>


                        @foreach($pendaftarans as $index => $pendaftaran)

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
                                        ?? '-'
                                    }}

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
                                                ->format('d M Y, H:i')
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