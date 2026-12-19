<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Documents\Pages;

use App\Enums\StatusType;
use App\Filament\Admin\Resources\Documents\DocumentResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

final class CreateDocument extends CreateRecord
{
    protected static string $resource = DocumentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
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
            ->title('Document created')
            ->success()
            ->body('The document has been created successfully.');
    }
}
