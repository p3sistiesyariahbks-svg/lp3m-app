<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\DocumentCategories\Pages;

use App\Enums\TaxonomyType;
use App\Filament\Admin\Resources\DocumentCategories\DocumentCategoryResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

final class CreateDocumentCategory extends CreateRecord
{
    protected static string $resource = DocumentCategoryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = TaxonomyType::Documents;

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
