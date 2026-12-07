<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Config;

class CustomVerifyEmailNotification extends VerifyEmail
{
    /**
     * Build the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);
        $expireMinutes = (int) Config::get('auth.verification.expire', 60);

        return (new MailMessage)
            ->subject(__('ui.verify_email_subject'))
            ->markdown('emails.verify_email', [
                'userName' => $notifiable->name,
                'verificationUrl' => $verificationUrl,
                'expireMinutes' => $expireMinutes,
            ]);
    }
}
