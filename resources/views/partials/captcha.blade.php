{{-- CAPTCHA HITUNGAN: dipakai di login, registrasi, dan lupa password --}}
@if(\App\Services\CaptchaService::aktif())
    @php($captcha = app(\App\Services\CaptchaService::class)->buat())

    <style>
        .captcha-kotak { margin: 18px 0; }
        .captcha-kotak .captcha-label { display: block; margin-bottom: 7px; color: #334155; font-size: 12px; font-weight: 700; }
        .captcha-baris { display: flex; align-items: stretch; gap: 10px; }
        .captcha-soal { display: grid; place-items: center; flex: 0 0 auto; min-width: 104px; padding: 0 14px; border: 1px solid #bfdbfe; border-radius: 11px; color: #1e3a8a; background: #eff6ff; font-size: 16px; font-weight: 800; white-space: nowrap; }
        .captcha-baris input.captcha-jawaban { display: block; flex: 1 1 auto; width: 100%; min-width: 0; height: 46px; margin: 0; padding: 10px 14px; border: 1px solid #d8e1ec; border-radius: 11px; outline: none; color: #172033; background: #fff; font-size: 14px; box-sizing: border-box; }
        .captcha-baris input.captcha-jawaban:focus { border-color: #60a5fa; box-shadow: 0 0 0 4px rgba(37, 99, 235, .08); }
    </style>

    <div class="captcha-kotak">
        <label for="captcha" class="captcha-label">Verifikasi keamanan: berapa hasilnya?</label>

        <div class="captcha-baris">
            <span class="captcha-soal" id="captcha-soal">{{ $captcha['soal'] }}</span>
            <input
                type="text"
                id="captcha"
                name="captcha"
                class="captcha-jawaban"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="2"
                placeholder="Jawaban"
                autocomplete="off"
                aria-describedby="captcha-soal"
                required
            >
        </div>

        <input type="hidden" name="captcha_token" value="{{ $captcha['token'] }}">
    </div>
@endif
