<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('kode') · @yield('judul') — Portal Magang Diskominfo Grobogan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-grobogan.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: Inter, system-ui, sans-serif;
            color: #0F172A;
            background: #EEF3FA;
        }
        .kartu {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            width: min(640px, 100%);
            padding: 40px 36px 36px;
            border-radius: 28px;
            color: #FFFFFF;
            text-align: center;
            background: #0B3A78;
            box-shadow: 0 30px 60px -36px rgba(11, 58, 120, .8);
        }
        .kartu img.latar {
            position: absolute; inset: 0; z-index: -2;
            width: 100%; height: 100%; object-fit: cover;
        }
        .kartu::before {
            content: ""; position: absolute; inset: 0; z-index: -1;
            background: linear-gradient(160deg, rgba(11, 58, 120, .95), rgba(23, 86, 194, .86) 60%, rgba(59, 130, 246, .8));
        }
        .logo { width: 56px; height: 56px; object-fit: contain; filter: drop-shadow(0 6px 12px rgba(0, 0, 0, .25)); }
        .kode {
            display: block;
            margin-top: 18px;
            font-size: clamp(64px, 14vw, 104px);
            font-weight: 700;
            line-height: 1;
            letter-spacing: -.05em;
            background: linear-gradient(180deg, #FFFFFF, #BFDBFE);
            -webkit-background-clip: text; background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        h1 { margin: 10px 0 0; font-size: 22px; font-weight: 700; letter-spacing: -.02em; }
        p { max-width: 460px; margin: 10px auto 0; color: rgba(255, 255, 255, .82); font-size: 14.5px; line-height: 1.7; }
        .aksi { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 26px; }
        .aksi a {
            display: inline-flex; align-items: center; gap: 8px;
            height: 46px; padding: 0 20px; border-radius: 999px;
            font-size: 14px; font-weight: 600; text-decoration: none;
            transition: transform .2s ease, background .2s ease;
        }
        .aksi a:hover { transform: translateY(-2px); }
        .utama { background: #FFFFFF; color: #0F3D7A; }
        .kedua { border: 1px solid rgba(255, 255, 255, .35); background: rgba(255, 255, 255, .1); color: #FFFFFF; }
        .catatan { margin-top: 22px; color: rgba(255, 255, 255, .6); font-size: 12px; }
    </style>
</head>
<body>
    <main class="kartu">
        <img class="latar" src="{{ asset('images/kantor-diskominfo.jpg') }}" alt="" aria-hidden="true">
        <img class="logo" src="{{ asset('images/logo-grobogan.png') }}" alt="Logo Kabupaten Grobogan">
        <span class="kode">@yield('kode')</span>
        <h1>@yield('judul')</h1>
        <p>@yield('pesan')</p>

        <div class="aksi">
            <a href="javascript:history.back()" class="kedua">← Kembali</a>
            @auth
                <a href="{{ auth()->user()->role === 'admin' ? url('/admin/dashboard') : url('/mahasiswa/dashboard') }}" class="utama">Ke Dashboard</a>
            @else
                <a href="{{ url('/') }}" class="utama">Ke Beranda</a>
            @endauth
        </div>

        <div class="catatan">Portal Magang · Dinas Komunikasi dan Informatika Kabupaten Grobogan</div>
    </main>
</body>
</html>
