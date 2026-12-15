<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $division->name }} - Magang Diskominfo Kabupaten Grobogan</title>

    <meta
        name="description"
        content="{{ \Illuminate\Support\Str::limit($division->hero_description ?: $division->program_description ?: 'Informasi divisi magang Diskominfo Kabupaten Grobogan.', 155) }}"
    >

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @include('partials.design-system')

    <style>
        /* =========================================================
           DESIGN TOKENS
        ========================================================= */
        :root {
            --blue-50: #eff6ff;
            --blue-100: #dbeafe;
            --blue-200: #bfdbfe;
            --blue-500: #3b82f6;
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            --blue-900: #1e3a8a;
            --navy: #0b1b3f;

            --ink: #0f172a;
            --ink-2: #334155;
            --muted: #64748b;
            --subtle: #94a3b8;
            --line: #e6ebf2;
            --surface: #ffffff;
            --canvas: #f5f8fd;

            --green-50: #ecfdf5;
            --green-700: #047857;
            --red-50: #fef2f2;
            --red-700: #b91c1c;

            --radius-sm: 10px;
            --radius: 16px;
            --radius-lg: 24px;

            --shadow-xs: 0 1px 2px rgba(15, 23, 42, .04);
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, .04), 0 4px 14px rgba(15, 23, 42, .04);
            --shadow-md: 0 2px 4px rgba(15, 23, 42, .04), 0 14px 34px rgba(15, 23, 42, .07);
            --shadow-blue: 0 10px 24px rgba(37, 99, 235, .24);

            --nav-h: 68px;
            --ease: cubic-bezier(.2, .7, .2, 1);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: calc(var(--nav-h) + 64px);
        }

        body {
            margin: 0;
            font-family: var(--ds-font);
            font-size: 15px;
            line-height: 1.65;
            color: var(--ink);
            background:
                radial-gradient(1200px 500px at 85% -120px, rgba(59, 130, 246, .10), transparent 60%),
                radial-gradient(900px 400px at -10% 10%, rgba(37, 99, 235, .06), transparent 60%),
                var(--canvas);
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        :focus-visible {
            outline: 3px solid rgba(37, 99, 235, .35);
            outline-offset: 2px;
            border-radius: 8px;
        }

        .container {
            width: min(1200px, calc(100% - 48px));
            margin-inline: auto;
        }

        /* =========================================================
           BUTTONS
        ========================================================= */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 42px;
            padding: 0 18px;
            border: 1px solid transparent;
            border-radius: 11px;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: -.005em;
            white-space: nowrap;
            cursor: pointer;
            transition: transform .2s var(--ease), box-shadow .2s var(--ease), background-color .2s, border-color .2s, color .2s;
        }

        .btn svg {
            width: 16px;
            height: 16px;
            transition: transform .2s var(--ease);
        }

        .btn:hover svg.arrow {
            transform: translateX(3px);
        }

        .btn-primary {
            background: var(--ds-gradient);
            color: #fff;
            box-shadow: var(--shadow-blue), inset 0 1px 0 rgba(255, 255, 255, .18);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 30px rgba(37, 99, 235, .32), inset 0 1px 0 rgba(255, 255, 255, .18);
        }

        .btn-secondary {
            background: var(--surface);
            border-color: var(--line);
            color: var(--ink-2);
            box-shadow: var(--shadow-xs);
        }

        .btn-secondary:hover {
            border-color: var(--blue-200);
            color: var(--blue-700);
        }

        .btn-ghost {
            color: var(--ink-2);
        }

        .btn-ghost:hover {
            background: var(--blue-50);
            color: var(--blue-700);
        }

        .btn-glass {
            background: rgba(255, 255, 255, .12);
            border-color: rgba(255, 255, 255, .28);
            color: #fff;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .btn-glass:hover {
            background: rgba(255, 255, 255, .2);
        }

        .btn-white {
            background: #fff;
            color: var(--blue-700);
            box-shadow: 0 10px 24px rgba(2, 6, 23, .25);
        }

        .btn-white:hover {
            transform: translateY(-1px);
        }

        .btn-block {
            width: 100%;
        }

        /* =========================================================
           NAVBAR
        ========================================================= */
        .navbar {
            position: -webkit-sticky;
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 255, 255, .78);
            border-bottom: 1px solid rgba(226, 232, 240, .8);
            backdrop-filter: saturate(180%) blur(16px);
            -webkit-backdrop-filter: saturate(180%) blur(16px);
        }

        .navbar-inner {
            height: var(--nav-h);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: linear-gradient(145deg, #3b82f6, #1d4ed8);
            color: #fff;
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(37, 99, 235, .3), inset 0 1px 0 rgba(255, 255, 255, .25);
        }

        .brand-text {
            display: block;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -.01em;
            line-height: 1.2;
        }

        .brand-subtitle {
            display: block;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.3;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* =========================================================
           BREADCRUMB
        ========================================================= */
        .breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            padding: 26px 0 18px;
            color: var(--muted);
            font-size: 13px;
        }

        .breadcrumb a {
            transition: color .2s;
        }

        .breadcrumb a:hover {
            color: var(--blue-600);
        }

        .breadcrumb svg {
            width: 14px;
            height: 14px;
            color: var(--subtle);
        }

        .breadcrumb [aria-current] {
            color: var(--ink);
            font-weight: 600;
        }

        /* =========================================================
           HERO
        ========================================================= */
        .hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            border-radius: var(--radius-lg);
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue-900) 45%, var(--blue-600) 100%);
            color: #fff;
            box-shadow: 0 30px 24px -20px rgba(30, 58, 138, .45);
        }

        .hero-media {
            position: absolute;
            inset: 0;
            z-index: -2;
        }

        .hero-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.02);
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background:
                linear-gradient(90deg, rgba(11, 27, 63, .94) 0%, rgba(11, 27, 63, .78) 45%, rgba(11, 27, 63, .35) 100%),
                linear-gradient(0deg, rgba(11, 27, 63, .55), transparent 55%);
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background-image:
                linear-gradient(rgba(255, 255, 255, .06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .06) 1px, transparent 1px);
            background-size: 36px 36px;
            -webkit-mask-image: radial-gradient(ellipse 70% 80% at 85% 20%, #000 20%, transparent 70%);
            mask-image: radial-gradient(ellipse 70% 80% at 85% 20%, #000 20%, transparent 70%);
        }

        .hero-inner {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: end;
            gap: 32px;
            padding: 52px 48px 44px;
            min-height: 340px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            padding: 6px 12px 6px 8px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 999px;
            background: rgba(255, 255, 255, .08);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .02em;
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }

        .eyebrow-icon {
            width: 22px;
            height: 22px;
            display: grid;
            place-items: center;
            border-radius: 999px;
            background: rgba(255, 255, 255, .16);
        }

        .eyebrow-icon svg {
            width: 12px;
            height: 12px;
        }

        .hero-title {
            margin: 0;
            max-width: 760px;
            font-size: clamp(26px, 3.2vw, 34px);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.02em;
        }

        .hero-description {
            margin: 14px 0 0;
            max-width: 640px;
            color: rgba(255, 255, 255, .82);
            font-size: 16px;
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 30px;
            padding: 0 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
        }

        .pill-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
            box-shadow: 0 0 0 3px color-mix(in srgb, currentColor 20%, transparent);
        }

        .pill-ok {
            background: var(--green-50);
            color: var(--green-700);
        }

        .pill-full {
            background: var(--red-50);
            color: var(--red-700);
        }

        .pill-glass {
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .18);
            color: rgba(255, 255, 255, .9);
        }

        .pill-glass svg {
            width: 14px;
            height: 14px;
        }

        .hero-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 210px;
        }

        /* =========================================================
           SECTION TABS
        ========================================================= */
        .tabs-wrap {
            position: -webkit-sticky;
            position: sticky;
            top: var(--nav-h);
            z-index: 40;
            margin: 22px 0 0;
            padding: 8px 0;
            background: linear-gradient(var(--canvas) 70%, rgba(245, 248, 253, 0));
        }

        .tabs {
            display: flex;
            gap: 4px;
            overflow-x: auto;
            padding: 5px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: rgba(255, 255, 255, .85);
            box-shadow: var(--shadow-sm);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            scrollbar-width: none;
        }

        .tabs::-webkit-scrollbar {
            display: none;
        }

        .tab {
            flex-shrink: 0;
            padding: 8px 14px;
            border-radius: 10px;
            color: var(--muted);
            font-size: 13.5px;
            font-weight: 600;
            transition: background-color .2s, color .2s;
        }

        .tab:hover {
            color: var(--ink);
            background: #f1f5f9;
        }

        .tab.active {
            color: var(--blue-700);
            background: var(--blue-50);
        }

        /* =========================================================
           LAYOUT
        ========================================================= */
        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 360px;
            gap: 28px;
            align-items: start;
            margin: 14px 0 64px;
        }

        .stack {
            display: grid;
            gap: 18px;
        }

        /* =========================================================
           CONTENT CARDS
        ========================================================= */
        .card {
            position: relative;
            padding: 26px 28px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--surface);
            box-shadow: var(--shadow-sm);
        }

        .card-head {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .card-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: linear-gradient(180deg, var(--blue-50), #fff);
            border: 1px solid var(--blue-100);
            color: var(--blue-600);
        }

        .card-icon svg {
            width: 19px;
            height: 19px;
        }

        .card-kicker {
            display: block;
            color: var(--blue-600);
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .card-title {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -.015em;
            line-height: 1.3;
        }

        .prose {
            margin: 0;
            color: var(--ink-2);
            font-size: 15px;
            line-height: 1.75;
            white-space: pre-line;
        }

        .checklist {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .checklist.single {
            grid-template-columns: 1fr;
        }

        .checklist li {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 12px 14px;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            background: #fafcff;
            color: var(--ink-2);
            font-size: 14px;
            line-height: 1.55;
            transition: border-color .2s, background-color .2s;
        }

        .checklist li:hover {
            border-color: var(--blue-100);
            background: #f6f9ff;
        }

        .check {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            margin-top: 1px;
            display: grid;
            place-items: center;
            border-radius: 6px;
            background: var(--blue-600);
            color: #fff;
        }

        .check svg {
            width: 12px;
            height: 12px;
        }

        .empty {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            border: 1px dashed #dbe3ee;
            border-radius: 12px;
            color: var(--subtle);
            font-size: 14px;
        }

        /* =========================================================
           SIDEBAR
        ========================================================= */
        .aside {
            position: -webkit-sticky;
            position: sticky;
            top: calc(var(--nav-h) + 72px);
            display: grid;
            gap: 16px;
        }

        .panel {
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--surface);
            box-shadow: var(--shadow-md);
        }

        .panel-head {
            padding: 20px 22px 16px;
            border-bottom: 1px solid var(--line);
            background:
                radial-gradient(400px 120px at 100% 0%, rgba(59, 130, 246, .12), transparent 70%),
                #fff;
        }

        .panel-title {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -.01em;
        }

        .panel-text {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 13.5px;
            line-height: 1.6;
        }

        .panel-body {
            padding: 18px 22px 22px;
        }

        .facts {
            margin: 0 0 18px;
            padding: 0;
            list-style: none;
            border: 1px solid #eef2f7;
            border-radius: 12px;
        }

        .facts li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            font-size: 13.5px;
        }

        .facts li + li {
            border-top: 1px solid #eef2f7;
        }

        .facts li > span:first-child {
            color: var(--muted);
        }

        .facts strong {
            color: var(--ink);
            font-weight: 600;
            text-align: right;
        }

        .label {
            margin: 0 0 10px;
            color: var(--ink);
            font-size: 13px;
            font-weight: 700;
        }

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 20px;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            height: 28px;
            padding: 0 11px;
            border: 1px solid var(--blue-100);
            border-radius: 8px;
            background: var(--blue-50);
            color: var(--blue-900);
            font-size: 12.5px;
            font-weight: 600;
        }

        .chips-empty {
            color: var(--subtle);
            font-size: 13px;
        }

        .timeline {
            position: relative;
            margin: 0 0 20px;
            padding: 0;
            list-style: none;
            counter-reset: step;
        }

        .timeline::before {
            content: "";
            position: absolute;
            left: 13px;
            top: 8px;
            bottom: 8px;
            width: 2px;
            border-radius: 2px;
            background: linear-gradient(var(--blue-200), var(--blue-50));
        }

        .timeline li {
            position: relative;
            padding: 3px 0 13px 40px;
            color: var(--ink-2);
            font-size: 13.5px;
            line-height: 1.5;
            counter-increment: step;
        }

        .timeline li:last-child {
            padding-bottom: 0;
        }

        .timeline li::before {
            content: counter(step);
            position: absolute;
            left: 0;
            top: 0;
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border: 3px solid #fff;
            border-radius: 50%;
            background: var(--blue-600);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 0 0 1px var(--blue-100);
        }

        .timeline strong {
            display: block;
            color: var(--ink);
            font-weight: 600;
        }

        .actions {
            display: grid;
            gap: 8px;
        }

        .panel-foot {
            margin-top: 14px;
            color: var(--muted);
            font-size: 13px;
            text-align: center;
        }

        .panel-foot a {
            color: var(--blue-600);
            font-weight: 600;
        }

        .panel-foot a:hover {
            text-decoration: underline;
        }

        .help {
            display: flex;
            gap: 12px;
            padding: 16px 18px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--surface);
            color: var(--muted);
            font-size: 13px;
            line-height: 1.55;
        }

        .help svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            margin-top: 1px;
            color: var(--blue-600);
        }

        /* =========================================================
           OTHER DIVISIONS
        ========================================================= */
        .section-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .section-title {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -.02em;
        }

        .section-sub {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .others {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 18px;
            margin-bottom: 64px;
        }

        .other {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--surface);
            box-shadow: var(--shadow-sm);
            transition: transform .25s var(--ease), box-shadow .25s var(--ease), border-color .25s;
        }

        .other:hover {
            transform: translateY(-2px);
            border-color: var(--blue-100);
            box-shadow: var(--shadow-md);
        }

        .other-media {
            position: relative;
            aspect-ratio: 16 / 8;
            overflow: hidden;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--blue-50), #fff);
            color: var(--blue-200);
        }

        .other-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s var(--ease);
        }

        .other:hover .other-media img {
            transform: scale(1.05);
        }

        .other-media svg {
            width: 40px;
            height: 40px;
        }

        .other-media .pill {
            position: absolute;
            top: 12px;
            left: 12px;
            height: 26px;
            font-size: 11.5px;
            box-shadow: var(--shadow-sm);
        }

        .other-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 6px;
            padding: 16px 18px 18px;
        }

        .other-category {
            color: var(--blue-600);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        .other-name {
            font-size: 15.5px;
            font-weight: 700;
            letter-spacing: -.01em;
            line-height: 1.35;
        }

        .other-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: auto;
            padding-top: 10px;
            color: var(--blue-600);
            font-size: 13.5px;
            font-weight: 600;
        }

        .other-link svg {
            width: 15px;
            height: 15px;
            transition: transform .2s var(--ease);
        }

        .other:hover .other-link svg {
            transform: translateX(3px);
        }

        /* =========================================================
           CTA & FOOTER
        ========================================================= */
        .cta {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 64px;
            padding: 34px 40px;
            border-radius: var(--radius-lg);
            background: linear-gradient(120deg, var(--blue-900), var(--blue-600));
            color: #fff;
            box-shadow: 0 24px 24px -20px rgba(30, 58, 138, .5);
        }

        .cta::after {
            content: "";
            position: absolute;
            right: -80px;
            top: -120px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, .18), transparent 65%);
    display: none;
}

        .cta h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -.02em;
        }

        .cta p {
            margin: 6px 0 0;
            color: rgba(255, 255, 255, .82);
            font-size: 14.5px;
        }

        .cta .btn {
            position: relative;
            z-index: 1;
        }

        .footer {
            border-top: 1px solid var(--line);
            background: #fff;
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 24px 0;
            color: var(--muted);
            font-size: 13px;
        }

        .footer-inner a:hover {
            color: var(--blue-600);
        }

        /* =========================================================
           MOTION
        ========================================================= */
        .reveal {
            opacity: 0;
            transform: translateY(12px);
            transition: opacity .6s var(--ease), transform .6s var(--ease);
        }

        .reveal.in {
            opacity: 1;
            transform: none;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                transition: none !important;
                animation: none !important;
            }

            .reveal {
                opacity: 1;
                transform: none;
            }
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */
        @media (max-width: 1024px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .aside {
                position: static;
            }

            .hero-inner {
                grid-template-columns: 1fr;
            }

            .hero-actions {
                flex-direction: row;
                flex-wrap: wrap;
                min-width: 0;
            }
        }

        @media (max-width: 640px) {
            .container {
                width: calc(100% - 32px);
            }

            .brand-subtitle,
            .hide-sm {
                display: none;
            }

            .hero-inner {
                padding: 30px 22px 26px;
                min-height: 0;
            }

            .hero-description {
                font-size: 15px;
            }

            .card {
                padding: 20px;
            }

            .checklist {
                grid-template-columns: 1fr;
            }

            .cta {
                flex-direction: column;
                align-items: flex-start;
                padding: 26px 22px;
            }

            .footer-inner {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

@php
    $ikon = [
        'info' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>',
        'tugas' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h3"/></svg>',
        'kualifikasi' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M8.5 12.5 7 21l5-3 5 3-1.5-8.5"/></svg>',
        'persyaratan' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3 8-8"/><path d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h9"/></svg>',
        'manfaat' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 12v9H4v-9"/><path d="M2 7h20v5H2z"/><path d="M12 21V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7zM12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>',
    ];

    $centang = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>';
    $panah = '<svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>';

    $bagian = [
        ['id' => 'tugas', 'kicker' => 'Kegiatan', 'judul' => 'Tugas Peserta', 'isi' => $duties, 'kosong' => 'Belum ada informasi tugas untuk divisi ini.'],
        ['id' => 'kualifikasi', 'kicker' => 'Kemampuan', 'judul' => 'Kualifikasi', 'isi' => $qualification, 'kosong' => 'Belum ada informasi kualifikasi untuk divisi ini.'],
        ['id' => 'persyaratan', 'kicker' => 'Dokumen', 'judul' => 'Persyaratan', 'isi' => $requirements, 'kosong' => 'Belum ada informasi persyaratan untuk divisi ini.'],
        ['id' => 'manfaat', 'kicker' => 'Yang Didapat', 'judul' => 'Manfaat', 'isi' => $benefits, 'kosong' => 'Belum ada informasi manfaat untuk divisi ini.'],
    ];

    $pengguna = auth()->user();
    $jurusan = $division->daftarJurusan();

    $ctaUrl = !$pengguna
        ? route('register')
        : ($pengguna->isAdmin() ? route('admin.divisi') : route('mahasiswa.pendaftaran'));

    $ctaLabel = !$pengguna
        ? 'Daftar Magang Sekarang'
        : ($pengguna->isAdmin() ? 'Kelola Divisi' : 'Kirim Pendaftaran');
@endphp


{{-- ================= NAVBAR ================= --}}
<header class="navbar">

    <div class="container navbar-inner">

        <a href="{{ route('home') }}" class="brand" aria-label="Beranda Magang Diskominfo">
            <span class="brand-mark"><img src="{{ asset('images/logo-grobogan.png') }}" alt="Logo Kabupaten Grobogan" class="logo-grobogan"></span>
            <span>
                <span class="brand-text">Magang Diskominfo</span>
                <span class="brand-subtitle">Kabupaten Grobogan</span>
            </span>
        </a>

        <nav class="nav-actions" aria-label="Navigasi utama">

            <a href="{{ route('home') }}#divisi" class="btn btn-ghost hide-sm">
                Semua Divisi
            </a>

            @guest
                <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
            @else
                <a
                    href="{{ $pengguna->isAdmin() ? route('admin.dashboard') : route('mahasiswa.dashboard') }}"
                    class="btn btn-primary"
                >
                    Dashboard
                </a>
            @endguest

        </nav>

    </div>

</header>


<main class="container">

    {{-- ================= BREADCRUMB ================= --}}
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m9 18 6-6-6-6"/></svg>
        <a href="{{ route('home') }}#divisi">Divisi</a>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m9 18 6-6-6-6"/></svg>
        <span aria-current="page">{{ $division->name }}</span>
    </nav>


    {{-- ================= HERO ================= --}}
    <section class="hero">

        @if($division->image)
            <div class="hero-media">
                <img src="{{ asset('storage/' . $division->image) }}" alt="">
            </div>
        @endif

        <div class="hero-inner">

            <div>

                @if($division->category)
                    <span class="eyebrow">
                        <span class="eyebrow-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/></svg>
                        </span>
                        {{ $division->category }}
                    </span>
                @endif

                <h1 class="hero-title">{{ $division->name }}</h1>

                @if($division->hero_description)
                    <p class="hero-description">{{ $division->hero_description }}</p>
                @endif

                <div class="hero-meta">

                    <span class="pill {{ $division->isKuotaPenuh() ? 'pill-full' : 'pill-ok' }}">
                        <span class="pill-dot"></span>
                        {{ $division->kuotaLabel() }}
                    </span>

                    @if(count($jurusan))
                        <span class="pill pill-glass">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>
                            {{ count($jurusan) }} jurusan sesuai
                        </span>
                    @endif

                    <span class="pill pill-glass">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M2 12h4M18 12h4"/></svg>
                        Penempatan otomatis
                    </span>

                </div>

            </div>

            <div class="hero-actions">
                <a href="{{ $ctaUrl }}" class="btn btn-white">
                    {{ $ctaLabel }}
                    {!! $panah !!}
                </a>
                <a href="#tentang" class="btn btn-glass">
                    Pelajari Divisi
                </a>
            </div>

        </div>

    </section>


    {{-- ================= TABS ================= --}}
    <div class="tabs-wrap">
        <nav class="tabs" aria-label="Bagian halaman">
            <a href="#tentang" class="tab active">Tentang</a>
            @foreach($bagian as $item)
                <a href="#{{ $item['id'] }}" class="tab">{{ $item['judul'] }}</a>
            @endforeach
        </nav>
    </div>


    {{-- ================= ISI ================= --}}
    <div class="layout">

        <div class="stack">

            <section class="card reveal" id="tentang">
                <div class="card-head">
                    <span class="card-icon">{!! $ikon['info'] !!}</span>
                    <div>
                        <span class="card-kicker">Gambaran Umum</span>
                        <h2 class="card-title">Tentang Program</h2>
                    </div>
                </div>

                @if($division->program_description)
                    <p class="prose">{{ $division->program_description }}</p>
                @else
                    <div class="empty">Deskripsi program untuk divisi ini belum tersedia.</div>
                @endif
            </section>

            @foreach($bagian as $item)

                <section class="card reveal" id="{{ $item['id'] }}">
                    <div class="card-head">
                        <span class="card-icon">{!! $ikon[$item['id']] !!}</span>
                        <div>
                            <span class="card-kicker">{{ $item['kicker'] }}</span>
                            <h2 class="card-title">{{ $item['judul'] }}</h2>
                        </div>
                    </div>

                    @if(count($item['isi']))
                        <ul class="checklist {{ count($item['isi']) < 3 ? 'single' : '' }}">
                            @foreach($item['isi'] as $baris)
                                <li>
                                    <span class="check">{!! $centang !!}</span>
                                    <span>{{ $baris }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="empty">{{ $item['kosong'] }}</div>
                    @endif
                </section>

            @endforeach

        </div>


        {{-- ================= SIDEBAR ================= --}}
        <aside class="aside">

            <div class="panel">

                <div class="panel-head">
                    <h2 class="panel-title">Penempatan sesuai jurusan</h2>
                    <p class="panel-text">
                        Peserta tidak memilih divisi. Sistem menempatkan peserta
                        sesuai jurusan. Jika kuota penuh, Sekretariat yang menetapkan.
                    </p>
                </div>

                <div class="panel-body">

                    <ul class="facts">
                        <li>
                            <span>Status kuota</span>
                            <span class="pill {{ $division->isKuotaPenuh() ? 'pill-full' : 'pill-ok' }}" style="height:24px;font-size:12px;">
                                <span class="pill-dot"></span>
                                {{ $division->kuotaLabel() }}
                            </span>
                        </li>
                        @if($division->category)
                            <li>
                                <span>Bidang</span>
                                <strong>{{ $division->category }}</strong>
                            </li>
                        @endif
                        <li>
                            <span>Dokumen</span>
                            <strong>Surat pengantar (PDF)</strong>
                        </li>
                    </ul>

                    <p class="label">Jurusan yang sesuai</p>

                    <div class="chips">
                        @forelse($jurusan as $item)
                            <span class="chip">{{ $item }}</span>
                        @empty
                            <span class="chips-empty">Belum ditentukan.</span>
                        @endforelse
                    </div>

                    <p class="label">Alur pendaftaran</p>

                    <ol class="timeline">
                        <li><strong>Daftar akun</strong>Verifikasi email, isi nomor WhatsApp aktif</li>
                        <li><strong>Kirim pendaftaran</strong>Lengkapi profil dan unggah surat pengantar</li>
                        <li><strong>Penempatan divisi</strong>Otomatis sesuai jurusan</li>
                        <li><strong>Verifikasi &amp; konfirmasi</strong>Hasil dikirim lewat email dan WhatsApp</li>
                    </ol>

                    <div class="actions">
                        <a href="{{ $ctaUrl }}" class="btn btn-primary btn-block">
                            {{ $ctaLabel }}
                            {!! $panah !!}
                        </a>
                        <a href="{{ route('home') }}#divisi" class="btn btn-secondary btn-block">
                            Lihat Divisi Lain
                        </a>
                    </div>

                    @guest
                        <div class="panel-foot">
                            Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
                        </div>
                    @endguest

                </div>

            </div>

            <div class="help">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3M12 17h.01"/></svg>
                <span>
                    Ada pertanyaan? Lihat bagian
                    <a href="{{ route('home') }}#faq" style="color:var(--blue-600);font-weight: 600;">FAQ</a>
                    di beranda.
                </span>
            </div>

        </aside>

    </div>


    {{-- ================= DIVISI LAIN ================= --}}
    @if($divisiLain->isNotEmpty())

        <section aria-labelledby="judul-divisi-lain">

            <div class="section-head">
                <div>
                    <h2 class="section-title" id="judul-divisi-lain">Divisi Lainnya</h2>
                    <p class="section-sub">Kenali bidang lain di Diskominfo Kabupaten Grobogan.</p>
                </div>
            </div>

            <div class="others">
                @foreach($divisiLain as $lain)
                    <a href="{{ route('divisi.publik', $lain) }}" class="other reveal">

                        <div class="other-media">
                            @if($lain->image)
                                <img src="{{ asset('storage/' . $lain->image) }}" alt="" loading="lazy">
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-5h6v5"/></svg>
                            @endif

                            <span class="pill {{ $lain->isKuotaPenuh() ? 'pill-full' : 'pill-ok' }}">
                                <span class="pill-dot"></span>
                                {{ $lain->kuotaLabel() }}
                            </span>
                        </div>

                        <div class="other-body">
                            @if($lain->category)
                                <span class="other-category">{{ $lain->category }}</span>
                            @endif
                            <span class="other-name">{{ $lain->name }}</span>
                            <span class="other-link">
                                Lihat detail
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                            </span>
                        </div>

                    </a>
                @endforeach
            </div>

        </section>

    @endif


    {{-- ================= CTA ================= --}}
    <section class="cta reveal">
        <div>
            <h2>Siap magang di Diskominfo?</h2>
            <p>Daftar sekarang. Divisi penempatan ditentukan sesuai jurusanmu.</p>
        </div>
        <a href="{{ $ctaUrl }}" class="btn btn-white">
            {{ $ctaLabel }}
            {!! $panah !!}
        </a>
    </section>

</main>


<footer class="footer">
    <div class="container footer-inner">
        <span>&copy; {{ now()->year }} Dinas Komunikasi dan Informatika Kabupaten Grobogan</span>
        <a href="{{ route('home') }}">Kembali ke Beranda</a>
    </div>
</footer>


<script>
    (function () {
        /* Muncul halus saat digulir */
        var items = document.querySelectorAll('.reveal');

        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in');
                        io.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px -8% 0px' });

            items.forEach(function (el) { io.observe(el); });
        } else {
            items.forEach(function (el) { el.classList.add('in'); });
        }

        /* Tab aktif mengikuti bagian yang sedang dibaca */
        var tabs = document.querySelectorAll('.tab');
        var sections = Array.prototype.map.call(tabs, function (tab) {
            return document.querySelector(tab.getAttribute('href'));
        });

        function aktifkan() {
            var posisi = window.scrollY + 160;
            var indeks = 0;

            sections.forEach(function (section, i) {
                if (section && section.offsetTop <= posisi) {
                    indeks = i;
                }
            });

            tabs.forEach(function (tab, i) {
                tab.classList.toggle('active', i === indeks);
            });
        }

        window.addEventListener('scroll', aktifkan, { passive: true });
        aktifkan();
    })();
</script>

</body>
</html>
