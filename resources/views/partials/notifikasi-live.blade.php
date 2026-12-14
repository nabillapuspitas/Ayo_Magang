{{--
    NOTIFIKASI POP-UP SEPERTI WHATSAPP
    - Mengecek notifikasi baru setiap 15 detik.
    - Notifikasi baru muncul sebagai pop-up di pojok kanan bawah + bunyi pendek.
    - Jika diizinkan, juga muncul sebagai notifikasi desktop browser
      (tetap muncul walau tab sedang tidak dibuka).
    - Angka notifikasi belum dibaca tampil di ikon lonceng.
--}}
@auth
<div class="live-toasts" id="liveToasts" aria-live="polite" aria-atomic="false"></div>

<div class="live-panel" id="livePanel" hidden role="dialog" aria-label="Notifikasi terbaru">
    <div class="live-panel-head">
        <strong>Notifikasi</strong>
        <span id="livePanelCount"></span>
    </div>
    <div class="live-panel-list" id="livePanelList"></div>
    <a class="live-panel-all" id="livePanelAll" href="#">Lihat semua notifikasi</a>
</div>

<div class="live-permission" id="livePermission" hidden>
    <div class="live-permission-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
    </div>
    <div class="live-permission-body">
        <strong>Aktifkan notifikasi pop-up?</strong>
        <span>Dapat pemberitahuan langsung seperti WhatsApp saat ada kabar baru, walau tab ini sedang tidak dibuka.</span>
        <div class="live-permission-actions">
            <button type="button" class="live-btn live-btn-primary" id="livePermissionYes">Aktifkan</button>
            <button type="button" class="live-btn" id="livePermissionNo">Nanti saja</button>
        </div>
    </div>
</div>

<style>
    .live-toasts {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 3000;
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: min(380px, calc(100vw - 32px));
        pointer-events: none;
    }

    .live-toast {
        position: relative;
        display: flex;
        gap: 12px;
        padding: 14px 40px 14px 14px;
        border-radius: 16px;
        background: #FFFFFF;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .06), 0 16px 40px rgba(15, 23, 42, .16);
        color: #0F172A;
        text-decoration: none;
        pointer-events: auto;
        animation: liveIn .35s cubic-bezier(.2, .8, .2, 1);
        border-left: 4px solid #2563EB;
    }

    .live-toast.hide {
        animation: liveOut .3s ease forwards;
    }

    .live-toast-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: linear-gradient(135deg, #0F3D7A, #2563EB);
        color: #FFFFFF;
    }

    .live-toast-body {
        min-width: 0;
    }

    .live-toast-head {
        display: flex;
        align-items: baseline;
        gap: 8px;
    }

    .live-toast-title {
        overflow: hidden;
        font-size: 14px;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .live-toast-time {
        flex-shrink: 0;
        color: #64748B;
        font-size: 11px;
    }

    .live-toast-text {
        margin-top: 2px;
        color: #475569;
        font-size: 13px;
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .live-toast-close {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 26px;
        height: 26px;
        display: grid;
        place-items: center;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #94A3B8;
        cursor: pointer;
    }

    .live-toast-close:hover {
        background: #F1F5F9;
        color: #0F172A;
    }

    .live-permission {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 2999;
        display: flex;
        gap: 12px;
        width: min(380px, calc(100vw - 32px));
        padding: 16px;
        border-radius: 16px;
        background: #FFFFFF;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .06), 0 16px 40px rgba(15, 23, 42, .16);
        animation: liveIn .35s cubic-bezier(.2, .8, .2, 1);
    }

    .live-permission[hidden] {
        display: none;
    }

    .live-permission-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #EFF6FF;
        color: #2563EB;
    }

    .live-permission-body {
        display: grid;
        gap: 4px;
        font-size: 13px;
        color: #475569;
        line-height: 1.5;
    }

    .live-permission-body strong {
        color: #0F172A;
        font-size: 14px;
        font-weight: 600;
    }

    .live-permission-actions {
        display: flex;
        gap: 8px;
        margin-top: 8px;
    }

    .live-btn {
        height: 34px;
        padding: 0 14px;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        background: #FFFFFF;
        color: #334155;
        font: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .live-btn-primary {
        border-color: transparent;
        background: linear-gradient(135deg, #0F3D7A, #2563EB);
        color: #FFFFFF;
    }

    .notification-button {
        position: relative;
    }

    .live-count {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #FFFFFF;
        border-radius: 999px;
        background: #DC2626;
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
    }

    .live-count[hidden] {
        display: none;
    }

    .notification-button.live-has-unread .notification-dot {
        display: none;
    }

    .live-panel {
        position: fixed;
        top: 76px;
        right: 24px;
        z-index: 3001;
        width: min(380px, calc(100vw - 32px));
        overflow: hidden;
        border-radius: 16px;
        background: #FFFFFF;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .06), 0 20px 48px rgba(15, 23, 42, .18);
        animation: liveIn .2s ease;
    }

    .live-panel[hidden] {
        display: none;
    }

    .live-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border-bottom: 1px solid #EEF1F6;
        font-size: 14px;
    }

    .live-panel-head span {
        padding: 2px 9px;
        border-radius: 999px;
        background: #EFF6FF;
        color: #1D4ED8;
        font-size: 12px;
        font-weight: 600;
    }

    .live-panel-list {
        max-height: 360px;
        overflow-y: auto;
    }

    .live-panel-item {
        display: flex;
        gap: 10px;
        padding: 12px 16px;
        border-bottom: 1px solid #F1F5F9;
        color: #0F172A;
        text-decoration: none;
    }

    .live-panel-item:hover {
        background: #F8FAFF;
    }

    .live-panel-item .live-toast-icon {
        width: 34px;
        height: 34px;
    }

    .live-panel-empty {
        padding: 28px 16px;
        color: #64748B;
        font-size: 13px;
        text-align: center;
    }

    .live-panel-all {
        display: block;
        padding: 12px 16px;
        color: #2563EB;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
    }

    .live-panel-all:hover {
        background: #F8FAFF;
    }

    @keyframes liveIn {
        from { opacity: 0; transform: translateY(16px) scale(.98); }
        to { opacity: 1; transform: none; }
    }

    @keyframes liveOut {
        to { opacity: 0; transform: translateX(24px); }
    }

    @media (prefers-reduced-motion: reduce) {
        .live-toast,
        .live-permission {
            animation: none;
        }
    }
</style>

<script>
(function () {
    var URL_LIVE = @json(route('notifikasi.live'));
    var JEDA = 15000;
    var lastId = null;
    var judulAsli = document.title;
    var toasts = document.getElementById('liveToasts');
    var bel = document.querySelector('.notification-button');

    /* ---------- angka di ikon lonceng ---------- */
    var angka = null;

    if (bel) {
        angka = document.createElement('span');
        angka.className = 'live-count';
        angka.hidden = true;
        bel.appendChild(angka);
    }

    function setAngka(n) {
        if (angka) {
            angka.hidden = n <= 0;
            angka.textContent = n > 99 ? '99+' : String(n);
            bel.classList.toggle('live-has-unread', n > 0);
        }
        document.title = n > 0 ? '(' + n + ') ' + judulAsli : judulAsli;
    }

    /* ---------- bunyi pendek dua nada (tanpa file suara) ---------- */
    var audioCtx = null;

    function bunyi() {
        try {
            audioCtx = audioCtx || new (window.AudioContext || window.webkitAudioContext)();
            [0, 0.13].forEach(function (mulai, i) {
                var osc = audioCtx.createOscillator();
                var gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.value = i === 0 ? 880 : 1175;
                gain.gain.setValueAtTime(0.0001, audioCtx.currentTime + mulai);
                gain.gain.exponentialRampToValueAtTime(0.12, audioCtx.currentTime + mulai + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + mulai + 0.18);
                osc.connect(gain).connect(audioCtx.destination);
                osc.start(audioCtx.currentTime + mulai);
                osc.stop(audioCtx.currentTime + mulai + 0.2);
            });
        } catch (e) { /* browser memblokir suara sebelum ada interaksi */ }
    }

    /* ---------- pop-up di dalam halaman ---------- */
    function teks(el, isi) {
        el.textContent = isi;
        return el;
    }

    function tampilkanToast(item) {
        var a = document.createElement('a');
        a.className = 'live-toast';
        a.href = item.url;

        var ikon = document.createElement('span');
        ikon.className = 'live-toast-icon';
        ikon.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>';

        var badan = document.createElement('span');
        badan.className = 'live-toast-body';

        var kepala = document.createElement('span');
        kepala.className = 'live-toast-head';
        kepala.appendChild(teks(document.createElement('span'), item.title)).className = 'live-toast-title';
        kepala.appendChild(teks(document.createElement('span'), item.time)).className = 'live-toast-time';

        badan.appendChild(kepala);
        badan.appendChild(teks(document.createElement('span'), item.message)).className = 'live-toast-text';

        var tutup = document.createElement('button');
        tutup.type = 'button';
        tutup.className = 'live-toast-close';
        tutup.setAttribute('aria-label', 'Tutup');
        tutup.innerHTML = '&times;';
        tutup.addEventListener('click', function (e) {
            e.preventDefault();
            hilangkan(a);
        });

        a.appendChild(ikon);
        a.appendChild(badan);
        a.appendChild(tutup);
        toasts.appendChild(a);

        while (toasts.children.length > 3) {
            toasts.removeChild(toasts.firstChild);
        }

        setTimeout(function () { hilangkan(a); }, 8000);
    }

    function hilangkan(el) {
        if (!el.parentNode) {
            return;
        }
        el.classList.add('hide');
        setTimeout(function () { el.remove(); }, 300);
    }

    /* ---------- notifikasi desktop browser ---------- */
    function notifDesktop(item) {
        if (!('Notification' in window) || Notification.permission !== 'granted') {
            return;
        }
        try {
            var n = new Notification(item.title, {
                body: item.message,
                tag: 'ayo-magang-' + item.id,
                icon: @json(asset('favicon.ico')),
            });
            n.onclick = function () {
                window.focus();
                window.location.href = item.url;
                n.close();
            };
        } catch (e) { /* abaikan */ }
    }

    /* ---------- ambil data ---------- */
    /* ---------- notifikasi yang sudah pernah dimunculkan ---------- */
    function kunciDilihat(user) {
        return 'ayoMagangNotifDilihat:' + user;
    }

    function ambilDilihat(user) {
        try { return parseInt(localStorage.getItem(kunciDilihat(user)) || '0', 10); } catch (e) { return 0; }
    }

    function simpanDilihat(user, id) {
        try { localStorage.setItem(kunciDilihat(user), String(id)); } catch (e) { /* abaikan */ }
    }

    var dataTerakhir = null;

    function cek() {
        var url = URL_LIVE + (lastId !== null ? '?after=' + lastId : '');

        fetch(url, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (data) {
                if (!data) {
                    return;
                }

                setAngka(data.unread);
                dataTerakhir = data;

                var dilihat = ambilDilihat(data.user);

                /* tampilkan yang belum pernah dimunculkan, di halaman mana pun */
                var baru = data.items.filter(function (item) { return item.id > dilihat; });

                if (baru.length) {
                    baru.slice(0, 3).reverse().forEach(function (item) {
                        tampilkanToast(item);
                        if (document.hidden) {
                            notifDesktop(item);
                        }
                    });
                    bunyi();
                }

                simpanDilihat(data.user, Math.max(dilihat, data.latest_id || 0));
                lastId = Math.max(lastId || 0, data.latest_id || 0);
            })
            .catch(function () { /* koneksi putus, coba lagi nanti */ });
    }

    cek();
    setInterval(cek, JEDA);

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            cek();
        }
    });

    /* ---------- tawarkan izin notifikasi desktop sekali ---------- */
    var kotakIzin = document.getElementById('livePermission');
    var KUNCI = 'ayoMagangIzinNotif';

    function sudahDitanya() {
        try { return localStorage.getItem(KUNCI); } catch (e) { return '1'; }
    }

    function tandaiDitanya() {
        try { localStorage.setItem(KUNCI, '1'); } catch (e) { /* abaikan */ }
    }

    if ('Notification' in window && Notification.permission === 'default' && !sudahDitanya()) {
        setTimeout(function () { kotakIzin.hidden = false; }, 2500);
    }

    document.getElementById('livePermissionYes').addEventListener('click', function () {
        tandaiDitanya();
        kotakIzin.hidden = true;
        Notification.requestPermission().then(function (hasil) {
            if (hasil === 'granted') {
                tampilkanToast({
                    title: 'Notifikasi aktif',
                    message: 'Kamu akan menerima pemberitahuan pop-up saat ada kabar baru.',
                    time: 'baru saja',
                    url: '#',
                });
            }
        });
    });

    document.getElementById('livePermissionNo').addEventListener('click', function () {
        tandaiDitanya();
        kotakIzin.hidden = true;
    });

    /* ---------- panel daftar notifikasi saat lonceng diklik ---------- */
    var panel = document.getElementById('livePanel');
    var daftar = document.getElementById('livePanelList');

    function isiPanel(data) {
        daftar.innerHTML = '';
        document.getElementById('livePanelCount').textContent = data.unread + ' belum dibaca';
        document.getElementById('livePanelAll').href = data.all_url;

        if (!data.items.length) {
            daftar.appendChild(teks(document.createElement('div'), 'Tidak ada notifikasi baru.')).className = 'live-panel-empty';
            return;
        }

        data.items.forEach(function (item) {
            var a = document.createElement('a');
            a.className = 'live-panel-item';
            a.href = item.url;
            a.innerHTML = '<span class="live-toast-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="16" height="16"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg></span>';

            var badan = document.createElement('span');
            badan.className = 'live-toast-body';
            var kepala = document.createElement('span');
            kepala.className = 'live-toast-head';
            kepala.appendChild(teks(document.createElement('span'), item.title)).className = 'live-toast-title';
            kepala.appendChild(teks(document.createElement('span'), item.time)).className = 'live-toast-time';
            badan.appendChild(kepala);
            badan.appendChild(teks(document.createElement('span'), item.message)).className = 'live-toast-text';
            a.appendChild(badan);
            daftar.appendChild(a);
        });
    }

    if (bel) {
        bel.addEventListener('click', function (e) {
            e.preventDefault();

            if (!panel.hidden) {
                panel.hidden = true;
                return;
            }

            fetch(URL_LIVE, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (data) {
                    if (!data) {
                        window.location.href = bel.href;
                        return;
                    }
                    isiPanel(data);
                    panel.hidden = false;
                })
                .catch(function () { window.location.href = bel.href; });
        });

        document.addEventListener('click', function (e) {
            if (!panel.hidden && !panel.contains(e.target) && !bel.contains(e.target)) {
                panel.hidden = true;
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                panel.hidden = true;
            }
        });
    }
})();
</script>
@endauth
