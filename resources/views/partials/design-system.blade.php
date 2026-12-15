{{--
    AYO MAGANG DESIGN SYSTEM
    Disisipkan di <head> semua halaman: @include('partials.design-system')
    Acuan: Gambar 15 (Design System) dan Gambar 32 (Dashboard Admin).
--}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* =========================================================
   AYO MAGANG DESIGN SYSTEM (Gambar 15)
   ---------------------------------------------------------
   Dipakai di semua halaman. Tidak perlu "npm run build":
   file ini disisipkan langsung di <head> setiap halaman.
========================================================= */

:root {
    /* Warna utama */
    --ds-primary-900: #0F3D7A;
    --ds-primary: #2563EB;
    --ds-primary-700: #1D4ED8;
    --ds-primary-50: #EFF6FF;
    --ds-primary-100: #DBEAFE;
    --ds-gradient: linear-gradient(135deg, #0F3D7A 0%, #2563EB 100%);
    --ds-navy: #0B1B33;
    --ds-navy-2: #132A4D;

    /* Netral */
    --ds-canvas: #F8FAFC;
    --ds-surface: #FFFFFF;
    --ds-ink: #0F172A;
    --ds-ink-2: #334155;
    --ds-muted: #64748B;
    --ds-subtle: #94A3B8;
    --ds-line: #E2E8F0;
    --ds-line-2: #EEF2F7;

    /* Status */
    --ds-success: #16A34A;
    --ds-success-bg: #ECFDF3;
    --ds-warning: #D97706;
    --ds-warning-bg: #FFFBEB;
    --ds-danger: #DC2626;
    --ds-danger-bg: #FEF2F2;
    --ds-info: #2563EB;
    --ds-info-bg: #EFF6FF;
    --ds-neutral-bg: #F1F5F9;

    /* Bentuk */
    --ds-radius: 16px;
    --ds-radius-md: 12px;
    --ds-radius-sm: 10px;
    --ds-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 4px 16px rgba(15, 23, 42, .04);
    --ds-shadow-lg: 0 2px 6px rgba(15, 23, 42, .04), 0 18px 40px rgba(15, 23, 42, .08);
    --ds-ring: 0 0 0 3px rgba(37, 99, 235, .18);

    /* Font */
    --ds-font: "Inter", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;

    /* Variabel lama app.css diarahkan ke token baru */
    --primary: #2563EB;
    --primary-dark: #1D4ED8;
    --primary-light: #EFF6FF;
    --success: #16A34A;
    --success-light: #ECFDF3;
    --warning: #D97706;
    --warning-light: #FFFBEB;
    --danger: #DC2626;
    --danger-light: #FEF2F2;
    --text-primary: #0F172A;
    --text-secondary: #475569;
    --text-muted: #64748B;
    --background: #F8FAFC;
    --surface: #FFFFFF;
    --border: #E2E8F0;
    --border-light: #EEF2F7;
}

html {
    -webkit-text-size-adjust: 100%;
}

body {
    font-family: var(--ds-font) !important;
    color: var(--ds-ink);
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    text-rendering: optimizeLegibility;
}

body,
button,
input,
select,
textarea {
    font-family: var(--ds-font);
}

/* Fokus yang jelas untuk keyboard (WCAG AA) */
a:focus-visible,
button:focus-visible,
input:focus-visible,
select:focus-visible,
textarea:focus-visible,
[tabindex]:focus-visible {
    outline: none !important;
    box-shadow: var(--ds-ring) !important;
}

input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
select:focus,
textarea:focus {
    border-color: var(--ds-primary) !important;
    box-shadow: var(--ds-ring) !important;
    outline: none !important;
}

::selection {
    background: #BFDBFE;
    color: var(--ds-ink);
}

/* Scrollbar halus */
* {
    scrollbar-width: thin;
    scrollbar-color: #CBD5E1 transparent;
}

*::-webkit-scrollbar {
    width: 10px;
    height: 10px;
}

*::-webkit-scrollbar-thumb {
    background: #CBD5E1;
    border: 3px solid transparent;
    border-radius: 999px;
    background-clip: padding-box;
}

/* Gambar tidak melebar keluar wadah */
img {
    max-width: 100%;
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }
}

/* Penyesuaian otomatis dari resources/css/app.css: huruf terlalu kecil dan terlalu tebal */
.brand-mark { font-weight: 700; }
.brand-title { font-weight: 700; }
.nav-section-title { font-size: 12px; }
.nav-badge { font-size: 12px; }
.avatar { font-weight: 700; }
.sidebar-user-role { font-size: 12px; }
.page-title { font-weight: 700; }
.topbar-user-role { font-size: 12px; }
.content-title { font-weight: 700; }
.card-title { font-weight: 700; }
.stat-value { font-weight: 700; }
.badge { font-size: 12px; font-weight: 700; }
.table th { font-size: 12px; font-weight: 700; }
.form-hint { font-size: 12px; }
.form-error { font-size: 12px; }
.division-category { font-size: 12px; font-weight: 700; }
.division-title { font-weight: 700; }
.empty-title { font-weight: 700; }
.notification-title { font-weight: 700; }
.notification-time { font-size: 12px; }
.profile-avatar { font-weight: 700; }
.profile-name { font-weight: 700; }
.page-footer { font-size: 12px; }
.sidebar-user-avatar { font-weight: 700; }
.page-kicker { font-size: 12px; font-weight: 700; }
.toast-title { font-weight: 700; }
.dropdown-header { font-size: 12px; font-weight: 700; }
.modal-title { font-weight: 700; }
.confirmation-title { font-weight: 700; }
.pagination-info { font-size: 12px; }
.choice-card-description { font-size: 12px; }
.file-upload-description { font-size: 12px; }
.progress-value { font-weight: 700; }
.meta-item { font-size: 12px; }
.user-list-meta { font-size: 12px; }
.state-title { font-weight: 700; }
[data-tooltip]::after { font-size: 12px; }
.divider-text { font-size: 12px; }
.chip { font-size: 12px; }
.notification-item.unread .notification-title { font-weight: 700; }
.form-success { font-size: 12px; }
.stat-change { font-size: 12px; }
.font-extrabold { font-weight: 700; }
.md-overline { font-weight: 700; }
.md-hero-title { font-weight: 700; }
.md-hero-button { font-weight: 700; }
.md-hero-profile { font-weight: 700; }
.md-hero-type { font-weight: 700; }
.md-notification-title { font-weight: 700; }
.md-notification-button { font-weight: 700; }
.md-section-title { font-weight: 700; }
.md-stat-badge { font-size: 12px; font-weight: 700; }
.md-stat-value { font-weight: 700; }
.md-stat-label { font-weight: 700; }
.md-stat-helper { font-size: 12px; }
.md-card-title { font-weight: 700; }
.md-card-action { font-weight: 700; }
.md-profile-label { font-size: 12px; font-weight: 700; }
.md-profile-value { font-weight: 700; }
.md-application-status-title { font-weight: 700; }
.md-application-label { font-size: 12px; font-weight: 700; }
.md-application-value { font-weight: 700; }
.md-note-title { font-weight: 700; }
.md-action { font-weight: 700; }
.md-empty-title { font-weight: 700; }
.md-quick-title { font-weight: 700; }
.md-quick-description { font-size: 12px; }
.md-profile-card-title { font-weight: 700; }
.md-profile-card-link { font-weight: 700; }
.md-card-description { font-size: 12px; }

/* =========================================================
   KERANGKA PORTAL: SIDEBAR NAVY + TOPBAR (Gambar 32)
========================================================= */

.app-shell {
    background: var(--ds-canvas);
}

.app-shell .sidebar {
    background: var(--ds-navy);
    border-right: 0;
    color: #CBD5E1;
}

.app-shell .sidebar-brand {
    border-bottom: 1px solid rgba(255, 255, 255, .08);
}

.app-shell .brand-mark {
    background: var(--ds-gradient);
    border-radius: 11px;
    box-shadow: 0 6px 16px rgba(37, 99, 235, .35), inset 0 1px 0 rgba(255, 255, 255, .2);
    font-weight: 700;
}

.app-shell .sidebar .brand-title {
    color: #FFFFFF;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: -.01em;
}

.app-shell .sidebar .brand-subtitle {
    color: #94A3B8;
    font-size: 12px;
    white-space: normal;
    line-height: 1.35;
}

.app-shell .brand-status {
    border-color: var(--ds-navy) !important;
}

.app-shell .nav-section-title {
    color: #64748B;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .08em;
}

.app-shell .nav-link {
    min-height: 42px;
    color: #CBD5E1;
    font-size: 14px;
    font-weight: 500;
    border-radius: 10px;
}

.app-shell .nav-link .nav-icon {
    color: #94A3B8;
}

.app-shell .nav-link:hover {
    background: rgba(255, 255, 255, .06);
    color: #FFFFFF;
    transform: none;
}

.app-shell .nav-link:hover .nav-icon {
    color: #FFFFFF;
}

.app-shell .nav-link.active {
    background: var(--ds-primary);
    color: #FFFFFF;
    box-shadow: 0 6px 16px rgba(37, 99, 235, .35);
}

.app-shell .nav-link.active .nav-icon {
    color: #FFFFFF;
}

.app-shell .nav-badge {
    background: #3B82F6;
    font-size: 11px;
    font-weight: 600;
}

.app-shell .nav-link.active .nav-badge {
    background: #FFFFFF;
    color: var(--ds-primary);
}

.app-shell .sidebar-footer {
    border-top: 1px solid rgba(255, 255, 255, .08);
}

.app-shell .sidebar-user-card {
    background: rgba(255, 255, 255, .05);
    border: 1px solid rgba(255, 255, 255, .06);
}

.app-shell .sidebar-user-avatar {
    background: var(--ds-gradient) !important;
    color: #FFFFFF !important;
    font-weight: 600;
}

.app-shell .sidebar-user-name {
    color: #FFFFFF !important;
    font-size: 13px;
    font-weight: 600;
}

.app-shell .sidebar-user-role {
    color: #94A3B8 !important;
    font-size: 12px;
}

.app-shell .user-card-arrow {
    color: #64748B;
}

.app-shell .btn-logout {
    margin-top: 8px;
    justify-content: center;
    border: 1px solid rgba(255, 255, 255, .14) !important;
    color: #CBD5E1 !important;
    font-size: 13px;
    font-weight: 500;
}

.app-shell .btn-logout:hover {
    background: rgba(220, 38, 38, .14) !important;
    border-color: rgba(248, 113, 113, .4) !important;
    color: #FECACA !important;
}

.app-shell .btn-logout .logout-arrow {
    display: none;
}

/* Topbar */
.app-shell .topbar {
    background: rgba(255, 255, 255, .9);
    border-bottom: 1px solid var(--ds-line);
    backdrop-filter: saturate(180%) blur(14px);
    -webkit-backdrop-filter: saturate(180%) blur(14px);
}

.app-shell .topbar .page-kicker,
.app-shell .topbar-left .page-kicker {
    color: var(--ds-muted) !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
}

.app-shell .topbar .page-title {
    color: var(--ds-ink);
    font-size: 20px;
    font-weight: 600;
    letter-spacing: -.01em;
}

.app-shell .topbar .page-subtitle {
    color: var(--ds-muted);
    font-size: 12px;
}

.app-shell .notification-button {
    border-radius: 11px;
}

.app-shell .topbar-user-name {
    font-size: 14px;
    font-weight: 600;
}

.app-shell .topbar-user-role {
    font-size: 12px;
    color: var(--ds-muted);
}

.app-shell .page-footer {
    color: var(--ds-subtle);
    font-size: 12px;
}

.app-shell .mobile-menu-button {
    border-radius: 11px;
}

/* =========================================================
   KENYAMANAN MATA
   - tanpa efek miring/3D saat kursor bergerak
   - paragraf tidak terlalu lebar, jarak baris lega
========================================================= */

.registration-interactive,
.registration-interactive.is-hovered,
[data-notification-hero],
#profileHero,
.hero-image-frame {
    transform: none !important;
}

h1, h2, h3 {
    text-wrap: balance;
}

p {
    text-wrap: pretty;
}

body {
    line-height: 1.6;
}

/* Aksen ungu dari app.css diganti biru design system */
.md-dashboard { --indigo: #0F3D7A; --purple: #0F3D7A; background:
        radial-gradient(
            circle at 0% 0%,
            rgba(37, 99, 235, .055),
            transparent 28%
        ),
        radial-gradient(
            circle at 100% 0%,
            rgba(15, 61, 122, .045),
            transparent 25%
        ),
        #f7f9fc; }
.md-hero { background:
        radial-gradient(
            circle at 90% 15%,
            rgba(96, 165, 250, .20),
            transparent 24%
        ),
        radial-gradient(
            circle at 72% 110%,
            rgba(15, 61, 122, .09),
            transparent 28%
        ),
        linear-gradient(
            135deg,
            #eef5ff 0%,
            #ffffff 62%,
            #f8faff 100%
        ); }
.md-hero::after { background: rgba(37, 99, 235, .045); }
.md-hero-button.primary { background:
        var(--ds-gradient); }
.md-hero-profile { background:
        linear-gradient(
            145deg,
            #2563eb,
            #0F3D7A
        ); }
.md-stat-division { --soft: #EFF6FF; }
.md-card-heading-icon.purple { background: #EFF6FF; color: #0F3D7A; }
.md-action.primary { background:
        var(--ds-gradient); }
.md-empty-icon { background:
        linear-gradient(
            135deg,
            #edf4ff,
            #EFF6FF
        ); }
.md-quick-icon.purple { background: #EFF6FF; color: #0F3D7A; }
.md-profile-card { background:
        linear-gradient(
            145deg,
            #111c3d,
            #1d3f91 56%,
            #0F3D7A
        ); }

/* =========================================================
   HEADER HALAMAN YANG BERSIH & KONSISTEN
   ---------------------------------------------------------
   Tanpa kotak/latar biru di belakang judul halaman.
   Judul 26px (cukup tegas, tidak berlebihan).
========================================================= */

/* 1. Latar halaman polos, sama dengan kanvas */
.division-page,
.laporan-page,
.notification-page,
.akun-page,
.detail-page,
.registration-page,
.profile-page,
.status-page,
.pendaftaran-page,
.alumni-page,
.md-dashboard,
.dashboard-page {
    background: transparent !important;
    background-image: none !important;
    border: 0 !important;
    box-shadow: none !important;
}

.division-page::before, .division-page::after,
.laporan-page::before, .laporan-page::after,
.notification-page::before, .notification-page::after,
.detail-page::before, .detail-page::after,
.registration-page::before, .registration-page::after,
.profile-page::before, .profile-page::after,
.status-page::before, .status-page::after,
.pendaftaran-page::before, .pendaftaran-page::after,
.alumni-page::before, .alumni-page::after,
.md-dashboard::before, .md-dashboard::after {
    display: none !important;
}

/* 2. Kotak header dihapus: judul langsung di atas kanvas */
.division-header,
.laporan-hero,
.notification-header,
.notification-hero,
.notification-hero-wrap,
.akun-hero,
.detail-page .detail-hero,
.division-page .division-hero,
.registration-header,
.profile-hero,
.status-header,
.pendaftaran-header,
.alumni-hero,
.welcome-card,
.md-hero,
.dashboard-header {
    min-height: 0 !important;
    padding: 0 !important;
    background: transparent !important;
    background-image: none !important;
    border: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    overflow: visible !important;
}

.division-header::before, .division-header::after,
.laporan-hero::before, .laporan-hero::after,
.notification-hero::before, .notification-hero::after,
.detail-page .detail-hero::before, .detail-page .detail-hero::after,
.division-page .division-hero::before, .division-page .division-hero::after,
.registration-header::before, .registration-header::after,
.profile-hero::before, .profile-hero::after,
.alumni-hero::before, .alumni-hero::after,
.welcome-card::before, .welcome-card::after,
.md-hero::before, .md-hero::after,
.notification-hero-shine,
.profile-hero-decoration,
.alumni-hero-decoration {
    display: none !important;
}

/* Kartu "Halo, Admin" tidak perlu kotak; cukup garis pemisah tipis */
.welcome-card {
    margin-bottom: 24px !important;
    padding-bottom: 20px !important;
    border-bottom: 1px solid var(--ds-line) !important;
}

/* 3. Judul halaman: 26px, SemiBold */
.division-title,
.laporan-title,
.notification-header .notification-title,
.notification-hero .notification-title,
.akun-title,
.detail-page .detail-hero-title,
.division-page .division-hero-title,
.registration-title,
.profile-title,
.status-title,
.pendaftaran-title,
.alumni-hero-title,
.md-hero-title,
.dashboard-title,
.welcome-title {
    margin-top: 4px !important;
    color: var(--ds-ink) !important;
    font-size: 26px !important;
    font-weight: 600 !important;
    line-height: 1.25 !important;
    letter-spacing: -0.015em !important;
    background: none !important;
    -webkit-text-fill-color: currentColor !important;
}

.welcome-title {
    font-size: 18px !important;
}

/* Deskripsi di bawah judul */
.division-description,
.laporan-description,
.notification-subtitle,
.notification-description,
.akun-description,
.detail-hero-text,
.division-hero-description,
.registration-description,
.profile-description,
.status-subtitle,
.pendaftaran-description,
.alumni-hero-description,
.md-hero-description,
.dashboard-description,
.welcome-text {
    max-width: 720px !important;
    margin-top: 6px !important;
    color: var(--ds-muted) !important;
    font-size: 14px !important;
    line-height: 1.6 !important;
}

/* Label kecil di atas judul: tenang, tidak mencolok */
.division-eyebrow,
.laporan-eyebrow,
.notification-eyebrow,
.akun-eyebrow,
.detail-hero-eyebrow,
.division-hero-label,
.registration-eyebrow,
.profile-eyebrow,
.status-eyebrow,
.pendaftaran-eyebrow,
.alumni-hero-eyebrow,
.md-overline,
.dashboard-eyebrow,
.welcome-label {
    padding: 0 !important;
    background: none !important;
    border: 0 !important;
    box-shadow: none !important;
    color: var(--ds-primary) !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    letter-spacing: .04em !important;
}

/* 4. Header alumni dulu berlatar gelap: warna teks disesuaikan */
.alumni-hero-icon {
    width: 52px !important;
    height: 52px !important;
    border-radius: 14px !important;
    background: var(--ds-primary-50) !important;
    border: 1px solid var(--ds-primary-100) !important;
    color: var(--ds-primary) !important;
}

.alumni-hero-icon svg {
    width: 24px !important;
    height: 24px !important;
}

.alumni-hero-stat {
    background: #FFFFFF !important;
    border: 1px solid var(--ds-line) !important;
    box-shadow: var(--ds-shadow) !important;
    backdrop-filter: none !important;
}

.alumni-hero-stat-icon {
    background: var(--ds-primary-50) !important;
    color: var(--ds-primary) !important;
}

.alumni-hero-stat span {
    color: var(--ds-muted) !important;
}

.alumni-hero-stat strong {
    color: var(--ds-ink) !important;
}

/* 5. Avatar besar di header dashboard peserta diperkecil */
.md-hero-profile {
    width: 72px !important;
    height: 72px !important;
    border-radius: 20px !important;
    font-size: 28px !important;
    box-shadow: 0 8px 18px rgba(37, 99, 235, .18) !important;
}

/* 6. Ukuran judul lain yang terlalu besar */
.detail-hero-title,
.division-hero-title {
    font-size: 26px !important;
}

@media (max-width: 640px) {
    .division-title,
    .laporan-title,
    .notification-header .notification-title,
    .notification-hero .notification-title,
    .akun-title,
    .detail-page .detail-hero-title,
    .division-page .division-hero-title,
    .registration-title,
    .profile-title,
    .status-title,
    .pendaftaran-title,
    .alumni-hero-title,
    .md-hero-title,
    .dashboard-title {
        font-size: 22px !important;
    }
}


/* =========================================================
   TANPA JUDUL DOBEL
   ---------------------------------------------------------
   Judul halaman & breadcrumb sudah tampil di header atas
   (topbar). Di dalam halaman cukup kalimat keterangan
   singkat + tombol aksi.
========================================================= */

/* Judul dan label kecil di dalam halaman disembunyikan */
.division-header .division-title,
.division-header .division-eyebrow,
.laporan-hero .laporan-title,
.laporan-hero .laporan-eyebrow,
.notification-header .notification-title,
.notification-header .notification-eyebrow,
.notification-hero .notification-title,
.notification-hero .notification-eyebrow,
.akun-hero .akun-title,
.akun-hero .akun-eyebrow,
.detail-page .detail-hero-title,
.detail-page .detail-hero-eyebrow,
.division-page .division-hero-title,
.division-page .division-hero-label,
.registration-header .registration-title,
.registration-header .registration-eyebrow,
.profile-hero .profile-title,
.profile-hero .profile-eyebrow,
.status-header .status-title,
.status-header .status-eyebrow,
.pendaftaran-header .pendaftaran-title,
.pendaftaran-header .pendaftaran-eyebrow,
.alumni-hero .alumni-hero-title,
.alumni-hero .alumni-hero-eyebrow,
.dashboard-header .dashboard-title,
.dashboard-header .dashboard-eyebrow,
.md-hero .md-overline,
.detail-breadcrumb,
.division-breadcrumb,
.notification-breadcrumb,
.profile-breadcrumb,
.registration-breadcrumb,
.detail-topbar > .detail-label {
    display: none !important;
}

/* Keterangan halaman: satu baris tenang di paling atas */
.division-description,
.laporan-description,
.notification-subtitle,
.notification-description,
.akun-description,
.detail-hero-text,
.division-hero-description,
.registration-description,
.profile-description,
.status-subtitle,
.pendaftaran-description,
.alumni-hero-description,
.dashboard-description {
    margin: 0 !important;
    color: var(--ds-muted) !important;
    font-size: 14px !important;
    line-height: 1.6 !important;
}

/* Header jadi baris ringkas: keterangan di kiri, tombol di kanan */
.division-header,
.laporan-hero,
.notification-header,
.akun-hero,
.detail-page .detail-hero,
.division-page .division-hero,
.registration-header,
.profile-hero,
.status-header,
.pendaftaran-header,
.alumni-hero,
.dashboard-header {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 12px 20px !important;
    margin: 0 0 20px !important;
}

/* Jarak atas halaman tidak dobel (layout sudah memberi jarak) */
.division-page,
.laporan-page,
.notification-page,
.akun-page,
.detail-page,
.registration-page,
.profile-page,
.status-page,
.pendaftaran-page,
.alumni-page,
.dashboard-page,
.detail-division-page,
.md-dashboard {
    padding-top: 0 !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
    min-height: 0 !important;
}

.division-container,
.notification-container,
.status-container,
.registration-container,
.detail-container,
.laporan-container,
.akun-container,
.md-container {
    padding-top: 0 !important;
}


/* =========================================================
   GAYA BARU (referensi Learnthru) DENGAN PALET AYO MAGANG
   - sidebar terang, kanvas abu kebiruan lembut
   - kartu putih tanpa garis tepi, bayangan halus, radius 18px
   - banner sambutan dengan ilustrasi
   - kartu statistik dashboard berwarna gradasi biru
   - tabel bersih
========================================================= */

:root {
    --ds-canvas: #EEF2F9;
    --ds-card-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 10px 28px rgba(15, 23, 42, .05);
    --ds-card-radius: 18px;
}

/* ---------- Kanvas ---------- */
body:has(.app-shell),
.app-shell,
.app-shell .main-wrapper {
    background: var(--ds-canvas) !important;
}

/* ---------- Sidebar terang ---------- */
.app-shell .sidebar {
    background: #FFFFFF !important;
    border-right: 0 !important;
    box-shadow: 1px 0 0 #E6EBF3, 8px 0 30px rgba(15, 23, 42, .03);
    color: var(--ds-ink-2);
}

.app-shell .sidebar-brand {
    border-bottom: 0 !important;
}

.app-shell .sidebar .brand-title {
    color: var(--ds-ink) !important;
    font-size: 16px;
    font-weight: 700;
}

.app-shell .sidebar .brand-subtitle {
    color: var(--ds-muted) !important;
}

.app-shell .brand-status {
    border-color: #FFFFFF !important;
}

.app-shell .nav-section-title {
    color: #94A3B8 !important;
}

.app-shell .nav-link {
    position: relative;
    color: #64748B !important;
    font-weight: 500;
    background: transparent;
    box-shadow: none !important;
}

.app-shell .nav-link .nav-icon {
    color: #94A3B8 !important;
}

.app-shell .nav-link:hover {
    background: #F4F7FC !important;
    color: var(--ds-ink) !important;
}

.app-shell .nav-link:hover .nav-icon {
    color: var(--ds-primary) !important;
}

.app-shell .nav-link.active {
    background: #EEF4FF !important;
    color: var(--ds-primary) !important;
    font-weight: 600;
    box-shadow: none !important;
}

.app-shell .nav-link.active::before {
    content: "";
    position: absolute;
    left: -14px;
    top: 10px;
    bottom: 10px;
    width: 4px;
    border-radius: 0 4px 4px 0;
    background: var(--ds-primary);
}

.app-shell .nav-link.active .nav-icon {
    color: var(--ds-primary) !important;
}

.app-shell .nav-badge {
    background: var(--ds-primary) !important;
    color: #FFFFFF !important;
}

.app-shell .sidebar-footer {
    border-top: 0 !important;
}

.app-shell .sidebar-user-card {
    background: #F6F8FC !important;
    border: 0 !important;
}

.app-shell .sidebar-user-name {
    color: var(--ds-ink) !important;
}

.app-shell .sidebar-user-role {
    color: var(--ds-muted) !important;
}

.app-shell .user-card-arrow {
    color: #CBD5E1 !important;
}

.app-shell .btn-logout {
    border: 1px solid #E6EBF3 !important;
    color: var(--ds-muted) !important;
    background: #FFFFFF !important;
}

.app-shell .btn-logout:hover {
    background: #FEF2F2 !important;
    border-color: #FECACA !important;
    color: var(--ds-danger) !important;
}

/* ---------- Topbar menyatu dengan kanvas ---------- */
.app-shell .topbar {
    background: rgba(238, 242, 249, .85) !important;
    border-bottom: 0 !important;
}

.topbar-date {
    display: inline-flex;
    align-items: center;
    height: 40px;
    padding: 0 14px;
    border-radius: 12px;
    background: #FFFFFF;
    color: var(--ds-ink-2);
    font-size: 13px;
    font-weight: 500;
    white-space: nowrap;
    box-shadow: var(--ds-card-shadow);
}

.app-shell .notification-button,
.app-shell .topbar .avatar {
    background: #FFFFFF !important;
    border-color: transparent !important;
    box-shadow: var(--ds-card-shadow);
}

.app-shell .topbar-divider {
    display: none !important;
}

.app-shell .topbar-user {
    border-left: 0 !important;
    padding-left: 0 !important;
}

@media (max-width: 900px) {
    .topbar-date {
        display: none;
    }
}

/* ---------- Kartu: putih, tanpa garis tepi, bayangan halus ---------- */
.akun-card, .alumni-card, .alumni-filter-section, .detail-card, .detail-completed,
.detail-quick-card, .division-card, .division-info, .laporan-card, .laporan-peserta-card,
.notification-card, .pendaftaran-card, .premium-card, .profile-form-card, .profile-summary,
.registration-form-card, .registration-selected, .status-card, .md-card, .md-notification,
.akun-stat, .alumni-summary-card, .division-stat-card, .laporan-stat-card,
.notification-summary-card, .stat-card, .status-summary-card, .detail-status-card,
.notification-status, .notification-item {
    border-color: transparent !important;
    border-radius: var(--ds-card-radius) !important;
    box-shadow: var(--ds-card-shadow) !important;
}

/* garis aksen warna di atas kartu dihilangkan agar tenang */
.division-accent,
.registration-form-card::before,
.profile-form-card::before {
    display: none !important;
}

/* ---------- Banner sambutan dengan ilustrasi ---------- */
.dashboard-page .welcome-card,
.md-dashboard .md-hero {
    position: relative !important;
    overflow: hidden !important;
    margin-bottom: 24px !important;
    padding: 28px 32px !important;
    border: 0 !important;
    border-radius: 22px !important;
    background: #FFFFFF !important;
    box-shadow: var(--ds-card-shadow) !important;
}

.dashboard-page .welcome-card-inner,
.md-dashboard .md-hero-content {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 24px !important;
}

.dashboard-page .welcome-title,
.md-dashboard .md-hero-title {
    color: var(--ds-ink) !important;
    font-size: 22px !important;
    font-weight: 700 !important;
}

.dashboard-page .welcome-text,
.md-dashboard .md-hero-description {
    max-width: 520px !important;
}

.ds-welcome-art {
    width: 260px !important;
    height: auto !important;
    flex-shrink: 0;
    padding: 0 !important;
    background: none !important;
    border: 0 !important;
    box-shadow: none !important;
    border-radius: 0 !important;
    display: block !important;
}

.ds-illustration {
    display: block;
    width: 100% !important;
    height: auto !important;
    max-width: none !important;
}

@media (max-width: 768px) {
    .ds-welcome-art {
        display: none !important;
    }
}

/* ---------- Kartu statistik dashboard berwarna ---------- */
.stat-card-premium,
.md-stat-grid > * {
    color: #FFFFFF !important;
    border: 0 !important;
    box-shadow: 0 12px 26px -12px rgba(15, 61, 122, .45) !important;
}

.stat-card-premium:nth-child(5n+1), .md-stat-grid > *:nth-child(3n+1) { background: linear-gradient(135deg, #0F3D7A, #2563EB) !important; }
.stat-card-premium:nth-child(5n+2), .md-stat-grid > *:nth-child(3n+2) { background: linear-gradient(135deg, #1D4ED8, #60A5FA) !important; }
.stat-card-premium:nth-child(5n+3), .md-stat-grid > *:nth-child(3n+3) { background: linear-gradient(135deg, #0369A1, #38BDF8) !important; }
.stat-card-premium:nth-child(5n+4) { background: linear-gradient(135deg, #1E3A8A, #3B82F6) !important; }
.stat-card-premium:nth-child(5n+5) { background: linear-gradient(135deg, #334155, #64748B) !important; }

.stat-card-premium *,
.md-stat-grid > * * {
    color: #FFFFFF !important;
}

.stat-card-premium [class*="icon"],
.md-stat-grid > * [class*="icon"] {
    background: rgba(255, 255, 255, .18) !important;
    border-color: transparent !important;
}

.stat-card-premium [class*="pill"],
.stat-card-premium [class*="badge"],
.md-stat-grid > * [class*="badge"] {
    background: rgba(255, 255, 255, .2) !important;
    border-color: transparent !important;
}

.md-stat-grid > * [class*="helper"],
.md-stat-grid > * [class*="label"],
.stat-card-premium .stat-label {
    color: rgba(255, 255, 255, .85) !important;
}

.stat-card-premium::before, .stat-card-premium::after,
.md-stat-grid > *::before, .md-stat-grid > *::after {
    display: none !important;
}

/* ---------- Tabel bersih ---------- */
.akun-table, .laporan-table, .pendaftaran-table, .premium-table, .app-shell .table {
    border-collapse: separate !important;
    border-spacing: 0 !important;
}

.akun-table thead th, .laporan-table thead th, .pendaftaran-table thead th,
.premium-table thead th, .app-shell .table thead th {
    background: #F5F7FB !important;
    color: #64748B !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
    border-bottom: 0 !important;
}

.akun-table thead th:first-child, .laporan-table thead th:first-child,
.pendaftaran-table thead th:first-child, .premium-table thead th:first-child {
    border-radius: 12px 0 0 12px;
}

.akun-table thead th:last-child, .laporan-table thead th:last-child,
.pendaftaran-table thead th:last-child, .premium-table thead th:last-child {
    border-radius: 0 12px 12px 0;
}

.akun-table tbody td, .laporan-table tbody td, .pendaftaran-table tbody td,
.premium-table tbody td, .app-shell .table tbody td {
    border-top: 0 !important;
    border-bottom: 1px solid #EEF1F6 !important;
    font-size: 13.5px !important;
}

.akun-table tbody tr:last-child td, .laporan-table tbody tr:last-child td,
.pendaftaran-table tbody tr:last-child td, .premium-table tbody tr:last-child td {
    border-bottom: 0 !important;
}

.akun-table tbody tr:hover td, .laporan-table tbody tr:hover td,
.pendaftaran-table tbody tr:hover td, .premium-table tbody tr:hover td {
    background: #F8FAFF !important;
}

.table-container, .premium-table-wrap {
    padding: 4px 16px 12px;
}



/* ---------- Halaman publik: kartu konsisten ---------- */
.landing .stat-card,
.landing .division-card,
.landing .benefit-card,
.landing .process-card {
    border-color: transparent !important;
    box-shadow: var(--ds-card-shadow) !important;
}


/* Tanggal sudah tampil di topbar */
.laporan-hero .laporan-date {
    display: none !important;
}

.akun-table-wrap,
.laporan-table-wrapper {
    padding: 0 8px 8px;
}

/* Ilustrasi di beranda bila divisi belum punya foto */
.hero-empty-art {
    display: grid !important;
    place-items: center !important;
    padding: 32px !important;
    background: linear-gradient(160deg, #EEF4FF 0%, #FFFFFF 100%) !important;
}

.hero-empty-art .ds-illustration {
    max-width: 380px !important;
}

/* Tabel akun lebih ringkas agar muat */
.akun-table th,
.akun-table td {
    padding: 11px 10px !important;
}

.akun-grid {
    grid-template-columns: minmax(0, 1fr) 300px !important;
}

@media (max-width: 1100px) {
    .akun-grid { grid-template-columns: 1fr !important; }
}

.hero-image-frame:has(.hero-empty-art)::before,
.hero-image-frame:has(.hero-empty-art)::after {
    display: none !important;
}

.hero-image-frame:has(.hero-empty-art) {
    background: linear-gradient(160deg, #EEF4FF 0%, #FFFFFF 100%) !important;
}

/* =========================================================
   HEADER ATAS: PUTIH, RAPI, SATU BARIS
   + keterangan panjang di dalam halaman dihilangkan
========================================================= */

.app-shell .topbar {
    height: 72px !important;
    padding: 0 32px !important;
    background: #FFFFFF !important;
    border-bottom: 1px solid #E6EBF3 !important;
    box-shadow: none !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
}

.app-shell .topbar .page-kicker {
    display: block;
    margin-bottom: 2px;
    font-size: 12px !important;
    line-height: 1.3;
}

.app-shell .topbar .page-title {
    margin: 0;
    font-size: 19px !important;
    font-weight: 600 !important;
    line-height: 1.3;
}

.app-shell .topbar-right {
    gap: 10px !important;
}

.topbar-date {
    gap: 8px;
    height: 40px;
    padding: 0 14px;
    border: 1px solid #E6EBF3;
    border-radius: 12px;
    background: #F8FAFC !important;
    box-shadow: none !important;
    color: var(--ds-ink-2);
}

.topbar-date svg {
    color: var(--ds-primary);
}

.app-shell .notification-button {
    width: 40px !important;
    height: 40px !important;
    border: 1px solid #E6EBF3 !important;
    border-radius: 12px !important;
    background: #F8FAFC !important;
    box-shadow: none !important;
}

.app-shell .topbar .avatar {
    background: var(--ds-gradient) !important;
    color: #FFFFFF !important;
    box-shadow: none !important;
}

.app-shell .topbar-user {
    padding-left: 12px !important;
    border-left: 1px solid #E6EBF3 !important;
}

/* Konten mulai rapat di bawah header */
.app-shell .page-content {
    padding-top: 24px !important;
}

/* Kalimat keterangan panjang di dalam halaman dihilangkan */
.division-description,
.laporan-description,
.notification-subtitle,
.akun-description,
.detail-hero-text,
.division-hero-description,
.registration-description,
.profile-description,
.status-subtitle,
.pendaftaran-description,
.alumni-hero-description,
.dashboard-description,
.notification-header > div:first-child,
.notification-hero .notification-description {
    display: none !important;
}

/* Baris header tinggal tombol aksi, rata kanan */
.division-header,
.laporan-hero,
.notification-header,
.akun-hero,
.detail-page .detail-hero,
.division-page .division-hero,
.registration-header,
.profile-hero,
.status-header,
.pendaftaran-header,
.alumni-hero,
.dashboard-header {
    justify-content: flex-end !important;
    margin-bottom: 16px !important;
}

/* Header yang isinya kosong tidak memakan tempat */
.akun-hero,
.status-header,
.pendaftaran-header,
.profile-hero,
.division-page .division-hero,
.notification-hero-wrap,
.alumni-hero,
.laporan-hero,
.detail-page .detail-hero {
    display: none !important;
}

.registration-header {
    justify-content: flex-start !important;
    margin-bottom: 18px !important;
    padding: 18px 22px !important;
    border-radius: var(--ds-card-radius) !important;
    background: #FFFFFF !important;
    box-shadow: var(--ds-card-shadow) !important;
}

.registration-header .registration-steps {
    width: 100%;
    margin: 0 !important;
    padding-top: 0 !important;
    border-top: 0 !important;
}

/* =========================================================
   KOLOM ISIAN SERAGAM DI SEMUA HALAMAN
   - tinggi 44px, sudut 12px, latar abu sangat muda
   - saat diklik: latar putih + garis & cincin biru
   - dropdown dengan panah sendiri, tombol unggah file rapi
========================================================= */

:root {
    --ds-field-h: 44px;
    --ds-field-bg: #F8FAFC;
    --ds-field-border: #E2E8F0;
    --ds-field-border-hover: #CBD5E1;
}

input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):not([type="submit"]):not([type="button"]):not([type="range"]):not([type="color"]),
select,
textarea {
    min-height: var(--ds-field-h) !important;
    border: 1px solid var(--ds-field-border) !important;
    border-radius: 12px !important;
    background-color: var(--ds-field-bg) !important;
    color: var(--ds-ink) !important;
    font-family: var(--ds-font) !important;
    font-size: 14px !important;
    line-height: 1.4 !important;
    box-shadow: none !important;
    transition: border-color .15s ease, background-color .15s ease, box-shadow .15s ease !important;
}

input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):not([type="submit"]):not([type="button"]):not([type="range"]):not([type="color"]),
select {
    height: var(--ds-field-h) !important;
}

textarea {
    min-height: 112px !important;
    padding-top: 12px !important;
    padding-bottom: 12px !important;
    line-height: 1.6 !important;
    resize: vertical;
}

input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):not([type="submit"]):not([type="button"]):not([type="range"]):not([type="color"]):hover,
select:hover,
textarea:hover {
    border-color: var(--ds-field-border-hover) !important;
}

input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):not([type="submit"]):not([type="button"]):not([type="range"]):not([type="color"]):focus,
select:focus,
textarea:focus {
    border-color: var(--ds-primary) !important;
    background-color: #FFFFFF !important;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, .12) !important;
    outline: none !important;
}

input::placeholder,
textarea::placeholder {
    color: #94A3B8 !important;
    opacity: 1;
}

/* Dropdown: panah sendiri yang rapi */
select {
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
    appearance: none !important;
    padding-right: 40px !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") !important;
    background-repeat: no-repeat !important;
    background-position: right 14px center !important;
    background-size: 16px 16px !important;
    cursor: pointer;
}

select::-ms-expand {
    display: none;
}

/* Tanggal: ikon kalender lebih halus */
input[type="date"]::-webkit-calendar-picker-indicator {
    opacity: .55;
    cursor: pointer;
}

input[type="date"]::-webkit-calendar-picker-indicator:hover {
    opacity: .9;
}

/* Isian nonaktif / hanya-baca */
input:disabled,
select:disabled,
textarea:disabled,
input[readonly],
textarea[readonly] {
    background-color: #F1F5F9 !important;
    color: var(--ds-muted) !important;
    cursor: not-allowed;
}

/* Isian bermasalah */
input.is-invalid,
select.is-invalid,
textarea.is-invalid,
input[aria-invalid="true"],
.has-error input,
.has-error select,
.has-error textarea {
    border-color: #FCA5A5 !important;
    background-color: #FFFBFB !important;
}

/* Unggah file */
input[type="file"] {
    width: 100%;
    min-height: var(--ds-field-h);
    padding: 6px !important;
    border: 1px dashed #CBD5E1 !important;
    border-radius: 12px !important;
    background: var(--ds-field-bg) !important;
    color: var(--ds-muted) !important;
    font-family: var(--ds-font) !important;
    font-size: 13px !important;
    cursor: pointer;
}

input[type="file"]:hover {
    border-color: var(--ds-primary) !important;
    background: #F5F9FF !important;
}

input[type="file"]::file-selector-button {
    height: 32px;
    margin-right: 12px;
    padding: 0 14px;
    border: 0;
    border-radius: 8px;
    background: var(--ds-primary-50);
    color: var(--ds-primary-700);
    font-family: var(--ds-font);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color .15s ease;
}

input[type="file"]::file-selector-button:hover {
    background: var(--ds-primary-100);
}

/* Centang & pilihan */
input[type="checkbox"],
input[type="radio"] {
    width: 18px !important;
    height: 18px !important;
    accent-color: var(--ds-primary);
    cursor: pointer;
}

/* Label kolom yang konsisten */
.app-shell form label:not([class*="box"]):not([class*="card"]):not([class*="choice"]):not([class*="check"]):not([class*="toggle"]):not([class*="switch"]):not([class*="upload"]),
.form-label,
.detail-form-label,
.division-form-label,
.akun-field label,
.laporan-filter-field label,
.pendaftaran-filter label {
    color: var(--ds-ink-2) !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
}

/* Teks bantuan di bawah kolom */
.form-hint,
.detail-form-hint,
.division-helper,
.info,
.registration-hint {
    color: var(--ds-muted) !important;
    font-size: 12px !important;
    line-height: 1.5 !important;
}


    /* ---------- logo Kabupaten Grobogan (menggantikan huruf "M") ---------- */
    .brand-mark:has(.logo-grobogan),
    .brand-logo:has(.logo-grobogan),
    .footer-logo:has(.logo-grobogan) {
        background: none !important;
        border: 0 !important;
        box-shadow: none !important;
        padding: 0 !important;
        overflow: visible !important;
    }

    .brand-mark:has(.logo-grobogan)::before,
    .brand-mark:has(.logo-grobogan)::after,
    .brand-logo:has(.logo-grobogan)::before,
    .brand-logo:has(.logo-grobogan)::after,
    .footer-logo:has(.logo-grobogan)::before,
    .footer-logo:has(.logo-grobogan)::after {
        display: none !important;
    }

    img.logo-grobogan {
        display: block;
        width: 100% !important;
        height: 100% !important;
        max-width: none;
        object-fit: contain;
        filter: drop-shadow(0 4px 8px rgba(15, 23, 42, .18));
    }

    /* =========================================================
       PERPINDAHAN HALAMAN SUPER HALUS (View Transitions API)
       - sidebar & header atas diam di tempat
       - isi halaman memudar keluar lalu masuk sambil naik sedikit
       - browser lama tetap berjalan normal tanpa efek
    ========================================================= */
    @view-transition { navigation: auto; }

    .app-shell .sidebar { view-transition-name: panel-sidebar; }
    .app-shell .topbar { view-transition-name: panel-topbar; }
    .app-shell .page-content { view-transition-name: panel-content; }
    .navbar { view-transition-name: site-nav; }

    ::view-transition-old(root),
    ::view-transition-new(root) { animation-duration: .22s; }

    ::view-transition-old(panel-sidebar),
    ::view-transition-new(panel-sidebar),
    ::view-transition-old(site-nav),
    ::view-transition-new(site-nav) { animation: none; mix-blend-mode: normal; }

    ::view-transition-group(panel-sidebar),
    ::view-transition-group(site-nav) { animation: none; }

    ::view-transition-old(panel-topbar) { animation: vtPudar .12s ease both; }
    ::view-transition-new(panel-topbar) { animation: vtMuncul .2s ease .1s both; }

    @keyframes vtPudar { to { opacity: 0; } }
    @keyframes vtMuncul { from { opacity: 0; } }

    ::view-transition-old(panel-content) { animation: vtKeluar .14s cubic-bezier(.4, 0, 1, 1) both; }
    ::view-transition-new(panel-content) { animation: vtMasuk .36s cubic-bezier(.2, .7, .2, 1) .12s both; }
    ::view-transition-group(panel-content) { animation-duration: .4s; }

    @keyframes vtKeluar { to { opacity: 0; transform: translateY(-6px); } }
    @keyframes vtMasuk { from { opacity: 0; transform: translateY(12px); } }

    @media (prefers-reduced-motion: reduce) {
        @view-transition { navigation: none; }
    }
</style>

{{-- Halaman tujuan dimuat lebih dulu saat kursor diarahkan ke tautan,
     sehingga perpindahan terasa instan. Tautan yang mengubah data
     (buka notifikasi, unduh dokumen, ekspor, verifikasi) dikecualikan. --}}
<script type="speculationrules">
{
    "prefetch": [{
        "source": "document",
        "where": {
            "and": [
                { "href_matches": "/*" },
                { "not": { "href_matches": "/*/buka" } },
                { "not": { "href_matches": "/*/dokumen/*" } },
                { "not": { "href_matches": "/*/export/*" } },
                { "not": { "href_matches": "/*/daftar" } },
                { "not": { "href_matches": "/email/*" } },
                { "not": { "href_matches": "/reset-password/*" } },
                { "not": { "href_matches": "/notifikasi/live*" } },
                { "not": { "selector_matches": "[target=_blank], [download], .no-prefetch" } }
            ]
        },
        "eagerness": "moderate"
    }]
}
</script>
