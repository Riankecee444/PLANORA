<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    /**
     * Build the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $resetUrl = $this->resetUrl($notifiable);
        $expireMinutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('Atur Ulang Kata Sandi - PLANORA')
            ->greeting('Halo,')
            ->line('Anda menerima email ini karena kami menerima permintaan untuk mengatur ulang kata sandi akun PLANORA Anda.')
            ->action('Atur Ulang Kata Sandi', $resetUrl)
            ->line("Tautan ini akan kedaluwarsa dalam {$expireMinutes} menit.")
            ->line('Jika Anda tidak merasa meminta pengaturan ulang kata sandi, abaikan email ini.')
            ->salutation('Salam, Tim PLANORA');
    }
}
