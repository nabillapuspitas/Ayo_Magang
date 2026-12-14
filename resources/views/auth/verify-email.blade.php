<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Verifikasi Email | Portal Magang Diskominfo</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family:
                Inter,
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;

            background:
                radial-gradient(
                    circle at 15% 20%,
                    rgba(99, 102, 241, 0.16),
                    transparent 32%
                ),
                radial-gradient(
                    circle at 85% 80%,
                    rgba(20, 184, 166, 0.14),
                    transparent 30%
                ),
                #f8fafc;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 24px;
        }

        .verify-wrapper {
            width: 100%;
            max-width: 500px;
        }

        .verify-card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(226, 232, 240, 0.9);

            border-radius: 24px;

            padding: 42px 38px;

            box-shadow:
                0 24px 70px rgba(15, 23, 42, 0.10),
                0 4px 16px rgba(15, 23, 42, 0.04);

            text-align: center;
        }

        .brand {
            margin-bottom: 30px;
        }

        .brand-logo {
            width: 64px;
            height: 64px;

            margin: 0 auto 16px;

            border-radius: 18px;

            display: flex;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(
                    135deg,
                    #6366f1,
                    #4f46e5
                );

            color: white;

            font-size: 27px;
            font-weight: 800;

            box-shadow:
                0 12px 28px rgba(79, 70, 229, 0.25);
        }

        .brand-title {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
        }

        .brand-subtitle {
            margin-top: 5px;

            font-size: 13px;
            color: #64748b;
        }

        .email-icon {
            width: 92px;
            height: 92px;

            margin: 0 auto 24px;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #eef2ff;

            color: #4f46e5;

            font-size: 42px;

            border: 8px solid #f8fafc;
            box-shadow:
                0 0 0 1px #e0e7ff;
        }

        .title {
            font-size: 27px;
            line-height: 1.25;

            font-weight: 800;

            color: #0f172a;

            margin-bottom: 12px;
        }

        .description {
            color: #64748b;

            font-size: 14px;

            line-height: 1.7;

            margin-bottom: 8px;
        }

        .email-address {
            display: inline-block;

            margin: 8px 0 24px;

            padding: 8px 13px;

            border-radius: 10px;

            background: #f1f5f9;

            color: #334155;

            font-size: 13px;
            font-weight: 700;

            max-width: 100%;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .alert {
            border-radius: 12px;

            padding: 12px 14px;

            margin-bottom: 20px;

            font-size: 13px;

            line-height: 1.5;

            text-align: left;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }

        .verify-button {
            width: 100%;

            border: none;

            border-radius: 13px;

            padding: 14px 18px;

            background:
                linear-gradient(
                    135deg,
                    #6366f1,
                    #4f46e5
                );

            color: white;

            font-size: 14px;
            font-weight: 700;

            cursor: pointer;

            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease,
                opacity 0.2s ease;

            box-shadow:
                0 10px 24px rgba(79, 70, 229, 0.20);
        }

        .verify-button:hover {
            transform: translateY(-1px);

            box-shadow:
                0 14px 30px rgba(79, 70, 229, 0.27);
        }

        .verify-button:active {
            transform: translateY(0);
        }

        .help-text {
            margin-top: 22px;

            font-size: 12px;

            line-height: 1.7;

            color: #94a3b8;
        }

        .logout-form {
            margin-top: 18px;
        }

        .logout-button {
            background: transparent;

            border: none;

            color: #64748b;

            font-size: 13px;

            font-weight: 600;

            cursor: pointer;

            text-decoration: underline;

            text-underline-offset: 3px;
        }

        .logout-button:hover {
            color: #334155;
        }

        @media (max-width: 480px) {

            body {
                padding: 16px;
            }

            .verify-card {
                padding: 32px 22px;

                border-radius: 20px;
            }

            .title {
                font-size: 23px;
            }

            .email-icon {
                width: 82px;
                height: 82px;

                font-size: 36px;
            }
        }
    </style>
</head>

<body>

<div class="verify-wrapper">

    <div class="verify-card">

        {{-- =========================================================
             BRAND
        ========================================================== --}}
        <div class="brand">

            <div class="brand-logo">
                DM
            </div>

            <div class="brand-title">
                Portal Magang Diskominfo
            </div>

            <div class="brand-subtitle">
                Dinas Komunikasi dan Informatika
            </div>

        </div>


        {{-- =========================================================
             ICON EMAIL
        ========================================================== --}}
        <div class="email-icon">
            ✉
        </div>


        {{-- =========================================================
             TITLE
        ========================================================== --}}
        <h1 class="title">
            Verifikasi Email Anda
        </h1>


        {{-- =========================================================
             DESCRIPTION
        ========================================================== --}}
        <p class="description">
            Terima kasih telah mendaftar di Portal Magang Diskominfo.
            Sebelum melanjutkan, silakan verifikasi alamat email
            yang kamu gunakan saat membuat akun.
        </p>


        {{-- =========================================================
             EMAIL USER
        ========================================================== --}}
        @auth

            <div class="email-address">
                {{ auth()->user()->email }}
            </div>

        @endauth


        {{-- =========================================================
             SUCCESS MESSAGE
        ========================================================== --}}
        @if (session('status'))

            <div class="alert alert-success">
                {{ session('status') }}
            </div>

        @endif


        {{-- =========================================================
             VALIDATION / ERROR MESSAGE
        ========================================================== --}}
        @if ($errors->any())

            <div class="alert alert-error">

                {{ $errors->first() }}

            </div>

        @endif


        {{-- =========================================================
             SUCCESS FROM REGISTER
        ========================================================== --}}
        @if (session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif


        {{-- =========================================================
             RESEND VERIFICATION EMAIL
        ========================================================== --}}
        <form
            method="POST"
            action="{{ route('verification.send') }}"
        >

            @csrf

            <button
                type="submit"
                class="verify-button"
            >
                Kirim Ulang Email Verifikasi
            </button>

        </form>


        {{-- =========================================================
             INFORMATION
        ========================================================== --}}
        <p class="help-text">
            Belum menerima email?
            Periksa folder <strong>Spam</strong> atau
            <strong>Promosi</strong> pada Gmail kamu.
            Jika masih belum ada, klik tombol di atas untuk
            mengirim ulang email verifikasi.
        </p>


        {{-- =========================================================
             LOGOUT
        ========================================================== --}}
        <form
            method="POST"
            action="{{ route('logout') }}"
            class="logout-form"
        >

            @csrf

            <button
                type="submit"
                class="logout-button"
            >
                Keluar dari akun
            </button>

        </form>

    </div>

</div>

</body>
</html>