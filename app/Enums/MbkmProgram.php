<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MbkmProgram: string implements HasLabel
{
    case Flexible = 'flexible';
    case Independent = 'independent';

    public function getLabel(): string
    {
        return match ($this) {
            self::Flexible => 'Flexible',
            self::Independent => 'Independent',
        };
    }
}
