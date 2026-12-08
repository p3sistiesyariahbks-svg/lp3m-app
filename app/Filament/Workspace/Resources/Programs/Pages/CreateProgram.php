<?php

namespace App\Filament\Workspace\Resources\Programs\Pages;

use App\Enums\ProgramStatus;
use App\Filament\Workspace\Resources\Programs\ProgramResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProgram extends CreateRecord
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
}
