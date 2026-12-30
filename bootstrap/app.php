<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(
    basePath: dirname(__DIR__)
)
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    // =====================================================
    // MIDDLEWARE
    // =====================================================
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([

            // Hanya user dengan role admin
            // yang boleh mengakses area admin.
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'superadmin' => \App\Http\Middleware\SuperAdminMiddleware::class,
            'catat.aktivitas' => \App\Http\Middleware\CatatAktivitasAdmin::class,

            // Soal hitungan di login, registrasi, dan lupa password.
            'captcha' => \App\Http\Middleware\PeriksaCaptcha::class,

            // Hanya user dengan role mahasiswa
            // yang boleh mengakses area mahasiswa.
            'mahasiswa' => \App\Http\Middleware\MahasiswaMiddleware::class,

        ]);

        // Webhook bot Telegram dikirim oleh server Telegram (tanpa token CSRF).
        $middleware->validateCsrfTokens(except: [
            'telegram/webhook/*',
        ]);

    })

    // =====================================================
    // EXCEPTIONS
    // =====================================================
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })

    // =====================================================
    // CREATE APPLICATION
    // =====================================================
    ->create();