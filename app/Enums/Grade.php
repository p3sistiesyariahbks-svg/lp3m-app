<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum Grade: string implements HasColor, HasLabel
{
    case Excellent = 'excellent';
    case VeryGood = 'very_good';
    case Good = 'good';
    case Fair = 'fair';
    case Poor = 'poor';

    public function getLabel(): string
    {
        return match ($this) {
            self::Excellent => 'Excellent',
            self::VeryGood => 'Very Good',
            self::Good => 'Good',
            self::Fair => 'Fair',
            self::Poor => 'Poor',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Excellent => 'success',
            self::VeryGood => 'success',
            self::Good => 'info',
            self::Fair => 'warning',
            self::Poor => 'danger',
        };
    }
}
