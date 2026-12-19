<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Gallery;
use App\Models\User;
use App\Settings\NotificationSettings;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

final class GalleryPublished extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Gallery $gallery) {}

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
        return app(NotificationSettings::class)->gallery_published;
    }

    /**
     * Get the database representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(User $notifiable): array
    {
        return FilamentNotification::make()
            ->title('Gallery published')
            ->body("\"{$this->gallery->title}\" is now available.")
            ->icon(Heroicon::OutlinedPhoto)
            ->status($this->gallery->status->getColor())
            ->getDatabaseMessage();
    }
}
