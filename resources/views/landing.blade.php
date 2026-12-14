<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <!--
    <link rel="icon" type="image/png" href="{{ asset('public/build/assets/img/logo1.png') }}">
    -->
    
    <link rel="icon" type="image/png" href="{{ asset('build/assets/img/logo1.png') }}">

    <title>
        Portal Magang Diskominfo Kabupaten Grobogan
    </title>

    <meta
        name="description"
        content="Portal Magang Diskominfo Kabupaten Grobogan untuk informasi divisi dan pendaftaran program magang."
    >

    @include('partials.design-system')

    <style>
        :root {
            --blue: #2563eb;
            --blue-dark: #123b8f;
            --blue-soft: #eff6ff;
            --blue-pale: #f6f9ff;
            --text: #172033;
            --muted: #64748b;
            --border: #e2e8f0;
            --white: #ffffff;
            --success: #16a34a;
            --shadow: 0 20px 55px rgba(37, 99, 235, .10);
            --radius-lg: 24px;
            --radius-md: 16px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--ds-font);
            color: var(--text);
            background: var(--white);
            line-height: 1.6;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        /*
         | Perbaikan no. 7: "overflow: hidden" membuat header
         | (position: sticky) ikut tergulir. "clip" tetap memotong
         | elemen yang keluar layar tanpa mematikan sticky.
         */
        .landing {
            overflow-x: clip;
        }

        .container {
            width: min(1180px, calc(100% - 40px));
            margin-inline: auto;
        }

        /* =====================================================
           NAVBAR
        ====================================================== */

        .navbar {
            position: -webkit-sticky;
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, .9);
        }

        .navbar-inner {
            min-height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            font-weight: 700;
            color: var(--blue);
            white-space: nowrap;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            color: var(--white);
            background: linear-gradient(135deg, #2563eb, #4f7ff0);
            box-shadow: 0 8px 20px rgba(37, 99, 235, .20);
            font-size: 17px;
            font-weight: 700;
        }

        .brand-text {
            font-size: 15px;
            line-height: 1.2;
        }

        .brand-subtitle {
            display: block;
            margin-top: 2px;
            font-size: 12px;
            font-weight: 600;
            color: #64748B;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 27px;
        }

        .nav-link {
            position: relative;
            padding: 25px 0;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            transition: color .2s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--blue);
        }

        .nav-link.active::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 17px;
            height: 2px;
            border-radius: 99px;
            background: var(--blue);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .nav-login {
            padding: 10px 13px;
            color: var(--blue);
            font-size: 12px;
            font-weight: 700;
        }

        .nav-register {
            padding: 10px 17px;
            border-radius: 8px;
            color: var(--white);
            background: var(--blue);
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 7px 16px rgba(37, 99, 235, .18);
        }

        .mobile-toggle {
            display: none;
            border: 0;
            background: transparent;
            color: var(--text);
            cursor: pointer;
        }

        /* =====================================================
           HERO
        ====================================================== */

        .hero {
            position: relative;
            background:
                radial-gradient(
                    circle at 82% 30%,
                    rgba(37, 99, 235, .12),
                    transparent 29%
                ),
                linear-gradient(
                    180deg,
                    #f7faff 0%,
                    #f4f8ff 100%
                );
            padding: 76px 0 52px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.02fr .98fr;
            align-items: center;
            gap: 60px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border: 1px solid #dbeafe;
            border-radius: 999px;
            color: var(--blue);
            background: #eff6ff;
            font-size: 12px;
            font-weight: 700;
        }

        .hero-badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--success);
            box-shadow: 0 0 0 4px rgba(22, 163, 74, .10);
        }

        .hero-title {
            max-width: 650px;
            margin-top: 17px;
            font-size: clamp(32px, 4vw, 46px);
            line-height: 1.06;
            letter-spacing: -0.02em;
            font-weight: 700;
        }

        .hero-title span {
            display: block;
            color: var(--blue);
        }

        .hero-description {
            max-width: 600px;
            margin-top: 20px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 11px;
            margin-top: 28px;
        }

        .button-primary,
        .button-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 45px;
            padding: 0 19px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            transition:
                transform .2s ease,
                box-shadow .2s ease,
                background .2s ease;
        }

        .button-primary {
            color: var(--white);
            background: var(--blue);
            box-shadow: 0 12px 25px rgba(37, 99, 235, .18);
        }

        .button-secondary {
            color: var(--blue);
            background: #eaf2ff;
        }

        .button-primary:hover,
        .button-secondary:hover {
            transform: translateY(-2px);
        }

        .hero-visual {
            position: relative;
        }

        .hero-image-frame {
            position: relative;
            min-height: 380px;
            padding: 8px;
            border: 3px solid rgba(255, 255, 255, .96);
            border-radius: 28px;
            background: #dbeafe;
            box-shadow:
                0 22px 24px rgba(15, 23, 42, .14),
                0 0 0 1px rgba(37, 99, 235, .08);
            overflow: hidden;
        }

        .hero-image-frame img {
            width: 100%;
            height: 100%;
            min-height: 364px;
            display: block;
            object-fit: cover;
            border-radius: 20px;
        }

        .hero-empty {
            min-height: 364px;
            border-radius: 20px;
            display: grid;
            place-items: center;
            padding: 40px;
            text-align: center;
            color: #64748b;
            background:
                linear-gradient(
                    135deg,
                    #eaf2ff,
                    #f8fbff
                );
        }

        .hero-empty-icon {
            width: 78px;
            height: 78px;
            margin: 0 auto 15px;
            border-radius: 22px;
            display: grid;
            place-items: center;
            color: var(--blue);
            background: #dbeafe;
        }

        .hero-floating {
            position: absolute;
            left: -24px;
            bottom: 28px;
            padding: 14px 17px;
            border: 1px solid rgba(226, 232, 240, .9);
            border-radius: 14px;
            background: rgba(255, 255, 255, .95);
            box-shadow: var(--shadow);
        }

        .hero-floating-label {
            color: #64748B;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .hero-floating-value {
            margin-top: 3px;
            color: var(--blue);
            font-size: 16px;
            font-weight: 700;
        }

        /* =====================================================
           STATS
        ====================================================== */

        .stats {
            padding: 0 0 66px;
            background: #f4f8ff;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .stat-card {
            padding: 22px 18px;
            text-align: center;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: var(--white);
            box-shadow: 0 10px 30px rgba(15, 23, 42, .04);
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            margin: 0 auto 10px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: var(--blue);
            background: #eaf2ff;
        }

        .stat-number {
            color: var(--blue);
            font-size: 24px;
            line-height: 1.2;
            font-weight: 700;
        }

        .stat-label {
            margin-top: 4px;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
        }

        /* =====================================================
           SECTIONS
        ====================================================== */

        .section {
            padding: 90px 0;
        }

        .section-soft {
            background: var(--blue-pale);
        }

        .section-heading {
            max-width: 690px;
            margin: 0 auto 42px;
            text-align: center;
        }

        .section-eyebrow {
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .10em;
        }

        .section-title {
            margin-top: 8px;
            font-size: clamp(24px, 3vw, 32px);
            line-height: 1.15;
            letter-spacing: -0.02em;
            font-weight: 700;
        }

        .section-description {
            margin-top: 12px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        /* =====================================================
           ABOUT
        ====================================================== */

        .about-grid {
            display: grid;
            grid-template-columns: .95fr 1.05fr;
            align-items: center;
            gap: 70px;
        }

        .about-visual {
            min-height: 390px;
            padding: 10px;
            border-radius: 26px;
            background: linear-gradient(145deg, #e8f1ff, #f8fbff);
            border: 1px solid #dbeafe;
        }

        .about-visual-inner {
            height: 100%;
            min-height: 370px;
            padding: 34px;
            border-radius: 20px;
            background:
                radial-gradient(
                    circle at 30% 25%,
                    rgba(37, 99, 235, .15),
                    transparent 30%
                ),
                linear-gradient(
                    145deg,
                    #ffffff,
                    #eef5ff
                );
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .about-number {
            color: var(--blue);
            font-size: 58px;
            line-height: 1;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .about-number-label {
            max-width: 260px;
            margin-top: 9px;
            color: #475569;
            font-size: 13px;
            font-weight: 700;
        }

        .about-content .section-eyebrow {
            display: inline-block;
        }

        .about-title {
            margin-top: 8px;
            font-size: 34px;
            line-height: 1.18;
            letter-spacing: -0.02em;
            font-weight: 700;
        }

        .about-text {
            margin-top: 15px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.85;
        }

        .about-points {
            display: grid;
            gap: 14px;
            margin-top: 25px;
        }

        .about-point {
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .point-icon {
            flex: 0 0 auto;
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            color: var(--blue);
            background: #eff6ff;
        }

        .point-title {
            font-size: 12px;
            font-weight: 700;
        }

        .point-text {
            margin-top: 2px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* =====================================================
           DIVISIONS
        ====================================================== */

        .division-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .division-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 19px;
            background: var(--white);
            box-shadow: 0 10px 35px rgba(15, 23, 42, .04);
            transition:
                transform .2s ease,
                box-shadow .2s ease;
        }

        .division-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 24px rgba(37, 99, 235, .10);
        }

        .division-image {
            width: 100%;
            height: 180px;
            display: block;
            object-fit: cover;
            background: #eef4ff;
        }

        .division-image-empty {
            width: 100%;
            height: 180px;
            display: grid;
            place-items: center;
            color: #93b1ed;
            background:
                linear-gradient(
                    135deg,
                    #eef5ff,
                    #f8fbff
                );
        }

        .division-card-body {
            padding: 21px;
        }

        .division-category {
            color: var(--blue);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .division-name {
            margin-top: 7px;
            font-size: 19px;
            line-height: 1.25;
            font-weight: 700;
        }

        .division-description {
            display: -webkit-box;
            margin-top: 10px;
            overflow: hidden;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }

        .division-footer {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #eef2f7;
        }

        .division-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #15803d;
            font-size: 12px;
            font-weight: 700;
        }

        .division-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #22c55e;
        }

        .division-empty {
            padding: 35px;
            text-align: center;
            border: 1px dashed #cbd5e1;
            border-radius: 18px;
            color: var(--muted);
            background: #fff;
            grid-column: 1 / -1;
        }

        /* =====================================================
           PROCESS
        ====================================================== */

        /* =====================================================
           PREMIUM PROCESS / ALUR PENDAFTARAN
        ====================================================== */

        .process {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 8% 45%, rgba(37,99,235,.07), transparent 25%),
                radial-gradient(circle at 92% 20%, rgba(96,165,250,.08), transparent 24%),
                #ffffff;
        }

        .process::before {
            content: "";
            position: absolute;
            width: 520px;
            height: 520px;
            left: -300px;
            bottom: -300px;
            border-radius: 50%;
            border: 1px solid rgba(37,99,235,.08);
            box-shadow:
                0 0 0 45px rgba(37,99,235,.025),
                0 0 0 90px rgba(37,99,235,.018);
            pointer-events: none;
    display: none;
}

        .process-heading-wrap {
            position: relative;
            z-index: 2;
        }

        .process-grid {
            position: relative;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-top: 58px;
        }

        .process-line {
            position: absolute;
            top: 35px;
            left: 11%;
            right: 11%;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(
                90deg,
                #dbeafe,
                #93c5fd,
                #dbeafe
            );
            z-index: 0;
        }

        .process-line::after {
            content: "";
            position: absolute;
            inset: 0;
            transform-origin: left;
            background: var(--ds-gradient);
            border-radius: inherit;
            animation: none;
        }

        @keyframes processProgress {
            0%, 15% { transform: scaleX(0); opacity: .35; }
            55% { transform: scaleX(.75); opacity: .75; }
            85%, 100% { transform: scaleX(1); opacity: .35; }
        }

        .process-item {
            position: relative;
            z-index: 1;
            min-width: 0;
            text-align: center;
        }

        .process-card {
            position: relative;
            min-height: 250px;
            padding: 0 18px 25px;
            border: 1px solid #e5edf8;
            border-radius: 22px;
            background: rgba(255,255,255,.94);
            box-shadow: 0 12px 34px rgba(15,23,42,.045);
            transition:
                transform .3s cubic-bezier(.2,.8,.2,1),
                box-shadow .3s ease,
                border-color .3s ease;
        }

        .process-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: linear-gradient(
                145deg,
                rgba(255,255,255,.8),
                transparent 55%
            );
            pointer-events: none;
        }

        .process-card:hover {
            transform: translateY(-2px);
            border-color: #bfdbfe;
            box-shadow:
                0 24px 24px rgba(37,99,235,.10),
                0 4px 12px rgba(15,23,42,.04);
        }

        .process-number {
            position: relative;
            z-index: 3;
            width: 70px;
            height: 70px;
            margin: 0 auto 22px;
            display: grid;
            place-items: center;
            border: 7px solid #eff6ff;
            border-radius: 50%;
            color: #ffffff;
            background: linear-gradient(145deg,#2563eb,#4f7ff0);
            box-shadow:
                0 12px 28px rgba(37,99,235,.22),
                0 0 0 1px rgba(37,99,235,.08);
            font-size: 18px;
            font-weight: 700;
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .process-card:hover .process-number {
            transform: scale(1.08);
            box-shadow:
                0 16px 34px rgba(37,99,235,.28),
                0 0 0 8px rgba(219,234,254,.65);
        }

        .process-number::after {
            content: "";
            position: absolute;
            width: 10px;
            height: 10px;
            top: 4px;
            right: 6px;
            border-radius: 50%;
            background: rgba(255,255,255,.65);
        }

        .process-kicker {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 8px;
            padding: 5px 9px;
            border-radius: 999px;
            color: #2563eb;
            background: #eff6ff;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
        }

        .process-title {
            font-size: 16px;
            line-height: 1.3;
            font-weight: 700;
            letter-spacing: -.02em;
        }

        .process-text {
            max-width: 220px;
            margin: 9px auto 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.75;
        }

        .process-arrow {
            position: absolute;
            top: 30px;
            right: -13px;
            z-index: 4;
            width: 27px;
            height: 27px;
            display: grid;
            place-items: center;
            border: 1px solid #dbeafe;
            border-radius: 50%;
            color: #2563eb;
            background: #ffffff;
            box-shadow: 0 7px 18px rgba(37,99,235,.10);
        }

        .process-summary {
            position: relative;
            z-index: 2;
            width: min(650px, 100%);
            margin: 40px auto 0;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 1px solid #dbeafe;
            border-radius: 15px;
            color: #47617f;
            background: linear-gradient(135deg,#f8fbff,#eff6ff);
            box-shadow: 0 10px 28px rgba(37,99,235,.05);
            font-size: 11px;
            line-height: 1.6;
            text-align: center;
        }

        .process-summary-icon {
            flex: 0 0 auto;
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            color: #2563eb;
            background: #ffffff;
            box-shadow: 0 5px 14px rgba(37,99,235,.08);
        }

        @media (max-width: 1000px) {
            .process-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 22px;
            }

            .process-line {
                display: none;
            }

            .process-card {
                min-height: 235px;
            }

            .process-arrow {
                display: none;
            }
        }

        @media (max-width: 760px) {
            .process-grid {
                grid-template-columns: 1fr;
                gap: 18px;
                margin-top: 42px;
            }

            .process-card {
                min-height: auto;
                padding: 0 22px 25px;
            }

            .process-number {
                width: 64px;
                height: 64px;
                margin-bottom: 18px;
            }

            .process-summary {
                align-items: flex-start;
                text-align: left;
            }
        }

        /* =====================================================
           BENEFITS
        ====================================================== */

        .benefit-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 17px;
        }

        .benefit-card {
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: var(--white);
        }

        .benefit-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: var(--blue);
            background: #eff6ff;
        }

        .benefit-title {
            margin-top: 15px;
            font-size: 14px;
            font-weight: 700;
        }

        .benefit-text {
            margin-top: 6px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        /* =====================================================
           FAQ
        ====================================================== */

        .faq-list {
            width: min(760px, 100%);
            margin: 0 auto;
            display: grid;
            gap: 10px;
        }

        .faq-item {
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--white);
            overflow: hidden;
        }

        .faq-question {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 17px 19px;
            border: 0;
            color: var(--text);
            background: transparent;
            text-align: left;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
        }

        .faq-icon {
            transition: transform .2s ease;
        }

        .faq-answer {
            display: none;
            padding: 0 19px 18px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.75;
        }

        .faq-item.open .faq-answer {
            display: block;
        }

        .faq-item.open .faq-icon {
            transform: rotate(180deg);
        }

        /* =====================================================
           CTA
        ====================================================== */

        .cta {
            padding: 85px 0;
            background:
                radial-gradient(
                    circle at 20% 20%,
                    rgba(255,255,255,.15),
                    transparent 25%
                ),
                linear-gradient(
                    135deg,
                    #1556c7,
                    #2563eb
                );
        }

        .cta-inner {
            max-width: 760px;
            margin: 0 auto;
            text-align: center;
            color: var(--white);
        }

        .cta-title {
            font-size: clamp(24px, 3vw, 32px);
            line-height: 1.15;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .cta-text {
            margin-top: 12px;
            color: #dbeafe;
            font-size: 13px;
        }

        .cta-button {
            display: inline-flex;
            margin-top: 24px;
            padding: 12px 20px;
            border-radius: 9px;
            color: var(--blue);
            background: var(--white);
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 12px 30px rgba(15, 23, 42, .15);
        }

        /* =====================================================
           FOOTER
        ====================================================== */

        .footer {
            padding: 48px 0 22px;
            background: #f8fafc;
            border-top: 1px solid var(--border);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr .8fr .9fr;
            gap: 55px;
        }

        .footer-brand {
            color: var(--text);
            font-size: 15px;
            font-weight: 700;
        }

        .footer-description {
            max-width: 330px;
            margin-top: 9px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .footer-heading {
            color: var(--blue);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .footer-links {
            display: grid;
            gap: 7px;
            margin-top: 12px;
        }

        .footer-links a {
            color: var(--muted);
            font-size: 12px;
        }

        .footer-links a:hover {
            color: var(--blue);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 38px;
            padding-top: 17px;
            border-top: 1px solid var(--border);
            color: #64748B;
            font-size: 12px;
        }

        /* =====================================================
           RESPONSIVE
        ====================================================== */

        @media (max-width: 1000px) {
            .nav-links {
                gap: 15px;
            }

            .hero-grid,
            .about-grid {
                grid-template-columns: 1fr;
            }

            .hero-content {
                max-width: 720px;
            }

            .hero-visual {
                max-width: 700px;
            }

            .division-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .process-line {
                left: 12%;
                right: 12%;
            }
        }

        @media (max-width: 760px) {
            .container {
                width: min(100% - 28px, 680px);
            }

            .nav-links,
            .nav-actions {
                display: none;
            }

            .mobile-toggle {
                display: block;
            }

            .navbar.mobile-open .nav-links {
                position: absolute;
                top: 72px;
                left: 14px;
                right: 14px;
                display: grid;
                gap: 0;
                padding: 8px 15px;
                border: 1px solid var(--border);
                border-radius: 14px;
                background: var(--white);
                box-shadow: var(--shadow);
            }

            .navbar.mobile-open .nav-link {
                padding: 12px 0;
            }

            .navbar.mobile-open .nav-link.active::after {
                display: none;
            }

            .navbar.mobile-open .nav-actions {
                position: absolute;
                top: 260px;
                left: 14px;
                right: 14px;
                display: flex;
                padding: 12px 15px;
                border: 1px solid var(--border);
                border-radius: 14px;
                background: var(--white);
            }

            .hero {
                padding-top: 55px;
            }

            .hero-title {
                font-size: 34px;
            }

            .hero-floating {
                left: 14px;
                bottom: 18px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .division-grid,
            .benefit-grid {
                grid-template-columns: 1fr;
            }

            .process-grid {
                grid-template-columns: 1fr;
                gap: 26px;
            }

            .process-line {
                top: 48px;
                bottom: 48px;
                left: 50%;
                width: 1px;
                height: auto;
                right: auto;
            }

            .process-item {
                position: relative;
                z-index: 2;
                background: transparent;
            }

            .about-visual {
                min-height: 290px;
            }

            .about-visual-inner {
                min-height: 270px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .footer-bottom {
                flex-direction: column;
            }
        }

        @media (max-width: 430px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .hero-title {
                font-size: 28px;
            }

            .hero-actions {
                flex-direction: column;
            }

            .button-primary,
            .button-secondary {
                width: 100%;
            }
        }
    
/* =========================================================
   FINAL PREMIUM LANDING OVERRIDES
   Clean • Modern Government • Soft 3D
========================================================= */

:root{
    --lp-blue:#2563eb;
    --lp-blue-dark:#173b9b;
    --lp-sky:#eff6ff;
    --lp-ink:#102a56;
    --lp-muted:#64748b;
    --lp-line:#e5edf8;
    --lp-radius:24px;
}

html{scroll-behavior:smooth}
body{overflow-x:clip}

/* ---------- subtle page atmosphere ---------- */
main{position:relative}
main::before{
    content:"";
    position:fixed;
    width:420px;height:420px;
    top:15%;right:-230px;
    border-radius:50%;
    background:radial-gradient(circle,rgba(37,99,235,.08),transparent 68%);
    pointer-events:none;
    z-index:-1;
}

/* ---------- navbar ---------- */
header{
    backdrop-filter:blur(18px)!important;
    -webkit-backdrop-filter:blur(18px)!important;
    background:rgba(255,255,255,.82)!important;
    border-bottom:1px solid rgba(226,232,240,.78)!important;
}
.nav-login{
    transition:color .2s ease,background .2s ease;
}
.nav-login:hover{
    color:var(--lp-blue)!important;
    background:#eff6ff;
}
.nav-register{
    background:var(--ds-gradient)!important;
    box-shadow:0 9px 24px rgba(37,99,235,.18);
    transition:transform .2s ease,box-shadow .2s ease;
}
.nav-register:hover{
    transform:translateY(-2px);
    box-shadow:0 13px 30px rgba(37,99,235,.25);
}

/* ---------- hero ---------- */
.hero{
    position:relative;
    padding-top:90px!important;
    padding-bottom:78px!important;
    overflow:hidden;
}
.hero::before{
    content:"";
    position:absolute;
    width:560px;height:560px;
    right:-260px;top:-260px;
    border-radius:50%;
    background:radial-gradient(circle,rgba(96,165,250,.16),rgba(219,234,254,.06) 45%,transparent 70%);
    pointer-events:none;
    display: none;
}
.hero-grid{
    gap:64px!important;
}
.hero-badge{
    border:1px solid #dbeafe!important;
    background:rgba(239,246,255,.75)!important;
    box-shadow:0 8px 26px rgba(37,99,235,.07)!important;
    backdrop-filter:blur(12px);
}
.hero-title{
    letter-spacing: -0.02em!important;
}
.hero-title span{
    background:linear-gradient(135deg,#2563eb,#4f7ff0 60%,#60a5fa);
    -webkit-background-clip:text;
    background-clip:text;
    color:transparent!important;
}
.hero-description{
    color:#5d718e!important;
}
.button-primary{
    position:relative;
    overflow:hidden;
    background:var(--ds-gradient)!important;
    box-shadow:0 12px 28px rgba(37,99,235,.18)!important;
    transition:transform .2s ease,box-shadow .2s ease!important;
}
.button-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 16px 34px rgba(37,99,235,.26)!important;
}
.button-primary::after{
    content:"";
    position:absolute;
    top:0;bottom:0;left:-70%;
    width:45%;
    transform:skewX(-18deg);
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.32),transparent);
    transition:left .7s ease;
}
.button-primary:hover::after{left:135%}
.button-secondary{
    transition:transform .2s ease,background .2s ease,border-color .2s ease!important;
}
.button-secondary:hover{
    transform:translateY(-2px);
    background:#f8fbff!important;
    border-color:#bfdbfe!important;
}

/* ---------- hero image: premium 3D ---------- */
.hero-visual{
    position:relative;
    min-height:500px!important;
    display:flex;
    align-items:center;
    justify-content:center;
    perspective:1200px;
}
.hero-image-frame{
    position:relative;
    width:min(490px,100%);
    height:455px!important;
    border-radius:32px!important;
    overflow:hidden;
    transform-style:preserve-3d;
    border:1px solid rgba(255,255,255,.92)!important;
    background:#eaf2ff!important;
    box-shadow:
        0 34px 24px rgba(30,64,175,.16),
        0 12px 30px rgba(15,23,42,.08),
        inset 0 1px 0 rgba(255,255,255,.95)!important;
    transform:rotateY(-5deg) rotateX(2deg);
    transition:transform .45s cubic-bezier(.2,.8,.2,1),box-shadow .45s ease;
}
.hero-image-frame::before{
    content:"";
    position:absolute;
    inset:0;
    z-index:2;
    background:
        linear-gradient(180deg,rgba(15,23,42,.02) 20%,rgba(15,23,42,.03) 45%,rgba(15,23,42,.58) 100%);
    pointer-events:none;
}
.hero-image-frame::after{
    content:"";
    position:absolute;
    inset:1px;
    border-radius:31px;
    z-index:3;
    pointer-events:none;
    background:linear-gradient(125deg,rgba(255,255,255,.35),transparent 30%,transparent 70%,rgba(255,255,255,.12));
}
.hero-image-frame:hover{
    transform:rotateY(0deg) rotateX(0deg) translateY(-2px);
    box-shadow:
        0 45px 100px rgba(30,64,175,.20),
        0 16px 24px rgba(15,23,42,.10);
}
.hero-image-frame img{
    width:100%!important;
    height:100%!important;
    object-fit:cover!important;
    transform:scale(1.015);
    transition:transform .8s cubic-bezier(.2,.8,.2,1),filter .5s ease;
}
.hero-image-frame:hover img{
    transform:scale(1.06);
    filter:saturate(1.04);
}
.hero-floating{
    position:absolute!important;
    left:-34px!important;
    bottom:34px!important;
    z-index:8!important;
    min-width:220px;
    padding:17px 20px!important;
    border:1px solid rgba(255,255,255,.9)!important;
    border-radius:18px!important;
    background:rgba(255,255,255,.88)!important;
    backdrop-filter:blur(18px)!important;
    box-shadow:0 20px 24px rgba(30,64,175,.15)!important;
    transform:translateZ(60px);
    animation: none;
}
.hero-floating-label{
    color:#64748B!important;
    font-size: 12px!important;
    letter-spacing:.08em;
    text-transform:uppercase;
}
.hero-floating-value{
    margin-top:5px!important;
    color:#173b9b!important;
    font-weight: 700!important;
}
@keyframes floatingBadge{
    0%,100%{transform:translateY(0)}
    50%{transform:translateY(-2px)}
}

/* ---------- stats ---------- */
.stats{
    position:relative;
    padding-top:20px!important;
    padding-bottom:70px!important;
}
.stats-grid{
    gap:18px!important;
}
.stat-card{
    position:relative;
    overflow:hidden;
    border:1px solid var(--lp-line)!important;
    border-radius:20px!important;
    background:rgba(255,255,255,.88)!important;
    box-shadow:0 10px 30px rgba(15,23,42,.045)!important;
    transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease!important;
}
.stat-card::before{
    content:"";
    position:absolute;
    width:110px;height:110px;
    right:-55px;top:-55px;
    border-radius:50%;
    background:radial-gradient(circle,rgba(59,130,246,.12),transparent 70%);
    display: none;
}
.stat-card:hover{
    transform:translateY(-2px)!important;
    border-color:#c7dcff!important;
    box-shadow:0 20px 24px rgba(37,99,235,.09)!important;
}
.stat-icon{
    background:#eff6ff!important;
    color:#2563eb!important;
}

/* ---------- section titles ---------- */
.section-title{
    letter-spacing: -0.02em!important;
}
.section-description{
    color:#6b7f9d!important;
}

/* ---------- division ---------- */
.division-card{
    position:relative;
    overflow:hidden;
    border:1px solid var(--lp-line)!important;
    border-radius:24px!important;
    background:#fff!important;
    box-shadow:0 12px 32px rgba(15,23,42,.055)!important;
    transition:transform .3s cubic-bezier(.2,.8,.2,1),box-shadow .3s ease,border-color .3s ease!important;
}
.division-card:hover{
    transform:translateY(-2px)!important;
    border-color:#c7dcff!important;
    box-shadow:0 25px 24px rgba(37,99,235,.12)!important;
}
.division-card::after{
    content:"";
    position:absolute;
    inset:0;
    pointer-events:none;
    background:linear-gradient(115deg,transparent 28%,rgba(255,255,255,.32) 50%,transparent 72%);
    transform:translateX(-120%);
    transition:transform .8s ease;
}
.division-card:hover::after{transform:translateX(120%)}
.division-image{
    transition:transform .65s cubic-bezier(.2,.8,.2,1),filter .4s ease!important;
}
.division-card:hover .division-image{
    transform:scale(1.055)!important;
    filter:saturate(1.05);
}
.division-card-body{
    background:#fff!important;
}
.division-badge{
    box-shadow:0 7px 18px rgba(37,99,235,.10);
}

/* ---------- perbaikan no. 5: status kuota ---------- */
.division-status.kuota-penuh{
    background:#fef2f2!important;
    color:#dc2626!important;
    border-color:#fecaca!important;
}
.division-card{
    display:flex;
    flex-direction:column;
}
.division-card-body{
    flex:1;
    display:flex;
    flex-direction:column;
}
.division-footer-row{
    margin-top:auto!important;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    flex-wrap:wrap;
}
.division-detail-link{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:7px 12px;
    border-radius:999px;
    background:#eff6ff;
    color:var(--lp-blue);
    font-size:12px;
    font-weight: 700;
    text-decoration:none;
    transition:background .2s ease,transform .2s ease;
}
.division-detail-link:hover{
    background:#dbeafe;
    transform:translateX(2px);
}
.division-jurusan-info{
    margin:8px 0 16px;
    color:#64748b;
    font-size:12px;
    line-height:1.5;
}

/* ---------- process ---------- */
.process-step{
    transition:transform .25s ease;
}
.process-step:hover{transform:translateY(-2px)}
.process-number{
    box-shadow:0 10px 25px rgba(37,99,235,.18)!important;
}

/* ---------- benefits ---------- */
.benefit-card{
    border:1px solid var(--lp-line)!important;
    border-radius:22px!important;
    background:linear-gradient(145deg,#fff,#fbfdff)!important;
    box-shadow:0 10px 28px rgba(15,23,42,.04)!important;
    transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease!important;
}
.benefit-card:hover{
    transform:translateY(-2px)!important;
    border-color:#c7dcff!important;
    box-shadow:0 20px 24px rgba(37,99,235,.09)!important;
}

/* ---------- testimonial ---------- */
.testimonial-card{
    border:1px solid var(--lp-line)!important;
    background:rgba(255,255,255,.9)!important;
    box-shadow:0 15px 24px rgba(15,23,42,.05)!important;
}

/* ---------- FAQ ---------- */
.faq-item{
    border:1px solid var(--lp-line)!important;
    border-radius:18px!important;
    background:#fff!important;
    overflow:hidden;
    transition:border-color .2s ease,box-shadow .2s ease!important;
}
.faq-item:hover{
    border-color:#c7dcff!important;
    box-shadow:0 12px 30px rgba(37,99,235,.06)!important;
}

/* ---------- contact / CTA ---------- */
.cta,.contact{
    position:relative;
    overflow:hidden;
}
.cta::before{
    content:"";
    position:absolute;
    width:460px;height:460px;
    right:-230px;top:-270px;
    border-radius:50%;
    border:1px solid rgba(255,255,255,.10);
    box-shadow:0 0 0 55px rgba(255,255,255,.025),0 0 0 110px rgba(255,255,255,.018);
    pointer-events:none;
    display: none;
}
.cta-button{
    transition:transform .2s ease,box-shadow .2s ease!important;
}
.cta-button:hover{
    transform:translateY(-2px)!important;
    box-shadow:0 16px 35px rgba(15,23,42,.20)!important;
}

/* ---------- reveal animation ---------- */
.lp-reveal{
    opacity:0;
    transform:translateY(24px);
    transition:opacity .7s ease,transform .7s ease;
}
.lp-reveal.is-visible{
    opacity:1;
    transform:none;
}

/* ---------- mobile ---------- */
@media(max-width:900px){
    .hero-grid{gap:40px!important}
    .hero-image-frame{
        transform:none;
        width:min(540px,94vw);
    }
    .hero-floating{
        left:18px!important;
        bottom:22px!important;
    }
}
@media(max-width:600px){
    .hero{
        padding-top:55px!important;
        padding-bottom:55px!important;
    }
    .hero-visual{
        min-height:430px!important;
    }
    .hero-image-frame{
        height:380px!important;
        border-radius:25px!important;
    }
    .hero-floating{
        min-width:190px;
        padding:13px 15px!important;
    }
    .stats{padding-bottom:48px!important}
}
@media(prefers-reduced-motion:reduce){
    *,*::before,*::after{
        animation-duration:.001ms!important;
        animation-iteration-count:1!important;
        scroll-behavior:auto!important;
    }
    .lp-reveal{opacity:1;transform:none}
}

    
/* =========================================================
   PREMIUM FOOTER + IDENTITAS INSTANSI
========================================================= */

.footer {
    position: relative;
    overflow: hidden;
    padding: 64px 0 24px;
    background:
        radial-gradient(circle at 8% 0%, rgba(37,99,235,.08), transparent 30%),
        linear-gradient(180deg, #f8fbff 0%, #f8fafc 100%);
    border-top: 1px solid #e2e8f0;
}

.footer::before {
    content: "";
    position: absolute;
    width: 420px;
    height: 420px;
    right: -240px;
    top: -250px;
    border-radius: 50%;
    border: 1px solid rgba(37,99,235,.06);
    box-shadow:
        0 0 0 55px rgba(37,99,235,.025),
        0 0 0 110px rgba(37,99,235,.015);
    pointer-events: none;
    display: none;
}

.footer-inner {
    position: relative;
    z-index: 2;
}

.footer-institution {
    padding-bottom: 32px;
    border-bottom: 1px solid #e2e8f0;
}

.footer-institution-brand {
    display: flex;
    align-items: center;
    gap: 14px;
}

.footer-logo {
    width: 52px;
    height: 52px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 15px;
    color: #fff;
    background: linear-gradient(135deg, #2563eb, #4f7ff0);
    box-shadow: 0 12px 28px rgba(37,99,235,.20);
    font-size: 21px;
    font-weight: 700;
}

.footer-institution-name {
    color: #172033;
    font-size: 16px;
    line-height: 1.35;
    font-weight: 700;
}

.footer-institution-region {
    margin-top: 3px;
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
}

.footer-institution-description {
    max-width: 760px;
    margin-top: 15px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.8;
}

.footer-official-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 14px;
    padding: 7px 11px;
    border: 1px solid #dbeafe;
    border-radius: 999px;
    color: #2563eb;
    background: #eff6ff;
    font-size: 12px;
    font-weight: 700;
}

.footer-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 0 4px rgba(34,197,94,.10);
}

.footer-information-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 13px;
    padding: 28px 0;
}

.footer-information-card {
    min-width: 0;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 15px;
    border: 1px solid #e2e8f0;
    border-radius: 17px;
    background: rgba(255,255,255,.92);
    box-shadow: 0 8px 25px rgba(15,23,42,.035);
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
}

a.footer-information-card {
    text-decoration: none;
}

.footer-information-card:hover {
    transform: translateY(-2px);
    border-color: #bfdbfe;
    box-shadow: 0 16px 36px rgba(37,99,235,.09);
}

.footer-information-icon {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 11px;
    color: #2563eb;
    background: #eff6ff;
}

.footer-information-icon.phone {
    color: #059669;
    background: #ecfdf5;
}

.footer-information-icon.email {
    color: #0F3D7A;
    background: #EFF6FF;
}

.footer-information-icon.website {
    color: #d97706;
    background: #fffbeb;
}

.footer-information-label {
    color: #64748B;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .07em;
}

.footer-information-value {
    margin-top: 4px;
    color: #1e293b;
    font-size: 12px;
    line-height: 1.5;
    font-weight: 700;
    word-break: break-word;
}

.footer-information-sub {
    margin-top: 2px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.5;
}

.footer-information-link .footer-information-value {
    transition: color .2s ease;
}

.footer-information-link:hover .footer-information-value {
    color: #2563eb;
}

.footer-arrow {
    margin-left: auto;
    flex-shrink: 0;
    color: #64748B;
    transition: transform .2s ease, color .2s ease;
}

.footer-information-link:hover .footer-arrow {
    color: #2563eb;
    transform: translateX(3px);
}

.footer-operational {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 15px 17px;
    border: 1px solid #dbeafe;
    border-radius: 17px;
    background: linear-gradient(135deg, #eff6ff, #f8fbff);
}

.footer-operational-icon {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 11px;
    color: #fff;
    background: #2563eb;
    box-shadow: 0 7px 18px rgba(37,99,235,.18);
}

.footer-operational-title {
    color: #172033;
    font-size: 12px;
    font-weight: 700;
}

.footer-operational-text {
    margin-top: 3px;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
}

.footer-operational-text span {
    margin: 0 4px;
    color: #93c5fd;
}

.footer-operational-note {
    margin-top: 2px;
    color: #64748B;
    font-size: 12px;
}

.footer-main {
    display: grid;
    grid-template-columns: 1.5fr .7fr .7fr;
    gap: 55px;
    padding: 35px 0 30px;
}

.footer-brand {
    color: #172033;
    font-size: 14px;
    font-weight: 700;
}

.footer-description {
    max-width: 350px;
    margin-top: 8px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.7;
}

.footer-heading {
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .09em;
}

.footer-links {
    display: grid;
    gap: 8px;
    margin-top: 12px;
}

.footer-links a {
    width: fit-content;
    color: #64748b;
    font-size: 12px;
    transition: color .2s ease, transform .2s ease;
}

.footer-links a:hover {
    color: #2563eb;
    transform: translateX(3px);
}

.footer-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding-top: 17px;
    border-top: 1px solid #e2e8f0;
    color: #64748B;
    font-size: 12px;
}

.footer-bottom-right {
    display: flex;
    align-items: center;
    gap: 8px;
}

.footer-separator {
    color: #cbd5e1;
}

@media (max-width: 1000px) {
    .footer-information-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 760px) {
    .footer-information-grid,
    .footer-main {
        grid-template-columns: 1fr;
    }

    .footer-main {
        gap: 27px;
    }

    .footer-bottom {
        align-items: flex-start;
        flex-direction: column;
        gap: 8px;
    }
}

@media (max-width: 480px) {
    .footer-institution-name {
        font-size: 14px;
    }

    .footer-operational {
        align-items: flex-start;
    }
}

    </style>
</head>

<body>

<div class="landing">

    {{-- =====================================================
         NAVBAR
    ====================================================== --}}
    <header class="navbar" id="navbar">

        <div class="container navbar-inner">

            <a
                href="#beranda"
                class="brand"
            >
                <span class="brand-mark">M</span>

                <span>
                    <span class="brand-text">
                        Magang Diskominfo
                    </span>

                    <span class="brand-subtitle">
                        Kabupaten Grobogan
                    </span>
                </span>
            </a>


            <nav class="nav-links">

                <a
                    href="#beranda"
                    class="nav-link active"
                >
                    Beranda
                </a>

                <a
                    href="#tentang"
                    class="nav-link"
                >
                    Tentang
                </a>

                <a
                    href="#divisi"
                    class="nav-link"
                >
                    Divisi
                </a>

                <a
                    href="#alur"
                    class="nav-link"
                >
                    Alur
                </a>

                <a
                    href="#alumni"
                    class="nav-link"
                >
                    Alumni
                </a>

                <a
                    href="#faq"
                    class="nav-link"
                >
                    FAQ
                </a>

                <a
                    href="#kontak"
                    class="nav-link"
                >
                    Kontak
                </a>

            </nav>


            <div class="nav-actions">

                <a
                    href="{{ url('/login') }}"
                    class="nav-login"
                >
                    Masuk
                </a>

                <a
                    href="{{ url('/register') }}"
                    class="nav-register"
                >
                    Daftar
                </a>

            </div>


            <button
                type="button"
                class="mobile-toggle"
                onclick="toggleMobileNav()"
                aria-label="Buka menu"
            >
                <svg
                    width="25"
                    height="25"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                >
                    <path d="M4 6h16"/>
                    <path d="M4 12h16"/>
                    <path d="M4 18h16"/>
                </svg>
            </button>

        </div>

    </header>


    {{-- =====================================================
         HERO
    ====================================================== --}}
    <main>

        <section
            class="hero"
            id="beranda"
        >

            <div class="container hero-grid">

                <div class="hero-content lp-reveal">

                    <div class="hero-badge">

                        <span class="hero-badge-dot"></span>

                        Portal Magang Resmi
                    </div>


                    <h1 class="hero-title">

                        Bangun Pengalaman,
                        <span>
                            Kembangkan Potensi.
                        </span>

                    </h1>


                    <p class="hero-description">
                        Temukan kesempatan untuk belajar dan
                        berkontribusi melalui program magang
                        di Diskominfo Kabupaten Grobogan.
                        Kamu akan ditempatkan di divisi
                        yang sesuai dengan jurusanmu.
                    </p>


                    <div class="hero-actions">

                        <a
                            href="{{ url('/register') }}"
                            class="button-primary"
                        >
                            Daftar Magang Sekarang

                            <svg
                                width="15"
                                height="15"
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
                            href="#divisi"
                            class="button-secondary"
                        >
                            Lihat Divisi
                        </a>

                    </div>

                </div>


                <div class="hero-visual">

                    <div class="hero-image-frame">

                        @if($heroDivision?->image)

                            <img
                                src="{{ asset('storage/' . $heroDivision->image) }}"
                                alt="{{ $heroDivision->name }}"
                            >

                        @else

                            <div class="hero-empty hero-empty-art">
                                @include('partials.ilustrasi-magang')
                            </div>

                        @endif

                    </div>




                </div>

            </div>

        </section>


        {{-- =====================================================
             STATISTICS
        ====================================================== --}}
        <section class="stats">

            <div class="container stats-grid">

                <div class="stat-card">

                    <div class="stat-icon">
                        <svg
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        >
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalPendaftar) }}
                    </div>

                    <div class="stat-label">
                        Total Pendaftar
                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-icon">
                        <svg
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        >
                            <path d="M3 21h18"/>
                            <path d="M5 21V8l7-5 7 5v13"/>
                            <path d="M9 21v-5h6v5"/>
                        </svg>
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalAlumni) }}
                    </div>
                    
                    <div class="stat-label">
                        Total Alumni
                    </div>

                </div>




                <div class="stat-card">

                    <div class="stat-icon">
                        <svg
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="m5 12 4 4L19 6"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalDiterima) }}
                    </div>

                    <div class="stat-label">
                        Pendaftaran Diterima
                    </div>

                </div>

            </div>

        </section>


        {{-- =====================================================
             PITA BERJALAN: DIVISI & KEUNGGULAN
        ====================================================== --}}
        @php
            $pita = collect($divisions)->map(fn ($d) => ['ikon' => 'divisi', 'teks' => $d->name])
                ->merge([
                    ['ikon' => 'cek', 'teks' => 'Penempatan sesuai jurusan'],
                    ['ikon' => 'surat', 'teks' => 'Surat balasan resmi'],
                    ['ikon' => 'sertifikat', 'teks' => 'Sertifikat magang'],
                    ['ikon' => 'notif', 'teks' => 'Notifikasi email & WhatsApp'],
                ])
                ->values();
        @endphp

        <section class="lp-marquee" aria-label="Divisi dan keunggulan program">
            <div class="lp-marquee-track">
                @foreach([0, 1] as $salinan)
                    <ul class="lp-marquee-group" @if($salinan) aria-hidden="true" @endif>
                        @foreach($pita as $item)
                            <li class="lp-marquee-item">
                                <span class="lp-marquee-icon">
                                    @if($item['ikon'] === 'divisi')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/></svg>
                                    @elseif($item['ikon'] === 'cek')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
                                    @elseif($item['ikon'] === 'surat')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                                    @elseif($item['ikon'] === 'sertifikat')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="6"/><path d="M8.5 13.5 7 22l5-3 5 3-1.5-8.5"/></svg>
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
                                    @endif
                                </span>
                                {{ $item['teks'] }}
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </section>


        {{-- =====================================================
             TENTANG
        ====================================================== --}}
        <section
            class="section"
            id="tentang"
        >

            <div class="container about-grid">

                <div class="about-visual">

                    <div class="about-visual-inner">

                        <div class="about-number">
                            {{ number_format($divisiAktif) }}
                        </div>

                        <div class="about-number-label">
                            divisi aktif tempat peserta
                            ditempatkan sesuai jurusan.
                        </div>

                    </div>

                </div>


                <div class="about-content">

                    <div class="section-eyebrow">
                        Tentang Program
                    </div>

                    <h2 class="about-title">
                        Belajar langsung melalui
                        pengalaman nyata.
                    </h2>

                    <p class="about-text">
                        Program Magang Diskominfo Kabupaten
                        Grobogan memberikan kesempatan bagi
                        peserta untuk mengenal lingkungan kerja,
                        mengembangkan keterampilan, serta
                        berkontribusi dalam pekerjaan yang sesuai
                        dengan bidang dan divisi yang tersedia.
                    </p>


                    <div class="about-points">

                        <div class="about-point">

                            <div class="point-icon">
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                >
                                    <path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3Z"/>
                                    <path d="m9 12 2 2 4-4"/>
                                </svg>
                            </div>

                            <div>

                                <div class="point-title">
                                    Lingkungan Profesional
                                </div>

                                <div class="point-text">
                                    Mengenal proses kerja dan
                                    tanggung jawab dalam lingkungan
                                    instansi pemerintahan.
                                </div>

                            </div>

                        </div>


                        <div class="about-point">

                            <div class="point-icon">
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                >
                                    <path d="M4 19V5"/>
                                    <path d="M4 19h16"/>
                                    <path d="m7 15 4-4 3 2 5-6"/>
                                </svg>
                            </div>

                            <div>

                                <div class="point-title">
                                    Pengembangan Kompetensi
                                </div>

                                <div class="point-text">
                                    Menerapkan pengetahuan dan
                                    keterampilan sesuai bidang
                                    divisi yang dipilih.
                                </div>

                            </div>

                        </div>


                        <div class="about-point">

                            <div class="point-icon">
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                >
                                    <circle cx="12" cy="8" r="3"/>
                                    <path d="M5 20a7 7 0 0 1 14 0"/>
                                </svg>
                            </div>

                            <div>

                                <div class="point-title">
                                    Penempatan Sesuai Jurusan
                                </div>

                                <div class="point-text">
                                    Peserta ditempatkan di divisi yang
                                    sesuai jurusannya, dan detail setiap
                                    divisi bisa dilihat sebelum mendaftar.
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        {{-- =====================================================
             DIVISI
        ====================================================== --}}
        <section
            class="section section-soft"
            id="divisi"
        >

            <div class="container">

                <div class="section-heading">

                    <div class="section-eyebrow">
                        Pilihan Divisi
                    </div>

                    <h2 class="section-title">
                        Temukan Divisi yang Sesuai
                    </h2>

                    <p class="section-description">
                        Kenali divisi beserta status kuotanya.
                        Peserta tidak memilih divisi: penempatan
                        ditentukan sesuai jurusan.
                    </p>

                </div>


                <div class="division-grid">

                    @forelse($divisions as $division)

                        <article class="division-card lp-reveal">

                            @if($division->image)

                                <img
                                    src="{{ asset('storage/' . $division->image) }}"
                                    alt="{{ $division->name }}"
                                    class="division-image"
                                    loading="lazy"
                                >

                            @else

                                <div class="division-image-empty">

                                    <svg
                                        width="42"
                                        height="42"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M3 21h18"/>
                                        <path d="M5 21V8l7-5 7 5v13"/>
                                        <path d="M9 21v-5h6v5"/>
                                    </svg>

                                </div>

                            @endif


                            <div class="division-card-body">

                                @if($division->category)

                                    <div class="division-category">
                                        {{ $division->category }}
                                    </div>

                                @endif


                                <h3 class="division-name">
                                    {{ $division->name }}
                                </h3>


                                <p class="division-description">
                                    {{
                                        $division->hero_description
                                        ?: $division->program_description
                                        ?: 'Informasi program magang tersedia pada divisi ini.'
                                    }}
                                </p>


                                @if($division->daftarJurusan())
                                    <p class="division-jurusan-info">
                                        Jurusan: {{ implode(', ', $division->daftarJurusan()) }}
                                    </p>
                                @endif


                                <div class="division-footer division-footer-row">

                                    <span class="division-status {{ $division->isKuotaPenuh() ? 'kuota-penuh' : '' }}">

                                        <span class="division-status-dot"></span>

                                        {{ $division->kuotaLabel() }}

                                    </span>

                                    <a
                                        href="{{ route('divisi.publik', $division) }}"
                                        class="division-detail-link"
                                    >
                                        Lihat Detail Divisi
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12h14"/>
                                            <path d="m13 6 6 6-6 6"/>
                                        </svg>
                                    </a>

                                </div>

                            </div>

                        </article>

                    @empty

                        <div class="division-empty">

                            Belum terdapat divisi aktif yang
                            tersedia untuk ditampilkan.

                        </div>

                    @endforelse

                </div>

            </div>

        </section>


        {{-- =====================================================
             ALUR
        ====================================================== --}}
        <section
            class="section process"
            id="alur"
        >

            <div class="container">

                <div class="section-heading process-heading-wrap">

                    <div class="section-eyebrow">
                        Proses Pendaftaran
                    </div>

                    <h2 class="section-title">
                        Mulai Perjalanan Magangmu
                    </h2>

                    <p class="section-description">
                        Kamu tidak perlu memilih divisi. Ikuti empat
                        tahap berikut, penempatan ditentukan sesuai
                        jurusanmu.
                    </p>

                </div>

                <div class="process-grid">

                    <div class="process-line"></div>

                    <div class="process-item">

                        <div class="process-card">

                            <div class="process-number">
                                1
                            </div>

                            <div class="process-kicker">
                                <span>01</span>
                                Mulai
                            </div>

                            <h3 class="process-title">
                                Daftar Akun
                            </h3>

                            <p class="process-text">
                                Buat akun dengan email dan nomor WhatsApp
                                aktif, lalu verifikasi email.
                            </p>

                        </div>

                        <div class="process-arrow" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M5 12h14"/>
                                <path d="m13 6 6 6-6 6"/>
                            </svg>
                        </div>

                    </div>


                    <div class="process-item">

                        <div class="process-card">

                            <div class="process-number">
                                2
                            </div>

                            <div class="process-kicker">
                                <span>02</span>
                                Kirim
                            </div>

                            <h3 class="process-title">
                                Kirim Pendaftaran
                            </h3>

                            <p class="process-text">
                                Lengkapi profil termasuk jurusan, lalu
                                unggah surat pengantar dalam format PDF.
                            </p>

                        </div>

                        <div class="process-arrow" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M5 12h14"/>
                                <path d="m13 6 6 6-6 6"/>
                            </svg>
                        </div>

                    </div>


                    <div class="process-item">

                        <div class="process-card">

                            <div class="process-number">
                                3
                            </div>

                            <div class="process-kicker">
                                <span>03</span>
                                Penempatan
                            </div>

                            <h3 class="process-title">
                                Penempatan Divisi
                            </h3>

                            <p class="process-text">
                                Kamu ditempatkan otomatis sesuai jurusan.
                                Jika kuota penuh, Sekretariat yang menentukan.
                            </p>

                        </div>

                        <div class="process-arrow" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M5 12h14"/>
                                <path d="m13 6 6 6-6 6"/>
                            </svg>
                        </div>

                    </div>


                    <div class="process-item">

                        <div class="process-card">

                            <div class="process-number">
                                4
                            </div>

                            <div class="process-kicker">
                                <span>04</span>
                                Selesai
                            </div>

                            <h3 class="process-title">
                                Verifikasi &amp; Konfirmasi
                            </h3>

                            <p class="process-text">
                                Admin memeriksa pendaftaran. Hasil dan surat
                                balasan dikirim lewat email dan WhatsApp.
                            </p>

                        </div>

                    </div>

                </div>


                <div class="process-summary">

                    <span class="process-summary-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 8v4l2.5 2.5"/>
                        </svg>
                    </span>

                    <span>
                        Pastikan data dan dokumen yang kamu masukkan
                        sudah benar sebelum mengirimkan pendaftaran.
                    </span>

                </div>

            </div>

        </section>


        {{-- =====================================================
             BENEFIT
        ====================================================== --}}
        <section class="section section-soft">

            <div class="container">

                <div class="section-heading">

                    <div class="section-eyebrow">
                        Pengalaman Magang
                    </div>

                    <h2 class="section-title">
                        Apa yang Bisa Kamu Dapatkan?
                    </h2>

                    <p class="section-description">
                        Pengalaman magang dirancang untuk membantu
                        peserta memahami dunia kerja dan mengembangkan
                        kemampuan sesuai bidangnya.
                    </p>

                </div>


                <div class="benefit-grid">

                    <div class="benefit-card lp-reveal">

                        <div class="benefit-icon">
                            <svg
                                width="21"
                                height="21"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            >
                                <path d="M4 19V5"/>
                                <path d="M4 19h16"/>
                                <path d="m7 15 4-4 3 2 5-6"/>
                            </svg>
                        </div>

                        <h3 class="benefit-title">
                            Pengalaman Praktis
                        </h3>

                        <p class="benefit-text">
                            Mengaplikasikan pengetahuan yang
                            diperoleh selama pendidikan ke dalam
                            aktivitas kerja yang relevan.
                        </p>

                    </div>


                    <div class="benefit-card">

                        <div class="benefit-icon">
                            <svg
                                width="21"
                                height="21"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            >
                                <circle cx="12" cy="8" r="3"/>
                                <path d="M5 20a7 7 0 0 1 14 0"/>
                            </svg>
                        </div>

                        <h3 class="benefit-title">
                            Pengembangan Diri
                        </h3>

                        <p class="benefit-text">
                            Melatih komunikasi, tanggung jawab,
                            kolaborasi, dan kemampuan menyelesaikan
                            pekerjaan.
                        </p>

                    </div>


                    <div class="benefit-card">

                        <div class="benefit-icon">
                            <svg
                                width="21"
                                height="21"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            >
                                <path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3Z"/>
                                <path d="M9 12l2 2 4-4"/>
                            </svg>
                        </div>

                        <h3 class="benefit-title">
                            Lingkungan Profesional
                        </h3>

                        <p class="benefit-text">
                            Mengenal proses kerja dan tata kelola
                            dalam lingkungan pemerintahan secara
                            langsung.
                        </p>

                    </div>

                </div>

            </div>

        </section>



        {{-- =====================================================
             INFORMASI ALUMNI
             Layout disamakan dengan section BENEFIT agar konsisten.
        ====================================================== --}}
        <section class="section section-soft alumni-section" id="alumni">
    
        {{-- =====================================================
             INFORMASI ALUMNI
             Sumber data: Admin → Informasi Alumni → tabel alumnis
        ====================================================== --}}
        @php
            $landingAlumnis = isset($alumnis)
                ? collect($alumnis)
                : collect();
    
            // Tahun alumni dari LandingController atau accessor Model Alumni.
            $landingAlumniYears = isset($yearsAlumni)
                ? collect($yearsAlumni)
                : $landingAlumnis
                    ->map(fn ($alumni) => $alumni->graduation_year ?? null)
                    ->filter()
                    ->unique()
                    ->sortDesc()
                    ->values();
    
            // Divisi memakai display_division agar perubahan admin tampil di landing.
            $landingAlumniDivisions = isset($alumniDivisions)
                ? collect($alumniDivisions)
                : $landingAlumnis
                    ->map(fn ($alumni) => $alumni->display_division ?? null)
                    ->filter()
                    ->unique()
                    ->sort()
                    ->values();
        @endphp
    
        <div class="container">
    
            <div class="section-heading alumni-heading lp-reveal">
    
                <div class="section-eyebrow">
                    Jejak Alumni
                </div>
    
                <h2 class="section-title">
                    Informasi Alumni
                </h2>
    
                <p class="section-description">
                    Kenali perjalanan peserta yang telah menyelesaikan
                    program magang di Diskominfo Kabupaten Grobogan.
                </p>
    
                @if($landingAlumnis->isNotEmpty())
                    <div class="alumni-count-pill">
                        <span class="alumni-count-dot"></span>
    
                        <span id="alumniCountPill">
                            {{ $landingAlumnis->count() }}
                        </span>
    
                        Alumni Ditampilkan
                    </div>
                @endif
    
            </div>
    
    
            @if($landingAlumnis->isNotEmpty())
    
                <div class="alumni-search-panel lp-reveal">
    
                    <div class="alumni-search-row">
    
                        <div class="alumni-search-field">
    
                            <svg
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                aria-hidden="true"
                            >
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-3.5-3.5"/>
                            </svg>
    
                            <input
                                type="search"
                                id="alumniSearch"
                                class="alumni-search-input"
                                placeholder="Cari nama, divisi, asal instansi, atau aktivitas..."
                                autocomplete="off"
                            >
    
                            <button
                                type="button"
                                class="alumni-search-clear"
                                id="alumniSearchClear"
                                aria-label="Hapus pencarian"
                                hidden
                            >
                                ×
                            </button>
    
                        </div>
    
    
                        <div class="alumni-select-wrap">
    
                            <select
                                id="alumniYearSelect"
                                class="alumni-select"
                                aria-label="Filter berdasarkan tahun"
                            >
                                <option value="all">
                                    Semua Tahun
                                </option>
    
                                @foreach($landingAlumniYears as $year)
                                    <option value="{{ $year }}">
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
    
                            <svg
                                width="16"
                                height="16"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                aria-hidden="true"
                            >
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
    
                        </div>
    
    
                        <div class="alumni-select-wrap">
    
                            <select
                                id="alumniDivisionSelect"
                                class="alumni-select"
                                aria-label="Filter berdasarkan divisi"
                            >
                                <option value="all">
                                    Semua Divisi
                                </option>
    
                                @foreach($landingAlumniDivisions as $division)
                                    <option value="{{ \Illuminate\Support\Str::lower($division) }}">
                                        {{ $division }}
                                    </option>
                                @endforeach
                            </select>
    
                            <svg
                                width="16"
                                height="16"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                aria-hidden="true"
                            >
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
    
                        </div>
    
                    </div>
    
                </div>
    
    
                <div class="alumni-filter-summary lp-reveal">
    
                    <div class="alumni-result-count">
                        Menampilkan
                        <strong id="alumniResultCount">
                            {{ $landingAlumnis->count() }}
                        </strong>
                        dari
                        <strong id="alumniTotalCount">
                            {{ $landingAlumnis->count() }}
                        </strong>
                        alumni
                    </div>
    
                    <button
                        type="button"
                        class="alumni-reset-filter"
                        id="alumniResetFilter"
                        hidden
                    >
                        Reset Filter
                    </button>
    
                </div>
    
    
                <div
                    class="alumni-filter-wrap lp-reveal"
                    role="group"
                    aria-label="Filter alumni"
                ></div>
    
            @endif
    
    
            @if($landingAlumnis->isNotEmpty())
    
                <div class="alumni-grid">
    
                    @foreach($landingAlumnis as $alumni)

                    @php
                        /*
                         * PRIORITAS NAMA:
                         * 1. Kolom $alumni->nama (terisi jika manual/pendaftaran_id null)
                         * 2. Accessor $alumni->display_name
                         */
                        $alumniName = !empty($alumni->nama) 
                            ? $alumni->nama 
                            : ($alumni->display_name ?: '-');
                
                        // Jenis Peserta Fallback
                        $alumniParticipantType = $alumni->pendaftaran_id 
                            ? ($alumni->display_jenis_peserta ?: 'Peserta Magang')
                            : 'Peserta Magang';
                
                        // Asal Instansi Fallback
                        $alumniInstitution = $alumni->pendaftaran_id 
                            ? ($alumni->display_institution ?: '-')
                            : '-';
                
                        $alumniInstitutionLabel = $alumni->display_institution_label 
                            ?: 'Asal Perguruan Tinggi / Institusi';
                
                        // Divisi
                        $alumniDivision = $alumni->display_division
                            ?: 'Divisi Tidak Diketahui';
                
                        // Aktivitas & Testimoni
                        $alumniInternshipActivity = $alumni->display_internship_activity
                            ?: ($alumni->internship_activity ?: '');
                
                        $alumniCurrentActivity = $alumni->display_current_activity
                            ?: ($alumni->current_activity ?: '');
                
                        $alumniTestimonial = $alumni->testimonial ?: '';
                
                        /*
                         * PRIORITAS TAHUN ALUMNI:
                         * Ambil dari graduation_year atau tahun created_at alumni
                         */
                        $alumniYear = $alumni->graduation_year 
                            ?: ($alumni->created_at ? $alumni->created_at->format('Y') : '-');
                
                        // Foto Profile
                        $alumniPhoto = $alumni->photo_url;
                    @endphp
                
                    <article
                        class="alumni-public-card lp-reveal"
                        data-alumni-year="{{ $alumniYear }}"
                        data-alumni-division="{{ \Illuminate\Support\Str::lower($alumniDivision) }}"
                        data-alumni-search="{{ \Illuminate\Support\Str::lower(trim(
                            $alumniName . ' ' .
                            $alumniDivision . ' ' .
                            $alumniInstitution . ' ' .
                            $alumniParticipantType . ' ' .
                            $alumniInternshipActivity . ' ' .
                            $alumniCurrentActivity
                        )) }}"
                    >
                   
                            <div class="alumni-card-header">
    
                                <div class="alumni-profile">
    
                                    @if($alumniPhoto)
    
                                        <img
                                            src="{{ $alumniPhoto }}"
                                            alt="Foto {{ $alumniName }}"
                                            class="alumni-avatar"
                                            loading="lazy"
                                        >
    
                                    @else
    
                                        <div
                                            class="alumni-avatar alumni-avatar-placeholder"
                                            aria-label="Inisial {{ $alumniName }}"
                                        >
                                            {{ \Illuminate\Support\Str::upper(
                                                \Illuminate\Support\Str::substr(
                                                    $alumniName,
                                                    0,
                                                    1
                                                )
                                            ) }}
                                        </div>
    
                                    @endif
    
    
                                    <div class="alumni-profile-info">
    
                                        <h3>
                                            {{ $alumniName }}
                                        </h3>
    
                                        <span>
                                            {{ $alumniParticipantType }}
                                            • Alumni {{ $alumniYear }}
                                        </span>
    
                                    </div>
    
                                </div>
    
    
                                <div class="alumni-year-badge">
                                    {{ $alumniYear }}
                                </div>
    
                            </div>
    
    
                            {{-- DIVISI DARI INFORMASI ALUMNI --}}
                            <div class="alumni-public-division">
    
                                <svg
                                    width="17"
                                    height="17"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.9"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="M3 21h18"/>
                                    <path d="M5 21V8l7-5 7 5v13"/>
                                    <path d="M9 21v-5h6v5"/>
                                </svg>
    
                                <span>
                                    {{ $alumniDivision }}
                                </span>
    
                            </div>
    
    
                            <div class="alumni-info-list">
    
                                {{-- SAAT MAGANG MENGERJAKAN APA --}}
                                @if($alumniInternshipActivity)
    
                                    <div class="alumni-info-row">
    
                                        <span class="alumni-info-icon activity">
    
                                            <svg
                                                width="16"
                                                height="16"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <path d="M4 20V10"/>
                                                <path d="M10 20V4"/>
                                                <path d="M16 20v-7"/>
                                                <path d="M3 20h18"/>
                                            </svg>
    
                                        </span>
    
                                        <div>
    
                                            <small>
                                                Saat Magang Mengerjakan Apa
                                            </small>
    
                                            <strong>
                                                {{ $alumniInternshipActivity }}
                                            </strong>
    
                                        </div>
    
                                    </div>
    
                                @endif
    
    
                                {{-- AKTIVITAS SAAT INI --}}
                                @if($alumniCurrentActivity)
    
                                    <div class="alumni-info-row">
    
                                        <span class="alumni-info-icon activity">
    
                                            <svg
                                                width="16"
                                                height="16"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <rect x="3" y="7" width="18" height="13" rx="2"/>
                                                <path d="M8 7V5a4 4 0 0 1 8 0v2"/>
                                                <path d="M3 13h18"/>
                                            </svg>
    
                                        </span>
    
                                        <div>
    
                                            <small>
                                                Aktivitas Saat Ini
                                            </small>
    
                                            <strong>
                                                {{ $alumniCurrentActivity }}
                                            </strong>
    
                                        </div>
    
                                    </div>
    
                                @endif
    
    
                                {{-- ASAL INSTITUSI / PERGURUAN TINGGI --}}
                                <div class="alumni-info-row">
    
                                    <span class="alumni-info-icon campus">
    
                                        <svg
                                            width="16"
                                            height="16"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <path d="m3 10 9-5 9 5-9 5-9-5Z"/>
                                            <path d="M7 12v5c2.7 2 7.3 2 10 0v-5"/>
                                        </svg>
    
                                    </span>
    
                                    <div>
    
                                        <small>
                                            {{ $alumniInstitutionLabel }}
                                        </small>
    
                                        <strong>
                                            {{ $alumniInstitution }}
                                        </strong>
    
                                    </div>
    
                                </div>
    
                            </div>
    
    
                            {{-- TESTIMONI --}}
                            @if($alumniTestimonial)
    
                                <div class="alumni-quote">
    
                                    <span class="alumni-quote-mark">
                                        “
                                    </span>
    
                                    <p>
                                        {{ $alumniTestimonial }}
                                    </p>
    
                                </div>
    
                            @endif
    
                        </article>
    
                    @endforeach
    
                </div>
    
    
                <div
                    class="alumni-empty-filter"
                    id="alumniEmptyFilter"
                    hidden
                >
    
                    <div class="alumni-empty-filter-icon">
    
                        <svg
                            width="30"
                            height="30"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-3.5-3.5"/>
                        </svg>
    
                    </div>
    
                    <h3>
                        Alumni tidak ditemukan
                    </h3>
    
                    <p>
                        Coba ubah kata kunci pencarian atau filter yang digunakan.
                    </p>
    
                </div>
    
            @else
    
                <div class="alumni-public-empty lp-reveal">
    
                    <div class="alumni-public-empty-icon">
    
                        <svg
                            width="34"
                            height="34"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>
    
                    </div>
    
                    <h3>
                        Belum Ada Data Alumni
                    </h3>
    
                    <p>
                        Informasi alumni magang akan ditampilkan di sini setelah diperbarui oleh administrator.
                    </p>
    
                </div>
    
            @endif
    
        </div>
    
    </section>

        <style>

            /* =====================================================
               INFORMASI ALUMNI
               Layout konsisten dengan section BENEFIT
            ====================================================== */

            .alumni-section {
                position: relative;
                overflow: hidden;
            }

            .alumni-heading {
                margin-bottom: 28px;
            }

            .alumni-count-pill {
                width: fit-content;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 9px;
                margin: 18px auto 0;
                padding: 9px 14px;
                border: 1px solid #dbeafe;
                border-radius: 999px;
                color: #1e40af;
                background: rgba(255,255,255,.85);
                box-shadow: 0 8px 22px rgba(37,99,235,.06);
                font-size: 12px;
                font-weight: 700;
            }

            .alumni-count-dot {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: #22c55e;
                box-shadow: 0 0 0 4px rgba(34,197,94,.10);
            }

            .alumni-search-panel {
                width: min(960px, 100%);
                margin: 0 auto;
                padding: 12px;
                border: 1px solid #e2e8f0;
                border-radius: 20px;
                background: rgba(255,255,255,.9);
                box-shadow: 0 10px 30px rgba(15,23,42,.04);
            }

            .alumni-search-row {
                display: grid;
                grid-template-columns: minmax(0, 1.7fr) minmax(150px, .7fr) minmax(190px, .9fr);
                gap: 10px;
            }

            .alumni-search-field,
            .alumni-select-wrap {
                position: relative;
            }

            .alumni-search-field > svg,
            .alumni-select-wrap > svg {
                position: absolute;
                top: 50%;
                pointer-events: none;
                transform: translateY(-50%);
                color: #64748B;
            }

            .alumni-search-field > svg {
                left: 15px;
            }

            .alumni-select-wrap > svg {
                right: 14px;
            }

            .alumni-search-input,
            .alumni-select {
                width: 100%;
                height: 48px;
                border: 1px solid #dbe4f0;
                border-radius: 13px;
                outline: none;
                color: #334155;
                background: #fff;
                font: inherit;
                font-size: 11px;
                font-weight: 700;
                transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
            }

            .alumni-search-input {
                padding: 0 42px;
            }

            .alumni-select {
                appearance: none;
                padding: 0 38px 0 15px;
                cursor: pointer;
            }

            .alumni-search-input:focus,
            .alumni-select:focus {
                border-color: #93c5fd;
                box-shadow: 0 0 0 4px rgba(37,99,235,.08);
                background: #fbfdff;
            }

            .alumni-search-clear {
                position: absolute;
                top: 50%;
                right: 11px;
                width: 26px;
                height: 26px;
                border: 0;
                border-radius: 50%;
                transform: translateY(-50%);
                color: #64748b;
                background: #eff6ff;
                cursor: pointer;
                font-size: 18px;
                line-height: 1;
            }

            .alumni-filter-summary {
                width: min(960px, 100%);
                min-height: 38px;
                margin: 14px auto 0;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 14px;
                color: #64748b;
                font-size: 11px;
                font-weight: 600;
            }

            .alumni-result-count strong {
                color: #2563eb;
                font-weight: 700;
            }

            .alumni-reset-filter {
                padding: 7px 11px;
                border: 1px solid #dbeafe;
                border-radius: 9px;
                color: #2563eb;
                background: #fff;
                cursor: pointer;
                font-size: 12px;
                font-weight: 700;
            }

            .alumni-filter-wrap {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 9px;
                margin: 12px 0 30px;
            }

            .alumni-filter {
                min-height: 42px;
                padding: 0 17px;
                border: 1px solid #dbe4f0;
                border-radius: 999px;
                color: #64748b;
                background: rgba(255,255,255,.85);
                cursor: pointer;
                font-size: 12px;
                font-weight: 700;
                transition: transform .2s ease, color .2s ease, border-color .2s ease, background .2s ease, box-shadow .2s ease;
            }

            .alumni-filter:hover {
                transform: translateY(-2px);
                color: #2563eb;
                border-color: #bfdbfe;
            }

            .alumni-filter.active {
                color: #fff;
                border-color: #2563eb;
                background: var(--ds-gradient);
                box-shadow: 0 10px 22px rgba(37,99,235,.18);
            }

            .alumni-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 17px;
            }

            .alumni-public-card.is-filtered-out {
                display: none !important;
            }

            .alumni-public-card {
                min-width: 0;
                padding: 23px;
                border: 1px solid var(--lp-line, #e5edf8);
                border-radius: 22px;
                background: linear-gradient(145deg,#fff,#fbfdff);
                box-shadow: 0 10px 28px rgba(15,23,42,.04);
                transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
            }

            .alumni-public-card:hover {
                transform: translateY(-2px);
                border-color: #c7dcff;
                box-shadow: 0 20px 24px rgba(37,99,235,.09);
            }

            .alumni-card-header {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 14px;
            }

            .alumni-profile {
                min-width: 0;
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .alumni-avatar {
                width: 54px;
                height: 54px;
                flex: 0 0 54px;
                display: block;
                border-radius: 16px;
                object-fit: cover;
                border: 1px solid #dbeafe;
                background: #eff6ff;
            }

            .alumni-avatar-placeholder {
                display: grid;
                place-items: center;
                color: #2563eb;
                background: linear-gradient(145deg,#eff6ff,#dbeafe);
                font-size: 20px;
                font-weight: 700;
            }

            .alumni-profile-info {
                min-width: 0;
            }

            .alumni-profile-info h3 {
                overflow: hidden;
                color: #172033;
                font-size: 15px;
                line-height: 1.3;
                font-weight: 700;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .alumni-profile-info span {
                display: block;
                margin-top: 3px;
                color: #64748b;
                font-size: 12px;
                font-weight: 700;
            }

            .alumni-year-badge {
                flex: 0 0 auto;
                padding: 7px 9px;
                border: 1px solid #dbeafe;
                border-radius: 10px;
                color: #2563eb;
                background: #eff6ff;
                font-size: 12px;
                font-weight: 700;
            }

            .alumni-public-division {
                display: flex;
                align-items: center;
                gap: 9px;
                margin-top: 20px;
                padding: 11px 12px;
                border-radius: 12px;
                color: #28529d;
                background: #f4f8ff;
                font-size: 12px;
                font-weight: 700;
            }

            .alumni-public-division svg {
                flex: 0 0 auto;
                color: #2563eb;
            }

            .alumni-info-list {
                display: grid;
                gap: 11px;
                margin-top: 16px;
            }

            .alumni-info-row {
                display: flex;
                align-items: flex-start;
                gap: 10px;
            }

            .alumni-info-icon {
                width: 32px;
                height: 32px;
                flex: 0 0 32px;
                display: grid;
                place-items: center;
                border-radius: 10px;
                color: #2563eb;
                background: #eff6ff;
            }

            .alumni-info-icon.campus {
                color: #0F3D7A;
                background: #EFF6FF;
            }

            .alumni-info-row small {
                display: block;
                color: #64748B;
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .05em;
            }

            .alumni-info-row strong {
                display: block;
                margin-top: 2px;
                color: #475569;
                font-size: 12px;
                line-height: 1.55;
                font-weight: 700;
            }

            .alumni-quote {
                position: relative;
                margin-top: 18px;
                padding: 13px 14px 13px 38px;
                border-left: 3px solid #93c5fd;
                border-radius: 0 12px 12px 0;
                color: #64748b;
                background: #f8fbff;
            }

            .alumni-quote-mark {
                position: absolute;
                top: 4px;
                left: 13px;
                color: #93c5fd;
                font-size: 28px;
                line-height: 1;
                font-weight: 700;
            }

            .alumni-quote p {
                display: -webkit-box;
                overflow: hidden;
                font-size: 12px;
                line-height: 1.7;
                -webkit-box-orient: vertical;
                -webkit-line-clamp: 4;
            }

            .alumni-empty-filter,
            .alumni-public-empty {
                width: min(560px, 100%);
                margin: 0 auto;
                padding: 38px 24px;
                border: 1px dashed #cbd5e1;
                border-radius: 20px;
                text-align: center;
                color: #64748b;
                background: rgba(255,255,255,.78);
            }

            .alumni-empty-filter-icon,
            .alumni-public-empty-icon {
                width: 56px;
                height: 56px;
                margin: 0 auto 13px;
                display: grid;
                place-items: center;
                border-radius: 17px;
                color: #2563eb;
                background: #eff6ff;
            }

            .alumni-empty-filter h3,
            .alumni-public-empty h3 {
                color: #172033;
                font-size: 15px;
                font-weight: 700;
            }

            .alumni-empty-filter p,
            .alumni-public-empty p {
                margin-top: 6px;
                font-size: 11px;
                line-height: 1.7;
            }

            @media (max-width: 1000px) {

                .alumni-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .alumni-search-row {
                    grid-template-columns: 1fr 1fr;
                }

                .alumni-search-field {
                    grid-column: 1 / -1;
                }

            }

            @media (max-width: 680px) {

                .alumni-search-row,
                .alumni-grid {
                    grid-template-columns: 1fr;
                }

                .alumni-search-field {
                    grid-column: auto;
                }

                .alumni-filter-summary {
                    align-items: flex-start;
                    flex-direction: column;
                }

                .alumni-public-card {
                    padding: 20px;
                }

            }

        </style>



        {{-- =====================================================
             FAQ
        ====================================================== --}}
        <section
            class="section"
            id="faq"
        >

            <div class="container">

                <div class="section-heading">

                    <div class="section-eyebrow">
                        FAQ
                    </div>

                    <h2 class="section-title">
                        Pertanyaan yang Sering Diajukan
                    </h2>

                    <p class="section-description">
                        Informasi singkat mengenai proses pendaftaran
                        pada portal magang.
                    </p>

                </div>


                <div class="faq-list">

                    <div class="faq-item lp-reveal">

                        <button
                            type="button"
                            class="faq-question"
                            onclick="toggleFaq(this)"
                        >
                            Bagaimana cara mendaftar magang?

                            <span class="faq-icon">
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                >
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>
                        </button>

                        <div class="faq-answer">
                            Buat akun melalui tombol Daftar,
                            lengkapi data yang diperlukan, pilih
                            divisi aktif, kemudian kirim pendaftaran
                            untuk diproses melalui sistem.
                        </div>

                    </div>


                    <div class="faq-item">

                        <button
                            type="button"
                            class="faq-question"
                            onclick="toggleFaq(this)"
                        >
                            Bagaimana pendaftaran diproses?

                            <span class="faq-icon">
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                >
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>
                        </button>

                        <div class="faq-answer">
                            Setelah pendaftaran dikirim, data akan
                            masuk ke proses verifikasi admin.
                            Status pendaftaran dapat berubah sesuai
                            hasil pemeriksaan.
                        </div>

                    </div>


                    <div class="faq-item">

                        <button
                            type="button"
                            class="faq-question"
                            onclick="toggleFaq(this)"
                        >
                            Apakah semua divisi selalu tersedia?

                            <span class="faq-icon">
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                >
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>
                        </button>

                        <div class="faq-answer">
                            Tidak. Landing page hanya menampilkan
                            divisi yang sedang berstatus aktif
                            berdasarkan data yang dikelola admin.
                        </div>

                    </div>

                </div>

            </div>

        </section>


        {{-- =====================================================
             CTA
        ====================================================== --}}
        <section class="cta">

            <div class="container cta-inner">

                <h2 class="cta-title">
                    Siap Memulai Pengalaman Magangmu?
                </h2>

                <p class="cta-text">
                    Lihat divisi yang tersedia dan mulai proses
                    pendaftaran melalui Portal Magang Diskominfo.
                </p>

                <a
                    href="{{ url('/register') }}"
                    class="cta-button"
                >
                    Mulai Pendaftaran
                </a>

            </div>

        </section>

    </main>


    
<style>
/* =========================================================
   FOOTER IDENTITAS INSTANSI — PREMIUM
========================================================= */

.footer {
    padding: 72px 0 24px;
    background:
        radial-gradient(circle at 8% 0%, rgba(37,99,235,.08), transparent 30%),
        linear-gradient(180deg, #f8fbff 0%, #f8fafc 100%);
    border-top: 1px solid #e2e8f0;
}

.footer-institution {
    padding-bottom: 36px;
    border-bottom: 1px solid #e2e8f0;
}

.footer-institution-brand {
    display: flex;
    align-items: center;
    gap: 14px;
}

.footer-logo {
    width: 50px;
    height: 50px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 15px;
    color: #fff;
    background: linear-gradient(135deg, #2563eb, #4f7ff0);
    box-shadow: 0 12px 28px rgba(37,99,235,.20);
}

.footer-logo span {
    font-size: 21px;
    font-weight: 700;
}

.footer-institution-name {
    color: #172033;
    font-size: 16px;
    line-height: 1.35;
    font-weight: 700;
}

.footer-institution-region {
    margin-top: 3px;
    color: #2563eb;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .03em;
}

.footer-institution-description {
    max-width: 760px;
    margin-top: 16px;
    color: #64748b;
    font-size: 11px;
    line-height: 1.8;
}

.footer-official-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 15px;
    padding: 7px 11px;
    border: 1px solid #dbeafe;
    border-radius: 999px;
    color: #2563eb;
    background: #eff6ff;
    font-size: 12px;
    font-weight: 700;
}

.footer-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 0 4px rgba(34,197,94,.10);
}

.footer-information-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 13px;
    padding: 30px 0;
}

.footer-information-card {
    position: relative;
    min-width: 0;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    border: 1px solid #e2e8f0;
    border-radius: 17px;
    background: rgba(255,255,255,.92);
    box-shadow: 0 8px 25px rgba(15,23,42,.035);
    text-decoration: none;
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
}

.footer-information-card:hover {
    transform: translateY(-2px);
    border-color: #bfdbfe;
    box-shadow: 0 16px 36px rgba(37,99,235,.09);
}

.footer-information-icon {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 11px;
    color: #2563eb;
    background: #eff6ff;
    transition: transform .25s ease, background .25s ease, color .25s ease;
}

.footer-information-card:hover .footer-information-icon {
    transform: scale(1.06);
}

.footer-information-icon.phone {
    color: #059669;
    background: #ecfdf5;
}

.footer-information-icon.email {
    color: #0F3D7A;
    background: #EFF6FF;
}

.footer-information-icon.website {
    color: #d97706;
    background: #fffbeb;
}

.footer-information-label {
    color: #64748B;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .07em;
}

.footer-information-value {
    margin-top: 4px;
    color: #1e293b;
    font-size: 12px;
    line-height: 1.5;
    font-weight: 700;
}

.footer-information-sub {
    margin-top: 2px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.5;
}

.footer-information-link:hover .footer-information-value {
    color: #2563eb;
}

.footer-arrow {
    margin-left: auto;
    flex-shrink: 0;
    color: #64748B;
    transition: transform .2s ease, color .2s ease;
}

.footer-information-link:hover .footer-arrow {
    color: #2563eb;
    transform: translateX(3px);
}

.footer-operational {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 15px 17px;
    border: 1px solid #dbeafe;
    border-radius: 17px;
    background: linear-gradient(135deg, #eff6ff, #f8fbff);
}

.footer-operational-icon {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 11px;
    color: #fff;
    background: #2563eb;
    box-shadow: 0 7px 18px rgba(37,99,235,.18);
}

.footer-operational-title {
    color: #172033;
    font-size: 12px;
    font-weight: 700;
}

.footer-operational-text {
    margin-top: 3px;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
}

.footer-operational-text span {
    margin: 0 4px;
    color: #93c5fd;
}

.footer-operational-note {
    margin-top: 2px;
    color: #64748B;
    font-size: 12px;
}

.footer-main {
    display: grid;
    grid-template-columns: 1.5fr .7fr .7fr;
    gap: 60px;
    padding: 38px 0 32px;
}

.footer-brand {
    color: #172033;
    font-size: 14px;
    font-weight: 700;
}

.footer-description {
    max-width: 350px;
    margin-top: 8px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.7;
}

.footer-heading {
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .09em;
}

.footer-links {
    display: grid;
    gap: 8px;
    margin-top: 12px;
}

.footer-links a {
    width: fit-content;
    color: #64748b;
    font-size: 12px;
    text-decoration: none;
    transition: color .2s ease, transform .2s ease;
}

.footer-links a:hover {
    color: #2563eb;
    transform: translateX(3px);
}

.footer-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding-top: 18px;
    border-top: 1px solid #e2e8f0;
    color: #64748B;
    font-size: 12px;
}

.footer-bottom-right {
    display: flex;
    align-items: center;
    gap: 8px;
}

.footer-separator {
    color: #cbd5e1;
}

@media (max-width: 1000px) {
    .footer-information-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 760px) {
    .footer {
        padding-top: 55px;
    }

    .footer-information-grid,
    .footer-main {
        grid-template-columns: 1fr;
    }

    .footer-main {
        gap: 28px;
    }

    .footer-bottom {
        align-items: flex-start;
        flex-direction: column;
        gap: 8px;
    }
}

@media (max-width: 480px) {
    .footer-institution-name {
        font-size: 14px;
    }

    .footer-institution-description {
        font-size: 12px;
    }

    .footer-operational {
        align-items: flex-start;
    }
}
</style>

{{-- =====================================================
     FOOTER / IDENTITAS INSTANSI
====================================================== --}}
<footer class="footer" id="kontak">

    <div class="container footer-inner">

        {{-- =================================================
             IDENTITAS INSTANSI
        ================================================== --}}
        <div class="footer-institution">

            <div class="footer-institution-brand">

                <div class="footer-logo" aria-hidden="true">
                    M
                </div>

                <div>
                    <div class="footer-institution-name">
                        Dinas Komunikasi dan Informatika
                    </div>

                    <div class="footer-institution-region">
                        Kabupaten Grobogan
                    </div>
                </div>

            </div>

            <p class="footer-institution-description">
                Portal informasi dan pendaftaran program magang
                Dinas Komunikasi dan Informatika Kabupaten Grobogan.
                Platform ini membantu mahasiswa memperoleh informasi
                program, mengenal divisi yang tersedia, serta mengikuti
                proses pendaftaran magang secara terstruktur.
            </p>

            <div class="footer-official-badge">
                <span class="footer-status-dot"></span>
                <span>Portal Magang Resmi</span>
            </div>

        </div>


        {{-- =================================================
             INFORMASI INSTANSI
        ================================================== --}}
        <div class="footer-information-grid">

            <div class="footer-information-card">

                <div class="footer-information-icon">

                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>

                </div>

                <div>
                    <div class="footer-information-label">
                        Alamat Kantor
                    </div>

                    <div class="footer-information-value">
                        Jl. Gatot Subroto No. 6, Purwodadi
                    </div>

                    <div class="footer-information-sub">
                        Kabupaten Grobogan, Jawa Tengah 58111
                    </div>
                </div>

            </div>


            <a
                href="tel:0292421234"
                class="footer-information-card footer-information-link"
            >

                <div class="footer-information-icon phone">

                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2
                            19.79 19.79 0 0 1-8.63-3.07
                            19.5 19.5 0 0 1-6-6
                            19.79 19.79 0 0 1-3.07-8.67
                            A2 2 0 0 1 4.11 2h3
                            a2 2 0 0 1 2 1.72
                            12.84 12.84 0 0 0 .7 2.81
                            2 2 0 0 1-.45 2.11L8.09 9.91
                            a16 16 0 0 0 6 6l1.27-1.27
                            a2 2 0 0 1 2.11-.45
                            12.84 12.84 0 0 0 2.81.7
                            A2 2 0 0 1 22 16.92Z"/>
                    </svg>

                </div>

                <div>
                    <div class="footer-information-label">
                        Telepon Kantor
                    </div>

                    <div class="footer-information-value">
                        (0292) 421234
                    </div>
                </div>

                <svg class="footer-arrow" width="16" height="16"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 5l7 7-7 7"/>
                </svg>

            </a>


            <a
                href="mailto:diskominfo@grobogan.go.id"
                class="footer-information-card footer-information-link"
            >

                <div class="footer-information-icon email">

                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>

                </div>

                <div>
                    <div class="footer-information-label">
                        Email Layanan
                    </div>

                    <div class="footer-information-value">
                        diskominfo@grobogan.go.id
                    </div>
                </div>

                <svg class="footer-arrow" width="16" height="16"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 5l7 7-7 7"/>
                </svg>

            </a>


            <a
                href="https://www.grobogan.go.id"
                target="_blank"
                rel="noopener noreferrer"
                class="footer-information-card footer-information-link"
            >

                <div class="footer-information-icon website">

                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M3 12h18"/>
                        <path d="M12 3c2.2 2.4 3.3 5.4 3.3 9s-1.1 6.6-3.3 9"/>
                        <path d="M12 3c-2.2 2.4-3.3 5.4-3.3 9s1.1 6.6 3.3 9"/>
                    </svg>

                </div>

                <div>
                    <div class="footer-information-label">
                        Portal Resmi Pemkab
                    </div>

                    <div class="footer-information-value">
                        www.grobogan.go.id
                    </div>
                </div>

                <svg class="footer-arrow" width="16" height="16"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 4h6v6"/>
                    <path d="M10 14 20 4"/>
                </svg>

            </a>

        </div>


        {{-- =================================================
             JAM OPERASIONAL
        ================================================== --}}
        <div class="footer-operational">

            <div class="footer-operational-icon">

                <svg width="18" height="18" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>

            </div>

            <div>

                <div class="footer-operational-title">
                    Jam Operasional Layanan
                </div>

                <div class="footer-operational-text">
                    Senin – Jumat
                    <span>•</span>
                    08.00 – 12.00 WIB
                </div>

                <div class="footer-operational-note">
                    Sabtu, Minggu & Hari Libur Nasional Tutup
                </div>

            </div>

        </div>


        {{-- =================================================
             NAVIGASI FOOTER
        ================================================== --}}
        <div class="footer-main">

            <div>

                <div class="footer-brand">
                    Portal Magang Diskominfo
                </div>

                <p class="footer-description">
                    Platform informasi dan pendaftaran program
                    magang Dinas Komunikasi dan Informatika
                    Kabupaten Grobogan.
                </p>

            </div>


            <div>

                <div class="footer-heading">
                    Tautan Cepat
                </div>

                <div class="footer-links">

                    <a href="#beranda">Beranda</a>
                    <a href="#tentang">Tentang</a>
                    <a href="#divisi">Divisi</a>
                    <a href="#alur">Alur Pendaftaran</a>

                </div>

            </div>


            <div>

                <div class="footer-heading">
                    Portal
                </div>

                <div class="footer-links">

                    <a href="{{ url('/login') }}">Masuk</a>
                    <a href="{{ url('/register') }}">Daftar</a>
                    <a href="#faq">FAQ</a>
                    <a href="#kontak">Kontak</a>

                </div>

            </div>

        </div>


        {{-- =================================================
             COPYRIGHT
        ================================================== --}}
        <div class="footer-bottom">

            <div>
                © {{ date('Y') }}
                Dinas Komunikasi dan Informatika
                Kabupaten Grobogan.
            </div>

            <div class="footer-bottom-right">

                <span>Portal Magang</span>

                <span class="footer-separator">•</span>

                <span>Kabupaten Grobogan</span>

            </div>

        </div>

    </div>

</footer>


{{-- =====================================================
     JAVASCRIPT
====================================================== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =========================================================
       ANIMASI REVEAL
    ========================================================= */

    const revealItems =
        document.querySelectorAll('.lp-reveal');

    if ('IntersectionObserver' in window) {

        const observer =
            new IntersectionObserver(
                function (entries) {

                    entries.forEach(function (entry) {

                        if (entry.isIntersecting) {

                            entry.target.classList.add(
                                'is-visible'
                            );

                            observer.unobserve(
                                entry.target
                            );
                        }

                    });

                },
                {
                    threshold: 0.12
                }
            );

        revealItems.forEach(function (item) {
            observer.observe(item);
        });

    } else {

        revealItems.forEach(function (item) {
            item.classList.add('is-visible');
        });

    }


    /* =========================================================
       HERO EFFECT
    ========================================================= */

    const heroFrame =
        document.querySelector('.hero-image-frame');

    if (
        heroFrame &&
        !window.matchMedia('(pointer: coarse)').matches
    ) {

        heroFrame.addEventListener(
            'mousemove',
            function (event) {

                const rect =
                    heroFrame.getBoundingClientRect();

                const x =
                    (event.clientX - rect.left)
                    / rect.width - .5;

                const y =
                    (event.clientY - rect.top)
                    / rect.height - .5;

                heroFrame.style.transform =
                    `rotateY(${x * 7}deg)
                     rotateX(${y * -5}deg)
                     translateY(-5px)`;

            }
        );

        heroFrame.addEventListener(
            'mouseleave',
            function () {

                heroFrame.style.transform =
                    'rotateY(-5deg) rotateX(2deg)';

            }
        );

    }


    /* =========================================================
       SEARCH & FILTER INFORMASI ALUMNI
    ========================================================= */

    const alumniSearch =
        document.getElementById('alumniSearch');

    const alumniSearchClear =
        document.getElementById('alumniSearchClear');

    const alumniYearSelect =
        document.getElementById('alumniYearSelect');

    const alumniDivisionSelect =
        document.getElementById('alumniDivisionSelect');

    const alumniCards =
        document.querySelectorAll(
            '.alumni-public-card'
        );

    const alumniFilterButtons =
        document.querySelectorAll(
            '.alumni-filter'
        );

    const alumniResultCount =
        document.getElementById(
            'alumniResultCount'
        );

    const alumniCountPill =
        document.getElementById(
            'alumniCountPill'
        );

    const alumniEmptyFilter =
        document.getElementById(
            'alumniEmptyFilter'
        );

    const alumniResetFilter =
        document.getElementById(
            'alumniResetFilter'
        );


    function normalizeText(value) {

        return String(value || '')
            .toLowerCase()
            .trim();

    }


    function filterAlumni() {

        const searchValue =
            alumniSearch
                ? normalizeText(alumniSearch.value)
                : '';

        const selectedYear =
            alumniYearSelect
                ? alumniYearSelect.value
                : 'all';

        const selectedDivision =
            alumniDivisionSelect
                ? normalizeText(
                    alumniDivisionSelect.value
                )
                : 'all';

        let visibleCount = 0;


        alumniCards.forEach(function (card) {

            const alumniYear =
                card.dataset.alumniYear || '';

            const alumniDivision =
                normalizeText(
                    card.dataset.alumniDivision
                );

            const alumniSearchData =
                normalizeText(
                    card.dataset.alumniSearch
                );


            const matchesSearch =
                searchValue === '' ||
                alumniSearchData.includes(
                    searchValue
                );


            const matchesYear =
                selectedYear === 'all' ||
                alumniYear === selectedYear;


            const matchesDivision =
                selectedDivision === 'all' ||
                alumniDivision === selectedDivision;


            const isMatch =
                matchesSearch &&
                matchesYear &&
                matchesDivision;


            if (isMatch) {

                card.classList.remove(
                    'is-filtered-out'
                );

                visibleCount++;

            } else {

                card.classList.add(
                    'is-filtered-out'
                );

            }

        });


        if (alumniResultCount) {

            alumniResultCount.textContent =
                visibleCount;

        }


        if (alumniCountPill) {

            alumniCountPill.textContent =
                visibleCount;

        }


        if (alumniEmptyFilter) {

            alumniEmptyFilter.hidden =
                visibleCount > 0;

        }


        if (
            alumniSearchClear &&
            alumniSearch
        ) {

            alumniSearchClear.hidden =
                alumniSearch.value.trim() === '';

        }


        if (alumniResetFilter) {

            const hasActiveFilter =
                searchValue !== '' ||
                selectedYear !== 'all' ||
                selectedDivision !== 'all';

            alumniResetFilter.hidden =
                !hasActiveFilter;

        }

    }


    function updateYearButtons(selectedYear) {

        alumniFilterButtons.forEach(
            function (button) {

                button.classList.toggle(
                    'active',
                    button.dataset.alumniFilter ===
                    selectedYear
                );

            }
        );

    }


    if (alumniSearch) {

        alumniSearch.addEventListener(
            'input',
            function () {

                filterAlumni();

            }
        );

    }


    if (
        alumniSearchClear &&
        alumniSearch
    ) {

        alumniSearchClear.addEventListener(
            'click',
            function () {

                alumniSearch.value = '';

                filterAlumni();

                alumniSearch.focus();

            }
        );

    }


    if (alumniYearSelect) {

        alumniYearSelect.addEventListener(
            'change',
            function () {

                updateYearButtons(
                    this.value
                );

                filterAlumni();

            }
        );

    }


    if (alumniDivisionSelect) {

        alumniDivisionSelect.addEventListener(
            'change',
            function () {

                filterAlumni();

            }
        );

    }


    alumniFilterButtons.forEach(
        function (button) {

            button.addEventListener(
                'click',
                function () {

                    const selectedYear =
                        this.dataset.alumniFilter;

                    if (alumniYearSelect) {

                        alumniYearSelect.value =
                            selectedYear;

                    }

                    updateYearButtons(
                        selectedYear
                    );

                    filterAlumni();

                }
            );

        }
    );


    if (alumniResetFilter) {

        alumniResetFilter.addEventListener(
            'click',
            function () {

                if (alumniSearch) {

                    alumniSearch.value = '';

                }

                if (alumniYearSelect) {

                    alumniYearSelect.value =
                        'all';

                }

                if (alumniDivisionSelect) {

                    alumniDivisionSelect.value =
                        'all';

                }

                updateYearButtons(
                    'all'
                );

                filterAlumni();

            }
        );

    }


    if (alumniCards.length > 0) {

        updateYearButtons(
            alumniYearSelect
                ? alumniYearSelect.value
                : 'all'
        );

        filterAlumni();

    }

});


/* =========================================================
   FAQ
========================================================= */

function toggleFaq(button) {

    const item =
        button.closest('.faq-item');

    if (!item) {
        return;
    }

    item.classList.toggle('open');

}


/* =========================================================
   MOBILE NAVIGATION
========================================================= */

function toggleMobileNav() {

    const navbar =
        document.getElementById('navbar');

    if (!navbar) {
        return;
    }

    navbar.classList.toggle(
        'mobile-open'
    );

}


document
    .querySelectorAll('.nav-link')
    .forEach(link => {

        link.addEventListener(
            'click',
            () => {

                const navbar =
                    document.getElementById('navbar');

                if (navbar) {

                    navbar.classList.remove(
                        'mobile-open'
                    );

                }

            }
        );

    });
</script>

@include('partials.landing-motion')
