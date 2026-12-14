<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--
    <link rel="icon" type="image/png" href="{{ asset('public/build/assets/img/logo1.png') }}">
    -->
    
    <link rel="icon" type="image/png" href="{{ asset('build/assets/img/logo1.png') }}">
    
    <title>Login - Magang Diskominfo</title>

    <style>
        :root {
            --blue: #2563eb;
            --blue-dark: #173b9b;
            --blue-mid: #3b82f6;
            --blue-light: #eff6ff;
            --text: #172033;
            --muted: #64748b;
            --border: #dbe4ef;
            --white: #ffffff;
            --danger: #dc2626;
            --success: #15803d;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
        }

        body {
            font-family:
                Inter,
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;
            color: var(--text);
            background:
                radial-gradient(
                    circle at 8% 10%,
                    rgba(37, 99, 235, .11),
                    transparent 28%
                ),
                radial-gradient(
                    circle at 92% 90%,
                    rgba(59, 130, 246, .08),
                    transparent 30%
                ),
                #f3f7ff;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input {
            font: inherit;
        }

        /* =====================================================
           PAGE
        ====================================================== */

        .login-page {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 20px;
            overflow: hidden;
        }

        .login-page::before {
            content: "";
            position: absolute;
            width: 520px;
            height: 520px;
            top: -300px;
            right: -180px;
            border-radius: 50%;
            background: rgba(59, 130, 246, .10);
            filter: blur(2px);
            pointer-events: none;
        }

        .login-page::after {
            content: "";
            position: absolute;
            width: 460px;
            height: 460px;
            bottom: -320px;
            left: -220px;
            border: 1px solid rgba(37, 99, 235, .08);
            border-radius: 50%;
            box-shadow:
                0 0 0 50px rgba(37, 99, 235, .025),
                0 0 0 100px rgba(37, 99, 235, .015);
            pointer-events: none;
        }

        .login-shell {
            position: relative;
            z-index: 1;
            width: min(1040px, 100%);
            display: grid;
            grid-template-columns: 43% 57%;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .95);
            border-radius: 28px;
            background: rgba(255, 255, 255, .94);
            box-shadow:
                0 30px 80px rgba(15, 23, 42, .12),
                0 8px 28px rgba(37, 99, 235, .05);
        }

        /* =====================================================
           LEFT BRAND PANEL
        ====================================================== */

        .brand-panel {
            position: relative;
            min-height: 660px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 40px;
            overflow: hidden;
            color: #fff;
            background:
                radial-gradient(
                    circle at 85% 12%,
                    rgba(255, 255, 255, .17),
                    transparent 25%
                ),
                radial-gradient(
                    circle at 15% 90%,
                    rgba(96, 165, 250, .20),
                    transparent 30%
                ),
                linear-gradient(
                    145deg,
                    #173b9b 0%,
                    #2257c7 48%,
                    #3178f1 100%
                );
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 430px;
            height: 430px;
            right: -275px;
            bottom: -230px;
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 50%;
            box-shadow:
                0 0 0 45px rgba(255, 255, 255, .035),
                0 0 0 90px rgba(255, 255, 255, .022);
        }

        .brand-content,
        .brand-bottom {
            position: relative;
            z-index: 1;
        }

        .brand-logo-row {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-logo {
            width: 50px;
            height: 50px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 15px;
            color: var(--blue);
            background: #fff;
            box-shadow: 0 12px 28px rgba(0, 0, 0, .13);
            font-size: 21px;
            font-weight: 900;
        }

        .brand-name {
            font-size: 14px;
            line-height: 1.3;
            font-weight: 850;
        }

        .brand-region {
            margin-top: 3px;
            color: #bfdbfe;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .10em;
            text-transform: uppercase;
        }

        .brand-copy {
            max-width: 360px;
            margin-top: 82px;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 999px;
            color: #dbeafe;
            background: rgba(255, 255, 255, .09);
            font-size: 8px;
            font-weight: 800;
            backdrop-filter: blur(10px);
        }

        .brand-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #4ade80;
            box-shadow: 0 0 0 4px rgba(74, 222, 128, .12);
        }

        .brand-title {
            margin-top: 20px;
            font-size: clamp(30px, 3.2vw, 43px);
            line-height: 1.06;
            letter-spacing: -.045em;
            font-weight: 900;
        }

        .brand-description {
            margin: 17px 0 0;
            color: #dbeafe;
            font-size: 10.5px;
            line-height: 1.8;
        }

        .brand-features {
            display: grid;
            gap: 11px;
            margin-top: 28px;
        }

        .brand-feature {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #e6efff;
            font-size: 9px;
            font-weight: 650;
        }

        .feature-icon {
            width: 26px;
            height: 26px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 8px;
            background: rgba(255, 255, 255, .09);
        }

        .brand-bottom {
            color: #bfdbfe;
            font-size: 8px;
            line-height: 1.7;
        }

        /* =====================================================
           RIGHT LOGIN PANEL
        ====================================================== */

        .login-panel {
            display: flex;
            align-items: center;
            padding: 48px 58px;
            background: rgba(255, 255, 255, .97);
        }

        .login-content {
            width: min(100%, 455px);
            margin: 0 auto;
        }

        .eyebrow {
            color: var(--blue);
            font-size: 8.5px;
            font-weight: 850;
            letter-spacing: .10em;
            text-transform: uppercase;
        }

        h1 {
            margin: 7px 0 0;
            color: var(--text);
            font-size: 32px;
            line-height: 1.1;
            letter-spacing: -.045em;
            font-weight: 900;
        }

        .login-description {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        /* =====================================================
           ALERTS
        ====================================================== */

        .alert {
            margin-top: 20px;
            padding: 12px 14px;
            border-radius: 11px;
            font-size: 9.5px;
            line-height: 1.6;
        }

        .alert-success {
            color: var(--success);
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
        }

        .alert-error {
            color: #991b1b;
            border: 1px solid #fecaca;
            background: #fef2f2;
        }

        .alert-error strong {
            display: block;
            margin-bottom: 4px;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 17px;
        }

        /* =====================================================
           FORM
        ====================================================== */

        .login-form {
            width: 100%;
            margin-top: 28px;
        }

        .form-group {
            width: 100%;
            margin-bottom: 17px;
        }

        .form-label {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-size: 9px;
            font-weight: 800;
        }

        .input-wrapper {
            position: relative;
            width: 100%;
            display: block;
        }

        .input-icon {
            position: absolute;
            z-index: 2;
            top: 50%;
            left: 13px;
            width: 18px;
            height: 18px;
            display: grid;
            place-items: center;
            color: #94a3b8;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .input-wrapper:focus-within .input-icon {
            color: var(--blue);
        }

        .form-input {
            display: block;
            width: 100% !important;
            max-width: none !important;
            min-width: 0 !important;
            height: 46px;
            margin: 0;
            padding: 11px 42px 11px 41px;
            border: 1px solid var(--border);
            border-radius: 11px;
            outline: none;
            color: #172033;
            background: #fff;
            font-size: 10.5px;
            line-height: 1.3;
            box-sizing: border-box;
            appearance: none;
            -webkit-appearance: none;
            transition:
                border-color .2s ease,
                box-shadow .2s ease,
                background .2s ease;
        }

        .form-input:hover {
            border-color: #b9c9dc;
        }

        .form-input:focus {
            border-color: #60a5fa;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .08);
        }

        .form-input::placeholder {
            color: #a0aec0;
            opacity: 1;
        }

        /* Password is explicitly normalized so no inherited
           browser/CSS rule can make it narrower than email. */

        input#password.form-input {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 100% !important;
            flex: 1 1 auto !important;
        }

        .password-toggle {
            position: absolute;
            z-index: 3;
            top: 50%;
            right: 10px;
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            padding: 0;
            border: 0;
            border-radius: 8px;
            color: #94a3b8;
            background: transparent;
            transform: translateY(-50%);
            cursor: pointer;
            transition:
                color .2s ease,
                background .2s ease;
        }

        .password-toggle:hover {
            color: var(--blue);
            background: var(--blue-light);
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            margin-top: 3px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            color: #64748b;
            font-size: 9px;
            font-weight: 650;
            cursor: pointer;
        }

        .forgot-link {
            color: var(--blue);
            font-size: 9px;
            font-weight: 700;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .forgot-link-alert {
            display: inline-block;
            margin-top: 6px;
            font-size: 11px;
        }

        .remember-label input {
            width: 15px;
            height: 15px;
            margin: 0;
            padding: 0;
            accent-color: var(--blue);
            cursor: pointer;
        }

        .submit-button {
            position: relative;
            width: 100%;
            height: 47px;
            margin-top: 22px;
            overflow: hidden;
            border: 0;
            border-radius: 11px;
            color: #fff;
            background: linear-gradient(
                135deg,
                #2563eb,
                #3b82f6
            );
            box-shadow:
                0 13px 30px rgba(37, 99, 235, .20);
            font-size: 10.5px;
            font-weight: 850;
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
            left: -65%;
            width: 38%;
            transform: skewX(-18deg);
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, .35),
                transparent
            );
            transition: left .7s ease;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow:
                0 17px 38px rgba(37, 99, 235, .25);
        }

        .submit-button:hover::after {
            left: 135%;
        }

        .register-link {
            margin-top: 19px;
            text-align: center;
            color: #94a3b8;
            font-size: 9px;
        }

        .register-link a {
            color: var(--blue);
            font-weight: 850;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 18px;
            color: #94a3b8;
            font-size: 7.8px;
        }

        .security-note svg {
            color: #64748b;
        }

        /* =====================================================
           RESPONSIVE
        ====================================================== */

        @media (max-width: 900px) {
            .login-shell {
                grid-template-columns: 1fr;
                max-width: 620px;
            }

            .brand-panel {
                min-height: 310px;
                padding: 30px;
            }

            .brand-copy {
                margin-top: 38px;
            }

            .brand-bottom {
                display: none;
            }

            .login-panel {
                padding: 38px 34px;
            }
        }

        @media (max-width: 600px) {
            .login-page {
                align-items: flex-start;
                padding: 12px 9px 24px;
            }

            .login-shell {
                border-radius: 22px;
            }

            .brand-panel {
                min-height: 270px;
                padding: 24px;
            }

            .brand-copy {
                margin-top: 27px;
            }

            .brand-title {
                font-size: 28px;
            }

            .brand-description {
                font-size: 10px;
            }

            .brand-features {
                display: none;
            }

            .login-panel {
                padding: 29px 20px 27px;
            }

            h1 {
                font-size: 27px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition: none !important;
                animation: none !important;
            }
        }
    </style>
</head>


<body>

    <div class="login-page">

        <div class="login-shell">

            {{-- =================================================
                 IDENTITAS INSTANSI
            ================================================== --}}
            <aside class="brand-panel">

                <div class="brand-content">

                    <div class="brand-logo-row">

                        <div class="brand-logo">
                            M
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
                            <span class="brand-dot"></span>
                            Portal Magang Resmi
                        </div>


                        <div class="brand-title">
                            Selamat Datang
                            Kembali.
                        </div>


                        <p class="brand-description">
                            Masuk ke akunmu untuk melanjutkan proses
                            pendaftaran dan mengakses informasi program
                            magang di Dinas Komunikasi dan Informatika
                            Kabupaten Grobogan.
                        </p>


                        <div class="brand-features">

                            <div class="brand-feature">

                                <span class="feature-icon">
                                    <svg
                                        width="14"
                                        height="14"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="m5 12 4 4L19 6"/>
                                    </svg>
                                </span>

                                Pantau proses pendaftaran

                            </div>


                            <div class="brand-feature">

                                <span class="feature-icon">
                                    <svg
                                        width="14"
                                        height="14"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <rect
                                            x="3"
                                            y="5"
                                            width="18"
                                            height="14"
                                            rx="2"
                                        />
                                        <path d="m3 7 9 6 9-6"/>
                                    </svg>
                                </span>

                                Kelola data peserta

                            </div>


                            <div class="brand-feature">

                                <span class="feature-icon">
                                    <svg
                                        width="14"
                                        height="14"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path
                                            d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"
                                        />
                                        <path d="m9 12 2 2 4-4"/>
                                    </svg>
                                </span>

                                Akses akun secara aman

                            </div>

                        </div>

                    </div>

                </div>


                <div class="brand-bottom">
                    Dinas Komunikasi dan Informatika<br>
                    Kabupaten Grobogan
                </div>

            </aside>


            {{-- =================================================
                 LOGIN
            ================================================== --}}
            <main class="login-panel">

                <div class="login-content">

                    <div class="eyebrow">
                        Portal Peserta
                    </div>


                    <h1>
                        Login
                    </h1>


                    <p class="login-description">
                        Masukkan email dan password yang terdaftar
                        untuk mengakses akun magangmu.
                    </p>


                    {{-- Pesan sukses --}}
                    @if(session('success'))

                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>

                    @endif


                    {{-- Pesan error --}}
                    @if($errors->any())

                        <div class="alert alert-error">

                            <strong>
                                Login gagal.
                            </strong>

                            <ul>

                                @foreach($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                            {{-- Tautan lupa password saat login gagal (Gambar 3 & 21) --}}
                            <a
                                href="{{ route('password.request') }}"
                                class="forgot-link forgot-link-alert"
                            >
                                Lupa password? Atur ulang di sini
                            </a>

                        </div>

                    @endif


                    <form
                        action="{{ route('login.post') }}"
                        method="POST"
                        class="login-form"
                    >

                        @csrf


                        {{-- EMAIL --}}
                        <div class="form-group">

                            <label
                                for="email"
                                class="form-label"
                            >
                                Email
                            </label>


                            <div class="input-wrapper">

                                <span class="input-icon">

                                    <svg
                                        width="17"
                                        height="17"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <rect
                                            x="3"
                                            y="5"
                                            width="18"
                                            height="14"
                                            rx="2"
                                        />
                                        <path d="m3 7 9 6 9-6"/>
                                    </svg>

                                </span>


                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Masukkan email"
                                    autocomplete="email"
                                    class="form-input"
                                    required
                                    autofocus
                                >

                            </div>

                        </div>


                        {{-- PASSWORD --}}
                        <div class="form-group">

                            <label
                                for="password"
                                class="form-label"
                            >
                                Password
                            </label>


                            <div class="input-wrapper">

                                <span class="input-icon">

                                    <svg
                                        width="17"
                                        height="17"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <rect
                                            x="4"
                                            y="10"
                                            width="16"
                                            height="11"
                                            rx="2"
                                        />
                                        <path
                                            d="M8 10V7a4 4 0 0 1 8 0v3"
                                        />
                                    </svg>

                                </span>


                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    class="form-input"
                                    required
                                >


                                <button
                                    type="button"
                                    class="password-toggle"
                                    id="passwordToggle"
                                    aria-label="Tampilkan password"
                                    title="Tampilkan password"
                                >

                                    <svg
                                        id="eyeOpen"
                                        width="17"
                                        height="17"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path
                                            d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"
                                        />
                                        <circle
                                            cx="12"
                                            cy="12"
                                            r="2.5"
                                        />
                                    </svg>


                                    <svg
                                        id="eyeClosed"
                                        width="17"
                                        height="17"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        style="display: none;"
                                    >
                                        <path d="M3 3l18 18"/>
                                        <path
                                            d="M10.6 10.6a2 2 0 0 0 2.8 2.8"
                                        />
                                        <path
                                            d="M9.9 5.1A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a18.7 18.7 0 0 1-3.2 3.9"
                                        />
                                        <path
                                            d="M6.2 6.2C3.6 8.1 2 12 2 12s3.5 7 10 7a10.6 10.6 0 0 0 4.1-.8"
                                        />
                                    </svg>

                                </button>

                            </div>

                        </div>


                        {{-- REMEMBER --}}
                        <div class="remember-row">

                            <label class="remember-label">

                                <input
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                >

                                <span>
                                    Ingat saya
                                </span>

                            </label>

                            {{-- LUPA PASSWORD (PERBAIKAN NO. 8) --}}
                            <a
                                href="{{ route('password.request') }}"
                                class="forgot-link"
                            >
                                Lupa password?
                            </a>

                        </div>


                        {{-- SUBMIT --}}
                        <button
                            type="submit"
                            class="submit-button"
                        >
                            Login ke Akun
                        </button>

                    </form>


                    {{-- REGISTER --}}
                    <div class="register-link">

                        Belum punya akun?

                        <a href="{{ route('register') }}">
                            Daftar sebagai peserta
                        </a>

                    </div>


                    {{-- SECURITY --}}
                    <div class="security-note">

                        <svg
                            width="12"
                            height="12"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path
                                d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"
                            />
                            <path d="m9 12 2 2 4-4"/>
                        </svg>

                        Data akun diproses secara aman oleh sistem.

                    </div>

                </div>

            </main>

        </div>

    </div>


    <script>

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                const password =
                    document.getElementById('password');

                const toggle =
                    document.getElementById('passwordToggle');

                const eyeOpen =
                    document.getElementById('eyeOpen');

                const eyeClosed =
                    document.getElementById('eyeClosed');


                if (
                    !password ||
                    !toggle ||
                    !eyeOpen ||
                    !eyeClosed
                ) {
                    return;
                }


                toggle.addEventListener(
                    'click',
                    function () {

                        const showPassword =
                            password.type === 'password';


                        password.type =
                            showPassword
                                ? 'text'
                                : 'password';


                        eyeOpen.style.display =
                            showPassword
                                ? 'none'
                                : 'block';


                        eyeClosed.style.display =
                            showPassword
                                ? 'block'
                                : 'none';


                        toggle.setAttribute(
                            'aria-label',
                            showPassword
                                ? 'Sembunyikan password'
                                : 'Tampilkan password'
                        );


                        toggle.setAttribute(
                            'title',
                            showPassword
                                ? 'Sembunyikan password'
                                : 'Tampilkan password'
                        );

                    }
                );

            }
        );

    </script>

</body>

</html>
