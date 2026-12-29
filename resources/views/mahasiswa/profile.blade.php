@extends('layouts.mahasiswa')

@section('title', 'Profil')

@section('page-title', 'Profil Saya')

@section('content')


<style>
/* =========================================================
   PREMIUM STUDENT PROFILE
   3D + GLOWING + GLASSMORPHISM
   UI/UX ONLY — BACKEND & FLOW TETAP
========================================================= */

.profile-page {
    --blue: #2563eb;
    --indigo: #0F3D7A;
    --cyan: #38bdf8;
    --text: #172033;
    --muted: #64748b;
    --soft: #94a3b8;
    --line: rgba(148,163,184,.20);

    position: relative;
    min-height: calc(100vh - 76px);
    padding: 34px 36px 60px;
    overflow: hidden;
    isolation: isolate;

    background:
        radial-gradient(circle at 0% 0%, rgba(37,99,235,.10), transparent 27%),
        radial-gradient(circle at 100% 0%, rgba(15, 61, 122,.085), transparent 25%),
        radial-gradient(circle at 50% 100%, rgba(56,189,248,.055), transparent 30%),
        linear-gradient(180deg, #f8faff 0%, #f3f6fb 100%);
}

.profile-page::before,
.profile-page::after {
    content: "";
    position: absolute;
    z-index: -1;
    border-radius: 50%;
    pointer-events: none;
}

.profile-page::before {
    width: 460px;
    height: 460px;
    top: -170px;
    right: -210px;
    background: radial-gradient(circle, rgba(37,99,235,.11), transparent 68%);
    animation: none;
}

.profile-page::after {
    width: 380px;
    height: 380px;
    left: -220px;
    bottom: 40px;
    background: radial-gradient(circle, rgba(15, 61, 122,.075), transparent 68%);
    animation: none;
}

.profile-container {
    position: relative;
    width: 100%;
    max-width: 1180px;
    margin: 0 auto;
}


/* =========================================================
   BREADCRUMB + HERO — MENYESUAIKAN KOMPOSISI HALAMAN UTAMA
========================================================= */

.profile-breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 22px;
    padding: 0 1px;
    color: #64748b;
    font-size: 13px;
    font-weight: 700;
}

.profile-breadcrumb-link {
    color: #64748b;
    text-decoration: none;
    transition: color .2s ease;
}

.profile-breadcrumb-link:hover {
    color: var(--blue);
}

.profile-breadcrumb-separator {
    width: 7px;
    height: 7px;
    border-top: 1.5px solid #cbd5e1;
    border-right: 1.5px solid #cbd5e1;
    transform: rotate(45deg);
}

.profile-breadcrumb-current {
    color: var(--blue);
    font-weight: 700;
}

.profile-hero {
    position: relative;
    overflow: hidden;
    margin-bottom: 22px;
    padding: 48px 50px 50px;
    border: 1px solid rgba(147,197,253,.82);
    border-radius: 38px;
    background:
        radial-gradient(
            circle at 96% 8%,
            rgba(96,165,250,.18),
            transparent 30%
        ),
        radial-gradient(
            circle at 5% 105%,
            rgba(129,140,248,.09),
            transparent 27%
        ),
        linear-gradient(
            135deg,
            rgba(255,255,255,.98) 0%,
            rgba(255,255,255,.91) 48%,
            rgba(239,246,255,.78) 100%
        );
    box-shadow:
        0 22px 24px rgba(37,99,235,.075),
        0 7px 18px rgba(15,23,42,.035),
        inset 0 1px 0 rgba(255,255,255,1);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    transform-style: preserve-3d;
    will-change: transform;
    transition:
        transform .28s cubic-bezier(.2,.75,.25,1),
        box-shadow .28s ease,
        border-color .28s ease;
    animation: profileHeroIn .58s cubic-bezier(.2,.7,.2,1) both;
}

.profile-hero::before {
    content: "";
    position: absolute;
    z-index: 0;
    inset: -2px;
    border-radius: inherit;
    pointer-events: none;
    background:
        radial-gradient(
            330px circle at var(--hero-mouse-x, 50%) var(--hero-mouse-y, 50%),
            rgba(96,165,250,.18),
            transparent 64%
        );
    opacity: 0;
    transition: opacity .25s ease;
}

.profile-hero::after {
    content: "";
    position: absolute;
    z-index: 0;
    width: 330px;
    height: 330px;
    right: -125px;
    bottom: -205px;
    border-radius: 50%;
    background:
        radial-gradient(
            circle,
            rgba(96,165,250,.13),
            transparent 68%
        );
    pointer-events: none;
    animation: none;
    display: none;
}

.profile-hero:hover {
    border-color: rgba(96,165,250,.78);
    box-shadow:
        0 30px 24px rgba(37,99,235,.105),
        0 10px 26px rgba(15,23,42,.045),
        0 0 34px rgba(37,99,235,.055),
        inset 0 1px 0 rgba(255,255,255,1);
}

.profile-hero:hover::before {
    opacity: 1;
}

.profile-hero-content {
    position: relative;
    z-index: 2;
    max-width: 900px;
    transform: translateZ(20px);
}

.profile-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 11px;
    color: var(--blue);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .11em;
    text-transform: uppercase;
}

.profile-eyebrow-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--blue);
    box-shadow:
        0 0 0 5px rgba(37,99,235,.08),
        0 0 18px rgba(37,99,235,.38);
    animation: none;
}

.profile-title {
    margin: 0;
    color: #172033;
    font-size: clamp(34px, 4vw, 52px);
    line-height: 1.06;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.profile-description {
    max-width: 820px;
    margin: 13px 0 0;
    color: #64748b;
    font-size: 15px;
    line-height: 1.8;
}

.profile-hero-decoration {
    position: absolute;
    z-index: 1;
    right: 48px;
    bottom: -78px;
    width: 210px;
    height: 210px;
    border-radius: 50%;
    border: 1px solid rgba(96,165,250,.14);
    box-shadow:
        0 0 0 25px rgba(96,165,250,.035),
        0 0 0 50px rgba(96,165,250,.022);
    pointer-events: none;
    animation: none;
}

.profile-hero-decoration::before,
.profile-hero-decoration::after {
    content: "";
    position: absolute;
    border-radius: 50%;
}

.profile-hero-decoration::before {
    width: 9px;
    height: 9px;
    top: 22px;
    left: 24px;
    background: #60a5fa;
    box-shadow:
        0 0 0 6px rgba(96,165,250,.08),
        0 0 18px rgba(96,165,250,.35);
}

.profile-hero-decoration::after {
    width: 7px;
    height: 7px;
    right: 30px;
    top: 70px;
    background: #818cf8;
    box-shadow: 0 0 16px rgba(129,140,248,.32);
}

.profile-header {
    margin-bottom: 23px;
}

.profile-header .profile-eyebrow,
.profile-header .profile-title,
.profile-header .profile-description {
    /* Elemen header dipindahkan secara visual ke hero. */
}

/* =========================================================
   HEADER
========================================================= */

.profile-header {
    margin-bottom: 23px;
    animation: profileFadeUp .5s cubic-bezier(.2,.7,.2,1) both;
}

.profile-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 9px;
    color: var(--blue);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
}

.profile-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--blue);
    box-shadow:
        0 0 0 5px rgba(37,99,235,.08),
        0 0 18px rgba(37,99,235,.35);
    animation: none;
}

.profile-title {
    margin: 0;
    color: var(--text);
    font-size: 36px;
    line-height: 1.12;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.profile-description {
    max-width: 720px;
    margin: 9px 0 0;
    color: #64748b;
    font-size: 14px;
    line-height: 1.75;
}

/* =========================================================
   ALERT
========================================================= */

.profile-alert {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 18px;
    padding: 15px 17px;
    overflow: hidden;

    border-radius: 15px;

    box-shadow:
        0 11px 27px rgba(15,23,42,.045),
        inset 0 1px 0 rgba(255,255,255,.9);

    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);

    animation: profileFadeUp .45s ease both;
}

.profile-alert::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    top: -125px;
    right: -85px;
    border-radius: 50%;
    pointer-events: none;
    display: none;
}

.profile-alert-success {
    border: 1px solid rgba(110,231,183,.55);
    background:
        linear-gradient(
            135deg,
            rgba(240,253,244,.94),
            rgba(255,255,255,.72)
        );
    color: #166534;
}

.profile-alert-success::after {
    background: rgba(16,185,129,.08);
}

.profile-alert-error {
    border: 1px solid rgba(252,165,165,.58);
    background:
        linear-gradient(
            135deg,
            rgba(254,242,242,.94),
            rgba(255,255,255,.72)
        );
    color: #991b1b;
}

.profile-alert-error::after {
    background: rgba(239,68,68,.07);
}

.profile-alert-icon {
    position: relative;
    z-index: 1;
    width: 31px;
    height: 31px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 10px;
    background: rgba(255,255,255,.88);
    box-shadow:
        0 7px 15px rgba(15,23,42,.045),
        inset 0 1px 0 rgba(255,255,255,.96);
}

.profile-alert-icon svg {
    width: 16px;
    height: 16px;
}

.profile-alert-title {
    margin-bottom: 3px;
    font-weight: 700;
}

.profile-alert ul {
    margin: 5px 0 0 17px;
    padding: 0;
}

/* =========================================================
   MAIN GRID
========================================================= */

.profile-grid {
    display: grid;
    grid-template-columns: minmax(270px,.72fr) minmax(0,1.55fr);
    gap: 20px;
    align-items: start;
}

/* =========================================================
   SUMMARY CARD — 3D
========================================================= */

.profile-summary {
    position: sticky;
    top: 88px;
    overflow: hidden;

    border: 1px solid rgba(226,232,240,.76);
    border-radius: 21px;

    background:
        linear-gradient(
            135deg,
            rgba(255,255,255,.92),
            rgba(255,255,255,.70)
        );

    box-shadow:
        0 17px 39px rgba(15,23,42,.065),
        inset 0 1px 0 rgba(255,255,255,.96);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    transform-style: preserve-3d;

    transition:
        transform .28s cubic-bezier(.2,.75,.25,1),
        box-shadow .28s ease,
        border-color .28s ease;
}

.profile-summary:hover {
    transform:
        perspective(1100px)
        translateY(-2px)
        rotateX(1deg)
        rotateY(-.8deg);

    border-color: rgba(147,197,253,.52);

    box-shadow:
        0 25px 24px rgba(15,23,42,.095),
        0 0 27px rgba(37,99,235,.045),
        inset 0 1px 0 rgba(255,255,255,1);
}

.profile-summary-top {
    position: relative;
    overflow: hidden;
    padding: 29px 22px 24px;

    background:
        radial-gradient(circle at 85% 14%, rgba(96,165,250,.18), transparent 25%),
        radial-gradient(circle at 15% 100%, rgba(129,140,248,.11), transparent 28%),
        linear-gradient(145deg,#0f172a,#172554 54%,#2563eb);

    color: #fff;
}

.profile-summary-top::before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    top: -145px;
    right: -75px;
    border-radius: 50%;
    background: radial-gradient(
        circle,
        rgba(96,165,250,.17),
        transparent 68%
    );
    animation: none;
    display: none;
}

.profile-summary-top::after {
    content: "";
    position: absolute;
    width: 130px;
    height: 130px;
    left: -50px;
    bottom: -75px;
    border-radius: 50%;
    background: radial-gradient(
        circle,
        rgba(129,140,248,.13),
        transparent 68%
    );
    display: none;
}

.profile-summary-content {
    position: relative;
    z-index: 2;
    text-align: center;
    transform-style: preserve-3d;
}

/* =========================================================
   AVATAR
========================================================= */

.profile-avatar {
    position: relative;
    width: 96px;
    height: 96px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin: 0 auto;

    border: 4px solid rgba(255,255,255,.84);
    border-radius: 50%;

    background:
        linear-gradient(
            135deg,
            #dbeafe,
            #DBEAFE
        );

    box-shadow:
        0 17px 32px rgba(15,23,42,.25),
        0 0 24px rgba(96,165,250,.13),
        inset 0 1px 0 rgba(255,255,255,.95);

    transform: translateZ(25px);
    transition:
        transform .3s ease,
        box-shadow .3s ease;
}

.profile-avatar::after {
    content: "";
    position: absolute;
    inset: -15%;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.28);
    box-shadow:
        0 0 25px rgba(96,165,250,.14);
    pointer-events: none;
}

.profile-summary:hover .profile-avatar {
    transform: translateZ(38px) translateY(-2px) scale(1.035);
    box-shadow:
        0 22px 39px rgba(15,23,42,.29),
        0 0 32px rgba(96,165,250,.18),
        inset 0 1px 0 rgba(255,255,255,1);
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-avatar-initial {
    color: #2563eb;
    font-size: 31px;
    font-weight: 700;
}

/* =========================================================
   SUMMARY TEXT
========================================================= */

.profile-name {
    margin-top: 14px;
    color: #fff;
    font-size: 17px;
    line-height: 1.35;
    font-weight: 700;
    word-break: break-word;
    text-shadow: 0 2px 12px rgba(15,23,42,.18);
    transform: translateZ(15px);
}

.profile-type {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 8px;
    padding: 6px 10px;

    border: 1px solid rgba(255,255,255,.17);
    border-radius: 999px;

    background:
        linear-gradient(
            135deg,
            rgba(255,255,255,.12),
            rgba(255,255,255,.06)
        );

    color: #dbeafe;
    font-size: 12px;
    font-weight: 700;

    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.16),
        0 6px 14px rgba(15,23,42,.09);

    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);

    transform: translateZ(12px);
}

.profile-type-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #60a5fa;
    box-shadow: 0 0 10px rgba(96,165,250,.8);
}

.profile-email {
    margin-top: 9px;
    color: #cbd5e1;
    font-size: 11px;
    line-height: 1.5;
    word-break: break-all;
    transform: translateZ(9px);
}

/* =========================================================
   SUMMARY BODY
========================================================= */

.profile-summary-body {
    padding: 21px;
    background: rgba(255,255,255,.72);
}

.profile-summary-label {
    color: #64748B;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .09em;
    text-transform: uppercase;
}

.profile-detail-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 11px;
}

.profile-detail {
    position: relative;
    padding: 13px;

    border: 1px solid rgba(226,232,240,.80);
    border-radius: 12px;

    background:
        linear-gradient(
            135deg,
            rgba(250,251,252,.94),
            rgba(255,255,255,.70)
        );

    box-shadow:
        0 5px 12px rgba(15,23,42,.025),
        inset 0 1px 0 rgba(255,255,255,.9);

    transform-style: preserve-3d;

    transition:
        border-color .22s ease,
        transform .22s ease,
        background .22s ease,
        box-shadow .22s ease;
}

.profile-detail:hover {
    border-color: rgba(147,197,253,.70);
    background: #f8fbff;
    transform: translateY(-2px) translateZ(7px);
    box-shadow:
        0 11px 20px rgba(37,99,235,.055),
        inset 0 1px 0 rgba(255,255,255,1);
}

.profile-detail-label {
    color: #64748B;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}

.profile-detail-value {
    margin-top: 5px;
    color: #344054;
    font-size: 12px;
    line-height: 1.5;
    font-weight: 700;
    word-break: break-word;
}

/* =========================================================
   FORM CARD — 3D GLASS
========================================================= */

.profile-form-card {
    position: relative;
    overflow: hidden;

    border: 1px solid rgba(226,232,240,.78);
    border-radius: 21px;

    background:
        linear-gradient(
            135deg,
            rgba(255,255,255,.93),
            rgba(255,255,255,.70)
        );

    box-shadow:
        0 17px 24px rgba(15,23,42,.065),
        0 4px 10px rgba(15,23,42,.025),
        inset 0 1px 0 rgba(255,255,255,.96);

    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);

    transform-style: preserve-3d;

    animation: profileFadeUp .55s cubic-bezier(.2,.7,.2,1) .06s both;
}

.profile-form-card::before {
    content: "";
    position: absolute;
    z-index: 3;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;

    background:
        linear-gradient(
            90deg,
            #2563eb,
            #0F3D7A,
            #38bdf8
        );

    box-shadow:
        0 0 18px rgba(37,99,235,.22);
}

.profile-form-card::after {
    content: "";
    position: absolute;
    z-index: 0;
    width: 250px;
    height: 250px;
    top: -170px;
    right: -110px;
    border-radius: 50%;
    background: radial-gradient(
        circle,
        rgba(96,165,250,.08),
        transparent 68%
    );
    pointer-events: none;
    display: none;
}

/* =========================================================
   FORM HEADER
========================================================= */

.profile-form-header {
    position: relative;
    z-index: 1;
    padding: 23px 25px;

    border-bottom: 1px solid rgba(237,241,245,.86);

    background:
        linear-gradient(
            180deg,
            rgba(255,255,255,.88),
            rgba(250,252,255,.70)
        );

    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.95);
}

.profile-form-header-main {
    display: flex;
    align-items: center;
    gap: 12px;
}

.profile-form-header-icon {
    width: 41px;
    height: 41px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;

    border: 1px solid rgba(147,197,253,.32);
    border-radius: 12px;

    background:
        linear-gradient(
            145deg,
            #edf4ff,
            #dbeafe
        );

    color: var(--blue);

    box-shadow:
        0 9px 18px rgba(37,99,235,.075),
        inset 0 1px 0 rgba(255,255,255,.95);

    transform: translateZ(13px);
    transition: transform .25s ease, box-shadow .25s ease;
}

.profile-form-card:hover .profile-form-header-icon {
    transform: translateZ(22px) translateY(-2px);
    box-shadow:
        0 13px 24px rgba(37,99,235,.11),
        0 0 20px rgba(37,99,235,.045);
}

.profile-form-header-icon svg {
    width: 18px;
    height: 18px;
}

.profile-form-title {
    margin: 0;
    color: var(--text);
    font-size: 15px;
    font-weight: 700;
}

.profile-form-description {
    margin-top: 4px;
    color: #64748B;
    font-size: 11px;
    line-height: 1.65;
}

/* =========================================================
   FORM
========================================================= */

.profile-form {
    position: relative;
    z-index: 1;
    padding: 25px;
}

.profile-section {
    padding-bottom: 26px;
    margin-bottom: 26px;
    border-bottom: 1px solid rgba(241,245,249,.88);
}

.profile-section:last-of-type {
    padding-bottom: 0;
    margin-bottom: 0;
    border-bottom: 0;
}

.profile-section-heading {
    display: flex;
    align-items: flex-start;
    gap: 11px;
}

.profile-section-number {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;

    border: 1px solid rgba(147,197,253,.30);
    border-radius: 10px;

    background:
        linear-gradient(
            145deg,
            #edf4ff,
            #dbeafe
        );

    color: var(--blue);
    font-size: 12px;
    font-weight: 700;

    box-shadow:
        0 7px 14px rgba(37,99,235,.065),
        inset 0 1px 0 rgba(255,255,255,.95);

    transform: translateZ(12px);
}

.profile-section-title {
    margin-top: 3px;
    color: var(--text);
    font-size: 16px;
    font-weight: 700;
}

.profile-section-description {
    margin: 5px 0 0 43px;
    color: #64748B;
    font-size: 12px;
    line-height: 1.7;
}

.profile-form-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 16px;
    margin-top: 18px;
}

.profile-field {
    min-width: 0;
}

.profile-field.full {
    grid-column: 1 / -1;
}

.profile-label {
    display: block;
    margin-bottom: 7px;
    color: #344054;
    font-size: 11px;
    font-weight: 700;
}

.profile-control {
    width: 100%;
    min-height: 45px;
    padding: 0 13px;

    border: 1px solid #dbe2ea;
    border-radius: 11px;
    outline: none;

    background: rgba(255,255,255,.90);
    color: #344054;
    font-size: 12px;

    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.90),
        0 2px 6px rgba(15,23,42,.018);

    transition:
        border-color .2s ease,
        box-shadow .2s ease,
        background .2s ease,
        transform .2s ease;
}

.profile-control:hover {
    border-color: #bfdbfe;
    background: #fff;
}

.profile-control:focus {
    border-color: #60a5fa;
    background: #fff;
    box-shadow:
        0 0 0 4px rgba(59,130,246,.10),
        0 8px 18px rgba(37,99,235,.045);
    transform: translateY(-1px);
}

.profile-control::placeholder {
    color: #b8c2cf;
}

.profile-control[readonly] {
    background:
        linear-gradient(
            135deg,
            #f8fafc,
            #f1f5f9
        );
    color: #64748b;
}

select.profile-control {
    cursor: pointer;
}

.profile-error {
    margin-top: 5px;
    color: #dc2626;
    font-size: 12px;
    line-height: 1.5;
}

/* =========================================================
   PHOTO UPLOAD
========================================================= */

.profile-photo-upload {
    position: relative;
    margin-top: 17px;
    padding: 19px;
    overflow: hidden;

    border: 1px dashed rgba(96,165,250,.70);
    border-radius: 15px;

    background:
        linear-gradient(
            135deg,
            rgba(248,251,255,.95),
            rgba(255,255,255,.72)
        );

    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.95),
        0 9px 21px rgba(37,99,235,.035);

    transition:
        transform .25s ease,
        border-color .25s ease,
        box-shadow .25s ease,
        background .25s ease;
}

.profile-photo-upload::after {
    content: "";
    position: absolute;
    top: -120%;
    left: -45%;
    width: 23%;
    height: 340%;
    transform: rotate(25deg);
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,.72),
        transparent
    );
    opacity: 0;
    pointer-events: none;
}

.profile-photo-upload:hover {
    transform: translateY(-2px) translateZ(8px);
    border-color: #60a5fa;

    background:
        linear-gradient(
            135deg,
            rgba(239,246,255,.94),
            rgba(255,255,255,.80)
        );

    box-shadow:
        0 16px 29px rgba(37,99,235,.075),
        0 0 22px rgba(37,99,235,.035),
        inset 0 1px 0 rgba(255,255,255,1);
}

.profile-photo-upload:hover::after {
    opacity: 1;
    animation: profileUploadShine .75s ease forwards;
}

.profile-photo-current {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
}

.profile-photo-thumb {
    position: relative;
    width: 56px;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;

    border: 2px solid rgba(255,255,255,.9);
    border-radius: 13px;

    background:
        linear-gradient(
            135deg,
            #dbeafe,
            #DBEAFE
        );

    color: var(--blue);
    font-size: 17px;
    font-weight: 700;

    box-shadow:
        0 10px 20px rgba(37,99,235,.09),
        0 0 17px rgba(37,99,235,.045),
        inset 0 1px 0 rgba(255,255,255,.96);

    transform: translateZ(15px);
    transition: transform .25s ease, box-shadow .25s ease;
}

.profile-photo-upload:hover .profile-photo-thumb {
    transform: translateZ(24px) translateY(-2px);
    box-shadow:
        0 14px 25px rgba(37,99,235,.13),
        0 0 21px rgba(37,99,235,.065),
        inset 0 1px 0 rgba(255,255,255,1);
}

.profile-photo-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-photo-current-title {
    color: #334155;
    font-size: 11px;
    font-weight: 700;
}

.profile-photo-current-description {
    margin-top: 4px;
    color: #64748B;
    font-size: 12px;
    line-height: 1.6;
}

.profile-photo-upload-icon {
    position: relative;
    z-index: 1;
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;

    border: 1px solid rgba(147,197,253,.30);
    border-radius: 12px;

    background:
        linear-gradient(
            145deg,
            #edf4ff,
            #dbeafe
        );

    color: var(--blue);

    box-shadow:
        0 9px 18px rgba(37,99,235,.075),
        inset 0 1px 0 rgba(255,255,255,.95);

    transform: translateZ(13px);
}

.profile-photo-upload-icon svg {
    width: 18px;
    height: 18px;
}

.profile-file-input {
    position: relative;
    z-index: 1;
    display: block;
    width: 100%;
    margin-top: 11px;
    padding: 8px;

    border: 1px solid #dbe2ea;
    border-radius: 10px;

    background: rgba(255,255,255,.90);
    color: #64748b;
    font-size: 12px;

    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.9);
}

.profile-file-input::file-selector-button {
    margin-right: 9px;
    padding: 7px 10px;
    border: 0;
    border-radius: 8px;

    background:
        linear-gradient(
            135deg,
            #edf4ff,
            #dbeafe
        );

    color: var(--blue);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;

    box-shadow:
        0 5px 11px rgba(37,99,235,.045);
}

/* =========================================================
   ACTIONS
========================================================= */

.profile-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 23px;
    padding-top: 20px;

    border-top: 1px solid rgba(241,245,249,.88);
}

.profile-button {
    position: relative;
    min-height: 43px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 17px;
    overflow: hidden;

    border-radius: 11px;

    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;

    transform-style: preserve-3d;

    transition:
        transform .22s ease,
        box-shadow .22s ease,
        background .22s ease,
        filter .22s ease;
}

.profile-button svg {
    width: 14px;
    height: 14px;
}

.profile-button-secondary {
    border: 1px solid #dbe2ea;
    background: rgba(255,255,255,.90);
    color: #64748b;

    box-shadow:
        0 6px 13px rgba(15,23,42,.035),
        inset 0 1px 0 rgba(255,255,255,.95);
}

.profile-button-secondary:hover {
    background: #fff;
    color: #334155;
    transform: translateY(-2px) translateZ(6px);
    box-shadow:
        0 11px 20px rgba(15,23,42,.065);
}

.profile-button-primary {
    border: 0;

    background:
        var(--ds-gradient);

    color: #fff;

    box-shadow:
        0 9px 19px rgba(37,99,235,.18),
        0 0 0 rgba(37,99,235,0);
}

.profile-button-primary::after {
    content: "";
    position: absolute;
    top: -90%;
    left: -75%;
    width: 42%;
    height: 280%;
    transform: rotate(25deg);
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,.45),
        transparent
    );
    transition: left .55s ease;
}

.profile-button-primary:hover::after {
    left: 135%;
}

.profile-button-primary:hover {
    transform: translateY(-2px) translateZ(10px);
    filter: brightness(1.05);

    box-shadow:
        0 14px 28px rgba(37,99,235,.25),
        0 0 22px rgba(37,99,235,.09);
}

/* =========================================================
   FOOTER
========================================================= */

.profile-footer {
    margin-top: 27px;
    color: #64748B;
    font-size: 12px;
    text-align: center;
}

/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes profileHeroIn {
    from {
        opacity: 0;
        transform: translateY(16px) scale(.985);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes profileHeroOrb {
    0%, 100% {
        transform: translate3d(0,0,0) scale(1);
    }
    50% {
        transform: translate3d(-15px,-12px,0) scale(1.07);
    }
}

@keyframes profileHeroRing {
    0%, 100% {
        transform: translate3d(0,0,0) rotate(0deg);
    }
    50% {
        transform: translate3d(-8px,-10px,0) rotate(4deg);
    }
}

@keyframes profileFadeUp {
    from {
        opacity: 0;
        transform: translateY(16px) scale(.99);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes profilePulse {
    0%, 100% {
        transform: scale(1);
        opacity: 1;
    }
    50% {
        transform: scale(1.18);
        opacity: .70;
    }
}

@keyframes profileAmbientFloat {
    0%, 100% {
        transform: translate3d(0,0,0) scale(1);
    }
    50% {
        transform: translate3d(0,-18px,0) scale(1.04);
    }
}

@keyframes profileOrbFloat {
    0%, 100% {
        transform: translate3d(0,0,0) scale(1);
    }
    50% {
        transform: translate3d(-10px,12px,0) scale(1.06);
    }
}

@keyframes profileUploadShine {
    from {
        left: -45%;
    }
    to {
        left: 135%;
    }
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .profile-hero {
        padding: 40px 34px 42px;
        border-radius: 30px;
    }

    .profile-hero-decoration {
        right: -40px;
        bottom: -105px;
        opacity: .65;
    }


    .profile-page {
        padding: 29px 24px 54px;
    }

    .profile-title {
        font-size: 32px;
    }

    .profile-grid {
        grid-template-columns: 1fr;
    }

    .profile-summary {
        position: static;
    }

    .profile-summary:hover {
        transform: translateY(-2px);
    }
}

@media (max-width: 620px) {

    .profile-breadcrumb {
        margin-bottom: 17px;
        font-size: 12px;
    }

    .profile-hero {
        margin-bottom: 18px;
        padding: 31px 23px 35px;
        border-radius: 25px;
    }

    .profile-eyebrow {
        font-size: 12px;
        letter-spacing: .09em;
    }

    .profile-title {
        font-size: 29px;
        letter-spacing: -0.02em;
    }

    .profile-description {
        font-size: 12px;
        line-height: 1.7;
    }

    .profile-hero-decoration {
        right: -75px;
        bottom: -115px;
        transform: scale(.8);
    }


    .profile-page {
        padding: 22px 14px 45px;
    }

    .profile-title {
        font-size: 28px;
    }

    .profile-description {
        font-size: 12px;
    }

    .profile-form-grid {
        grid-template-columns: 1fr;
    }

    .profile-field.full {
        grid-column: auto;
    }

    .profile-form,
    .profile-form-header {
        padding-left: 18px;
        padding-right: 18px;
    }

    .profile-section-description {
        margin-left: 43px;
    }

    .profile-actions {
        flex-direction: column-reverse;
    }

    .profile-button {
        width: 100%;
    }

    .profile-summary:hover {
        transform: translateY(-2px);
    }

    .profile-photo-upload:hover {
        transform: translateY(-2px);
    }
}

@media (max-width: 430px) {

    .profile-breadcrumb {
        gap: 8px;
        font-size: 11px;
    }

    .profile-hero {
        padding: 27px 18px 31px;
        border-radius: 22px;
    }

    .profile-title {
        font-size: 25px;
    }

    .profile-description {
        margin-top: 10px;
        font-size: 11.5px;
    }


    .profile-title {
        font-size: 25px;
    }

    .profile-summary-top {
        padding: 24px 17px 21px;
    }

    .profile-avatar {
        width: 88px;
        height: 88px;
    }

    .profile-name {
        font-size: 15px;
    }
}

/* =========================================================
   REDUCED MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {
    .profile-hero,
    .profile-hero-decoration,
    .profile-hero::after {
        animation: none !important;
    }


    .profile-page::before,
    .profile-page::after,
    .profile-eyebrow-dot,
    .profile-summary-top::before,
    .profile-header,
    .profile-alert,
    .profile-form-card {
        animation: none !important;
    }

    .profile-summary,
    .profile-avatar,
    .profile-detail,
    .profile-control,
    .profile-photo-upload,
    .profile-photo-thumb,
    .profile-button {
        transition: none !important;
    }

    .profile-summary:hover,
    .profile-photo-upload:hover {
        transform: none !important;
    }
}
</style>



<div class="profile-page">

    <div class="profile-container">


        {{-- =====================================================
             BANNER PROFIL — selaras dashboard
        ====================================================== --}}
        @php
            $smk = $user->isSiswaSMK();
            $kolomProfil = $smk
                ? ['name', 'email', 'no_hp', 'alamat', 'nisn', 'asal_instansi', 'jurusan', 'kelas', 'foto_profil']
                : ['name', 'email', 'no_hp', 'alamat', 'nim', 'asal_instansi', 'jenjang', 'jurusan', 'semester', 'foto_profil'];
            $labelKolom = [
                'no_hp' => 'Nomor HP/WhatsApp', 'alamat' => 'Alamat asal', 'nisn' => 'NISN', 'nim' => 'NIM', 'asal_instansi' => $smk ? 'Asal sekolah' : 'Asal perguruan tinggi',
                'jurusan' => 'Jurusan', 'kelas' => 'Kelas', 'jenjang' => 'Jenjang', 'semester' => 'Semester', 'foto_profil' => 'Foto profil',
                'name' => 'Nama', 'email' => 'Email',
            ];
            $kosong = collect($kolomProfil)->filter(fn ($k) => blank($user->{$k}));
            $persenProfil = (int) round(((count($kolomProfil) - $kosong->count()) / count($kolomProfil)) * 100);
        @endphp

        <section class="dt-hero pf-hero">
            <img src="{{ asset('images/kantor-diskominfo.jpg') }}" alt="" class="dt-hero-photo" aria-hidden="true">
            <span class="dt-hero-tint" aria-hidden="true"></span>
            <span class="pd-cloud a"></span>

            <div class="dt-hero-main pf-main">
                <div class="dt-person">
                    <div class="dt-avatar">
                        @if($user->foto_profil)
                            <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="">
                        @else
                            {{ mb_strtoupper(mb_substr($user->name ?? 'P', 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <span class="dt-kicker">Profil {{ $smk ? 'Siswa SMK' : 'Mahasiswa' }}</span>
                        <h2 class="dt-name">{{ $user->name }}</h2>
                        <div class="dt-chips">
                            <span>{{ $user->email }}</span>
                            @if($smk ? $user->nisn : $user->nim)
                                <span>{{ $smk ? 'NISN ' . $user->nisn : 'NIM ' . $user->nim }}</span>
                            @endif
                            @if($user->asal_instansi)
                                <span>{{ \Illuminate\Support\Str::limit($user->asal_instansi, 36) }}</span>
                            @endif
                            @if($user->jurusan)
                                <span>{{ $user->jurusan }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="pd-progress pf-meter">
                    <div class="pd-progress-head">
                        <div>
                            <span class="pd-progress-kicker">Kelengkapan Profil</span>
                            <strong>{{ $persenProfil === 100 ? 'Profil sudah lengkap' : $kosong->count() . ' data belum diisi' }}</strong>
                        </div>
                        <div class="pd-ring" style="--p: {{ $persenProfil }}"><span>{{ $persenProfil }}%</span></div>
                    </div>
                    @if($kosong->count())
                        <div class="pf-missing">
                            @foreach($kosong->take(4) as $k)
                                <span>{{ $labelKolom[$k] ?? $k }}</span>
                            @endforeach
                        </div>
                    @else
                        <p class="pf-ok">Data ini dipakai otomatis saat kamu mendaftar magang.</p>
                    @endif
                </div>
            </div>
        </section>





        {{-- =====================================================
             SUCCESS
        ====================================================== --}}

        @if(session('success'))

            <div class="profile-alert profile-alert-success">

                <div class="profile-alert-icon">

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

                    <div class="profile-alert-title">
                        Perubahan berhasil disimpan
                    </div>

                    {{ session('success') }}

                </div>

            </div>

        @endif



        {{-- =====================================================
             ERRORS
        ====================================================== --}}

        @if($errors->any())

            <div class="profile-alert profile-alert-error">

                <div class="profile-alert-icon">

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

                    <div class="profile-alert-title">
                        Terdapat kesalahan
                    </div>


                    <ul>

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
             MAIN GRID
        ====================================================== --}}

        <div class="profile-grid">


            {{-- =================================================
                 PROFILE SUMMARY
            ================================================== --}}

            <aside class="profile-summary">


                <div class="profile-summary-top">

                    <div class="profile-summary-content">


                        {{-- FOTO --}}

                        <div class="profile-avatar">

                            @if($user->foto_profil)

                                <img
                                    src="{{ asset('storage/' . $user->foto_profil) }}"
                                    alt="Foto Profil"
                                >

                            @else

                                <span class="profile-avatar-initial">

                                    {{
                                        strtoupper(
                                            substr(
                                                $user->name ?? 'P',
                                                0,
                                                1
                                            )
                                        )
                                    }}

                                </span>

                            @endif

                        </div>



                        {{-- NAMA --}}

                        <div class="profile-name">
                            {{ $user->name }}
                        </div>



                        {{-- TYPE --}}

                        <div class="profile-type">

                            <span class="profile-type-dot"></span>

                            {{ $user->jenisPesertaLabel() }}

                        </div>



                        {{-- EMAIL --}}

                        <div class="profile-email">
                            {{ $user->email }}
                        </div>


                    </div>

                </div>



                {{-- SUMMARY BODY --}}

                <div class="profile-summary-body">


                    <div class="profile-summary-label">
                        Informasi Pendidikan
                    </div>


                    <div class="profile-detail-list">


                        {{-- IDENTITAS --}}

                        <div class="profile-detail">

                            <div class="profile-detail-label">
                                {{ $user->labelNomorIdentitas() }}
                            </div>


                            <div class="profile-detail-value">
                                {{ $user->nomorIdentitas() ?? '-' }}
                            </div>

                        </div>



                        {{-- INSTANSI --}}

                        <div class="profile-detail">

                            <div class="profile-detail-label">
                                {{ $user->labelAsalInstansi() }}
                            </div>


                            <div class="profile-detail-value">
                                {{ $user->asal_instansi ?? '-' }}
                            </div>

                        </div>



                        {{-- JURUSAN --}}

                        <div class="profile-detail">

                            <div class="profile-detail-label">
                                {{ $user->labelJurusan() }}
                            </div>


                            <div class="profile-detail-value">
                                {{ $user->jurusan ?? '-' }}
                            </div>

                        </div>



                        {{-- MAHASISWA --}}

                        @if($user->isPesertaMahasiswa())

                            <div class="profile-detail">

                                <div class="profile-detail-label">
                                    Semester
                                </div>


                                <div class="profile-detail-value">

                                    {{
                                        $user->semester
                                        ? 'Semester ' . $user->semester
                                        : '-'
                                    }}

                                </div>

                            </div>

                        @endif



                        {{-- SMK --}}

                        @if($user->isSiswaSMK())

                            <div class="profile-detail">

                                <div class="profile-detail-label">
                                    Kelas
                                </div>


                                <div class="profile-detail-value">
                                    {{ $user->kelas ?? '-' }}
                                </div>

                            </div>

                        @endif


                    </div>

                </div>


            </aside>



            {{-- =================================================
                 FORM
            ================================================== --}}

            <main class="profile-form-card">


                <div class="profile-form-header">

                    <div class="profile-form-header-main">

                        <div class="profile-form-header-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M12 20h9"/>
                                <path
                                    d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"
                                />
                            </svg>

                        </div>


                        <div>

                            <h2 class="profile-form-title">
                                Informasi Profil
                            </h2>


                            <p class="profile-form-description">

                                Perbarui data pribadi dan data
                                {{ $user->isSiswaSMK() ? 'sekolah' : 'akademik' }}
                                Anda.

                            </p>

                        </div>

                    </div>

                </div>



                <form
                    action="{{ route('mahasiswa.profile.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="profile-form"
                >

                    @csrf

                    @method('PUT')



                    {{-- =================================================
                         DATA PRIBADI
                    ================================================== --}}

                    <section class="profile-section">


                        <div class="profile-section-heading">

                            <div class="profile-section-number">
                                01
                            </div>


                            <div class="profile-section-title">
                                Data Pribadi
                            </div>

                        </div>


                        <p class="profile-section-description">

                            Informasi dasar yang digunakan dalam
                            proses pendaftaran magang.

                        </p>



                        <div class="profile-form-grid">


                            {{-- NAMA --}}

                            <div class="profile-field">

                                <label
                                    for="name"
                                    class="profile-label"
                                >
                                    Nama Lengkap
                                </label>


                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    required
                                    class="profile-control"
                                    placeholder="Masukkan nama lengkap"
                                >


                                @error('name')

                                    <p class="profile-error">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>



                            {{-- EMAIL --}}

                            <div class="profile-field">

                                <label
                                    for="email"
                                    class="profile-label"
                                >
                                    Email
                                </label>


                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    required
                                    class="profile-control"
                                    placeholder="nama@email.com"
                                >


                                @error('email')

                                    <p class="profile-error">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>



                            {{-- IDENTITAS --}}

                            <div class="profile-field">

                                <label
                                    for="{{
                                        $user->isSiswaSMK()
                                        ? 'nisn'
                                        : 'nim'
                                    }}"
                                    class="profile-label"
                                >

                                    {{ $user->labelNomorIdentitas() }}

                                </label>


                                @if($user->isSiswaSMK())

                                    <input
                                        type="text"
                                        id="nisn"
                                        name="nisn"
                                        value="{{ old('nisn', $user->nisn) }}"
                                        class="profile-control"
                                        placeholder="Masukkan NISN"
                                    >


                                    @error('nisn')

                                        <p class="profile-error">
                                            {{ $message }}
                                        </p>

                                    @enderror

                                @else

                                    <input
                                        type="text"
                                        id="nim"
                                        name="nim"
                                        value="{{ old('nim', $user->nim) }}"
                                        class="profile-control"
                                        placeholder="Masukkan NIM"
                                    >


                                    @error('nim')

                                        <p class="profile-error">
                                            {{ $message }}
                                        </p>

                                    @enderror

                                @endif

                            </div>



                            {{-- HP --}}

                            <div class="profile-field">

                                <label
                                    for="no_hp"
                                    class="profile-label"
                                >
                                    Nomor HP / WhatsApp
                                </label>


                                <input
                                    type="text"
                                    id="no_hp"
                                    name="no_hp"
                                    value="{{ old('no_hp', $user->no_hp) }}"
                                    class="profile-control"
                                    placeholder="08xxxxxxxxxx"
                                >


                                @error('no_hp')

                                    <p class="profile-error">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>



                            {{-- ALAMAT ASAL --}}

                            <div class="profile-field full">

                                <label
                                    for="alamat"
                                    class="profile-label"
                                >
                                    Alamat Asal
                                </label>


                                <textarea
                                    id="alamat"
                                    name="alamat"
                                    rows="3"
                                    maxlength="500"
                                    class="profile-control"
                                    style="height:auto; min-height:84px; padding-top:10px; padding-bottom:10px; resize:vertical;"
                                    placeholder="Jalan, RT/RW, desa/kelurahan, kecamatan, kabupaten/kota"
                                >{{ old('alamat', $user->alamat) }}</textarea>


                                @error('alamat')

                                    <p class="profile-error">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>



                            {{-- INSTANSI --}}

                            <div class="profile-field full">

                                <label
                                    for="asal_instansi"
                                    class="profile-label"
                                >

                                    {{ $user->labelAsalInstansi() }}

                                </label>


                                <input
                                    type="text"
                                    id="asal_instansi"
                                    name="asal_instansi"
                                    value="{{
                                        old(
                                            'asal_instansi',
                                            $user->asal_instansi
                                        )
                                    }}"
                                    class="profile-control"
                                    placeholder="Masukkan nama instansi"
                                >


                                @error('asal_instansi')

                                    <p class="profile-error">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>


                        </div>

                    </section>



                    {{-- =================================================
                         DATA PENDIDIKAN
                    ================================================== --}}

                    <section class="profile-section">


                        <div class="profile-section-heading">

                            <div class="profile-section-number">
                                02
                            </div>


                            <div class="profile-section-title">

                                {{
                                    $user->isSiswaSMK()
                                    ? 'Data Sekolah'
                                    : 'Data Akademik'
                                }}

                            </div>

                        </div>


                        <p class="profile-section-description">

                            Informasi pendidikan yang berkaitan
                            dengan status peserta.

                        </p>



                        <div class="profile-form-grid">


                            {{-- =================================================
                                 MAHASISWA
                            ================================================== --}}

                            @if($user->isPesertaMahasiswa())


                                {{-- JENJANG --}}

                                <div class="profile-field">

                                    <label
                                        for="jenjang"
                                        class="profile-label"
                                    >
                                        Jenjang Pendidikan
                                    </label>


                                    <select
                                        id="jenjang"
                                        name="jenjang"
                                        class="profile-control"
                                    >

                                        <option value="">
                                            Pilih Jenjang
                                        </option>


                                        <option
                                            value="D3"
                                            @selected(
                                                old(
                                                    'jenjang',
                                                    $user->jenjang
                                                ) === 'D3'
                                            )
                                        >
                                            D3
                                        </option>


                                        <option
                                            value="D4"
                                            @selected(
                                                old(
                                                    'jenjang',
                                                    $user->jenjang
                                                ) === 'D4'
                                            )
                                        >
                                            D4
                                        </option>


                                        <option
                                            value="S1"
                                            @selected(
                                                old(
                                                    'jenjang',
                                                    $user->jenjang
                                                ) === 'S1'
                                            )
                                        >
                                            S1
                                        </option>


                                        <option
                                            value="S2"
                                            @selected(
                                                old(
                                                    'jenjang',
                                                    $user->jenjang
                                                ) === 'S2'
                                            )
                                        >
                                            S2
                                        </option>


                                        <option
                                            value="S3"
                                            @selected(
                                                old(
                                                    'jenjang',
                                                    $user->jenjang
                                                ) === 'S3'
                                            )
                                        >
                                            S3
                                        </option>

                                    </select>


                                    @error('jenjang')

                                        <p class="profile-error">
                                            {{ $message }}
                                        </p>

                                    @enderror

                                </div>



                                {{-- JURUSAN --}}

                                <div class="profile-field">

                                    <label
                                        for="jurusan"
                                        class="profile-label"
                                    >
                                        Program Studi
                                    </label>


                                    <input
                                        type="text"
                                        id="jurusan"
                                        name="jurusan"
                                        value="{{
                                            old(
                                                'jurusan',
                                                $user->jurusan
                                            )
                                        }}"
                                        class="profile-control"
                                        placeholder="Contoh: Teknik Informatika"
                                    >


                                    @error('jurusan')

                                        <p class="profile-error">
                                            {{ $message }}
                                        </p>

                                    @enderror

                                </div>



                                {{-- SEMESTER --}}

                                <div class="profile-field">

                                    <label
                                        for="semester"
                                        class="profile-label"
                                    >
                                        Semester
                                    </label>


                                    <select
                                        id="semester"
                                        name="semester"
                                        class="profile-control"
                                    >

                                        <option value="">
                                            Pilih Semester
                                        </option>


                                        @for($i = 1; $i <= 14; $i++)

                                            <option
                                                value="{{ $i }}"
                                                @selected(
                                                    (string) old(
                                                        'semester',
                                                        $user->semester
                                                    )
                                                    ===
                                                    (string) $i
                                                )
                                            >
                                                Semester {{ $i }}
                                            </option>

                                        @endfor

                                    </select>


                                    @error('semester')

                                        <p class="profile-error">
                                            {{ $message }}
                                        </p>

                                    @enderror

                                </div>


                            @else


                                {{-- =================================================
                                     SISWA SMK
                                ================================================== --}}

                                <div class="profile-field">

                                    <label class="profile-label">
                                        Jenjang Pendidikan
                                    </label>


                                    <input
                                        type="text"
                                        value="SMK"
                                        readonly
                                        class="profile-control"
                                    >


                                    <input
                                        type="hidden"
                                        name="jenjang"
                                        value="SMK"
                                    >

                                </div>



                                {{-- KELAS --}}

                                <div class="profile-field">

                                    <label
                                        for="kelas"
                                        class="profile-label"
                                    >
                                        Kelas
                                    </label>


                                    <select
                                        id="kelas"
                                        name="kelas"
                                        class="profile-control"
                                    >

                                        <option value="">
                                            Pilih Kelas
                                        </option>


                                        <option
                                            value="X"
                                            @selected(
                                                old(
                                                    'kelas',
                                                    $user->kelas
                                                ) === 'X'
                                            )
                                        >
                                            X
                                        </option>


                                        <option
                                            value="XI"
                                            @selected(
                                                old(
                                                    'kelas',
                                                    $user->kelas
                                                ) === 'XI'
                                            )
                                        >
                                            XI
                                        </option>


                                        <option
                                            value="XII"
                                            @selected(
                                                old(
                                                    'kelas',
                                                    $user->kelas
                                                ) === 'XII'
                                            )
                                        >
                                            XII
                                        </option>

                                    </select>


                                    @error('kelas')

                                        <p class="profile-error">
                                            {{ $message }}
                                        </p>

                                    @enderror

                                </div>



                                {{-- JURUSAN --}}

                                <div class="profile-field full">

                                    <label
                                        for="jurusan"
                                        class="profile-label"
                                    >
                                        Kompetensi Keahlian / Jurusan
                                    </label>


                                    <input
                                        type="text"
                                        id="jurusan"
                                        name="jurusan"
                                        value="{{
                                            old(
                                                'jurusan',
                                                $user->jurusan
                                            )
                                        }}"
                                        class="profile-control"
                                        placeholder="Contoh: Rekayasa Perangkat Lunak"
                                    >


                                    @error('jurusan')

                                        <p class="profile-error">
                                            {{ $message }}
                                        </p>

                                    @enderror

                                </div>


                            @endif


                        </div>

                    </section>



                    {{-- =================================================
                         FOTO PROFIL
                    ================================================== --}}

                    <section class="profile-section">


                        <div class="profile-section-heading">

                            <div class="profile-section-number">
                                03
                            </div>


                            <div class="profile-section-title">
                                Foto Profil
                            </div>

                        </div>


                        <p class="profile-section-description">

                            Gunakan foto yang jelas agar profil
                            peserta lebih mudah dikenali.

                        </p>



                        <div class="profile-photo-upload">


                            {{-- CURRENT PHOTO --}}

                            @if($user->foto_profil)

                                <div class="profile-photo-current">

                                    <div class="profile-photo-thumb">

                                        <img
                                            src="{{
                                                asset(
                                                    'storage/' .
                                                    $user->foto_profil
                                                )
                                            }}"
                                            alt="Foto profil saat ini"
                                        >

                                    </div>


                                    <div>

                                        <div class="profile-photo-current-title">
                                            Foto profil saat ini
                                        </div>


                                        <div class="profile-photo-current-description">

                                            Anda dapat menggantinya
                                            dengan mengunggah foto baru.

                                        </div>

                                    </div>

                                </div>

                            @else

                                <div class="profile-photo-current">

                                    <div class="profile-photo-thumb">

                                        {{
                                            strtoupper(
                                                substr(
                                                    $user->name ?? 'P',
                                                    0,
                                                    1
                                                )
                                            )
                                        }}

                                    </div>


                                    <div>

                                        <div class="profile-photo-current-title">
                                            Belum ada foto profil
                                        </div>


                                        <div class="profile-photo-current-description">

                                            Tambahkan foto agar profil
                                            terlihat lebih personal.

                                        </div>

                                    </div>

                                </div>

                            @endif



                            <div
                                style="
                                    display:flex;
                                    align-items:flex-start;
                                    gap:10px;
                                "
                            >

                                <div class="profile-photo-upload-icon">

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


                                <div>

                                    <div class="profile-photo-current-title">
                                        Unggah foto baru
                                    </div>


                                    <div class="profile-photo-current-description">

                                        JPG, JPEG, atau PNG.
                                        Maksimal ukuran 2 MB.

                                    </div>

                                </div>

                            </div>


                            <input
                                type="file"
                                id="foto_profil"
                                name="foto_profil"
                                accept=".jpg,.jpeg,.png"
                                class="profile-file-input"
                            >


                            @error('foto_profil')

                                <p class="profile-error">
                                    {{ $message }}
                                </p>

                            @enderror


                        </div>

                    </section>



                    {{-- =================================================
                         ACTION
                    ================================================== --}}

                    <div class="profile-actions">


                        <a
                            href="{{ route('mahasiswa.dashboard') }}"
                            class="
                                profile-button
                                profile-button-secondary
                            "
                        >

                            Batal

                        </a>


                        <button
                            type="submit"
                            class="
                                profile-button
                                profile-button-primary
                            "
                        >

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.3"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="m5 12 4 4L19 6"/>
                            </svg>

                            Simpan Perubahan

                        </button>


                    </div>


                </form>


            </main>


        </div>


    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hero = document.getElementById('profileHero');

    if (!hero || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    let frame = null;

    hero.addEventListener('pointermove', function (event) {
        const rect = hero.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;

        const percentX = x / rect.width;
        const percentY = y / rect.height;

        const rotateY = (percentX - 0.5) * 3.2;
        const rotateX = (0.5 - percentY) * 2.4;

        hero.style.setProperty('--hero-mouse-x', `${x}px`);
        hero.style.setProperty('--hero-mouse-y', `${y}px`);

        if (frame) {
            cancelAnimationFrame(frame);
        }

        frame = requestAnimationFrame(function () {
            hero.style.transform =
                `perspective(1400px) translateY(-3px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });
    });

    hero.addEventListener('pointerleave', function () {
        if (frame) {
            cancelAnimationFrame(frame);
        }

        hero.style.removeProperty('--hero-mouse-x');
        hero.style.removeProperty('--hero-mouse-y');
        hero.style.transform =
            'perspective(1400px) translateY(0) rotateX(0deg) rotateY(0deg)';
    });
});
</script>

@endsection