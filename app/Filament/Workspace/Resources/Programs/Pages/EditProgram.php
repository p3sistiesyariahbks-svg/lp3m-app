<?php

namespace App\Filament\Workspace\Resources\Programs\Pages;

use App\Enums\ProgramStatus;
use App\Filament\Workspace\Resources\Programs\ProgramResource;
use Filament\Resources\Pages\EditRecord;

class EditProgram extends EditRecord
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
}
