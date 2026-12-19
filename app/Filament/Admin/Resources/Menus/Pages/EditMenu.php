<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Menus\Pages;

use App\Filament\Admin\Resources\Menus\MenuResource;
use Datlechin\FilamentMenuBuilder\Resources\MenuResource\Pages\EditMenu as BaseEditMenu;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;

final class EditMenu extends BaseEditMenu
{
    protected static string $resource = MenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->getLocationAction(),
            DeleteAction::make()
                ->label('Delete')
                ->successNotification(
                    Notification::make()
                        ->title('Menu deleted')
                        ->success()
                        ->body('The menu has been deleted successfully.'),
                ),
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Menu updated')
            ->success()
            ->body('The menu has been saved successfully.');
    }
}
