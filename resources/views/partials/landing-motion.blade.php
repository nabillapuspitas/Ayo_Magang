{{--
    ANIMASI LANDING PAGE
    Gerak halus & profesional: muncul bertahap, pita berjalan, angka
    menghitung naik, garis alur terisi, ilustrasi melayang pelan.
    Semua gerakan otomatis mati jika pengguna memilih "kurangi gerakan".
--}}
<style>
    /* ---------- progres gulir (garis tipis di paling atas) ---------- */
    .lp-progress {
        position: fixed;
        top: 0;
        left: 0;
        z-index: 2000;
        width: 100%;
        height: 3px;
        transform-origin: 0 50%;
        transform: scaleX(0);
        background: linear-gradient(90deg, #0F3D7A, #2563EB, #60A5FA);
        pointer-events: none;
    }

    /* ---------- navbar menyusut saat digulir ---------- */
    .navbar {
        transition: box-shadow .3s ease, background-color .3s ease;
    }

    .navbar.is-scrolled {
        box-shadow: 0 8px 24px rgba(15, 23, 42, .06);
    }

    .navbar .navbar-inner {
        transition: min-height .3s ease;
    }

    .navbar.is-scrolled .navbar-inner {
        min-height: 62px;
    }

    /* ---------- latar aurora lembut di hero ---------- */
    .hero {
        isolation: isolate;
    }

    .lp-aurora {
        position: absolute;
        inset: -20% -10% auto -10%;
        height: 140%;
        z-index: -1;
        pointer-events: none;
        overflow: hidden;
    }

    .lp-aurora span {
        position: absolute;
        width: 46vw;
        max-width: 640px;
        aspect-ratio: 1;
        border-radius: 50%;
        filter: blur(70px);
        opacity: .32;
    }

    .lp-aurora span:nth-child(1) {
        top: 0;
        left: 52%;
        background: radial-gradient(circle, #93C5FD, transparent 65%);
        animation: lpDrift1 22s ease-in-out infinite alternate;
    }

    .lp-aurora span:nth-child(2) {
        top: 22%;
        left: -6%;
        background: radial-gradient(circle, #BFDBFE, transparent 65%);
        animation: lpDrift2 26s ease-in-out infinite alternate;
    }

    @keyframes lpDrift1 {
        to { transform: translate(-8%, 10%) scale(1.08); }
    }

    @keyframes lpDrift2 {
        to { transform: translate(10%, -6%) scale(1.12); }
    }

    /* ---------- judul hero muncul bertahap ---------- */
    .lp-word {
        display: inline-block;
        opacity: 0;
        transform: translateY(18px);
        animation: lpWordIn .8s cubic-bezier(.2, .7, .2, 1) forwards;
    }

    @keyframes lpWordIn {
        to { opacity: 1; transform: none; }
    }

    .hero-title > .lp-word:not(.lp-shine) {
        color: inherit !important;
    }

    .hero-title span.lp-shine {
        background: linear-gradient(100deg, #1D4ED8 0%, #2563EB 35%, #60A5FA 50%, #2563EB 65%, #1D4ED8 100%);
        background-size: 220% 100%;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: lpShine 7s ease-in-out infinite;
    }

    @keyframes lpShine {
        0%, 100% { background-position: 100% 0; }
        50% { background-position: 0 0; }
    }

    .lp-sky-title em.lp-word {
        animation-name: lpWordIn, lpShine !important;
    }

    .lp-in-anim {
        opacity: 0;
        animation: lpWordIn .8s cubic-bezier(.2, .7, .2, 1) forwards;
    }

    .lp-sky-badge { animation-delay: .05s; }
    .lp-sky-desc { animation-delay: .55s; }
    .lp-sky-actions { animation-delay: .7s; }
    .lp-orbit { animation: lpFadeIn 1.2s ease .5s both; }

    @keyframes lpFadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: none; }
    }

    /* titik "Portal Magang Resmi" berdenyut pelan */
    .hero-badge-dot {
        position: relative;
    }

    .hero-badge-dot::after {
        content: "";
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        border: 2px solid currentColor;
        opacity: 0;
        animation: lpPing 2.4s ease-out infinite;
    }

    @keyframes lpPing {
        0% { transform: scale(.6); opacity: .5; }
        100% { transform: scale(1.8); opacity: 0; }
    }

    /* ---------- ilustrasi hero melayang pelan ---------- */
    .hero-visual {
        animation: lpFloat 7s ease-in-out infinite;
    }

    @keyframes lpFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .hero-empty-art .ds-illustration {
        animation: lpTilt 9s ease-in-out infinite;
    }

    @keyframes lpTilt {
        0%, 100% { transform: rotate(0deg); }
        50% { transform: rotate(-1.5deg); }
    }

    /* ---------- tombol: kilau melintas saat disorot ---------- */
    .hero-actions a,
    .nav-register,
    .cta-button {
        position: relative;
        overflow: hidden;
    }

    .hero-actions a::after,
    .nav-register::after,
    .cta-button::after {
        content: "";
        position: absolute;
        top: 0;
        left: -60%;
        width: 40%;
        height: 100%;
        background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .45), transparent);
        transform: skewX(-20deg);
        pointer-events: none;
    }

    .hero-actions a:hover::after,
    .nav-register:hover::after,
    .cta-button:hover::after {
        animation: lpSweep .8s ease;
    }

    @keyframes lpSweep {
        to { left: 130%; }
    }

    /* ---------- pita berjalan ---------- */
    .lp-marquee {
        position: relative;
        overflow: hidden;
        padding: 18px 0;
        border-top: 1px solid #E6EBF3;
        border-bottom: 1px solid #E6EBF3;
        background: #FFFFFF;
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
        mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
    }

    .lp-marquee-track {
        display: flex;
        width: max-content;
        animation: lpMarquee 42s linear infinite;
    }

    .lp-marquee:hover .lp-marquee-track {
        animation-play-state: paused;
    }

    .lp-marquee-group {
        display: flex;
        gap: 14px;
        margin: 0;
        padding: 0 7px;
        list-style: none;
    }

    .lp-marquee-item {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 9px 16px 9px 10px;
        border: 1px solid #E6EBF3;
        border-radius: 999px;
        background: #F8FAFC;
        color: #334155;
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
    }

    .lp-marquee-icon {
        width: 28px;
        height: 28px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: linear-gradient(135deg, #0F3D7A, #2563EB);
        color: #FFFFFF;
    }

    .lp-marquee-icon svg {
        width: 14px;
        height: 14px;
    }

    @keyframes lpMarquee {
        to { transform: translateX(-50%); }
    }

    /* ---------- muncul bertahap di dalam grid ---------- */
    .lp-stagger {
        opacity: 0;
        transform: translateY(22px);
        transition: opacity .7s cubic-bezier(.2, .7, .2, 1), transform .7s cubic-bezier(.2, .7, .2, 1);
        transition-delay: var(--lp-delay, 0s);
    }

    .lp-stagger.lp-in {
        opacity: 1;
        transform: none;
    }

    /* ---------- garis alur pendaftaran terisi ---------- */
    .process-line {
        overflow: hidden;
    }

    .process-line::after {
        content: "";
        position: absolute;
        inset: 0;
        transform-origin: 0 50%;
        transform: scaleX(0);
        background: linear-gradient(90deg, #0F3D7A, #2563EB, #60A5FA);
        transition: transform 1.6s cubic-bezier(.2, .7, .2, 1) .2s;
    }

    .lp-line-on .process-line::after {
        transform: scaleX(1);
    }

    .process-number {
        transition: transform .5s cubic-bezier(.2, .7, .2, 1), box-shadow .5s;
    }

    .lp-line-on .process-item:nth-child(2) .process-number { transition-delay: .3s; }
    .lp-line-on .process-item:nth-child(3) .process-number { transition-delay: .7s; }
    .lp-line-on .process-item:nth-child(4) .process-number { transition-delay: 1.1s; }
    .lp-line-on .process-item:nth-child(5) .process-number { transition-delay: 1.5s; }

    .lp-line-on .process-number {
        transform: scale(1.06);
        box-shadow: 0 0 0 6px rgba(37, 99, 235, .12) !important;
    }

    /* ---------- kartu divisi: angkat halus saat disorot ---------- */
    .division-card {
        transition: transform .35s cubic-bezier(.2, .7, .2, 1), box-shadow .35s ease !important;
    }

    .division-card:hover {
        transform: translateY(-4px) !important;
        box-shadow: 0 18px 40px -16px rgba(15, 61, 122, .28) !important;
    }

    /* ---------- hormati "kurangi gerakan" ---------- */
    @media (prefers-reduced-motion: reduce) {
        .lp-aurora span,
        .hero-title span.lp-shine,
        .hero-badge-dot::after,
        .hero-visual,
        .hero-empty-art .ds-illustration,
        .lp-marquee-track {
            animation: none !important;
        }

        .lp-word,
        .lp-in-anim,
        .lp-orbit,
        .lp-stagger {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
        }

        .lp-marquee {
            overflow-x: auto;
        }
    }
</style>

<div class="lp-progress" id="lpProgress" aria-hidden="true"></div>

<script>
(function () {
    var kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- progres gulir + navbar ---------- */
    var progres = document.getElementById('lpProgress');
    var navbar = document.getElementById('navbar');

    function saatGulir() {
        var tinggi = document.documentElement.scrollHeight - window.innerHeight;
        var rasio = tinggi > 0 ? window.scrollY / tinggi : 0;
        if (progres) {
            progres.style.transform = 'scaleX(' + rasio.toFixed(4) + ')';
        }
        if (navbar) {
            navbar.classList.toggle('is-scrolled', window.scrollY > 10);
        }
    }

    window.addEventListener('scroll', saatGulir, { passive: true });
    saatGulir();

    /* ---------- aurora di hero ---------- */
    var hero = null; /* hero baru punya latar langit sendiri */

    if (hero && !kurangiGerak) {
        var aurora = document.createElement('div');
        aurora.className = 'lp-aurora';
        aurora.setAttribute('aria-hidden', 'true');
        aurora.innerHTML = '<span></span><span></span>';
        hero.insertBefore(aurora, hero.firstChild);
    }

    /* ---------- judul hero kata per kata ---------- */
    var judul = document.querySelector('.lp-sky-title');

    if (judul && !kurangiGerak) {
        var urutan = 0;

        function pecah(node, jadiKilau) {
            Array.prototype.slice.call(node.childNodes).forEach(function (anak) {
                if (anak.nodeType === 3) {
                    var potongan = anak.textContent.split(/(\s+)/);
                    var frag = document.createDocumentFragment();
                    potongan.forEach(function (kata) {
                        if (!kata.trim()) {
                            frag.appendChild(document.createTextNode(kata));
                            return;
                        }
                        var s = document.createElement('span');
                        s.className = 'lp-word';
                        s.style.animationDelay = (0.12 + urutan * 0.09) + 's';
                        s.textContent = kata;
                        urutan++;
                        frag.appendChild(s);
                    });
                    anak.parentNode.replaceChild(frag, anak);
                } else if (anak.nodeType === 1) {
                    /* bagian yang disorot dianimasikan utuh + efek kilau */
                    anak.classList.add('lp-word');
                    anak.style.animationDelay = (0.12 + urutan * 0.09) + 's, ' + (1.4 + urutan * 0.09) + 's';
                    anak.style.animationName = 'lpWordIn, lpShine';
                    anak.style.animationDuration = '.8s, 7s';
                    anak.style.animationIterationCount = '1, infinite';
                    anak.style.animationFillMode = 'forwards, none';
                    anak.style.animationTimingFunction = 'cubic-bezier(.2,.7,.2,1), ease-in-out';
                    urutan++;
                }
            });
        }

        pecah(judul);
    } else if (judul) {
        
    }

    /* ---------- muncul bertahap di dalam grid ---------- */
    var grupGrid = [
        '.lp2-bento > *',
        '.lp2-steps > .lp2-step',
        '.division-grid > *',
        '.process-grid > .process-item',
        '.benefit-grid > *',
        '.alumni-grid > *',
        '.faq-list > *',
    ];

    var semua = [];

    grupGrid.forEach(function (sel) {
        document.querySelectorAll(sel).forEach(function (el, i) {
            el.classList.remove('lp-reveal');
            el.classList.add('lp-stagger');
            el.style.setProperty('--lp-delay', (Math.min(i, 6) * 0.08) + 's');
            semua.push(el);
        });
    });

    /* ---------- angka statistik menghitung naik ---------- */
    function hitung(el) {
        var target = parseInt((el.textContent || '').replace(/\D/g, ''), 10);
        if (!target || kurangiGerak) {
            return;
        }
        var mulai = null;
        var durasi = 1200;
        function langkah(t) {
            if (!mulai) { mulai = t; }
            var p = Math.min((t - mulai) / durasi, 1);
            var mudah = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * mudah).toLocaleString('id-ID');
            if (p < 1) { requestAnimationFrame(langkah); }
        }
        requestAnimationFrame(langkah);
    }

    if ('IntersectionObserver' in window && !kurangiGerak) {
        var pengamat = new IntersectionObserver(function (entri) {
            entri.forEach(function (e) {
                if (!e.isIntersecting) {
                    return;
                }
                var el = e.target;
                el.classList.add('lp-in');
                /* lepas kelas animasi masuk agar efek hover kartu tetap jalan */
                setTimeout(function () {
                    el.classList.remove('lp-stagger', 'lp-in');
                    el.style.removeProperty('--lp-delay');
                }, 1400);
                var angka = el.querySelector('.stat-number');
                if (angka) { hitung(angka); }
                pengamat.unobserve(e.target);
            });
        }, { rootMargin: '0px 0px -10% 0px', threshold: .15 });

        semua.forEach(function (el) { pengamat.observe(el); });

        var alur = document.querySelector('.lp2-steps');
        if (alur) {
            new IntersectionObserver(function (entri, obs) {
                entri.forEach(function (e) {
                    if (e.isIntersecting) {
                        alur.classList.add('lp-line-on');
                        obs.disconnect();
                    }
                });
            }, { threshold: .35 }).observe(alur);
        }
    } else {
        semua.forEach(function (el) { el.classList.add('lp-in'); });
        var alurStatis = document.querySelector('.lp2-steps');
        if (alurStatis) { alurStatis.classList.add('lp-line-on'); }
    }
})();
</script>
