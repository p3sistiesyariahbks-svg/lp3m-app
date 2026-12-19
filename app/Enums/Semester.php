<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Semester: string implements HasLabel
{
    case Odd = 'odd';
    case Even = 'even';

    public function getLabel(): string
    {
        return match ($this) {
            self::Odd => 'Odd',
            self::Even => 'Even',
        };
    }
}
