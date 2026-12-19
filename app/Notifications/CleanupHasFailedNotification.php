<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Filament\Admin\Resources\Backups\BackupResource;
use Illuminate\Notifications\Messages\MailMessage;
use Spatie\Backup\Notifications\Notifications\CleanupHasFailedNotification as BaseNotification;

final class CleanupHasFailedNotification extends BaseNotification
{
    /**
     * Get the mail representation of the notification.
     */
    public function toMail(): MailMessage
    {
        return (new MailMessage)
            ->subject('Cleanup failed')
            ->markdown('mail.cleanup-failed', [
                'error' => $this->event->exception->getMessage(),
                'details' => $this->backupDestinationProperties(),
                'url' => BackupResource::getUrl('index', panel: 'admin'),
            ]);
    }
}
