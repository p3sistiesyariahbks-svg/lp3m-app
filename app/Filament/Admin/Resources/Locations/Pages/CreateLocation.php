<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Locations\Pages;

use App\Filament\Admin\Resources\Locations\LocationResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

final class CreateLocation extends CreateRecord
{
    protected static string $resource = LocationResource::class;

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Location created')
            ->success()
            ->body('The location has been created successfully.');
    }
}
