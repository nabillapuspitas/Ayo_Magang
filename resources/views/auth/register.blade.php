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
    
    <title>Daftar Akun - Magang Diskominfo</title>

    @include('partials.design-system')

    <style>

    :root {
        --blue: #2563eb;
        --blue-dark: #173b9b;
        --blue-light: #eff6ff;
        --blue-pale: #f7faff;
        --text: #172033;
        --muted: #64748b;
        --border: #e2e8f0;
        --white: #ffffff;
        --danger: #dc2626;
        --success: #16a34a;
        --shadow: 0 24px 70px rgba(15, 23, 42, .10);
        --radius: 24px;
    }

    * {
        box-sizing: border-box;
    }

    html {
        min-height: 100%;
        scroll-behavior: smooth;
    }

    body {
        min-height: 100vh;
        margin: 0;
        padding: 0;
        font-family: var(--ds-font);
        color: var(--text);
        background:
            radial-gradient(
                circle at 8% 8%,
                rgba(37, 99, 235, .10),
                transparent 28%
            ),
            radial-gradient(
                circle at 92% 90%,
                rgba(96, 165, 250, .08),
                transparent 30%
            ),
            linear-gradient(135deg, #f7faff 0%, #eef5ff 100%);
        line-height: 1.6;
    }

    a {
        color: inherit;
        text-decoration: none;
    }

    button,
    input,
    textarea,
    select {
        font: inherit;
    }

    .register-page {
        position: relative;
        min-height: 100vh;
        overflow: hidden;
        padding: 34px 20px 50px;
    }

    .register-page::before,
    .register-page::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        z-index: 0;
    }

    .register-page::before {
        width: 500px;
        height: 500px;
        top: -250px;
        right: -190px;
        background: radial-gradient(
            circle,
            rgba(59, 130, 246, .14),
            transparent 68%
        );
    }

    .register-page::after {
        width: 420px;
        height: 420px;
        bottom: -250px;
        left: -190px;
        border: 1px solid rgba(37, 99, 235, .06);
        box-shadow:
            0 0 0 45px rgba(37, 99, 235, .025),
            0 0 0 90px rgba(37, 99, 235, .015);
    }

    .register-shell {
        position: relative;
        z-index: 1;
        width: min(1060px, 100%);
        margin: 0 auto;
        display: grid;
        grid-template-columns: .72fr 1.28fr;
        min-height: 720px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, .88);
        border-radius: 30px;
        background: rgba(255, 255, 255, .82);
        box-shadow: var(--shadow);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
    }

    /* =========================================================
       BRAND PANEL
    ========================================================= */

    .brand-panel {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 42px;
        overflow: hidden;
        color: #fff;
        background:
            radial-gradient(
                circle at 85% 12%,
                rgba(255,255,255,.18),
                transparent 24%
            ),
            radial-gradient(
                circle at 20% 90%,
                rgba(96,165,250,.24),
                transparent 30%
            ),
            linear-gradient(
                145deg,
                #173b9b 0%,
                #2563eb 58%,
                #3b82f6 100%
            );
    }

    .brand-panel::before {
        content: "";
        position: absolute;
        width: 330px;
        height: 330px;
        right: -190px;
        bottom: -170px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,.14);
        box-shadow:
            0 0 0 40px rgba(255,255,255,.035),
            0 0 0 80px rgba(255,255,255,.025);
    display: none;
}

    .brand-panel-content,
    .brand-panel-bottom {
        position: relative;
        z-index: 1;
    }

    .brand-logo-row {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .brand-logo {
        width: 49px;
        height: 49px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 15px;
        color: var(--blue);
        background: rgba(255,255,255,.96);
        box-shadow: 0 12px 28px rgba(0,0,0,.13);
        font-size: 20px;
        font-weight: 700;
    }

    .brand-name {
        font-size: 14px;
        line-height: 1.3;
        font-weight: 700;
    }

    .brand-region {
        margin-top: 2px;
        color: #bfdbfe;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .09em;
    }

    .brand-copy {
        max-width: 350px;
        margin-top: 80px;
    }

    .brand-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 999px;
        color: #dbeafe;
        background: rgba(255,255,255,.09);
        font-size: 11px;
        font-weight: 700;
        backdrop-filter: blur(10px);
    }

    .brand-badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 0 4px rgba(74,222,128,.12);
    }

    .brand-title {
        margin-top: 20px;
        font-size: clamp(26px, 2.6vw, 34px);
        line-height: 1.08;
        letter-spacing: -0.02em;
        font-weight: 700;
    }

    .brand-description {
        margin-top: 17px;
        color: #dbeafe;
        font-size: 11px;
        line-height: 1.8;
    }

    .brand-features {
        display: grid;
        gap: 10px;
        margin-top: 28px;
    }

    .brand-feature {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #e0ecff;
        font-size: 12px;
        font-weight: 600;
    }

    .brand-feature-icon {
        width: 25px;
        height: 25px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 8px;
        background: rgba(255,255,255,.09);
    }

    .brand-panel-bottom {
        color: #bfdbfe;
        font-size: 12px;
        line-height: 1.7;
    }

    /* =========================================================
       FORM PANEL
    ========================================================= */

    .form-panel {
        padding: 42px 48px 40px;
        background: rgba(255,255,255,.92);
    }

    .form-header {
        margin-bottom: 28px;
    }

    .form-eyebrow {
        color: var(--blue);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .10em;
    }

    h1 {
        margin: 7px 0 0;
        color: var(--text);
        font-size: 29px;
        line-height: 1.15;
        letter-spacing: -0.02em;
        font-weight: 700;
    }

    .description {
        max-width: 580px;
        margin: 9px 0 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.75;
    }

    .success,
    .errors {
        margin-bottom: 20px;
        padding: 13px 15px;
        border-radius: 12px;
        font-size: 12px;
    }

    .success {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .errors {
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #991b1b;
    }

    .errors strong {
        display: block;
        margin-bottom: 6px;
    }

    .errors ul {
        margin: 0;
        padding-left: 18px;
    }

    .errors li {
        margin-bottom: 3px;
    }

    .section {
        margin-top: 22px;
        padding-top: 22px;
        border-top: 1px solid #edf2f7;
    }

    .section:first-of-type {
        margin-top: 0;
        padding-top: 0;
        border-top: none;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        color: var(--text);
        font-size: 16px;
        font-weight: 700;
    }

    .section-title::before {
        content: "";
        width: 4px;
        height: 16px;
        border-radius: 99px;
        background: var(--ds-gradient);
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    label {
        display: block;
        margin-bottom: 6px;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
    }

    .required {
        color: var(--danger);
    }

    input,
    textarea,
    select {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #d8e1ec;
        border-radius: 10px;
        outline: none;
        color: #172033;
        background: #fff;
        font-size: 12px;
        transition:
            border-color .2s ease,
            box-shadow .2s ease,
            transform .2s ease,
            background .2s ease;
    }

    textarea {
        min-height: 78px;
        resize: vertical;
    }

    textarea::placeholder,
    input::placeholder {
        color: #64748B;
    }

    input:hover,
    textarea:hover,
    select:hover {
        border-color: #b9c9dc;
    }

    input:focus,
    textarea:focus,
    select:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 4px rgba(37,99,235,.08);
        background: #fff;
    }

    input:disabled,
    select:disabled {
        background: #f8fafc;
        color: #64748B;
        cursor: not-allowed;
    }

    .participant-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 11px;
    }

    .participant-option {
        position: relative;
        display: block;
        min-height: 104px;
        padding: 16px;
        border: 1px solid #dce5f0;
        border-radius: 15px;
        cursor: pointer;
        background: #fff;
        transition:
            transform .22s ease,
            border-color .22s ease,
            background .22s ease,
            box-shadow .22s ease;
    }

    .participant-option:hover {
        transform: translateY(-2px);
        border-color: #93c5fd;
        background: #f8fbff;
    }

    .participant-option:has(input:checked) {
        border-color: #60a5fa;
        background: #eff6ff;
        box-shadow:
            0 10px 25px rgba(37,99,235,.08),
            0 0 0 3px rgba(37,99,235,.05);
    }

    .participant-option input {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
        pointer-events: none;
    }

    .participant-option::after {
        content: "";
        position: absolute;
        top: 15px;
        right: 15px;
        width: 9px;
        height: 9px;
        border: 2px solid #cbd5e1;
        border-radius: 50%;
        background: #fff;
        transition: .2s ease;
    }

    .participant-option:has(input:checked)::after {
        border-color: #2563eb;
        background: #2563eb;
        box-shadow: 0 0 0 4px rgba(37,99,235,.10);
    }

    .participant-title {
        display: block;
        color: #172033;
        font-size: 11px;
        font-weight: 700;
    }

    .participant-description {
        display: block;
        max-width: 180px;
        margin-top: 6px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.55;
    }

    .info {
        margin-top: 6px;
        color: #64748B;
        font-size: 12px;
        line-height: 1.55;
    }

    .hidden {
        display: none !important;
    }

    .submit-button {
        position: relative;
        width: 100%;
        min-height: 46px;
        margin-top: 23px;
        overflow: hidden;
        border: 0;
        border-radius: 11px;
        color: #fff;
        background: var(--ds-gradient);
        box-shadow: 0 12px 28px rgba(37,99,235,.18);
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition:
            transform .2s ease,
            box-shadow .2s ease;
    }

    .submit-button::after {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: -60%;
        width: 38%;
        transform: skewX(-18deg);
        background: linear-gradient(
            90deg,
            transparent,
            rgba(255,255,255,.35),
            transparent
        );
        transition: left .7s ease;
    }

    .submit-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 35px rgba(37,99,235,.25);
    }

    .submit-button:hover::after {
        left: 135%;
    }

    .login-link {
        margin-top: 18px;
        text-align: center;
        color: #64748B;
        font-size: 12px;
    }

    .login-link a {
        color: var(--blue);
        font-weight: 700;
    }

    .login-link a:hover {
        text-decoration: underline;
    }

    .form-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: 16px;
        color: #64748B;
        font-size: 11px;
    }

    .form-note svg {
        color: #64748b;
    }

    @media (max-width: 900px) {
        .register-shell {
            grid-template-columns: 1fr;
            max-width: 680px;
        }

        .brand-panel {
            min-height: 330px;
            padding: 30px;
        }

        .brand-copy {
            margin-top: 40px;
        }

        .brand-panel-bottom {
            display: none;
        }

        .form-panel {
            padding: 34px;
        }
    }

    @media (max-width: 600px) {
        .register-page {
            padding: 15px 10px 25px;
        }

        .register-shell {
            border-radius: 22px;
        }

        .brand-panel {
            min-height: 285px;
            padding: 25px;
        }

        .brand-copy {
            margin-top: 30px;
        }

        .brand-title {
            font-size: 28px;
        }

        .brand-description {
            font-size: 12px;
        }

        .brand-features {
            display: none;
        }

        .form-panel {
            padding: 27px 20px 25px;
        }

        h1 {
            font-size: 25px;
        }

        .participant-options {
            grid-template-columns: 1fr;
        }

        .participant-option {
            min-height: 90px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            transition: none !important;
            animation: none !important;
            scroll-behavior: auto !important;
        }
    }
</style></style>

</head>


<body>

    <div class="register-page">

        <div class="register-shell">

            {{-- =================================================
                 BRAND / IDENTITAS INSTANSI
            ================================================== --}}
            <aside class="brand-panel">

                <div class="brand-panel-content">

                    <div class="brand-logo-row">

                        <div class="brand-logo">
                            <img src="{{ asset('images/logo-grobogan.png') }}" alt="Logo Kabupaten Grobogan" class="logo-grobogan">
                        </div>

                        <div>
                            <div class="brand-name">
                                Magang Diskominfo
                            </div>

                            <div class="brand-region">
                                Kabupaten Grobogan
                            </div>
                        </div>

                    </div>


                    <div class="brand-copy">

                        <div class="brand-badge">
                            <span class="brand-badge-dot"></span>
                            Portal Magang Resmi
                        </div>

                        <div class="brand-title">
                            Mulai Perjalanan
                            Magangmu.
                        </div>

                        <p class="brand-description">
                            Buat akun untuk mengakses informasi program
                            magang dan mengikuti proses pendaftaran di Dinas Komunikasi dan Informatika
                            Kabupaten Grobogan.
                        </p>


                        <div class="brand-features">

                            <div class="brand-feature">

                                <span class="brand-feature-icon">
                                    <svg width="14" height="14"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="m5 12 4 4L19 6"/>
                                    </svg>
                                </span>

                                Informasi program yang terstruktur

                            </div>


                            <div class="brand-feature">

                                <span class="brand-feature-icon">
                                    <svg width="14" height="14"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                                        <path d="m3 7 9 6 9-6"/>
                                    </svg>
                                </span>

                                Akun untuk memantau proses pendaftaran

                            </div>


                            <div class="brand-feature">

                                <span class="brand-feature-icon">
                                    <svg width="14" height="14"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
                                    </svg>
                                </span>

                                Data peserta tersimpan pada sistem

                            </div>

                        </div>

                    </div>

                </div>


                <div class="brand-panel-bottom">
                    Dinas Komunikasi dan Informatika<br>
                    Kabupaten Grobogan
                </div>

            </aside>


            {{-- =================================================
                 FORM PENDAFTARAN
            ================================================== --}}
            <main class="form-panel">

                <div class="form-header">

                    <div class="form-eyebrow">
                        Registrasi Peserta
                    </div>

                    <h1>
                        Daftar Akun
                    </h1>

                    <p class="description">
                        Lengkapi data berikut untuk membuat akun dan
                        melanjutkan proses pendaftaran program magang
                        Diskominfo Kabupaten Grobogan.
                    </p>

                </div>


                {{-- =================================================
                     SUCCESS MESSAGE
                ================================================== --}}
                @if(session('success'))

                    <div class="success">
                        {{ session('success') }}
                    </div>

                @endif


                {{-- =================================================
                     ERROR VALIDATION
                ================================================== --}}
                @if($errors->any())

                    <div class="errors">

                        <strong>
                            Terdapat kesalahan:
                        </strong>

                        <ul>

                            @foreach($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                {{-- =================================================
                     FORM REGISTER
                ================================================== --}}
                <form
                    action="{{ route('register.post') }}"
                    method="POST"
                >

                    @csrf


                    {{-- =================================================
                         DATA AKUN
                    ================================================== --}}
                    <div class="section">

                        <div class="section-title">
                            Data Akun
                        </div>


                        <div class="form-group">

                            <label for="name">
                                Nama Lengkap
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                autocomplete="name"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="email">
                                Email
                                <span class="required">*</span>
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="contoh@email.com"
                                autocomplete="email"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="password">
                                Password
                                <span class="required">*</span>
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="password_confirmation">
                                Konfirmasi Password
                                <span class="required">*</span>
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                autocomplete="new-password"
                                required
                            >

                        </div>

                    </div>


                    {{-- =================================================
                         JENIS PESERTA
                    ================================================== --}}
                    <div class="section">

                        <div class="section-title">
                            Jenis Peserta Magang
                        </div>

                        <div class="participant-options">

                            <label class="participant-option">

                                <input
                                    type="radio"
                                    name="jenis_peserta"
                                    value="mahasiswa"
                                    {{ old('jenis_peserta', 'mahasiswa') === 'mahasiswa' ? 'checked' : '' }}
                                    required
                                >

                                <span class="participant-title">
                                    Mahasiswa
                                </span>

                                <span class="participant-description">
                                    Peserta dari perguruan tinggi.
                                </span>

                            </label>


                            <label class="participant-option">

                                <input
                                    type="radio"
                                    name="jenis_peserta"
                                    value="siswa_smk"
                                    {{ old('jenis_peserta') === 'siswa_smk' ? 'checked' : '' }}
                                >

                                <span class="participant-title">
                                    Siswa SMK
                                </span>

                                <span class="participant-description">
                                    Peserta dari sekolah menengah kejuruan.
                                </span>

                            </label>

                        </div>

                    </div>


                    {{-- =================================================
                         DATA MAHASISWA
                    ================================================== --}}
                    <div
                        id="mahasiswa-fields"
                        class="section"
                    >

                        <div class="section-title">
                            Data Mahasiswa
                        </div>


                        <div class="form-group">

                            <label for="nim">
                                NIM
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="nim"
                                name="nim"
                                value="{{ old('nim') }}"
                                placeholder="Masukkan NIM"
                            >

                        </div>


                        <div class="form-group">

                            <label for="asal_instansi_mahasiswa">
                                Asal Perguruan Tinggi
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="asal_instansi_mahasiswa"
                                name="asal_instansi"
                                value="{{ old('jenis_peserta') === 'mahasiswa' ? old('asal_instansi') : '' }}"
                                placeholder="Contoh: Universitas Muhammadiyah Surakarta"
                            >

                        </div>


                        <div class="form-group">

                            <label for="jenjang">
                                Jenjang Pendidikan
                                <span class="required">*</span>
                            </label>

                            <select
                                id="jenjang"
                                name="jenjang"
                            >

                                <option value="">
                                    Pilih jenjang
                                </option>

                                <option
                                    value="D3"
                                    {{ old('jenjang') === 'D3' ? 'selected' : '' }}
                                >
                                    D3
                                </option>

                                <option
                                    value="D4"
                                    {{ old('jenjang') === 'D4' ? 'selected' : '' }}
                                >
                                    D4
                                </option>

                                <option
                                    value="S1"
                                    {{ old('jenjang') === 'S1' ? 'selected' : '' }}
                                >
                                    S1
                                </option>

                                <option
                                    value="S2"
                                    {{ old('jenjang') === 'S2' ? 'selected' : '' }}
                                >
                                    S2
                                </option>

                            </select>

                        </div>


                        <div class="form-group">

                            <label for="jurusan_mahasiswa">
                                Program Studi
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="jurusan_mahasiswa"
                                name="jurusan"
                                value="{{ old('jenis_peserta') === 'mahasiswa' ? old('jurusan') : '' }}"
                                placeholder="Contoh: Teknik Informatika"
                            >

                        </div>


                        <div class="form-group">

                            <label for="semester">
                                Semester
                                <span class="required">*</span>
                            </label>

                            <select
                                id="semester"
                                name="semester"
                            >

                                <option value="">
                                    Pilih semester
                                </option>

                                @for($i = 1; $i <= 14; $i++)

                                    <option
                                        value="{{ $i }}"
                                        {{ old('semester') == $i ? 'selected' : '' }}
                                    >
                                        Semester {{ $i }}
                                    </option>

                                @endfor

                            </select>

                        </div>

                    </div>


                    {{-- =================================================
                         DATA SISWA SMK
                    ================================================== --}}
                    <div
                        id="smk-fields"
                        class="section hidden"
                    >

                        <div class="section-title">
                            Data Siswa SMK
                        </div>


                        <div class="form-group">

                            <label for="nisn">
                                NISN
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="nisn"
                                name="nisn"
                                value="{{ old('jenis_peserta') === 'siswa_smk' ? old('nisn') : '' }}"
                                placeholder="Masukkan NISN"
                            >

                        </div>


                        <div class="form-group">

                            <label for="asal_instansi_smk">
                                Asal Sekolah
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="asal_instansi_smk"
                                name="asal_instansi"
                                value="{{ old('jenis_peserta') === 'siswa_smk' ? old('asal_instansi') : '' }}"
                                placeholder="Contoh: SMK Negeri 1 Grobogan"
                            >

                        </div>


                        <div class="form-group">

                            <label for="jurusan_smk">
                                Kompetensi Keahlian / Jurusan
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="jurusan_smk"
                                name="jurusan"
                                value="{{ old('jenis_peserta') === 'siswa_smk' ? old('jurusan') : '' }}"
                                placeholder="Contoh: Rekayasa Perangkat Lunak"
                            >

                        </div>


                        <div class="form-group">

                            <label for="kelas">
                                Kelas
                                <span class="required">*</span>
                            </label>

                            <select
                                id="kelas"
                                name="kelas"
                            >

                                <option value="">
                                    Pilih kelas
                                </option>

                                <option
                                    value="X"
                                    {{ old('kelas') === 'X' ? 'selected' : '' }}
                                >
                                    X
                                </option>

                                <option
                                    value="XI"
                                    {{ old('kelas') === 'XI' ? 'selected' : '' }}
                                >
                                    XI
                                </option>

                                <option
                                    value="XII"
                                    {{ old('kelas') === 'XII' ? 'selected' : '' }}
                                >
                                    XII
                                </option>

                            </select>

                        </div>

                    </div>


                    {{-- =================================================
                         NOMOR HP
                    ================================================== --}}
                    <div class="section">

                        <div class="form-group">

                            <label for="no_hp">
                                Nomor HP / WhatsApp
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="no_hp"
                                name="no_hp"
                                value="{{ old('no_hp') }}"
                                placeholder="Contoh: 081234567890"
                                autocomplete="tel"
                                inputmode="tel"
                                required
                            >

                            <div class="info">
                                Pastikan nomor aktif di WhatsApp. Konfirmasi penerimaan,
                                surat balasan, dan sertifikat juga dikirim ke nomor ini.
                            </div>

                        </div>

                        <div class="form-group">

                            <label for="alamat">
                                Alamat Asal
                                <span class="required">*</span>
                            </label>

                            <textarea
                                id="alamat"
                                name="alamat"
                                rows="3"
                                minlength="10"
                                maxlength="500"
                                placeholder="Contoh: Jl. Melati No. 5, RT 01/RW 02, Desa Getasrejo, Kec. Grobogan, Kab. Grobogan"
                                autocomplete="street-address"
                                required
                            >{{ old('alamat') }}</textarea>

                            <div class="info">
                                Alamat tempat tinggal asal, bukan alamat selama magang.
                                Hanya dapat dilihat oleh Anda dan admin.
                            </div>

                        </div>

                    </div>


                    @include('partials.captcha')

                    {{-- =================================================
                         SUBMIT
                    ================================================== --}}
                    <button
                        type="submit"
                        class="submit-button"
                    >
                        Daftar Akun
                    </button>

                </form>


                <div class="login-link">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}">
                        Login di sini
                    </a>
                </div>


                <div class="form-note">

                    <svg width="12" height="12"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>

                    Data digunakan untuk proses administrasi pendaftaran magang.

                </div>

            </main>

        </div>

    </div>


    {{-- =========================================================
         JAVASCRIPT
    ========================================================= --}}
    <script>

        function updateParticipantFields() {

            const selected = document.querySelector(
                'input[name="jenis_peserta"]:checked'
            );

            const mahasiswaFields =
                document.getElementById('mahasiswa-fields');

            const smkFields =
                document.getElementById('smk-fields');


            const mahasiswaInputs = [
                document.getElementById('nim'),
                document.getElementById('asal_instansi_mahasiswa'),
                document.getElementById('jenjang'),
                document.getElementById('jurusan_mahasiswa'),
                document.getElementById('semester')
            ];


            const smkInputs = [
                document.getElementById('nisn'),
                document.getElementById('asal_instansi_smk'),
                document.getElementById('jurusan_smk'),
                document.getElementById('kelas')
            ];


            if (!selected) {
                return;
            }


            if (selected.value === 'mahasiswa') {

                mahasiswaFields.classList.remove('hidden');
                smkFields.classList.add('hidden');


                mahasiswaInputs.forEach(function (input) {

                    if (input) {
                        input.disabled = false;
                        input.required = true;
                    }

                });


                smkInputs.forEach(function (input) {

                    if (input) {
                        input.disabled = true;
                        input.required = false;
                    }

                });

            }


            else {

                mahasiswaFields.classList.add('hidden');
                smkFields.classList.remove('hidden');


                mahasiswaInputs.forEach(function (input) {

                    if (input) {
                        input.disabled = true;
                        input.required = false;
                    }

                });


                smkInputs.forEach(function (input) {

                    if (input) {
                        input.disabled = false;
                        input.required = true;
                    }

                });

            }

        }


        document
            .querySelectorAll('input[name="jenis_peserta"]')
            .forEach(function (radio) {

                radio.addEventListener(
                    'change',
                    updateParticipantFields
                );

            });


        document.addEventListener(
            'DOMContentLoaded',
            function () {

                updateParticipantFields();

            }
        );

    </script>

</body></body>

</html>