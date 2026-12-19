<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Pages\Auth;

use Caresome\FilamentAuthDesigner\Pages\Auth\ResetPassword as BaseResetPassword;
use Filament\Schemas\Schema;

final class ResetPassword extends BaseResetPassword
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent()
                    ->minLength(8)
                    ->maxLength(255),
                $this->getPasswordConfirmationFormComponent(),
            ]);
    }
}
