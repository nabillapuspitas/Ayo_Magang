@extends('layouts.mahasiswa')

@section('title', 'Informasi Divisi')

@section('page-title', 'Informasi Divisi')

@section('content')

<style>

/* =========================================================
   PREMIUM DIVISION PAGE
   UI / UX ONLY
========================================================= */

.division-page {
    min-height: calc(100vh - 76px);
    padding: 32px 34px 55px;

    background:
        radial-gradient(
            circle at 0% 0%,
            rgba(37, 99, 235, .065),
            transparent 27%
        ),
        radial-gradient(
            circle at 100% 0%,
            rgba(99, 102, 241, .055),
            transparent 25%
        ),
        linear-gradient(
            180deg,
            #f8faff 0%,
            #f5f7fb 100%
        );
}

.division-container {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
}


/* =========================================================
   BREADCRUMB
========================================================= */

.division-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;

    margin-bottom: 20px;

    color: #94a3b8;

    font-size: 13px;
    font-weight: 600;
}

.division-breadcrumb a {
    color: #64748b;
    text-decoration: none;

    transition:
        color .2s ease;
}

.division-breadcrumb a:hover {
    color: #2563eb;
}

.division-breadcrumb-current {
    color: #2563eb;
    font-weight: 700;
}

.division-breadcrumb svg {
    width: 14px;
    height: 14px;

    color: #cbd5e1;
}


/* =========================================================
   HERO
========================================================= */

.division-hero {
    position: relative;
    overflow: hidden;

    margin-bottom: 22px;
    padding: 36px 38px;

    border: 1px solid #dbe7fb;
    border-radius: 26px;

    background:
        radial-gradient(
            circle at 86% 12%,
            rgba(96, 165, 250, .24),
            transparent 25%
        ),
        radial-gradient(
            circle at 72% 120%,
            rgba(99, 102, 241, .10),
            transparent 28%
        ),
        linear-gradient(
            125deg,
            #edf5ff 0%,
            #ffffff 58%,
            #f7f9ff 100%
        );

    box-shadow:
        0 18px 45px rgba(15, 23, 42, .055);
}

.division-hero::before {
    content: "";

    position: absolute;

    width: 310px;
    height: 310px;

    right: -145px;
    bottom: -190px;

    border-radius: 50%;

    background: rgba(37, 99, 235, .065);
}

.division-hero::after {
    content: "";

    position: absolute;

    width: 145px;
    height: 145px;

    right: 18%;
    top: -90px;

    border-radius: 50%;

    background: rgba(99, 102, 241, .05);
}

.division-hero-content {
    position: relative;
    z-index: 2;

    max-width: 820px;
}

.division-hero-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;

    margin-bottom: 13px;

    color: #2563eb;

    font-size: 12px;
    font-weight: 900;

    letter-spacing: .13em;
    text-transform: uppercase;
}

.division-hero-dot {
    width: 8px;
    height: 8px;

    border-radius: 50%;

    background: #2563eb;

    box-shadow:
        0 0 0 5px rgba(37, 99, 235, .09);
}

.division-hero-title {
    margin: 0;

    color: #172033;

    font-size: clamp(30px, 3vw, 42px);
    line-height: 1.12;

    font-weight: 900;

    letter-spacing: -.045em;
}

.division-hero-description {
    max-width: 760px;

    margin: 12px 0 0;

    color: #64748b;

    font-size: 15px;
    line-height: 1.75;
}


/* =========================================================
   INFORMATION NOTICE
========================================================= */

.division-info {
    display: flex;
    align-items: flex-start;
    gap: 14px;

    margin-bottom: 30px;
    padding: 17px 19px;

    border: 1px solid #dbeafe;
    border-radius: 16px;

    background:
        linear-gradient(
            135deg,
            #f3f8ff,
            #fbfdff
        );

    box-shadow:
        0 8px 24px rgba(37, 99, 235, .035);
}

.division-info-icon {
    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    border-radius: 12px;

    background: #e4efff;
    color: #2563eb;
}

.division-info-icon svg {
    width: 19px;
    height: 19px;
}

.division-info-title {
    color: #1e3a8a;

    font-size: 13px;
    font-weight: 800;
}

.division-info-text {
    margin-top: 5px;

    color: #64748b;

    font-size: 13px;
    line-height: 1.7;
}

.division-info-text strong {
    color: #2563eb;
    font-weight: 800;
}


/* =========================================================
   SECTION HEADER
========================================================= */

.division-section-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;

    gap: 20px;

    margin-bottom: 18px;
}

.division-section-title {
    margin: 0;

    color: #172033;

    font-size: 22px;
    line-height: 1.25;

    font-weight: 900;

    letter-spacing: -.025em;
}

.division-section-subtitle {
    margin: 6px 0 0;

    color: #94a3b8;

    font-size: 13px;
}

.division-count {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 8px 12px;

    border: 1px solid #dbeafe;
    border-radius: 999px;

    background: #eef5ff;
    color: #2563eb;

    font-size: 12px;
    font-weight: 800;

    white-space: nowrap;
}

.division-count svg {
    width: 15px;
    height: 15px;
}


/* =========================================================
   GRID
========================================================= */

.division-grid {
    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap: 20px;
}


/* =========================================================
   DIVISION CARD
========================================================= */

.division-card {
    position: relative;
    overflow: hidden;

    border: 1px solid #e2e8f0;
    border-radius: 21px;

    background: rgba(255, 255, 255, .96);

    box-shadow:
        0 10px 30px rgba(15, 23, 42, .045);

    transition:
        transform .25s ease,
        border-color .25s ease,
        box-shadow .25s ease;
}

.division-card:hover {
    transform: translateY(-5px);

    border-color: #c8dcfa;

    box-shadow:
        0 20px 42px rgba(15, 23, 42, .085);
}


/* ACCENT */

.division-accent {
    height: 5px;

    background:
        linear-gradient(
            90deg,
            #2563eb 0%,
            #4f46e5 50%,
            #60a5fa 100%
        );
}


/* CARD BODY */

.division-card-body {
    padding: 25px;
}


/* CARD TOP */

.division-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;

    gap: 18px;
}

.division-card-heading {
    display: flex;
    align-items: flex-start;

    gap: 14px;

    min-width: 0;
}


/* ICON */

.division-icon {
    width: 50px;
    height: 50px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    border: 1px solid #dbeafe;
    border-radius: 14px;

    background:
        linear-gradient(
            135deg,
            #edf5ff,
            #eef2ff
        );

    color: #2563eb;

    box-shadow:
        0 7px 18px rgba(37, 99, 235, .08);
}

.division-icon svg {
    width: 23px;
    height: 23px;
}


/* TITLE */

.division-card-title-wrap {
    min-width: 0;
}

.division-card-title {
    margin: 0;

    color: #172033;

    font-size: 18px;
    line-height: 1.35;

    font-weight: 900;

    letter-spacing: -.02em;

    word-break: break-word;
}

.division-card-category {
    display: inline-flex;

    margin-top: 7px;
    padding: 5px 9px;

    border-radius: 7px;

    background: #eff6ff;
    color: #2563eb;

    font-size: 11px;
    font-weight: 800;
}


/* STATUS */

.division-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    flex-shrink: 0;

    padding: 7px 10px;

    border: 1px solid #d1fae5;
    border-radius: 999px;

    background: #ecfdf5;
    color: #059669;

    font-size: 11px;
    font-weight: 800;
}

.division-status-dot {
    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: #10b981;

    box-shadow:
        0 0 0 3px rgba(16, 185, 129, .10);
}


/* DESCRIPTION */

.division-card-description {
    min-height: 72px;

    margin: 20px 0 22px;

    color: #64748b;

    font-size: 13px;
    line-height: 1.8;
}

.division-card-description.empty {
    color: #a8b2c0;

    font-style: italic;
}


/* =========================================================
   CARD FOOTER
========================================================= */

.division-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 15px;

    padding-top: 17px;

    border-top: 1px solid #edf1f5;
}

.division-detail-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    color: #2563eb;

    font-size: 13px;
    font-weight: 850;

    text-decoration: none;

    transition:
        gap .2s ease,
        color .2s ease;
}

.division-card:hover .division-detail-link {
    gap: 11px;
}

.division-detail-link:hover {
    color: #1d4ed8;
}

.division-detail-link svg {
    width: 15px;
    height: 15px;
}

.division-detail-hint {
    color: #a3adba;

    font-size: 11px;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.division-empty {
    padding: 85px 30px;

    border: 1px solid #e2e8f0;
    border-radius: 22px;

    background: #ffffff;

    text-align: center;

    box-shadow:
        0 10px 30px rgba(15, 23, 42, .04);
}

.division-empty-icon {
    width: 74px;
    height: 74px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin: 0 auto 18px;

    border: 1px solid #dbeafe;
    border-radius: 20px;

    background:
        linear-gradient(
            135deg,
            #edf5ff,
            #eef2ff
        );

    color: #2563eb;
}

.division-empty-icon svg {
    width: 31px;
    height: 31px;
}

.division-empty-title {
    margin: 0;

    color: #172033;

    font-size: 21px;
    font-weight: 900;

    letter-spacing: -.025em;
}

.division-empty-description {
    max-width: 500px;

    margin: 9px auto 0;

    color: #94a3b8;

    font-size: 13px;
    line-height: 1.75;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1100px) {

    .division-page {
        padding: 28px 25px 50px;
    }

    .division-grid {
        grid-template-columns: 1fr;
    }

}


@media (max-width: 768px) {

    .division-page {
        padding: 23px 17px 45px;
    }

    .division-hero {
        padding: 28px 25px;
        border-radius: 21px;
    }

    .division-hero-title {
        font-size: 30px;
    }

    .division-hero-description {
        font-size: 14px;
    }

    .division-section-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .division-count {
        align-self: flex-start;
    }

}


@media (max-width: 600px) {

    .division-breadcrumb {
        font-size: 12px;
    }

    .division-hero {
        padding: 25px 21px;
    }

    .division-hero-title {
        font-size: 27px;
    }

    .division-hero-description {
        font-size: 13px;
    }

    .division-info {
        padding: 15px;
    }

    .division-info-text {
        font-size: 12px;
    }

    .division-section-title {
        font-size: 20px;
    }

    .division-card-body {
        padding: 21px;
    }

    .division-card-top {
        flex-direction: column;
    }

    .division-status {
        align-self: flex-start;
    }

    .division-card-description {
        min-height: auto;

        font-size: 13px;
    }

    .division-card-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .division-detail-hint {
        display: none;
    }

}


@media (max-width: 430px) {

    .division-page {
        padding-left: 13px;
        padding-right: 13px;
    }

    .division-hero {
        padding: 22px 18px;
    }

    .division-hero-title {
        font-size: 24px;
    }

    .division-hero-description {
        font-size: 12px;
    }

    .division-card-heading {
        gap: 11px;
    }

    .division-icon {
        width: 45px;
        height: 45px;
    }

    .division-card-title {
        font-size: 16px;
    }

    .division-card-category {
        font-size: 10px;
    }

    .division-card-body {
        padding: 18px;
    }

}


/* =========================================================
   SUBTLE ANIMATION
========================================================= */

@keyframes divisionFadeUp {

    from {
        opacity: 0;
        transform: translateY(8px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }

}

.division-hero,
.division-info,
.division-card,
.division-empty {
    animation:
        divisionFadeUp .45s ease both;
}

.division-card:nth-child(2) {
    animation-delay: .05s;
}

.division-card:nth-child(3) {
    animation-delay: .10s;
}

.division-card:nth-child(4) {
    animation-delay: .15s;
}


/* =========================================================
   3D INTERACTIVE GLOWING / GLASSMORPHISM ENHANCEMENT
   UI ONLY — backend, route, variable, and flow unchanged
========================================================= */

.division-page {
    perspective: 1200px;
}

.division-hero,
.division-info,
.division-card,
.division-empty {
    position: relative;
    isolation: isolate;
}

.division-hero {
    border-color: rgba(147, 197, 253, .45);
    background:
        linear-gradient(
            135deg,
            rgba(255, 255, 255, .76),
            rgba(239, 246, 255, .72)
        );
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    box-shadow:
        0 22px 55px rgba(37, 99, 235, .08),
        0 0 0 1px rgba(255, 255, 255, .55) inset,
        0 0 35px rgba(96, 165, 250, .10);
    transform: translateZ(0);
    transition:
        transform .35s cubic-bezier(.2,.75,.25,1),
        box-shadow .35s ease,
        border-color .35s ease;
}

.division-hero::before {
    z-index: -1;
    filter: blur(2px);
}

.division-hero::after {
    z-index: -1;
}

.division-hero:hover {
    transform: translateY(-4px) rotateX(.6deg);
    border-color: rgba(96, 165, 250, .62);
    box-shadow:
        0 28px 65px rgba(37, 99, 235, .12),
        0 0 42px rgba(96, 165, 250, .14),
        0 0 0 1px rgba(255, 255, 255, .72) inset;
}

.division-hero-content {
    transform: translateZ(18px);
}

.division-info {
    border-color: rgba(147, 197, 253, .45);
    background:
        linear-gradient(
            135deg,
            rgba(239, 246, 255, .74),
            rgba(255, 255, 255, .68)
        );
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    box-shadow:
        0 14px 34px rgba(37, 99, 235, .07),
        0 0 25px rgba(96, 165, 250, .07),
        0 0 0 1px rgba(255, 255, 255, .65) inset;
    transition:
        transform .3s ease,
        box-shadow .3s ease,
        border-color .3s ease;
}

.division-info:hover {
    transform: translateY(-3px);
    border-color: rgba(96, 165, 250, .58);
    box-shadow:
        0 18px 40px rgba(37, 99, 235, .10),
        0 0 30px rgba(96, 165, 250, .10);
}

.division-info-icon {
    box-shadow:
        0 8px 20px rgba(37, 99, 235, .12),
        0 0 22px rgba(96, 165, 250, .10);
    transition:
        transform .3s ease,
        box-shadow .3s ease;
}

.division-info:hover .division-info-icon {
    transform: translateZ(10px) scale(1.04);
    box-shadow:
        0 10px 25px rgba(37, 99, 235, .16),
        0 0 28px rgba(96, 165, 250, .15);
}

.division-card {
    border-color: rgba(203, 213, 225, .70);
    background:
        linear-gradient(
            145deg,
            rgba(255, 255, 255, .78),
            rgba(248, 250, 252, .68)
        );
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    box-shadow:
        0 12px 30px rgba(15, 23, 42, .055),
        0 0 0 1px rgba(255, 255, 255, .72) inset;
    transform-style: preserve-3d;
    transition:
        transform .4s cubic-bezier(.2,.75,.25,1),
        border-color .3s ease,
        box-shadow .4s ease;
}

.division-card::before {
    content: "";
    position: absolute;
    z-index: 4;
    top: -30%;
    left: -65%;
    width: 45%;
    height: 160%;
    pointer-events: none;
    transform: rotate(22deg);
    background:
        linear-gradient(
            90deg,
            transparent,
            rgba(255,255,255,.68),
            transparent
        );
    opacity: 0;
    transition:
        left .65s ease,
        opacity .25s ease;
}

.division-card:hover::before {
    left: 125%;
    opacity: 1;
}

.division-card:hover {
    transform:
        translateY(-9px)
        rotateX(1.2deg)
        rotateY(-1deg);
    border-color: rgba(147, 197, 253, .72);
    box-shadow:
        0 25px 55px rgba(15, 23, 42, .105),
        0 0 38px rgba(96, 165, 250, .12),
        0 0 0 1px rgba(255, 255, 255, .82) inset;
}

.division-accent {
    box-shadow:
        0 0 18px rgba(37, 99, 235, .22);
}

.division-card-body {
    position: relative;
    z-index: 5;
    transform-style: preserve-3d;
}

.division-card-top {
    transform: translateZ(12px);
}

.division-icon {
    box-shadow:
        0 9px 22px rgba(37, 99, 235, .10),
        0 0 22px rgba(96, 165, 250, .08);
    transform: translateZ(18px);
    transition:
        transform .35s cubic-bezier(.2,.75,.25,1),
        box-shadow .35s ease;
}

.division-card:hover .division-icon {
    transform: translateZ(28px) scale(1.06) rotate(-2deg);
    box-shadow:
        0 14px 28px rgba(37, 99, 235, .15),
        0 0 32px rgba(96, 165, 250, .16);
}

.division-card-title-wrap {
    transform: translateZ(14px);
}

.division-status {
    box-shadow:
        0 5px 15px rgba(16, 185, 129, .08),
        0 0 16px rgba(16, 185, 129, .06);
    transition:
        transform .3s ease,
        box-shadow .3s ease;
}

.division-card:hover .division-status {
    transform: translateZ(16px);
    box-shadow:
        0 8px 18px rgba(16, 185, 129, .12),
        0 0 20px rgba(16, 185, 129, .10);
}

.division-card-description {
    transform: translateZ(7px);
}

.division-card-footer {
    position: relative;
    z-index: 5;
    transform: translateZ(12px);
}

.division-detail-link {
    text-shadow:
        0 0 16px rgba(37, 99, 235, .10);
}

.division-empty {
    border-color: rgba(203, 213, 225, .68);
    background:
        linear-gradient(
            145deg,
            rgba(255,255,255,.78),
            rgba(248,250,252,.68)
        );
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    box-shadow:
        0 18px 42px rgba(15, 23, 42, .06),
        0 0 30px rgba(96, 165, 250, .06),
        0 0 0 1px rgba(255,255,255,.72) inset;
    transition:
        transform .35s ease,
        box-shadow .35s ease,
        border-color .35s ease;
}

.division-empty:hover {
    transform: translateY(-5px);
    border-color: rgba(147, 197, 253, .68);
    box-shadow:
        0 24px 50px rgba(15, 23, 42, .09),
        0 0 35px rgba(96, 165, 250, .10);
}

.division-empty-icon {
    box-shadow:
        0 10px 25px rgba(37, 99, 235, .10),
        0 0 25px rgba(96, 165, 250, .10);
    transition:
        transform .35s ease,
        box-shadow .35s ease;
}

.division-empty:hover .division-empty-icon {
    transform: translateY(-3px) scale(1.04);
    box-shadow:
        0 14px 30px rgba(37, 99, 235, .14),
        0 0 30px rgba(96, 165, 250, .14);
}

@media (max-width: 768px) {

    .division-hero:hover,
    .division-card:hover,
    .division-info:hover,
    .division-empty:hover {
        transform: translateY(-4px);
    }

    .division-card:hover {
        transform: translateY(-6px);
    }

}

@media (max-width: 600px) {

    .division-card {
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    .division-card:hover {
        transform: translateY(-4px);
    }

}

@media (prefers-reduced-motion: reduce) {

    .division-hero,
    .division-info,
    .division-card,
    .division-empty,
    .division-icon,
    .division-info-icon,
    .division-empty-icon {
        transition: none !important;
        animation: none !important;
    }

    .division-card::before {
        display: none;
    }

    .division-hero:hover,
    .division-card:hover,
    .division-info:hover,
    .division-empty:hover {
        transform: none;
    }

}


/* PERBAIKAN NO. 5: status kuota */
.division-status.kuota-penuh {
    border-color: #fecaca;
    background: #fef2f2;
    color: #dc2626;
}

.division-card-jurusan {
    margin: 10px 0 0;
    color: #64748b;
    font-size: 12px;
    line-height: 1.6;
}

.division-card-jurusan strong {
    color: #334155;
}

.division-placement-note {
    margin-top: 14px;
    padding: 12px 14px;
    border: 1px solid #dbeafe;
    border-radius: 12px;
    background: #eff6ff;
    color: #1e40af;
    font-size: 13px;
    line-height: 1.6;
}

</style>


<div class="division-page">

    <div class="division-container">


        {{-- =====================================================
             BREADCRUMB
        ====================================================== --}}

        <div class="division-breadcrumb">

            <a href="{{ route('mahasiswa.dashboard') }}">
                Dashboard
            </a>

            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path d="m9 18 6-6-6-6"/>
            </svg>

            <span class="division-breadcrumb-current">
                Informasi Divisi
            </span>

        </div>


        {{-- =====================================================
             HERO
        ====================================================== --}}

        <section class="division-hero">

            <div class="division-hero-content">

                <div class="division-hero-label">

                    <span class="division-hero-dot"></span>

                    Program Magang

                </div>


                <h1 class="division-hero-title">
                    Temukan Divisi yang Tepat untukmu
                </h1>


                <p class="division-hero-description">
                    Kenali bidang, tugas, kualifikasi, dan status kuota
                    setiap divisi. Kamu tidak perlu memilih divisi:
                    penempatan ditentukan sesuai jurusanmu.
                </p>

            </div>

        </section>


        {{-- =====================================================
             INFORMATION NOTICE
        ====================================================== --}}

        <div class="division-info">

            <div class="division-info-icon">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <circle
                        cx="12"
                        cy="12"
                        r="9"
                    />

                    <path d="M12 11v5"/>

                    <path d="M12 8h.01"/>

                </svg>

            </div>


            <div>

                <div class="division-info-title">
                    Sebelum melakukan pendaftaran
                </div>


                <div class="division-info-text">
                    Pelajari terlebih dahulu informasi setiap divisi.
                    Klik <strong>Lihat Detail</strong> untuk melihat
                    tugas, kualifikasi, persyaratan, dan benefit
                    yang tersedia.
                </div>

            </div>

        </div>


        {{-- =====================================================
             SECTION HEADER
        ====================================================== --}}

        <div class="division-section-header">

            <div>

                <h2 class="division-section-title">
                    Divisi yang Tersedia
                </h2>

                <p class="division-section-subtitle">
                    Pilih divisi sesuai minat dan kemampuanmu.
                </p>

            </div>


            @if($divisions->count() > 0)

                <div class="division-count">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M3 21h18"/>

                        <path
                            d="M5 21V8l7-5 7 5v13"
                        />

                    </svg>

                    {{ $divisions->count() }}
                    divisi tersedia

                </div>

            @endif

        </div>


        {{-- =====================================================
             DIVISIONS
        ====================================================== --}}

        @if($divisions->count() > 0)

            <div class="division-grid">

                @foreach($divisions as $division)

                    <article class="division-card">

                        <div class="division-accent"></div>


                        <div class="division-card-body">


                            {{-- =================================================
                                 CARD TOP
                            ================================================== --}}

                            <div class="division-card-top">

                                <div class="division-card-heading">


                                    {{-- ICON --}}
                                    <div class="division-icon">

                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >

                                            <path d="M3 21h18"/>

                                            <path
                                                d="M5 21V8l7-5 7 5v13"
                                            />

                                            <path
                                                d="M9 21v-5h6v5"
                                            />

                                            <path
                                                d="M9 10h.01"
                                            />

                                            <path
                                                d="M15 10h.01"
                                            />

                                        </svg>

                                    </div>


                                    {{-- TITLE --}}
                                    <div class="division-card-title-wrap">

                                        <h3 class="division-card-title">
                                            {{ $division->name }}
                                        </h3>


                                        @if($division->category)

                                            <div class="division-card-category">
                                                {{ $division->category }}
                                            </div>

                                        @endif

                                    </div>

                                </div>


                                {{-- STATUS --}}
                                <span class="division-status {{ $division->isKuotaPenuh() ? 'kuota-penuh' : '' }}">

                                    <span class="division-status-dot"></span>

                                    {{ $division->kuotaLabel() }}

                                </span>

                            </div>


                            {{-- =================================================
                                 DESCRIPTION
                            ================================================== --}}

                            <p
                                class="
                                    division-card-description
                                    {{
                                        (
                                            !$division->hero_description &&
                                            !$division->program_description
                                        )
                                            ? 'empty'
                                            : ''
                                    }}
                                "
                            >

                                @if($division->hero_description)

                                    {{ $division->hero_description }}

                                @elseif($division->program_description)

                                    {{ $division->program_description }}

                                @else

                                    Informasi divisi belum tersedia.

                                @endif

                            </p>

                            @if($division->daftarJurusan())
                                <p class="division-card-jurusan">
                                    <strong>Jurusan yang sesuai:</strong>
                                    {{ implode(', ', $division->daftarJurusan()) }}
                                </p>
                            @endif


                            {{-- =================================================
                                 FOOTER
                            ================================================== --}}

                            <div class="division-card-footer">

                                <a
                                    href="{{
                                        route(
                                            'mahasiswa.divisi.detail',
                                            $division
                                        )
                                    }}"
                                    class="division-detail-link"
                                >

                                    Lihat Detail Divisi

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


                                <span class="division-detail-hint">
                                    Penempatan sesuai jurusan
                                </span>

                            </div>


                        </div>

                    </article>

                @endforeach

            </div>


        @else


            {{-- =================================================
                 EMPTY STATE
            ================================================== --}}

            <div class="division-empty">

                <div class="division-empty-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >

                        <path d="M3 21h18"/>

                        <path
                            d="M5 21V8l7-5 7 5v13"
                        />

                        <path
                            d="M9 21v-5h6v5"
                        />

                    </svg>

                </div>


                <h2 class="division-empty-title">
                    Belum Ada Divisi
                </h2>


                <p class="division-empty-description">
                    Saat ini belum ada divisi magang yang tersedia.
                    Silakan kembali lagi nanti.
                </p>

            </div>


        @endif


    </div>

</div>

@endsection