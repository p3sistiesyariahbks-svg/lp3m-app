<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\GalleryPhotos\Pages;

use App\Enums\GalleryType;
use App\Enums\StatusType;
use App\Filament\Admin\Resources\GalleryPhotos\GalleryPhotoResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

final class CreateGalleryPhoto extends CreateRecord
{
    protected static string $resource = GalleryPhotoResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = GalleryType::Photos;

        if ($data['status'] === StatusType::Scheduled) {
            $data['published_at'] = "{$this->data['published_date']} {$this->data['published_time']}";
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->saveSEO([
            'title' => $this->data['seo_title'],
            'description' => $this->data['meta_description'],
        ]);
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Photo created')
            ->success()
            ->body('The photo has been created successfully.');
    }
}
