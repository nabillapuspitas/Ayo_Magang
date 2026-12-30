<?php

namespace App\Http\Middleware;

use App\Services\CaptchaService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PeriksaCaptcha
{
    public function __construct(private CaptchaService $captcha)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! CaptchaService::aktif()) {
            return $next($request);
        }

        $pesan = $this->captcha->periksa(
            $request->input('captcha_token'),
            $request->input('captcha')
        );

        if ($pesan !== null) {
            return back()
                ->withInput($request->except('password', 'password_confirmation', 'captcha', 'captcha_token'))
                ->withErrors(['captcha' => $pesan]);
        }

        return $next($request);
    }
}
