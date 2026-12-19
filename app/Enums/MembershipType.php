<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MembershipType: string implements HasLabel
{
    case Individual = 'individual';
    case Group = 'group';
    case NationalCollaboration = 'national_collaboration';
    case InternationalCollaboration = 'international_collaboration';

    public function getLabel(): string
    {
        return match ($this) {
            self::Individual => 'Individual',
            self::Group => 'Group',
            self::NationalCollaboration => 'National Collaboration',
            self::InternationalCollaboration => 'International Collaboration',
        };
    }
}
