<?php

namespace App\Filament\Admin\Resources\Programs\Pages;

use App\Enums\ProgramStatus;
use App\Filament\Admin\Resources\Programs\Actions\ReviewProgramAction;
use App\Filament\Admin\Resources\Programs\ProgramResource;
use App\Models\Program;
use Filament\Resources\Pages\ViewRecord;

class ViewProgram extends ViewRecord
{
    protected static string $resource = ProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ReviewProgramAction::make()
                ->label('Review Program')
                ->disabled(fn (Program $record): bool => $record->status === ProgramStatus::Draft),
        ];
    }
}
