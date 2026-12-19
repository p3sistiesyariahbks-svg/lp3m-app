<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Programs\Pages;

use App\Enums\ProgramStatus;
use App\Filament\Workspace\Resources\Programs\ProgramResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

final class EditProgram extends EditRecord
{
    protected static string $resource = ProgramResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return [
            ...$data,
            'status' => ProgramStatus::Submitted,
            'submitted_at' => now(),
            'note' => null,
        ];
    }

    protected function afterSave(): void
    {
        $this->record->refresh();
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Program submitted')
            ->success()
            ->body('The program has been submitted successfully.');
    }
}
