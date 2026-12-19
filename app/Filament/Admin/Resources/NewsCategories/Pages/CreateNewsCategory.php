<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\NewsCategories\Pages;

use App\Enums\TaxonomyType;
use App\Filament\Admin\Resources\NewsCategories\NewsCategoryResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

final class CreateNewsCategory extends CreateRecord
{
    protected static string $resource = NewsCategoryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = TaxonomyType::News;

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
