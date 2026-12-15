@extends('layouts.mahasiswa')

@section('title', 'Notifikasi')

@section('page-title', 'Notifikasi')

@section('content')


<style>
/* =========================================================
   PREMIUM 3D INTERACTIVE GLOWING NOTIFICATION PAGE
   UI/UX ONLY
   Backend, route, variable, form, and notification flow
   tetap dipertahankan.
========================================================= */

.notification-page {
    --blue: #2563eb;
    --indigo: #0F3D7A;
    --cyan: #38bdf8;
    --green: #10b981;
    --text: #172033;
    --muted: #64748b;
    --soft: #94a3b8;
    --line: rgba(148,163,184,.20);

    position: relative;
    min-height: calc(100vh - 76px);
    padding: 34px 48px 60px;
    overflow: hidden;
    isolation: isolate;

    background:
        radial-gradient(circle at 0% 0%, rgba(37,99,235,.10), transparent 28%),
        radial-gradient(circle at 100% 0%, rgba(15, 61, 122,.08), transparent 25%),
        radial-gradient(circle at 50% 100%, rgba(56,189,248,.055), transparent 30%),
        linear-gradient(180deg, #f8faff 0%, #f3f6fb 100%);
}

.notification-page::before,
.notification-page::after {
    content: "";
    position: absolute;
    z-index: -1;
    border-radius: 50%;
    pointer-events: none;
    filter: blur(2px);
}

.notification-page::before {
    width: 420px;
    height: 420px;
    top: 80px;
    right: -220px;
    background: radial-gradient(circle, rgba(37,99,235,.10), transparent 68%);
    animation: none;
}

.notification-page::after {
    width: 340px;
    height: 340px;
    left: -190px;
    bottom: 80px;
    background: radial-gradient(circle, rgba(15, 61, 122,.075), transparent 68%);
    animation: none;
}

.notification-container {
    position: relative;
    width: 100%;
    max-width: 1420px;
    margin: 0 auto;
}


/* =========================================================
   BREADCRUMB + PREMIUM INTERACTIVE HERO
   Visual mengikuti halaman Pendaftaran Magang.
   Backend, route, variable, form, dan flow tetap.
========================================================= */

.notification-breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 24px;
    margin: 0 0 27px;
    color: #64748b;
    font-size: 14px;
    font-weight: 700;
}

.notification-breadcrumb a {
    color: #64748b;
    text-decoration: none;
    transition: color .2s ease;
}

.notification-breadcrumb a:hover {
    color: var(--blue);
}

.notification-breadcrumb-chevron {
    width: 16px;
    height: 16px;
    color: #cbd5e1;
    flex-shrink: 0;
}

.notification-breadcrumb-current {
    color: var(--blue);
    font-weight: 700;
}

/* Wrapper hanya menangani entrance animation.
   Transform interaktif hero berada di card agar tidak bentrok. */
.notification-hero-wrap {
    margin-bottom: 24px;
    perspective: 1200px;
    animation: notificationHeroEnter .72s cubic-bezier(.18,.78,.22,1) both;
}

.notification-hero {
    --hero-rx: 0deg;
    --hero-ry: 0deg;
    --hero-lift: 0px;
    --hero-shine-x: -45%;
    --hero-shine-opacity: 0;

    position: relative;
    min-height: 210px;
    padding: 34px 42px 34px;
    overflow: hidden;
    isolation: isolate;

    border: 1px solid rgba(147,197,253,.78);
    border-radius: 28px;

    background:
        radial-gradient(
            520px circle at var(--hero-mx, 92%) var(--hero-my, 35%),
            rgba(96,165,250,.13),
            transparent 68%
        ),
        radial-gradient(
            380px circle at 5% 100%,
            rgba(15, 61, 122,.055),
            transparent 70%
        ),
        linear-gradient(
            135deg,
            rgba(255,255,255,.98) 0%,
            rgba(255,255,255,.95) 52%,
            rgba(239,246,255,.91) 100%
        );

    box-shadow:
        0 22px 24px rgba(37,99,235,.075),
        0 8px 22px rgba(15,23,42,.035),
        inset 0 1px 0 rgba(255,255,255,1);

    transform:
        perspective(1200px)
        rotateX(var(--hero-rx))
        rotateY(var(--hero-ry))
        translateY(var(--hero-lift));

    transform-style: preserve-3d;
    will-change: transform;

    transition:
        transform .18s cubic-bezier(.2,.75,.25,1),
        border-color .28s ease,
        box-shadow .28s ease;
}

/* Dekorasi lingkaran besar di kanan seperti hero Pendaftaran. */
.notification-hero::before {
    content: "";
    position: absolute;
    z-index: -2;
    width: 430px;
    height: 430px;
    right: -205px;
    top: -205px;
    border-radius: 50%;
    pointer-events: none;

    background:
        radial-gradient(
            circle,
            rgba(96,165,250,.19) 0%,
            rgba(147,197,253,.10) 38%,
            transparent 69%
        );

    filter: blur(1px);
    animation: none;
    display: none;
}

/* Glow mengikuti cursor. */
.notification-hero::after {
    content: "";
    position: absolute;
    z-index: 0;
    inset: -2px;
    border-radius: inherit;
    pointer-events: none;

    background:
        radial-gradient(
            330px circle at var(--hero-mx, 92%) var(--hero-my, 35%),
            rgba(59,130,246,.19),
            transparent 65%
        );

    opacity: .55;
    transition: opacity .25s ease;
}

/* Shine berjalan saat hero di-hover. */
.notification-hero-shine {
    position: absolute;
    z-index: 1;
    top: -80%;
    left: var(--hero-shine-x);
    width: 16%;
    height: 260%;
    transform: rotate(24deg);
    pointer-events: none;

    background:
        linear-gradient(
            90deg,
            transparent,
            rgba(255,255,255,.60),
            transparent
        );

    opacity: var(--hero-shine-opacity);
    transition:
        left .65s cubic-bezier(.2,.7,.2,1),
        opacity .2s ease;
}

.notification-hero-content {
    position: relative;
    z-index: 3;
    max-width: 820px;
    transform: translateZ(30px);
    transform-style: preserve-3d;
}

.notification-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 12px;

    color: var(--blue);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .105em;
    text-transform: uppercase;
}

.notification-eyebrow-dot {
    width: 8px;
    height: 8px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #4f83ee;

    box-shadow:
        0 0 0 6px rgba(37,99,235,.075),
        0 0 20px rgba(37,99,235,.35);

    animation: none;
}

.notification-title {
    margin: 0;
    color: var(--text);
    font-size: 36px;
    line-height: 1.08;
    font-weight: 700;
    letter-spacing: -0.02em;
    text-shadow: 0 2px 12px rgba(15,23,42,.025);
}

.notification-description {
    max-width: 720px;
    margin: 10px 0 0;
    color: #64748b;
    font-size: 14px;
    line-height: 1.65;
}

/* Status ring kecil di pojok kanan hero.
   Tidak mengubah data/backend; hanya indikator visual. */
.notification-hero-status {
    position: absolute;
    z-index: 3;
    right: 28px;
    bottom: 22px;

    display: inline-flex;
    align-items: center;
    gap: 8px;

    padding: 8px 11px;
    border: 1px solid rgba(147,197,253,.30);
    border-radius: 999px;

    background: rgba(255,255,255,.52);
    color: #64748b;
    font-size: 12px;
    font-weight: 700;

    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);

    box-shadow:
        0 7px 18px rgba(37,99,235,.055),
        inset 0 1px 0 rgba(255,255,255,.9);

    transform: translateZ(20px);
}

.notification-hero-status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow:
        0 0 0 4px rgba(34,197,94,.08),
        0 0 12px rgba(34,197,94,.28);
}

/* Hero hover */
@media (hover:hover) {
    .notification-hero:hover {
        --hero-lift: -5px;

        border-color: rgba(96,165,250,.88);

        box-shadow:
            0 30px 24px rgba(37,99,235,.12),
            0 12px 28px rgba(15,23,42,.055),
            0 0 36px rgba(37,99,235,.065),
            inset 0 1px 0 rgba(255,255,255,1);
    }

    .notification-hero:hover::after {
        opacity: 1;
    }

    .notification-hero:hover .notification-hero-shine {
        --hero-shine-x: 135%;
        --hero-shine-opacity: 1;
    }
}

/* =========================================================
   SUCCESS ALERT
========================================================= */

.notification-success {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin-bottom: 18px;
    padding: 14px 16px;
    overflow: hidden;

    border: 1px solid rgba(110,231,183,.50);
    border-radius: 15px;

    background:
        linear-gradient(
            135deg,
            rgba(240,253,244,.92),
            rgba(255,255,255,.72)
        );

    color: #166534;
    font-size: 13px;
    line-height: 1.65;

    box-shadow:
        0 12px 28px rgba(16,185,129,.055),
        inset 0 1px 0 rgba(255,255,255,.9);

    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);

    animation: notificationFadeUp .45s ease both;
}

.notification-success::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    right: -90px;
    top: -120px;
    border-radius: 50%;
    background: rgba(16,185,129,.08);
    filter: blur(4px);
    display: none;
}

.notification-success-icon {
    position: relative;
    z-index: 1;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 9px;
    background: rgba(255,255,255,.85);
    color: #16a34a;
    box-shadow:
        0 5px 14px rgba(16,185,129,.08),
        inset 0 1px 0 rgba(255,255,255,.95);
}

.notification-success-icon svg {
    width: 15px;
    height: 15px;
}

/* =========================================================
   ACTION BAR
========================================================= */

.notification-action-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 14px;
    padding: 4px 2px;
}

.notification-action-info {
    color: var(--muted);
    font-size: 12px;
}

.notification-action-info strong {
    color: var(--blue);
    font-weight: 700;
}

.notification-mark-all {
    position: relative;
    min-height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 0 14px;
    overflow: hidden;

    border: 1px solid rgba(147,197,253,.45);
    border-radius: 11px;

    background:
        linear-gradient(
            135deg,
            rgba(255,255,255,.92),
            rgba(239,246,255,.78)
        );

    color: var(--blue);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;

    box-shadow:
        0 8px 20px rgba(37,99,235,.06),
        inset 0 1px 0 rgba(255,255,255,.9);

    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    transition:
        background .22s ease,
        border-color .22s ease,
        transform .22s ease,
        box-shadow .22s ease;
}

.notification-mark-all::after {
    content: "";
    position: absolute;
    top: -100%;
    left: -70%;
    width: 45%;
    height: 300%;
    transform: rotate(25deg);
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,.72),
        transparent
    );
    transition: left .55s ease;
}

.notification-mark-all:hover::after {
    left: 130%;
}

.notification-mark-all:hover {
    background: rgba(239,246,255,.95);
    border-color: rgba(96,165,250,.60);
    transform: translateY(-2px);
    box-shadow:
        0 14px 28px rgba(37,99,235,.11),
        0 0 22px rgba(37,99,235,.05);
}

.notification-mark-all svg {
    width: 15px;
    height: 15px;
}

/* =========================================================
   LIST
========================================================= */

.notification-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

/* =========================================================
   3D INTERACTIVE NOTIFICATION CARD
========================================================= */

.notification-card {
    position: relative;
    overflow: hidden;

    border: 1px solid rgba(226,232,240,.78);
    border-radius: 18px;

    background:
        linear-gradient(
            135deg,
            rgba(255,255,255,.88),
            rgba(255,255,255,.66)
        );

    box-shadow:
        0 12px 30px rgba(15,23,42,.055),
        0 2px 5px rgba(15,23,42,.025),
        inset 0 1px 0 rgba(255,255,255,.92);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    transform-style: preserve-3d;
    will-change: transform;

    transition:
        transform .28s cubic-bezier(.2,.75,.25,1),
        box-shadow .28s ease,
        border-color .28s ease;
}

.notification-card::before {
    content: "";
    position: absolute;
    z-index: 0;
    inset: -2px;
    border-radius: inherit;
    pointer-events: none;

    background:
        radial-gradient(
            280px circle at var(--mouse-x, 50%) var(--mouse-y, 50%),
            rgba(96,165,250,.16),
            transparent 62%
        );

    opacity: 0;
    transition: opacity .25s ease;
}

.notification-card::after {
    content: "";
    position: absolute;
    z-index: 0;
    top: -120%;
    left: -35%;
    width: 25%;
    height: 340%;
    transform: rotate(24deg);
    pointer-events: none;

    background:
        linear-gradient(
            90deg,
            transparent,
            rgba(255,255,255,.68),
            transparent
        );

    opacity: 0;
}

.notification-card:hover {
    transform:
        perspective(1000px)
        translateY(-2px)
        rotateX(1deg)
        rotateY(-1deg);

    border-color: rgba(147,197,253,.60);

    box-shadow:
        0 24px 24px rgba(15,23,42,.10),
        0 8px 22px rgba(37,99,235,.07),
        0 0 30px rgba(37,99,235,.055),
        inset 0 1px 0 rgba(255,255,255,1);
}

.notification-card:hover::before {
    opacity: 1;
}

.notification-card:hover::after {
    opacity: 1;
    animation: notificationCardShine .85s ease forwards;
}

/* UNREAD */

.notification-card.unread {
    border-color: rgba(96,165,250,.48);

    background:
        linear-gradient(
            135deg,
            rgba(255,255,255,.94),
            rgba(239,246,255,.76)
        );

    box-shadow:
        0 14px 34px rgba(37,99,235,.07),
        0 0 22px rgba(37,99,235,.035),
        inset 0 1px 0 rgba(255,255,255,1);
}

.notification-card.unread::before {
    content: "";
    position: absolute;
    z-index: 2;
    top: 0;
    bottom: 0;
    left: 0;
    width: 4px;

    background:
        linear-gradient(
            180deg,
            #2563eb,
            #0F3D7A,
            #38bdf8
        );

    box-shadow:
        2px 0 12px rgba(37,99,235,.28);

    opacity: 1;
}

/* =========================================================
   CARD INNER
========================================================= */

.notification-card-inner {
    position: relative;
    z-index: 3;

    display: flex;
    align-items: flex-start;
    gap: 15px;

    padding: 19px;

    transform-style: preserve-3d;
}

/* =========================================================
   ICON - FLOATING 3D
========================================================= */

.notification-icon {
    position: relative;
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 14px;

    background:
        linear-gradient(145deg, #f8fafc, #e2e8f0);

    color: #64748b;

    box-shadow:
        0 8px 18px rgba(15,23,42,.07),
        inset 0 1px 0 rgba(255,255,255,.9);

    transform: translateZ(16px);

    transition:
        transform .28s cubic-bezier(.2,.75,.25,1),
        box-shadow .28s ease,
        filter .28s ease;
}

.notification-card:hover .notification-icon {
    transform: translateZ(28px) translateY(-2px) scale(1.04);
    box-shadow:
        0 14px 25px rgba(37,99,235,.12),
        0 0 18px rgba(37,99,235,.07),
        inset 0 1px 0 rgba(255,255,255,1);
}

.notification-card.unread .notification-icon {
    background: linear-gradient(145deg, #eaf3ff, #dbeafe);
    color: var(--blue);
    box-shadow:
        0 9px 20px rgba(37,99,235,.10),
        0 0 18px rgba(37,99,235,.06),
        inset 0 1px 0 rgba(255,255,255,.9);
}

.notification-icon.status {
    background: linear-gradient(145deg, #ecfdf5, #d1fae5);
    color: #059669;
}

.notification-icon.new {
    background: linear-gradient(145deg, #edf4ff, #dbeafe);
    color: #2563eb;
}

.notification-icon.info {
    background: linear-gradient(145deg, #f8fafc, #e2e8f0);
    color: #64748b;
}

.notification-icon svg {
    width: 21px;
    height: 21px;
}

/* =========================================================
   BODY
========================================================= */

.notification-body {
    flex: 1;
    min-width: 0;
    transform: translateZ(10px);
}

.notification-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
}

.notification-heading {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.notification-name {
    margin: 0;
    color: var(--text);
    font-size: 14px;
    line-height: 1.45;
    font-weight: 700;
    letter-spacing: -.015em;
}

.notification-new-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 8px;
    border: 1px solid rgba(147,197,253,.35);
    border-radius: 999px;

    background:
        linear-gradient(135deg, #e0efff, #dbeafe);

    color: var(--blue);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;

    box-shadow:
        0 4px 10px rgba(37,99,235,.07),
        inset 0 1px 0 rgba(255,255,255,.75);
}

.notification-time {
    flex-shrink: 0;
    padding-top: 2px;
    color: #64748B;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.notification-message {
    max-width: 850px;
    margin: 8px 0 0;
    color: var(--muted);
    font-size: 12px;
    line-height: 1.8;
}

/* =========================================================
   TYPE
========================================================= */

.notification-type-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 12px;
}

.notification-type {
    display: inline-flex;
    align-items: center;
    padding: 5px 9px;
    border: 1px solid transparent;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    box-shadow:
        inset 0 1px 0 rgba(255,255,255,.7);
}

.notification-type.status {
    background: #ecfdf5;
    border-color: #bbf7d0;
    color: #059669;
}

.notification-type.new {
    background: #edf4ff;
    border-color: #bfdbfe;
    color: #2563eb;
}

.notification-type.info {
    background: #f1f5f9;
    border-color: #e2e8f0;
    color: #64748b;
}

/* =========================================================
   FOOTER
========================================================= */

.notification-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-top: 14px;
    padding-top: 13px;
    border-top: 1px solid rgba(226,232,240,.68);
}

.notification-read-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    font-weight: 700;
}

.notification-read-status.unread {
    color: var(--blue);
}

.notification-read-status.read {
    color: #64748B;
}

.notification-read-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.notification-read-status.unread .notification-read-dot {
    box-shadow:
        0 0 0 4px rgba(37,99,235,.08),
        0 0 12px rgba(37,99,235,.35);
}

.notification-mark-read {
    position: relative;
    min-height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 12px;
    overflow: hidden;

    border: 0;
    border-radius: 10px;

    background:
        var(--ds-gradient);

    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;

    box-shadow:
        0 8px 18px rgba(37,99,235,.16),
        0 0 0 rgba(37,99,235,0);

    transition:
        transform .22s ease,
        box-shadow .22s ease,
        filter .22s ease;
}

.notification-mark-read::after {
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
    transition: left .5s ease;
}

.notification-mark-read:hover::after {
    left: 135%;
}

.notification-mark-read:hover {
    transform: translateY(-2px) translateZ(12px);
    filter: brightness(1.05);
    box-shadow:
        0 12px 24px rgba(37,99,235,.24),
        0 0 22px rgba(37,99,235,.10);
}

/* =========================================================
   EMPTY STATE - GLASS
========================================================= */

.notification-empty {
    position: relative;
    overflow: hidden;
    padding: 55px 25px;

    border: 1px solid rgba(226,232,240,.78);
    border-radius: 22px;

    background:
        linear-gradient(
            135deg,
            rgba(255,255,255,.88),
            rgba(255,255,255,.60)
        );

    text-align: center;

    box-shadow:
        0 16px 38px rgba(15,23,42,.055),
        inset 0 1px 0 rgba(255,255,255,.95);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    transform-style: preserve-3d;
}

.notification-empty::before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    top: -150px;
    right: -100px;
    border-radius: 50%;
    background: rgba(96,165,250,.08);
    filter: blur(4px);
    display: none;
}

.notification-empty-icon {
    position: relative;
    z-index: 1;
    width: 68px;
    height: 68px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 17px;
    border: 1px solid rgba(147,197,253,.35);
    border-radius: 20px;

    background:
        linear-gradient(
            145deg,
            rgba(237,244,255,.95),
            rgba(224,231,255,.72)
        );

    color: var(--blue);

    box-shadow:
        0 14px 28px rgba(37,99,235,.10),
        0 0 25px rgba(37,99,235,.06),
        inset 0 1px 0 rgba(255,255,255,.95);

    animation: none;
}

.notification-empty-icon svg {
    width: 29px;
    height: 29px;
}

.notification-empty-title {
    margin: 0;
    color: var(--text);
    font-size: 18px;
    font-weight: 700;
}

.notification-empty-description {
    max-width: 480px;
    margin: 8px auto 0;
    color: #64748B;
    font-size: 13px;
    line-height: 1.75;
}

/* =========================================================
   ENTRANCE ANIMATION
========================================================= */

@keyframes notificationFadeUp {
    from {
        opacity: 0;
        transform: translateY(14px) scale(.99);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.notification-card {
    animation: notificationFadeUp .48s cubic-bezier(.2,.7,.2,1) both;
}

.notification-card:nth-child(2) {
    animation-delay: .05s;
}

.notification-card:nth-child(3) {
    animation-delay: .10s;
}

.notification-card:nth-child(4) {
    animation-delay: .15s;
}

.notification-card:nth-child(5) {
    animation-delay: .20s;
}

.notification-card:nth-child(6) {
    animation-delay: .25s;
}

@keyframes notificationShine {
    0%, 55% {
        left: -55%;
    }
    78%, 100% {
        left: 135%;
    }
}

@keyframes notificationCardShine {
    0% {
        left: -35%;
    }
    100% {
        left: 135%;
    }
}

@keyframes notificationPulse {
    0%, 100% {
        transform: scale(1);
        opacity: 1;
    }

    50% {
        transform: scale(1.18);
        opacity: .72;
    }
}

@keyframes notificationFloat {
    0%, 100% {
        transform: translate3d(0, 0, 0) scale(1);
    }

    50% {
        transform: translate3d(0, -16px, 0) scale(1.04);
    }
}

@keyframes notificationEmptyFloat {
    0%, 100% {
        transform: translateY(0) rotate(0deg);
    }

    50% {
        transform: translateY(-2px) rotate(1deg);
    }
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .notification-page {
        padding: 28px 25px 50px;
    }

    .notification-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .notification-header-status {
        width: 100%;
    }

    .notification-counter,
    .notification-all-read {
        width: 100%;
    }

    .notification-card:hover {
        transform: translateY(-2px);
    }
}

@media (max-width: 700px) {

    .notification-page {
        padding: 23px 17px 45px;
    }

    .notification-title {
        font-size: 28px;
    }

    .notification-description {
        font-size: 13px;
    }

    .notification-action-bar {
        align-items: flex-start;
        flex-direction: column;
    }

    .notification-mark-all {
        width: 100%;
    }

    .notification-top {
        flex-direction: column;
        gap: 6px;
    }

    .notification-time {
        order: 2;
    }

    .notification-card:hover {
        transform: translateY(-2px);
    }
}

@media (max-width: 520px) {

    .notification-title {
        font-size: 25px;
    }

    .notification-eyebrow {
        font-size: 12px;
    }

    .notification-card-inner {
        gap: 11px;
        padding: 15px;
    }

    .notification-icon {
        width: 39px;
        height: 39px;
        border-radius: 11px;
    }

    .notification-icon svg {
        width: 18px;
        height: 18px;
    }

    .notification-name {
        font-size: 13px;
    }

    .notification-message {
        font-size: 12px;
    }

    .notification-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .notification-mark-read {
        width: 100%;
    }

    .notification-empty {
        padding: 45px 20px;
    }
}


/* =========================================================
   HERO MOTION
========================================================= */

@keyframes notificationHeroEnter {
    from {
        opacity: 0;
        transform: translateY(18px) scale(.985);
        filter: blur(2px);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
        filter: blur(0);
    }
}

@keyframes notificationHeroFloat {
    0%, 100% {
        transform: translate3d(0, 0, 0) scale(1);
    }

    50% {
        transform: translate3d(-8px, 14px, 0) scale(1.035);
    }
}

@media (max-width: 900px) {

    .notification-page {
        padding: 32px 25px 55px;
    }

    .notification-hero {
        min-height: 195px;
        padding: 32px 36px;
        border-radius: 24px;
    }

    .notification-title {
        font-size: 32px;
    }

    .notification-description {
        font-size: 13px;
    }

    .notification-hero-status {
        right: 22px;
        bottom: 18px;
    }

    .notification-card:hover {
        transform: translateY(-2px);
    }
}

@media (max-width: 700px) {

    .notification-page {
        padding: 25px 17px 45px;
    }

    .notification-breadcrumb {
        margin-bottom: 20px;
        font-size: 13px;
    }

    .notification-hero {
        min-height: 185px;
        padding: 28px 25px 30px;
        border-radius: 21px;
    }

    .notification-hero::before {
        width: 330px;
        height: 330px;
        right: -180px;
        top: -165px;
    }

    .notification-eyebrow {
        font-size: 12px;
        letter-spacing: .09em;
    }

    .notification-title {
        font-size: 28px;
    }

    .notification-description {
        max-width: 100%;
        margin-top: 10px;
        font-size: 13px;
        line-height: 1.7;
    }

    .notification-hero-status {
        position: relative;
        right: auto;
        bottom: auto;
        width: fit-content;
        margin-top: 18px;
    }

    .notification-action-bar {
        align-items: flex-start;
        flex-direction: column;
    }

    .notification-mark-all {
        width: 100%;
    }

    .notification-top {
        flex-direction: column;
        gap: 6px;
    }

    .notification-time {
        order: 2;
    }

    .notification-card:hover {
        transform: translateY(-2px);
    }
}

@media (max-width: 520px) {

    .notification-title {
        font-size: 25px;
    }

    .notification-hero {
        min-height: 175px;
        padding: 24px 20px 25px;
        border-radius: 19px;
    }

    .notification-hero-status {
        margin-top: 15px;
        padding: 7px 9px;
        font-size: 12px;
    }

    .notification-card-inner {
        gap: 11px;
        padding: 15px;
    }

    .notification-icon {
        width: 39px;
        height: 39px;
        border-radius: 11px;
    }

    .notification-icon svg {
        width: 18px;
        height: 18px;
    }

    .notification-name {
        font-size: 13px;
    }

    .notification-message {
        font-size: 12px;
    }

    .notification-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .notification-mark-read {
        width: 100%;
    }

    .notification-empty {
        padding: 45px 20px;
    }
}

/* =========================================================
   REDUCED MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .notification-page::before,
    .notification-page::after,
    .notification-eyebrow-dot,
    .notification-empty-icon,
    .notification-card,
    .notification-success,
    .notification-hero-wrap,
    .notification-hero,
    .notification-hero::before,
    .notification-hero::after {
        animation: none !important;
    }

    .notification-card,
    .notification-hero,
    .notification-counter,
    .notification-all-read,
    .notification-mark-all,
    .notification-mark-read,
    .notification-icon {
        transition: none !important;
    }

    .notification-card:hover,
    .notification-hero:hover {
        transform: none !important;
    }
}
/* =========================================================
   FINAL COMPACT HERO ADJUSTMENT
   Disamakan dengan halaman Status Pendaftaran:
   hero lebih ringkas, tetap premium, 3D, dan interaktif.
   UI ONLY — backend/route/flow tidak diubah.
========================================================= */

.notification-hero {
    min-height: 210px;
    padding: 34px 42px;
}

.notification-title {
    font-size: 36px;
}

.notification-description {
    max-width: 720px;
    margin-top: 10px;
    font-size: 14px;
    line-height: 1.65;
}

.notification-hero-status {
    right: 28px;
    bottom: 22px;
}

.notification-empty {
    padding: 55px 25px;
}

@media (max-width: 900px) {
    .notification-page {
        padding: 30px 25px 50px;
    }

    .notification-hero {
        min-height: 195px;
        padding: 32px 36px;
    }

    .notification-title {
        font-size: 32px;
    }

    .notification-description {
        font-size: 13px;
    }

    .notification-hero-status {
        right: 22px;
        bottom: 18px;
    }
}

@media (max-width: 700px) {
    .notification-page {
        padding: 24px 17px 42px;
    }

    .notification-hero {
        min-height: 185px;
        padding: 28px 25px 30px;
    }

    .notification-title {
        font-size: 28px;
    }

    .notification-description {
        font-size: 13px;
        line-height: 1.65;
    }

    .notification-hero-status {
        position: relative;
        right: auto;
        bottom: auto;
        margin-top: 18px;
    }
}

@media (max-width: 520px) {
    .notification-hero {
        min-height: 175px;
        padding: 24px 20px 25px;
    }

    .notification-title {
        font-size: 25px;
    }

    .notification-hero-status {
        margin-top: 15px;
        padding: 7px 9px;
        font-size: 12px;
    }

    .notification-empty {
        padding: 45px 20px;
    }
}


/* PERBAIKAN NO. 2: saluran pengiriman notifikasi */
.notification-channel {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-left: 6px;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
}

.notification-channel.channel-website { background: #eff6ff; color: #1d4ed8; }
.notification-channel.channel-email { background: #fef3c7; color: #92400e; }
.notification-channel.channel-whatsapp { background: #dcfce7; color: #15803d; }


/* =========================================================
   KARTU NOTIFIKASI: TENANG & SESUAI ISI
========================================================= */

.notification-card {
    border: 0 !important;
    border-left: 0 !important;
    background: #FFFFFF !important;
}

.notification-card::before,
.notification-card::after {
    display: none !important;
}

.notification-card.unread {
    background: #FFFFFF !important;
    box-shadow: inset 4px 0 0 var(--tone, #2563EB), 0 1px 2px rgba(15,23,42,.04), 0 10px 28px rgba(15,23,42,.05) !important;
}

.notification-card.tone-warning { --tone: #D97706; --tone-bg: #FFFBEB; }
.notification-card.tone-danger  { --tone: #DC2626; --tone-bg: #FEF2F2; }
.notification-card.tone-success { --tone: #16A34A; --tone-bg: #ECFDF3; }
.notification-card.tone-info    { --tone: #2563EB; --tone-bg: #EFF6FF; }

.notification-card .notification-icon {
    background: var(--tone-bg) !important;
    color: var(--tone) !important;
    border: 0 !important;
    box-shadow: none !important;
}

.notification-card .notification-type {
    background: var(--tone-bg) !important;
    color: var(--tone) !important;
    border-color: transparent !important;
}

.notification-card .notification-name {
    font-size: 15px !important;
    font-weight: 600 !important;
}

.notification-card .notification-message {
    font-size: 14px !important;
    line-height: 1.6 !important;
}

.notification-card .notification-time {
    color: #64748B !important;
    font-size: 12px !important;
    white-space: nowrap;
}

.notification-card .notification-new-badge {
    background: var(--tone-bg) !important;
    color: var(--tone) !important;
    border: 0 !important;
}

</style>



<div class="notification-page">

    <div class="notification-container">



        {{-- =====================================================
             BREADCRUMB
        ====================================================== --}}
        <nav class="notification-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('mahasiswa.dashboard') }}">
                Dashboard
            </a>

            <svg
                class="notification-breadcrumb-chevron"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="m9 18 6-6-6-6"/>
            </svg>

            <span class="notification-breadcrumb-current">
                Notifikasi
            </span>
        </nav>

        {{-- =====================================================
             PREMIUM INTERACTIVE HERO
             UI ONLY — tidak mengubah backend / route / flow
        ====================================================== --}}
        <div class="notification-hero-wrap">
            <section class="notification-hero" data-notification-hero>

                <span class="notification-hero-shine" aria-hidden="true"></span>

                <div class="notification-hero-content">

                    <div class="notification-eyebrow">
                        <span class="notification-eyebrow-dot"></span>
                        Portal Magang Diskominfo
                    </div>

                    <h1 class="notification-title">
                        Notifikasi
                    </h1>

                    <p class="notification-description">
                        Informasi terbaru mengenai pendaftaran dan
                        perkembangan magang Anda.
                    </p>

                </div>

                <div class="notification-hero-status">
                    <span class="notification-hero-status-dot"></span>
                    Pusat informasi aktif
                </div>

            </section>
        </div>


        {{-- =====================================================
             SUCCESS
        ====================================================== --}}

        @if(session('success'))

            <div class="notification-success">

                <div class="notification-success-icon">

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
             ACTION BAR
        ====================================================== --}}

        @if($unreadCount > 0)

            <div class="notification-action-bar">

                <div class="notification-action-info">

                    Anda memiliki
                    <strong>{{ $unreadCount }}</strong>
                    notifikasi yang belum dibaca.

                </div>


                <form
                    action="{{ route('mahasiswa.notifikasi.read.all') }}"
                    method="POST"
                    style="margin:0;"
                >

                    @csrf

                    @method('PUT')

                    <button
                        type="submit"
                        class="notification-mark-all"
                    >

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

                        Tandai Semua Sudah Dibaca

                    </button>

                </form>

            </div>

        @endif


        {{-- =====================================================
             LIST
        ====================================================== --}}

        @if($notifications->isEmpty())

            <section class="notification-empty">

                <div class="notification-empty-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >

                        <path
                            d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"
                        />

                        <path d="M10 21h4"/>

                    </svg>

                </div>


                <h2 class="notification-empty-title">
                    Belum Ada Notifikasi
                </h2>


                <p class="notification-empty-description">
                    Belum ada informasi terbaru untuk Anda.
                    Notifikasi mengenai proses magang akan
                    muncul di halaman ini.
                </p>

            </section>


        @else

            <section class="notification-list">


                @foreach($notifications as $notification)


                    @php

                        $isUnread =
                            $notification->isUnread();

                        $isStatus =
                            $notification->type
                            === 'pendaftaran_status';

                        $isNew =
                            $notification->type
                            === 'pendaftaran_baru';

                        /* Warna & ikon mengikuti isi notifikasi */
                        $teksNotif = strtolower($notification->title . ' ' . $notification->type . ' ' . \Illuminate\Support\Str::limit((string) $notification->message, 60));
                        $tone = match (true) {
                            str_contains($teksNotif, 'perbaikan') => 'warning',
                            str_contains($teksNotif, 'ditolak') => 'danger',
                            str_contains($teksNotif, 'diterima'),
                            str_contains($teksNotif, 'selesai'),
                            str_contains($teksNotif, 'sertifikat'),
                            str_contains($teksNotif, 'surat_balasan'),
                            str_contains($teksNotif, 'konfirmasi') => 'success',
                            default => 'info',
                        };
                        $toneLabel = match ($tone) {
                            'warning' => 'Perlu Perbaikan',
                            'danger' => 'Ditolak',
                            'success' => $notification->typeLabel(),
                            default => $notification->typeLabel(),
                        };

                    @endphp


                    <article
                        class="
                            notification-card
                            tone-{{ $tone }}
                            {{ $isUnread ? 'unread' : '' }}
                        "
                        data-read-url="{{ route('mahasiswa.notifikasi.read', $notification->id) }}"
                        aria-expanded="false"
                    >


                        <div class="notification-card-inner">


                            {{-- =================================================
                                 ICON
                            ================================================== --}}

                            <div class="notification-icon tone-{{ $tone }}">
                                @if($tone === 'warning')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>
                                @elseif($tone === 'danger')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m15 9-6 6M9 9l6 6"/></svg>
                                @elseif($tone === 'success')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.4 2.4 4.6-5"/></svg>
                                @else
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
                                @endif
                            </div>


                            {{-- =================================================
                                 CONTENT
                            ================================================== --}}

                            <div class="notification-body">


                                <div class="notification-top">


                                    <div>

                                        <div class="notification-heading">

                                            <h2 class="notification-name">
                                                {{ $notification->title }}
                                            </h2>


                                            @if($isUnread)

                                                <span class="notification-new-badge">
                                                    Baru
                                                </span>

                                            @endif

                                        </div>


                                        <p class="notification-message">
                                            {{ $notification->message }}
                                        </p>


                                        <div class="notification-type-row">

                                            <span class="notification-type tone-{{ $tone }}">
                                                {{ $toneLabel }}
                                            </span>


                                            {{-- SALURAN: WEBSITE / EMAIL / WHATSAPP --}}
                                            <span class="notification-channel {{ $notification->channelClass() }}">
                                                {{ $notification->channelLabel() }}
                                            </span>

                                        </div>

                                    </div>


                                    <div class="notification-time">

                                        <span title="{{ $notification->waktuKirim()?->format('d/m/Y H:i') }}">
                                            {{ $notification->waktuKirim()?->locale('id')->diffForHumans() }}
                                        </span>

                                    </div>


                                </div>


                                {{-- =================================================
                                     FOOTER
                                ================================================== --}}

                                <div class="notification-footer">


                                    @if($isUnread)

                                        <span class="notification-read-status unread">

                                            <span class="notification-read-dot"></span>

                                            Belum dibaca

                                        </span>

                                    @else

                                        <span class="notification-read-status read">

                                            <span class="notification-read-dot"></span>

                                            Sudah dibaca

                                        </span>

                                    @endif


                                    @if($isUnread)

                                        <form
                                            action="{{
                                                route(
                                                    'mahasiswa.notifikasi.read',
                                                    $notification->id
                                                )
                                            }}"
                                            method="POST"
                                            style="margin:0;"
                                        >

                                            @csrf

                                            @method('PUT')

                                            <button
                                                type="submit"
                                                class="notification-mark-read"
                                            >
                                                Tandai Sudah Dibaca
                                            </button>

                                        </form>

                                    @endif


                                </div>


                            </div>


                        </div>

                                            {{-- tampil setelah kartu dibuka --}}
                        <a href="{{ route('mahasiswa.notifikasi.buka', $notification) }}"
                           class="notif-open-link"
                           aria-label="Buka halaman terkait: {{ $notification->title }}">Buka halaman terkait →</a>

                    </article>


                @endforeach


            </section>

        @endif


    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    /*
     * =========================================================
     * PREMIUM INTERACTION
     * UI ONLY — tidak menyentuh backend, route, form, atau data.
     * =========================================================
     */

    const hero = document.querySelector('[data-notification-hero]');

    if (hero && window.matchMedia('(hover: hover)').matches) {
        hero.addEventListener('pointermove', function (event) {
            const rect = hero.getBoundingClientRect();

            const x = event.clientX - rect.left;
            const y = event.clientY - rect.top;

            const percentX = (x / rect.width) * 100;
            const percentY = (y / rect.height) * 100;

            const rotateY = ((x / rect.width) - 0.5) * 4;
            const rotateX = ((y / rect.height) - 0.5) * -3;

            hero.style.setProperty('--hero-mx', percentX + '%');
            hero.style.setProperty('--hero-my', percentY + '%');
            hero.style.setProperty('--hero-rx', rotateX.toFixed(2) + 'deg');
            hero.style.setProperty('--hero-ry', rotateY.toFixed(2) + 'deg');
        });

        hero.addEventListener('pointerenter', function () {
            hero.style.setProperty('--hero-shine-opacity', '1');
        });

        hero.addEventListener('pointerleave', function () {
            hero.style.setProperty('--hero-mx', '92%');
            hero.style.setProperty('--hero-my', '35%');
            hero.style.setProperty('--hero-rx', '0deg');
            hero.style.setProperty('--hero-ry', '0deg');
            hero.style.setProperty('--hero-shine-x', '-45%');
            hero.style.setProperty('--hero-shine-opacity', '0');
        });
    }

    /*
     * Interactive notification cards:
     * glow mengikuti posisi cursor tanpa mengubah perilaku form.
     */
    const cards = document.querySelectorAll('.notification-card');

    if (cards.length && window.matchMedia('(hover: hover)').matches) {
        cards.forEach(function (card) {
            card.addEventListener('pointermove', function (event) {
                const rect = card.getBoundingClientRect();

                const x = event.clientX - rect.left;
                const y = event.clientY - rect.top;

                const percentX = (x / rect.width) * 100;
                const percentY = (y / rect.height) * 100;

                card.style.setProperty('--mouse-x', percentX + '%');
                card.style.setProperty('--mouse-y', percentY + '%');
            });

            card.addEventListener('pointerleave', function () {
                card.style.setProperty('--mouse-x', '50%');
                card.style.setProperty('--mouse-y', '50%');
            });
        });
    }
});
</script>

@endsection