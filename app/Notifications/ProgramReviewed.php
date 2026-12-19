<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Filament\Workspace\Resources\Programs\ProgramResource;
use App\Models\Program;
use App\Models\User;
use App\Settings\NotificationSettings;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class ProgramReviewed extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Program $program) {}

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
        return app(NotificationSettings::class)->program_reviewed;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Program reviewed')
            ->markdown('mail.program-reviewed', [
                'program' => $this->program,
                'url' => ProgramResource::getUrl('view', ['record' => $this->program], panel: 'workspace'),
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
            ->title('Program reviewed')
            ->body("\"{$this->program->theme}\" was marked as {$this->program->status->getLabel()}.")
            ->icon(Heroicon::OutlinedBriefcase)
            ->status($this->program->status->getColor())
            ->actions([
                Action::make('view')
                    ->label('View')
                    ->link()
                    ->markAsRead()
                    ->url(ProgramResource::getUrl('view', ['record' => $this->program], panel: 'workspace')),
            ])
            ->getDatabaseMessage();
    }
}
