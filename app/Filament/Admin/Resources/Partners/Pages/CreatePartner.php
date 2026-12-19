<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Partners\Pages;

use App\Enums\StatusType;
use App\Filament\Admin\Resources\Partners\PartnerResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

final class CreatePartner extends CreateRecord
{
    protected static string $resource = PartnerResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if ($data['status'] === StatusType::Scheduled) {
            $data['published_at'] = "{$this->data['published_date']} {$this->data['published_time']}";
        }

        return $data;
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Partner created')
            ->success()
            ->body('The partner has been created successfully.');
    }
}
