<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ExpectedOutputType: string implements HasLabel
{
    case Journal = 'journal';
    case Book = 'book';
    case IntellectualProperty = 'intellectual_property';

    public function getLabel(): string
    {
        return match ($this) {
            self::Journal => 'Journal',
            self::Book => 'Book',
            self::IntellectualProperty => 'Intellectual Property',
        };
    }
}
