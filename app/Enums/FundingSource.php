<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum FundingSource: string implements HasLabel
{
    case University = 'university';
    case SelfFunded = 'self_funded';
    case International = 'international';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::University => 'University',
            self::SelfFunded => 'Self Funded',
            self::International => 'International',
            self::Other => 'Other',
        };
    }
}
