<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Programs\Pages;

use App\Enums\ProgramStatus;
use App\Filament\Workspace\Resources\Programs\ProgramResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

final class CreateProgram extends CreateRecord
{
    protected static string $resource = ProgramResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return [
            ...$data,
            'user_id' => auth()->id(),
            'status' => ProgramStatus::Submitted,
            'submitted_at' => now(),
        ];
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Program submitted')
            ->success()
            ->body('The program has been submitted successfully.');
    }
}
