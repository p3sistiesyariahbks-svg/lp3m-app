<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Registrations\Pages;

use App\Filament\Workspace\Resources\Registrations\RegistrationResource;
use Filament\Resources\Pages\ListRecords;

final class ListRegistrations extends ListRecords
{
    protected static string $resource = RegistrationResource::class;
}
