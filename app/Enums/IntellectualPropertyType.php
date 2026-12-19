<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum IntellectualPropertyType: string implements HasLabel
{
    case Copyright = 'copyright';
    case Patent = 'patent';
    case SimplePatent = 'simple_patent';
    case IndustrialDesign = 'industrial_design';
    case Trademark = 'trademark';

    public function getLabel(): string
    {
        return match ($this) {
            self::Copyright => 'Copyright',
            self::Patent => 'Patent',
            self::SimplePatent => 'Simple Patent',
            self::IndustrialDesign => 'Industrial Design',
            self::Trademark => 'Trademark',
        };
    }
}
