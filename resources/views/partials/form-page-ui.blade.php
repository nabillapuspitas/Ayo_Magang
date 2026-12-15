{{--
    TAMPILAN HALAMAN FORMULIR (mis. Tambah / Edit Alumni)
    - banner langit dengan foto kantor
    - panduan langkah di samping (otomatis dari judul tiap kartu)
    - kartu bernomor, unggah foto dengan pratinjau, pilihan status berupa kartu
    - bilah tombol simpan yang menempel di bawah

    Pemakaian:
    @include('partials.form-page-ui', [
        'kicker' => 'Informasi Alumni',
        'judul' => 'Lengkapi data alumni baru',
        'deskripsi' => '...',
        'kembali' => route('...'),
        'kembaliLabel' => 'Informasi Alumni',
    ])
--}}
<style>
    /* ---------- tata letak ---------- */
    .alumni-form-page {
        max-width: 1180px !important;
        padding: 0 0 110px !important;
    }

    .alumni-form-page > .page-header { display: none !important; }

    .fp-layout {
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        gap: 22px;
        align-items: start;
    }

    /* ---------- banner ---------- */
    .fp-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 22px;
        padding: 26px 30px;
        border-radius: 26px;
        color: #FFFFFF;
        background: #0B3A78;
        box-shadow: 0 26px 50px -34px rgba(11, 58, 120, .7);
    }

    .fp-hero-photo {
        position: absolute;
        inset: 0;
        z-index: -3;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: 50% 40%;
    }

    .fp-hero-tint {
        position: absolute;
        inset: 0;
        z-index: -2;
        background: linear-gradient(110deg, rgba(11, 58, 120, .94) 0%, rgba(23, 86, 194, .84) 55%, rgba(59, 130, 246, .74) 100%);
    }

    .fp-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px 6px 8px;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 999px;
        background: rgba(255, 255, 255, .12);
        color: #FFFFFF !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        backdrop-filter: blur(8px);
        transition: background .25s ease, transform .25s ease;
    }

    .fp-back svg { width: 16px; height: 16px; }
    .fp-back:hover { background: rgba(255, 255, 255, .22); transform: translateX(-2px); }

    .fp-kicker {
        display: block;
        margin-top: 18px;
        color: rgba(255, 255, 255, .72);
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .fp-title {
        margin: 6px 0 0 !important;
        color: #FFFFFF !important;
        font-size: clamp(22px, 2.4vw, 28px) !important;
        font-weight: 700 !important;
        letter-spacing: -.02em !important;
    }

    .fp-desc {
        max-width: 560px;
        margin: 6px 0 0;
        color: rgba(255, 255, 255, .8);
        font-size: 14px;
        line-height: 1.6;
    }

    .fp-hero-meter {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px 12px 12px;
        border: 1px solid rgba(255, 255, 255, .26);
        border-radius: 20px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(12px);
        flex: none;
    }

    .fp-hero-meter strong { display: block; font-size: 15px; }
    .fp-hero-meter small { color: rgba(255, 255, 255, .72); font-size: 12px; }

    /* ---------- panduan langkah ---------- */
    .fp-aside {
        position: sticky;
        top: 96px;
        padding: 18px;
        border: 1px solid #E6EBF3;
        border-radius: 22px;
        background: #FFFFFF;
    }

    .fp-aside-title {
        margin: 0 0 12px;
        color: #64748B;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .fp-steps {
        position: relative;
        display: grid;
        gap: 4px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .fp-steps a {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 9px 10px;
        border-radius: 14px;
        color: #475569 !important;
        font-size: 13.5px;
        font-weight: 500;
        text-decoration: none !important;
        transition: background .2s ease, color .2s ease;
    }

    .fp-steps a:hover { background: #F6F9FE; }

    .fp-steps a.aktif {
        background: #EFF6FF;
        color: #0F172A !important;
        font-weight: 600;
    }

    .fp-step-no {
        width: 28px;
        height: 28px;
        flex: none;
        display: grid;
        place-items: center;
        border: 1.5px solid #CBD5E1;
        border-radius: 50%;
        color: #64748B;
        font-size: 12px;
        font-weight: 700;
        transition: all .25s ease;
    }

    .fp-steps a.aktif .fp-step-no { border-color: #2563EB; color: #2563EB; }

    .fp-steps a.selesai .fp-step-no {
        border-color: transparent;
        background: linear-gradient(135deg, #0B3A78, #2563EB);
        color: #FFFFFF;
    }

    .fp-aside-tip {
        display: flex;
        gap: 10px;
        margin-top: 14px;
        padding: 12px;
        border-radius: 16px;
        background: #F6F9FE;
        color: #475569;
        font-size: 12.5px;
        line-height: 1.55;
    }

    .fp-aside-tip svg { width: 18px; height: 18px; flex: none; color: #2563EB; }

    /* ---------- kartu formulir bernomor ---------- */
    .alumni-form-page .form-card {
        position: relative;
        margin-bottom: 18px !important;
        padding: 26px 26px 26px 26px !important;
        border: 1px solid #E6EBF3 !important;
        border-radius: 24px !important;
        box-shadow: none !important;
        scroll-margin-top: 96px;
        transition: border-color .3s ease, box-shadow .3s ease;
    }

    .alumni-form-page .form-card:focus-within {
        border-color: #BFDBFE !important;
        box-shadow: 0 20px 40px -30px rgba(37, 99, 235, .55) !important;
    }

    .alumni-form-page .section-heading {
        display: grid !important;
        grid-template-columns: 44px 1fr;
        column-gap: 14px;
        align-items: center;
        margin-bottom: 22px !important;
        padding-bottom: 18px;
        border-bottom: 1px dashed #E2E8F0;
    }

    .alumni-form-page .section-heading::before {
        content: attr(data-no);
        grid-row: span 2;
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563EB, #60A5FA);
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 700;
        box-shadow: 0 10px 20px -10px rgba(37, 99, 235, .7);
    }

    .alumni-form-page .section-heading h2 {
        margin: 0 !important;
        font-size: 17px !important;
        font-weight: 700 !important;
        letter-spacing: -.01em !important;
    }

    .alumni-form-page .section-heading h2::before { display: none !important; }

    .alumni-form-page .section-heading p {
        margin: 3px 0 0 !important;
        color: #64748B !important;
        font-size: 13px !important;
    }

    .alumni-form-page .form-group label { font-weight: 600 !important; }

    .alumni-form-page :is(.form-group input:not([type="radio"]):not([type="file"]), .form-group select, .form-group textarea) {
        border-color: #E2E8F0 !important;
        border-radius: 14px !important;
        background-color: #F8FAFC !important;
    }

    .alumni-form-page :is(.form-group input, .form-group select, .form-group textarea):focus {
        background-color: #FFFFFF !important;
        border-color: #2563EB !important;
    }

    /* ---------- unggah foto ---------- */
    .fp-drop {
        position: relative;
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        border: 1.5px dashed #BFDBFE;
        border-radius: 18px;
        background: #F6F9FE;
        cursor: pointer;
        transition: border-color .25s ease, background .25s ease;
    }

    .fp-drop:hover, .fp-drop.is-over { border-color: #2563EB; background: #EFF6FF; }

    .fp-drop input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
    }

    .fp-drop-preview {
        width: 64px;
        height: 64px;
        flex: none;
        display: grid;
        place-items: center;
        overflow: hidden;
        border-radius: 16px;
        background: #FFFFFF;
        color: #2563EB;
        box-shadow: 0 8px 18px -12px rgba(15, 61, 122, .5);
    }

    .fp-drop-preview svg { width: 26px; height: 26px; }
    .fp-drop-preview img { width: 100%; height: 100%; object-fit: cover; }

    .fp-drop strong { display: block; color: #0F172A; font-size: 14px; }
    .fp-drop small { color: #64748B; font-size: 12px; }

    /* ---------- pilihan status berupa kartu ---------- */
    .alumni-form-page .status-option {
        position: relative;
        padding: 18px !important;
        border: 1.5px solid #E6EBF3 !important;
        border-radius: 18px !important;
        transition: border-color .25s ease, background .25s ease, box-shadow .25s ease !important;
    }

    .alumni-form-page .status-option:has(input:checked) {
        border-color: #2563EB !important;
        background: #EFF6FF !important;
        box-shadow: 0 14px 28px -22px rgba(37, 99, 235, .8);
    }

    .alumni-form-page .status-option input { accent-color: #2563EB; }

    /* ---------- bilah tombol menempel di bawah ---------- */
    .alumni-form-page .form-actions {
        position: sticky;
        bottom: 16px;
        z-index: 20;
        align-items: center;
        margin-top: 8px;
        padding: 12px 12px 12px 20px !important;
        border: 1px solid #E6EBF3;
        border-radius: 999px;
        background: rgba(255, 255, 255, .9);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        box-shadow: 0 20px 40px -24px rgba(15, 23, 42, .35);
    }

    .fp-actions-note {
        margin-right: auto;
        color: #64748B;
        font-size: 13px;
    }

    .fp-actions-note b { color: #0F172A; }

    .alumni-form-page .form-actions .btn {
        min-height: 44px !important;
        border-radius: 999px !important;
        padding: 0 22px !important;
    }

    .alumni-form-page .form-actions .btn-primary {
        background: linear-gradient(135deg, #0B3A78, #1D4ED8) !important;
        border-color: transparent !important;
    }

    @media (max-width: 1024px) {
        .fp-layout { grid-template-columns: 1fr; }
        .fp-aside { display: none; }
    }

    @media (max-width: 680px) {
        .fp-hero { flex-direction: column; align-items: flex-start; padding: 22px 20px; }
        .alumni-form-page .form-actions {
            bottom: 10px;
            flex-direction: row !important;
            gap: 8px !important;
            padding: 8px !important;
            border-radius: 999px;
        }
        .alumni-form-page .form-actions .btn { width: auto !important; flex: 1; padding: 0 14px !important; }
        .alumni-form-page .form-actions .btn-secondary { flex: 0 0 auto; }
        .fp-actions-note { display: none; }
    }
</style>

<section class="fp-hero">
    <img src="{{ asset('images/kantor-diskominfo.jpg') }}" alt="" class="fp-hero-photo" aria-hidden="true">
    <span class="fp-hero-tint" aria-hidden="true"></span>
    <span class="pd-cloud a"></span>

    <div class="fp-hero-inner">
        <a href="{{ $kembali }}" class="fp-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            {{ $kembaliLabel }}
        </a>

        <span class="fp-kicker">{{ $kicker }}</span>
        <h2 class="fp-title">{{ $judul }}</h2>
        <p class="fp-desc">{{ $deskripsi }}</p>
    </div>

    <div class="fp-hero-meter" aria-hidden="true">
        <div class="pd-ring" id="fpRing" style="--p: 0"><span id="fpRingText">0%</span></div>
        <div>
            <strong id="fpMeterTitle">Mulai mengisi</strong>
            <small>Kolom wajib terisi</small>
        </div>
    </div>
</section>


<script>
document.addEventListener('DOMContentLoaded', function () {
    var halaman = document.querySelector('.alumni-form-page');
    if (!halaman) { return; }

    var form = halaman.querySelector('form');
    var kartu = Array.prototype.slice.call(halaman.querySelectorAll('.form-card'));
    var daftar = document.getElementById('fpSteps');

    /* nomor kartu + daftar langkah otomatis dari judul */
    kartu.forEach(function (k, i) {
        var no = String(i + 1).padStart(2, '0');
        k.id = k.id || 'fp-bagian-' + (i + 1);
        var kepala = k.querySelector('.section-heading');
        if (kepala) { kepala.setAttribute('data-no', no); }
        if (daftar) {
            var judul = k.querySelector('.section-heading h2');
            var li = document.createElement('li');
            li.innerHTML = '<a href="#' + k.id + '"><span class="fp-step-no">' + (i + 1) + '</span><span></span></a>';
            li.querySelector('span:last-child').textContent = judul ? judul.textContent.trim() : 'Bagian ' + (i + 1);
            daftar.appendChild(li);
        }
    });

    /* unggah foto: kotak drop + pratinjau */
    halaman.querySelectorAll('input[type="file"]').forEach(function (input) {
        if (input.closest('.fp-drop')) { return; }
        var kotak = document.createElement('label');
        kotak.className = 'fp-drop';
        kotak.innerHTML =
            '<span class="fp-drop-preview"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/></svg></span>' +
            '<span><strong>Klik atau seret foto ke sini</strong><small>JPG, PNG, atau WEBP</small></span>';
        input.parentNode.insertBefore(kotak, input);
        kotak.appendChild(input);

        var pratinjau = kotak.querySelector('.fp-drop-preview');
        var teks = kotak.querySelector('strong');
        input.addEventListener('change', function () {
            var f = input.files && input.files[0];
            if (!f) { return; }
            teks.textContent = f.name;
            if (/^image\//.test(f.type)) {
                var r = new FileReader();
                r.onload = function (e) { pratinjau.innerHTML = '<img alt="" src="' + e.target.result + '">'; };
                r.readAsDataURL(f);
            }
        });
        ['dragenter', 'dragover'].forEach(function (ev) { kotak.addEventListener(ev, function () { kotak.classList.add('is-over'); }); });
        ['dragleave', 'drop'].forEach(function (ev) { kotak.addEventListener(ev, function () { kotak.classList.remove('is-over'); }); });
    });

    /* progres kolom wajib + tanda langkah selesai */
    var ring = document.getElementById('fpRing');
    var ringText = document.getElementById('fpRingText');
    var judulMeter = document.getElementById('fpMeterTitle');
    var catatan = document.getElementById('fpActionsNote');

    function terisi(el) {
        if (el.type === 'radio' || el.type === 'checkbox') {
            return !!form.querySelector('[name="' + el.name + '"]:checked');
        }
        return String(el.value || '').trim() !== '';
    }

    function hitung() {
        var wajib = Array.prototype.slice.call(form.querySelectorAll('[required]'));
        var unik = [];
        wajib.forEach(function (el) {
            var kunci = el.type === 'radio' ? 'r:' + el.name : el;
            if (unik.indexOf(kunci) === -1) { unik.push(kunci); }
        });
        var total = unik.length;
        var isi = unik.filter(function (k) {
            var el = typeof k === 'string' ? form.querySelector('[name="' + k.slice(2) + '"]') : k;
            return terisi(el);
        }).length;
        var persen = total ? Math.round((isi / total) * 100) : 100;

        if (ring) { ring.style.setProperty('--p', persen); }
        if (ringText) { ringText.textContent = persen + '%'; }
        if (judulMeter) { judulMeter.textContent = persen === 100 ? 'Siap disimpan' : (isi + ' dari ' + total + ' terisi'); }
        if (catatan) {
            catatan.innerHTML = persen === 100
                ? '<b>Semua kolom wajib sudah terisi.</b>'
                : 'Masih ada <b>' + (total - isi) + ' kolom wajib</b> yang belum diisi.';
        }

        kartu.forEach(function (k) {
            var tautan = daftar && daftar.querySelector('a[href="#' + k.id + '"]');
            if (!tautan) { return; }
            var adaIsi = Array.prototype.slice.call(k.querySelectorAll('input:not([type="hidden"]), select, textarea')).some(terisi);
            var wajibKartu = Array.prototype.slice.call(k.querySelectorAll('[required]'));
            var lengkap = wajibKartu.length ? wajibKartu.every(terisi) : adaIsi;
            tautan.classList.toggle('selesai', lengkap);
        });
    }

    form.addEventListener('input', hitung);
    form.addEventListener('change', hitung);
    hitung();

    /* sorot langkah yang sedang dilihat */
    if ('IntersectionObserver' in window && daftar) {
        var obs = new IntersectionObserver(function (entri) {
            entri.forEach(function (e) {
                if (!e.isIntersecting) { return; }
                daftar.querySelectorAll('a').forEach(function (a) {
                    a.classList.toggle('aktif', a.getAttribute('href') === '#' + e.target.id);
                });
            });
        }, { rootMargin: '-40% 0px -50% 0px' });
        kartu.forEach(function (k) { obs.observe(k); });
    }
});
</script>
