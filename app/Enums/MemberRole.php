<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MemberRole: string implements HasLabel
{
    case Leader = 'leader';
    case ViceLeader = 'vice_leader';
    case Secretary = 'secretary';
    case Treasurer = 'treasurer';
    case Member = 'member';

    public function getLabel(): string
    {
        return match ($this) {
            self::Leader => 'Leader',
            self::ViceLeader => 'Vice Leader',
            self::Secretary => 'Secretary',
            self::Treasurer => 'Treasurer',
            self::Member => 'Member',
        };
    }
}
