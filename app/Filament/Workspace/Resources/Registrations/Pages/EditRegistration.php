<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Registrations\Pages;

use App\Enums\RegistrationStatus;
use App\Filament\Workspace\Resources\Registrations\RegistrationResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

final class EditRegistration extends EditRecord
{
    protected static string $resource = RegistrationResource::class;

    protected function getFormActions(): array
    {
        return [];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return [
            ...$data,
            'status' => RegistrationStatus::Submitted,
            'submitted_at' => now(),
            'note' => null,
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Registration submitted')
            ->success()
            ->body('The registration has been submitted successfully.');
    }
}
