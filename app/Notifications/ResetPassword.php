<?php

declare(strict_types=1);

namespace App\Notifications;

use Filament\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

final class ResetPassword extends BaseResetPassword
{
    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Reset your password')
            ->markdown('mail.reset-password', [
                'user' => $notifiable,
                'url' => $this->url,
            ]);
    }
}
