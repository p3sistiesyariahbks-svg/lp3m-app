<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MemberType: string implements HasLabel
{
    case Lecturer = 'lecturer';
    case Student = 'student';

    public function getLabel(): string
    {
        return match ($this) {
            self::Lecturer => 'Lecturer',
            self::Student => 'Student',
        };
    }
}
