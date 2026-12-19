<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Pages\Auth;

use App\Enums\RoleType;
use Caresome\FilamentAuthDesigner\Pages\Auth\Register as BaseRegister;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

final class Register extends BaseRegister
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getNameFormComponent()
                    ->string()
                    ->minLength(3),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent()
                    ->minLength(8)
                    ->maxLength(255),
                $this->getPasswordConfirmationFormComponent(),
            ]);
    }

    protected function handleRegistration(array $data): Model
    {
        $user = $this->getUserModel()::create($data);
        $user->assignRole(RoleType::User);

        return $user;
    }
}
