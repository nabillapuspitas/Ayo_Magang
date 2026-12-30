@extends('layouts.mahasiswa')

@section('title', 'Pendaftaran Magang')

@section('page-title', 'Pendaftaran Magang')

@section('content')


<style>
/* =========================================================
   PREMIUM REGISTRATION PAGE
   VISUAL SYSTEM = HALAMAN INFORMASI DIVISI
   UI / UX — PENDAFTARAN MELALUI BAGIAN KESEKRETARIATAN
========================================================= */

.registration-page {
    min-height: calc(100vh - 76px);
    padding: 32px 34px 55px;
    background:
        radial-gradient(circle at 0% 0%, rgba(37,99,235,.065), transparent 27%),
        radial-gradient(circle at 100% 0%, rgba(37, 99, 235,.055), transparent 25%),
        linear-gradient(180deg,#f8faff 0%,#f5f7fb 100%);
}

.registration-container {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
}

/* =========================================================
   BREADCRUMB
========================================================= */

.registration-breadcrumb {
    display:flex;
    align-items:center;
    gap:8px;
    margin-bottom:20px;
    color:#64748B;
    font-size:13px;
    font-weight: 600;
}

.registration-breadcrumb a {
    color:#64748b;
    text-decoration:none;
    transition:color .2s ease;
}

.registration-breadcrumb a:hover {
    color:#2563eb;
}

.registration-breadcrumb-current {
    color:#2563eb;
    font-weight: 700;
}

.registration-breadcrumb-separator {
    display:inline-flex;
    align-items:center;
}

.registration-breadcrumb-separator svg {
    width:14px;
    height:14px;
    color:#cbd5e1;
}

/* =========================================================
   HEADER / HERO
========================================================= */

.registration-header {
    position:relative;
    overflow:hidden;
    margin-bottom:22px;
    padding:36px 38px;
    border:1px solid #dbe7fb;
    border-radius:26px;
    background:
        radial-gradient(circle at 86% 12%,rgba(96,165,250,.24),transparent 25%),
        radial-gradient(circle at 72% 120%,rgba(37, 99, 235,.10),transparent 28%),
        linear-gradient(125deg,#edf5ff 0%,#ffffff 58%,#f7f9ff 100%);
    box-shadow:0 18px 24px rgba(15,23,42,.055);
    isolation:isolate;
}

.registration-header::before {
    content:"";
    position:absolute;
    z-index:-1;
    width:310px;
    height:310px;
    right:-145px;
    bottom:-190px;
    border-radius:50%;
    background:rgba(37,99,235,.065);
    display: none;
}

.registration-header::after {
    content:"";
    position:absolute;
    z-index:-1;
    width:145px;
    height:145px;
    right:18%;
    top:-90px;
    border-radius:50%;
    background:rgba(37, 99, 235,.05);
    display: none;
}

.registration-eyebrow {
    display:inline-flex;
    align-items:center;
    gap:9px;
    margin-bottom:13px;
    color:#2563eb;
    font-size:12px;
    font-weight: 700;
    letter-spacing:.13em;
    text-transform:uppercase;
}

.registration-eyebrow-dot {
    width:8px;
    height:8px;
    border-radius:50%;
    background:#2563eb;
    box-shadow:0 0 0 5px rgba(37,99,235,.09);
}

.registration-title {
    margin:0;
    color:#172033;
    font-size:clamp(30px,3vw,42px);
    line-height:1.12;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.registration-description {
    max-width:760px;
    margin:12px 0 0;
    color:#64748b;
    font-size:15px;
    line-height:1.75;
}

/* =========================================================
   STEP INDICATOR
========================================================= */

.registration-steps {
    position:relative;
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:0;
    margin-top:28px;
    padding-top:20px;
    border-top:1px solid rgba(219,231,251,.9);
}

.registration-step {
    position:relative;
    display:flex;
    align-items:center;
    gap:11px;
    min-width:0;
}

.registration-step-line {
    display:none;
}

.registration-step-number {
    width:38px;
    height:38px;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
    border:1px solid #dbe7fb;
    border-radius:12px;
    background:#fff;
    color:#64748B;
    font-size: 12px;
    font-weight: 700;
    box-shadow:0 5px 15px rgba(15,23,42,.035);
    transition:transform .25s ease,box-shadow .25s ease,background .25s ease;
}

.registration-step.active .registration-step-number {
    border-color:#bfdbfe;
    background:var(--ds-gradient);
    color:#fff;
    box-shadow:
        0 8px 20px rgba(37,99,235,.16),
        0 0 18px rgba(96,165,250,.10);
}

.registration-step-text {
    min-width:0;
}

.registration-step-title {
    color:#172033;
    font-size:11px;
    font-weight: 700;
}

.registration-step-description {
    margin-top:3px;
    color:#64748B;
    font-size: 12px;
}

/* =========================================================
   ALERT
========================================================= */

.registration-alert {
    display:flex;
    align-items:flex-start;
    gap:14px;
    margin-bottom:20px;
    padding:17px 19px;
    border-radius:16px;
    font-size:13px;
    line-height:1.7;
    box-shadow:0 8px 24px rgba(15,23,42,.035);
}

.registration-alert-success {
    border:1px solid #d1fae5;
    background:linear-gradient(135deg,#f0fdf4,#fbfffc);
    color:#166534;
}

.registration-alert-error {
    border:1px solid #fecaca;
    background:linear-gradient(135deg,#fff7f7,#fffafa);
    color:#991b1b;
}

.registration-alert-icon {
    width:42px;
    height:42px;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
    border-radius:12px;
}

.registration-alert-success .registration-alert-icon {
    background:#dcfce7;
    color:#059669;
}

.registration-alert-error .registration-alert-icon {
    background:#fee2e2;
    color:#dc2626;
}

.registration-alert-icon svg {
    width:19px;
    height:19px;
}

/* =========================================================
   GENERIC CARD
========================================================= */

.registration-form-card,
.registration-active-card,
.registration-previous,
.registration-empty {
    position:relative;
    overflow:hidden;
    border:1px solid #e2e8f0;
    border-radius:21px;
    background:rgba(255,255,255,.96);
    box-shadow:0 10px 30px rgba(15,23,42,.045);
}

.registration-form-card {
    padding:0;
}

.registration-section {
    padding:25px;
    border-bottom:1px solid #edf1f5;
}

.registration-section:last-child {
    border-bottom:0;
}

.registration-section-heading {
    display:flex;
    align-items:flex-start;
    gap:14px;
    margin-bottom:20px;
}

.registration-section-number {
    width:40px;
    height:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
    border:1px solid #dbeafe;
    border-radius:12px;
    background:linear-gradient(135deg,#edf5ff,#EFF6FF);
    color:#2563eb;
    font-size:11px;
    font-weight: 700;
    box-shadow:0 7px 18px rgba(37,99,235,.08);
}

.registration-section-title {
    margin:0;
    color:#172033;
    font-size:18px;
    line-height:1.35;
    font-weight: 700;
    letter-spacing:-.02em;
}

.registration-section-description {
    margin:5px 0 0;
    color:#64748B;
    font-size:12px;
    line-height:1.65;
}

/* =========================================================
   FORM GRID / FIELD
========================================================= */

.registration-form-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:18px;
}

.registration-field {
    min-width:0;
}

.registration-field-full {
    grid-column:1 / -1;
}

.registration-field-label {
    display:block;
    margin-bottom:7px;
    color:#475569;
    font-size:12px;
    font-weight: 700;
}

.registration-required {
    color:#dc2626;
}

.registration-input,
.registration-select,
.registration-file-input {
    width:100%;
    min-height:45px;
    box-sizing:border-box;
    border:1px solid #dbe3ee;
    border-radius:11px;
    background:#fff;
    color:#172033;
    font-family: var(--ds-font);
    font-size:12px;
    outline:none;
    transition:
        border-color .2s ease,
        box-shadow .2s ease,
        transform .2s ease,
        background .2s ease;
}

.registration-input,
.registration-select {
    padding:0 13px;
}

.registration-input:focus,
.registration-select:focus {
    border-color:#93c5fd;
    background:#fbfdff;
    box-shadow:
        0 0 0 4px rgba(37,99,235,.075),
        0 7px 18px rgba(37,99,235,.045);
}

.registration-input:hover,
.registration-select:hover {
    border-color:#bfdbfe;
}

.registration-input[readonly] {
    background:#f8fafc;
    color:#64748b;
}

/* =========================================================
   DIVISION SELECTED / DETAIL
========================================================= */

.registration-selected {
    margin-top:18px;
    padding:17px 19px;
    border:1px solid #dbeafe;
    border-radius:16px;
    background:linear-gradient(135deg,#f3f8ff,#fbfdff);
    box-shadow:0 8px 24px rgba(37,99,235,.035);
}

.registration-selected-label {
    color:#64748b;
    font-size: 12px;
    font-weight: 700;
    letter-spacing:.06em;
    text-transform:uppercase;
}

.registration-selected-name {
    margin-top:5px;
    color:#172033;
    font-size:17px;
    font-weight: 700;
}

.registration-selected-category,
.registration-division-badge {
    display:inline-flex;
    margin-top:7px;
    padding:5px 9px;
    border-radius:7px;
    background:#eff6ff;
    color:#2563eb;
    font-size: 12px;
    font-weight: 700;
}

.registration-selected-info,
.registration-division-info {
    margin-top:14px;
    padding:16px;
    border:1px solid #dbe7fb;
    border-radius:14px;
    background:#fff;
}

.registration-selected-info-title,
.registration-division-info-title {
    color:#1e3a8a;
    font-size:12px;
    font-weight: 700;
}

.registration-selected-info-description,
.registration-division-info-description {
    margin-top:5px;
    color:#64748b;
    font-size:11px;
    line-height:1.75;
}

.registration-division-info-category {
    margin-top:5px;
    color:#2563eb;
    font-size: 12px;
    font-weight: 700;
}

.registration-detail-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:12px;
    margin-top:14px;
}

.registration-detail-box {
    padding:13px;
    border:1px solid #edf1f5;
    border-radius:12px;
    background:#f8fafc;
}

.registration-detail-label {
    color:#64748B;
    font-size: 12px;
    font-weight: 700;
    text-transform:uppercase;
    letter-spacing:.05em;
}

.registration-detail-list {
    margin:6px 0 0;
    padding-left:15px;
    color:#64748b;
    font-size: 12px;
    line-height:1.7;
}

/* =========================================================
   UPLOAD
========================================================= */

.registration-upload {
    position:relative;
    display:flex;
    align-items:center;
    gap:15px;
    padding:19px;
    border:1px dashed #bfdbfe;
    border-radius:16px;
    background:linear-gradient(135deg,#f7fbff,#fff);
    cursor:pointer;
    transition:
        border-color .25s ease,
        background .25s ease,
        transform .25s ease,
        box-shadow .25s ease;
}

.registration-upload:hover {
    transform:translateY(-2px);
    border-color:#60a5fa;
    background:#f5f9ff;
    box-shadow:0 12px 27px rgba(37,99,235,.07);
}

.registration-upload-icon {
    width:46px;
    height:46px;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
    border:1px solid #dbeafe;
    border-radius:13px;
    background:linear-gradient(135deg,#edf5ff,#EFF6FF);
    color:#2563eb;
    box-shadow:0 7px 18px rgba(37,99,235,.08);
}

.registration-upload-icon svg {
    width:21px;
    height:21px;
}

.registration-upload-title {
    color:#172033;
    font-size:12px;
    font-weight: 700;
}

.registration-upload-description,
.registration-file-help {
    margin-top:4px;
    color:#64748B;
    font-size: 12px;
    line-height:1.6;
}

.registration-file-input {
    padding:10px 12px;
    cursor:pointer;
}

.registration-file-input::file-selector-button {
    margin-right:10px;
    padding:7px 10px;
    border:0;
    border-radius:8px;
    background:#eff6ff;
    color:#2563eb;
    font-size: 12px;
    font-weight: 700;
    cursor:pointer;
}

/* =========================================================
   WARNING / NOTE
========================================================= */

.registration-warning {
    display:flex;
    align-items:flex-start;
    gap:13px;
    margin-top:20px;
    padding:17px 19px;
    border:1px solid #fde68a;
    border-radius:16px;
    background:linear-gradient(135deg,#fffbeb,#fffdf6);
    box-shadow:0 8px 24px rgba(217,119,6,.035);
}

.registration-warning-icon {
    width:40px;
    height:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
    border-radius:12px;
    background:#fef3c7;
    color:#d97706;
}

.registration-warning-icon svg {
    width:18px;
    height:18px;
}

.registration-warning-title {
    color:#92400e;
    font-size:12px;
    font-weight: 700;
}

.registration-warning-text {
    margin-top:4px;
    color:#78716c;
    font-size:11px;
    line-height:1.75;
}

/* =========================================================
   ACTION
========================================================= */

.registration-actions {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:10px;
    margin-top:20px;
}

.registration-cancel-button,
.registration-submit-button,
.registration-empty-button,
.registration-status-link {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    min-height:43px;
    padding:0 16px;
    border-radius:11px;
    font-size:11px;
    font-weight: 700;
    text-decoration:none;
    cursor:pointer;
    transition:
        transform .22s ease,
        box-shadow .22s ease,
        border-color .22s ease,
        background .22s ease;
}

.registration-cancel-button {
    border:1px solid #dbe3ee;
    background:#fff;
    color:#64748b;
}

.registration-cancel-button:hover {
    transform:translateY(-2px);
    border-color:#bfdbfe;
    color:#2563eb;
    box-shadow:0 9px 20px rgba(15,23,42,.05);
}

.registration-submit-button,
.registration-empty-button {
    position:relative;
    overflow:hidden;
    border:0;
    background:var(--ds-gradient);
    color:#fff;
    box-shadow:0 10px 23px rgba(37,99,235,.17);
}

.registration-submit-button:hover,
.registration-empty-button:hover {
    transform:translateY(-2px);
    box-shadow:
        0 15px 29px rgba(37,99,235,.23),
        0 0 24px rgba(96,165,250,.10);
}

.registration-submit-button::after,
.registration-empty-button::after {
    content:"";
    position:absolute;
    top:-80%;
    left:-70%;
    width:38%;
    height:260%;
    transform:rotate(24deg);
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.45),transparent);
    transition:left .6s ease;
}

.registration-submit-button:hover::after,
.registration-empty-button:hover::after {
    left:135%;
}

/* =========================================================
   ACTIVE / PREVIOUS REGISTRATION
========================================================= */

.registration-active-card {
    padding:0;
    margin-bottom:20px;
}

.registration-active-layout {
    display:flex;
    align-items:flex-start;
    gap:15px;
    padding:21px 23px;
    border-bottom:1px solid #edf1f5;
    background:linear-gradient(135deg,#f3f8ff,#fff);
}

.registration-active-icon,
.registration-previous-icon {
    width:46px;
    height:46px;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
    border-radius:13px;
    background:linear-gradient(135deg,#edf5ff,#EFF6FF);
    color:#2563eb;
    box-shadow:0 8px 20px rgba(37,99,235,.08);
}

.registration-active-icon svg,
.registration-previous-icon svg {
    width:21px;
    height:21px;
}

.registration-active-title,
.registration-previous-title {
    color:#172033;
    font-size:15px;
    font-weight: 700;
}

.registration-active-description,
.registration-previous-description {
    margin-top:5px;
    color:#64748b;
    font-size:11px;
    line-height:1.7;
}

.registration-admin-note {
    margin:20px;
    padding:15px 17px;
    border:1px solid #dbeafe;
    border-radius:14px;
    background:#f8fbff;
}

.registration-admin-note-label {
    color:#2563eb;
    font-size: 12px;
    font-weight: 700;
    letter-spacing:.06em;
    text-transform:uppercase;
}

.registration-admin-note-text {
    margin-top:5px;
    color:#64748b;
    font-size: 12px;
    line-height:1.7;
}

.registration-previous {
    padding:20px;
    margin-top:20px;
}

.registration-previous.accepted {
    border-color:#d1fae5;
}

.registration-previous.rejected {
    border-color:#fecaca;
}

.registration-status-link {
    margin-top:13px;
    padding:0;
    min-height:auto;
    color:#2563eb;
}

.registration-status-link:hover {
    color:#1d4ed8;
}

/* =========================================================
   INLINE SVG LINK / BUTTON
   Mencegah SVG memakai ukuran default browser (300x150)
   sehingga tidak muncul sebagai garis/bentuk diagonal besar.
   UI ONLY — backend, route, variable & alur tetap.
========================================================= */
.registration-status-link svg,
.registration-division-link svg,
.registration-submit-button svg {
    display:block;
    width:16px;
    height:16px;
    flex:0 0 16px;
    max-width:16px;
    max-height:16px;
    overflow:visible;
}

.registration-division-link {
    display:inline-flex;
    align-items:center;
    gap:7px;
    margin-top:18px;
    color:#2563eb;
    font-size:11px;
    font-weight: 700;
    line-height:1.4;
    text-decoration:none;
    transition:
        color .2s ease,
        transform .2s ease;
}

.registration-division-link:hover {
    color:#1d4ed8;
    transform:translateX(2px);
}

.registration-submit-button svg {
    margin-left:1px;
}

/* =========================================================
   EMPTY
========================================================= */

.registration-empty {
    padding:75px 30px;
    text-align:center;
}

.registration-empty-icon {
    width:74px;
    height:74px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 18px;
    border:1px solid #dbeafe;
    border-radius:20px;
    background:linear-gradient(135deg,#edf5ff,#EFF6FF);
    color:#2563eb;
    box-shadow:0 10px 25px rgba(37,99,235,.10);
}

.registration-empty-icon svg {
    width:31px;
    height:31px;
}

.registration-empty-title {
    margin:0;
    color:#172033;
    font-size:21px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.registration-empty-description {
    max-width:500px;
    margin:9px auto 0;
    color:#64748B;
    font-size:13px;
    line-height:1.75;
}

/* =========================================================
   INTERACTIVE 3D / GLOW — SAMA DENGAN INFORMASI DIVISI
========================================================= */

.registration-page {
    perspective:1200px;
}

.registration-header,
.registration-alert,
.registration-form-card,
.registration-active-card,
.registration-previous,
.registration-empty,
.registration-upload,
.registration-selected,
.registration-warning {
    isolation:isolate;
}

.registration-header {
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
    transition:
        transform .35s cubic-bezier(.2,.75,.25,1),
        box-shadow .35s ease,
        border-color .35s ease;
}

.registration-header:hover {
    transform:translateY(-2px) rotateX(.6deg);
    border-color:rgba(96,165,250,.62);
    box-shadow:
        0 28px 24px rgba(37,99,235,.12),
        0 0 42px rgba(96,165,250,.14),
        0 0 0 1px rgba(255,255,255,.72) inset;
}

.registration-form-card,
.registration-active-card,
.registration-previous,
.registration-empty {
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
    background:
        linear-gradient(145deg,rgba(255,255,255,.78),rgba(248,250,252,.68));
    box-shadow:
        0 12px 30px rgba(15,23,42,.055),
        0 0 0 1px rgba(255,255,255,.72) inset;
    transform-style:preserve-3d;
    transition:
        transform .4s cubic-bezier(.2,.75,.25,1),
        border-color .3s ease,
        box-shadow .4s ease;
}

.registration-form-card:hover,
.registration-active-card:hover,
.registration-previous:hover,
.registration-empty:hover {
    transform:translateY(-2px) rotateX(1deg);
    border-color:rgba(147,197,253,.72);
    box-shadow:
        0 25px 24px rgba(15,23,42,.105),
        0 0 38px rgba(96,165,250,.12),
        0 0 0 1px rgba(255,255,255,.82) inset;
}

.registration-section-heading,
.registration-active-layout,
.registration-previous-icon,
.registration-active-icon,
.registration-section-number {
    transform:translateZ(12px);
}

.registration-section-number,
.registration-active-icon,
.registration-previous-icon {
    transition:
        transform .35s cubic-bezier(.2,.75,.25,1),
        box-shadow .35s ease;
}

.registration-form-card:hover .registration-section-number,
.registration-active-card:hover .registration-active-icon,
.registration-previous:hover .registration-previous-icon {
    transform:translateZ(25px) scale(1.05);
    box-shadow:
        0 14px 28px rgba(37,99,235,.15),
        0 0 30px rgba(96,165,250,.13);
}

.registration-upload {
    transform-style:preserve-3d;
}

.registration-upload:hover {
    transform:translateY(-2px) translateZ(5px);
    box-shadow:
        0 18px 38px rgba(37,99,235,.10),
        0 0 25px rgba(96,165,250,.08);
}

.registration-selected,
.registration-warning,
.registration-alert {
    transition:
        transform .3s ease,
        box-shadow .3s ease,
        border-color .3s ease;
}

.registration-selected:hover {
    transform:translateY(-2px);
    border-color:rgba(96,165,250,.58);
    box-shadow:
        0 18px 24px rgba(37,99,235,.08),
        0 0 28px rgba(96,165,250,.08);
}

.registration-warning:hover {
    transform:translateY(-2px);
    box-shadow:
        0 16px 34px rgba(217,119,6,.07),
        0 0 24px rgba(251,191,36,.06);
}

/* Shine seperti division card */

.registration-form-card::before,
.registration-active-card::before,
.registration-previous::before,
.registration-empty::before,
.registration-upload::before {
    content:"";
    position:absolute;
    z-index:20;
    top:-30%;
    left:-65%;
    width:45%;
    height:160%;
    pointer-events:none;
    transform:rotate(22deg);
    background:linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,.68),
        transparent
    );
    opacity:0;
    transition:left .65s ease,opacity .25s ease;
}

.registration-form-card:hover::before,
.registration-active-card:hover::before,
.registration-previous:hover::before,
.registration-empty:hover::before,
.registration-upload:hover::before {
    left:125%;
    opacity:1;
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width:1100px) {
    .registration-page {
        padding:28px 25px 50px;
    }
}

@media (max-width:768px) {
    .registration-page {
        padding:23px 17px 45px;
    }

    .registration-header {
        padding:28px 25px;
        border-radius:21px;
    }

    .registration-title {
        font-size:30px;
    }

    .registration-description {
        font-size:14px;
    }

    .registration-steps {
        grid-template-columns:repeat(2,minmax(0,1fr));
        row-gap:16px;
    }

    .registration-form-grid,
    .registration-detail-grid {
        grid-template-columns:1fr;
    }

    .registration-field-full {
        grid-column:auto;
    }

    .registration-form-card:hover,
    .registration-active-card:hover,
    .registration-previous:hover,
    .registration-empty:hover,
    .registration-header:hover {
        transform:translateY(-2px);
    }
}

@media (max-width:600px) {
    .registration-breadcrumb {
        font-size:12px;
    }

    .registration-header {
        padding:25px 21px;
    }

    .registration-title {
        font-size:27px;
    }

    .registration-description {
        font-size:13px;
    }

    .registration-steps {
        grid-template-columns:1fr;
    }

    .registration-section {
        padding:21px;
    }

    .registration-actions {
        flex-direction:column-reverse;
        align-items:stretch;
    }

    .registration-cancel-button,
    .registration-submit-button {
        width:100%;
    }

    .registration-card-top {
        flex-direction:column;
    }

    .registration-form-card,
    .registration-active-card,
    .registration-previous,
    .registration-empty {
        backdrop-filter:blur(12px);
        -webkit-backdrop-filter:blur(12px);
    }
}

@media (max-width:430px) {
    .registration-page {
        padding-left:13px;
        padding-right:13px;
    }

    .registration-header {
        padding:22px 18px;
    }

    .registration-title {
        font-size:24px;
    }

    .registration-description {
        font-size:12px;
    }

    .registration-section {
        padding:18px;
    }
}

@media (prefers-reduced-motion:reduce) {
    .registration-header,
    .registration-alert,
    .registration-form-card,
    .registration-active-card,
    .registration-previous,
    .registration-empty,
    .registration-upload,
    .registration-selected,
    .registration-warning,
    .registration-section-number,
    .registration-active-icon,
    .registration-previous-icon {
        transition:none !important;
        animation:none !important;
    }

    .registration-form-card::before,
    .registration-active-card::before,
    .registration-previous::before,
    .registration-empty::before,
    .registration-upload::before {
        display:none;
    }

    .registration-header:hover,
    .registration-form-card:hover,
    .registration-active-card:hover,
    .registration-previous:hover,
    .registration-empty:hover,
    .registration-upload:hover,
    .registration-selected:hover,
    .registration-warning:hover {
        transform:none;
    }
}



/* =========================================================
   PREMIUM PAGE-ENTRY ANIMATION
   Efek masuk saat halaman pertama kali dibuka.
   Disamakan dengan visual halaman status:
   breadcrumb → header → alert/status → content.
   UI ONLY — backend, route, variable & alur tetap.
========================================================= */

@keyframes registrationPageEnter {
    from {
        opacity: 0;
        transform: translateY(12px);
        filter: blur(2px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
        filter: blur(0);
    }
}

@keyframes registrationCardEnter {
    from {
        opacity: 0;
        transform: translateY(18px) scale(.985);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes registrationSectionEnter {
    from {
        opacity: 0;
        transform: translateY(12px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes registrationAmbientEnter {
    from {
        opacity: 0;
        transform: scale(.9);
    }

    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Urutan masuk halaman */
.registration-breadcrumb {
    animation: registrationPageEnter .45s cubic-bezier(.2,.75,.25,1) both;
}

.registration-header {
    animation: registrationCardEnter .62s cubic-bezier(.2,.75,.25,1) .06s both;
}

.registration-header::before,
.registration-header::after {
    animation: registrationAmbientEnter .9s ease .18s both;
}

.registration-alert {
    animation: registrationCardEnter .55s cubic-bezier(.2,.75,.25,1) .14s both;
}

.registration-active-card,
.registration-previous,
.registration-empty {
    animation: registrationCardEnter .62s cubic-bezier(.2,.75,.25,1) .20s both;
}

.registration-form-card {
    animation: registrationCardEnter .62s cubic-bezier(.2,.75,.25,1) .20s both;
}

/* Isi form muncul bertahap setelah card utama */
.registration-form-card .registration-section:nth-child(1) {
    animation: registrationSectionEnter .52s cubic-bezier(.2,.75,.25,1) .32s both;
}

.registration-form-card .registration-section:nth-child(2) {
    animation: registrationSectionEnter .52s cubic-bezier(.2,.75,.25,1) .40s both;
}

.registration-form-card .registration-section:nth-child(3) {
    animation: registrationSectionEnter .52s cubic-bezier(.2,.75,.25,1) .48s both;
}

.registration-form-card .registration-section:nth-child(4) {
    animation: registrationSectionEnter .52s cubic-bezier(.2,.75,.25,1) .56s both;
}

.registration-form-card .registration-actions {
    animation: registrationSectionEnter .52s cubic-bezier(.2,.75,.25,1) .64s both;
}

/* Detail divisi yang muncul setelah pilihan tetap halus */
.registration-division-info {
    animation: registrationSectionEnter .42s cubic-bezier(.2,.75,.25,1) both;
}

/* Mobile: lebih cepat dan ringan */
@media (max-width:768px) {
    .registration-breadcrumb {
        animation-duration: .4s;
    }

    .registration-header {
        animation-duration: .55s;
    }

    .registration-alert,
    .registration-active-card,
    .registration-previous,
    .registration-empty,
    .registration-form-card {
        animation-duration: .5s;
    }

    .registration-form-card .registration-section:nth-child(1) {
        animation-delay: .28s;
    }

    .registration-form-card .registration-section:nth-child(2) {
        animation-delay: .35s;
    }

    .registration-form-card .registration-section:nth-child(3) {
        animation-delay: .42s;
    }

    .registration-form-card .registration-section:nth-child(4) {
        animation-delay: .49s;
    }

    .registration-form-card .registration-actions {
        animation-delay: .56s;
    }
}

/* Aksesibilitas */
@media (prefers-reduced-motion:reduce) {
    .registration-breadcrumb,
    .registration-header,
    .registration-alert,
    .registration-active-card,
    .registration-previous,
    .registration-empty,
    .registration-form-card,
    .registration-form-card .registration-section,
    .registration-form-card .registration-actions,
    .registration-division-info,
    .registration-header::before,
    .registration-header::after {
        animation:none !important;
        opacity:1 !important;
        transform:none !important;
        filter:none !important;
    }
}

/* =========================================================
   INTERACTIVE CURSOR 3D
   Variabel dari JavaScript digunakan di sini.
   Tetap UI ONLY.
========================================================= */

@media (hover:hover) and (pointer:fine) {
    .registration-interactive {
        --rx:0deg;
        --ry:0deg;
        --mx:50%;
        --my:50%;
        transform-style:preserve-3d;
    }

    .registration-interactive.is-hovered {
        transform:
            perspective(1100px)
            rotateX(var(--rx))
            rotateY(var(--ry))
            translateY(-2px);
        transition:
            transform .16s ease-out,
            box-shadow .3s ease,
            border-color .3s ease;
    }

    .registration-interactive::after {
        content:"";
        position:absolute;
        z-index:19;
        inset:0;
        pointer-events:none;
        border-radius:inherit;
        opacity:0;
        background:
            radial-gradient(
                circle at var(--mx) var(--my),
                rgba(255,255,255,.34),
                transparent 34%
            );
        transition:opacity .25s ease;
    }

    .registration-interactive.is-hovered::after {
        opacity:1;
    }
}

</style>





<div class="registration-page">

    <div class="registration-container">


        {{-- =====================================================
             BREADCRUMB
             Hanya: Dashboard > Halaman Terkait
        ====================================================== --}}

        <nav class="registration-breadcrumb" aria-label="Breadcrumb">

            <a href="{{ route('mahasiswa.dashboard') }}">
                Dashboard
            </a>

            <span class="registration-breadcrumb-separator" aria-hidden="true">
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="m9 18 6-6-6-6"/>
                </svg>
            </span>

            <span class="registration-breadcrumb-current">
                Pendaftaran Magang
            </span>

        </nav>


        {{-- =====================================================
             HEADER / HERO
        ====================================================== --}}

        <header class="registration-header">

            <div class="registration-eyebrow">
                <span class="registration-eyebrow-dot"></span>
                Portal Magang Diskominfo
            </div>

            <h1 class="registration-title">
                Pendaftaran Magang
            </h1>

            <p class="registration-description">
                Lengkapi data berikut untuk mengajukan pendaftaran
                program magang di Diskominfo Kabupaten Grobogan.
                Pastikan data yang diberikan sudah benar sebelum dikirim.
            </p>

            {{-- =================================================
                 STEP INDICATOR
            ================================================== --}}

            <div class="registration-steps">

                <div class="registration-step active">
                    <div class="registration-step-number">
                        01
                    </div>

                    <div class="registration-step-text">
                        <div class="registration-step-title">
                            Data Peserta
                        </div>

                        <div class="registration-step-description">
                            Identitas diri
                        </div>
                    </div>
                </div>

                <div class="registration-step-line"></div>

                <div class="registration-step active">
                    <div class="registration-step-number">
                        02
                    </div>

                    <div class="registration-step-text">
                        <div class="registration-step-title">
                            Penempatan
                        </div>

                        <div class="registration-step-description">
                            Sesuai jurusan
                        </div>
                    </div>
                </div>

                <div class="registration-step-line"></div>

                <div class="registration-step active">
                    <div class="registration-step-number">
                        03
                    </div>

                    <div class="registration-step-text">
                        <div class="registration-step-title">
                            Dokumen
                        </div>

                        <div class="registration-step-description">
                            Surat pengantar
                        </div>
                    </div>
                </div>

                <div class="registration-step-line"></div>

                <div class="registration-step">
                    <div class="registration-step-number">
                        04
                    </div>

                    <div class="registration-step-text">
                        <div class="registration-step-title">
                            Verifikasi
                        </div>

                        <div class="registration-step-description">
                            Menunggu admin
                        </div>
                    </div>
                </div>

            </div>

        </header>



        {{-- =====================================================
             SUCCESS
        ====================================================== --}}

        @if(session('success'))

            <div class="registration-alert registration-alert-success">

                <div class="registration-alert-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="m5 12 4 4L19 6"/>
                    </svg>

                </div>


                <div>

                    <div style="font-weight: 700; margin-bottom:2px;">
                        Pendaftaran Berhasil
                    </div>

                    {{ session('success') }}

                </div>

            </div>

        @endif



        {{-- =====================================================
             ERROR
        ====================================================== --}}

        @if($errors->any())

            <div class="registration-alert registration-alert-error">

                <div class="registration-alert-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v4"/>
                        <path d="M12 16h.01"/>
                    </svg>

                </div>


                <div>

                    <div style="font-weight: 700; margin-bottom:3px;">
                        Terdapat Kesalahan
                    </div>


                    <ul
                        style="
                            margin:0;
                            padding-left:15px;
                        "
                    >

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        @endif



        {{-- =====================================================
             PENDAFTARAN AKTIF
             STATUS: VERIFIKASI / DITERIMA
        ====================================================== --}}

        @if($pendaftaranAktif)

            @php
                $pa = $pendaftaranAktif;
                $st = $pa->status;
                $judulAktif = match ($st) {
                    'diterima' => 'Selamat, kamu sedang magang! 🎉',
                    'perlu_perbaikan' => 'Dokumenmu perlu diperbaiki',
                    default => 'Pendaftaranmu sedang diperiksa',
                };
                $teksAktif = match ($st) {
                    'diterima' => 'Pendaftaranmu telah diterima. Kamu belum bisa membuat pendaftaran baru sampai magang dinyatakan selesai oleh admin.',
                    'perlu_perbaikan' => 'Admin meminta perbaikan dokumen. Baca catatan admin dan unggah ulang surat pengantar di halaman Status.',
                    default => 'Admin sedang memeriksa data dan surat pengantarmu. Hasilnya akan dikirim lewat notifikasi, email, dan WhatsApp.',
                };
                $tonAktif = match ($st) { 'diterima' => 'ok', 'perlu_perbaikan' => 'warn', default => 'wait' };
                $tahapAktif = [
                    ['judul' => 'Dikirim', 'ket' => optional($pa->created_at)?->locale('id')->translatedFormat('d M Y'), 'selesai' => true],
                    ['judul' => 'Penempatan', 'ket' => $pa->division?->name ? \Illuminate\Support\Str::limit($pa->division->name, 26) : 'Menunggu Sekretariat', 'selesai' => (bool) $pa->division_id],
                    ['judul' => 'Verifikasi', 'ket' => $st === 'diterima' ? 'Selesai diperiksa' : ($st === 'perlu_perbaikan' ? 'Perlu perbaikan' : 'Sedang diperiksa'), 'selesai' => $st === 'diterima'],
                    ['judul' => 'Diterima', 'ket' => $st === 'diterima' ? 'Sedang magang' : 'Belum diputuskan', 'selesai' => $st === 'diterima'],
                    ['judul' => 'Selesai', 'ket' => 'Setelah magang', 'selesai' => false],
                ];
                $idxAktif = collect($tahapAktif)->search(fn ($t) => ! $t['selesai']);
            @endphp

            <section class="dt-hero ra-hero">
                <img src="{{ asset('images/kantor-diskominfo.jpg') }}" alt="" class="dt-hero-photo" aria-hidden="true">
                <span class="dt-hero-tint" aria-hidden="true"></span>
                <span class="pd-cloud a"></span>

                <div class="dt-hero-top">
                    <span class="dt-status-pill {{ $tonAktif }}"><i></i>{{ \App\Models\Pendaftaran::labelStatus($st) }}</span>
                    <span class="dt-id">Pendaftaran #{{ $pa->id }}</span>
                </div>

                <div class="dt-hero-main">
                    <div>
                        <span class="dt-kicker">Pendaftaran Aktif</span>
                        <h2 class="dt-name">{{ $judulAktif }}</h2>
                        <p class="ra-desc">{{ $teksAktif }}</p>
                    </div>

                    <div class="ra-actions">
                        <a href="{{ route('mahasiswa.status') }}" class="pd-btn primary">
                            {{ $st === 'perlu_perbaikan' ? 'Perbaiki Dokumen' : 'Lihat Status Pendaftaran' }}
                            <b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></b>
                        </a>
                    </div>
                </div>

                <ol class="dt-steps">
                    @foreach($tahapAktif as $t)
                        <li class="{{ $t['selesai'] ? 'done' : ($loop->index === $idxAktif ? 'now' : '') }}">
                            <span class="dt-step-dot">
                                @if($t['selesai'])
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                                @else
                                    {{ $loop->iteration }}
                                @endif
                            </span>
                            <span class="dt-step-text">
                                <strong>{{ $t['judul'] }}</strong>
                                <small>{{ $t['ket'] }}</small>
                            </span>
                        </li>
                    @endforeach
                </ol>
            </section>

            <section class="ra-grid">
                {{-- DIVISI PENEMPATAN --}}
                <article class="ra-card navy">
                    <div class="ra-card-top">
                        <span class="ra-label">Divisi Penempatan</span>
                        <span class="ra-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-5h6v5"/></svg></span>
                    </div>
                    @if($pa->division)
                        <h3 class="ra-title">{{ $pa->division->name }}</h3>
                        @if($pa->division->category)
                            <span class="ra-tag">{{ $pa->division->category }}</span>
                        @endif
                        <p class="ra-text">Ditempatkan oleh {{ $pa->ditempatkanOlehLabel() }}{{ $pa->ditempatkan_oleh === 'sistem' ? ' — sesuai jurusanmu' : '' }}</p>
                        <a href="{{ route('mahasiswa.divisi.detail', $pa->division) }}" class="ra-link">
                            Lihat detail divisi
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
                        </a>
                    @else
                        <h3 class="ra-title">Menunggu penetapan Sekretariat</h3>
                        <p class="ra-text">Belum ada divisi yang sesuai jurusanmu atau kuotanya sedang penuh. Sekretariat akan menetapkan divisimu.</p>
                    @endif
                </article>

                {{-- RINGKASAN --}}
                <article class="ra-card accent">
                    <div class="ra-card-top">
                        <span class="ra-label">Ringkasan Pendaftaran</span>
                        <span class="ra-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M16 3v4M8 3v4M3 11h18"/></svg></span>
                    </div>
                    <dl class="ra-list">
                        <div><dt>Tanggal daftar</dt><dd>{{ optional($pa->created_at)?->locale('id')->translatedFormat('d F Y') }}</dd></div>
                        <div><dt>{{ $user->isSiswaSMK() ? 'NISN' : 'NIM' }}</dt><dd>{{ $user->isSiswaSMK() ? ($pa->nisn ?: '-') : ($pa->nim ?: '-') }}</dd></div>
                        <div><dt>Jurusan</dt><dd>{{ $user->jurusan ?: '-' }}</dd></div>
                        <div><dt>Terakhir diperbarui</dt><dd>{{ optional($pa->updated_at)?->locale('id')->diffForHumans() }}</dd></div>
                    </dl>
                </article>

                {{-- DOKUMEN --}}
                <article class="ra-card white">
                    <div class="ra-card-top">
                        <span class="ra-label">Dokumen</span>
                        <span class="ra-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/></svg></span>
                    </div>
                    <ul class="ra-docs">
                        <li>
                            <span>Surat Pengantar</span>
                            @if($pa->surat_pengantar)
                                <a href="{{ route('mahasiswa.dokumen.unduh', [$pa, 'surat-pengantar']) }}" target="_blank" rel="noopener">Buka</a>
                            @else
                                <em>Belum ada</em>
                            @endif
                        </li>
                        <li>
                            <span>Surat Balasan</span>
                            @if($pa->punyaSuratBalasan())
                                <a href="{{ route('mahasiswa.dokumen.unduh', [$pa, 'surat-balasan']) }}">Unduh</a>
                            @else
                                <em>Disiapkan admin</em>
                            @endif
                        </li>
                        <li>
                            <span>Sertifikat Magang</span>
                            @if($pa->punyaSertifikat())
                                <a href="{{ route('mahasiswa.dokumen.unduh', [$pa, 'sertifikat']) }}">Unduh</a>
                            @else
                                <em>Setelah magang selesai</em>
                            @endif
                        </li>
                    </ul>
                </article>
            </section>


        @else


            {{-- =================================================
                 INFO PENDAFTARAN SEBELUMNYA
            ================================================== --}}

            @if($pendaftaran)


                @if($pendaftaran->status === 'selesai')

                    <section class="registration-previous accepted">

                        <div class="registration-previous-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="m5 12 4 4L19 6"/>
                            </svg>

                        </div>


                        <div>

                            <div class="registration-previous-title">
                                Kegiatan Magang Sebelumnya Selesai
                            </div>


                            <div class="registration-previous-description">

                                Kegiatan magang sebelumnya telah dinyatakan selesai.
                                Riwayat pendaftaran tetap tersimpan dan Anda dapat
                                mengajukan pendaftaran magang kembali.

                            </div>

                        </div>

                    </section>


                @elseif($pendaftaran->status === 'ditolak')

                    <section class="registration-previous rejected">

                        <div class="registration-previous-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                            >
                                <path d="m8 8 8 8"/>
                                <path d="m16 8-8 8"/>
                            </svg>

                        </div>


                        <div>

                            <div class="registration-previous-title">
                                Pendaftaran Sebelumnya Ditolak
                            </div>


                            <div class="registration-previous-description">

                                Pendaftaran sebelumnya telah ditolak.
                                Anda dapat mengajukan pendaftaran magang kembali.

                            </div>


                            @if($pendaftaran->catatan_admin)

                                <div class="registration-admin-note">

                                    <div class="registration-admin-note-label">
                                        Catatan Admin
                                    </div>


                                    <div class="registration-admin-note-text">
                                        {{ $pendaftaran->catatan_admin }}
                                    </div>

                                </div>

                            @endif

                        </div>

                    </section>

                @endif


            @endif





                {{-- =================================================
                     FORM
                ================================================== --}}

                <form
                    action="{{ route('mahasiswa.pendaftaran.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="registration-form-card"
                >

                    @csrf



                    {{-- =================================================
                         DATA PESERTA
                    ================================================== --}}

                    <section class="registration-section">


                        <div class="registration-section-heading">

                            <div class="registration-section-number">
                                01
                            </div>


                            <div>

                                <h2 class="registration-section-title">
                                    Data Peserta
                                </h2>


                                <p class="registration-section-description">

                                    Data terisi otomatis dari profil Anda.
                                    Jika ada yang salah, ubah melalui
                                    <a href="{{ route('mahasiswa.profile') }}" class="registration-profile-link">halaman Profil</a>.

                                </p>

                            </div>

                        </div>



                        <div class="registration-form-grid">


                            {{-- NAMA --}}

                            <div class="registration-field">

                                <label class="registration-field-label">
                                    Nama Lengkap
                                </label>


                                <input
                                    type="text"
                                    value="{{ $user->name }}"
                                    disabled
                                    class="registration-input"
                                >

                            </div>



                            {{-- EMAIL --}}

                            <div class="registration-field">

                                <label class="registration-field-label">
                                    Email
                                </label>


                                <input
                                    type="email"
                                    value="{{ $user->email }}"
                                    disabled
                                    class="registration-input"
                                >

                            </div>



                            {{-- MAHASISWA --}}

                            @if($user->isPesertaMahasiswa())


                                <div class="registration-field">

                                    <label
                                        for="nim"
                                        class="registration-field-label"
                                    >

                                        NIM

                                        <span class="registration-required">
                                            *
                                        </span>

                                    </label>


                                    <input
                                        type="text"
                                        id="nim"
                                        name="nim"
                                        value="{{ old('nim', $user->nim) }}"
                                        placeholder="Masukkan NIM"
                                        @if(filled($user->nim)) readonly title="Terisi otomatis dari profil. Ubah melalui halaman Profil." @endif
                                        required
                                        class="registration-input"
                                    >

                                </div>



                                <div class="registration-field">

                                    <label
                                        for="semester"
                                        class="registration-field-label"
                                    >

                                        Semester

                                        <span class="registration-required">
                                            *
                                        </span>

                                    </label>


                                    <input
                                        type="number"
                                        id="semester"
                                        name="semester"
                                        value="{{ old('semester', $user->semester) }}"
                                        min="1"
                                        max="20"
                                        placeholder="Contoh: 6"
                                        @if(filled($user->semester)) readonly title="Terisi otomatis dari profil. Ubah melalui halaman Profil." @endif
                                        required
                                        class="registration-input"
                                    >

                                </div>


                            @endif



                            {{-- SISWA SMK --}}

                            @if($user->isSiswaSMK())


                                <div class="registration-field">

                                    <label
                                        for="nisn"
                                        class="registration-field-label"
                                    >

                                        NISN

                                        <span class="registration-required">
                                            *
                                        </span>

                                    </label>


                                    <input
                                        type="text"
                                        id="nisn"
                                        name="nisn"
                                        value="{{ old('nisn', $user->nisn) }}"
                                        placeholder="Masukkan NISN"
                                        @if(filled($user->nisn)) readonly title="Terisi otomatis dari profil. Ubah melalui halaman Profil." @endif
                                        required
                                        class="registration-input"
                                    >

                                </div>



                                <div class="registration-field">

                                    <label
                                        for="kelas"
                                        class="registration-field-label"
                                    >

                                        Kelas

                                        <span class="registration-required">
                                            *
                                        </span>

                                    </label>


                                    <input
                                        type="text"
                                        id="kelas"
                                        name="kelas"
                                        value="{{ old('kelas', $user->kelas) }}"
                                        placeholder="Contoh: XI TKJ"
                                        @if(filled($user->kelas)) readonly title="Terisi otomatis dari profil. Ubah melalui halaman Profil." @endif
                                        required
                                        class="registration-input"
                                    >

                                </div>


                            @endif



                            {{-- NOMOR HP --}}

                            <div class="registration-field">

                                <label
                                    for="no_hp"
                                    class="registration-field-label"
                                >

                                    Nomor HP

                                    <span class="registration-required">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="text"
                                    id="no_hp"
                                    name="no_hp"
                                    value="{{ old('no_hp', $user->no_hp) }}"
                                    placeholder="08xxxxxxxxxx"
                                        @if(filled($user->no_hp)) readonly title="Terisi otomatis dari profil. Ubah melalui halaman Profil." @endif
                                    required
                                    class="registration-input"
                                >

                            </div>


                            {{-- TANGGAL MULAI MAGANG --}}

                            <div class="registration-field">

                                <label
                                    for="tanggal_mulai"
                                    class="registration-field-label"
                                >

                                    Tanggal Mulai Magang

                                    <span class="registration-required">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="date"
                                    id="tanggal_mulai"
                                    name="tanggal_mulai"
                                    value="{{ old('tanggal_mulai') }}"
                                    min="{{ now()->toDateString() }}"
                                    required
                                    class="registration-input"
                                >

                            </div>


                            {{-- TANGGAL SELESAI MAGANG --}}

                            <div class="registration-field">

                                <label
                                    for="tanggal_selesai"
                                    class="registration-field-label"
                                >

                                    Tanggal Selesai Magang

                                    <span class="registration-required">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="date"
                                    id="tanggal_selesai"
                                    name="tanggal_selesai"
                                    value="{{ old('tanggal_selesai') }}"
                                    min="{{ now()->addDay()->toDateString() }}"
                                    required
                                    class="registration-input"
                                >

                            </div>


                        </div>

                    </section>

                    {{-- =================================================
                         PENEMPATAN DIVISI (PERBAIKAN NO. 6)
                    ================================================== --}}

                    <section class="registration-section">
                        <div class="registration-section-heading">
                            <div class="registration-section-number">02</div>
                            <div>
                                <h2 class="registration-section-title">
                                    Penempatan Divisi
                                </h2>
                                <p class="registration-section-description">
                                    Anda tidak perlu memilih divisi. Penempatan ditentukan sesuai jurusan.
                                </p>
                            </div>
                        </div>

                        <div class="registration-selected">
                            <div class="registration-selected-label">
                                Jurusan Anda
                            </div>

                            <div class="registration-selected-name">
                                {{ $user->jurusan ?: 'Belum diisi di profil' }}
                            </div>

                            <div class="registration-selected-info">
                                <div class="registration-selected-info-title">
                                    @if($perkiraanDivisi)
                                        Perkiraan penempatan: {{ $perkiraanDivisi->name }}
                                    @else
                                        Penempatan ditentukan Sekretariat
                                    @endif
                                </div>
                                <div class="registration-selected-info-description">
                                    @if($perkiraanDivisi)
                                        Sistem akan menempatkan Anda di divisi yang sesuai dengan jurusan dan masih memiliki kuota.
                                        Penempatan akhir tetap dikonfirmasi admin saat verifikasi.
                                    @else
                                        Saat ini belum ada divisi yang sesuai jurusan Anda atau kuotanya sedang penuh.
                                        Pendaftaran tetap dapat dikirim, lalu Sekretariat akan menetapkan divisi penempatan Anda.
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if(!$user->jurusan)
                            <div class="registration-division-info" style="margin-top:18px;">
                                <div>
                                    <h3 class="registration-division-info-title">
                                        Lengkapi jurusan di profil
                                    </h3>
                                    <p class="registration-division-info-description">
                                        Jurusan dipakai untuk menempatkan Anda secara otomatis.
                                        <a href="{{ route('mahasiswa.profile') }}">Buka halaman profil</a>.
                                    </p>
                                </div>
                            </div>
                        @endif

                        <a href="{{ route('mahasiswa.divisi') }}"
                           class="registration-division-link">
                            Lihat detail divisi dan status kuota
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"/>
                                <path d="m13 6 6 6-6 6"/>
                            </svg>
                        </a>
                    </section>




                    {{-- =================================================
                         DOKUMEN
                    ================================================== --}}

                    <section class="registration-section">


                        <div class="registration-section-heading">

                            <div class="registration-section-number">
                                03
                            </div>


                            <div>

                                <h2 class="registration-section-title">
                                    Dokumen Pendaftaran
                                </h2>


                                <p class="registration-section-description">

                                    Upload surat pengantar resmi
                                    dari kampus atau sekolah.

                                </p>

                            </div>

                        </div>



                        <div class="registration-upload">

                            <div class="registration-upload-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >

                                    <path d="M12 16V4"/>

                                    <path d="m7 9 5-5 5 5"/>

                                    <path d="M5 20h14"/>

                                </svg>

                            </div>


                            <div class="registration-upload-title">
                                Upload Surat Pengantar
                            </div>


                            <div class="registration-upload-description">
                                Dokumen wajib diunggah dalam format PDF.
                            </div>


                            <input
                                type="file"
                                id="surat_pengantar"
                                name="surat_pengantar"
                                accept=".pdf,application/pdf"
                                required
                                class="registration-file-input"
                            >


                            <div class="registration-file-help">
                                Maksimal 5 MB
                            </div>

                        </div>


                    </section>



                    {{-- =================================================
                         PERINGATAN
                    ================================================== --}}

                    <section
                        class="registration-section"
                        style="
                            padding-top:18px;
                            padding-bottom:18px;
                        "
                    >

                        <div class="registration-warning">

                            <div class="registration-warning-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                >

                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="9"
                                    />

                                    <path d="M12 8v5"/>

                                    <path d="M12 16h.01"/>

                                </svg>

                            </div>


                            <div>

                                <div class="registration-warning-title">
                                    Perhatikan sebelum mengirim
                                </div>


                                <div class="registration-warning-text">

                                    Pastikan seluruh data yang Anda masukkan
                                    sudah benar. Setelah dikirim, pendaftaran
                                    akan masuk ke proses verifikasi admin.

                                    Anda dapat melakukan pendaftaran kembali
                                    setelah pendaftaran sebelumnya berstatus
                                    <strong>Selesai</strong> atau
                                    <strong>Ditolak</strong>.

                                </div>

                            </div>

                        </div>

                    </section>



                    {{-- =================================================
                         ACTION
                    ================================================== --}}

                    <div class="registration-actions">


                        <a
                            href="{{ route('mahasiswa.dashboard') }}"
                            class="registration-cancel-button"
                        >
                            Kembali ke Dashboard
                        </a>


                        <button
                            type="submit"
                            class="registration-submit-button"
                        >

                            Kirim Pendaftaran

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                            >
                                <path d="M5 12h14"/>
                                <path d="m13 6 6 6-6 6"/>
                            </svg>

                        </button>


                    </div>


                </form>


        @endif


    </div>

</div>
{{-- =========================================================
     CATATAN PENDAFTARAN
========================================================= --}}

{{--
    Peserta tidak memilih divisi (perbaikan no. 6).
    Sistem menempatkan sesuai jurusan; bila tidak ada / kuota penuh,
    Sekretariat yang menetapkan.
--}}

<script>
/* =========================================================
   INTERACTIVE 3D CURSOR EFFECT
   UI ONLY — tidak mengubah backend / route / alur
========================================================= */

(function () {

    const selectors = [

        '.registration-header',
        '.registration-form-card',
        '.registration-active-card',
        '.registration-previous',
        '.registration-empty',
        '.registration-warning',
        '.registration-division-info',
        '.registration-selected-info',
        '.registration-upload'

    ];

    const cards = document.querySelectorAll(
        selectors.join(',')
    );

    if (
        !cards.length ||
        window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches
    ) {
        return;
    }

    cards.forEach(function (card) {

        card.classList.add(
            'registration-interactive'
        );

        card.addEventListener(
            'pointerenter',
            function () {

                card.classList.add(
                    'is-hovered'
                );

            }
        );

        card.addEventListener(
            'pointermove',
            function (event) {

                const rect =
                    card.getBoundingClientRect();

                const x =
                    event.clientX - rect.left;

                const y =
                    event.clientY - rect.top;

                const px =
                    x / rect.width;

                const py =
                    y / rect.height;

                const rotateY =
                    (px - .5) * 7;

                const rotateX =
                    (.5 - py) * 6;

                card.style.setProperty(
                    '--mx',
                    `${px * 100}%`
                );

                card.style.setProperty(
                    '--my',
                    `${py * 100}%`
                );

                card.style.setProperty(
                    '--rx',
                    `${rotateX.toFixed(2)}deg`
                );

                card.style.setProperty(
                    '--ry',
                    `${rotateY.toFixed(2)}deg`
                );

            }
        );

        card.addEventListener(
            'pointerleave',
            function () {

                card.classList.remove(
                    'is-hovered'
                );

                card.style.setProperty(
                    '--mx',
                    '50%'
                );

                card.style.setProperty(
                    '--my',
                    '50%'
                );

                card.style.setProperty(
                    '--rx',
                    '0deg'
                );

                card.style.setProperty(
                    '--ry',
                    '0deg'
                );

            }
        );

    });

})();
</script>

@endsection