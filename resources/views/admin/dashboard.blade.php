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
    font-size: 12px;
    font-weight: 700;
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
    font-weight: 700;
    letter-spacing: -0.02em;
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
    background: var(--ds-gradient);
    color: white;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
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
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .09em;
    text-transform: uppercase;
}

.welcome-title {
    margin: 0;
    color: #162033;
    font-size: 19px;
    font-weight: 700;
}

.welcome-text {
    max-width: 570px;
    margin: 7px 0 0;
    color: #718096;
    font-size: 12px;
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
    font-weight: 700;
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
    font-weight: 700;
}

.section-heading p {
    margin: 4px 0 0;
    color: #98a2b3;
    font-size: 12px;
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
    display: none;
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
    font-size: 11px;
    font-weight: 700;
}

.stat-number {
    position: relative;
    z-index: 1;
    margin-top: 17px;
    color: var(--stat-color);
    font-size: 26px;
    line-height: 1;
    font-weight: 700;
}

.stat-label {
    position: relative;
    z-index: 1;
    margin-top: 7px;
    color: #8791a2;
    font-size: 12px;
    font-weight: 600;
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
    font-size: 16px;
    font-weight: 700;
}

.card-heading-description {
    margin: 4px 0 0;
    color: #9aa3b2;
    font-size: 12px;
}

.card-link {
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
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
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
}

.division-stat-number {
    margin-top: 7px;
    color: #172033;
    font-size: 24px;
    font-weight: 700;
}

.division-stat.active .division-stat-number {
    color: #15803d;
}

.division-stat-note {
    margin-top: 3px;
    color: #98a2b3;
    font-size: 11px;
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
    font-size: 12px;
    font-weight: 700;
}

.quick-action-description {
    display: block;
    margin-top: 3px;
    color: #9aa3b2;
    font-size: 11px;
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
    font-size: 11px;
    font-weight: 700;
    text-align: left;
    text-transform: uppercase;
}

.premium-table td {
    padding: 13px 17px;
    border-bottom: 1px solid #f0f2f5;
    color: #4e5b6f;
    font-size: 12px;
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
    margin-top: 2px;
    color: #a0a8b5;
    font-size: 11px;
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
    font-size: 11px;
    font-weight: 700;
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
    font-weight: 700;
}

.empty-description-premium {
    margin-top: 5px;
    color: #9aa3b2;
    font-size: 12px;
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


/* =========================================================
   GAMBAR 32: GRAFIK & STATUS KUOTA
========================================================= */

.ds-chart {
    padding: 8px 22px 18px;
}

.ds-chart svg {
    display: block;
    width: 100%;
    height: auto;
    overflow: visible;
}

.ds-chart-total {
    padding: 5px 11px;
    border-radius: 999px;
    background: var(--ds-primary-50);
    color: var(--ds-primary-700);
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.ds-kuota-list {
    display: grid;
    gap: 10px;
    padding: 16px 20px 20px;
}

.ds-kuota-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 14px;
    border: 1px solid var(--ds-line);
    border-radius: 12px;
    background: #fff;
    transition: border-color .2s, background-color .2s;
}

.ds-kuota-item:hover {
    border-color: var(--ds-primary-100);
    background: #FAFCFF;
}

.ds-kuota-info {
    display: grid;
    min-width: 0;
}

.ds-kuota-name {
    color: var(--ds-ink);
    font-size: 14px;
    font-weight: 500;
    line-height: 1.4;
}

.ds-kuota-meta {
    color: var(--ds-muted);
    font-size: 12px;
}

.ds-kuota-alert {
    display: block;
    padding: 11px 14px;
    border: 1px solid #FED7AA;
    border-radius: 12px;
    background: #FFF7ED;
    color: #9A3412;
    font-size: 13px;
    text-decoration: none;
}

.ds-kuota-alert:hover {
    background: #FFEDD5;
}

.ds-kuota-empty {
    color: var(--ds-muted);
    font-size: 13px;
}

.ds-badge {
    display: inline-flex;
    align-items: center;
    height: 26px;
    padding: 0 11px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.ds-badge.is-success { background: var(--ds-success-bg); color: var(--ds-success); }
.ds-badge.is-danger { background: var(--ds-danger-bg); color: var(--ds-danger); }

.ds-quick-grid {
    grid-template-columns: 1fr !important;
}

.ds-quick-grid .quick-actions {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}

@media (max-width: 1100px) {
    .ds-quick-grid .quick-actions {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .ds-quick-grid .quick-actions {
        grid-template-columns: 1fr;
    }
}

</style>


<div class="dashboard-page">


    {{-- =====================================================
         HERO — panel langit + foto kantor (selaras landing)
    ====================================================== --}}
    @php
        $jam = now()->hour;
        $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
        $namaDepan = \Illuminate\Support\Str::of($user->name)->explode(' ')->first();
        $kuotaPenuh = $statusKuota->filter(fn ($d) => $d->isKuotaPenuh())->count();
        $perluTindakan = $pendaftaranVerifikasi + $pendaftaranPerluPerbaikan;
        $persenDiproses = $totalPendaftaran > 0
            ? (int) round((($totalPendaftaran - $perluTindakan) / $totalPendaftaran) * 100)
            : 100;
        $tugas = [
            ['label' => 'Menunggu verifikasi', 'jumlah' => $pendaftaranVerifikasi, 'url' => route('admin.pendaftaran', ['status' => 'verifikasi'])],
            ['label' => 'Perlu perbaikan', 'jumlah' => $pendaftaranPerluPerbaikan, 'url' => route('admin.pendaftaran', ['status' => 'perlu_perbaikan'])],
            ['label' => 'Menunggu penempatan Sekretariat', 'jumlah' => $menungguPenempatan, 'url' => route('admin.pendaftaran', ['division_id' => 'belum'])],
            ['label' => 'Divisi kuota penuh', 'jumlah' => $kuotaPenuh, 'url' => route('admin.divisi')],
        ];
    @endphp

    <section class="pd-hero">
        <img src="{{ asset('images/kantor-diskominfo.jpg') }}" alt="" class="pd-hero-photo" aria-hidden="true">
        <span class="pd-hero-tint" aria-hidden="true"></span>
        <span class="pd-cloud a"></span>
        <span class="pd-cloud b"></span>

        <div class="pd-hero-grid">
            <div class="pd-hero-main">
                <span class="pd-hero-badge"><i></i>Panel Administrator · Sistem Aktif</span>

                <h1 class="pd-hero-title">
                    {{ $sapaan }}, <em>{{ $namaDepan }}</em> 👋
                </h1>

                <p class="pd-hero-desc">
                    Kelola dan pantau aktivitas program magang Diskominfo Kabupaten Grobogan
                    dari satu tempat.
                </p>

                <div class="pd-hero-actions">
                    <a href="{{ route('admin.pendaftaran') }}" class="pd-btn primary">
                        Kelola Pendaftaran
                        <b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></b>
                    </a>
                    <a href="{{ route('admin.laporan') }}" class="pd-btn ghost">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/></svg>
                        Lihat Laporan
                    </a>
                </div>
            </div>

            <div class="pd-progress">
                <div class="pd-progress-head">
                    <div>
                        <span class="pd-progress-kicker">Perlu Tindakan</span>
                        <strong>{{ $perluTindakan }} pendaftaran menunggu</strong>
                    </div>
                    <div class="pd-ring" style="--p: {{ $persenDiproses }}" title="Pendaftaran yang sudah diproses">
                        <span>{{ $persenDiproses }}%</span>
                    </div>
                </div>

                <ul class="pd-tasks">
                    @foreach($tugas as $t)
                        <li>
                            <a href="{{ $t['url'] }}" class="{{ $t['jumlah'] > 0 ? 'ada' : '' }}">
                                <span class="pd-task-num">{{ $t['jumlah'] }}</span>
                                {{ $t['label'] }}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m9 6 6 6-6 6"/></svg>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>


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


        {{-- PENDAFTAR PER BULAN (Gambar 32) --}}
        @php
            $grafik = $pendaftarPerBulan;
            $maks = max(1, max(array_column($grafik, 'total')));
            $lebar = 560;
            $tinggi = 180;
            $jarak = $lebar / max(1, count($grafik) - 1);
            $titik = [];
            foreach ($grafik as $i => $g) {
                $titik[] = [
                    'x' => round($i * $jarak, 1),
                    'y' => round($tinggi - ($g['total'] / $maks) * ($tinggi - 24) - 8, 1),
                    'label' => $g['label'],
                    'total' => $g['total'],
                ];
            }
            $garis = collect($titik)->map(fn ($t) => $t['x'] . ',' . $t['y'])->implode(' ');
            $area = '0,' . $tinggi . ' ' . $garis . ' ' . $lebar . ',' . $tinggi;
        @endphp

        <div class="premium-card ds-chart-card">

            <div class="premium-card-header">
                <div>
                    <h3 class="card-heading-title">
                        Pendaftar per Bulan
                    </h3>
                    <p class="card-heading-description">
                        Berdasarkan tanggal pengajuan, 6 bulan terakhir.
                    </p>
                </div>
                <span class="ds-chart-total">
                    {{ array_sum(array_column($grafik, 'total')) }} pendaftar
                </span>
            </div>

            <div class="ds-chart">
                <svg viewBox="-12 -12 {{ $lebar + 24 }} {{ $tinggi + 40 }}" role="img" aria-label="Grafik pendaftar per bulan">
                    <defs>
                        <linearGradient id="dsArea" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#2563EB" stop-opacity=".22"/>
                            <stop offset="100%" stop-color="#2563EB" stop-opacity="0"/>
                        </linearGradient>
                    </defs>

                    @foreach([0.25, 0.5, 0.75] as $g)
                        <line x1="0" x2="{{ $lebar }}" y1="{{ $tinggi * $g }}" y2="{{ $tinggi * $g }}" stroke="#E2E8F0" stroke-dasharray="4 6"/>
                    @endforeach
                    <line x1="0" x2="{{ $lebar }}" y1="{{ $tinggi }}" y2="{{ $tinggi }}" stroke="#E2E8F0"/>

                    <polygon points="{{ $area }}" fill="url(#dsArea)"/>
                    <polyline points="{{ $garis }}" fill="none" stroke="#2563EB" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>

                    @foreach($titik as $t)
                        <circle cx="{{ $t['x'] }}" cy="{{ $t['y'] }}" r="4.5" fill="#fff" stroke="#2563EB" stroke-width="2.5">
                            <title>{{ $t['label'] }}: {{ $t['total'] }} pendaftar</title>
                        </circle>
                        <text x="{{ $t['x'] }}" y="{{ $t['y'] - 12 }}" text-anchor="middle" font-size="12" font-weight="600" fill="#0F172A">{{ $t['total'] }}</text>
                        <text x="{{ $t['x'] }}" y="{{ $tinggi + 24 }}" text-anchor="middle" font-size="12" fill="#64748B">{{ $t['label'] }}</text>
                    @endforeach
                </svg>
            </div>

        </div>


        {{-- STATUS KUOTA DIVISI (Gambar 32) --}}
        <div class="premium-card">

            <div class="premium-card-header">
                <div>
                    <h3 class="card-heading-title">
                        Status Kuota Divisi
                    </h3>
                    <p class="card-heading-description">
                        {{ $divisiAktif }} divisi aktif dari {{ $totalDivisi }} divisi.
                    </p>
                </div>
                <a
                    href="{{ route('admin.divisi') }}"
                    class="card-link"
                >
                    Kelola
                </a>
            </div>

            <div class="ds-kuota-list">

                @if($menungguPenempatan > 0)
                    <a href="{{ route('admin.pendaftaran', ['division_id' => 'belum']) }}" class="ds-kuota-alert">
                        <strong>{{ $menungguPenempatan }}</strong>
                        pendaftaran menunggu penetapan divisi oleh Sekretariat
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                @endif

                @forelse($statusKuota as $divisi)
                    <div class="ds-kuota-item">
                        <div class="ds-kuota-info">
                            <span class="ds-kuota-name">{{ $divisi->name }}</span>
                            <span class="ds-kuota-meta">{{ $divisi->peserta_aktif }} peserta aktif</span>
                        </div>
                        <span class="ds-badge {{ $divisi->isKuotaPenuh() ? 'is-danger' : 'is-success' }}">
                            {{ $divisi->kuotaLabel() }}
                        </span>
                    </div>
                @empty
                    <div class="ds-kuota-empty">Belum ada divisi aktif.</div>
                @endforelse

            </div>

        </div>

    </div>


    {{-- =====================================================
         AKSI CEPAT
    ====================================================== --}}

    <div class="dashboard-grid ds-quick-grid">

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

                    <div class="quick-action-icon qa-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2.5"/><path d="M9 4.5V3h6v1.5"/><path d="m9 13 2 2 4-4"/></svg></div>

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

                    <div class="quick-action-icon qa-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-5h6v5"/><path d="M9.5 10h.01M14.5 10h.01"/></svg></div>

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

                    <div class="quick-action-icon qa-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg></div>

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

                    <div class="quick-action-icon qa-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></svg></div>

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

                                    @if($item->division)
                                        {{ $item->division->name }}
                                    @else
                                        <span style="color:#C2410C;font-weight:500;">Menunggu Sekretariat</span>
                                    @endif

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
                                            ? $item->created_at->locale('id')->translatedFormat('d M Y, H:i')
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