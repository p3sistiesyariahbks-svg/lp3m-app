<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Menus\Pages;

use App\Filament\Admin\Resources\Menus\MenuResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

final class CreateMenu extends CreateRecord
{
    protected static string $resource = MenuResource::class;

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Menu created')
            ->success()
            ->body('The menu has been created successfully.');
    }
}
