<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasLabel;

enum RoleType: string implements HasDescription, HasLabel
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Operator = 'operator';
    case Supervisor = 'supervisor';
    case User = 'user';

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
            self::SuperAdmin => 'Highest level of access with a protected account',
            self::Admin => 'Full administrative access to manage the application',
            self::Operator => 'Limited access to manage content only',
            self::Supervisor => 'Supervises and grades assigned students',
            self::User => 'Basic access for students and lecturers',
        };
    }
}
