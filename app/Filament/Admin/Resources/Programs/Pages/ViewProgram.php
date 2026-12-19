<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Programs\Pages;

use App\Enums\ProgramStatus;
use App\Filament\Admin\Resources\Programs\Actions\ReviewProgramAction;
use App\Filament\Admin\Resources\Programs\ProgramResource;
use App\Models\Program;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

final class ViewProgram extends ViewRecord
{
    protected static string $resource = ProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('grade')
                ->label('Grade')
                ->outlined()
                ->icon(Heroicon::OutlinedAcademicCap)
                ->url(fn (Program $record): string => ProgramResource::getUrl('grades', ['record' => $record]))
                ->disabled(fn (Program $record): bool => $record->status !== ProgramStatus::Approved)
                ->visible(fn (Program $record): bool => $record->has_grades),
            ReviewProgramAction::make(),
        ];
    }
}
