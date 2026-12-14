<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

/*
|--------------------------------------------------------------------------
| EMAIL LUPA PASSWORD (PERBAIKAN NO. 8)
|--------------------------------------------------------------------------
*/

class ResetPasswordIndonesia extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $menit = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire');

        return (new MailMessage)
            ->subject('Reset Password - Portal Magang Diskominfo Grobogan')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Kami menerima permintaan untuk mengatur ulang password akun Anda.')
            ->action('Buat Password Baru', $url)
            ->line('Tautan ini hanya berlaku selama ' . $menit . ' menit.')
            ->line('Jika Anda tidak meminta reset password, abaikan email ini. Password Anda tidak akan berubah.')
            ->salutation('Salam, Diskominfo Kabupaten Grobogan');
    }
}
