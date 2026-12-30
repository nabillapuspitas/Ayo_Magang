@extends('layouts.mahasiswa')

@section('title', 'Status Pendaftaran')

@section('page-title', 'Status Pendaftaran')

@section('content')


<style>
/* =========================================================
   PREMIUM STUDENT STATUS PAGE
   3D + GLOWING + GLASSMORPHISM
   UI/UX ONLY — BACKEND & BLADE FLOW TETAP
========================================================= */

.status-page {
    --blue: #2563eb;
    --indigo: #0F3D7A;
    --cyan: #38bdf8;
    --green: #059669;
    --red: #dc2626;
    --text: #172033;
    --muted: #64748b;
    --soft: #94a3b8;
    --line: rgba(226,232,240,.72);

    position: relative;
    min-height: calc(100vh - 76px);
    padding: 34px 36px 60px;
    overflow: hidden;
    isolation: isolate;

    background:
        radial-gradient(circle at 0% 0%, rgba(37,99,235,.10), transparent 28%),
        radial-gradient(circle at 100% 0%, rgba(15, 61, 122,.08), transparent 26%),
        radial-gradient(circle at 52% 100%, rgba(56,189,248,.055), transparent 31%),
        linear-gradient(180deg, #f8faff 0%, #f3f6fb 100%);
}

.status-page::before,
.status-page::after {
    content: "";
    position: absolute;
    z-index: -1;
    border-radius: 50%;
    pointer-events: none;
}

.status-page::before {
    width: 470px;
    height: 470px;
    top: -190px;
    right: -210px;
    background: radial-gradient(circle, rgba(37,99,235,.11), transparent 68%);
    animation: none;
}

.status-page::after {
    width: 390px;
    height: 390px;
    left: -230px;
    bottom: 20px;
    background: radial-gradient(circle, rgba(15, 61, 122,.075), transparent 68%);
    animation: none;
}

.status-container {
    position: relative;
    width: 100%;
    max-width: 1180px;
    margin: 0 auto;
}

/* =========================================================
   HEADER
========================================================= */

.status-header {
    margin-bottom: 23px;
    animation: statusFadeUp .5s cubic-bezier(.2,.7,.2,1) both;
}

.status-eyebrow {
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

.status-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--blue);
    box-shadow:
        0 0 0 5px rgba(37,99,235,.08),
        0 0 17px rgba(37,99,235,.34);
    animation: none;
}

.status-title {
    margin: 0;
    color: var(--text);
    font-size: 36px;
    line-height: 1.12;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.status-subtitle {
    max-width: 720px;
    margin: 9px 0 0;
    color: var(--muted);
    font-size: 14px;
    line-height: 1.75;
}

/* =========================================================
   ALERT
========================================================= */

.status-alert {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 18px;
    padding: 15px 17px;
    overflow: hidden;

    border: 1px solid rgba(110,231,183,.55);
    border-radius: 15px;

    background:
        linear-gradient(
            135deg,
            rgba(240,253,244,.94),
            rgba(255,255,255,.72)
        );

    color: #166534;
    font-size: 13px;
    line-height: 1.65;

    box-shadow:
        0 11px 27px rgba(15,23,42,.045),
        inset 0 1px 0 rgba(255,255,255,.95);

    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);

    animation: statusFadeUp .45s ease both;
}

.status-alert::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    top: -125px;
    right: -85px;
    border-radius: 50%;
    background: rgba(16,185,129,.08);
    pointer-events: none;
    display: none;
}

.status-alert-icon {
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
    color: #16a34a;
    box-shadow:
        0 7px 15px rgba(15,23,42,.045),
        inset 0 1px 0 rgba(255,255,255,.96);
}

.status-alert-icon svg {
    width: 16px;
    height: 16px;
}

/* =========================================================
   EMPTY STATE
========================================================= */

.status-empty {
    position: relative;
    overflow: hidden;

    border: 1px solid rgba(226,232,240,.78);
    border-radius: 21px;

    background:
        linear-gradient(
            135deg,
            rgba(255,255,255,.94),
            rgba(255,255,255,.72)
        );

    box-shadow:
        0 17px 24px rgba(15,23,42,.06),
        inset 0 1px 0 rgba(255,255,255,.96);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    animation: statusFadeUp .55s cubic-bezier(.2,.7,.2,1) both;
}

.status-empty::before {
    content: "";
    position: absolute;
    width: 280px;
    height: 280px;
    top: -180px;
    right: -90px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(37,99,235,.09), transparent 68%);
    display: none;
}

.status-empty-inner {
    position: relative;
    z-index: 1;
    padding: 88px 25px;
    text-align: center;
}

.status-empty-icon {
    position: relative;
    width: 76px;
    height: 76px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;

    border: 1px solid rgba(147,197,253,.32);
    border-radius: 21px;

    background:
        linear-gradient(145deg,#edf4ff,#DBEAFE);

    color: var(--blue);

    box-shadow:
        0 17px 30px rgba(37,99,235,.10),
        0 0 25px rgba(37,99,235,.045),
        inset 0 1px 0 rgba(255,255,255,.96);

    transform-style: preserve-3d;
    transition: transform .3s ease, box-shadow .3s ease;
}

.status-empty:hover .status-empty-icon {
    transform: translateY(-2px) rotateX(4deg) rotateY(-4deg) translateZ(15px);
    box-shadow:
        0 22px 37px rgba(37,99,235,.13),
        0 0 31px rgba(37,99,235,.07),
        inset 0 1px 0 rgba(255,255,255,1);
}

.status-empty-icon svg {
    width: 31px;
    height: 31px;
}

.status-empty-title {
    margin: 0;
    color: var(--text);
    font-size: 20px;
    font-weight: 700;
}

.status-empty-description {
    max-width: 520px;
    margin: 9px auto 0;
    color: var(--soft);
    font-size: 13px;
    line-height: 1.8;
}

.status-empty-button,
.status-primary-button {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 43px;
    padding: 0 17px;
    overflow: hidden;

    border: 0;
    border-radius: 11px;

    background:
        var(--ds-gradient);

    color: #fff;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;

    box-shadow:
        0 9px 19px rgba(37,99,235,.18);

    transform-style: preserve-3d;

    transition:
        transform .22s ease,
        box-shadow .22s ease,
        filter .22s ease;
}

.status-empty-button::after,
.status-primary-button::after {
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

.status-empty-button:hover::after,
.status-primary-button:hover::after {
    left: 135%;
}

.status-empty-button {
    margin-top: 20px;
}

.status-empty-button:hover,
.status-primary-button:hover {
    transform: translateY(-2px) translateZ(9px);
    filter: brightness(1.05);
    box-shadow:
        0 14px 28px rgba(37,99,235,.25),
        0 0 22px rgba(37,99,235,.08);
}

.status-empty-button svg,
.status-primary-button svg {
    width: 15px;
    height: 15px;
}

/* =========================================================
   SUMMARY
========================================================= */

.status-summary {
    display: grid;
    grid-template-columns: 1.25fr 1fr 1fr;
    gap: 15px;
    margin-bottom: 19px;
}

.status-summary-card {
    position: relative;
    overflow: hidden;
    min-height: 142px;
    padding: 19px;

    border: 1px solid rgba(226,232,240,.78);
    border-radius: 18px;

    background:
        linear-gradient(
            135deg,
            rgba(255,255,255,.94),
            rgba(255,255,255,.70)
        );

    box-shadow:
        0 9px 27px rgba(15,23,42,.04),
        inset 0 1px 0 rgba(255,255,255,.95);

    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);

    transform-style: preserve-3d;

    transition:
        transform .28s cubic-bezier(.2,.75,.25,1),
        box-shadow .28s ease,
        border-color .28s ease;
}

.status-summary-card:hover {
    transform:
        perspective(950px)
        translateY(-2px)
        rotateX(1.5deg)
        rotateY(-1deg);

    border-color: rgba(147,197,253,.60);

    box-shadow:
        0 18px 38px rgba(15,23,42,.075),
        0 0 23px rgba(37,99,235,.035),
        inset 0 1px 0 rgba(255,255,255,1);
}

.status-summary-card.active {
    border-color: rgba(147,197,253,.54);
    background:
        radial-gradient(circle at 90% 0%, rgba(96,165,250,.09), transparent 32%),
        linear-gradient(135deg,rgba(241,246,255,.95),rgba(255,255,255,.75));
}

.status-summary-card::after {
    content: "";
    position: absolute;
    width: 150px;
    height: 150px;
    right: -75px;
    top: -77px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(37,99,235,.065), transparent 68%);
    pointer-events: none;
    display: none;
}

.status-summary-icon {
    position: relative;
    z-index: 2;
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;

    border: 1px solid rgba(147,197,253,.27);
    border-radius: 12px;

    background:
        linear-gradient(145deg,#edf4ff,#dbeafe);

    color: var(--blue);

    box-shadow:
        0 8px 17px rgba(37,99,235,.07),
        inset 0 1px 0 rgba(255,255,255,.96);

    transform: translateZ(14px);
    transition: transform .25s ease, box-shadow .25s ease;
}

.status-summary-card:hover .status-summary-icon {
    transform: translateZ(24px) translateY(-2px);
    box-shadow:
        0 13px 24px rgba(37,99,235,.11),
        0 0 18px rgba(37,99,235,.04);
}

.status-summary-icon.green {
    border-color: rgba(110,231,183,.30);
    background: linear-gradient(145deg,#ecfdf5,#d1fae5);
    color: #059669;
}

.status-summary-icon.purple {
    border-color: rgba(196,181,253,.30);
    background: linear-gradient(145deg,#EFF6FF,#DBEAFE);
    color: #0F3D7A;
}

.status-summary-icon.finished {
    border-color: rgba(147,197,253,.34);
    background: linear-gradient(145deg,#eff6ff,#dbeafe);
    color: #2563eb;
}

.status-pill.finished {
    border-color: rgba(147,197,253,.34);
    background: rgba(239,246,255,.92);
    color: #1d4ed8;
}

.status-summary-icon svg {
    width: 19px;
    height: 19px;
}

.status-summary-label {
    position: relative;
    z-index: 2;
    margin-top: 16px;
    color: var(--soft);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}

.status-summary-value {
    position: relative;
    z-index: 2;
    margin-top: 5px;
    color: var(--text);
    font-size: 17px;
    line-height: 1.45;
    font-weight: 700;
    letter-spacing: -.02em;
}

.status-pill {
    position: absolute;
    z-index: 3;
    top: 17px;
    right: 17px;
    display: inline-flex;
    align-items: center;
    padding: 6px 9px;
    border: 1px solid rgba(251,191,36,.20);
    border-radius: 999px;

    background: rgba(255,247,214,.90);
    color: #a16207;

    font-size: 11px;
    font-weight: 700;
    letter-spacing: .05em;
    text-transform: uppercase;

    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.85);
}

.status-pill.accepted {
    border-color: rgba(110,231,183,.28);
    background: rgba(236,253,245,.92);
    color: #047857;
}

.status-pill.rejected {
    border-color: rgba(252,165,165,.30);
    background: rgba(254,242,242,.92);
    color: #b91c1c;
}

/* =========================================================
   MAIN GRID / CARDS
========================================================= */

.status-grid {
    display: grid;
    grid-template-columns: minmax(0,1.45fr) minmax(300px,.75fr);
    gap: 19px;
    align-items: start;
}

.status-card {
    position: relative;
    overflow: hidden;
    margin-bottom: 18px;

    border: 1px solid rgba(226,232,240,.78);
    border-radius: 19px;

    background:
        linear-gradient(
            135deg,
            rgba(255,255,255,.94),
            rgba(255,255,255,.70)
        );

    box-shadow:
        0 10px 29px rgba(15,23,42,.04),
        inset 0 1px 0 rgba(255,255,255,.95);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    transform-style: preserve-3d;
    transition:
        transform .26s ease,
        box-shadow .26s ease,
        border-color .26s ease;
}

.status-card:hover {
    border-color: rgba(203,213,225,.90);
    box-shadow:
        0 16px 35px rgba(15,23,42,.06),
        0 0 19px rgba(37,99,235,.025),
        inset 0 1px 0 rgba(255,255,255,1);
}

.status-card-header {
    position: relative;
    z-index: 1;
    padding: 21px 22px;

    border-bottom: 1px solid rgba(237,241,245,.88);

    background:
        linear-gradient(
            180deg,
            rgba(255,255,255,.90),
            rgba(250,252,255,.72)
        );

    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.95);
}

.status-card-title {
    margin: 0;
    color: var(--text);
    font-size: 15px;
    font-weight: 700;
}

.status-card-description {
    margin: 5px 0 0;
    color: var(--soft);
    font-size: 11px;
    line-height: 1.7;
}

.status-card-body {
    position: relative;
    z-index: 1;
    padding: 22px;
}

/* =========================================================
   CURRENT STATUS HERO
========================================================= */

.status-hero {
    position: relative;
    overflow: hidden;
    margin-bottom: 24px;
    padding: 19px;

    border: 1px solid rgba(191,219,254,.75);
    border-radius: 15px;

    background:
        radial-gradient(circle at 90% 0%, rgba(96,165,250,.10), transparent 32%),
        linear-gradient(135deg,rgba(239,246,255,.95),rgba(255,255,255,.76));

    box-shadow:
        0 9px 21px rgba(37,99,235,.035),
        inset 0 1px 0 rgba(255,255,255,.95);

    transform-style: preserve-3d;

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        border-color .25s ease;
}

.status-hero:hover {
    transform: translateY(-2px) translateZ(7px);
    border-color: rgba(147,197,253,.85);
    box-shadow:
        0 15px 28px rgba(37,99,235,.065),
        0 0 20px rgba(37,99,235,.035),
        inset 0 1px 0 rgba(255,255,255,1);
}

.status-hero::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    top: -95px;
    right: -84px;
    border-radius: 50%;
    background: radial-gradient(circle,rgba(37,99,235,.075),transparent 68%);
    display: none;
}

.status-hero-row {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: flex-start;
    gap: 14px;
}

.status-hero-icon {
    width: 49px;
    height: 49px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;

    border: 1px solid rgba(147,197,253,.32);
    border-radius: 13px;

    background:
        linear-gradient(145deg,#dbeafe,#bfdbfe);

    color: var(--blue);

    box-shadow:
        0 10px 20px rgba(37,99,235,.09),
        inset 0 1px 0 rgba(255,255,255,.9);

    transform: translateZ(15px);
}

.status-hero-icon.accepted {
    border-color: rgba(110,231,183,.30);
    background: linear-gradient(145deg,#dcfce7,#bbf7d0);
    color: #059669;
}

.status-hero-icon.rejected {
    border-color: rgba(252,165,165,.32);
    background: linear-gradient(145deg,#fee2e2,#fecaca);
    color: #dc2626;
}

.status-hero-icon.finished {
    border-color: rgba(147,197,253,.34);
    background: linear-gradient(145deg,#eff6ff,#dbeafe);
    color: #2563eb;
}

.status-hero-icon svg {
    width: 22px;
    height: 22px;
}

.status-hero-label {
    color: #8b95a5;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .07em;
    text-transform: uppercase;
}

.status-hero-title {
    margin-top: 4px;
    color: var(--text);
    font-size: 21px;
    line-height: 1.3;
    font-weight: 700;
}

.status-hero-description {
    max-width: 650px;
    margin-top: 6px;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.75;
}

/* =========================================================
   TIMELINE
========================================================= */

.status-timeline {
    position: relative;
    padding: 4px 0;
}

.status-step {
    position: relative;
    display: grid;
    grid-template-columns: 50px minmax(0,1fr);
    min-height: 105px;
}

.status-step:last-child {
    min-height: 72px;
}

.status-step-left {
    position: relative;
    display: flex;
    justify-content: center;
}

.status-step-line {
    position: absolute;
    top: 42px;
    bottom: -3px;
    width: 2px;
    background: #e5eaf1;
    transition: background .25s ease;
}

.status-step.completed .status-step-line {
    background: linear-gradient(180deg,#bcd2ef,#d8e4f4);
}

.status-step-dot {
    position: relative;
    z-index: 3;
    width: 39px;
    height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;

    border: 1px solid rgba(226,232,240,.85);
    border-radius: 50%;

    background:
        linear-gradient(145deg,#f8fafc,#eef2f7);

    color: #a4adba;

    box-shadow:
        0 0 0 5px #fff,
        0 7px 15px rgba(15,23,42,.035);

    transform-style: preserve-3d;
    transition:
        transform .25s ease,
        box-shadow .25s ease,
        background .25s ease;
}

.status-step:hover .status-step-dot {
    transform: translateZ(9px) scale(1.035);
}

.status-step.completed .status-step-dot {
    border-color: rgba(110,231,183,.40);
    background: linear-gradient(145deg,#059669,#10b981);
    color: #fff;
    box-shadow:
        0 0 0 5px #fff,
        0 8px 18px rgba(5,150,105,.15);
}

.status-step.current .status-step-dot {
    border-color: rgba(147,197,253,.35);
    background: var(--ds-gradient);
    color: #fff;
    box-shadow:
        0 0 0 5px #fff,
        0 9px 22px rgba(37,99,235,.22),
        0 0 20px rgba(37,99,235,.10);

    animation: none;
}

.status-step.rejected .status-step-dot {
    border-color: rgba(252,165,165,.40);
    background: linear-gradient(145deg,#dc2626,#ef4444);
    color: #fff;
    box-shadow:
        0 0 0 5px #fff,
        0 8px 18px rgba(220,38,38,.15);
}

.status-step-dot svg {
    width: 17px;
    height: 17px;
}

@keyframes statusPulse {
    0%,100% {
        box-shadow:
            0 0 0 5px #fff,
            0 9px 22px rgba(37,99,235,.18),
            0 0 15px rgba(37,99,235,.05);
    }
    50% {
        box-shadow:
            0 0 0 8px rgba(37,99,235,.07),
            0 11px 27px rgba(37,99,235,.24),
            0 0 23px rgba(37,99,235,.10);
    }
}

.status-step-content {
    padding: 1px 0 22px 15px;
}

.status-step-title {
    color: #202938;
    font-size: 12px;
    line-height: 1.45;
    font-weight: 700;
    transition: color .2s ease;
}

.status-step.current .status-step-title {
    color: var(--blue);
}

.status-step.pending .status-step-title {
    color: #a1a9b5;
}

.status-step-description {
    margin-top: 5px;
    color: #7c8596;
    font-size: 12px;
    line-height: 1.75;
}

.status-step.pending .status-step-description {
    color: #aeb5c0;
}

.status-step-date {
    display: inline-flex;
    align-items: center;
    margin-top: 8px;
    padding: 5px 8px;
    border: 1px solid rgba(110,231,183,.24);
    border-radius: 7px;

    background: rgba(236,253,245,.88);
    color: #047857;

    font-size: 11px;
    font-weight: 700;

    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.85);
}

.status-step-current {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 8px;
    color: var(--blue);
    font-size: 12px;
    font-weight: 700;
}

.status-step-current::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--blue);
    box-shadow: 0 0 10px rgba(37,99,235,.48);
    animation: none;
}

/* =========================================================
   DETAILS
========================================================= */

.status-detail-list {
    display: flex;
    flex-direction: column;
}

.status-detail-item {
    padding: 14px 0;
    border-bottom: 1px solid rgba(237,241,245,.90);
    transition:
        padding-left .2s ease,
        border-color .2s ease;
}

.status-detail-item:hover {
    padding-left: 5px;
}

.status-detail-item:first-child {
    padding-top: 0;
}

.status-detail-item:last-child {
    padding-bottom: 0;
    border-bottom: 0;
}

.status-detail-label {
    color: var(--soft);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
}

.status-detail-value {
    margin-top: 5px;
    color: #344054;
    font-size: 11px;
    line-height: 1.65;
    font-weight: 700;
    word-break: break-word;
}

.status-detail-secondary {
    margin-top: 4px;
    color: var(--soft);
    font-size: 12px;
}

/* =========================================================
   DOCUMENT
========================================================= */

.status-section {
    margin-top: 20px;
    padding-top: 19px;
    border-top: 1px solid rgba(237,241,245,.90);
}

.status-section-label {
    color: var(--soft);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
}

.status-document {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 10px;
    padding: 13px;
    overflow: hidden;

    border: 1px solid rgba(226,232,240,.85);
    border-radius: 13px;

    background:
        linear-gradient(
            135deg,
            rgba(250,251,252,.95),
            rgba(255,255,255,.75)
        );

    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.95);

    transform-style: preserve-3d;

    transition:
        transform .23s ease,
        border-color .23s ease,
        background .23s ease,
        box-shadow .23s ease;
}

.status-document:hover {
    transform: translateY(-2px) translateZ(6px);
    border-color: rgba(147,197,253,.68);
    background:
        linear-gradient(
            135deg,
            rgba(247,250,255,.98),
            rgba(255,255,255,.80)
        );
    box-shadow:
        0 11px 22px rgba(37,99,235,.055),
        inset 0 1px 0 rgba(255,255,255,1);
}

.status-document-icon {
    position: relative;
    width: 41px;
    height: 41px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;

    border: 1px solid rgba(147,197,253,.28);
    border-radius: 10px;

    background:
        linear-gradient(145deg,#edf4ff,#dbeafe);

    color: var(--blue);

    box-shadow:
        0 8px 16px rgba(37,99,235,.065),
        inset 0 1px 0 rgba(255,255,255,.95);

    transform: translateZ(12px);
}

.status-document-icon svg {
    width: 19px;
    height: 19px;
}

.status-document-name {
    color: #344054;
    font-size: 12px;
    font-weight: 700;
}

.status-document-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 4px;
    color: var(--blue);
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.status-document-link:hover {
    text-decoration: underline;
}

.status-document-link svg {
    width: 12px;
    height: 12px;
}

/* =========================================================
   ADMIN NOTE
========================================================= */

.status-note {
    position: relative;
    margin-top: 2px;
    padding: 15px 16px 15px 19px;

    border: 1px solid rgba(226,232,240,.85);
    border-radius: 12px;

    background:
        linear-gradient(
            135deg,
            rgba(248,250,252,.96),
            rgba(245,247,250,.80)
        );

    color: #475569;
    font-size: 12px;
    line-height: 1.85;

    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.9);

    transition:
        transform .22s ease,
        box-shadow .22s ease,
        border-color .22s ease;
}

.status-note:hover {
    transform: translateY(-2px) translateZ(5px);
    border-color: rgba(203,213,225,.95);
    box-shadow:
        0 9px 18px rgba(15,23,42,.04),
        inset 0 1px 0 rgba(255,255,255,1);
}

.status-note::before {
    content: "";
    position: absolute;
    top: 11px;
    bottom: 11px;
    left: 0;
    width: 3px;
    border-radius: 3px;
    background: var(--ds-gradient);
    box-shadow: 0 0 11px rgba(37,99,235,.13);
}

/* =========================================================
   ACTION
========================================================= */

.status-action {
    display: flex;
    justify-content: flex-end;
    margin-top: 21px;
    padding-top: 19px;
    border-top: 1px solid rgba(237,241,245,.90);
}

.status-primary-button {
    min-height: 43px;
    padding: 0 17px;
}

/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes statusFadeUp {
    from {
        opacity: 0;
        transform: translateY(16px) scale(.99);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes statusPulseDot {
    0%,100% {
        transform: scale(1);
        opacity: 1;
    }
    50% {
        transform: scale(1.18);
        opacity: .72;
    }
}

@keyframes statusAmbientFloat {
    0%,100% {
        transform: translate3d(0,0,0) scale(1);
    }
    50% {
        transform: translate3d(0,-18px,0) scale(1.04);
    }
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 980px) {
    .status-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 760px) {
    .status-page {
        padding: 28px 22px 50px;
    }

    .status-title {
        font-size: 30px;
    }

    .status-summary {
        grid-template-columns: 1fr;
    }

    .status-summary-card {
        min-height: 120px;
    }
}

@media (max-width: 560px) {
    .status-page {
        padding: 23px 14px 45px;
    }

    .status-title {
        font-size: 27px;
    }

    .status-subtitle {
        font-size: 12px;
    }

    .status-card-header,
    .status-card-body {
        padding: 17px;
    }

    .status-hero {
        padding: 16px;
    }

    .status-hero-row {
        gap: 11px;
    }

    .status-hero-icon {
        width: 43px;
        height: 43px;
    }

    .status-hero-title {
        font-size: 18px;
    }

    .status-step {
        grid-template-columns: 43px minmax(0,1fr);
    }

    .status-step-dot {
        width: 35px;
        height: 35px;
    }

    .status-step-line {
        top: 38px;
    }

    .status-step-content {
        padding-left: 10px;
    }

    .status-action {
        justify-content: stretch;
    }

    .status-primary-button {
        width: 100%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .status-page::before,
    .status-page::after,
    .status-header,
    .status-alert,
    .status-empty,
    .status-step.current .status-step-dot,
    .status-step-current::before {
        animation: none !important;
    }

    .status-summary-card,
    .status-card,
    .status-hero,
    .status-empty-icon,
    .status-empty-button,
    .status-primary-button,
    .status-document,
    .status-note {
        transition: none !important;
    }
}


/* =========================================================
   PAGE LOAD / ENTRY — DISESUAIKAN
   UI ONLY — backend, route, Blade condition, dan alur tetap.
========================================================= */

.status-header {
    animation: statusPageEnter .60s cubic-bezier(.2,.75,.25,1) both;
}

.status-alert {
    animation: statusPageEnter .52s cubic-bezier(.2,.75,.25,1) .06s both;
}

.status-empty {
    animation: statusPageEnter .58s cubic-bezier(.2,.75,.25,1) .08s both;
}

.status-summary {
    animation: statusPageEnter .62s cubic-bezier(.2,.75,.25,1) .08s both;
}

.status-summary-card:nth-child(1) {
    animation: statusCardEnter .56s cubic-bezier(.2,.75,.25,1) .12s both;
}

.status-summary-card:nth-child(2) {
    animation: statusCardEnter .56s cubic-bezier(.2,.75,.25,1) .18s both;
}

.status-summary-card:nth-child(3) {
    animation: statusCardEnter .56s cubic-bezier(.2,.75,.25,1) .24s both;
}

.status-grid > div > .status-card:first-child {
    animation: statusCardEnter .62s cubic-bezier(.2,.75,.25,1) .28s both;
}

.status-grid > div > .status-card:not(:first-child) {
    animation: statusCardEnter .62s cubic-bezier(.2,.75,.25,1) .34s both;
}

@keyframes statusPageEnter {
    from {
        opacity: 0;
        transform: translateY(14px) scale(.992);
        filter: blur(1.5px);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
        filter: blur(0);
    }
}

@keyframes statusCardEnter {
    from {
        opacity: 0;
        transform: translateY(17px) scale(.986);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Jangan mengganggu efek hover 3D setelah halaman selesai load. */
@media (hover:hover) {
    .status-summary-card,
    .status-card,
    .status-hero,
    .status-empty-icon,
    .status-document,
    .status-note {
        transform-style: preserve-3d;
    }
}

@media (max-width: 760px) {
    .status-header {
        animation-duration: .52s;
    }

    .status-alert,
    .status-empty,
    .status-summary,
    .status-summary-card,
    .status-grid > div > .status-card:first-child,
    .status-grid > div > .status-card:not(:first-child) {
        animation-duration: .48s;
    }
}

@media (prefers-reduced-motion: reduce) {
    .status-header,
    .status-alert,
    .status-empty,
    .status-summary,
    .status-summary-card,
    .status-grid > div > .status-card:first-child,
    .status-grid > div > .status-card:not(:first-child) {
        animation: none !important;
        opacity: 1 !important;
        transform: none !important;
        filter: none !important;
    }
}


/* =========================================================
   PERLU PERBAIKAN
========================================================= */

.status-summary-card.repair {
    border-color: rgba(251,191,36,.38);
    background:
        radial-gradient(circle at 90% 0%, rgba(251,191,36,.10), transparent 32%),
        linear-gradient(135deg,rgba(255,251,235,.95),rgba(255,255,255,.75));
}

.status-summary-icon.repair,
.status-hero-icon.repair {
    border-color: rgba(251,191,36,.38);
    background: linear-gradient(145deg,#fef3c7,#fde68a);
    color: #b45309;
}

.status-pill.repair {
    border-color: rgba(251,191,36,.30);
    background: rgba(255,251,235,.94);
    color: #b45309;
}

.status-repair-box {
    margin-top: 18px;
    padding: 18px;
    border: 1px solid rgba(251,191,36,.38);
    border-radius: 15px;
    background:
        radial-gradient(circle at 100% 0%, rgba(251,191,36,.10), transparent 30%),
        linear-gradient(135deg,rgba(255,251,235,.96),rgba(255,255,255,.82));
}

.status-repair-title {
    margin: 0;
    color: #92400e;
    font-size: 14px;
    font-weight: 700;
}

.status-repair-description {
    margin: 7px 0 0;
    color: #9a6a1c;
    font-size: 11px;
    line-height: 1.75;
}

.status-repair-form {
    margin-top: 15px;
}

.status-upload-label {
    display: block;
    margin-bottom: 8px;
    color: #6b4b12;
    font-size: 12px;
    font-weight: 700;
}

.status-upload-input {
    width: 100%;
    padding: 11px;
    border: 1px dashed rgba(180,83,9,.38);
    border-radius: 10px;
    background: rgba(255,255,255,.78);
    color: #475569;
    font-size: 11px;
}

.status-upload-hint {
    margin-top: 8px;
    color: #9a6a1c;
    font-size: 12px;
    line-height: 1.65;
}

.status-field-error {
    margin-top: 8px;
    color: #b91c1c;
    font-size: 12px;
    font-weight: 700;
}

</style>



<div class="status-page">

    <div class="status-container">


        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <header class="status-header">

            <div class="status-eyebrow">

                <span class="status-eyebrow-dot"></span>

                Monitoring Pendaftaran

            </div>


            <h1 class="status-title">
                Status Pendaftaran
            </h1>


            <p class="status-subtitle">

                Pantau perjalanan pendaftaran magang Anda,
                mulai dari pengiriman berkas hingga hasil
                verifikasi oleh admin.

            </p>

        </header>



        {{-- =====================================================
             SUCCESS
        ====================================================== --}}

        @if(session('success'))

            <div class="status-alert">

                <div class="status-alert-icon">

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
                    {{ session('success') }}
                </div>

            </div>

        @endif



        {{-- =====================================================
             BELUM ADA PENDAFTARAN
        ====================================================== --}}

        @if(!$pendaftaran)

            <section class="status-empty">

                <div class="status-empty-inner">


                    <div class="status-empty-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >

                            <rect
                                x="4"
                                y="3"
                                width="16"
                                height="18"
                                rx="2"
                            />

                            <path d="M8 7h8"/>
                            <path d="M8 11h8"/>
                            <path d="M8 15h5"/>

                        </svg>

                    </div>


                    <h2 class="status-empty-title">
                        Belum Ada Pendaftaran
                    </h2>


                    <p class="status-empty-description">

                        Anda belum memiliki pendaftaran magang.
                        Silakan melakukan pendaftaran terlebih dahulu
                        untuk mengikuti program magang.

                    </p>


                    <a
                        href="{{ route('mahasiswa.pendaftaran') }}"
                        class="status-empty-button"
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

                </div>

            </section>


        @else


            {{-- =====================================================
                 DATA EXISTING
                 BACKEND TETAP
            ====================================================== --}}

            @php

                $peserta =
                    $pendaftaran->user;

                $isSiswaSMK =
                    $peserta &&
                    $peserta->jenis_peserta === 'siswa_smk';

                $jenisPeserta =
                    $isSiswaSMK
                        ? 'Siswa SMK'
                        : 'Mahasiswa';


                if ($isSiswaSMK) {

                    $labelIdentitas = 'NISN';

                    $nomorIdentitas =
                        $pendaftaran->nisn
                        ?? $peserta?->nisn
                        ?? '-';

                } else {

                    $labelIdentitas = 'NIM';

                    $nomorIdentitas =
                        $pendaftaran->nim
                        ?? $peserta?->nim
                        ?? '-';

                }


                if ($isSiswaSMK) {

                    $labelPendidikan = 'Kelas';

                    $nilaiPendidikan =
                        $pendaftaran->kelas
                        ?? $peserta?->kelas
                        ?? '-';

                } else {

                    $labelPendidikan = 'Semester';

                    if ($pendaftaran->semester) {

                        $nilaiPendidikan =
                            'Semester ' .
                            $pendaftaran->semester;

                    } elseif ($peserta?->semester) {

                        $nilaiPendidikan =
                            'Semester ' .
                            $peserta->semester;

                    } else {

                        $nilaiPendidikan = '-';

                    }

                }


                $labelInstansi =
                    $isSiswaSMK
                        ? 'Asal Sekolah'
                        : 'Asal Perguruan Tinggi';


                $labelJurusan =
                    $isSiswaSMK
                        ? 'Kompetensi Keahlian / Jurusan'
                        : 'Program Studi';


                if ($pendaftaran->status === 'verifikasi') {

                    $statusClass = 'verifikasi';
                    $statusLabel = 'Menunggu Verifikasi';
                    $statusDescription = 'Pendaftaran Anda sedang dalam proses verifikasi oleh admin.';
                    $statusIcon = 'verification';

                } elseif ($pendaftaran->status === 'perlu_perbaikan') {

                    $statusClass = 'perlu_perbaikan';
                    $statusLabel = 'Perlu Perbaikan Dokumen';
                    $statusDescription = 'Surat pengantar Anda dikembalikan oleh admin untuk diperbaiki. Silakan periksa catatan admin, unggah ulang dokumen yang sudah diperbaiki, lalu kirim kembali untuk diverifikasi.';
                    $statusIcon = 'repair';

                } elseif ($pendaftaran->status === 'diterima') {

                    $statusClass = 'diterima';
                    $statusLabel = 'Diterima / Sedang Magang';
                    $statusDescription = 'Pendaftaran Anda telah diterima. Saat ini Anda sedang menjalani kegiatan magang dan belum dapat mengajukan pendaftaran magang baru.';
                    $statusIcon = 'accepted';

                } elseif ($pendaftaran->status === 'selesai') {

                    $statusClass = 'selesai';
                    $statusLabel = 'Selesai Magang';
                    $statusDescription = 'Kegiatan magang Anda telah dinyatakan selesai. Riwayat pendaftaran tetap tersimpan dan Anda dapat mengajukan pendaftaran magang kembali.';
                    $statusIcon = 'finished';

                } elseif ($pendaftaran->status === 'ditolak') {

                    $statusClass = 'ditolak';
                    $statusLabel = 'Ditolak';
                    $statusDescription = 'Pendaftaran Anda telah ditolak oleh admin. Silakan periksa catatan admin dan Anda dapat mengajukan pendaftaran kembali.';
                    $statusIcon = 'rejected';

                } else {

                    $statusClass = 'default';
                    $statusLabel = \App\Models\Pendaftaran::labelStatus($pendaftaran->status);
                    $statusDescription = 'Status pendaftaran Anda telah diperbarui.';
                    $statusIcon = 'default';

                }

            @endphp



            {{-- =====================================================
                 BANNER STATUS — selaras dashboard
            ====================================================== --}}
            @php
                $stS = $pendaftaran->status;
                $tonS = match ($stS) { 'diterima', 'selesai' => 'ok', 'perlu_perbaikan' => 'warn', 'ditolak' => 'bad', default => 'wait' };
                $judulS = match ($stS) {
                    'diterima' => 'Kamu sedang menjalani magang 🎉',
                    'selesai' => 'Magangmu telah selesai. Terima kasih! 🎓',
                    'perlu_perbaikan' => 'Surat pengantarmu perlu diperbaiki',
                    'ditolak' => 'Pendaftaranmu belum dapat diterima',
                    default => 'Pendaftaranmu sedang diperiksa admin',
                };
                $tahapS = [
                    ['judul' => 'Dikirim', 'ket' => optional($pendaftaran->created_at)?->locale('id')->translatedFormat('d M Y'), 'selesai' => true],
                    ['judul' => 'Penempatan', 'ket' => $pendaftaran->division?->name ? \Illuminate\Support\Str::limit($pendaftaran->division->name, 26) : 'Menunggu Sekretariat', 'selesai' => (bool) $pendaftaran->division_id],
                    ['judul' => 'Verifikasi', 'ket' => in_array($stS, ['verifikasi', 'perlu_perbaikan'], true) ? ($stS === 'perlu_perbaikan' ? 'Perlu perbaikan' : 'Sedang diperiksa') : 'Selesai diperiksa', 'selesai' => ! in_array($stS, ['verifikasi', 'perlu_perbaikan'], true)],
                    ['judul' => $stS === 'ditolak' ? 'Ditolak' : 'Diterima', 'ket' => $stS === 'ditolak' ? 'Lihat catatan admin' : (in_array($stS, ['diterima', 'selesai'], true) ? ($pendaftaran->punyaSuratBalasan() ? 'Surat balasan dikirim' : 'Surat balasan disiapkan') : 'Belum diputuskan'), 'selesai' => in_array($stS, ['diterima', 'selesai', 'ditolak'], true), 'gagal' => $stS === 'ditolak'],
                    ['judul' => 'Selesai', 'ket' => $stS === 'selesai' ? ($pendaftaran->punyaSertifikat() ? 'Sertifikat terbit' : 'Sertifikat disiapkan') : 'Setelah magang', 'selesai' => $stS === 'selesai'],
                ];
                $idxS = collect($tahapS)->search(fn ($t) => ! $t['selesai']);
            @endphp

            <section class="dt-hero st-hero">
                <img src="{{ asset('images/kantor-diskominfo.jpg') }}" alt="" class="dt-hero-photo" aria-hidden="true">
                <span class="dt-hero-tint" aria-hidden="true"></span>
                <span class="pd-cloud a"></span>

                <div class="dt-hero-top">
                    <span class="dt-status-pill {{ $tonS }}"><i></i>{{ $statusLabel }}</span>
                    <span class="dt-id">Pendaftaran #{{ $pendaftaran->id }}</span>
                </div>

                <div class="dt-hero-main">
                    <div>
                        <span class="dt-kicker">Status Pendaftaran</span>
                        <h2 class="dt-name">{{ $judulS }}</h2>
                        <p class="ra-desc">{{ $statusDescription }}</p>
                    </div>

                    <div class="st-actions">
                        @if($stS === 'perlu_perbaikan')
                            <a href="#perbaikan-dokumen" class="pd-btn primary">
                                Unggah Ulang Dokumen
                                <b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 19V5"/><path d="m6 11 6-6 6 6"/></svg></b>
                            </a>
                        @endif
                        @if($pendaftaran->punyaSertifikat())
                            <a href="{{ route('mahasiswa.dokumen.unduh', [$pendaftaran, 'sertifikat']) }}" class="pd-btn primary">
                                Unduh Sertifikat
                                <b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14"/><path d="m6 13 6 6 6-6"/></svg></b>
                            </a>
                        @endif
                        @if($pendaftaran->punyaSuratBalasan())
                            <a href="{{ route('mahasiswa.dokumen.unduh', [$pendaftaran, 'surat-balasan']) }}" class="pd-btn {{ $pendaftaran->punyaSertifikat() ? 'ghost' : 'primary' }}">
                                Unduh Surat Balasan
                                @unless($pendaftaran->punyaSertifikat())
                                    <b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14"/><path d="m6 13 6 6 6-6"/></svg></b>
                                @endunless
                            </a>
                        @endif
                        @if(in_array($stS, ['selesai', 'ditolak'], true))
                            <a href="{{ route('mahasiswa.pendaftaran') }}" class="pd-btn ghost">Daftar Magang Lagi</a>
                        @endif
                    </div>
                </div>

                <ol class="dt-steps">
                    @foreach($tahapS as $t)
                        <li class="{{ ($t['gagal'] ?? false) ? 'gagal' : ($t['selesai'] ? 'done' : ($loop->index === $idxS ? 'now' : '')) }}">
                            <span class="dt-step-dot">
                                @if($t['gagal'] ?? false)
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                @elseif($t['selesai'])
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

            {{-- =====================================================
                 SUMMARY
            ====================================================== --}}

            <section class="status-summary">


                {{-- STATUS --}}

                <div class="status-summary-card active">

                    <div class="status-summary-icon">

                        @if($statusIcon === 'verification')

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
                                    r="8"
                                />

                                <path d="M12 7v5l3 2"/>

                            </svg>


                        @elseif($statusIcon === 'repair')

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3a9 9 0 1 0 9 9"/>
                                <path d="M21 3v6h-6"/>
                            </svg>

                        @elseif($statusIcon === 'accepted')

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="8"
                                />

                                <path d="m8 12 2.5 2.5L16 9"/>

                            </svg>


                        @elseif($statusIcon === 'finished')

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>

                        @elseif($statusIcon === 'rejected')

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                            >

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="8"
                                />

                                <path d="m9 9 6 6"/>
                                <path d="m15 9-6 6"/>

                            </svg>


                        @else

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
                                    r="8"
                                />

                                <path d="M12 8v4"/>
                                <path d="M12 16h.01"/>

                            </svg>

                        @endif

                    </div>



                    @if($pendaftaran->status === 'verifikasi')

                        <span class="status-pill">Aktif</span>

                    @elseif($pendaftaran->status === 'perlu_perbaikan')

                        <span class="status-pill repair">Perlu Perbaikan</span>

                    @elseif($pendaftaran->status === 'diterima')

                        <span class="status-pill accepted">Sedang Magang</span>

                    @elseif($pendaftaran->status === 'selesai')

                        <span class="status-pill finished">Selesai</span>

                    @elseif($pendaftaran->status === 'ditolak')

                        <span class="status-pill rejected">Selesai</span>

                    @endif


                    <div class="status-summary-label">
                        Status Pendaftaran
                    </div>


                    <div class="status-summary-value">
                        {{ $statusLabel }}
                    </div>

                </div>



                {{-- DIVISI --}}

                <div class="status-summary-card">

                    <div class="status-summary-icon green">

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

                            <path d="M9 21v-5h6v5"/>

                            <path d="M9 10h.01"/>
                            <path d="M15 10h.01"/>

                        </svg>

                    </div>


                    <div class="status-summary-label">
                        Divisi Penempatan
                    </div>


                    <div class="status-summary-value">

                        {{ $pendaftaran->division?->name ?? 'Menunggu Sekretariat' }}

                    </div>

                </div>



                {{-- PESERTA --}}

                <div class="status-summary-card">

                    <div class="status-summary-icon purple">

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

                            <path
                                d="M5 20a7 7 0 0 1 14 0"
                            />

                        </svg>

                    </div>


                    <div class="status-summary-label">
                        Jenis Peserta
                    </div>


                    <div class="status-summary-value">
                        {{ $jenisPeserta }}
                    </div>

                </div>


            </section>



            {{-- =====================================================
                 MAIN GRID
            ====================================================== --}}

            <div class="status-grid">


                {{-- =================================================
                     LEFT
                ================================================== --}}

                <div>

                    {{-- =================================================
                         PROGRESS
                    ================================================== --}}

                    <section class="status-card">


                        <div class="status-card-header">

                            <h2 class="status-card-title">
                                Progress Pendaftaran
                            </h2>


                            <p class="status-card-description">

                                Ikuti tahapan proses pendaftaran
                                magang Anda.

                            </p>

                        </div>



                        <div class="status-card-body">


                            {{-- CURRENT STATUS --}}

                            <div class="status-hero">

                                <div class="status-hero-row">


                                    <div
                                        class="
                                            status-hero-icon
                                            @if($statusIcon === 'repair')
                                                repair
                                            @elseif($statusIcon === 'accepted')
                                                accepted
                                            @elseif($statusIcon === 'finished')
                                                finished
                                            @elseif($statusIcon === 'rejected')
                                                rejected
                                            @endif
                                        "
                                    >

                                        @if($statusIcon === 'verification')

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
                                                    r="8"
                                                />

                                                <path d="M12 7v5l3 2"/>

                                            </svg>


                                        @elseif($statusIcon === 'repair')

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3a9 9 0 1 0 9 9"/>
                                <path d="M21 3v6h-6"/>
                            </svg>

                        @elseif($statusIcon === 'accepted')

                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2.2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >

                                                <path d="m5 12 4 4L19 6"/>

                                            </svg>


                                        @elseif($statusIcon === 'finished')

                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 6 9 17l-5-5"/>
                                            </svg>

                                        @elseif($statusIcon === 'rejected')

                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                            >

                                                <path d="M7 7l10 10"/>
                                                <path d="M17 7 7 17"/>

                                            </svg>


                                        @else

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
                                                    r="8"
                                                />

                                                <path d="M12 8v4"/>
                                                <path d="M12 16h.01"/>

                                            </svg>

                                        @endif

                                    </div>


                                    <div>

                                        <div class="status-hero-label">
                                            Status Saat Ini
                                        </div>


                                        <div class="status-hero-title">
                                            {{ $statusLabel }}
                                        </div>


                                        <div class="status-hero-description">
                                            {{ $statusDescription }}
                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- PERBAIKAN DOKUMEN --}}
                            @if($pendaftaran->status === 'perlu_perbaikan')
                                <div class="status-repair-box" id="perbaikan-dokumen">
                                    <h3 class="status-repair-title">Surat Pengantar Perlu Diperbaiki</h3>

                                    <p class="status-repair-description">
                                        Admin telah mengembalikan pendaftaran Anda untuk perbaikan. Surat pengantar wajib diunggah ulang. Setelah dikirim, status pendaftaran akan kembali menjadi <strong>Menunggu Verifikasi</strong>.
                                    </p>

                                    <form
                                        action="{{ route('mahasiswa.pendaftaran.perbaikan', $pendaftaran) }}"
                                        method="POST"
                                        enctype="multipart/form-data"
                                        class="status-repair-form"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <label for="surat_pengantar" class="status-upload-label">
                                            Upload Surat Pengantar yang Sudah Diperbaiki
                                        </label>

                                        <input
                                            type="file"
                                            name="surat_pengantar"
                                            id="surat_pengantar"
                                            class="status-upload-input"
                                            accept=".pdf,application/pdf"
                                            required
                                        >

                                        <div class="status-upload-hint">
                                            Dokumen wajib diisi. Format yang diperbolehkan: PDF. Maksimal 5 MB.
                                        </div>

                                        @error('surat_pengantar')
                                            <div class="status-field-error">{{ $message }}</div>
                                        @enderror

                                        <div class="status-action">
                                            <button type="submit" class="status-primary-button">
                                                Kirim Ulang Perbaikan
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M5 12h14"/>
                                                    <path d="m13 6 6 6-6 6"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endif



                            {{-- TIMELINE --}}

                            <div class="status-timeline">


                                {{-- STEP 1 --}}

                                <div class="status-step completed">

                                    <div class="status-step-left">

                                        <div class="status-step-dot">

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


                                        <div class="status-step-line"></div>

                                    </div>


                                    <div class="status-step-content">

                                        <div class="status-step-title">
                                            Profil Lengkap
                                        </div>


                                        <div class="status-step-description">

                                            Data profil peserta telah tersedia
                                            untuk proses pendaftaran.

                                        </div>


                                        @if($pendaftaran->created_at)

                                            <span class="status-step-date">

                                                Selesai
                                                {{
                                                    $pendaftaran
                                                        ->created_at
                                                        ->locale('id')->translatedFormat('d M Y')
                                                }}

                                            </span>

                                        @endif

                                    </div>

                                </div>



                                {{-- STEP 2 --}}

                                <div class="status-step completed">

                                    <div class="status-step-left">

                                        <div class="status-step-dot">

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


                                        <div class="status-step-line"></div>

                                    </div>


                                    <div class="status-step-content">

                                        <div class="status-step-title">
                                            Pendaftaran Dikirim
                                        </div>


                                        <div class="status-step-description">

                                            Pendaftaran magang telah berhasil dikirim.
                                            @if($pendaftaran->division)
                                                Penempatan: <strong>{{ $pendaftaran->division->name }}</strong>.
                                            @endif

                                        </div>


                                        @if($pendaftaran->created_at)

                                            <span class="status-step-date">

                                                Selesai
                                                {{
                                                    $pendaftaran
                                                        ->created_at
                                                        ->locale('id')->translatedFormat('d M Y')
                                                }}

                                            </span>

                                        @endif

                                    </div>

                                </div>



                                {{-- STEP 3 --}}

                                @if(in_array($pendaftaran->status, ['verifikasi', 'perlu_perbaikan'], true))

                                    <div class="status-step current">

                                @elseif($pendaftaran->status === 'ditolak')

                                    <div class="status-step rejected">

                                @else

                                    <div class="status-step completed">

                                @endif


                                    <div class="status-step-left">

                                        <div class="status-step-dot">


                                            @if(in_array($pendaftaran->status, ['verifikasi', 'perlu_perbaikan'], true))

                                                <svg
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.9"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                >

                                                    <circle
                                                        cx="12"
                                                        cy="12"
                                                        r="8"
                                                    />

                                                    <path d="M12 8v4l2.5 2"/>

                                                </svg>


                                            @elseif(
                                                $pendaftaran->status === 'diterima' ||
                                                $pendaftaran->status === 'selesai'
                                            )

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


                                            @else

                                                <svg
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2.3"
                                                    stroke-linecap="round"
                                                >

                                                    <path d="M7 7l10 10"/>
                                                    <path d="M17 7 7 17"/>

                                                </svg>

                                            @endif

                                        </div>


                                        <div class="status-step-line"></div>

                                    </div>


                                    <div class="status-step-content">

                                        <div class="status-step-title">
                                            Verifikasi Berkas
                                        </div>


                                        <div class="status-step-description">

                                            @if($pendaftaran->status === 'verifikasi')

                                                Tim admin sedang memeriksa
                                                data dan dokumen pendaftaran Anda.

                                            @elseif($pendaftaran->status === 'perlu_perbaikan')

                                                Dokumen dikembalikan kepada Anda untuk diperbaiki dan diunggah ulang.

                                            @elseif($pendaftaran->status === 'diterima')

                                                Berkas telah selesai diverifikasi dan pendaftaran Anda diterima.

                                            @elseif($pendaftaran->status === 'selesai')

                                                Berkas telah diverifikasi dan seluruh proses kegiatan magang telah selesai.

                                            @elseif($pendaftaran->status === 'ditolak')

                                                Berkas telah selesai diperiksa.
                                                Silakan periksa catatan admin.

                                            @else

                                                Berkas telah selesai diverifikasi.

                                            @endif

                                        </div>


                                        @if($pendaftaran->status === 'verifikasi')

                                            <div class="status-step-current">
                                                Sedang diproses
                                            </div>

                                        @elseif($pendaftaran->status === 'perlu_perbaikan')

                                            <div class="status-step-current">
                                                Menunggu perbaikan Anda
                                            </div>

                                        @elseif($pendaftaran->updated_at)

                                            <span class="status-step-date">

                                                Selesai
                                                {{
                                                    $pendaftaran
                                                        ->updated_at
                                                        ->locale('id')->translatedFormat('d M Y')
                                                }}

                                            </span>

                                        @endif

                                    </div>

                                </div>



                                {{-- STEP 4 --}}
                                @if(in_array($pendaftaran->status, ['verifikasi', 'perlu_perbaikan'], true))
                                    <div class="status-step pending">
                                @elseif($pendaftaran->status === 'ditolak')
                                    <div class="status-step rejected">
                                @else
                                    <div class="status-step completed">
                                @endif
                                    <div class="status-step-left">
                                        <div class="status-step-dot">
                                            @if($pendaftaran->status === 'ditolak')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"><path d="M7 7l10 10"/><path d="M17 7 7 17"/></svg>
                                            @elseif(in_array($pendaftaran->status, ['verifikasi', 'perlu_perbaikan'], true))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M8 12h8"/></svg>
                                            @else
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
                                            @endif
                                        </div>
                                        <div class="status-step-line"></div>
                                    </div>
                                    <div class="status-step-content">
                                        <div class="status-step-title">Hasil Seleksi</div>
                                        <div class="status-step-description">
                                            @if($pendaftaran->status === 'verifikasi')
                                                Menunggu hasil verifikasi pendaftaran.
                                            @elseif($pendaftaran->status === 'perlu_perbaikan')
                                                Hasil seleksi akan dilanjutkan setelah Anda memperbaiki dan mengirim ulang dokumen.
                                            @elseif($pendaftaran->status === 'diterima')
                                                Pendaftaran telah dinyatakan diterima. Anda sedang menjalani kegiatan magang.
                                            @elseif($pendaftaran->status === 'selesai')
                                                Pendaftaran telah diterima dan kegiatan magang telah diselesaikan.
                                            @elseif($pendaftaran->status === 'ditolak')
                                                Pendaftaran telah dinyatakan ditolak. Anda dapat mengajukan pendaftaran kembali.
                                            @endif
                                        </div>
                                        @if(in_array($pendaftaran->status, ['diterima', 'selesai', 'ditolak'], true) && $pendaftaran->updated_at)
                                            <span class="status-step-date">Selesai {{ $pendaftaran->updated_at->locale('id')->translatedFormat('d M Y') }}</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- STEP 5 --}}
                                @if($pendaftaran->status === 'selesai')
                                    <div class="status-step completed">
                                        <div class="status-step-left"><div class="status-step-dot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg></div></div>
                                        <div class="status-step-content">
                                            <div class="status-step-title">Kegiatan Magang Selesai</div>
                                            <div class="status-step-description">Admin telah menandai kegiatan magang Anda sebagai selesai. Anda dapat mengajukan pendaftaran magang kembali.</div>
                                            @if($pendaftaran->updated_at)<span class="status-step-date">Selesai {{ $pendaftaran->updated_at->locale('id')->translatedFormat('d M Y') }}</span>@endif
                                        </div>
                                    </div>
                                @elseif($pendaftaran->status === 'diterima')
                                    <div class="status-step current">
                                        <div class="status-step-left"><div class="status-step-dot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l2.5 2"/></svg></div></div>
                                        <div class="status-step-content">
                                            <div class="status-step-title">Sedang Menjalani Magang</div>
                                            <div class="status-step-description">Anda sedang menjalani kegiatan magang. Pendaftaran baru belum dapat diajukan sampai kegiatan magang dinyatakan selesai.</div>
                                            <div class="status-step-current">Magang sedang berlangsung</div>
                                        </div>
                                    </div>
                                @elseif($pendaftaran->status === 'perlu_perbaikan')
                                    <div class="status-step current">
                                        <div class="status-step-left"><div class="status-step-dot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a9 9 0 1 0 9 9"/><path d="M21 3v6h-6"/></svg></div></div>
                                        <div class="status-step-content">
                                            <div class="status-step-title">Perbaiki Dokumen</div>
                                            <div class="status-step-description">Silakan periksa catatan admin, perbaiki surat pengantar, lalu unggah ulang dokumen untuk diverifikasi kembali.</div>
                                            <div class="status-step-current">Menunggu tindakan Anda</div>
                                        </div>
                                    </div>
                                @else
                                    <div class="status-step pending">
                                        <div class="status-step-left"><div class="status-step-dot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M8 12h8"/></svg></div></div>
                                        <div class="status-step-content">
                                            <div class="status-step-title">Kegiatan Magang Selesai</div>
                                            <div class="status-step-description">
                                                @if($pendaftaran->status === 'ditolak')
                                                    Tahap ini tidak dilanjutkan karena pendaftaran Anda tidak diterima.
                                                @else
                                                    Tahap ini akan diperbarui setelah kegiatan magang selesai.
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- ACTION --}}
                            @if($pendaftaran->status === 'selesai' || $pendaftaran->status === 'ditolak')
                                <div class="status-action">
                                    <a href="{{ route('mahasiswa.pendaftaran') }}" class="status-primary-button">
                                        @if($pendaftaran->status === 'selesai')
                                            Daftar Magang Kembali
                                        @else
                                            Ajukan Pendaftaran Kembali
                                        @endif
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                                    </a>
                                </div>
                            @endif

                        </div>

                    </section>

                </div>



                {{-- =================================================
                     RIGHT
                ================================================== --}}

                <div>


                    {{-- =================================================
                         DETAIL
                    ================================================== --}}

                    <section class="status-card">

                        <div class="status-card-header">

                            <h2 class="status-card-title">
                                Detail Pendaftaran
                            </h2>


                            <p class="status-card-description">

                                Informasi pendaftaran
                                yang Anda kirimkan.

                            </p>

                        </div>


                        <div class="status-card-body">

                            <div class="status-detail-list">


                                <div class="status-detail-item">

                                    <div class="status-detail-label">
                                        Nama Lengkap
                                    </div>


                                    <div class="status-detail-value">
                                        {{ $peserta?->name ?? '-' }}
                                    </div>

                                </div>



                                <div class="status-detail-item">

                                    <div class="status-detail-label">
                                        {{ $labelIdentitas }}
                                    </div>


                                    <div class="status-detail-value">
                                        {{ $nomorIdentitas }}
                                    </div>

                                </div>



                                <div class="status-detail-item">

                                    <div class="status-detail-label">
                                        {{ $labelInstansi }}
                                    </div>


                                    <div class="status-detail-value">
                                        {{ $peserta?->asal_instansi ?? '-' }}
                                    </div>

                                </div>



                                <div class="status-detail-item">

                                    <div class="status-detail-label">
                                        {{ $labelJurusan }}
                                    </div>


                                    <div class="status-detail-value">
                                        {{ $peserta?->jurusan ?? '-' }}
                                    </div>

                                </div>



                                <div class="status-detail-item">

                                    <div class="status-detail-label">
                                        {{ $labelPendidikan }}
                                    </div>


                                    <div class="status-detail-value">
                                        {{ $nilaiPendidikan }}
                                    </div>

                                </div>



                                <div class="status-detail-item">

                                    <div class="status-detail-label">
                                        Rencana Periode Magang
                                    </div>


                                    <div class="status-detail-value">
                                        {{ $pendaftaran->periodeMagang() }}
                                    </div>

                                </div>



                                <div class="status-detail-item">

                                    <div class="status-detail-label">
                                        Divisi
                                    </div>


                                    <div class="status-detail-value">

                                        {{
                                            $pendaftaran->division?->name
                                            ?? 'Belum ditempatkan'
                                        }}

                                    </div>

                                    <div class="status-detail-secondary">
                                        @if($pendaftaran->division_id === null)
                                            Penempatan menunggu keputusan Sekretariat karena belum ada divisi yang sesuai jurusan atau kuotanya sedang penuh.
                                        @elseif($pendaftaran->ditempatkan_oleh === 'sistem')
                                            Ditempatkan otomatis sesuai jurusan.
                                        @elseif($pendaftaran->ditempatkan_oleh === 'sekretariat')
                                            Ditetapkan oleh Sekretariat.
                                        @endif
                                    </div>


                                    @if(
                                        $pendaftaran->division &&
                                        $pendaftaran->division->category
                                    )

                                        <div class="status-detail-secondary">

                                            {{
                                                $pendaftaran
                                                    ->division
                                                    ->category
                                            }}

                                        </div>

                                    @endif

                                </div>



                                <div class="status-detail-item">

                                    <div class="status-detail-label">
                                        Tanggal Pendaftaran
                                    </div>


                                    <div class="status-detail-value">

                                        @if($pendaftaran->created_at)

                                            {{
                                                $pendaftaran
                                                    ->created_at
                                                    ->locale('id')->translatedFormat(
                                                        'd M Y, H:i'
                                                    )
                                            }}

                                        @else

                                            -

                                        @endif

                                    </div>

                                </div>


                            </div>



                            {{-- DOCUMENT --}}

                            @if($pendaftaran->surat_pengantar)

                                <div class="status-section">

                                    <div class="status-section-label">
                                        Dokumen Pendaftaran
                                    </div>


                                    <div class="status-document">


                                        <div class="status-document-icon">

                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >

                                                <path
                                                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                                                />

                                                <path d="M14 2v6h6"/>

                                                <path d="M8 13h8"/>
                                                <path d="M8 17h6"/>

                                            </svg>

                                        </div>


                                        <div>

                                            <div class="status-document-name">
                                                Surat Pengantar
                                            </div>


                                            <a
                                                href="{{ route('mahasiswa.dokumen.unduh', [$pendaftaran, 'surat-pengantar']) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="status-document-link"
                                            >

                                                Lihat Dokumen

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

                                </div>

                            @endif


                        </div>

                    </section>



                    {{-- =================================================
                         SURAT BALASAN & SERTIFIKAT (PERBAIKAN NO. 3 & 4)
                    ================================================== --}}

                    @if(in_array($pendaftaran->status, ['diterima', 'selesai'], true))

                        <section class="status-card">

                            <div class="status-card-header">

                                <h2 class="status-card-title">
                                    Dokumen dari Diskominfo
                                </h2>

                                <p class="status-card-description">
                                    Surat balasan dan sertifikat juga dikirim ke email dan WhatsApp Anda.
                                </p>

                            </div>

                            <div class="status-card-body">

                                @foreach([
                                    'surat-balasan' => [
                                        'label' => 'Surat Balasan',
                                        'ada' => $pendaftaran->punyaSuratBalasan(),
                                        'waktu' => $pendaftaran->surat_balasan_dikirim_at,
                                        'kosong' => 'Surat balasan sedang disiapkan admin.',
                                    ],
                                    'sertifikat' => [
                                        'label' => 'Sertifikat Magang',
                                        'ada' => $pendaftaran->punyaSertifikat(),
                                        'waktu' => $pendaftaran->sertifikat_dikirim_at,
                                        'kosong' => $pendaftaran->status === 'selesai'
                                            ? 'Sertifikat sedang disiapkan admin.'
                                            : 'Sertifikat tersedia setelah magang selesai.',
                                    ],
                                ] as $jenis => $dok)

                                    <div class="status-document" style="margin-bottom:10px;">

                                        <div class="status-document-icon">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                <path d="M14 2v6h6"/>
                                                <path d="M12 12v6"/>
                                                <path d="m9 15 3 3 3-3"/>
                                            </svg>
                                        </div>

                                        <div>

                                            <div class="status-document-name">
                                                {{ $dok['label'] }}
                                            </div>

                                            @if($dok['ada'])
                                                <a
                                                    href="{{ route('mahasiswa.dokumen.unduh', [$pendaftaran, $jenis]) }}"
                                                    class="status-document-link"
                                                >
                                                    Unduh PDF
                                                </a>
                                                @if($dok['waktu'])
                                                    <div class="status-detail-secondary">
                                                        Dikirim {{ $dok['waktu']->locale('id')->translatedFormat('d M Y, H:i') }}
                                                    </div>
                                                @endif
                                            @else
                                                <div class="status-detail-secondary">
                                                    {{ $dok['kosong'] }}
                                                </div>
                                            @endif

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        </section>

                    @endif


                    {{-- =================================================
                         CATATAN ADMIN
                    ================================================== --}}

                    @if($pendaftaran->catatan_admin)

                        <section class="status-card">

                            <div class="status-card-header">

                                <h2 class="status-card-title">
                                    Catatan Admin
                                </h2>


                                <p class="status-card-description">

                                    @if($pendaftaran->status === 'perlu_perbaikan')
                                        Perhatikan catatan ini sebelum memperbaiki dan mengirim ulang surat pengantar.
                                    @else
                                        Informasi tambahan dari admin terkait pendaftaran.
                                    @endif

                                </p>

                            </div>


                            <div class="status-card-body">

                                <div class="status-note">

                                    {{ $pendaftaran->catatan_admin }}

                                </div>

                            </div>

                        </section>

                    @endif


                </div>


            </div>


        @endif


    </div>

</div>

@endsection