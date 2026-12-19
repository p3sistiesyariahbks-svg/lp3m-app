<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\DocumentCategories\Pages;

use App\Filament\Admin\Resources\DocumentCategories\DocumentCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

final class EditDocumentCategory extends EditRecord
{
    protected static string $resource = DocumentCategoryResource::class;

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
