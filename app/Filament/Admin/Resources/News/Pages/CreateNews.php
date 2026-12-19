<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\News\Pages;

use App\Enums\StatusType;
use App\Filament\Admin\Resources\News\NewsResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

final class CreateNews extends CreateRecord
{
    protected static string $resource = NewsResource::class;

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
            ->title('News created')
            ->success()
            ->body('The news has been created successfully.');
    }
}
