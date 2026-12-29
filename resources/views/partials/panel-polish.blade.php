{{--
    GAYA PANEL ADMIN & PESERTA — diselaraskan dengan landing page.
    Dimuat di akhir layouts/app agar menimpa gaya bawaan tiap halaman.
--}}
@php $bagian = $bagian ?? 'semua'; @endphp

@if($bagian !== 'skrip')
@include('partials.peserta-dashboard-style')
@endif

@if($bagian !== 'skrip')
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
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > * {
        position: relative;
        overflow: hidden;
        border-radius: 22px !important;
        border: 1px solid #E6EBF3 !important;
        background: #FFFFFF !important;
        box-shadow: none !important;
        transition: transform .4s cubic-bezier(.2, .7, .2, 1), box-shadow .4s ease !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > *:hover {
        transform: translateY(-4px) !important;
        box-shadow: 0 22px 44px -26px rgba(15, 61, 122, .45) !important;
    }

    /* hilangkan garis warna/aksen bawaan di tepi kartu */
    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > *::before {
        display: none !important;
    }

    /* kartu 1: biru gelap */
    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > *:first-child {
        border-color: transparent !important;
        background:
            radial-gradient(120% 90% at 100% 100%, rgba(59, 130, 246, .35), transparent 60%),
            linear-gradient(160deg, #0B1F3F, #0F3D7A) !important;
        color: #FFFFFF !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > *:first-child *:not(svg):not(path):not(circle):not(rect):not(line):not(polyline) {
        color: #FFFFFF !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > *:first-child :is([class*="label"], [class*="note"], [class*="description"], [class*="helper"]) {
        color: rgba(255, 255, 255, .72) !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > *:first-child :is([class*="icon"]) {
        background: rgba(255, 255, 255, .14) !important;
        border: 1px solid rgba(255, 255, 255, .22) !important;
        color: #FFFFFF !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > *:first-child :is([class*="icon"]) svg {
        stroke: #FFFFFF !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > *:first-child :is([class*="badge"], [class*="pill"]) {
        background: rgba(255, 255, 255, .16) !important;
        color: #FFFFFF !important;
        border-color: transparent !important;
    }

    /* kartu 2: biru muda */
    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > *:nth-child(2) {
        border-color: transparent !important;
        background: linear-gradient(150deg, #DBEAFE, #BFDBFE) !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > *:nth-child(2) :is([class*="icon"], [class*="badge"]) {
        background: #FFFFFF !important;
    }

    /* angka besar lebih tegas */
    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) :is([class*="number"], [class*="value"]) {
        letter-spacing: -.03em !important;
    }

    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > *:not(:first-child) :is([class$="number"], [class$="value"]) {
        color: #1D4ED8 !important;
    }

    /* ikon kartu: bulat */
    :is(.stats-grid, .division-stats, .alumni-summary-grid, .laporan-stat-grid,
        .akun-stats, .notification-summary, .status-summary, .detail-quick-grid) > * :is([class$="-icon"], [class*="-icon "], [class$="icon-premium"]) {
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

    /* =====================================================
       HEADER ATAS + LOGO SIDEBAR — rapi, sejajar, bergaya landing
    ====================================================== */
    .app-shell .sidebar-brand {
        height: 76px !important;
        min-height: 76px !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 20px !important;
        border-bottom: 1px solid #E6EBF3 !important;
        margin-bottom: 8px !important;
    }

    .app-shell .brand-link {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        min-width: 0;
        text-decoration: none !important;
    }

    .app-shell .brand-visual { position: relative; flex: none; }

    .app-shell .brand-mark {
        width: 42px !important;
        height: 42px !important;
        transition: transform .4s cubic-bezier(.2, .7, .2, 1);
    }

    .app-shell .brand-link:hover .brand-mark { transform: rotate(-6deg) scale(1.05); }
    .app-shell .brand-status { display: none !important; }

    .app-shell .brand-content {
        display: flex !important;
        flex-direction: column !important;
        gap: 2px !important;
        min-width: 0;
    }

    .app-shell .brand-title {
        color: #0F172A !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        letter-spacing: -.02em !important;
        line-height: 1.2 !important;
        white-space: nowrap;
    }

    .app-shell .brand-subtitle {
        display: inline-flex !important;
        align-items: center;
        gap: 6px;
        color: #64748B !important;
        font-size: 12px !important;
        font-weight: 500 !important;
        line-height: 1.2 !important;
        white-space: nowrap;
    }

    .app-shell .brand-subtitle::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #22C55E;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, .18);
    }

    .app-shell .topbar {
        position: sticky !important;
        top: 0;
        z-index: 40;
        height: 76px !important;
        padding: 0 28px !important;
        background: rgba(255, 255, 255, .86) !important;
        backdrop-filter: blur(14px) saturate(1.4) !important;
        -webkit-backdrop-filter: blur(14px) saturate(1.4) !important;
        border-bottom: 1px solid #E6EBF3 !important;
    }

    .app-shell .topbar::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(37, 99, 235, .45), transparent);
        pointer-events: none;
    }

    .app-shell .topbar .page-heading {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .app-shell .topbar .page-kicker {
        display: inline-flex !important;
        align-items: center;
        gap: 6px;
        width: fit-content;
        margin: 0 !important;
        padding: 0 !important;
        color: #94A3B8 !important;
        font-size: 12px !important;
        font-weight: 500 !important;
        letter-spacing: .01em;
    }

    .app-shell .topbar .page-kicker::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #2563EB;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
    }

    .app-shell .topbar .page-title {
        color: #0F172A !important;
        font-size: 21px !important;
        font-weight: 700 !important;
        letter-spacing: -.025em !important;
        line-height: 1.2 !important;
    }

    .app-shell .topbar-right { gap: 8px !important; }

    .app-shell .topbar-date {
        height: 42px !important;
        padding: 0 16px !important;
        border: 0 !important;
        border-radius: 999px !important;
        background: #F1F5F9 !important;
        color: #334155 !important;
        font-size: 13px !important;
        font-weight: 500 !important;
    }

    .app-shell .notification-button {
        position: relative;
        width: 42px !important;
        height: 42px !important;
        border: 0 !important;
        border-radius: 50% !important;
        background: #F1F5F9 !important;
        transition: background .25s ease, transform .25s ease !important;
    }

    .app-shell .notification-button:hover {
        background: #0F172A !important;
        color: #FFFFFF !important;
        transform: translateY(-1px);
    }

    .app-shell .notification-button:hover svg { stroke: #FFFFFF !important; }

    .app-shell .topbar-divider { display: none !important; }

    .app-shell .topbar-user {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        height: 46px;
        margin-left: 4px;
        padding: 4px 4px 4px 16px !important;
        border: 1px solid #E6EBF3 !important;
        border-left: 1px solid #E6EBF3 !important;
        border-radius: 999px !important;
        background: #FFFFFF !important;
        transition: border-color .25s ease, box-shadow .25s ease;
    }

    .app-shell .topbar-user:hover {
        border-color: #BFDBFE !important;
        box-shadow: 0 10px 24px -18px rgba(15, 61, 122, .6);
    }

    .app-shell .topbar-user-text {
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-end !important;
        gap: 1px;
    }

    .app-shell .topbar-user-name {
        color: #0F172A !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        line-height: 1.2 !important;
        white-space: nowrap;
    }

    .app-shell .topbar-user-role {
        color: #64748B !important;
        font-size: 11.5px !important;
        font-weight: 500 !important;
        line-height: 1.2 !important;
    }

    .app-shell .topbar .avatar {
        width: 36px !important;
        height: 36px !important;
        border-radius: 50% !important;
        background: linear-gradient(135deg, #0B3A78, #2563EB) !important;
        font-size: 14px !important;
        font-weight: 700 !important;
    }

    @media (max-width: 900px) {
        .app-shell .topbar { padding: 0 16px !important; height: 68px !important; }
        .app-shell .topbar-date { display: none !important; }
        .app-shell .topbar-user { padding: 3px !important; height: auto; }
        .app-shell .topbar-user-text { display: none !important; }
        .app-shell .topbar .page-title { font-size: 18px !important; }
    }

    /* kolom yang terisi otomatis dari profil */
    .page-content .registration-input:is([readonly], :disabled) {
        background: #F6F9FE !important;
        border-color: #E6EBF3 !important;
        color: #475569 !important;
        cursor: not-allowed;
        box-shadow: none !important;
    }

    .registration-profile-link {
        color: #2563EB !important;
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    /* =====================================================
       NOTIFIKASI ala WhatsApp:
       daftar menampilkan cuplikan singkat; klik kartu = pesan terbuka
       penuh + otomatis ditandai dibaca. Klik lagi untuk menutup.
    ====================================================== */
    .notification-card {
        position: relative;
        cursor: pointer;
        transition: transform .25s ease, box-shadow .25s ease, background .25s ease !important;
    }

    .notification-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 36px -24px rgba(15, 61, 122, .45) !important;
    }

    .notification-card.is-open { cursor: default; transform: none; }

    /* cuplikan: satu baris dengan titik-titik */
    .notification-card .notification-message {
        display: -webkit-box !important;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 0 !important;
    }

    .notification-card.is-open .notification-message {
        display: block !important;
        -webkit-line-clamp: unset;
        overflow: visible;
        white-space: pre-line;
        color: #334155 !important;
    }

    /* detail tambahan disembunyikan sampai kartu dibuka */
    .notification-card:not(.is-open) :is(.notification-meta, .notification-actions,
        .notification-type-row, .notification-footer) {
        display: none !important;
    }

    .notification-card.is-open :is(.notification-meta, .notification-actions,
        .notification-type-row, .notification-footer) {
        animation: notifReveal .3s ease both;
    }

    @keyframes notifReveal {
        from { opacity: 0; transform: translateY(-4px); }
        to { opacity: 1; transform: none; }
    }

    /* tanda panah buka/tutup di pojok kanan bawah */
    .notification-card::after {
        content: "" !important;
        position: absolute !important;
        right: 18px !important;
        bottom: 16px !important;
        top: auto !important;
        left: auto !important;
        width: 8px !important;
        height: 8px !important;
        border-right: 2px solid #94A3B8;
        border-bottom: 2px solid #94A3B8;
        background: none !important;
        transform: rotate(45deg);
        transition: transform .3s ease;
        opacity: 1 !important;
        pointer-events: none;
    }

    .notification-card.is-open::after { transform: rotate(-135deg); }

    /* tautan ke halaman terkait: muncul setelah dibuka */
    .notif-open-link { display: none; }

    .notification-card.is-open .notif-open-link {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 12px 0 2px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #EFF6FF;
        color: #1D4ED8 !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        animation: notifReveal .3s ease both;
    }

    .notification-card.is-open .notif-open-link:hover { background: #0F172A; color: #FFFFFF !important; }

    /* admin sudah punya tombol "Lihat Pendaftaran", jadi tidak perlu dobel */
    .notification-card:has(.notification-action-primary) .notif-open-link { display: none !important; }

    /* peserta: sejajarkan dengan isi pesan */
    .notification-card-inner + .notif-open-link,
    .notification-card.is-open .notification-card-inner ~ .notif-open-link {
        margin: -10px 0 20px 80px !important;
    }

    @media (max-width: 640px) {
        .notification-card.is-open .notification-card-inner ~ .notif-open-link { margin-left: 20px !important; }
    }

    /* belum dibaca: latar biru pucat + judul tebal, seperti chat baru */
    .notification-card.unread { background: linear-gradient(90deg, #F3F8FF, #FFFFFF 70%) !important; }
    .notification-card:not(.unread):not(.is-open) { opacity: .9; }
    .notification-card:not(.unread) :is(.notification-title, h3) { font-weight: 600 !important; color: #334155 !important; }

    /* =====================================================
       DETAIL PENDAFTARAN (ADMIN): banner peserta + tahapan
    ====================================================== */
    .detail-page { background: transparent !important; padding-top: 4px !important; }

    .fp-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px 6px 8px;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 999px;
        background: rgba(255, 255, 255, .12);
        color: #FFFFFF !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        backdrop-filter: blur(8px);
        transition: background .25s ease, transform .25s ease;
    }

    .fp-back svg { width: 16px !important; height: 16px !important; flex: none; }
    .fp-back:hover { background: rgba(255, 255, 255, .22); transform: translateX(-2px); }

    .dt-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 22px 28px 24px;
        border-radius: 28px;
        color: #FFFFFF;
        background: #0B3A78;
        box-shadow: 0 30px 60px -38px rgba(11, 58, 120, .75);
    }

    .dt-hero-photo {
        position: absolute; inset: 0; z-index: -3;
        width: 100%; height: 100%; object-fit: cover; object-position: 50% 40%;
    }

    .dt-hero-tint {
        position: absolute; inset: 0; z-index: -2;
        background:
            radial-gradient(60% 90% at 15% 30%, rgba(11, 58, 120, .6), transparent 70%),
            linear-gradient(110deg, rgba(11, 58, 120, .94) 0%, rgba(23, 86, 194, .84) 55%, rgba(59, 130, 246, .74) 100%);
    }

    .dt-hero-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; }

    .dt-id {
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, .14);
        color: rgba(255, 255, 255, .9);
        font-size: 12.5px;
        font-weight: 600;
        letter-spacing: .02em;
    }

    .dt-hero-main {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-top: 22px;
    }

    .dt-person { display: flex; align-items: center; gap: 18px; min-width: 0; }

    .dt-avatar {
        width: 74px; height: 74px; flex: none;
        display: grid; place-items: center; overflow: hidden;
        border: 3px solid rgba(255, 255, 255, .7);
        border-radius: 24px;
        background: #FFFFFF;
        color: #1D4ED8;
        font-size: 30px; font-weight: 700;
        box-shadow: 0 16px 30px -14px rgba(8, 30, 70, .6);
    }

    .dt-avatar img { width: 100%; height: 100%; object-fit: cover; }

    .dt-kicker {
        color: rgba(255, 255, 255, .7);
        font-size: 11.5px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase;
    }

    .dt-name {
        margin: 4px 0 0 !important;
        color: #FFFFFF !important;
        font-size: clamp(22px, 2.4vw, 30px) !important;
        font-weight: 700 !important;
        letter-spacing: -.02em !important;
    }

    .dt-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; }

    .dt-chips span {
        padding: 4px 11px;
        border: 1px solid rgba(255, 255, 255, .24);
        border-radius: 999px;
        background: rgba(255, 255, 255, .1);
        font-size: 12.5px; font-weight: 500;
        backdrop-filter: blur(6px);
    }

    .dt-status { display: flex; flex-direction: column; align-items: flex-end; gap: 8px; text-align: right; flex: none; max-width: 340px; }
    .dt-status p { margin: 0; color: rgba(255, 255, 255, .8); font-size: 13px; line-height: 1.5; }

    .dt-status-pill {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #FFFFFF;
        font-size: 13.5px; font-weight: 700;
    }

    .dt-status-pill i { width: 8px; height: 8px; border-radius: 50%; background: currentColor; box-shadow: 0 0 0 4px color-mix(in srgb, currentColor 20%, transparent); }
    .dt-status-pill.ok { color: #047857; }
    .dt-status-pill.warn { color: #B45309; }
    .dt-status-pill.bad { color: #B91C1C; }
    .dt-status-pill.wait { color: #1D4ED8; }
    .dt-doc { margin-top: 4px; }

    /* tahapan horizontal */
    .dt-steps {
        position: relative;
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 8px;
        margin: 24px 0 0;
        padding: 14px;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 20px;
        background: rgba(255, 255, 255, .1);
        backdrop-filter: blur(12px);
        list-style: none;
    }

    .dt-steps li { position: relative; display: flex; align-items: center; gap: 10px; min-width: 0; }

    .dt-steps li:not(:last-child)::after {
        content: "";
        position: absolute;
        top: 50%;
        left: calc(30px + 8px);
        right: 8px;
        height: 2px;
        border-radius: 2px;
        background: rgba(255, 255, 255, .18);
        transform: translateY(-50%);
        z-index: -1;
        display: none;
    }

    .dt-step-dot {
        width: 30px; height: 30px; flex: none;
        display: grid; place-items: center;
        border: 1.5px solid rgba(255, 255, 255, .4);
        border-radius: 50%;
        font-size: 12px; font-weight: 700;
    }

    .dt-step-dot svg { width: 14px; height: 14px; }
    .dt-steps li.done .dt-step-dot { border-color: #FFFFFF; background: #FFFFFF; color: #1D4ED8; }
    .dt-steps li.gagal .dt-step-dot { border-color: #FECACA; background: #FEE2E2; color: #B91C1C; }
    .dt-steps li.now .dt-step-dot { border-color: #FFFFFF; animation: pdPulse 2s ease-out infinite; }

    .dt-step-text { display: flex; flex-direction: column; min-width: 0; }
    .dt-step-text strong { font-size: 13px; font-weight: 600; }
    .dt-step-text small { overflow: hidden; color: rgba(255, 255, 255, .7); font-size: 11.5px; text-overflow: ellipsis; white-space: nowrap; }
    .dt-steps li:not(.done):not(.now):not(.gagal) { opacity: .6; }

    /* kartu isi detail */
    .detail-page .detail-card,
    .detail-page :is(.detail-verification, .detail-completed) {
        border: 1px solid #E6EBF3 !important;
        border-radius: 24px !important;
        box-shadow: none !important;
        overflow: hidden;
    }

    .detail-page .detail-card-header {
        padding-bottom: 14px !important;
        border-bottom: 1px dashed #E2E8F0 !important;
        background: transparent !important;
    }

    .detail-page .detail-card-title {
        display: flex !important;
        align-items: center;
        gap: 10px;
        font-size: 16px !important;
        font-weight: 700 !important;
        letter-spacing: -.01em !important;
    }

    .detail-page .detail-card-title::before {
        content: "";
        width: 8px; height: 8px; flex: none;
        border-radius: 50%;
        background: #2563EB;
        box-shadow: 0 0 0 5px rgba(37, 99, 235, .14);
    }

    .detail-page .detail-data-item {
        border: 0 !important;
        border-radius: 16px !important;
        background: #F6F9FE !important;
        transition: background .2s ease;
    }

    .detail-page .detail-data-item:hover { background: #EFF6FF !important; }

    .detail-page .detail-data-label {
        color: #64748B !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        letter-spacing: .08em !important;
    }

    .detail-page .detail-data-value {
        color: #0F172A !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        word-break: break-word;
    }

    .detail-page :is(.detail-form-select, .detail-form-textarea, .detail-form-file) {
        border-color: #E2E8F0 !important;
        border-radius: 14px !important;
        background-color: #F8FAFC !important;
    }

    .detail-page .detail-submit { border-radius: 999px !important; }

    /* tombol .secondary tetap putih dengan tulisan biru supaya terbaca */
    .detail-page .detail-submit:not(.secondary) {
        background: linear-gradient(135deg, #0B3A78, #1D4ED8) !important;
    }

    .detail-page .detail-document-link { border-radius: 999px !important; }

    .detail-page .detail-timeline-item::before { box-shadow: 0 0 0 4px rgba(37, 99, 235, .15); }

    @media (max-width: 1100px) {
        .dt-hero-main { flex-direction: column; align-items: flex-start; }
        .dt-status { align-items: flex-start; text-align: left; max-width: none; }
        .dt-steps { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 560px) {
        .dt-hero { padding: 18px; }
        .dt-avatar { width: 58px; height: 58px; font-size: 24px; border-radius: 18px; }
        .dt-steps { grid-template-columns: 1fr; }
        .dt-id { display: none; }
        .dt-person { align-items: flex-start; }
        .fp-back { white-space: nowrap; }
    }

    /* =====================================================
       PENDAFTARAN AKTIF (PESERTA)
    ====================================================== */
    .registration-page:has(.ra-hero) :is(.registration-steps, .registration-header, .registration-hero) { display: none !important; }

    .ra-hero .dt-status-pill { font-size: 13px; }
    .ra-desc { max-width: 620px; margin: 8px 0 0; color: rgba(255, 255, 255, .82); font-size: 14.5px; line-height: 1.65; }
    .ra-actions { flex: none; }

    .ra-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 18px;
        margin-bottom: 22px;
    }

    .ra-card {
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        padding: 22px;
        border-radius: 24px;
        transition: transform .35s cubic-bezier(.2, .7, .2, 1), box-shadow .35s ease;
    }

    .ra-card:hover { transform: translateY(-3px); box-shadow: 0 22px 44px -28px rgba(15, 61, 122, .5); }

    .ra-card.navy { background: radial-gradient(120% 90% at 100% 100%, rgba(59, 130, 246, .35), transparent 60%), linear-gradient(160deg, #0B1F3F, #0F3D7A); color: #FFFFFF; }
    .ra-card.accent { background: linear-gradient(150deg, #DBEAFE, #BFDBFE); color: #0F2E5C; }
    .ra-card.white { background: #FFFFFF; border: 1px solid #E6EBF3; color: #0F172A; }

    .ra-card-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 14px; }
    .ra-label { font-size: 12px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; opacity: .75; }

    .ra-icon { width: 36px; height: 36px; display: grid; place-items: center; border-radius: 50%; background: #FFFFFF; color: #1D4ED8; }
    .ra-icon svg { width: 17px; height: 17px; }
    .ra-card.navy .ra-icon { background: rgba(255, 255, 255, .14); border: 1px solid rgba(255, 255, 255, .22); color: #FFFFFF; }
    .ra-card.white .ra-icon { background: #EFF6FF; }

    .ra-title { margin: 0 !important; color: inherit !important; font-size: 19px !important; font-weight: 700 !important; line-height: 1.3 !important; letter-spacing: -.02em !important; }
    .ra-tag { width: fit-content; margin-top: 10px; padding: 4px 11px; border-radius: 999px; background: rgba(255, 255, 255, .14); font-size: 12px; font-weight: 600; }
    .ra-text { margin: 12px 0 0; font-size: 13.5px; line-height: 1.6; opacity: .78; }

    .ra-link {
        display: inline-flex; align-items: center; gap: 6px; width: fit-content;
        margin-top: auto; padding-top: 16px;
        color: #FFFFFF !important; font-size: 13.5px; font-weight: 600; text-decoration: none !important;
    }

    .ra-link svg { width: 15px; height: 15px; transition: transform .25s ease; }
    .ra-link:hover svg { transform: translate(2px, -2px); }

    .ra-list { display: grid; gap: 10px; margin: 0; }
    .ra-list div { display: flex; justify-content: space-between; gap: 12px; padding-bottom: 10px; border-bottom: 1px dashed rgba(15, 46, 92, .15); }
    .ra-list div:last-child { border-bottom: 0; padding-bottom: 0; }
    .ra-list dt { color: #475569; font-size: 13px; }
    .ra-list dd { margin: 0; color: #0F172A; font-size: 13.5px; font-weight: 600; text-align: right; }

    .ra-docs { display: grid; gap: 8px; margin: 0; padding: 0; list-style: none; }

    .ra-docs li {
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
        padding: 11px 12px; border-radius: 14px; background: #F6F9FE;
        font-size: 13.5px; font-weight: 600;
    }

    .ra-docs a {
        padding: 5px 12px; border-radius: 999px; background: #0F172A;
        color: #FFFFFF !important; font-size: 12px; font-weight: 600; text-decoration: none !important;
        transition: background .25s ease;
    }

    .ra-docs a:hover { background: #2563EB; }
    .ra-docs em { color: #94A3B8; font-size: 12px; font-style: normal; font-weight: 500; }

    @media (max-width: 1100px) {
        .ra-grid { grid-template-columns: 1fr 1fr; }
        .ra-grid .navy { grid-column: 1 / -1; }
    }

    @media (max-width: 640px) {
        .ra-grid { grid-template-columns: 1fr; }
    }

    /* =====================================================
       INFORMASI DIVISI (PESERTA): banner + kartu ala landing
    ====================================================== */
    .division-page { background: transparent !important; }
    .division-page :is(.division-info, .division-hero, .division-breadcrumb, .division-section-header) { display: none !important; }

    .dv-hero-main { align-items: center !important; margin-top: 4px !important; }

    .dv-stats { display: flex; gap: 10px; flex: none; }

    .dv-stats div {
        min-width: 104px;
        padding: 14px 16px;
        border: 1px solid rgba(255, 255, 255, .24);
        border-radius: 18px;
        background: rgba(255, 255, 255, .1);
        backdrop-filter: blur(10px);
    }

    .dv-stats div.hl { background: #FFFFFF; color: #0F3D7A; border-color: transparent; }
    .dv-stats strong { display: block; font-size: 28px; font-weight: 700; line-height: 1; letter-spacing: -.03em; }
    .dv-stats span { display: block; margin-top: 6px; font-size: 12px; opacity: .8; }

    .dv-me {
        display: flex; align-items: center; gap: 12px;
        margin-top: 20px; padding: 12px 16px 12px 12px;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 18px;
        background: rgba(255, 255, 255, .1);
        backdrop-filter: blur(10px);
        font-size: 13.5px; line-height: 1.5;
    }

    .dv-me-icon {
        width: 34px; height: 34px; flex: none;
        display: grid; place-items: center;
        border-radius: 50%; background: #FFFFFF; color: #1D4ED8;
    }

    .dv-me-icon svg { width: 17px; height: 17px; }

    .dv-grid { margin-bottom: 26px; }
    .dv-grid .lp2-div-card { transition: transform .35s cubic-bezier(.2, .7, .2, 1), box-shadow .35s ease; }
    .dv-grid .lp2-div-card:hover { transform: translateY(-4px); box-shadow: 0 22px 44px -28px rgba(15, 61, 122, .45); }
    .dv-grid .lp2-div-card.is-match { border-color: #93C5FD; box-shadow: 0 0 0 3px rgba(37, 99, 235, .1); }

    .dv-match {
        position: absolute; z-index: 2; right: 12px; top: 12px;
        padding: 5px 11px; border-radius: 999px;
        background: #1D4ED8; color: #FFFFFF;
        font-size: 12px; font-weight: 600;
        box-shadow: 0 8px 18px -8px rgba(29, 78, 216, .8);
    }

    /* detail divisi */
    .dd-hero { padding-bottom: 28px; }
    .dd-body { margin-top: 26px; max-width: 760px; }
    .dd-title { font-size: clamp(24px, 3vw, 34px) !important; line-height: 1.2 !important; }
    .dd-chip.ok { background: #FFFFFF !important; color: #1D4ED8; font-weight: 700 !important; border-color: transparent !important; }
    .dd-hero .pd-hero-actions { margin-top: 22px; }
    .detail-page:has(.dd-hero) .detail-topbar { display: none !important; }

    @media (max-width: 900px) {
        .dv-stats { width: 100%; }
        .dv-stats div { flex: 1; min-width: 0; }
    }

    /* =====================================================
       STATUS PENDAFTARAN (PESERTA)
    ====================================================== */
    .status-page { background: transparent !important; }
    .status-page:has(.st-hero) .status-header { display: none !important; }
    .st-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 10px; flex: none; max-width: 420px; }
    .status-repair-box { scroll-margin-top: 100px; }

    /* kotak "status saat ini" lama sudah diwakili banner */
    .status-page:has(.st-hero) .status-hero { display: none !important; }

    .status-page .status-card {
        border: 1px solid #E6EBF3 !important;
        border-radius: 24px !important;
        box-shadow: none !important;
    }

    .status-page .status-detail-item {
        border: 0 !important;
        border-radius: 14px !important;
        background: #F6F9FE !important;
    }

    .status-page .status-document-link,
    .status-page .status-repair-box button { border-radius: 999px !important; }

    .status-page .status-repair-box {
        border-radius: 20px !important;
        border: 1.5px dashed #FCD34D !important;
        background: #FFFBEB !important;
    }

    @media (max-width: 1100px) {
        .st-actions { justify-content: flex-start; max-width: none; }
    }

    /* =====================================================
       NOTIFIKASI & PROFIL (PESERTA)
    ====================================================== */
    .notification-page, .profile-page { background: transparent !important; }
    .nt-main { align-items: center !important; margin-top: 4px !important; }
    .nt-form { margin: 20px 0 0; }
    .notification-page:has(.nt-hero) :is(.notification-breadcrumb, nav.notification-breadcrumb) { display: none !important; }

    .pf-main { align-items: center !important; margin-top: 0 !important; }
    .pf-meter { width: 330px; flex: none; animation: none !important; }
    .pf-missing { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 14px; }
    .pf-missing span { padding: 4px 10px; border-radius: 999px; background: rgba(255, 255, 255, .95); color: #B45309; font-size: 12px; font-weight: 600; }
    /* avatar & nama sudah tampil di banner */
    .profile-page:has(.pf-hero) .profile-summary-top { display: none !important; }
    .pf-ok { margin: 12px 0 0; color: rgba(255, 255, 255, .8); font-size: 13px; }

    /* kartu ringkasan profil di kiri & formulir */
    .profile-page .profile-summary,
    .profile-page .profile-form-card {
        border: 1px solid #E6EBF3 !important;
        border-radius: 24px !important;
        box-shadow: none !important;
        overflow: hidden;
    }

    .profile-page .profile-summary-top {
        background:
            radial-gradient(120% 90% at 100% 100%, rgba(59, 130, 246, .35), transparent 60%),
            linear-gradient(160deg, #0B1F3F, #0F3D7A) !important;
    }

    .profile-page .profile-section {
        border-radius: 20px !important;
    }

    .profile-page :is(.profile-control, select) {
        border-color: #E2E8F0 !important;
        border-radius: 14px !important;
        background-color: #F8FAFC !important;
    }

    .profile-page :is(.profile-control, select):focus {
        background-color: #FFFFFF !important;
        border-color: #2563EB !important;
    }

    .profile-page :is(button, a)[class*="profile-"][class*="btn"], .profile-page button[type="submit"] { border-radius: 999px !important; }

    @media (max-width: 1100px) {
        .pf-meter { width: 100%; }
    }

    /* =====================================================
       IKON GARIS (pengganti emoji): Aksi Cepat & Laporan
    ====================================================== */
    .quick-action-icon,
    .laporan-stat-icon,
    .laporan-peserta-icon {
        display: grid !important;
        place-items: center !important;
        border-radius: 14px !important;
        font-size: 0 !important;
    }

    .quick-action-icon svg,
    .laporan-stat-icon svg,
    .laporan-peserta-icon svg { width: 22px !important; height: 22px !important; }

    .quick-action-icon {
        width: 48px !important;
        height: 48px !important;
        color: #FFFFFF !important;
        box-shadow: 0 10px 20px -10px var(--qa-shadow, rgba(37, 99, 235, .7)) !important;
        transition: transform .35s cubic-bezier(.2, .7, .2, 1) !important;
    }

    .quick-action-icon.qa-blue { background: linear-gradient(135deg, #1D4ED8, #60A5FA) !important; --qa-shadow: rgba(37, 99, 235, .7); }
    .quick-action-icon.qa-green { background: linear-gradient(135deg, #047857, #34D399) !important; --qa-shadow: rgba(5, 150, 105, .6); }
    .quick-action-icon.qa-amber { background: linear-gradient(135deg, #D97706, #FBBF24) !important; --qa-shadow: rgba(217, 119, 6, .6); }
    .quick-action-icon.qa-violet { background: linear-gradient(135deg, #0B3A78, #2563EB) !important; --qa-shadow: rgba(11, 58, 120, .7); }

    .quick-action {
        border-radius: 20px !important;
        transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease, background .3s ease !important;
    }

    .quick-action:hover {
        transform: translateY(-3px);
        border-color: #BFDBFE !important;
        background: #F8FBFF !important;
        box-shadow: 0 18px 36px -26px rgba(15, 61, 122, .5) !important;
    }

    .quick-action:hover .quick-action-icon { transform: rotate(-8deg) scale(1.06); }

    .laporan-peserta-icon {
        width: 48px !important;
        height: 48px !important;
        background: linear-gradient(135deg, #1D4ED8, #60A5FA) !important;
        color: #FFFFFF !important;
    }

    .laporan-peserta-icon.smk { background: linear-gradient(135deg, #0B3A78, #2563EB) !important; }

    /* =====================================================
       BANNER HALAMAN ADMIN (Kelola Divisi, Pendaftaran, Alumni,
       Notifikasi, Laporan, Akun Pengelola)
    ====================================================== */
    .pb-hero { margin-bottom: 20px; }
    .pb-main { align-items: center !important; margin-top: 2px !important; }
    .pb-actions { margin-top: 20px !important; }
    .pb-form { margin: 0; }
    .pb-actions .pd-btn.ghost svg { width: 16px; height: 16px; }

    :is(.division-page, .pendaftaran-page, .alumni-page, .notification-page, .laporan-page, .akun-page) {
        background: transparent !important;
    }

    /* judul lama di halaman digantikan banner */
    :is(.division-page, .pendaftaran-page, .notification-page, .laporan-page, .akun-page):has(.pb-hero)
        :is(.division-header, .pendaftaran-header, .notification-header, .laporan-hero, .akun-hero) {
        display: none !important;
    }

    #tambah-admin { scroll-margin-top: 100px; }
    #tambah-admin:target { box-shadow: 0 0 0 3px rgba(37, 99, 235, .25) !important; }

    /* =====================================================
       KELOLA DIVISI: tombol aksi kartu rapi (3 kolom + kuota penuh lebar)
    ====================================================== */
    .division-page .division-actions {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 8px !important;
        align-items: stretch;
    }

    .division-page .division-actions > * {
        grid-column: auto !important;
        display: flex !important;
        min-width: 0;
        margin: 0 !important;
    }

    .division-page .division-actions > form { order: 2; }
    .division-page .division-actions > :first-child { order: 1; }
    .division-page .division-actions > form:has(.division-action.kuota) { order: 4; grid-column: 1 / -1 !important; }
    .division-page .division-actions > :last-child:not(:has(.kuota)) { order: 3; }

    .division-page .division-action {
        width: 100% !important;
        min-height: 40px !important;
        padding: 0 10px !important;
        border-radius: 999px !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        white-space: nowrap;
        transition: background .2s ease, transform .2s ease, box-shadow .2s ease !important;
    }

    .division-page .division-action.kuota {
        justify-content: center;
        gap: 8px;
        border: 1px dashed #CBD5E1 !important;
        background: #F8FAFC !important;
        color: #334155 !important;
    }

    .division-page .division-action.kuota::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #EF4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, .15);
    }

    .division-page .division-action.kuota.is-penuh::before { background: #10B981; box-shadow: 0 0 0 3px rgba(16, 185, 129, .15); }

    .division-page .division-action.kuota:hover { background: #EFF6FF !important; border-color: #93C5FD !important; }

    @media (prefers-reduced-motion: reduce) {
        .sidebar .nav-link { transition: none !important; }
    }
</style>
@endif

@if($bagian !== 'gaya')
<script>
/* Kartu notifikasi ala WhatsApp: klik = buka pesan lengkap & tandai dibaca. */
(function () {
    var token = document.querySelector('meta[name="csrf-token"]');
    token = token ? token.getAttribute('content') : '';

    function kurangiBadge() {
        document.querySelectorAll('.live-count, .nav-badge').forEach(function (el) {
            var n = parseInt(el.textContent, 10);
            if (!isNaN(n)) {
                n = Math.max(0, n - 1);
                el.textContent = n;
                if (n === 0) { el.style.display = 'none'; }
            }
        });
    }

    function tandaiDibaca(kartu) {
        if (!kartu.classList.contains('unread') || !kartu.dataset.readUrl) { return; }
        kartu.classList.remove('unread');
        kartu.querySelectorAll('.notification-read-status.unread').forEach(function (el) {
            el.classList.remove('unread');
            el.classList.add('read');
            el.innerHTML = '<span class="notification-read-dot"></span> Sudah dibaca';
        });
        kartu.querySelectorAll('form[action$="/read"]').forEach(function (f) { f.style.display = 'none'; });
        kurangiBadge();

        var data = new FormData();
        data.append('_method', 'PUT');
        data.append('_token', token);
        fetch(kartu.dataset.readUrl, {
            method: 'POST',
            body: data,
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token },
            credentials: 'same-origin',
            redirect: 'manual'
        }).catch(function () {});
    }

    document.addEventListener('click', function (e) {
        var kartu = e.target.closest('.notification-card');
        if (!kartu || e.button !== 0) { return; }
        if (e.target.closest('a, button, form, input, select, textarea, label')) { return; }
        if (window.getSelection && String(window.getSelection()).length > 0) { return; }

        var buka = !kartu.classList.contains('is-open');
        kartu.classList.toggle('is-open', buka);
        kartu.setAttribute('aria-expanded', buka ? 'true' : 'false');
        if (buka) { tandaiDibaca(kartu); }
    });

    /* keyboard: Enter / Spasi juga membuka kartu */
    document.querySelectorAll('.notification-card').forEach(function (kartu) {
        kartu.setAttribute('tabindex', '0');
        kartu.setAttribute('role', 'button');
        kartu.addEventListener('keydown', function (e) {
            if ((e.key === 'Enter' || e.key === ' ') && e.target === kartu) {
                e.preventDefault();
                kartu.click();
            }
        });
    });
})();
</script>
@endif

@if($bagian !== 'skrip')
<style>
    /* pesan ukuran/format file langsung di bawah kolom unggah */
    .upload-hint-error {
        display: flex; align-items: center; gap: 8px;
        margin-top: 8px; padding: 9px 12px;
        border-radius: 12px; background: #FEF2F2; color: #B91C1C;
        font-size: 12.5px; font-weight: 600;
    }

    /* tombol saat formulir sedang diproses */
    .is-loading { position: relative; pointer-events: none; opacity: .85; }
    .is-loading .btn-spinner {
        width: 15px; height: 15px; flex: none;
        border: 2px solid currentColor; border-right-color: transparent;
        border-radius: 50%; animation: btnSpin .7s linear infinite;
    }
    @keyframes btnSpin { to { transform: rotate(360deg); } }
</style>
@endif

@if($bagian !== 'gaya')
<script>
/* ---------------------------------------------------------------
   Rancangan 6.6: pesan bila file melebihi batas & tampilan memuat
---------------------------------------------------------------- */
(function () {
    function batasMb(input) {
        if (input.dataset.maxMb) { return parseFloat(input.dataset.maxMb); }
        return /foto_profil|^image$/.test(input.name) ? 2 : 5;
    }

    function hanyaPdf(input) {
        return /pdf/i.test(input.accept || '') && !/image|zip|rar/i.test(input.accept || '');
    }

    document.addEventListener('change', function (e) {
        var input = e.target;
        if (!input.matches || !input.matches('input[type="file"]')) { return; }

        var lama = input.parentNode.querySelector('.upload-hint-error');
        if (lama) { lama.remove(); }

        var f = input.files && input.files[0];
        if (!f) { return; }

        var pesan = '';
        var mb = batasMb(input);
        if (f.size > mb * 1024 * 1024) {
            pesan = 'Ukuran file ' + (f.size / 1024 / 1024).toFixed(1) + ' MB melebihi batas ' + mb + ' MB. Pilih file yang lebih kecil.';
        } else if (hanyaPdf(input) && !/\.pdf$/i.test(f.name)) {
            pesan = 'File harus berformat PDF.';
        }

        if (pesan) {
            input.value = '';
            var el = document.createElement('div');
            el.className = 'upload-hint-error';
            el.setAttribute('role', 'alert');
            el.textContent = '⚠ ' + pesan;
            (input.closest('.fp-drop') || input).insertAdjacentElement('afterend', el);
        }
    }, true);

    /* tombol simpan menampilkan "Memproses…" agar tidak diklik dua kali */
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (form.dataset.noLoading !== undefined) { return; }
        setTimeout(function () {
            if (e.defaultPrevented) { return; }
            var tombol = e.submitter || form.querySelector('button[type="submit"], button:not([type])');
            if (!tombol || tombol.classList.contains('is-loading')) { return; }
            tombol.dataset.teksAsli = tombol.innerHTML;
            tombol.classList.add('is-loading');
            tombol.innerHTML = '<span class="btn-spinner" aria-hidden="true"></span> Memproses…';
        }, 0);
    });

    /* pulihkan bila kembali ke halaman lewat tombol Back */
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('.is-loading').forEach(function (b) {
            b.classList.remove('is-loading');
            if (b.dataset.teksAsli) { b.innerHTML = b.dataset.teksAsli; }
        });
    });
})();
</script>
@endif
