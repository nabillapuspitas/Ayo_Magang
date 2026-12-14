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

    <style>
        :root {
            --blue: #2563eb;
            --blue-dark: #1e3a8a;
            --blue-soft: #eff6ff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --bg: #f6f9ff;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
            background: var(--bg);
            line-height: 1.6;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1180px, calc(100% - 40px));
            margin-inline: auto;
        }

        /* ---------- navbar (tetap terlihat saat digulir) ---------- */
        .navbar {
            position: -webkit-sticky;
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, .9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }

        .navbar-inner {
            min-height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: #fff;
            font-weight: 800;
        }

        .brand-text {
            display: block;
            font-size: 14px;
            font-weight: 800;
        }

        .brand-subtitle {
            display: block;
            color: var(--muted);
            font-size: 11px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: #fff;
            box-shadow: 0 9px 22px rgba(37, 99, 235, .2);
        }

        .btn-light {
            background: #fff;
            border-color: var(--border);
            color: #334155;
        }

        .btn-ghost {
            color: #334155;
        }

        .btn-ghost:hover {
            background: var(--blue-soft);
            color: var(--blue);
        }

        /* ---------- breadcrumb ---------- */
        .breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            padding: 22px 0 14px;
            color: var(--muted);
            font-size: 13px;
        }

        .breadcrumb a:hover {
            color: var(--blue);
        }

        .breadcrumb strong {
            color: var(--text);
            font-weight: 700;
        }

        /* ---------- hero ---------- */
        .hero {
            position: relative;
            overflow: hidden;
            min-height: 300px;
            display: flex;
            align-items: flex-end;
            border-radius: 24px;
            background: linear-gradient(135deg, #1e3a8a, #2563eb 60%, #3b82f6);
            color: #fff;
            box-shadow: 0 20px 50px rgba(30, 58, 138, .18);
        }

        .hero-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, .15) 0%, rgba(15, 23, 42, .82) 100%);
        }

        .hero-content {
            position: relative;
            padding: 36px;
            max-width: 780px;
        }

        .hero-category {
            display: inline-block;
            margin-bottom: 10px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .25);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .02em;
        }

        .hero-title {
            margin: 0;
            font-size: clamp(26px, 4vw, 38px);
            line-height: 1.2;
            font-weight: 800;
        }

        .hero-description {
            margin: 12px 0 0;
            color: rgba(255, 255, 255, .88);
            font-size: 15px;
        }

        .hero-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 18px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .badge-ok {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-full {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* ---------- layout ---------- */
        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 22px;
            align-items: start;
            margin: 24px 0 40px;
        }

        .card {
            margin-bottom: 18px;
            padding: 22px 24px;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .04);
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 12px;
            font-size: 17px;
            font-weight: 800;
        }

        .card-icon {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: var(--blue-soft);
            color: var(--blue);
            flex-shrink: 0;
        }

        .card p {
            margin: 0;
            color: #475569;
            font-size: 14px;
            white-space: pre-line;
        }

        .list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .list li {
            position: relative;
            padding: 7px 0 7px 26px;
            color: #475569;
            font-size: 14px;
            border-bottom: 1px dashed #eef2f7;
        }

        .list li:last-child {
            border-bottom: 0;
        }

        .list li::before {
            content: "";
            position: absolute;
            left: 4px;
            top: 14px;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #bfdbfe;
            box-shadow: 0 0 0 3px #eff6ff;
        }

        .empty-text {
            color: #94a3b8 !important;
            font-style: italic;
        }

        /* ---------- sidebar ---------- */
        .side {
            position: -webkit-sticky;
            position: sticky;
            top: 88px;
        }

        .side-card {
            padding: 22px;
            border: 1px solid #dbeafe;
            border-radius: 18px;
            background: linear-gradient(180deg, #f5f9ff, #fff 70%);
            box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
        }

        .side-title {
            margin: 0 0 8px;
            font-size: 16px;
            font-weight: 800;
        }

        .side-text {
            margin: 0 0 14px;
            color: #475569;
            font-size: 13px;
        }

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 16px;
        }

        .chip {
            padding: 4px 11px;
            border-radius: 999px;
            border: 1px solid #bfdbfe;
            background: #fff;
            color: var(--blue-dark);
            font-size: 12px;
            font-weight: 600;
        }

        .steps {
            margin: 0 0 18px;
            padding: 0;
            list-style: none;
            counter-reset: langkah;
        }

        .steps li {
            position: relative;
            padding: 0 0 10px 34px;
            color: #475569;
            font-size: 13px;
            counter-increment: langkah;
        }

        .steps li::before {
            content: counter(langkah);
            position: absolute;
            left: 0;
            top: 0;
            width: 24px;
            height: 24px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--blue);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
        }

        .side-actions {
            display: grid;
            gap: 8px;
        }

        .side-note {
            margin-top: 12px;
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        .side-note a {
            color: var(--blue);
            font-weight: 700;
        }

        /* ---------- divisi lain ---------- */
        .others {
            margin-bottom: 56px;
        }

        .others-title {
            margin: 0 0 14px;
            font-size: 20px;
            font-weight: 800;
        }

        .others-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 14px;
        }

        .other-card {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 18px;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: #fff;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .other-card:hover {
            transform: translateY(-3px);
            border-color: #bfdbfe;
            box-shadow: 0 12px 26px rgba(37, 99, 235, .1);
        }

        .other-category {
            color: var(--blue);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .03em;
        }

        .other-name {
            font-size: 15px;
            font-weight: 800;
        }

        .other-link {
            margin-top: auto;
            color: var(--blue);
            font-size: 13px;
            font-weight: 700;
        }

        .footer {
            padding: 22px 0;
            border-top: 1px solid var(--border);
            background: #fff;
            color: var(--muted);
            font-size: 13px;
            text-align: center;
        }

        @media (max-width: 960px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .side {
                position: static;
            }
        }

        @media (max-width: 560px) {
            .brand-subtitle,
            .btn-ghost.hide-sm {
                display: none;
            }

            .hero-content {
                padding: 24px;
            }

            .card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

@php
    $sesuaiIkon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>';

    $bagian = [
        [
            'judul' => 'Tugas Peserta',
            'isi' => $duties,
            'kosong' => 'Belum ada informasi tugas untuk divisi ini.',
            'ikon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>',
        ],
        [
            'judul' => 'Kualifikasi',
            'isi' => $qualification,
            'kosong' => 'Belum ada informasi kualifikasi untuk divisi ini.',
            'ikon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15l-3 6 3-1.5L15 21l-3-6"/><circle cx="12" cy="9" r="6"/></svg>',
        ],
        [
            'judul' => 'Persyaratan',
            'isi' => $requirements,
            'kosong' => 'Belum ada informasi persyaratan untuk divisi ini.',
            'ikon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>',
        ],
        [
            'judul' => 'Manfaat',
            'isi' => $benefits,
            'kosong' => 'Belum ada informasi manfaat untuk divisi ini.',
            'ikon' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 12v9H4v-9"/><path d="M2 7h20v5H2z"/><path d="M12 21V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7zM12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>',
        ],
    ];

    $pengguna = auth()->user();
@endphp


{{-- ================= NAVBAR ================= --}}
<header class="navbar">

    <div class="container navbar-inner">

        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">M</span>
            <span>
                <span class="brand-text">Magang Diskominfo</span>
                <span class="brand-subtitle">Kabupaten Grobogan</span>
            </span>
        </a>

        <div class="nav-actions">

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

        </div>

    </div>

</header>


<main class="container">

    {{-- ================= BREADCRUMB ================= --}}
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span>/</span>
        <a href="{{ route('home') }}#divisi">Divisi</a>
        <span>/</span>
        <strong>{{ $division->name }}</strong>
    </nav>


    {{-- ================= HERO ================= --}}
    <section class="hero">

        @if($division->image)
            <img
                src="{{ asset('storage/' . $division->image) }}"
                alt="{{ $division->name }}"
                class="hero-image"
            >
        @endif

        <div class="hero-overlay"></div>

        <div class="hero-content">

            @if($division->category)
                <div class="hero-category">{{ $division->category }}</div>
            @endif

            <h1 class="hero-title">{{ $division->name }}</h1>

            @if($division->hero_description)
                <p class="hero-description">{{ $division->hero_description }}</p>
            @endif

            <div class="hero-badges">
                <span class="badge {{ $division->isKuotaPenuh() ? 'badge-full' : 'badge-ok' }}">
                    <span class="badge-dot"></span>
                    {{ $division->kuotaLabel() }}
                </span>
            </div>

        </div>

    </section>


    {{-- ================= ISI ================= --}}
    <div class="content-grid">

        <div>

            <section class="card">
                <h2 class="card-title">
                    <span class="card-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
                    </span>
                    Tentang Program
                </h2>

                <p class="{{ $division->program_description ? '' : 'empty-text' }}">{{ $division->program_description ?: 'Deskripsi program untuk divisi ini belum tersedia.' }}</p>
            </section>

            @foreach($bagian as $item)

                <section class="card">
                    <h2 class="card-title">
                        <span class="card-icon">{!! $item['ikon'] !!}</span>
                        {{ $item['judul'] }}
                    </h2>

                    @if(count($item['isi']))
                        <ul class="list">
                            @foreach($item['isi'] as $baris)
                                <li>{{ $baris }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="empty-text">{{ $item['kosong'] }}</p>
                    @endif
                </section>

            @endforeach

        </div>


        {{-- ================= SIDEBAR ================= --}}
        <aside class="side">

            <div class="side-card">

                <h2 class="side-title">Penempatan sesuai jurusan</h2>

                <p class="side-text">
                    Peserta tidak memilih divisi saat mendaftar. Sistem menempatkan
                    peserta ke divisi yang sesuai jurusannya. Jika kuota penuh atau
                    belum ada divisi yang sesuai, Sekretariat yang menetapkan.
                </p>

                <div class="side-text" style="margin-bottom:8px;">
                    <strong>Jurusan yang sesuai untuk divisi ini:</strong>
                </div>

                <div class="chips">
                    @forelse($division->daftarJurusan() as $jurusan)
                        <span class="chip">{{ $jurusan }}</span>
                    @empty
                        <span class="side-text" style="margin:0;">Belum ditentukan.</span>
                    @endforelse
                </div>

                <ol class="steps">
                    <li>Daftar akun dan verifikasi email</li>
                    <li>Lengkapi profil, lalu kirim pendaftaran</li>
                    <li>Penempatan divisi sesuai jurusan</li>
                    <li>Verifikasi admin, hasil dikirim lewat email &amp; WhatsApp</li>
                </ol>

                <div class="side-actions">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            Daftar Magang Sekarang
                        </a>
                    @else
                        @if($pengguna->isAdmin())
                            <a href="{{ route('admin.divisi') }}" class="btn btn-primary">
                                Kelola Divisi
                            </a>
                        @else
                            <a href="{{ route('mahasiswa.pendaftaran') }}" class="btn btn-primary">
                                Kirim Pendaftaran
                            </a>
                        @endif
                    @endguest

                    <a href="{{ route('home') }}#divisi" class="btn btn-light">
                        Lihat Divisi Lain
                    </a>
                </div>

                @guest
                    <div class="side-note">
                        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
                    </div>
                @endguest

            </div>

        </aside>

    </div>


    {{-- ================= DIVISI LAIN ================= --}}
    @if($divisiLain->isNotEmpty())

        <section class="others">

            <h2 class="others-title">Divisi Lainnya</h2>

            <div class="others-grid">
                @foreach($divisiLain as $lain)
                    <a href="{{ route('divisi.publik', $lain) }}" class="other-card">
                        @if($lain->category)
                            <span class="other-category">{{ $lain->category }}</span>
                        @endif
                        <span class="other-name">{{ $lain->name }}</span>
                        <span class="badge {{ $lain->isKuotaPenuh() ? 'badge-full' : 'badge-ok' }}" style="align-self:flex-start;">
                            <span class="badge-dot"></span>
                            {{ $lain->kuotaLabel() }}
                        </span>
                        <span class="other-link">Lihat detail &rarr;</span>
                    </a>
                @endforeach
            </div>

        </section>

    @endif

</main>


<footer class="footer">
    Dinas Komunikasi dan Informatika Kabupaten Grobogan
</footer>

</body>
</html>
