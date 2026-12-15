{{--
    GAYA PANEL ADMIN & PESERTA — diselaraskan dengan landing page.
    Dimuat di akhir layouts/app agar menimpa gaya bawaan tiap halaman.
--}}
@include('partials.peserta-dashboard-style')

<style>
    /* =====================================================
       HERO DASHBOARD ADMIN: daftar "perlu tindakan"
    ====================================================== */
    .pd-tasks {
        display: grid;
        gap: 6px;
        margin: 16px 0 0;
        padding: 0;
        list-style: none;
    }

    .pd-tasks a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 10px 8px 8px;
        border-radius: 14px;
        color: rgba(255, 255, 255, .72) !important;
        font-size: 13.5px;
        font-weight: 500;
        text-decoration: none !important;
        transition: background .25s ease, color .25s ease;
    }

    .pd-tasks a:hover { background: rgba(255, 255, 255, .14); color: #FFFFFF !important; }
    .pd-tasks a.ada { color: #FFFFFF !important; }

    .pd-tasks a svg { width: 15px; height: 15px; margin-left: auto; opacity: .6; transition: transform .25s ease; }
    .pd-tasks a:hover svg { transform: translateX(3px); opacity: 1; }

    .pd-task-num {
        min-width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        padding: 0 6px;
        border: 1.5px solid rgba(255, 255, 255, .35);
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
    }

    .pd-tasks a.ada .pd-task-num {
        border-color: #FFFFFF;
        background: #FFFFFF;
        color: #1D4ED8;
    }

    /* =====================================================
       SIDEBAR: menu aktif berupa pil biru gelap
    ====================================================== */
    .sidebar .nav-link.active {
        background: linear-gradient(135deg, #0B3A78, #1D4ED8) !important;
        color: #FFFFFF !important;
        box-shadow: 0 12px 24px -14px rgba(11, 58, 120, .8) !important;
    }

    .sidebar .nav-link.active svg,
    .sidebar .nav-link.active svg * { stroke: #FFFFFF !important; color: #FFFFFF !important; }
    .sidebar .nav-link.active::before { display: none !important; }

    .sidebar .nav-link {
        border-radius: 14px !important;
        transition: background .25s ease, color .25s ease, transform .25s ease !important;
    }

    .sidebar .nav-link:not(.active):hover { transform: translateX(3px); }

    /* =====================================================
       KARTU RINGKASAN (STATISTIK) DI SEMUA HALAMAN → BENTO
       kartu 1: biru gelap · kartu 2: biru muda · sisanya: putih
    ====================================================== */
    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > * {
        position: relative;
        overflow: hidden;
        border-radius: 22px !important;
        border: 1px solid #E6EBF3 !important;
        background: #FFFFFF !important;
        box-shadow: none !important;
        transition: transform .4s cubic-bezier(.2, .7, .2, 1), box-shadow .4s ease !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > *:hover {
        transform: translateY(-4px) !important;
        box-shadow: 0 22px 44px -26px rgba(15, 61, 122, .45) !important;
    }

    /* hilangkan garis warna/aksen bawaan di tepi kartu */
    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > *::before {
        display: none !important;
    }

    /* kartu 1: biru gelap */
    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > *:first-child {
        border-color: transparent !important;
        background:
            radial-gradient(120% 90% at 100% 100%, rgba(59, 130, 246, .35), transparent 60%),
            linear-gradient(160deg, #0B1F3F, #0F3D7A) !important;
        color: #FFFFFF !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > *:first-child *:not(svg):not(path):not(circle):not(rect):not(line):not(polyline) {
        color: #FFFFFF !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > *:first-child :is([class*="label"], [class*="note"], [class*="description"], [class*="helper"]) {
        color: rgba(255, 255, 255, .72) !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > *:first-child :is([class*="icon"]) {
        background: rgba(255, 255, 255, .14) !important;
        border: 1px solid rgba(255, 255, 255, .22) !important;
        color: #FFFFFF !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > *:first-child :is([class*="icon"]) svg {
        stroke: #FFFFFF !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > *:first-child :is([class*="badge"], [class*="pill"]) {
        background: rgba(255, 255, 255, .16) !important;
        color: #FFFFFF !important;
        border-color: transparent !important;
    }

    /* kartu 2: biru muda */
    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > *:nth-child(2) {
        border-color: transparent !important;
        background: linear-gradient(150deg, #DBEAFE, #BFDBFE) !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > *:nth-child(2) :is([class*="icon"], [class*="badge"]) {
        background: #FFFFFF !important;
    }

    /* angka besar lebih tegas */
    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) :is([class*="number"], [class*="value"]) {
        letter-spacing: -.03em !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > *:not(:first-child) :is([class$="number"], [class$="value"]) {
        color: #1D4ED8 !important;
    }

    /* ikon kartu: bulat */
    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary) > * :is([class$="-icon"], [class*="-icon "], [class$="icon-premium"]) {
        border-radius: 50% !important;
    }

    /* kartu ringkasan admin dashboard yang memakai warna inline */
    .stats-grid > .stat-card-premium:not(:first-child):not(:nth-child(2)) {
        background: #FFFFFF !important;
    }

    .stats-grid > .stat-card-premium:not(:first-child) * { color: #0F172A; }
    .stats-grid > .stat-card-premium:not(:first-child) .stat-label { color: #64748B !important; }
    .stats-grid > .stat-card-premium:not(:first-child) .stat-icon-premium { background: #EFF6FF !important; color: #2563EB !important; }
    .stats-grid > .stat-card-premium:nth-child(2) .stat-icon-premium { background: #FFFFFF !important; }
    .stats-grid > .stat-card-premium:not(:first-child) .stat-icon-premium svg { stroke: #2563EB !important; }
    .stats-grid > .stat-card-premium:not(:first-child) .stat-pill { background: #EFF6FF !important; color: #1D4ED8 !important; }
    .stats-grid > .stat-card-premium:nth-child(2) .stat-pill { background: #FFFFFF !important; }

    /* =====================================================
       KARTU KONTEN
    ====================================================== */
    .page-content :is(.premium-card, .table-card, .detail-card, .laporan-card, .akun-card,
        .form-card, .profile-form-card, .profile-summary, .registration-form-card,
        .registration-active-card, .detail-side-card, .detail-quick-card, .division-meta-card,
        .status-card, .status-detail-card, .md-card, .notification-card, .notification-item,
        .alumni-filter-card, .alumni-card, .division-card, .detail-history-card) {
        border: 1px solid #E6EBF3 !important;
        border-radius: 24px !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .03) !important;
    }

    /* judul kartu: titik biru seperti kicker landing */
    .page-content :is(.section-heading h2, .division-section-title, .laporan-section-title, .md-section-title) {
        display: flex !important;
        align-items: center;
        gap: 10px;
        letter-spacing: -.02em !important;
    }

    .page-content :is(.section-heading h2, .division-section-title, .laporan-section-title)::before {
        content: "";
        width: 8px;
        height: 8px;
        flex: none;
        border-radius: 50%;
        background: #2563EB;
        box-shadow: 0 0 0 5px rgba(37, 99, 235, .14);
    }

    /* =====================================================
       TOMBOL: berbentuk pil
    ====================================================== */
    .page-content :is(.btn, .laporan-btn, .akun-btn, .md-action, .dashboard-action,
        .detail-button, .form-button, .profile-button, .registration-button,
        .notification-action, .division-button, .alumni-button,
        button[type="submit"], a[class*="btn-"], button[class*="btn-"]) {
        border-radius: 999px !important;
    }

    .page-content :is(.btn-primary, .laporan-btn-primary, .akun-btn-primary) {
        background: linear-gradient(135deg, #0B3A78, #1D4ED8) !important;
        border-color: transparent !important;
        box-shadow: 0 10px 22px -14px rgba(11, 58, 120, .8) !important;
    }

    /* =====================================================
       TABEL
    ====================================================== */
    .page-content table thead th {
        background: #F6F9FE !important;
        color: #64748B !important;
        font-size: 11.5px !important;
        font-weight: 600 !important;
        letter-spacing: .08em !important;
        text-transform: uppercase;
        border-bottom: 0 !important;
    }

    .page-content table thead th:first-child { border-radius: 12px 0 0 12px; }
    .page-content table thead th:last-child { border-radius: 0 12px 12px 0; }

    .page-content table tbody tr {
        transition: background .2s ease;
    }

    .page-content table tbody tr:hover td {
        background: #F8FBFF !important;
    }

    .page-content table tbody td {
        border-color: #EEF2F7 !important;
    }

    /* =====================================================
       LENCANA STATUS: pil lembut
    ====================================================== */
    .page-content :is(.status-pill, .detail-status-pill, .laporan-peserta-badge, .division-status,
        .alumni-status-badge, .notification-new-badge) {
        border-radius: 999px !important;
    }

    /* =====================================================
       BANNER BIRU GELAP DI HALAMAN (mis. detail divisi peserta)
       → gradasi langit + foto kantor samar
    ====================================================== */
    .page-content :is(.detail-hero, .detail-final-cta) {
        position: relative;
        overflow: hidden;
        isolation: isolate;
        border-radius: 28px !important;
        background:
            radial-gradient(120% 70% at 50% 0%, rgba(255, 255, 255, .12), transparent 60%),
            linear-gradient(110deg, rgba(11, 58, 120, .94) 0%, rgba(23, 86, 194, .86) 55%, rgba(59, 130, 246, .8) 100%),
            url('{{ asset('images/kantor-diskominfo.jpg') }}') center 40% / cover no-repeat !important;
    }

    @media (prefers-reduced-motion: reduce) {
        .sidebar .nav-link { transition: none !important; }
    }
</style>
