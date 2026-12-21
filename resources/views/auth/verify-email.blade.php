<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Verifikasi Email | Portal Magang Diskominfo</title>

    @include('partials.design-system')

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: var(--ds-font);

            background:
                radial-gradient(
                    circle at 15% 20%,
                    rgba(37, 99, 235, 0.16),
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
                0 24px 24px rgba(15, 23, 42, 0.10),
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
                    #1D4ED8,
                    #0F3D7A
                );

            color: white;

            font-size: 27px;
            font-weight: 700;

            box-shadow:
                0 12px 28px rgba(15, 61, 122, 0.25);
        }

        .brand-title {
            font-size: 18px;
            font-weight: 700;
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

            background: #EFF6FF;

            color: #0F3D7A;

            font-size: 42px;

            border: 8px solid #f8fafc;
            box-shadow:
                0 0 0 1px #DBEAFE;
        }

        .title {
            font-size: 27px;
            line-height: 1.25;

            font-weight: 700;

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
                    #1D4ED8,
                    #0F3D7A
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
                0 10px 24px rgba(15, 61, 122, 0.20);
        }

        .verify-button:hover {
            transform: translateY(-1px);

            box-shadow:
                0 14px 30px rgba(15, 61, 122, 0.27);
        }

        .verify-button:active {
            transform: translateY(0);
        }

        .help-text {
            margin-top: 22px;

            font-size: 12px;

            line-height: 1.7;

            color: #64748B;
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
        .otp-form { display: grid; gap: 10px; margin-bottom: 10px; text-align: left; }
        .otp-label { font-size: 13px; font-weight: 600; color: #334155; }
        .otp-input { width: 100%; padding: 14px; border: 1.5px solid #CBD5E1; border-radius: 14px; font-size: 26px; letter-spacing: .5em; text-align: center; font-weight: 700; box-sizing: border-box; }
        .otp-input:focus { outline: none; border-color: #2563EB; box-shadow: 0 0 0 4px rgba(37, 99, 235, .15); }
        .resend-link { margin-top: 12px; background: none; border: 0; color: #2563EB; font: inherit; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: underline; width: 100%; }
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
                <img src="{{ asset('images/logo-grobogan.png') }}" alt="Logo Kabupaten Grobogan" class="logo-grobogan">
            </div>

            <div class="brand-title">
                Portal Magang Diskominfo
            </div>

            <div class="brand-subtitle">
                Dinas Komunikasi dan Informatika
            </div>

        </div>


        @php($metode = $metode ?? 'email')

        {{-- =========================================================
             ICON & JUDUL SESUAI METODE VERIFIKASI
        ========================================================== --}}
        <div class="email-icon">
            @if($metode === 'whatsapp') 💬 @elseif($metode === 'telegram') ✈ @elseif($metode === 'manual') ⏳ @else ✉ @endif
        </div>

        <h1 class="title">
            @if($metode === 'whatsapp')
                Verifikasi Akun lewat WhatsApp
            @elseif($metode === 'telegram')
                Verifikasi Akun lewat Telegram
            @elseif($metode === 'manual')
                Menunggu Aktivasi Akun
            @else
                Verifikasi Email Anda
            @endif
        </h1>

        <p class="description">
            @if($metode === 'whatsapp')
                Kami mengirim kode 6 angka ke WhatsApp
                <strong>{{ $nomorSamar ?? '' }}</strong>.
                Masukkan kode tersebut untuk mengaktifkan akun.
            @elseif($metode === 'telegram')
                Tekan tombol di bawah untuk membuka bot Telegram Diskominfo,
                lalu tekan <strong>Start</strong>. Akun akan aktif otomatis.
            @elseif($metode === 'manual')
                Akun Anda sudah dibuat dan sedang menunggu aktivasi oleh
                admin Diskominfo Kabupaten Grobogan. Silakan cek kembali halaman ini nanti.
            @else
                Terima kasih telah mendaftar di Portal Magang Diskominfo.
                Sebelum melanjutkan, silakan verifikasi alamat email
                yang kamu gunakan saat membuat akun.
            @endif
        </p>

        @auth
            @if($metode === 'email')
                <div class="email-address">
                    {{ auth()->user()->email }}
                </div>
            @endif
        @endauth


        {{-- =========================================================
             PESAN
        ========================================================== --}}
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if (session('gagal'))
            <div class="alert alert-error">{{ session('gagal') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif


        {{-- =========================================================
             AKSI SESUAI METODE
        ========================================================== --}}
        @if($metode === 'whatsapp')

            <form method="POST" action="{{ route('verification.otp') }}" class="otp-form">
                @csrf
                <label for="kode" class="otp-label">Kode verifikasi</label>
                <input id="kode" name="kode" class="otp-input" inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                       autocomplete="one-time-code" placeholder="••••••" required autofocus>
                <button type="submit" class="verify-button">Verifikasi Akun</button>
            </form>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="resend-link">Kirim ulang kode ke WhatsApp</button>
            </form>

            <p class="help-text">
                Kode berlaku 10 menit. Jika nomor WhatsApp salah atau kode tidak masuk,
                hubungi admin Diskominfo agar akun diaktifkan.
            </p>

        @elseif($metode === 'telegram')

            @if($tautanTelegram)
                <a href="{{ $tautanTelegram }}" target="_blank" rel="noopener" class="verify-button" style="display:block;text-align:center;text-decoration:none;">
                    Buka Bot Telegram
                </a>
                <a href="{{ route('verification.notice') }}" class="resend-link" style="display:block;text-align:center;">
                    Sudah menekan Start? Muat ulang halaman ini
                </a>
            @else
                <div class="alert alert-error">Bot Telegram belum dikonfigurasi. Hubungi admin Diskominfo.</div>
            @endif

            <p class="help-text">
                Tautan berlaku 60 menit. Pastikan aplikasi Telegram sudah terpasang dan masuk dengan akun Anda.
            </p>

        @elseif($metode === 'manual')

            <a href="{{ route('verification.notice') }}" class="verify-button" style="display:block;text-align:center;text-decoration:none;">
                Cek Status Aktivasi
            </a>

            <p class="help-text">
                Jika akun belum aktif dalam waktu lama, hubungi admin Diskominfo
                melalui kontak yang tertera di halaman beranda.
            </p>

        @else

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="verify-button">Kirim Ulang Email Verifikasi</button>
            </form>

            <p class="help-text">
                Belum menerima email?
                Periksa folder <strong>Spam</strong> atau
                <strong>Promosi</strong> pada Gmail kamu.
                Jika masih belum ada, klik tombol di atas untuk
                mengirim ulang email verifikasi.
            </p>

        @endif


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