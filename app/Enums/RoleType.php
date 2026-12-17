<?php

namespace App\Enums;

use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasLabel;

enum RoleType: string implements HasDescription, HasLabel
{
    case SuperAdmin = 'Super Admin';
    case Admin = 'Admin';
    case Operator = 'Operator';
    case Supervisor = 'Supervisor';
    case User = 'User';

    public function getLabel(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Admin',
            self::Operator => 'Operator',
            self::Supervisor => 'Supervisor',
            self::User => 'User',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Highest level, protected account',
            self::Admin => 'Full administrative access',
            self::Operator => 'Limited to content',
            self::Supervisor => 'User access plus supervision',
            self::User => 'Basic workspace access',
        };
    }
}
