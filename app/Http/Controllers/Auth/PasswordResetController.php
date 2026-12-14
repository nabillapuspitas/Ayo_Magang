<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

/*
|--------------------------------------------------------------------------
| LUPA PASSWORD / RESET PASSWORD (PERBAIKAN NO. 8)
|--------------------------------------------------------------------------
|
| Alur (Gambar 8):
| 1. Pengguna memasukkan email terdaftar.
| 2. Sistem mengirim tautan reset ke email (berlaku 60 menit,
|    lihat config/auth.php -> passwords.users.expire).
| 3. Pengguna membuat password baru, lalu diarahkan ke login.
|
*/

class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Tautan reset baru saja dikirim. Tunggu sebentar sebelum meminta lagi.',
                ]);
        }

        /*
        | Pesan dibuat sama untuk email terdaftar maupun tidak,
        | supaya orang lain tidak bisa mengecek email siapa saja
        | yang terdaftar.
        */
        return back()->with(
            'status',
            'Jika email tersebut terdaftar, tautan untuk membuat password baru sudah dikirim. Periksa kotak masuk atau folder spam.'
        );
    }

    public function edit(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => $status === Password::INVALID_TOKEN
                        ? 'Tautan reset sudah tidak berlaku atau sudah dipakai. Silakan minta tautan baru.'
                        : 'Email tidak sesuai dengan tautan reset.',
                ]);
        }

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil diubah. Silakan login dengan password baru.');
    }
}
