<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Filament\Admin\Resources\Backups\BackupResource;
use App\Models\User;
use App\Settings\NotificationSettings;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

final class BackupFailed extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Determine if the notification should be sent.
     */
    public function shouldSend(object $notifiable, string $channel): bool
    {
        return app(NotificationSettings::class)->backup_failed;
    }

    /**
     * Get the database representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(User $notifiable): array
    {
        return FilamentNotification::make()
            ->title('Backup failed')
            ->body('The latest backup could not be completed.')
            ->icon(Heroicon::OutlinedArchiveBox)
            ->danger()
            ->actions([
                Action::make('view')
                    ->label('View')
                    ->link()
                    ->markAsRead()
                    ->url(BackupResource::getUrl('index', panel: 'admin')),
            ])
            ->getDatabaseMessage();
    }
}
