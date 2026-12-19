<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Filament\Admin\Resources\Registrations\RegistrationResource;
use App\Models\Registration;
use App\Models\User;
use App\Settings\NotificationSettings;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

final class RegistrationSubmitted extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Registration $registration) {}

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
        return app(NotificationSettings::class)->registration_submitted;
    }

    /**
     * Get the database representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(User $notifiable): array
    {
        return FilamentNotification::make()
            ->title('Registration submitted')
            ->body("{$this->registration->user->name} registered for {$this->registration->period->name}.")
            ->icon(Heroicon::OutlinedClipboardDocumentList)
            ->status($this->registration->status->getColor())
            ->actions([
                Action::make('view')
                    ->label('View')
                    ->link()
                    ->markAsRead()
                    ->url(RegistrationResource::getUrl('view', ['record' => $this->registration], panel: 'admin')),
            ])
            ->getDatabaseMessage();
    }
}
