<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Enums\RoleType;
use App\Filament\Admin\Resources\Programs\ProgramResource;
use App\Filament\Workspace\Resources\Supervisions\SupervisionResource;
use App\Models\Program;
use App\Models\User;
use App\Settings\NotificationSettings;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

final class ProgramSubmitted extends Notification implements ShouldQueue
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
        return ['database'];
    }

    /**
     * Determine if the notification should be sent.
     */
    public function shouldSend(object $notifiable, string $channel): bool
    {
        return app(NotificationSettings::class)->program_submitted;
    }

    /**
     * Get the database representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(User $notifiable): array
    {
        return FilamentNotification::make()
            ->title('Program submitted')
            ->body("{$this->program->user->name} submitted \"{$this->program->theme}\".")
            ->icon(Heroicon::OutlinedBriefcase)
            ->status($this->program->status->getColor())
            ->actions([
                Action::make('view')
                    ->label('View')
                    ->link()
                    ->markAsRead()
                    ->url(
                        $notifiable->hasAnyRole([
                            RoleType::SuperAdmin,
                            RoleType::Admin,
                        ])
                            ? ProgramResource::getUrl('view', ['record' => $this->program], panel: 'admin')
                            : SupervisionResource::getUrl('view', ['record' => $this->program], panel: 'workspace')
                    ),
            ])
            ->getDatabaseMessage();
    }
}
