<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\GalleryCategories\Pages;

use App\Enums\TaxonomyType;
use App\Filament\Admin\Resources\GalleryCategories\GalleryCategoryResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

final class CreateGalleryCategory extends CreateRecord
{
    protected static string $resource = GalleryCategoryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = TaxonomyType::Gallery;

        return $data;
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Category created')
            ->success()
            ->body('The category has been created successfully.');
    }
}
