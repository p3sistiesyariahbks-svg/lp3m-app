<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ProgramType: string implements HasLabel
{
    case Research = 'research';
    case CommunityService = 'community_service';
    case KKN = 'kkn';
    case Internship = 'internship';
    case K2P = 'k2p';
    case ResearchPublication = 'research_publication';
    case CommunityServicePublication = 'community_service_publication';
    case Recognition = 'recognition';
    case Writing = 'writing';
    case Performance = 'performance';
    case HumanitarianProject = 'humanitarian_project';
    case Entrepreneurship = 'entrepreneurship';
    case VillageDevelopment = 'village_development';
    case StateDefense = 'state_defense';

    public function getLabel(): string
    {
        return match ($this) {
            self::Research => 'Research',
            self::CommunityService => 'Community Service',
            self::KKN => 'KKN',
            self::Internship => 'Internship',
            self::K2P => 'K2P',
            self::ResearchPublication => 'Research Publication',
            self::CommunityServicePublication => 'Community Service Publication',
            self::Recognition => 'Recognition',
            self::Writing => 'Writing',
            self::Performance => 'Performance',
            self::HumanitarianProject => 'Humanitarian Project',
            self::Entrepreneurship => 'Entrepreneurship',
            self::VillageDevelopment => 'Village Development',
            self::StateDefense => 'State Defense',
        };
    }
}
