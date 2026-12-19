<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Backups\Widgets;

use App\Enums\BackupStatus;
use App\Filament\Admin\Resources\Backups\Pages\ListBackups;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

final class BackupStatsOverview extends StatsOverviewWidget
{
    use InteractsWithPageTable;

    protected function getTablePage(): string
    {
        return ListBackups::class;
    }

    protected function getStats(): array
    {
        return [
            Stat::make(
                'Total Backups',
                $this->getPageTableQuery()
                    ->where('status', BackupStatus::Completed)
                    ->count()
            )
                ->icon(Heroicon::OutlinedArchiveBox)
                ->description('Archives stored'),
            Stat::make(
                'Newest Backup',
                $this->getPageTableQuery()
                    ->where('status', BackupStatus::Completed)
                    ->latest()
                    ->first()
                    ?->created_at
                    ->diffForHumans()
            )
                ->icon(Heroicon::OutlinedClock)
                ->description('Latest archive'),
            Stat::make(
                'Used Storage',
                Number::fileSize(
                    $this->getPageTableQuery()
                        ->pluck('size')
                        ->sum()
                )
            )
                ->icon(Heroicon::OutlinedCircleStack)
                ->description('Disk space used'),
        ];
    }
}
