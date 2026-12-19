<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Filament\Workspace\Resources\Registrations\RegistrationResource;
use App\Models\Registration;
use App\Models\User;
use App\Settings\NotificationSettings;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class RegistrationReviewed extends Notification implements ShouldQueue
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
        return ['database', 'mail'];
    }

    /**
     * Determine if the notification should be sent.
     */
    public function shouldSend(object $notifiable, string $channel): bool
    {
        return app(NotificationSettings::class)->registration_reviewed;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Registration reviewed')
            ->markdown('mail.registration-reviewed', [
                'registration' => $this->registration,
                'url' => RegistrationResource::getUrl('view', ['record' => $this->registration], panel: 'workspace'),
            ]);
    }

    /**
     * Get the database representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(User $notifiable): array
    {
        return FilamentNotification::make()
            ->title('Registration reviewed')
            ->body("Your registration for {$this->registration->period->name} was marked as {$this->registration->status->getLabel()}.")
            ->icon(Heroicon::OutlinedClipboardDocumentList)
            ->status($this->registration->status->getColor())
            ->actions([
                Action::make('view')
                    ->label('View')
                    ->link()
                    ->markAsRead()
                    ->url(RegistrationResource::getUrl('view', ['record' => $this->registration], panel: 'workspace')),
            ])
            ->getDatabaseMessage();
    }
}
