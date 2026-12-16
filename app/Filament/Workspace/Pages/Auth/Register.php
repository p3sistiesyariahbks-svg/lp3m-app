<?php

namespace App\Filament\Workspace\Pages\Auth;

use Caresome\FilamentAuthDesigner\Pages\Auth\Register as BaseRegister;
use Filament\Schemas\Schema;

class Register extends BaseRegister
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
}
