<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MahasiswaMiddleware
{
    /**
     * Menentukan apakah request boleh masuk
     * ke area mahasiswa.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        if (!$request->user() || !$request->user()->isMahasiswa()) {
            abort(403, 'Akses hanya untuk mahasiswa.');
        }

        return $next($request);
    }
}