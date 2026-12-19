<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Placements\Pages;

use App\Filament\Workspace\Resources\Placements\PlacementResource;
use Filament\Resources\Pages\ListRecords;

final class ListPlacements extends ListRecords
{
    protected static string $resource = PlacementResource::class;
}
