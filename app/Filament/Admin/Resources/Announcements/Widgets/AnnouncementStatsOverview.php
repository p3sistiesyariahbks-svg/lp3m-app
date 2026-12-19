<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Announcements\Widgets;

use App\Enums\StatusType;
use App\Filament\Admin\Resources\Announcements\Pages\ListAnnouncements;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

final class AnnouncementStatsOverview extends StatsOverviewWidget
{
    use InteractsWithPageTable;

    protected function getTablePage(): string
    {
        return ListAnnouncements::class;
    }

    protected function getStats(): array
    {
        return [
            Stat::make(
                'Total Announcements',
                $this->getPageTableQuery()
                    ->count()
            )
                ->icon(Heroicon::OutlinedInformationCircle)
                ->description('All announcements'),
            Stat::make(
                'Drafts',
                $this->getPageTableQuery()
                    ->where('status', StatusType::Draft)
                    ->count()
            )
                ->icon(Heroicon::OutlinedPencilSquare)
                ->description('Not yet published'),
            Stat::make(
                'Published',
                $this->getPageTableQuery()
                    ->where('status', StatusType::Published)
                    ->count()
            )
                ->icon(Heroicon::OutlinedEye)
                ->description('Live on site'),
            Stat::make(
                'Scheduled',
                $this->getPageTableQuery()
                    ->where('status', StatusType::Scheduled)
                    ->count()
            )
                ->icon(Heroicon::OutlinedCalendar)
                ->description('Awaiting publish date'),
        ];
    }
}
