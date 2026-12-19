<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Widgets;

use App\Enums\ProgramStatus;
use App\Models\Program;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

final class ProgramStatsOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'My Programs';

    protected ?string $description = 'All your programs and where each one stands.';

    protected function getStats(): array
    {
        return [
            Stat::make(
                'Total Programs',
                Program::query()
                    ->where('user_id', auth()->id())
                    ->count()
            )
                ->icon(Heroicon::OutlinedInformationCircle)
                ->description('All my programs'),
            Stat::make(
                'Drafts',
                Program::query()
                    ->where('user_id', auth()->id())
                    ->where('status', ProgramStatus::Draft)
                    ->count()
            )
                ->icon(Heroicon::OutlinedPencilSquare)
                ->description('Not yet submitted'),
            Stat::make(
                'Submitted',
                Program::query()
                    ->where('user_id', auth()->id())
                    ->where('status', ProgramStatus::Submitted)
                    ->count()
            )
                ->icon(Heroicon::OutlinedPaperAirplane)
                ->description('Awaiting review'),
            Stat::make(
                'Revision',
                Program::query()
                    ->where('user_id', auth()->id())
                    ->where('status', ProgramStatus::Revision)
                    ->count()
            )
                ->icon(Heroicon::OutlinedArrowPath)
                ->description('Needs changes'),
            Stat::make(
                'Approved',
                Program::query()
                    ->where('user_id', auth()->id())
                    ->where('status', ProgramStatus::Approved)
                    ->count()
            )
                ->icon(Heroicon::OutlinedCheckCircle)
                ->description('Accepted'),
            Stat::make(
                'Rejected',
                Program::query()
                    ->where('user_id', auth()->id())
                    ->where('status', ProgramStatus::Rejected)
                    ->count()
            )
                ->icon(Heroicon::OutlinedXCircle)
                ->description('Not accepted'),
        ];
    }
}
