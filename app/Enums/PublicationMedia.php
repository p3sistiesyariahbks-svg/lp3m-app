<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PublicationMedia: string implements HasLabel
{
    case NationalUnaccreditedJournal = 'national_unaccredited_journal';
    case NationalAccreditedJournal = 'national_accredited_journal';
    case InternationalJournal = 'international_journal';
    case ReputableInternationalJournal = 'reputable_international_journal';

    public function getLabel(): string
    {
        return match ($this) {
            self::NationalUnaccreditedJournal => 'National Unaccredited Journal',
            self::NationalAccreditedJournal => 'National Accredited Journal',
            self::InternationalJournal => 'International Journal',
            self::ReputableInternationalJournal => 'Reputable International Journal',
        };
    }
}
