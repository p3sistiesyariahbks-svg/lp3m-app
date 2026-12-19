<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\GalleryVideos\Pages;

use App\Enums\StatusType;
use App\Filament\Admin\Resources\GalleryVideos\GalleryVideoResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

final class EditGalleryVideo extends EditRecord
{
    protected static string $resource = GalleryVideoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Delete')
                ->successNotification(
                    Notification::make()
                        ->title('Video deleted')
                        ->success()
                        ->body('The video has been deleted successfully.'),
                ),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['published_date'] = $this->record->published_at?->toDateString();
        $data['published_time'] = $this->record->published_at?->format('H:i');
        $data['seo_title'] = $this->record->seoMeta?->title;
        $data['meta_description'] = $this->record->seoMeta?->description;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($data['status'] === StatusType::Scheduled) {
            $data['published_at'] = "{$this->data['published_date']} {$this->data['published_time']}";
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $this->refreshFormData([
            'slug',
        ]);

        $this->record->saveSEO([
            'title' => $this->data['seo_title'],
            'description' => $this->data['meta_description'],
        ]);
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Video updated')
            ->success()
            ->body('The video has been saved successfully.');
    }
}
