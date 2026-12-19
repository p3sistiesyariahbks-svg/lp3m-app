<?php

declare(strict_types=1);

namespace App\Livewire;

use Datlechin\FilamentMenuBuilder\Livewire\MenuItems as BaseMenuItems;
use Filament\Actions\Action;
use Filament\Support\Enums\Width;

final class MenuItems extends BaseMenuItems
{
    public function editAction(): Action
    {
        return parent::editAction()
            ->slideOver(false)
            ->modalWidth(Width::Prose);
    }
}
