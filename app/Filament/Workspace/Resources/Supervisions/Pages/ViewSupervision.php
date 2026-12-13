<?php

namespace App\Filament\Workspace\Resources\Supervisions\Pages;

use App\Filament\Workspace\Resources\Supervisions\Actions\ReviewProgramAction;
use App\Filament\Workspace\Resources\Supervisions\SupervisionResource;
use Filament\Resources\Pages\ViewRecord;

class ViewSupervision extends ViewRecord
{
    protected static string $resource = SupervisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ReviewProgramAction::make(),
        ];
    }
}
