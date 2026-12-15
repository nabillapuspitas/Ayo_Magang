<style>
    /* =====================================================
       DASAR
    ====================================================== */
    .lp2-container {
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
    }

    .lp2-section {
        position: relative;
        padding: 96px 0;
        background: #FFFFFF;
    }

    .lp2-tint {
        background: #F6F9FE;
    }

    /* ---------- judul seksi ---------- */
    .lp2-head {
        max-width: 860px;
        margin: 0 auto 52px;
        text-align: center;
    }

    .lp2-head-split {
        max-width: none;
        display: grid;
        grid-template-columns: 1.3fr 1fr;
        align-items: end;
        gap: 40px;
        text-align: left;
    }

    .lp2-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .lp2-kicker::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #2563EB;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .15);
    }

    .lp2-kicker.on-dark { color: rgba(255, 255, 255, .85); }
    .lp2-kicker.on-dark::before { background: #FFFFFF; box-shadow: 0 0 0 4px rgba(255, 255, 255, .2); }

    .lp2-h2 {
        margin: 18px 0 0 !important;
        color: #0F172A !important;
        font-size: clamp(28px, 3.6vw, 42px) !important;
        font-weight: 600 !important;
        line-height: 1.22 !important;
        letter-spacing: -.03em !important;
    }

    .lp2-h2.on-dark { color: #FFFFFF !important; }

    .lp2-muted {
        display: block;
        color: #94A3B8;
    }

    .lp2-head-split .lp2-muted,
    .lp2-h2.left .lp2-muted { display: inline; }

    .lp2-muted.on-dark { color: rgba(255, 255, 255, .62); }

    .lp2-chip {
        display: inline-grid;
        place-items: center;
        width: 1.05em;
        height: 1.05em;
        margin: 0 .08em;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563EB, #60A5FA);
        color: #FFFFFF;
        vertical-align: -.14em;
        box-shadow: 0 8px 18px -6px rgba(37, 99, 235, .55);
    }

    .lp2-chip svg { width: 52%; height: 52%; }
    .lp2-chip.alt { background: linear-gradient(135deg, #DBEAFE, #BFDBFE); color: #1D4ED8; box-shadow: none; }
    .lp2-chip.glass { background: rgba(255, 255, 255, .2); border: 1px solid rgba(255, 255, 255, .4); box-shadow: none; }

    .lp2-lead {
        margin: 0;
        color: #64748B;
        font-size: 16px;
        line-height: 1.7;
    }

    .lp2-lead.center { max-width: 620px; margin: 18px auto 0; }
    .lp2-lead.on-dark { color: rgba(255, 255, 255, .8); }

    /* ---------- awan dekoratif ---------- */
    .lp2-cloud {
        position: absolute;
        z-index: 0;
        border-radius: 50%;
        background: radial-gradient(closest-side, rgba(255, 255, 255, .9), rgba(255, 255, 255, .4) 55%, transparent);
        filter: blur(16px);
        pointer-events: none;
        animation: lpCloud 50s linear infinite alternate;
    }

    .lp2-cloud.a { width: 380px; height: 120px; left: -80px; bottom: -20px; opacity: .7; }
    .lp2-cloud.b { width: 460px; height: 140px; right: -120px; bottom: 10px; opacity: .55; animation-duration: 70s; }
    .lp2-cloud.c { width: 300px; height: 90px; left: 40%; top: 30px; opacity: .2; animation-duration: 80s; }

    /* ---------- elemen kecil bersama ---------- */
    .lp2-card-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .lp2-round {
        width: 36px;
        height: 36px;
        flex: none;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #FFFFFF;
        color: #1D4ED8;
    }

    .lp2-round svg { width: 17px; height: 17px; }
    .lp2-round.light { background: rgba(255, 255, 255, .7); }
    .lp2-round.glass { background: rgba(255, 255, 255, .14); border: 1px solid rgba(255, 255, 255, .25); color: #FFFFFF; }

    .lp2-label {
        font-size: 13px;
        font-weight: 500;
        opacity: .75;
    }

    .lp2-big {
        display: block;
        margin-top: 18px;
        font-size: 48px;
        font-weight: 600;
        line-height: 1;
        letter-spacing: -.04em;
    }

    .lp2-text {
        margin: 12px 0 0;
        font-size: 14px;
        line-height: 1.6;
        opacity: .75;
    }

    /* =====================================================
       BENTO TENTANG
    ====================================================== */
    .lp2-bento {
        display: grid;
        grid-template-columns: 1.15fr 1fr 1fr;
        grid-auto-rows: minmax(230px, auto);
        gap: 18px;
    }

    .lp2-card {
        position: relative;
        overflow: hidden;
        padding: 26px;
        border-radius: 26px;
        transition: transform .4s cubic-bezier(.2, .7, .2, 1), box-shadow .4s ease;
    }

    .lp2-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 24px 48px -24px rgba(15, 61, 122, .35);
    }

    .lp2-span-rows { grid-row: span 2; }

    .lp2-card-sky {
        display: flex;
        flex-direction: column;
        color: #FFFFFF;
        background:
            radial-gradient(120% 70% at 50% 0%, rgba(255, 255, 255, .14), transparent 60%),
            linear-gradient(180deg, #0B3A78 0%, #1756C2 40%, #3B82F6 72%, #93C5FD 100%);
    }

    /* kartu foto gedung kantor */
    .lp2-card-photo {
        min-height: 480px;
        color: #FFFFFF;
        background: #0B3A78;
    }

    .lp2-photo {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: 55% 50%;
        transform: scale(1.02);
        transition: transform 1.2s cubic-bezier(.2, .7, .2, 1);
    }

    .lp2-card-photo:hover .lp2-photo { transform: scale(1.08); }

    .lp2-card-photo::after {
        content: "";
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg, rgba(11, 31, 63, .45) 0%, transparent 30%),
            linear-gradient(0deg, rgba(11, 31, 63, .55) 0%, transparent 45%);
        pointer-events: none;
    }

    .lp2-card-photo .lp2-card-top,
    .lp2-card-photo .lp2-float { z-index: 2; }

    .lp2-photo-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px 7px 8px;
        border: 1px solid rgba(255, 255, 255, .35);
        border-radius: 999px;
        background: rgba(255, 255, 255, .16);
        backdrop-filter: blur(10px);
        font-size: 13px;
        font-weight: 600;
    }

    .lp2-photo-tag svg {
        width: 26px;
        height: 26px;
        padding: 5px;
        border-radius: 50%;
        background: #FFFFFF;
        color: #1D4ED8;
    }

    .lp2-logo {
        font-size: 15px;
        font-weight: 700;
        letter-spacing: -.01em;
    }

    .lp2-sky-art {
        position: relative;
        z-index: 1;
        flex: 1;
        display: grid;
        place-items: center;
        padding: 10px 6px 90px;
        animation: lpFloat 7s ease-in-out infinite;
    }

    .lp2-sky-art .ds-illustration,
    .lp2-sky-art svg {
        width: 100% !important;
        max-width: 340px;
        height: auto !important;
        filter: drop-shadow(0 24px 30px rgba(8, 30, 70, .35));
    }

    .lp2-float {
        position: absolute;
        z-index: 2;
        left: 22px;
        right: 22px;
        bottom: 22px;
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px 18px;
        border-radius: 18px;
        background: rgba(255, 255, 255, .94);
        color: #0F172A;
        box-shadow: 0 18px 40px -18px rgba(8, 30, 70, .45);
        backdrop-filter: blur(8px);
    }

    .lp2-float-num {
        font-size: 40px;
        font-weight: 600;
        line-height: 1;
        letter-spacing: -.04em;
        color: #1D4ED8;
    }

    .lp2-float-text {
        font-size: 13px;
        line-height: 1.45;
        color: #475569;
    }

    .lp2-card-soft { background: #F1F5F9; color: #0F172A; }
    .lp2-card-accent { background: linear-gradient(150deg, #DBEAFE, #BFDBFE); color: #0F2E5C; }
    .lp2-card-navy { background: linear-gradient(160deg, #0B1F3F, #0F3D7A); color: #FFFFFF; }
    .lp2-card-white { background: #FFFFFF; color: #0F172A; border: 1px solid #E6EBF3; }

    .lp2-card-accent .lp2-big { color: #1D4ED8; }
    .lp2-card-navy .lp2-big { color: #FFFFFF !important; }

    .lp2-avatars {
        display: flex;
        margin-top: 18px;
    }

    .lp2-avatars i {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        margin-left: -8px;
        border: 2px solid #F1F5F9;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563EB, #60A5FA);
        color: #FFFFFF;
        font-size: 12px;
        font-style: normal;
        font-weight: 700;
    }

    .lp2-avatars i:first-child { margin-left: 0; }
    .lp2-avatars i:nth-child(2) { background: linear-gradient(135deg, #0F3D7A, #2563EB); }
    .lp2-avatars i:nth-child(3) { background: linear-gradient(135deg, #38BDF8, #2563EB); }
    .lp2-avatars i:nth-child(4) { background: #FFFFFF; color: #1D4ED8; }

    .lp2-feature-list {
        display: grid;
        gap: 14px;
        margin: 16px 0 0;
        padding: 0;
        list-style: none;
    }

    .lp2-feature-list li {
        display: flex;
        gap: 12px;
        font-size: 13px;
        line-height: 1.5;
        color: #64748B;
    }

    .lp2-feature-list li span {
        width: 32px;
        height: 32px;
        flex: none;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #EFF6FF;
        color: #2563EB;
    }

    .lp2-feature-list li span svg { width: 16px; height: 16px; }

    .lp2-feature-list b {
        display: block;
        color: #0F172A;
        font-size: 14px;
        font-weight: 600;
    }

    /* =====================================================
       DIVISI
    ====================================================== */
    .lp2-div-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .lp2-div-card {
        display: flex;
        flex-direction: column;
        padding: 10px;
        border: 1px solid #E6EBF3;
        border-radius: 26px;
        background: #FFFFFF;
    }

    .lp2-div-media {
        position: relative;
        height: 190px;
        overflow: hidden;
        border-radius: 18px;
    }

    .lp2-div-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .6s cubic-bezier(.2, .7, .2, 1);
    }

    .lp2-div-card:hover .lp2-div-media img { transform: scale(1.05); }

    .lp2-div-empty {
        position: relative;
        height: 100%;
        display: grid;
        place-items: center;
        overflow: hidden;
        background: linear-gradient(180deg, #1756C2 0%, #3B82F6 60%, #93C5FD 100%);
    }

    .lp2-div-letter {
        position: relative;
        z-index: 1;
        width: 78px;
        height: 78px;
        display: grid;
        place-items: center;
        border-radius: 22px;
        background: rgba(255, 255, 255, .95);
        color: #1D4ED8;
        font-size: 34px;
        font-weight: 700;
        box-shadow: 0 18px 36px -14px rgba(8, 30, 70, .5);
        transition: transform .5s cubic-bezier(.2, .7, .2, 1);
    }

    .lp2-div-card:hover .lp2-div-letter { transform: translateY(-6px) rotate(-6deg); }

    .lp2-div-status {
        position: absolute;
        z-index: 2;
        top: 12px;
        left: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 999px;
        background: rgba(255, 255, 255, .95);
        color: #047857;
        font-size: 12px;
        font-weight: 600;
        backdrop-filter: blur(6px);
    }

    .lp2-div-status i {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .lp2-div-status.penuh { color: #B91C1C; }

    .lp2-div-body {
        flex: 1;
        gap: 0;
        display: flex;
        flex-direction: column;
        padding: 18px 12px 10px;
    }

    .lp2-div-cat {
        color: #2563EB;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .lp2-div-name {
        margin: 8px 0 0 !important;
        color: #0F172A !important;
        font-size: 19px !important;
        font-weight: 600 !important;
        line-height: 1.3 !important;
        letter-spacing: -.02em !important;
    }

    .lp2-div-desc {
        margin: 8px 0 18px;
        color: #64748B;
        font-size: 14px;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .lp2-tags {
        margin-bottom: 18px;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: -4px;
    }

    .lp2-tags span {
        padding: 4px 10px;
        border-radius: 999px;
        background: #F1F5F9;
        color: #475569;
        font-size: 12px;
        font-weight: 500;
    }

    .lp2-div-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: auto;
        padding: 18px 0 0;
        box-shadow: 0 -18px 0 -17px transparent;
        border-top: 1px dashed #E2E8F0;
        color: #0F172A;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .lp2-div-link b {
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #0F172A;
        color: #FFFFFF;
        transition: transform .3s ease, background .3s ease;
    }

    .lp2-div-link b svg { width: 15px; height: 15px; }
    .lp2-div-card:hover .lp2-div-link b { background: #2563EB; transform: rotate(45deg); }

    .lp2-empty {
        grid-column: 1 / -1;
        padding: 40px;
        border: 1px dashed #CBD5E1;
        border-radius: 22px;
        color: #64748B;
        text-align: center;
    }

    /* =====================================================
       PANEL BIRU (ALUR & CTA)
    ====================================================== */
    .lp2-panel-wrap {
        padding: 0 14px;
        background: #FFFFFF;
    }

    .lp2-panel {
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 96px 0 84px;
        border-radius: 28px;
        color: #FFFFFF;
        background:
            radial-gradient(120% 70% at 50% 0%, rgba(255, 255, 255, .12), transparent 60%),
            linear-gradient(180deg, #0B3A78 0%, #1756C2 45%, #2F6FE0 80%, #5B9BF0 100%);
    }

    .lp2-panel .lp2-container { position: relative; z-index: 1; }

    .lp2-cta { text-align: center; }
    .lp2-cta .lp2-h2 { max-width: 760px; margin-left: auto !important; margin-right: auto !important; }
    .lp2-cta .lp-sky-actions { margin-top: 30px; align-items: center; }
    .lp2-cta-wrap { padding-top: 0; padding-bottom: 14px; }

    .lp2-steps {
        position: relative;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    .lp2-steps-line {
        position: absolute;
        top: 22px;
        left: 12.5%;
        right: 12.5%;
        height: 2px;
        border-radius: 2px;
        background: rgba(255, 255, 255, .2);
        overflow: hidden;
    }

    .lp2-steps-line i {
        position: absolute;
        inset: 0;
        transform-origin: 0 50%;
        transform: scaleX(0);
        background: linear-gradient(90deg, #FFFFFF, #BFDBFE);
        transition: transform 1.8s cubic-bezier(.2, .7, .2, 1) .2s;
    }

    .lp-line-on .lp2-steps-line i { transform: scaleX(1); }

    .lp2-step {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .lp2-step-dot {
        position: relative;
        z-index: 1;
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #FFFFFF;
        color: #1D4ED8;
        font-size: 16px;
        font-weight: 700;
        box-shadow: 0 0 0 6px rgba(255, 255, 255, .15);
        transition: box-shadow .5s ease, transform .5s ease;
    }

    .lp-line-on .lp2-step-dot { box-shadow: 0 0 0 8px rgba(255, 255, 255, .22); transform: scale(1.04); }
    .lp-line-on .lp2-step:nth-child(3) .lp2-step-dot { transition-delay: .4s; }
    .lp-line-on .lp2-step:nth-child(4) .lp2-step-dot { transition-delay: .8s; }
    .lp-line-on .lp2-step:nth-child(5) .lp2-step-dot { transition-delay: 1.2s; }

    .lp2-step-card {
        width: 100%;
        flex: 1;
        margin-top: 22px;
        padding: 22px;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 22px;
        background: rgba(255, 255, 255, .1);
        backdrop-filter: blur(10px);
        transition: background .35s ease, transform .35s ease;
    }

    .lp2-step-card:hover {
        background: rgba(255, 255, 255, .18);
        transform: translateY(-4px);
    }

    .lp2-step-tag {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, .75);
    }

    .lp2-step-card h3 {
        margin: 18px 0 0 !important;
        color: #FFFFFF !important;
        font-size: 18px !important;
        font-weight: 600 !important;
        letter-spacing: -.01em !important;
    }

    .lp2-step-card p {
        margin: 8px 0 0;
        color: rgba(255, 255, 255, .78);
        font-size: 14px;
        line-height: 1.6;
    }

    .lp2-note {
        display: flex;
        align-items: center;
        gap: 12px;
        width: fit-content;
        max-width: 100%;
        margin: 36px auto 0;
        padding: 10px 18px 10px 10px;
        border-radius: 999px;
        background: rgba(255, 255, 255, .95);
        color: #1E3A8A;
        font-size: 14px;
        font-weight: 500;
    }

    .lp2-note span {
        width: 30px;
        height: 30px;
        flex: none;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #2563EB;
        color: #FFFFFF;
    }

    .lp2-note span svg { width: 16px; height: 16px; }

    /* =====================================================
       MANFAAT
    ====================================================== */
    .lp2-benefits {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .lp2-benefit {
        position: relative;
        overflow: hidden;
        min-height: 280px;
        display: flex;
        flex-direction: column;
        padding: 28px;
        border-radius: 26px;
        transition: transform .4s cubic-bezier(.2, .7, .2, 1), box-shadow .4s ease;
    }

    .lp2-benefit:hover {
        transform: translateY(-5px);
        box-shadow: 0 26px 50px -26px rgba(15, 61, 122, .4);
    }

    .lp2-benefit.soft { background: #F1F5F9; color: #0F172A; }
    .lp2-benefit.navy { background: linear-gradient(160deg, #0B1F3F, #0F3D7A); color: #FFFFFF; }
    .lp2-benefit.accent { background: linear-gradient(150deg, #DBEAFE, #BFDBFE); color: #0F2E5C; }

    .lp2-benefit-no {
        position: absolute;
        top: 14px;
        right: 22px;
        font-size: 72px;
        font-weight: 700;
        letter-spacing: -.05em;
        line-height: 1;
        opacity: .08;
    }

    .lp2-benefit-icon {
        width: 52px;
        height: 52px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        background: #FFFFFF;
        color: #2563EB;
        box-shadow: 0 10px 24px -12px rgba(15, 61, 122, .4);
        transition: transform .4s ease;
    }

    .lp2-benefit:hover .lp2-benefit-icon { transform: rotate(-8deg) scale(1.06); }
    .lp2-benefit.navy .lp2-benefit-icon { background: rgba(255, 255, 255, .14); color: #FFFFFF; box-shadow: none; }
    .lp2-benefit-icon svg { width: 24px; height: 24px; }

    .lp2-benefit h3 {
        margin: auto 0 0 !important;
        padding-top: 40px;
        color: inherit !important;
        font-size: 22px !important;
        font-weight: 600 !important;
        letter-spacing: -.02em !important;
    }

    .lp2-benefit p {
        margin: 10px 0 0;
        font-size: 14px;
        line-height: 1.65;
        opacity: .75;
    }

    /* =====================================================
       PITA BERJALAN — lebih ringan seperti baris logo
    ====================================================== */
    .lp-marquee {
        border: 0 !important;
        padding: 26px 0 !important;
        background: #FFFFFF !important;
    }

    .lp-marquee-item {
        border: 0 !important;
        background: transparent !important;
        color: #64748B !important;
        font-weight: 600 !important;
    }

    .lp-marquee-icon {
        background: #EFF6FF !important;
        color: #2563EB !important;
    }

    /* =====================================================
       ALUMNI & FAQ (markup lama, gaya baru)
    ====================================================== */
    .alumni-section,
    #faq {
        padding: 96px 0 !important;
        background: #FFFFFF !important;
    }

    .alumni-section { background: #F6F9FE !important; }

    .alumni-section .section-eyebrow,
    #faq .section-eyebrow {
        display: inline-flex !important;
        align-items: center;
        gap: 8px;
        padding: 0 !important;
        background: none !important;
        color: #334155 !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        letter-spacing: .14em !important;
        text-transform: uppercase;
    }

    .alumni-section .section-eyebrow::before,
    #faq .section-eyebrow::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #2563EB;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .15);
    }

    .alumni-section .section-title,
    #faq .section-title {
        margin-top: 16px !important;
        color: #0F172A !important;
        font-size: clamp(28px, 3.6vw, 42px) !important;
        font-weight: 600 !important;
        letter-spacing: -.03em !important;
    }

    .alumni-search-panel {
        border-radius: 999px !important;
        padding: 8px !important;
        border: 1px solid #E6EBF3 !important;
        background: #FFFFFF !important;
        box-shadow: 0 18px 40px -26px rgba(15, 61, 122, .35) !important;
    }

    .alumni-search-panel input,
    .alumni-search-panel select {
        border-radius: 999px !important;
        border-color: transparent !important;
        background-color: #F6F9FE !important;
    }

    .alumni-public-card {
        border: 1px solid #E6EBF3 !important;
        border-radius: 26px !important;
        background: #FFFFFF !important;
        box-shadow: none !important;
        transition: transform .4s cubic-bezier(.2, .7, .2, 1), box-shadow .4s ease !important;
    }

    .alumni-public-card:hover {
        transform: translateY(-4px) !important;
        box-shadow: 0 24px 48px -24px rgba(15, 61, 122, .35) !important;
    }

    .alumni-avatar {
        border-radius: 50% !important;
        background: linear-gradient(135deg, #0F3D7A, #2563EB) !important;
        color: #FFFFFF !important;
    }

    .alumni-public-division {
        border-radius: 14px !important;
    }

    .alumni-count-pill {
        border-radius: 999px !important;
    }

    #faq .faq-list {
        max-width: 820px !important;
        margin: 0 auto !important;
        display: grid;
        gap: 12px;
    }

    #faq .faq-item {
        border: 1px solid #E6EBF3 !important;
        border-radius: 20px !important;
        background: #F6F9FE !important;
        box-shadow: none !important;
        overflow: hidden;
        transition: background .3s ease, border-color .3s ease;
    }

    #faq .faq-item:hover { border-color: #BFDBFE !important; }

    #faq .faq-item.active,
    #faq .faq-item.open,
    #faq .faq-item.is-open {
        background: #FFFFFF !important;
        border-color: #BFDBFE !important;
        box-shadow: 0 18px 40px -28px rgba(15, 61, 122, .45) !important;
    }

    #faq .faq-question {
        padding: 20px 22px !important;
        font-size: 16px !important;
        font-weight: 600 !important;
        color: #0F172A !important;
    }

    #faq .faq-icon {
        width: 32px !important;
        height: 32px !important;
        display: grid !important;
        place-items: center;
        border-radius: 50% !important;
        background: #0F172A !important;
        color: #FFFFFF !important;
    }

    #faq .faq-icon svg { stroke: #FFFFFF !important; }

    /* =====================================================
       FOOTER — gelap, menyatu dengan panel biru
    ====================================================== */
    .footer {
        margin: 0 14px 14px !important;
        border-radius: 28px !important;
        background:
            radial-gradient(80% 60% at 100% 0%, rgba(37, 99, 235, .25), transparent 60%),
            #0B1F3F !important;
        color: rgba(255, 255, 255, .75) !important;
        border: 0 !important;
    }

    .footer *:not(svg):not(path):not(circle):not(rect):not(line):not(polyline) {
        border-color: rgba(255, 255, 255, .12) !important;
    }

    .footer .footer-institution-name,
    .footer .footer-heading,
    .footer .footer-information-value,
    .footer .footer-operational-title,
    .footer .footer-brand,
    .footer h3, .footer h4, .footer strong {
        color: #FFFFFF !important;
    }

    .footer .footer-institution-region,
    .footer .footer-heading {
        color: #93C5FD !important;
    }

    .footer .footer-institution-description,
    .footer .footer-description,
    .footer .footer-information-label,
    .footer .footer-information-sub,
    .footer .footer-operational-text,
    .footer .footer-operational-note,
    .footer .footer-bottom,
    .footer .footer-bottom a,
    .footer .footer-links a {
        color: rgba(255, 255, 255, .62) !important;
    }

    .footer .footer-links a:hover,
    .footer .footer-bottom a:hover { color: #FFFFFF !important; }

    .footer .footer-information-card,
    .footer .footer-operational {
        background: rgba(255, 255, 255, .06) !important;
        box-shadow: none !important;
        border-radius: 20px !important;
    }

    .footer .footer-information-card:hover {
        background: rgba(255, 255, 255, .1) !important;
    }

    .footer .footer-information-icon,
    .footer .footer-operational-icon {
        background: rgba(255, 255, 255, .1) !important;
        color: #FFFFFF !important;
    }

    .footer .footer-official-badge {
        background: rgba(255, 255, 255, .08) !important;
        color: #FFFFFF !important;
    }

    .footer .footer-arrow { color: rgba(255, 255, 255, .5) !important; }

    /* =====================================================
       RESPONSIF
    ====================================================== */
    @media (max-width: 1024px) {
        .lp2-bento { grid-template-columns: 1fr 1fr; }
        .lp2-span-rows { grid-row: span 1; grid-column: 1 / -1; min-height: 380px; }
        .lp2-steps { grid-template-columns: 1fr 1fr; }
        .lp2-steps-line { display: none; }
        .lp2-head-split { grid-template-columns: 1fr; gap: 16px; }
    }

    @media (max-width: 680px) {
        .lp2-section { padding: 68px 0; }
        .lp2-container { width: calc(100% - 32px); }
        .lp2-bento, .lp2-benefits, .lp2-steps { grid-template-columns: 1fr; }
        .lp2-panel-wrap { padding: 0 8px; }
        .lp2-panel { padding: 68px 0 60px; border-radius: 22px; }
        .lp2-note { border-radius: 18px; }
        .footer { margin: 0 8px 8px !important; border-radius: 22px !important; }
        .alumni-search-panel { border-radius: 22px !important; }
    }

    @media (prefers-reduced-motion: reduce) {
        .lp2-cloud, .lp2-sky-art { animation: none !important; }
    }
</style>
