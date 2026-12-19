<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Filament\Admin\Resources\Backups\BackupResource;
use Illuminate\Notifications\Messages\MailMessage;
use Spatie\Backup\Notifications\Notifications\BackupHasFailedNotification as BaseNotification;

final class BackupHasFailedNotification extends BaseNotification
{
    /**
     * Get the mail representation of the notification.
     */
    public function toMail(): MailMessage
    {
        return (new MailMessage)
            ->subject('Backup failed')
            ->markdown('mail.backup-failed', [
                'error' => $this->event->exception->getMessage(),
                'details' => $this->backupDestinationProperties(),
                'url' => BackupResource::getUrl('index', panel: 'admin'),
            ]);
    }
}
