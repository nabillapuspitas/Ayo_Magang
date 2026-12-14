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
</style>
