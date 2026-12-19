<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Filament\Admin\Resources\Backups\BackupResource;
use Illuminate\Notifications\Messages\MailMessage;
use Spatie\Backup\Notifications\Notifications\BackupWasSuccessfulNotification as BaseNotification;

final class BackupWasSuccessfulNotification extends BaseNotification
{
    /**
     * Get the mail representation of the notification.
     */
    public function toMail(): MailMessage
    {
        return (new MailMessage)
            ->subject('Backup completed')
            ->markdown('mail.backup-completed', [
                'details' => $this->backupDestinationProperties(),
                'url' => BackupResource::getUrl('index', panel: 'admin'),
            ]);
    }
}
