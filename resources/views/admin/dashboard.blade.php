@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('page-title', 'Dashboard Admin')

@section('admin-content')

<style>

/* =========================================================
   ADMIN DASHBOARD
========================================================= */

.dashboard-page {
    width: 100%;
    max-width: 100%;
}


/* =========================================================
   HEADER
========================================================= */

.dashboard-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 24px;
}

.dashboard-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 9px;
    color: #2563eb;
    font-size: 9px;
    font-weight: 850;
    letter-spacing: .12em;
    text-transform: uppercase;
}

.dashboard-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, .10);
}

.dashboard-title {
    margin: 0;
    color: #172033;
    font-size: 25px;
    line-height: 1.15;
    font-weight: 900;
    letter-spacing: -.045em;
}

.dashboard-description {
    margin: 8px 0 0;
    color: #7d8798;
    font-size: 11px;
    line-height: 1.6;
}

.dashboard-action {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    min-height: 40px;
    padding: 0 15px;
    border-radius: 10px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: white;
    text-decoration: none;
    font-size: 10px;
    font-weight: 800;
    box-shadow: 0 9px 22px rgba(37, 99, 235, .18);
    transition: all .2s ease;
}

.dashboard-action:hover {
    transform: translateY(-1px);
}


/* =========================================================
   WELCOME CARD
========================================================= */

.welcome-card {
    position: relative;
    overflow: hidden;
    margin-bottom: 27px;
    border: 1px solid #dce8fb;
    border-radius: 17px;
    background:
        radial-gradient(
            circle at 88% 20%,
            rgba(59, 130, 246, .13),
            transparent 27%
        ),
        linear-gradient(
            120deg,
            #f2f7ff 0%,
            #ffffff 72%
        );
    box-shadow: 0 8px 25px rgba(15, 23, 42, .035);
}

.welcome-card-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    padding: 24px 27px;
}

.welcome-label {
    margin-bottom: 7px;
    color: #2563eb;
    font-size: 9px;
    font-weight: 850;
    letter-spacing: .09em;
    text-transform: uppercase;
}

.welcome-title {
    margin: 0;
    color: #162033;
    font-size: 19px;
    font-weight: 900;
}

.welcome-text {
    max-width: 570px;
    margin: 7px 0 0;
    color: #718096;
    font-size: 10px;
    line-height: 1.65;
}

.welcome-profile {
    width: 59px;
    height: 59px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 17px;
    background: linear-gradient(145deg, #3b82f6, #1d4ed8);
    color: white;
    font-size: 20px;
    font-weight: 900;
}


/* =========================================================
   SECTION HEADER
========================================================= */

.section-heading {
    margin-bottom: 13px;
}

.section-heading h2 {
    margin: 0;
    color: #202b3d;
    font-size: 14px;
    font-weight: 850;
}

.section-heading p {
    margin: 4px 0 0;
    color: #98a2b3;
    font-size: 9px;
}


/* =========================================================
   STATISTICS
========================================================= */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 13px;
    margin-bottom: 27px;
}

.stat-card-premium {
    position: relative;
    overflow: hidden;
    min-height: 135px;
    padding: 17px;
    border: 1px solid #e5e9f0;
    border-radius: 15px;
    background: #ffffff;
    box-shadow: 0 5px 20px rgba(15, 23, 42, .025);
    transition: all .22s ease;
}

.stat-card-premium:hover {
    transform: translateY(-2px);
    border-color: #d7e0ee;
    box-shadow: 0 12px 28px rgba(15, 23, 42, .055);
}

.stat-card-premium::after {
    content: "";
    position: absolute;
    right: -35px;
    bottom: -50px;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: var(--stat-soft);
    opacity: .75;
}

.stat-card-top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.stat-icon-premium {
    width: 39px;
    height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: var(--stat-soft);
    color: var(--stat-color);
}

.stat-icon-premium svg {
    width: 18px;
    height: 18px;
}

.stat-pill {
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
    margin-top: 17px;
    color: var(--stat-color);
    font-size: 26px;
    line-height: 1;
    font-weight: 900;
}

.stat-label {
    position: relative;
    z-index: 1;
    margin-top: 7px;
    color: #8791a2;
    font-size: 9px;
    font-weight: 650;
}


/* =========================================================
   LOWER GRID
========================================================= */

.dashboard-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.08fr) minmax(0, .92fr);
    gap: 15px;
    margin-bottom: 27px;
}


/* =========================================================
   PREMIUM CARD
========================================================= */

.premium-card {
    overflow: hidden;
    border: 1px solid #e4e8ef;
    border-radius: 15px;
    background: #ffffff;
    box-shadow: 0 5px 20px rgba(15, 23, 42, .025);
}

.premium-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 18px 19px;
    border-bottom: 1px solid #edf0f4;
}

.card-heading-title {
    margin: 0;
    color: #202b3d;
    font-size: 12px;
    font-weight: 850;
}

.card-heading-description {
    margin: 4px 0 0;
    color: #9aa3b2;
    font-size: 9px;
}

.card-link {
    color: #2563eb;
    font-size: 9px;
    font-weight: 800;
    text-decoration: none;
}


/* =========================================================
   DIVISION
========================================================= */

.division-content {
    padding: 18px;
}

.division-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 11px;
}

.division-stat {
    padding: 16px;
    border: 1px solid #e7ebf1;
    border-radius: 12px;
    background: #fbfcfe;
}

.division-stat.active {
    border-color: #d8f0df;
    background: #f4fcf6;
}

.division-stat-label {
    color: #929baa;
    font-size: 8px;
    font-weight: 800;
    text-transform: uppercase;
}

.division-stat-number {
    margin-top: 7px;
    color: #172033;
    font-size: 24px;
    font-weight: 900;
}

.division-stat.active .division-stat-number {
    color: #15803d;
}

.division-stat-note {
    margin-top: 3px;
    color: #98a2b3;
    font-size: 8px;
}


/* =========================================================
   QUICK ACTION
========================================================= */

.quick-actions {
    display: grid;
    gap: 8px;
    padding: 14px;
}

.quick-action {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 11px;
    border: 1px solid #e8ecf2;
    border-radius: 11px;
    color: #172033;
    text-decoration: none;
    transition: all .18s ease;
}

.quick-action:hover {
    transform: translateX(2px);
    border-color: #cbdcf9;
    background: #f8fbff;
}

.quick-action-icon {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 10px;
}

.quick-action-icon svg {
    width: 17px;
    height: 17px;
}

.quick-action-text {
    flex: 1;
}

.quick-action-title {
    display: block;
    color: #263247;
    font-size: 10px;
    font-weight: 800;
}

.quick-action-description {
    display: block;
    margin-top: 3px;
    color: #9aa3b2;
    font-size: 8px;
}


/* =========================================================
   TABLE
========================================================= */

.table-card {
    margin-bottom: 30px;
}

.table-container {
    overflow-x: auto;
}

.premium-table {
    width: 100%;
    border-collapse: collapse;
}

.premium-table thead {
    background: #fafbfc;
}

.premium-table th {
    padding: 11px 17px;
    border-bottom: 1px solid #e8ecf1;
    color: #929baa;
    font-size: 8px;
    font-weight: 850;
    text-align: left;
    text-transform: uppercase;
}

.premium-table td {
    padding: 13px 17px;
    border-bottom: 1px solid #f0f2f5;
    color: #4e5b6f;
    font-size: 9px;
}

.participant {
    display: flex;
    align-items: center;
    gap: 9px;
}

.participant-avatar {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #eef5ff;
    color: #2563eb;
    font-size: 9px;
    font-weight: 900;
}

.participant-name {
    display: block;
    color: #263247;
    font-size: 9px;
    font-weight: 800;
}

.participant-email {
    display: block;
    margin-top: 2px;
    color: #a0a8b5;
    font-size: 8px;
}


/* =========================================================
   STATUS
========================================================= */

.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 8px;
    border-radius: 999px;
    font-size: 8px;
    font-weight: 800;
}

.status-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
}

.status-verifikasi {
    background: #fff8e6;
    color: #b77900;
}

.status-verifikasi .status-dot {
    background: #f59e0b;
}

.status-perbaikan {
    background: #fff4e6;
    color: #ea580c;
}

.status-perbaikan .status-dot {
    background: #f97316;
}

.status-diterima {
    background: #eff6ff;
    color: #2563eb;
}

.status-diterima .status-dot {
    background: #3b82f6;
}

.status-selesai {
    background: #edf9f1;
    color: #15803d;
}

.status-selesai .status-dot {
    background: #22c55e;
}

.status-ditolak {
    background: #fff0f0;
    color: #c62828;
}

.status-ditolak .status-dot {
    background: #ef4444;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.empty-state-premium {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 220px;
    padding: 30px;
    text-align: center;
}

.empty-title-premium {
    color: #334155;
    font-size: 11px;
    font-weight: 850;
}

.empty-description-premium {
    margin-top: 5px;
    color: #9aa3b2;
    font-size: 9px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1300px) {

    .stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }

}

@media (max-width: 900px) {

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .dashboard-grid {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 600px) {

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .dashboard-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .division-stats {
        grid-template-columns: 1fr;
    }

}

</style>


<div class="dashboard-page">


    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="dashboard-header">

        <div>

            <div class="dashboard-eyebrow">

                <span class="dashboard-eyebrow-dot"></span>

                Sistem Aktif

            </div>

            <h1 class="dashboard-title">
                Dashboard
            </h1>

            <p class="dashboard-description">
                Kelola dan pantau aktivitas program magang
                Diskominfo Kabupaten Grobogan.
            </p>

        </div>


        <a
            href="{{ route('admin.pendaftaran') }}"
            class="dashboard-action"
        >
            Kelola Pendaftaran
        </a>

    </div>


    {{-- =====================================================
         WELCOME
    ====================================================== --}}

    <div class="welcome-card">

        <div class="welcome-card-inner">

            <div>

                <div class="welcome-label">
                    Selamat Datang Kembali
                </div>

                <h2 class="welcome-title">
                    Halo, {{ $user->name }}
                </h2>

                <p class="welcome-text">
                    Anda masuk sebagai administrator Portal Magang
                    Diskominfo Kabupaten Grobogan.
                </p>

            </div>


            <div class="welcome-profile">

                {{
                    strtoupper(
                        substr(
                            $user->name ?? 'A',
                            0,
                            1
                        )
                    )
                }}

            </div>

        </div>

    </div>


    {{-- =====================================================
         PROGRES PESERTA MAGANG
    ====================================================== --}}

    <div class="section-heading">

        <h2>
            Progres Peserta Magang
        </h2>

        <p>
            Pantau progres peserta mulai dari pendaftaran hingga selesai magang.
        </p>

    </div>


    <div class="stats-grid">


        {{-- MENUNGGU VERIFIKASI --}}

        <div
            class="stat-card-premium"
            style="
                --stat-color:#d97706;
                --stat-soft:#fff8e8;
            "
        >

            <div class="stat-card-top">

                <div class="stat-icon-premium">

                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <circle cx="12" cy="12" r="8"/>

                        <path d="M12 8v4l2.5 2"/>

                    </svg>

                </div>

                <span class="stat-pill">
                    Pending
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
            class="stat-card-premium"
            style="
                --stat-color:#ea580c;
                --stat-soft:#fff4e6;
            "
        >

            <div class="stat-card-top">

                <div class="stat-icon-premium">

                    <svg viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path d="M12 3a9 9 0 1 0 9 9"/>

                        <path d="M21 3v6h-6"/>

                    </svg>

                </div>

                <span class="stat-pill">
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
            class="stat-card-premium"
            style="
                --stat-color:#2563eb;
                --stat-soft:#eff6ff;
            "
        >

            <div class="stat-card-top">

                <div class="stat-icon-premium">

                    <svg viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path d="M12 6v6l4 2"/>

                        <circle cx="12" cy="12" r="9"/>

                    </svg>

                </div>

                <span class="stat-pill">
                    Aktif
                </span>

            </div>


            <div class="stat-number">
                {{ $pendaftaranDiterima }}
            </div>

            <div class="stat-label">
                Sedang Menjalani Magang
            </div>

        </div>


        {{-- SELESAI MAGANG --}}

        <div
            class="stat-card-premium"
            style="
                --stat-color:#16a34a;
                --stat-soft:#effaf2;
            "
        >

            <div class="stat-card-top">

                <div class="stat-icon-premium">

                    <svg viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2">

                        <path d="m5 12 4 4L19 6"/>

                    </svg>

                </div>

                <span class="stat-pill">
                    Selesai
                </span>

            </div>


            <div class="stat-number">
                {{ $pesertaSelesai }}
            </div>

            <div class="stat-label">
                Total Menyelesaikan Magang
            </div>

        </div>


        {{-- DITOLAK --}}

        <div
            class="stat-card-premium"
            style="
                --stat-color:#dc2626;
                --stat-soft:#fff1f1;
            "
        >

            <div class="stat-card-top">

                <div class="stat-icon-premium">

                    <svg viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <circle cx="12" cy="12" r="8"/>

                        <path d="M9 9l6 6"/>

                        <path d="m15 9-6 6"/>

                    </svg>

                </div>

                <span class="stat-pill">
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


    {{-- =====================================================
         DIVISI + AKSI CEPAT
    ====================================================== --}}

    <div class="dashboard-grid">


        {{-- RINGKASAN DIVISI --}}

        <div class="premium-card">

            <div class="premium-card-header">

                <div>

                    <h3 class="card-heading-title">
                        Ringkasan Divisi
                    </h3>

                    <p class="card-heading-description">
                        Informasi divisi yang tersedia untuk peserta.
                    </p>

                </div>


                <a
                    href="{{ route('admin.divisi') }}"
                    class="card-link"
                >
                    Kelola
                </a>

            </div>


            <div class="division-content">

                <div class="division-stats">

                    <div class="division-stat">

                        <div class="division-stat-label">
                            Total Divisi
                        </div>

                        <div class="division-stat-number">
                            {{ $totalDivisi }}
                        </div>

                        <div class="division-stat-note">
                            Seluruh divisi
                        </div>

                    </div>


                    <div class="division-stat active">

                        <div class="division-stat-label">
                            Divisi Aktif
                        </div>

                        <div class="division-stat-number">
                            {{ $divisiAktif }}
                        </div>

                        <div class="division-stat-note">
                            Dapat dipilih peserta
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- AKSI CEPAT --}}

        <div class="premium-card">

            <div class="premium-card-header">

                <div>

                    <h3 class="card-heading-title">
                        Aksi Cepat
                    </h3>

                    <p class="card-heading-description">
                        Akses fitur administrasi utama.
                    </p>

                </div>

            </div>


            <div class="quick-actions">

                <a
                    href="{{ route('admin.pendaftaran') }}"
                    class="quick-action"
                >

                    <div
                        class="quick-action-icon"
                        style="
                            background:#eff6ff;
                            color:#2563eb;
                        "
                    >
                        📋
                    </div>

                    <span class="quick-action-text">

                        <span class="quick-action-title">
                            Kelola Pendaftaran
                        </span>

                        <span class="quick-action-description">
                            Verifikasi dan kelola peserta
                        </span>

                    </span>

                </a>


                <a
                    href="{{ route('admin.divisi') }}"
                    class="quick-action"
                >

                    <div
                        class="quick-action-icon"
                        style="
                            background:#effaf2;
                            color:#16a34a;
                        "
                    >
                        🏢
                    </div>

                    <span class="quick-action-text">

                        <span class="quick-action-title">
                            Kelola Divisi
                        </span>

                        <span class="quick-action-description">
                            Atur informasi divisi
                        </span>

                    </span>

                </a>


                <a
                    href="{{ route('admin.notifikasi') }}"
                    class="quick-action"
                >

                    <div
                        class="quick-action-icon"
                        style="
                            background:#fff8e8;
                            color:#d97706;
                        "
                    >
                        🔔
                    </div>

                    <span class="quick-action-text">

                        <span class="quick-action-title">
                            Notifikasi
                        </span>

                        <span class="quick-action-description">
                            Lihat pemberitahuan sistem
                        </span>

                    </span>

                </a>


                <a
                    href="{{ route('admin.laporan') }}"
                    class="quick-action"
                >

                    <div
                        class="quick-action-icon"
                        style="
                            background:#f4f5f7;
                            color:#475569;
                        "
                    >
                        📄
                    </div>

                    <span class="quick-action-text">

                        <span class="quick-action-title">
                            Laporan
                        </span>

                        <span class="quick-action-description">
                            Lihat ringkasan dan laporan
                        </span>

                    </span>

                </a>

            </div>

        </div>

    </div>


    {{-- =====================================================
         PENDAFTARAN TERBARU
    ====================================================== --}}

    <div class="premium-card table-card">

        <div class="premium-card-header">

            <div>

                <h3 class="card-heading-title">
                    Pendaftaran Terbaru
                </h3>

                <p class="card-heading-description">
                    Aktivitas pendaftaran magang terbaru.
                </p>

            </div>


            <a
                href="{{ route('admin.pendaftaran') }}"
                class="card-link"
            >
                Lihat Semua
            </a>

        </div>


        @if($pendaftaranTerbaru->isEmpty())

            <div class="empty-state-premium">

                <div class="empty-title-premium">
                    Belum Ada Pendaftaran
                </div>

                <div class="empty-description-premium">
                    Belum terdapat peserta yang melakukan
                    pendaftaran magang.
                </div>

            </div>

        @else

            <div class="table-container">

                <table class="premium-table">

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Peserta</th>

                            <th>Divisi</th>

                            <th>Status</th>

                            <th>Tanggal Daftar</th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($pendaftaranTerbaru as $index => $item)

                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>


                                <td>

                                    <div class="participant">

                                        <div class="participant-avatar">

                                            {{
                                                strtoupper(
                                                    substr(
                                                        $item->user?->name ?? 'P',
                                                        0,
                                                        1
                                                    )
                                                )
                                            }}

                                        </div>


                                        <div>

                                            <span class="participant-name">

                                                {{
                                                    $item->user?->name
                                                    ?? 'Nama Tidak Ada'
                                                }}

                                            </span>

                                            <span class="participant-email">

                                                {{
                                                    $item->user?->email
                                                    ?? '-'
                                                }}

                                            </span>

                                        </div>

                                    </div>

                                </td>


                                <td>

                                    {{
                                        $item->division?->name
                                        ?? '-'
                                    }}

                                </td>


                                <td>

                                    @if($item->status === 'verifikasi')

                                        <span class="status-pill status-verifikasi">

                                            <span class="status-dot"></span>

                                            Menunggu Verifikasi

                                        </span>


                                    @elseif($item->status === 'perlu_perbaikan')

                                        <span class="status-pill status-perbaikan">

                                            <span class="status-dot"></span>

                                            Perlu Perbaikan

                                        </span>


                                    @elseif($item->status === 'diterima')

                                        <span class="status-pill status-diterima">

                                            <span class="status-dot"></span>

                                            Sedang Magang

                                        </span>


                                    @elseif($item->status === 'selesai')

                                        <span class="status-pill status-selesai">

                                            <span class="status-dot"></span>

                                            Selesai

                                        </span>


                                    @elseif($item->status === 'ditolak')

                                        <span class="status-pill status-ditolak">

                                            <span class="status-dot"></span>

                                            Ditolak

                                        </span>

                                    @endif

                                </td>


                                <td>

                                    {{
                                        $item->created_at
                                            ? $item->created_at->format('d M Y, H:i')
                                            : '-'
                                    }}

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