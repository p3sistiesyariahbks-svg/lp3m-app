<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\GalleryVideos\Pages;

use App\Filament\Admin\Resources\GalleryVideos\GalleryVideoResource;
use App\Filament\Admin\Resources\GalleryVideos\Widgets\GalleryVideoStatsOverview;
use Filament\Actions\CreateAction;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

final class ListGalleryVideos extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = GalleryVideoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('New Video'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            GalleryVideoStatsOverview::class,
        ];
    }
}
