<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\GalleryCategories\Pages;

use App\Filament\Admin\Resources\GalleryCategories\GalleryCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

final class EditGalleryCategory extends EditRecord
{
    protected static string $resource = GalleryCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Delete')
                ->successNotification(
                    Notification::make()
                        ->title('Category deleted')
                        ->success()
                        ->body('The category has been deleted successfully.'),
                ),
        ];
    }

    protected function afterSave(): void
    {
        $this->refreshFormData([
            'slug',
        ]);
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Category updated')
            ->success()
            ->body('The category has been saved successfully.');
    }
}
