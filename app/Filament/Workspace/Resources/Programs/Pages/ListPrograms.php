<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Programs\Pages;

use App\Filament\Workspace\Resources\Programs\ProgramResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

final class ListPrograms extends ListRecords
{
    protected static string $resource = ProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('New Program'),
        ];
    }
}
