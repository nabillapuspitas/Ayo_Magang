{{--
    HERO LANDING PAGE
    Langit biru + judul di tengah + deretan kartu melengkung 3D
    yang berputar sendiri dan bisa digeser (mouse / sentuh).
--}}
@php
    $kartuDivisi = $divisions->take(4);
    $ikonCek = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>';
    $svg = fn ($d) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">' . $d . '</svg>';
    $kartuInfo = [
        ['chip' => 'Penempatan', 'judul' => 'Sesuai jurusanmu', 'ket' => 'Ditempatkan otomatis ke bidang yang cocok.',
         'ikon' => $svg('<path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c3 2 9 2 12 0v-5.5"/>')],
        ['chip' => 'Status', 'judul' => 'Status real-time', 'ket' => 'Pantau setiap tahap dari akunmu.',
         'ikon' => $svg('<path d="M3 12h4l3-8 4 16 3-8h4"/>')],
        ['chip' => 'Notifikasi', 'judul' => 'WhatsApp & Email', 'ket' => 'Kabar penerimaan langsung ke HP.',
         'ikon' => $svg('<path d="M21 11.5a8.4 8.4 0 0 1-12.3 7.4L3 21l2.1-5.6A8.4 8.4 0 1 1 21 11.5Z"/><path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01"/>')],
        ['chip' => 'Dokumen', 'judul' => 'Surat & sertifikat', 'ket' => 'Dokumen resmi, unduh dalam PDF.',
         'ikon' => $svg('<circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 7 5-3 5 3-1.5-7"/>')],
    ];
@endphp

<style>
    .lp-sky {
        position: relative;
        margin: 10px 14px 0;
        padding: 74px 0 34px;
        border-radius: 28px;
        overflow: hidden;
        isolation: isolate;
        color: #FFFFFF;
        background:
            radial-gradient(120% 70% at 50% 0%, rgba(255, 255, 255, .14), transparent 60%),
            linear-gradient(180deg, #0B3A78 0%, #1756C2 38%, #3B82F6 68%, #93C5FD 90%, #DBEAFE 100%);
    }

    /* foto gedung kantor sebagai latar, diberi lapisan biru */
    .lp-sky-photo {
        position: absolute;
        inset: 0;
        z-index: -3;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: 50% 42%;
        animation: lpKenBurns 30s ease-in-out infinite alternate;
    }

    .lp-sky-tint {
        position: absolute;
        inset: 0;
        z-index: -2;
        background:
            radial-gradient(70% 55% at 50% 30%, rgba(11, 58, 120, .55), transparent 75%),
            linear-gradient(180deg,
                rgba(11, 58, 120, .80) 0%,
                rgba(23, 86, 194, .74) 38%,
                rgba(37, 99, 235, .82) 62%,
                rgba(96, 165, 250, .94) 82%,
                #DBEAFE 100%);
    }

    @keyframes lpKenBurns {
        from { transform: scale(1.04); }
        to { transform: scale(1.14) translate(-1.5%, -1%); }
    }

    /* awan lembut */
    .lp-cloud {
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        background: radial-gradient(closest-side, rgba(255, 255, 255, .95), rgba(255, 255, 255, .55) 55%, transparent);
        filter: blur(18px);
        pointer-events: none;
        animation: lpCloud 60s linear infinite alternate;
    }

    .lp-cloud.c1 { width: 520px; height: 150px; left: -120px; bottom: 40px; opacity: .75; }
    .lp-cloud.c2 { width: 640px; height: 170px; right: -160px; bottom: 10px; opacity: .8; animation-duration: 80s; }
    .lp-cloud.c3 { width: 420px; height: 120px; left: 35%; bottom: -40px; opacity: .9; animation-duration: 70s; }
    .lp-cloud.c4 { width: 300px; height: 90px; right: 12%; top: 120px; opacity: .22; animation-duration: 90s; }
    .lp-cloud.c5 { width: 260px; height: 80px; left: 8%; top: 200px; opacity: .18; animation-duration: 75s; }

    @keyframes lpCloud {
        to { transform: translateX(80px); }
    }

    .lp-sky-head {
        position: relative;
        max-width: 760px;
        margin: 0 auto;
        padding: 0 24px;
        text-align: center;
    }

    .lp-sky-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px 6px 8px;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 999px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(8px);
        font-size: 13px;
        font-weight: 600;
        letter-spacing: .02em;
    }

    .lp-sky-badge i {
        position: relative;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #4ADE80;
        color: #4ADE80;
    }

    .lp-sky-badge.tutup i { background: #F87171; box-shadow: 0 0 0 4px rgba(248, 113, 113, .25); }
    .lp-sky-badge.tutup i::after { display: none; }
    .lp-sky-tutup { max-width: 520px; margin: 12px auto 0; padding: 10px 16px; border-radius: 14px; background: rgba(15, 23, 42, .28); border: 1px solid rgba(255, 255, 255, .25); color: #FFFFFF; font-size: 13.5px; line-height: 1.5; }

    .lp-sky-badge i::after {
        content: "";
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        border: 2px solid currentColor;
        animation: lpPing 2.4s ease-out infinite;
    }

    .lp-sky-title {
        text-shadow: 0 2px 24px rgba(8, 30, 70, .35);
        margin: 20px 0 0;
        color: #FFFFFF !important;
        font-size: clamp(34px, 5vw, 56px) !important;
        font-weight: 700 !important;
        line-height: 1.1 !important;
        letter-spacing: -.03em !important;
    }

    .lp-sky-title em {
        font-style: normal;
        background: linear-gradient(100deg, #DBEAFE 0%, #FFFFFF 40%, #93C5FD 60%, #DBEAFE 100%);
        background-size: 220% 100%;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .lp-sky-desc {
        text-shadow: 0 1px 12px rgba(8, 30, 70, .35);
        max-width: 560px;
        margin: 18px auto 0;
        color: rgba(255, 255, 255, .84);
        font-size: 16px;
        line-height: 1.7;
    }

    .lp-sky-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        margin-top: 28px;
    }

    .lp-sky-btn {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 22px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: transform .25s ease, box-shadow .25s ease, background .25s ease;
    }

    .lp-sky-btn.primary {
        padding-right: 8px;
        background: #FFFFFF;
        color: #0F3D7A;
        box-shadow: 0 10px 28px rgba(8, 30, 70, .28);
    }

    .lp-sky-btn.primary b {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #2563EB;
        color: #FFFFFF;
        transition: transform .25s ease;
    }

    .lp-sky-btn.primary:hover b { transform: rotate(-45deg); }

    .lp-sky-btn.ghost {
        border: 1px solid rgba(255, 255, 255, .35);
        background: rgba(255, 255, 255, .1);
        color: #FFFFFF;
        backdrop-filter: blur(8px);
    }

    .lp-sky-btn:hover { transform: translateY(-2px); }
    .lp-sky-btn.ghost:hover { background: rgba(255, 255, 255, .2); }

    .lp-sky-btn::after {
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

    .lp-sky-btn:hover::after { animation: lpSweep .8s ease; }

    /* ---------- cincin kartu 3D ---------- */
    .lp-orbit {
        position: relative;
        height: 300px;
        margin-top: 34px;
        perspective: 1100px;
        cursor: grab;
        touch-action: pan-y;
        user-select: none;
        -webkit-user-select: none;
    }

    .lp-orbit.is-dragging { cursor: grabbing; }

    .lp-orbit-card {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 190px;
        height: 210px;
        margin: -105px 0 0 -95px;
        padding: 16px;
        border-radius: 18px;
        background: #FFFFFF;
        color: #0F172A;
        box-shadow: 0 24px 50px -20px rgba(8, 30, 70, .45), 0 0 0 1px rgba(255, 255, 255, .6);
        backface-visibility: hidden;
        will-change: transform, opacity;
        transition: box-shadow .3s ease;
        overflow: hidden;
    }

    .lp-orbit-card.dark {
        background: linear-gradient(160deg, #0F3D7A, #1D4ED8);
        color: #FFFFFF;
    }

    .lp-orbit-card.glass {
        background: linear-gradient(160deg, rgba(37, 99, 235, .75), rgba(15, 61, 122, .7));
        border: 1px solid rgba(255, 255, 255, .4);
        backdrop-filter: blur(10px);
        color: #FFFFFF;
    }

    .lp-oc-kicker {
        display: block;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
        opacity: .6;
    }

    .lp-oc-big {
        display: block;
        margin-top: 6px;
        font-size: 30px;
        font-weight: 700;
        letter-spacing: -.02em;
        line-height: 1.1;
    }

    .lp-oc-text {
        margin: 6px 0 0;
        font-size: 12.5px;
        line-height: 1.5;
        opacity: .75;
    }

    .lp-oc-title {
        margin: 10px 0 0;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.35;
    }

    .lp-oc-icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #EFF6FF;
        color: #2563EB;
    }

    .lp-oc-icon svg { width: 18px; height: 18px; }
    .dark .lp-oc-icon, .glass .lp-oc-icon { background: rgba(255, 255, 255, .16); color: #FFFFFF; }

    .lp-oc-img {
        position: relative;
        height: 104px;
        margin: -16px -16px 0;
        overflow: hidden;
        background: linear-gradient(135deg, #DBEAFE, #EFF6FF);
        display: grid;
        place-items: center;
        color: #2563EB;
        font-size: 34px;
        font-weight: 700;
    }

    .lp-oc-img img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        max-width: none;
        object-fit: cover;
        object-position: center 35%;
    }

    /* kartu info: kepala biru dengan ikon, tinggi sama dengan foto divisi */
    .lp-oc-ikon-atas {
        background:
            radial-gradient(80% 90% at 85% 10%, rgba(255, 255, 255, .28), transparent 60%),
            linear-gradient(135deg, #1D4ED8, #3B82F6);
    }

    .lp-oc-ikon-atas span {
        width: 54px;
        height: 54px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        background: rgba(255, 255, 255, .18);
        border: 1px solid rgba(255, 255, 255, .35);
        color: #FFFFFF;
    }

    .lp-oc-ikon-atas svg { width: 26px; height: 26px; }

    .lp-oc-ket {
        margin: 4px 0 0;
        font-size: 11.5px;
        line-height: 1.45;
        color: #64748B;
    }

    .info .lp-oc-divisi-nama { -webkit-line-clamp: 1; flex-shrink: 0; }
    .lp-oc-divisi-nama { flex-shrink: 0; }

    /* kartu divisi: foto di atas, label + nama rapi di bawah */
    .lp-orbit-card.divisi { display: flex; flex-direction: column; }

    .lp-oc-divisi-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        padding-top: 10px;
        min-height: 0;
    }

    .lp-oc-chip {
        align-self: flex-start;
        padding: 3px 8px;
        border-radius: 999px;
        background: #EFF6FF;
        color: #1D4ED8;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .lp-oc-divisi-nama {
        margin: 6px 0 0;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.35;
        color: #0F172A;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .lp-oc-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 10px;
        padding: 4px 10px;
        border-radius: 999px;
        background: #ECFDF5;
        color: #047857;
        font-size: 11.5px;
        font-weight: 600;
    }

    .lp-oc-pill svg { width: 12px; height: 12px; }

    .lp-oc-steps { display: grid; gap: 8px; margin-top: 12px; }

    .lp-oc-step {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 500;
    }

    .lp-oc-step span {
        width: 18px;
        height: 18px;
        flex: none;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #2563EB;
        color: #FFFFFF;
    }

    .lp-oc-step span svg { width: 10px; height: 10px; }
    .lp-oc-step.todo span { background: #E2E8F0; }
    .lp-oc-step.todo { color: #94A3B8; }

    .lp-oc-chat {
        margin-top: 12px;
        padding: 9px 11px;
        border-radius: 4px 12px 12px 12px;
        background: #DCF8C6;
        color: #14532D;
        font-size: 12px;
        line-height: 1.45;
    }

    .lp-oc-chat small { display: block; margin-top: 4px; text-align: right; opacity: .6; font-size: 10px; }

    .lp-oc-bars {
        display: flex;
        align-items: flex-end;
        gap: 6px;
        height: 64px;
        margin-top: 14px;
    }

    .lp-oc-bars i {
        flex: 1;
        border-radius: 5px 5px 2px 2px;
        background: linear-gradient(180deg, #60A5FA, #2563EB);
        transform-origin: bottom;
        animation: lpBar 3.6s ease-in-out infinite;
    }

    .lp-oc-bars i:nth-child(2) { animation-delay: .3s; }
    .lp-oc-bars i:nth-child(3) { animation-delay: .6s; }
    .lp-oc-bars i:nth-child(4) { animation-delay: .9s; }
    .lp-oc-bars i:nth-child(5) { animation-delay: 1.2s; }
    .lp-oc-bars i:nth-child(6) { animation-delay: 1.5s; }

    @keyframes lpBar {
        0%, 100% { transform: scaleY(.75); }
        50% { transform: scaleY(1); }
    }

    .lp-oc-match {
        display: grid;
        gap: 6px;
        margin-top: 12px;
        font-size: 12px;
    }

    .lp-oc-match div {
        padding: 7px 10px;
        border-radius: 10px;
        background: rgba(255, 255, 255, .14);
    }

    .lp-oc-match .arrow { padding: 0; background: none; text-align: center; opacity: .7; }

    .lp-sky-foot {
        margin-top: 18px;
        text-align: center;
        color: #0F3D7A;
        font-size: 13px;
        font-weight: 500;
    }

    .lp-sky-foot b { font-weight: 700; }

    .lp-sky-hint {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-left: 10px;
        padding: 3px 10px;
        border-radius: 999px;
        background: rgba(255, 255, 255, .6);
        font-size: 12px;
    }

    @media (max-width: 720px) {
        .lp-sky { margin: 8px 8px 0; padding-top: 54px; border-radius: 22px; }
        .lp-orbit { height: 250px; }
        .lp-orbit-card { transform: scale(.85); }
    }

    @media (prefers-reduced-motion: reduce) {
        .lp-cloud, .lp-oc-bars i, .lp-sky-badge i::after, .lp-sky-photo { animation: none !important; }
    }
</style>

<section class="lp-sky" id="beranda">
    <img src="{{ asset('images/kantor-diskominfo.jpg') }}" alt="" class="lp-sky-photo" aria-hidden="true">
    <span class="lp-sky-tint" aria-hidden="true"></span>
    <span class="lp-cloud c1"></span>
    <span class="lp-cloud c2"></span>
    <span class="lp-cloud c3"></span>
    <span class="lp-cloud c4"></span>
    <span class="lp-cloud c5"></span>

    <div class="lp-sky-head">
        @if(\App\Models\Pengaturan::pendaftaranDibuka())
            <span class="lp-sky-badge lp-in-anim"><i></i>Pendaftaran Dibuka · Portal Magang Resmi Diskominfo Grobogan</span>
        @else
            <span class="lp-sky-badge lp-in-anim tutup"><i></i>Pendaftaran Sedang Ditutup</span>
            <p class="lp-sky-tutup lp-in-anim">{{ \App\Models\Pengaturan::nilai('pesan_pendaftaran_ditutup') }}</p>
        @endif

        <h1 class="lp-sky-title">
            Bangun Pengalaman,
            <em>Kembangkan Potensi.</em>
        </h1>

        <p class="lp-sky-desc lp-in-anim">
            Temukan kesempatan untuk belajar dan berkontribusi melalui program magang
            di Diskominfo Kabupaten Grobogan. Kamu akan ditempatkan di divisi yang
            sesuai dengan jurusanmu.
        </p>

        <div class="lp-sky-actions lp-in-anim">
            <a href="#divisi" class="lp-sky-btn ghost">Lihat Divisi</a>
            <a href="{{ url('/register') }}" class="lp-sky-btn primary">
                Daftar Magang Sekarang
                <b>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                </b>
            </a>
        </div>
    </div>

    <div class="lp-orbit" id="lpOrbit" aria-label="Sorotan program magang, geser untuk melihat">

        @foreach($kartuDivisi as $d)
            <div class="lp-orbit-card divisi">
                <div class="lp-oc-img">
                    @if($d->image)
                        <img src="{{ asset('storage/' . $d->image) }}" alt="" draggable="false">
                    @else
                        {{ mb_strtoupper(mb_substr(trim(preg_replace('/^Bidang\s+/i', '', $d->name)), 0, 1)) }}
                    @endif
                </div>
                <div class="lp-oc-divisi-body">
                    <span class="lp-oc-chip">{{ preg_match('/^Bidang\s/i', $d->name) ? 'Bidang' : 'Divisi' }}</span>
                    <p class="lp-oc-divisi-nama" title="{{ $d->name }}">{{ trim(preg_replace('/^Bidang\s+/i', '', $d->name)) }}</p>
                </div>
            </div>

            @if(isset($kartuInfo[$loop->index]))
                @php($info = $kartuInfo[$loop->index])
                <div class="lp-orbit-card divisi info">
                    <div class="lp-oc-img lp-oc-ikon-atas">
                        <span>{!! $info['ikon'] !!}</span>
                    </div>
                    <div class="lp-oc-divisi-body">
                        <span class="lp-oc-chip">{{ $info['chip'] }}</span>
                        <p class="lp-oc-divisi-nama">{{ $info['judul'] }}</p>
                        <p class="lp-oc-ket">{{ $info['ket'] }}</p>
                    </div>
                </div>
            @endif
        @endforeach

        {{-- sisa kartu info bila divisi kurang dari 4 --}}
        @foreach(array_slice($kartuInfo, $kartuDivisi->count()) as $info)
            <div class="lp-orbit-card divisi info">
                <div class="lp-oc-img lp-oc-ikon-atas">
                    <span>{!! $info['ikon'] !!}</span>
                </div>
                <div class="lp-oc-divisi-body">
                    <span class="lp-oc-chip">{{ $info['chip'] }}</span>
                    <p class="lp-oc-divisi-nama">{{ $info['judul'] }}</p>
                    <p class="lp-oc-ket">{{ $info['ket'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <p class="lp-sky-foot">
        <b>{{ number_format($totalPendaftar ?? 0, 0, ',', '.') }}</b> pendaftar · <b>{{ $divisiAktif ?? 0 }}</b> divisi aktif
        <span class="lp-sky-hint">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m15 6-6 6 6 6"/></svg>
            geser kartu
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m9 6 6 6-6 6"/></svg>
        </span>
    </p>
</section>

<script>
(function () {
    var orbit = document.getElementById('lpOrbit');
    if (!orbit) { return; }

    var asli = Array.prototype.slice.call(orbit.querySelectorAll('.lp-orbit-card'));
    var kartu = asli.slice();
    var kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var JARAK = 212;          // jarak antar kartu di sepanjang lengkungan (px)
    var BATAS = 64;           // sudut terjauh yang masih terlihat (derajat)

    function jari() {
        return Math.max(520, Math.min(880, orbit.clientWidth * 0.58));
    }

    /* gandakan kartu bila terlalu sedikit agar lengkungan selalu penuh */
    while (kartu.length * JARAK < 2.5 * jari() && asli.length) {
        asli.forEach(function (el) {
            var c = el.cloneNode(true);
            c.setAttribute('aria-hidden', 'true');
            orbit.appendChild(c);
            kartu.push(c);
        });
    }

    var geser = 0;            // posisi di sepanjang lengkungan (px)
    var kecepatan = 0;
    var LAJU = kurangiGerak ? 0 : 0.45;
    var otomatis = LAJU;
    var seret = false, xAwal = 0, geserAwal = 0, xTerakhir = 0, tTerakhir = 0;
    var berhenti = false;

    function gambar() {
        var R = jari();
        var L = kartu.length * JARAK;
        var skala = orbit.clientWidth < 720 ? 0.8 : 1;
        kartu.forEach(function (el, i) {
            var p = (((i * JARAK + geser) % L) + L) % L - L / 2;
            var a = (p / R) * 180 / Math.PI;
            var jauh = Math.abs(a);
            if (jauh > BATAS) {
                el.style.visibility = 'hidden';
                return;
            }
            el.style.visibility = 'visible';
            el.style.opacity = String(Math.min(1, (BATAS - jauh) / 14));
            el.style.zIndex = String(100 + Math.round(jauh));
            el.style.transform =
                'translateZ(' + (R * 0.8) + 'px) rotateY(' + (-a) + 'deg) translateZ(' + (-R) + 'px) scale(' + skala + ')';
        });
    }

    function putar() {
        if (!berhenti) {
            if (!seret) {
                geser += kecepatan - otomatis;
                kecepatan *= 0.95;
                if (Math.abs(kecepatan) < 0.01) { kecepatan = 0; }
            }
            gambar();
        }
        requestAnimationFrame(putar);
    }

    orbit.addEventListener('pointerdown', function (e) {
        seret = true;
        xAwal = xTerakhir = e.clientX;
        tTerakhir = performance.now();
        geserAwal = geser;
        kecepatan = 0;
        orbit.classList.add('is-dragging');
        orbit.setPointerCapture(e.pointerId);
    });

    orbit.addEventListener('pointermove', function (e) {
        if (!seret) { return; }
        var sekarang = performance.now();
        var dx = e.clientX - xTerakhir;
        var dt = Math.max(sekarang - tTerakhir, 1);
        geser = geserAwal + (e.clientX - xAwal);
        kecepatan = dx * (16 / dt);
        xTerakhir = e.clientX;
        tTerakhir = sekarang;
    });

    function lepas() {
        if (!seret) { return; }
        seret = false;
        kecepatan = Math.max(-40, Math.min(40, kecepatan));
        orbit.classList.remove('is-dragging');
    }

    orbit.addEventListener('pointerup', lepas);
    orbit.addEventListener('pointercancel', lepas);
    orbit.addEventListener('mouseenter', function () { otomatis = 0; });
    orbit.addEventListener('mouseleave', function () { otomatis = LAJU; });

    /* hemat baterai: berhenti saat hero tidak terlihat */
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (e) {
            berhenti = !e[0].isIntersecting;
        }).observe(orbit);
    }

    window.addEventListener('resize', gambar);
    gambar();
    requestAnimationFrame(putar);
})();
</script>
