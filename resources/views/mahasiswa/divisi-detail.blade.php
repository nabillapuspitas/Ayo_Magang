@extends('layouts.mahasiswa')

@section('title', 'Detail Divisi - ' . $division->name)

@section('page-title', 'Detail Divisi')

@section('content')

<style>

/* =========================================================
   PREMIUM DIVISION DETAIL
========================================================= */

.detail-division-page {
    min-height: calc(100vh - 76px);
    padding: 32px 34px 60px;

    background:
        radial-gradient(
            circle at 0% 0%,
            rgba(37, 99, 235, .06),
            transparent 28%
        ),
        radial-gradient(
            circle at 100% 0%,
            rgba(79, 70, 229, .05),
            transparent 25%
        ),
        linear-gradient(
            180deg,
            #f8faff 0%,
            #f5f7fb 100%
        );
}

.detail-division-container {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
}


/* =========================================================
   BREADCRUMB
========================================================= */

.detail-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;

    margin-bottom: 20px;

    color: #94a3b8;

    font-size: 13px;
    font-weight: 600;
}

.detail-breadcrumb a {
    color: #64748b;
    text-decoration: none;

    transition: color .2s ease;
}

.detail-breadcrumb a:hover {
    color: #2563eb;
}

.detail-breadcrumb-current {
    max-width: 300px;

    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;

    color: #2563eb;
    font-weight: 700;
}

.detail-breadcrumb svg {
    width: 14px;
    height: 14px;

    flex-shrink: 0;

    color: #cbd5e1;
}


/* =========================================================
   TOP BAR
========================================================= */

.detail-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 16px;

    margin-bottom: 18px;
}

.detail-back {
    display: inline-flex;
    align-items: center;
    gap: 9px;

    min-height: 40px;

    padding: 0 14px;

    border: 1px solid #e2e8f0;
    border-radius: 11px;

    background: rgba(255, 255, 255, .9);

    color: #64748b;

    font-size: 13px;
    font-weight: 700;

    text-decoration: none;

    box-shadow:
        0 4px 12px rgba(15, 23, 42, .025);

    transition:
        color .2s ease,
        background .2s ease,
        border-color .2s ease,
        transform .2s ease;
}

.detail-back:hover {
    color: #2563eb;
    background: #ffffff;
    border-color: #bfdbfe;

    transform: translateX(-3px);
}

.detail-back svg {
    width: 16px;
    height: 16px;
}

.detail-available {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 8px 12px;

    border: 1px solid #bbf7d0;
    border-radius: 999px;

    background: #ecfdf5;

    color: #047857;

    font-size: 12px;
    font-weight: 800;
}

.detail-available-dot {
    width: 7px;
    height: 7px;

    border-radius: 50%;

    background: #10b981;

    box-shadow:
        0 0 0 4px rgba(16, 185, 129, .09);
}


/* =========================================================
   HERO
========================================================= */

.detail-hero {
    position: relative;
    overflow: hidden;

    min-height: 430px;

    border-radius: 26px;

    background:
        linear-gradient(
            135deg,
            #0f172a 0%,
            #172554 42%,
            #1d4ed8 100%
        );

    box-shadow:
        0 22px 50px rgba(15, 23, 42, .15);
}

.detail-hero::before {
    content: "";

    position: absolute;

    width: 480px;
    height: 480px;

    right: -190px;
    top: -260px;

    border-radius: 50%;

    background:
        rgba(96, 165, 250, .13);
}

.detail-hero::after {
    content: "";

    position: absolute;

    width: 310px;
    height: 310px;

    left: -160px;
    bottom: -210px;

    border-radius: 50%;

    background:
        rgba(129, 140, 248, .08);
}


/* HERO IMAGE */

.detail-hero-image {
    position: absolute;

    inset: 0;

    z-index: 1;
}

.detail-hero-image img {
    width: 100%;
    height: 100%;

    object-fit: cover;

    opacity: .32;

    mix-blend-mode: screen;
}

.detail-hero-overlay {
    position: absolute;

    inset: 0;

    z-index: 2;

    background:
        linear-gradient(
            90deg,
            rgba(15, 23, 42, .94) 0%,
            rgba(23, 37, 84, .78) 45%,
            rgba(29, 78, 216, .35) 100%
        );
}


/* HERO CONTENT */

.detail-hero-content {
    position: relative;

    z-index: 4;

    min-height: 430px;

    display: flex;
    flex-direction: column;
    justify-content: center;

    max-width: 850px;

    padding: 50px;
}

.detail-category {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    width: fit-content;

    margin-bottom: 15px;

    padding: 8px 12px;

    border: 1px solid rgba(255, 255, 255, .18);
    border-radius: 999px;

    background: rgba(255, 255, 255, .10);

    color: #dbeafe;

    font-size: 12px;
    font-weight: 800;

    letter-spacing: .07em;
    text-transform: uppercase;

    backdrop-filter: blur(12px);
}

.detail-category svg {
    width: 15px;
    height: 15px;
}

.detail-hero-title {
    margin: 0;

    color: #ffffff;

    font-size: clamp(34px, 4vw, 50px);
    line-height: 1.08;

    font-weight: 900;

    letter-spacing: -.045em;
}

.detail-hero-description {
    max-width: 720px;

    margin: 15px 0 0;

    color: rgba(255, 255, 255, .80);

    font-size: 15px;
    line-height: 1.8;
}

.detail-hero-actions {
    display: flex;
    align-items: center;
    gap: 10px;

    margin-top: 26px;
}


/* PRIMARY BUTTON */

.detail-primary-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    min-height: 45px;

    padding: 0 17px;

    border-radius: 12px;

    background: #ffffff;

    color: #1d4ed8;

    font-size: 13px;
    font-weight: 850;

    text-decoration: none;

    box-shadow:
        0 12px 28px rgba(15, 23, 42, .18);

    transition:
        transform .2s ease,
        background .2s ease,
        box-shadow .2s ease;
}

.detail-primary-button:hover {
    transform: translateY(-3px);

    background: #eff6ff;

    box-shadow:
        0 16px 34px rgba(15, 23, 42, .23);
}

.detail-primary-button svg {
    width: 15px;
    height: 15px;
}


/* SECONDARY BUTTON */

.detail-secondary-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    min-height: 45px;

    padding: 0 16px;

    border: 1px solid rgba(255, 255, 255, .20);
    border-radius: 12px;

    background: rgba(255, 255, 255, .08);

    color: rgba(255, 255, 255, .92);

    font-size: 13px;
    font-weight: 750;

    text-decoration: none;

    backdrop-filter: blur(12px);

    transition:
        background .2s ease,
        border-color .2s ease;
}

.detail-secondary-button:hover {
    background: rgba(255, 255, 255, .15);

    border-color: rgba(255, 255, 255, .28);

    color: #ffffff;
}


/* =========================================================
   QUICK INFORMATION
========================================================= */

.detail-quick-grid {
    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 15px;

    margin-top: 16px;
}

.detail-quick-card {
    display: flex;
    align-items: center;

    gap: 13px;

    min-height: 82px;

    padding: 15px;

    border: 1px solid #e2e8f0;
    border-radius: 16px;

    background: #ffffff;

    box-shadow:
        0 8px 24px rgba(15, 23, 42, .035);

    transition:
        transform .2s ease,
        box-shadow .2s ease;
}

.detail-quick-card:hover {
    transform: translateY(-2px);

    box-shadow:
        0 12px 28px rgba(15, 23, 42, .055);
}

.detail-quick-icon {
    width: 40px;
    height: 40px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    border-radius: 11px;

    background: #edf4ff;
    color: #2563eb;
}

.detail-quick-icon svg {
    width: 19px;
    height: 19px;
}

.detail-quick-label {
    color: #94a3b8;

    font-size: 11px;
    font-weight: 800;

    letter-spacing: .05em;
    text-transform: uppercase;
}

.detail-quick-value {
    margin-top: 4px;

    color: #334155;

    font-size: 14px;
    line-height: 1.4;

    font-weight: 850;
}


/* =========================================================
   CONTENT GRID
========================================================= */

.detail-content-grid {
    display: grid;

    grid-template-columns:
        minmax(0, 1.45fr)
        minmax(300px, .75fr);

    gap: 20px;

    margin-top: 20px;

    align-items: start;
}

.detail-content-column {
    display: flex;
    flex-direction: column;

    gap: 18px;
}


/* =========================================================
   CONTENT CARD
========================================================= */

.detail-card {
    overflow: hidden;

    border: 1px solid #e2e8f0;
    border-radius: 18px;

    background: #ffffff;

    box-shadow:
        0 9px 28px rgba(15, 23, 42, .035);

    transition:
        box-shadow .2s ease,
        transform .2s ease;
}

.detail-card:hover {
    box-shadow:
        0 14px 32px rgba(15, 23, 42, .055);
}

.detail-card-body {
    padding: 24px;
}

.detail-card-heading {
    display: flex;
    align-items: center;

    gap: 12px;

    margin-bottom: 18px;
}

.detail-card-icon {
    width: 43px;
    height: 43px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    border-radius: 12px;
}

.detail-card-icon.blue {
    background: #edf4ff;
    color: #2563eb;
}

.detail-card-icon.indigo {
    background: #eef2ff;
    color: #4f46e5;
}

.detail-card-icon.amber {
    background: #fffbeb;
    color: #d97706;
}

.detail-card-icon.green {
    background: #ecfdf5;
    color: #059669;
}

.detail-card-icon svg {
    width: 19px;
    height: 19px;
}

.detail-card-title {
    margin: 0;

    color: #172033;

    font-size: 17px;
    font-weight: 900;

    letter-spacing: -.02em;
}

.detail-card-subtitle {
    margin-top: 4px;

    color: #94a3b8;

    font-size: 12px;
}

.detail-program-description {
    color: #64748b;

    font-size: 14px;
    line-height: 1.9;

    white-space: pre-line;
}


/* =========================================================
   LIST
========================================================= */

.detail-list {
    display: flex;
    flex-direction: column;

    gap: 9px;

    margin: 0;
    padding: 0;

    list-style: none;
}

.detail-list li {
    display: flex;
    align-items: flex-start;

    gap: 10px;

    padding: 12px 13px;

    border: 1px solid #eef2f6;
    border-radius: 11px;

    background: #f8fafc;

    color: #64748b;

    font-size: 13px;
    line-height: 1.7;

    transition:
        background .2s ease,
        border-color .2s ease,
        transform .2s ease;
}

.detail-list li:hover {
    background: #f1f5f9;

    border-color: #e2e8f0;

    transform: translateX(2px);
}

.detail-list-check {
    width: 20px;
    height: 20px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    margin-top: 1px;

    border-radius: 50%;
}

.detail-list-check.blue {
    background: #dbeafe;
    color: #2563eb;
}

.detail-list-check.indigo {
    background: #e0e7ff;
    color: #4f46e5;
}

.detail-list-check.amber {
    background: #fef3c7;
    color: #d97706;
}

.detail-list-check.green {
    background: #d1fae5;
    color: #059669;
}

.detail-list-check svg {
    width: 11px;
    height: 11px;
}

.detail-empty {
    margin: 0;

    padding: 16px;

    border-radius: 11px;

    background: #f8fafc;

    color: #94a3b8;

    font-size: 13px;

    text-align: center;
}


/* =========================================================
   SIDEBAR
========================================================= */

.detail-side {
    position: sticky;

    top: 88px;
}

.detail-side-card {
    padding: 24px;
}

.detail-side-title {
    margin: 0;

    color: #172033;

    font-size: 17px;
    font-weight: 900;
}

.detail-side-description {
    margin: 8px 0 18px;

    color: #94a3b8;

    font-size: 13px;
    line-height: 1.75;
}

.detail-side-button {
    display: flex;
    align-items: center;
    justify-content: center;

    gap: 8px;

    width: 100%;

    min-height: 45px;

    border-radius: 12px;

    background:
        linear-gradient(
            135deg,
            #2563eb,
            #4f46e5
        );

    color: #ffffff;

    font-size: 13px;
    font-weight: 850;

    text-decoration: none;

    box-shadow:
        0 10px 23px rgba(37, 99, 235, .18);

    transition:
        transform .2s ease,
        box-shadow .2s ease;
}

.detail-side-button:hover {
    transform: translateY(-3px);

    box-shadow:
        0 15px 30px rgba(37, 99, 235, .25);
}

.detail-side-button svg {
    width: 15px;
    height: 15px;
}

.detail-side-note {
    display: flex;
    align-items: flex-start;

    gap: 8px;

    margin-top: 12px;

    padding: 12px;

    border-radius: 11px;

    background: #edf4ff;

    color: #1e40af;

    font-size: 11px;
    line-height: 1.7;
}

.detail-side-note svg {
    width: 15px;
    height: 15px;

    flex-shrink: 0;
}


/* =========================================================
   FINAL CTA
========================================================= */

.detail-final-cta {
    position: relative;

    overflow: hidden;

    margin-top: 20px;

    padding: 28px 30px;

    border-radius: 20px;

    background:
        linear-gradient(
            135deg,
            #172554,
            #1e40af 48%,
            #4f46e5
        );

    color: white;

    box-shadow:
        0 17px 38px rgba(37, 99, 235, .15);
}

.detail-final-cta::before {
    content: "";

    position: absolute;

    width: 280px;
    height: 280px;

    right: -110px;
    top: -160px;

    border-radius: 50%;

    background:
        rgba(255, 255, 255, .06);
}

.detail-final-cta::after {
    content: "";

    position: absolute;

    width: 130px;
    height: 130px;

    left: 35%;
    bottom: -100px;

    border-radius: 50%;

    background:
        rgba(255, 255, 255, .045);
}

.detail-final-content {
    position: relative;

    z-index: 2;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 25px;
}

.detail-final-title {
    margin: 0;

    font-size: 20px;
    font-weight: 900;

    letter-spacing: -.025em;
}

.detail-final-description {
    max-width: 720px;

    margin: 7px 0 0;

    color: rgba(255, 255, 255, .76);

    font-size: 13px;
    line-height: 1.7;
}

.detail-final-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 8px;

    flex-shrink: 0;

    min-height: 45px;

    padding: 0 17px;

    border-radius: 11px;

    background: #ffffff;

    color: #2563eb;

    font-size: 13px;
    font-weight: 850;

    text-decoration: none;

    transition:
        transform .2s ease,
        background .2s ease;
}

.detail-final-button:hover {
    transform: translateY(-3px);

    background: #eff6ff;
}

.detail-final-button svg {
    width: 15px;
    height: 15px;
}


/* =========================================================
   ANIMATION
========================================================= */

@keyframes detailFadeUp {

    from {
        opacity: 0;
        transform: translateY(10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }

}

.detail-hero,
.detail-quick-card,
.detail-card,
.detail-final-cta {
    animation:
        detailFadeUp .45s ease both;
}

.detail-quick-card:nth-child(2) {
    animation-delay: .05s;
}

.detail-quick-card:nth-child(3) {
    animation-delay: .10s;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1100px) {

    .detail-division-page {
        padding: 28px 25px 50px;
    }

    .detail-content-grid {
        grid-template-columns: 1fr;
    }

    .detail-side {
        position: static;
    }

}


@media (max-width: 800px) {

    .detail-quick-grid {
        grid-template-columns: 1fr;
    }

    .detail-final-content {
        align-items: flex-start;
        flex-direction: column;
    }

    .detail-final-button {
        width: 100%;
    }

}


@media (max-width: 700px) {

    .detail-division-page {
        padding: 23px 17px 45px;
    }

    .detail-hero {
        min-height: 430px;

        border-radius: 22px;
    }

    .detail-hero-content {
        min-height: 430px;

        padding: 35px 25px;
    }

    .detail-hero-title {
        font-size: 32px;
    }

    .detail-hero-description {
        font-size: 14px;
    }

    .detail-hero-actions {
        align-items: stretch;

        flex-direction: column;
    }

    .detail-primary-button,
    .detail-secondary-button {
        width: 100%;
    }

    .detail-card-body {
        padding: 21px;
    }

}


@media (max-width: 520px) {

    .detail-breadcrumb {
        font-size: 12px;
    }

    .detail-topbar {
        align-items: flex-start;

        flex-direction: column;
    }

    .detail-available {
        align-self: flex-start;
    }

    .detail-hero-content {
        padding: 30px 21px;
    }

    .detail-hero-title {
        font-size: 27px;
    }

    .detail-hero-description {
        font-size: 13px;
    }

    .detail-card-title {
        font-size: 16px;
    }

    .detail-program-description,
    .detail-list li {
        font-size: 13px;
    }

    .detail-final-cta {
        padding: 24px 21px;
    }

    .detail-final-title {
        font-size: 18px;
    }

}


/* =========================================================
   REDUCE MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .detail-hero,
    .detail-quick-card,
    .detail-card,
    .detail-final-cta {
        animation: none;
    }

    .detail-back,
    .detail-primary-button,
    .detail-secondary-button,
    .detail-side-button,
    .detail-final-button,
    .detail-quick-card,
    .detail-card {
        transition: none;
    }

}


/* =========================================================
   3D INTERACTIVE GLOWING CARD + GLASSMORPHISM
   UI ONLY — backend, routes, variables, and flow unchanged
========================================================= */

.detail-division-page {
    perspective: 1400px;
}

.detail-topbar,
.detail-hero,
.detail-quick-card,
.detail-card,
.detail-final-cta {
    transform-style: preserve-3d;
}

/* Glassmorphism cards */
.detail-quick-card,
.detail-card {
    position: relative;
    overflow: hidden;
    border-color: rgba(203, 213, 225, .72);
    background:
        linear-gradient(
            145deg,
            rgba(255,255,255,.82),
            rgba(248,250,252,.70)
        );
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    box-shadow:
        0 12px 30px rgba(15,23,42,.055),
        0 0 0 1px rgba(255,255,255,.75) inset;
    transition:
        transform .4s cubic-bezier(.2,.75,.25,1),
        box-shadow .4s ease,
        border-color .35s ease;
}

/* Moving shine */
.detail-quick-card::before,
.detail-card::before {
    content: "";
    position: absolute;
    z-index: 5;
    top: -45%;
    left: -75%;
    width: 42%;
    height: 190%;
    pointer-events: none;
    transform: rotate(23deg);
    background:
        linear-gradient(
            90deg,
            transparent,
            rgba(255,255,255,.72),
            transparent
        );
    opacity: 0;
    transition:
        left .7s ease,
        opacity .25s ease;
}

.detail-quick-card:hover::before,
.detail-card:hover::before {
    left: 130%;
    opacity: 1;
}

.detail-quick-card:hover {
    transform:
        translateY(-7px)
        rotateX(1deg)
        rotateY(-1deg);
    border-color: rgba(147,197,253,.72);
    box-shadow:
        0 22px 45px rgba(15,23,42,.10),
        0 0 34px rgba(96,165,250,.12),
        0 0 0 1px rgba(255,255,255,.82) inset;
}

.detail-card:hover {
    transform:
        translateY(-8px)
        rotateX(1deg)
        rotateY(-.8deg);
    border-color: rgba(147,197,253,.72);
    box-shadow:
        0 24px 50px rgba(15,23,42,.105),
        0 0 38px rgba(96,165,250,.13),
        0 0 0 1px rgba(255,255,255,.82) inset;
}

/* Inner content gets 3D depth */
.detail-card-body,
.detail-quick-icon,
.detail-quick-value,
.detail-quick-label {
    position: relative;
    z-index: 6;
}

.detail-card-body {
    transform-style: preserve-3d;
}

.detail-card-heading {
    transform: translateZ(12px);
}

.detail-card-icon {
    box-shadow:
        0 8px 20px rgba(37,99,235,.08),
        0 0 20px rgba(96,165,250,.07);
    transition:
        transform .35s cubic-bezier(.2,.75,.25,1),
        box-shadow .35s ease;
}

.detail-card:hover .detail-card-icon {
    transform:
        translateZ(22px)
        scale(1.05)
        rotate(-2deg);
    box-shadow:
        0 13px 28px rgba(37,99,235,.14),
        0 0 30px rgba(96,165,250,.14);
}

.detail-list li {
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(226,232,240,.58);
    background: rgba(248,250,252,.72);
    transition:
        transform .25s ease,
        background .25s ease,
        border-color .25s ease,
        box-shadow .25s ease;
}

.detail-list li:hover {
    transform:
        translateX(4px)
        translateZ(8px);
    background: rgba(239,246,255,.82);
    border-color: rgba(191,219,254,.78);
    box-shadow:
        0 7px 18px rgba(37,99,235,.07);
}

.detail-list-check {
    transition:
        transform .25s ease,
        box-shadow .25s ease;
}

.detail-list li:hover .detail-list-check {
    transform: scale(1.08);
    box-shadow:
        0 0 16px rgba(37,99,235,.12);
}

/* Hero glass / glow treatment */
.detail-hero {
    border: 1px solid rgba(147,197,253,.22);
    box-shadow:
        0 25px 60px rgba(15,23,42,.17),
        0 0 45px rgba(37,99,235,.10),
        0 0 0 1px rgba(255,255,255,.08) inset;
    transition:
        transform .45s cubic-bezier(.2,.75,.25,1),
        box-shadow .45s ease,
        border-color .35s ease;
}

.detail-hero::before {
    filter: blur(1px);
    animation: detailGlowFloat 7s ease-in-out infinite;
}

.detail-hero:hover {
    transform:
        translateY(-5px)
        rotateX(.6deg);
    border-color: rgba(147,197,253,.42);
    box-shadow:
        0 30px 70px rgba(15,23,42,.20),
        0 0 55px rgba(37,99,235,.15),
        0 0 0 1px rgba(255,255,255,.12) inset;
}

.detail-hero-content {
    transform: translateZ(24px);
}

.detail-category {
    box-shadow:
        0 8px 22px rgba(15,23,42,.10),
        0 0 20px rgba(147,197,253,.08);
    transition:
        transform .3s ease,
        background .3s ease,
        box-shadow .3s ease;
}

.detail-hero:hover .detail-category {
    transform: translateZ(14px);
    background: rgba(255,255,255,.14);
    box-shadow:
        0 10px 25px rgba(15,23,42,.13),
        0 0 28px rgba(147,197,253,.12);
}

.detail-hero-title {
    text-shadow:
        0 0 28px rgba(147,197,253,.13);
}

.detail-primary-button,
.detail-secondary-button,
.detail-back,
.detail-side-button,
.detail-final-button {
    transition:
        transform .3s cubic-bezier(.2,.75,.25,1),
        box-shadow .3s ease,
        background .3s ease,
        border-color .3s ease;
}

.detail-primary-button:hover,
.detail-secondary-button:hover,
.detail-side-button:hover,
.detail-final-button:hover {
    transform:
        translateY(-4px)
        translateZ(10px);
}

.detail-primary-button {
    box-shadow:
        0 12px 28px rgba(15,23,42,.18),
        0 0 24px rgba(147,197,253,.10);
}

.detail-primary-button:hover {
    box-shadow:
        0 18px 38px rgba(15,23,42,.24),
        0 0 30px rgba(147,197,253,.17);
}

.detail-side-button {
    position: relative;
    overflow: hidden;
}

.detail-side-button::before,
.detail-final-button::before,
.detail-primary-button::before {
    content: "";
    position: absolute;
    top: -60%;
    left: -90%;
    width: 45%;
    height: 220%;
    transform: rotate(22deg);
    background:
        linear-gradient(
            90deg,
            transparent,
            rgba(255,255,255,.55),
            transparent
        );
    opacity: 0;
    transition:
        left .65s ease,
        opacity .2s ease;
    pointer-events: none;
}

.detail-side-button:hover::before,
.detail-final-button:hover::before,
.detail-primary-button:hover::before {
    left: 130%;
    opacity: 1;
}

.detail-available {
    box-shadow:
        0 7px 18px rgba(16,185,129,.08),
        0 0 18px rgba(16,185,129,.07);
    transition:
        transform .3s ease,
        box-shadow .3s ease;
}

.detail-available:hover {
    transform: translateY(-2px) translateZ(8px);
    box-shadow:
        0 10px 23px rgba(16,185,129,.12),
        0 0 24px rgba(16,185,129,.11);
}

.detail-quick-icon {
    transition:
        transform .3s cubic-bezier(.2,.75,.25,1),
        box-shadow .3s ease;
}

.detail-quick-card:hover .detail-quick-icon {
    transform:
        translateZ(18px)
        scale(1.06)
        rotate(-2deg);
    box-shadow:
        0 10px 24px rgba(37,99,235,.12),
        0 0 25px rgba(96,165,250,.13);
}

/* Final CTA gets a stronger glow */
.detail-final-cta {
    border: 1px solid rgba(147,197,253,.18);
    box-shadow:
        0 20px 45px rgba(37,99,235,.16),
        0 0 42px rgba(37,99,235,.11),
        0 0 0 1px rgba(255,255,255,.06) inset;
    transition:
        transform .4s ease,
        box-shadow .4s ease;
}

.detail-final-cta:hover {
    transform: translateY(-5px);
    box-shadow:
        0 27px 58px rgba(37,99,235,.20),
        0 0 55px rgba(96,165,250,.15),
        0 0 0 1px rgba(255,255,255,.09) inset;
}

.detail-final-content {
    transform: translateZ(14px);
}

/* Soft floating glow */
@keyframes detailGlowFloat {
    0%, 100% {
        transform: translate3d(0, 0, 0);
    }

    50% {
        transform: translate3d(-14px, 10px, 0);
    }
}

/* Respect reduced-motion preference */
@media (prefers-reduced-motion: reduce) {
    .detail-hero::before {
        animation: none !important;
    }

    .detail-hero,
    .detail-card,
    .detail-quick-card,
    .detail-final-cta,
    .detail-card-icon,
    .detail-quick-icon,
    .detail-primary-button,
    .detail-secondary-button,
    .detail-side-button,
    .detail-final-button {
        transition: none !important;
    }

    .detail-card::before,
    .detail-quick-card::before,
    .detail-side-button::before,
    .detail-final-button::before,
    .detail-primary-button::before {
        display: none;
    }

    .detail-hero:hover,
    .detail-card:hover,
    .detail-quick-card:hover,
    .detail-final-cta:hover {
        transform: none;
    }
}

@media (max-width: 700px) {
    .detail-card:hover,
    .detail-quick-card:hover {
        transform: translateY(-5px);
    }

    .detail-hero:hover {
        transform: translateY(-3px);
    }
}

@media (max-width: 500px) {
    .detail-card:hover,
    .detail-quick-card:hover {
        transform: translateY(-3px);
    }

    .detail-hero:hover {
        transform: none;
    }
}


/* PERBAIKAN NO. 5 & 6 */
.detail-available.kuota-penuh {
    border-color: #fecaca !important;
    background: #fef2f2 !important;
    color: #dc2626 !important;
}

.detail-jurusan-box {
    margin-top: 14px;
    padding: 12px 14px;
    border: 1px solid #dbeafe;
    border-radius: 12px;
    background: #eff6ff;
    color: #1e3a8a;
    font-size: 13px;
    line-height: 1.6;
}

.detail-jurusan-list {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 8px;
}

.detail-jurusan-list span {
    padding: 3px 10px;
    border-radius: 999px;
    background: #ffffff;
    border: 1px solid #bfdbfe;
    font-size: 12px;
    font-weight: 600;
}

</style>


<div class="detail-division-page">

    <div class="detail-division-container">


        {{-- =====================================================
             BREADCRUMB
        ====================================================== --}}

        <div class="detail-breadcrumb">

            <a href="{{ route('mahasiswa.dashboard') }}">
                Dashboard
            </a>

            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
            >
                <path d="m9 18 6-6-6-6"/>
            </svg>

            <a href="{{ route('mahasiswa.divisi') }}">
                Informasi Divisi
            </a>

            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
            >
                <path d="m9 18 6-6-6-6"/>
            </svg>

            <span class="detail-breadcrumb-current">
                {{ $division->name }}
            </span>

        </div>


        {{-- =====================================================
             TOP BAR
        ====================================================== --}}

        <div class="detail-topbar">

            <a
                href="{{ route('mahasiswa.divisi') }}"
                class="detail-back"
            >

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M19 12H5"/>
                    <path d="m12 19-7-7 7-7"/>
                </svg>

                Kembali ke Informasi Divisi

            </a>


            <div class="detail-available {{ $division->isKuotaPenuh() ? 'kuota-penuh' : '' }}">

                <span class="detail-available-dot"></span>

                {{ $division->kuotaLabel() }}

            </div>

        </div>


        {{-- =====================================================
             HERO
        ====================================================== --}}

        <section class="detail-hero">

            @if($division->image)

                <div class="detail-hero-image">

                    <img
                        src="{{ asset('storage/' . $division->image) }}"
                        alt="{{ $division->name }}"
                    >

                </div>

            @endif


            <div class="detail-hero-overlay"></div>


            <div class="detail-hero-content">

                @if($division->category)

                    <div class="detail-category">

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

                        {{ $division->category }}

                    </div>

                @endif


                <h1 class="detail-hero-title">
                    {{ $division->name }}
                </h1>


                @if($division->hero_description)

                    <p class="detail-hero-description">
                        {{ $division->hero_description }}
                    </p>

                @endif


                <div class="detail-hero-actions">

                    <a
                        href="{{ route('mahasiswa.divisi.apply', $division) }}"
                        class="detail-primary-button"
                    >

                        Daftar Magang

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


                    <a
                        href="#informasi"
                        class="detail-secondary-button"
                    >
                        Lihat Informasi
                    </a>

                </div>

            </div>

        </section>


        {{-- =====================================================
             QUICK INFO
        ====================================================== --}}

        <div class="detail-quick-grid">


            {{-- STATUS --}}

            <div class="detail-quick-card">

                <div class="detail-quick-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="m5 12 4 4L19 6"/>
                    </svg>

                </div>

                <div>

                    <div class="detail-quick-label">
                        Status
                    </div>

                    <div class="detail-quick-value">
                        {{ $division->kuotaLabel() }}
                    </div>

                </div>

            </div>


            {{-- CATEGORY --}}

            <div class="detail-quick-card">

                <div
                    class="detail-quick-icon"
                    style="
                        background:#f3e8ff;
                        color:#7c3aed;
                    "
                >

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >

                        <path
                            d="M20 13V7a2 2 0 0 0-2-2h-6l-7 7 7 7 7-7"
                        />

                        <circle
                            cx="15"
                            cy="9"
                            r="1"
                        />

                    </svg>

                </div>

                <div>

                    <div class="detail-quick-label">
                        Bidang
                    </div>

                    <div class="detail-quick-value">
                        {{ $division->category ?: 'Umum' }}
                    </div>

                </div>

            </div>


            {{-- INFORMATION --}}

            <div class="detail-quick-card">

                <div
                    class="detail-quick-icon"
                    style="
                        background:#eef2ff;
                        color:#4f46e5;
                    "
                >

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

                        <path d="M12 11v5"/>

                        <path d="M12 8h.01"/>

                    </svg>

                </div>

                <div>

                    <div class="detail-quick-label">
                        Informasi
                    </div>

                    <div class="detail-quick-value">
                        Baca sebelum mendaftar
                    </div>

                </div>

            </div>


        </div>


        {{-- =====================================================
             MAIN INFORMATION
        ====================================================== --}}

        <div
            id="informasi"
            class="detail-content-grid"
        >


            {{-- =================================================
                 LEFT COLUMN
            ================================================== --}}

            <div class="detail-content-column">


                {{-- PROGRAM --}}

                @if($division->program_description)

                    <section class="detail-card">

                        <div class="detail-card-body">

                            <div class="detail-card-heading">

                                <div class="detail-card-icon blue">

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

                                    <h2 class="detail-card-title">
                                        Tentang Program Divisi
                                    </h2>

                                    <div class="detail-card-subtitle">
                                        Gambaran umum program magang
                                    </div>

                                </div>

                            </div>


                            <div class="detail-program-description">
                                {{ $division->program_description }}
                            </div>

                        </div>

                    </section>

                @endif


                {{-- TUGAS --}}

                <section class="detail-card">

                    <div class="detail-card-body">

                        <div class="detail-card-heading">

                            <div class="detail-card-icon blue">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >

                                    <path d="m5 12 4 4L19 6"/>

                                </svg>

                            </div>

                            <div>

                                <h2 class="detail-card-title">
                                    Tugas dan Tanggung Jawab
                                </h2>

                                <div class="detail-card-subtitle">
                                    Hal yang akan kamu kerjakan
                                </div>

                            </div>

                        </div>


                        @php

                            $duties = is_array($division->duties)
                                ? $division->duties
                                : (
                                    $division->duties
                                        ? [$division->duties]
                                        : []
                                );

                        @endphp


                        @if(count($duties) > 0)

                            <ul class="detail-list">

                                @foreach($duties as $duty)

                                    <li>

                                        <span class="detail-list-check blue">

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

                                        </span>

                                        <span>
                                            {{ $duty }}
                                        </span>

                                    </li>

                                @endforeach

                            </ul>

                        @else

                            <p class="detail-empty">
                                Belum ada informasi tugas untuk divisi ini.
                            </p>

                        @endif

                    </div>

                </section>


                {{-- KUALIFIKASI --}}

                <section class="detail-card">

                    <div class="detail-card-body">

                        <div class="detail-card-heading">

                            <div class="detail-card-icon indigo">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >

                                    <circle
                                        cx="12"
                                        cy="8"
                                        r="3"
                                    />

                                    <path d="M5 20a7 7 0 0 1 14 0"/>

                                </svg>

                            </div>

                            <div>

                                <h2 class="detail-card-title">
                                    Kualifikasi
                                </h2>

                                <div class="detail-card-subtitle">
                                    Kemampuan yang dibutuhkan
                                </div>

                            </div>

                        </div>


                        @php

                            $qualifications =
                                is_array($division->qualification)
                                    ? $division->qualification
                                    : (
                                        $division->qualification
                                            ? [$division->qualification]
                                            : []
                                    );

                        @endphp


                        @if(count($qualifications) > 0)

                            <ul class="detail-list">

                                @foreach($qualifications as $qualification)

                                    <li>

                                        <span class="detail-list-check indigo">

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

                                        </span>

                                        <span>
                                            {{ $qualification }}
                                        </span>

                                    </li>

                                @endforeach

                            </ul>

                        @else

                            <p class="detail-empty">
                                Belum ada informasi kualifikasi untuk divisi ini.
                            </p>

                        @endif

                    </div>

                </section>


            </div>


            {{-- =================================================
                 RIGHT COLUMN
            ================================================== --}}

            <aside class="detail-content-column detail-side">


                {{-- PERSYARATAN --}}

                <section class="detail-card">

                    <div class="detail-card-body">

                        <div class="detail-card-heading">

                            <div class="detail-card-icon amber">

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

                                <h2 class="detail-card-title">
                                    Persyaratan
                                </h2>

                                <div class="detail-card-subtitle">
                                    Pastikan kamu memenuhi ketentuan
                                </div>

                            </div>

                        </div>


                        @php

                            $requirements =
                                is_array($division->requirements)
                                    ? $division->requirements
                                    : (
                                        $division->requirements
                                            ? [$division->requirements]
                                            : []
                                    );

                        @endphp


                        @if(count($requirements) > 0)

                            <ul class="detail-list">

                                @foreach($requirements as $requirement)

                                    <li>

                                        <span class="detail-list-check amber">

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

                                        </span>

                                        <span>
                                            {{ $requirement }}
                                        </span>

                                    </li>

                                @endforeach

                            </ul>

                        @else

                            <p class="detail-empty">
                                Belum ada informasi persyaratan.
                            </p>

                        @endif

                    </div>

                </section>


                {{-- BENEFIT --}}

                <section class="detail-card">

                    <div class="detail-card-body">

                        <div class="detail-card-heading">

                            <div class="detail-card-icon green">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >

                                    <path d="M12 3v18"/>

                                    <path d="M5 7h14"/>

                                    <path d="M7 7c0 4 2 6 5 6s5-2 5-6"/>

                                    <path d="M7 17c0-4 2-6 5-6s5 2 5 6"/>

                                </svg>

                            </div>

                            <div>

                                <h2 class="detail-card-title">
                                    Benefit
                                </h2>

                                <div class="detail-card-subtitle">
                                    Hal yang bisa kamu dapatkan
                                </div>

                            </div>

                        </div>


                        @php

                            $benefits =
                                is_array($division->benefits)
                                    ? $division->benefits
                                    : (
                                        $division->benefits
                                            ? [$division->benefits]
                                            : []
                                    );

                        @endphp


                        @if(count($benefits) > 0)

                            <ul class="detail-list">

                                @foreach($benefits as $benefit)

                                    <li>

                                        <span class="detail-list-check green">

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

                                        </span>

                                        <span>
                                            {{ $benefit }}
                                        </span>

                                    </li>

                                @endforeach

                            </ul>

                        @else

                            <p class="detail-empty">
                                Belum ada informasi benefit.
                            </p>

                        @endif

                    </div>

                </section>


                {{-- QUICK APPLY --}}

                <section class="detail-card detail-side-card">

                    <h2 class="detail-side-title">
                        Penempatan sesuai jurusan
                    </h2>

                    <p class="detail-side-description">
                        Peserta tidak memilih divisi saat mendaftar.
                        Sistem menempatkan peserta ke divisi yang sesuai
                        dengan jurusannya. Jika kuota divisi penuh atau belum
                        ada yang sesuai, Sekretariat yang menetapkan penempatan.
                    </p>

                    <div class="detail-jurusan-box">
                        <strong>Jurusan yang sesuai untuk divisi ini:</strong>

                        @if($division->daftarJurusan())
                            <div class="detail-jurusan-list">
                                @foreach($division->daftarJurusan() as $jurusan)
                                    <span>{{ $jurusan }}</span>
                                @endforeach
                            </div>
                        @else
                            <div>Belum ditentukan.</div>
                        @endif

                        @if($user?->jurusan)
                            <div style="margin-top:8px;">
                                Jurusan kamu ({{ $user->jurusan }})
                                {{ $division->cocokDenganJurusan($user->jurusan) ? 'sesuai dengan divisi ini.' : 'tidak termasuk daftar di atas.' }}
                            </div>
                        @endif
                    </div>

                    <a
                        href="{{ route('mahasiswa.divisi.apply', $division) }}"
                        class="detail-side-button"
                    >

                        Mulai Pendaftaran Magang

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


                    <div class="detail-side-note">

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

                            <path d="M12 11v5"/>

                            <path d="M12 8h.01"/>

                        </svg>

                        <span>
                            Pastikan seluruh data dan dokumen
                            yang diperlukan sudah siap sebelum
                            mengirim pendaftaran.
                        </span>

                    </div>

                </section>


            </aside>

        </div>


        {{-- =====================================================
             FINAL CTA
        ====================================================== --}}

        <section class="detail-final-cta">

            <div class="detail-final-content">

                <div>

                    <h2 class="detail-final-title">
                        Tertarik magang di Diskominfo?
                    </h2>

                    <p class="detail-final-description">
                        Kirim pendaftaran magang. Divisi penempatan
                        ditentukan sesuai jurusanmu, atau oleh Sekretariat
                        bila kuota divisi yang sesuai sedang penuh.
                    </p>

                </div>


                <a
                    href="{{ route('mahasiswa.divisi.apply', $division) }}"
                    class="detail-final-button"
                >

                    Daftar Sekarang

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

        </section>

    </div>

</div>

@endsection