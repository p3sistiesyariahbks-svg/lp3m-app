<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum RecognitionCategory: string implements HasLabel
{
    case Research = 'research';
    case CommunityService = 'community_service';
    case Education = 'education';

    public function getLabel(): string
    {
        return match ($this) {
            self::Research => 'Research',
            self::CommunityService => 'Community Service',
            self::Education => 'Education',
        };
    }
}
