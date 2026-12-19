<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Supervisions\Pages;

use App\Enums\ProgramStatus;
use App\Filament\Workspace\Resources\Supervisions\Actions\ReviewProgramAction;
use App\Filament\Workspace\Resources\Supervisions\SupervisionResource;
use App\Models\Program;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

final class ViewSupervision extends ViewRecord
{
    protected static string $resource = SupervisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('grade')
                ->label('Grade')
                ->outlined()
                ->icon(Heroicon::OutlinedAcademicCap)
                ->url(fn (Program $record): string => SupervisionResource::getUrl('grades', ['record' => $record]))
                ->disabled(fn (Program $record): bool => $record->status !== ProgramStatus::Approved)
                ->visible(fn (Program $record): bool => $record->has_grades),
            ReviewProgramAction::make(),
        ];
    }
}
