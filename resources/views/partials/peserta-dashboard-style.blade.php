<style>
    /* =====================================================
       DASHBOARD PESERTA — gaya selaras landing page
    ====================================================== */

    /* ---------- HERO ---------- */
    .pd-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 34px;
        border-radius: 28px;
        color: #FFFFFF;
        background: #0B3A78;
        box-shadow: 0 30px 60px -36px rgba(11, 58, 120, .7);
    }

    .pd-hero-photo {
        position: absolute;
        inset: 0;
        z-index: -3;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: 50% 40%;
        animation: pdKen 30s ease-in-out infinite alternate;
    }

    .pd-hero-tint {
        position: absolute;
        inset: 0;
        z-index: -2;
        background:
            radial-gradient(60% 80% at 20% 30%, rgba(11, 58, 120, .6), transparent 70%),
            linear-gradient(110deg, rgba(11, 58, 120, .92) 0%, rgba(23, 86, 194, .8) 50%, rgba(59, 130, 246, .72) 100%);
    }

    @keyframes pdKen {
        from { transform: scale(1.04); }
        to { transform: scale(1.14) translate(-1.5%, -1%); }
    }

    .pd-cloud {
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        background: radial-gradient(closest-side, rgba(255, 255, 255, .85), rgba(255, 255, 255, .35) 55%, transparent);
        filter: blur(16px);
        pointer-events: none;
        animation: pdCloud 50s linear infinite alternate;
    }

    .pd-cloud.a { width: 420px; height: 110px; left: -100px; bottom: -40px; opacity: .45; }
    .pd-cloud.b { width: 360px; height: 100px; right: 18%; bottom: -50px; opacity: .3; animation-duration: 70s; }

    @keyframes pdCloud { to { transform: translateX(70px); } }

    .pd-hero-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(300px, .9fr);
        gap: 30px;
        align-items: center;
    }

    .pd-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px 6px 10px;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 999px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(8px);
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .03em;
    }

    .pd-hero-badge i {
        position: relative;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #4ADE80;
        color: #4ADE80;
    }

    .pd-hero-badge i::after {
        content: "";
        position: absolute;
        inset: -4px;
        border: 2px solid currentColor;
        border-radius: 50%;
        animation: pdPing 2.4s ease-out infinite;
    }

    @keyframes pdPing {
        0% { transform: scale(.6); opacity: .5; }
        100% { transform: scale(1.8); opacity: 0; }
    }

    .pd-hero-title {
        margin: 18px 0 0 !important;
        color: #FFFFFF !important;
        font-size: clamp(26px, 3vw, 36px) !important;
        font-weight: 700 !important;
        line-height: 1.15 !important;
        letter-spacing: -.03em !important;
        text-shadow: 0 2px 20px rgba(8, 30, 70, .3);
    }

    .pd-hero-title em {
        font-style: normal;
        background: linear-gradient(100deg, #DBEAFE 0%, #FFFFFF 40%, #93C5FD 60%, #DBEAFE 100%);
        background-size: 220% 100%;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: pdShine 7s ease-in-out infinite;
    }

    @keyframes pdShine {
        0%, 100% { background-position: 100% 0; }
        50% { background-position: 0 0; }
    }

    .pd-hero-desc {
        max-width: 520px;
        margin: 12px 0 0;
        color: rgba(255, 255, 255, .82);
        font-size: 15px;
        line-height: 1.7;
    }

    .pd-hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 24px;
    }

    .pd-btn {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        height: 46px;
        padding: 0 20px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none !important;
        transition: transform .25s ease, background .25s ease, box-shadow .25s ease;
    }

    .pd-btn svg { width: 16px; height: 16px; }

    .pd-btn.primary {
        padding-right: 7px;
        background: #FFFFFF;
        color: #0F3D7A !important;
        box-shadow: 0 10px 26px rgba(8, 30, 70, .3);
    }

    .pd-btn.primary b {
        width: 32px;
        height: 32px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #2563EB;
        color: #FFFFFF;
        transition: transform .25s ease;
    }

    .pd-btn.primary:hover b { transform: rotate(-45deg); }

    .pd-btn.ghost {
        border: 1px solid rgba(255, 255, 255, .35);
        background: rgba(255, 255, 255, .1);
        color: #FFFFFF !important;
        backdrop-filter: blur(8px);
    }

    .pd-btn.ghost:hover { background: rgba(255, 255, 255, .2); }
    .pd-btn:hover { transform: translateY(-2px); }

    .pd-btn::after {
        content: "";
        position: absolute;
        top: 0;
        left: -60%;
        width: 40%;
        height: 100%;
        background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .5), transparent);
        transform: skewX(-20deg);
        pointer-events: none;
    }

    .pd-btn:hover::after { animation: pdSweep .8s ease; }
    @keyframes pdSweep { to { left: 130%; } }

    /* ---------- kartu progres di hero ---------- */
    .pd-progress {
        padding: 20px;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 22px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        animation: pdFloat 7s ease-in-out infinite;
    }

    @keyframes pdFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }

    .pd-progress-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .pd-progress-kicker {
        display: block;
        color: rgba(255, 255, 255, .7);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .1em;
        text-transform: uppercase;
    }

    .pd-progress-head strong {
        display: block;
        margin-top: 4px;
        font-size: 17px;
        font-weight: 700;
    }

    .pd-ring {
        --p: 0;
        width: 58px;
        height: 58px;
        flex: none;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: conic-gradient(#FFFFFF calc(var(--p) * 1%), rgba(255, 255, 255, .18) 0);
    }

    .pd-ring span {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #1756C2;
        font-size: 13px;
        font-weight: 700;
    }

    .pd-steps {
        position: relative;
        display: grid;
        gap: 4px;
        margin: 16px 0 0;
        padding: 0;
        list-style: none;
    }

    .pd-steps li {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 7px 0;
        color: rgba(255, 255, 255, .6);
        font-size: 13.5px;
        font-weight: 500;
    }

    .pd-steps li:not(:last-child)::after {
        content: "";
        position: absolute;
        left: 12px;
        top: 33px;
        width: 2px;
        height: 12px;
        border-radius: 2px;
        background: rgba(255, 255, 255, .22);
    }

    .pd-steps li.done { color: #FFFFFF; }
    .pd-steps li.done:not(:last-child)::after { background: #FFFFFF; }

    .pd-step-dot {
        width: 26px;
        height: 26px;
        flex: none;
        display: grid;
        place-items: center;
        border: 1.5px solid rgba(255, 255, 255, .4);
        border-radius: 50%;
        font-size: 11px;
        font-weight: 700;
    }

    .pd-step-dot svg { width: 13px; height: 13px; }

    .pd-steps li.done .pd-step-dot {
        border-color: #FFFFFF;
        background: #FFFFFF;
        color: #1D4ED8;
    }

    .pd-steps li.now { color: #FFFFFF; }

    .pd-steps li.now .pd-step-dot {
        border-color: #FFFFFF;
        box-shadow: 0 0 0 0 rgba(255, 255, 255, .5);
        animation: pdPulse 2s ease-out infinite;
    }

    @keyframes pdPulse {
        to { box-shadow: 0 0 0 10px rgba(255, 255, 255, 0); }
    }

    .pd-progress-foot {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
        padding: 10px 12px;
        border-radius: 14px;
        background: rgba(255, 255, 255, .95);
        color: #0F3D7A !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
    }

    .pd-progress-foot svg { width: 16px; height: 16px; flex: none; color: #2563EB; }

    /* =====================================================
       BAGIAN LAIN DASHBOARD
    ====================================================== */

    /* notifikasi: pil ramping */
    .md-dashboard .md-notification {
        border: 1px solid #DBEAFE !important;
        border-radius: 999px !important;
        padding: 10px 10px 10px 12px !important;
        background: linear-gradient(90deg, #EFF6FF, #FFFFFF) !important;
        box-shadow: none !important;
    }

    .md-dashboard .md-notification-icon {
        position: relative;
        border-radius: 50% !important;
        background: #2563EB !important;
        color: #FFFFFF !important;
    }

    .md-dashboard .md-notification-icon svg { stroke: #FFFFFF !important; animation: pdBell 2.8s ease-in-out infinite; transform-origin: 50% 10%; }

    @keyframes pdBell {
        0%, 70%, 100% { transform: rotate(0); }
        75% { transform: rotate(14deg); }
        80% { transform: rotate(-12deg); }
        85% { transform: rotate(8deg); }
        90% { transform: rotate(-4deg); }
    }

    .md-dashboard .md-notification-button {
        border-radius: 999px !important;
        background: #0F172A !important;
        box-shadow: none !important;
    }

    .md-dashboard .md-notification-button:hover { background: #2563EB !important; }

    /* judul seksi: gaya kicker landing */
    .md-dashboard .md-section-title {
        display: flex !important;
        align-items: center;
        gap: 10px;
        font-size: 20px !important;
        letter-spacing: -.02em !important;
    }

    .md-dashboard .md-section-title::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #2563EB;
        box-shadow: 0 0 0 5px rgba(37, 99, 235, .14);
    }

    /* kartu ringkasan: bento seperti landing */
    .md-dashboard .md-stat {
        position: relative;
        overflow: hidden;
        border: 0 !important;
        border-radius: 24px !important;
        min-height: 170px;
        transition: transform .4s cubic-bezier(.2, .7, .2, 1), box-shadow .4s ease !important;
    }

    .md-dashboard .md-stat::after {
        content: "";
        position: absolute;
        right: -40px;
        bottom: -60px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, .22), transparent 70%);
        pointer-events: none;
    }

    .md-dashboard .md-stat:hover {
        transform: translateY(-4px) !important;
        box-shadow: 0 24px 48px -24px rgba(15, 61, 122, .45) !important;
    }

    .md-dashboard .md-stat-grid > .md-stat:nth-child(1) {
        background: linear-gradient(160deg, #0B1F3F, #0F3D7A) !important;
        color: #FFFFFF !important;
    }

    .md-dashboard .md-stat-grid > .md-stat:nth-child(2) {
        background: linear-gradient(150deg, #DBEAFE, #BFDBFE) !important;
        color: #0F2E5C !important;
    }

    .md-dashboard .md-stat-grid > .md-stat:nth-child(3) {
        background: #FFFFFF !important;
        border: 1px solid #E6EBF3 !important;
        color: #0F172A !important;
    }

    .md-dashboard .md-stat-grid > .md-stat:nth-child(2) *,
    .md-dashboard .md-stat-grid > .md-stat:nth-child(3) * { color: inherit; }

    .md-dashboard .md-stat-grid > .md-stat:nth-child(2) .md-stat-value { color: #1D4ED8 !important; }
    .md-dashboard .md-stat-grid > .md-stat:nth-child(3) .md-stat-value { color: #1D4ED8 !important; }
    .md-dashboard .md-stat-grid > .md-stat:nth-child(2) .md-stat-label,
    .md-dashboard .md-stat-grid > .md-stat:nth-child(3) .md-stat-label { color: #0F172A !important; }
    .md-dashboard .md-stat-grid > .md-stat:nth-child(2) .md-stat-helper,
    .md-dashboard .md-stat-grid > .md-stat:nth-child(3) .md-stat-helper { color: #64748B !important; }

    .md-dashboard .md-stat-icon {
        border-radius: 50% !important;
    }

    .md-dashboard .md-stat-grid > .md-stat:nth-child(1) .md-stat-icon {
        background: rgba(255, 255, 255, .14) !important;
        border: 1px solid rgba(255, 255, 255, .22) !important;
    }

    .md-dashboard .md-stat-grid > .md-stat:nth-child(2) .md-stat-icon { background: #FFFFFF !important; color: #1D4ED8 !important; }
    .md-dashboard .md-stat-grid > .md-stat:nth-child(3) .md-stat-icon { background: #EFF6FF !important; color: #2563EB !important; }
    .md-dashboard .md-stat-grid > .md-stat:nth-child(2) .md-stat-icon svg,
    .md-dashboard .md-stat-grid > .md-stat:nth-child(3) .md-stat-icon svg { stroke: #2563EB !important; }

    .md-dashboard .md-stat-grid > .md-stat:nth-child(2) .md-stat-badge { background: #FFFFFF !important; color: #1D4ED8 !important; }
    .md-dashboard .md-stat-grid > .md-stat:nth-child(3) .md-stat-badge { background: #EFF6FF !important; color: #1D4ED8 !important; }

    .md-dashboard .md-stat-value {
        letter-spacing: -.03em !important;
    }

    /* kartu konten */
    .md-dashboard .md-card {
        border: 1px solid #E6EBF3 !important;
        border-radius: 24px !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .03) !important;
        overflow: hidden;
    }

    .md-dashboard .md-card-header {
        background: transparent !important;
        border-bottom: 1px dashed #E2E8F0 !important;
    }

    .md-dashboard .md-card-heading-icon {
        border-radius: 50% !important;
        background: linear-gradient(135deg, #2563EB, #60A5FA) !important;
        color: #FFFFFF !important;
        box-shadow: 0 8px 18px -8px rgba(37, 99, 235, .6) !important;
    }

    .md-dashboard .md-card-heading-icon svg { stroke: #FFFFFF !important; }

    .md-dashboard .md-card-action {
        padding: 7px 14px !important;
        border-radius: 999px !important;
        background: #F1F5F9 !important;
        transition: background .25s ease, color .25s ease !important;
    }

    .md-dashboard .md-card-action:hover {
        background: #0F172A !important;
        color: #FFFFFF !important;
    }

    .md-dashboard .md-card-action:hover svg { stroke: #FFFFFF !important; }

    .md-dashboard .md-profile-item,
    .md-dashboard .md-application-item {
        border: 0 !important;
        border-radius: 16px !important;
        background: #F6F9FE !important;
    }

    .md-dashboard .md-action {
        border-radius: 999px !important;
    }

    .md-dashboard .md-action.primary {
        background: #0F172A !important;
        box-shadow: none !important;
    }

    .md-dashboard .md-action.primary:hover { background: #2563EB !important; }

    /* akses cepat */
    .md-dashboard .md-quick {
        border: 1px solid #E6EBF3 !important;
        border-radius: 18px !important;
        transition: transform .3s ease, border-color .3s ease, background .3s ease !important;
    }

    .md-dashboard .md-quick:hover {
        transform: translateX(4px) !important;
        border-color: #BFDBFE !important;
        background: #F6F9FE !important;
    }

    .md-dashboard .md-quick-icon { border-radius: 50% !important; }

    .md-dashboard .md-quick-arrow {
        border-radius: 50% !important;
        transition: transform .3s ease, background .3s ease !important;
    }

    .md-dashboard .md-quick:hover .md-quick-arrow {
        background: #0F172A !important;
        color: #FFFFFF !important;
        transform: rotate(-45deg);
    }

    .md-dashboard .md-quick:hover .md-quick-arrow svg { stroke: #FFFFFF !important; }

    /* kartu "Pastikan data lengkap": panel langit */
    .md-dashboard .md-profile-card {
        position: relative;
        border: 0 !important;
        background:
            radial-gradient(120% 70% at 50% 0%, rgba(255, 255, 255, .14), transparent 60%),
            linear-gradient(180deg, #0B3A78 0%, #1756C2 50%, #3B82F6 100%) !important;
    }

    .md-dashboard .md-profile-card::after {
        content: "";
        position: absolute;
        left: -60px;
        bottom: -50px;
        width: 300px;
        height: 100px;
        border-radius: 50%;
        background: radial-gradient(closest-side, rgba(255, 255, 255, .7), transparent);
        filter: blur(14px);
        opacity: .5;
        pointer-events: none;
    }

    .md-dashboard .md-profile-card-link {
        position: relative;
        z-index: 1;
        display: inline-flex !important;
        padding: 8px 14px !important;
        border-radius: 999px !important;
        background: #FFFFFF !important;
        color: #0F3D7A !important;
    }

    .md-dashboard .md-profile-card-link svg { stroke: #0F3D7A !important; }

    /* sembunyikan hero lama bila masih ada */
    .md-dashboard .md-hero { display: none !important; }

    @media (max-width: 1024px) {
        .pd-hero-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 640px) {
        .pd-hero { padding: 24px 20px; border-radius: 22px; }
        .md-dashboard .md-notification { border-radius: 20px !important; }
    }

    @media (prefers-reduced-motion: reduce) {
        .pd-hero-photo, .pd-cloud, .pd-hero-title em, .pd-progress,
        .pd-steps li.now .pd-step-dot, .pd-hero-badge i::after,
        .md-dashboard .md-notification-icon svg { animation: none !important; }
    }
</style>
