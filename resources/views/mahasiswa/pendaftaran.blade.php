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
        radial-gradient(circle at 100% 0%, rgba(99,102,241,.055), transparent 25%),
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
    color:#94a3b8;
    font-size:13px;
    font-weight:600;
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
    font-weight:700;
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
        radial-gradient(circle at 72% 120%,rgba(99,102,241,.10),transparent 28%),
        linear-gradient(125deg,#edf5ff 0%,#ffffff 58%,#f7f9ff 100%);
    box-shadow:0 18px 45px rgba(15,23,42,.055);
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
    background:rgba(99,102,241,.05);
}

.registration-eyebrow {
    display:inline-flex;
    align-items:center;
    gap:9px;
    margin-bottom:13px;
    color:#2563eb;
    font-size:12px;
    font-weight:900;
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
    font-weight:900;
    letter-spacing:-.045em;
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
    color:#94a3b8;
    font-size:10px;
    font-weight:900;
    box-shadow:0 5px 15px rgba(15,23,42,.035);
    transition:transform .25s ease,box-shadow .25s ease,background .25s ease;
}

.registration-step.active .registration-step-number {
    border-color:#bfdbfe;
    background:linear-gradient(135deg,#2563eb,#4f46e5);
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
    font-weight:900;
}

.registration-step-description {
    margin-top:3px;
    color:#94a3b8;
    font-size:10px;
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
    background:linear-gradient(135deg,#edf5ff,#eef2ff);
    color:#2563eb;
    font-size:11px;
    font-weight:900;
    box-shadow:0 7px 18px rgba(37,99,235,.08);
}

.registration-section-title {
    margin:0;
    color:#172033;
    font-size:18px;
    line-height:1.35;
    font-weight:900;
    letter-spacing:-.02em;
}

.registration-section-description {
    margin:5px 0 0;
    color:#94a3b8;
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
    font-weight:800;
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
    font-family:inherit;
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
    font-size:10px;
    font-weight:900;
    letter-spacing:.06em;
    text-transform:uppercase;
}

.registration-selected-name {
    margin-top:5px;
    color:#172033;
    font-size:17px;
    font-weight:900;
}

.registration-selected-category,
.registration-division-badge {
    display:inline-flex;
    margin-top:7px;
    padding:5px 9px;
    border-radius:7px;
    background:#eff6ff;
    color:#2563eb;
    font-size:10px;
    font-weight:800;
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
    font-weight:900;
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
    font-size:10px;
    font-weight:800;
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
    color:#94a3b8;
    font-size:9px;
    font-weight:900;
    text-transform:uppercase;
    letter-spacing:.05em;
}

.registration-detail-list {
    margin:6px 0 0;
    padding-left:15px;
    color:#64748b;
    font-size:10px;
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
    transform:translateY(-3px);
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
    background:linear-gradient(135deg,#edf5ff,#eef2ff);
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
    font-weight:900;
}

.registration-upload-description,
.registration-file-help {
    margin-top:4px;
    color:#94a3b8;
    font-size:10px;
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
    font-size:10px;
    font-weight:800;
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
    font-weight:900;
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
    font-weight:900;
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
    background:linear-gradient(135deg,#2563eb,#4f46e5);
    color:#fff;
    box-shadow:0 10px 23px rgba(37,99,235,.17);
}

.registration-submit-button:hover,
.registration-empty-button:hover {
    transform:translateY(-3px);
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
    background:linear-gradient(135deg,#edf5ff,#eef2ff);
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
    font-weight:900;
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
    font-size:9px;
    font-weight:900;
    letter-spacing:.06em;
    text-transform:uppercase;
}

.registration-admin-note-text {
    margin-top:5px;
    color:#64748b;
    font-size:10px;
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
    font-weight:800;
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
    background:linear-gradient(135deg,#edf5ff,#eef2ff);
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
    font-weight:900;
    letter-spacing:-.025em;
}

.registration-empty-description {
    max-width:500px;
    margin:9px auto 0;
    color:#94a3b8;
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
    transform:translateY(-4px) rotateX(.6deg);
    border-color:rgba(96,165,250,.62);
    box-shadow:
        0 28px 65px rgba(37,99,235,.12),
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
    transform:translateY(-7px) rotateX(1deg);
    border-color:rgba(147,197,253,.72);
    box-shadow:
        0 25px 55px rgba(15,23,42,.105),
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
    transform:translateY(-4px) translateZ(5px);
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
    transform:translateY(-3px);
    border-color:rgba(96,165,250,.58);
    box-shadow:
        0 18px 40px rgba(37,99,235,.08),
        0 0 28px rgba(96,165,250,.08);
}

.registration-warning:hover {
    transform:translateY(-3px);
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
        transform:translateY(-4px);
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
            translateY(-5px);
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
                            Pilih Divisi
                        </div>

                        <div class="registration-step-description">
                            Posisi magang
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

                    <div style="font-weight:900; margin-bottom:2px;">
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

                    <div style="font-weight:900; margin-bottom:3px;">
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


            <section class="registration-active-card">

                <div class="registration-active-layout">


                    <div class="registration-active-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >

                            <circle cx="12" cy="12" r="8"/>

                            <path d="M12 8v4l2.5 2"/>

                        </svg>

                    </div>


                    <div style="flex:1;min-width:0;">

                        <h2 class="registration-active-title">

                            @if($pendaftaranAktif->status === 'diterima')

                                Sedang Menjalani Kegiatan Magang

                            @else

                                Pendaftaran Sedang Diverifikasi

                            @endif

                        </h2>


                        <p class="registration-active-description">

                            @if($pendaftaranAktif->status === 'diterima')

                                Pendaftaran Anda telah diterima dan saat ini
                                Anda sedang menjalani kegiatan magang. Anda belum
                                dapat membuat pendaftaran magang baru sampai
                                kegiatan magang dinyatakan selesai oleh admin.

                            @else

                                Anda masih memiliki pendaftaran aktif.
                                Admin sedang melakukan proses verifikasi.
                                Anda belum dapat membuat pendaftaran baru
                                sampai keputusan diberikan.

                            @endif

                        </p>



                        @if($pendaftaranAktif->division)

                            <div class="registration-selected">

                                <div class="registration-selected-label">
                                    Divisi yang Dipilih
                                </div>


                                <div class="registration-selected-name">

                                    {{ $pendaftaranAktif->division->name }}

                                </div>


                                @if($pendaftaranAktif->division->category)

                                    <div class="registration-selected-category">

                                        {{ $pendaftaranAktif->division->category }}

                                    </div>

                                @endif

                            </div>

                        @endif


                        <a
                            href="{{ route('mahasiswa.status') }}"
                            class="registration-status-link"
                        >

                            Lihat Status Pendaftaran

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

                        </a>


                    </div>

                </div>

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
                 BELUM ADA DIVISI
            ================================================== --}}

            @if(!$kesekDivision)


                <section class="registration-empty">

                    <div class="registration-empty-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >

                            <circle cx="12" cy="12" r="9"/>

                            <path d="M12 11v5"/>

                            <path d="M12 8h.01"/>

                        </svg>

                    </div>


                    <h2 class="registration-empty-title">
                        Bagian Kesekretariatan Belum Tersedia
                    </h2>


                    <p class="registration-empty-description">

                        Saat ini belum ada divisi magang yang tersedia.
                        Silakan kembali lagi nanti untuk melihat
                        informasi divisi yang tersedia.

                    </p>


                    <a
                        href="{{ route('mahasiswa.divisi') }}"
                        class="registration-empty-button"
                    >

                        Lihat Informasi Divisi

                    </a>

                </section>


            @else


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

                                    Pastikan identitas yang digunakan
                                    sesuai dengan data resmi Anda.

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
                                    required
                                    class="registration-input"
                                >

                            </div>


                        </div>

                    </section>

                    {{-- =================================================
                         PENDAFTARAN MELALUI BAGIAN KESEKRETARIATAN
                    ================================================== --}}

                    <section class="registration-section">
                        <div class="registration-section-heading">
                            <div class="registration-section-number">02</div>
                            <div>
                                <h2 class="registration-section-title">
                                    Pendaftaran melalui Bagian Kesekretariatan
                                </h2>
                                <p class="registration-section-description">
                                    Seluruh peserta magang melakukan pendaftaran melalui Bagian Kesekretariatan.
                                </p>
                            </div>
                        </div>

                        {{-- division_id tetap dikirim agar backend dan database tetap berjalan --}}
                        <input type="hidden" id="division_id" name="division_id"
                               value="{{ $kesekDivision->id }}">

                        <div class="registration-selected">
                            <div class="registration-selected-label">
                                Bagian Pendaftaran
                            </div>

                            <div class="registration-selected-name">
                                {{ $kesekDivision->name }}
                            </div>

                            @if($kesekDivision->category)
                                <div class="registration-selected-category">
                                    {{ $kesekDivision->category }}
                                </div>
                            @endif

                            <div class="registration-selected-info">
                                <div class="registration-selected-info-title">
                                    Penempatan Peserta Magang
                                </div>
                                <div class="registration-selected-info-description">
                                    Peserta tidak perlu memilih divisi atau bidang magang saat melakukan pendaftaran. Penempatan akan dilakukan setelah proses administrasi dan verifikasi selesai.
                                </div>
                            </div>
                        </div>

                        <div class="registration-division-info" style="margin-top:18px;">
                            <div>
                                <h3 class="registration-division-info-title">
                                    Informasi Penempatan Peserta Magang
                                </h3>
                                <p class="registration-division-info-category">
                                    Ketentuan Penempatan
                                </p>
                                <p class="registration-division-info-description">
                                    Divisi atau bidang tempat pelaksanaan magang akan ditentukan oleh Bagian Kesekretariatan berdasarkan kebutuhan, ketersediaan, serta pertimbangan yang berlaku di Diskominfo Kabupaten Grobogan.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('mahasiswa.divisi') }}"
                           class="registration-division-link">
                            Lihat informasi seluruh divisi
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
                                Dokumen wajib diunggah dalam format PDF, ZIP, atau RAR.
                            </div>


                            <input
                                type="file"
                                id="surat_pengantar"
                                name="surat_pengantar"
                                accept=".pdf,.zip,.rar"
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
                                    <strong>Diterima</strong> atau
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


        @endif


    </div>

</div>
{{-- =========================================================
     CATATAN PENDAFTARAN
========================================================= --}}

{{-- 
    Peserta tidak memilih divisi secara manual.
    division_id Bagian Kesekretariatan dikirim melalui hidden input.
    Penempatan divisi peserta ditentukan oleh pihak Kesekretariatan.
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