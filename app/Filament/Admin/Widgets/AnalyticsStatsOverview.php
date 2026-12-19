<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use Carbon\CarbonInterval;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;

final class AnalyticsStatsOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected function getStats(): array
    {
        return rescue(function (): array {
            $analytics = Analytics::get(
                Period::days($this->pageFilters['period']),
                ['totalUsers', 'screenPageViews', 'averageSessionDuration', 'bounceRate'],
            )->first();

            return [
                Stat::make(
                    'Total Visitors',
                    Number::format($analytics['totalUsers'])
                )
                    ->icon(Heroicon::OutlinedUsers)
                    ->description('Unique visitors'),
                Stat::make(
                    'Page Views',
                    Number::format($analytics['screenPageViews'])
                )
                    ->icon(Heroicon::OutlinedEye)
                    ->description('Pages opened'),
                Stat::make(
                    'Avg. Session',
                    CarbonInterval::seconds($analytics['averageSessionDuration'])
                        ->cascade()
                        ->forHumans(short: true)
                )
                    ->icon(Heroicon::OutlinedClock)
                    ->description('Time per visit'),
                Stat::make(
                    'Bounce Rate',
                    Number::percentage($analytics['bounceRate'] * 100)
                )
                    ->icon(Heroicon::OutlinedCursorArrowRays)
                    ->description('Not engaged'),
            ];
        }, [
            Stat::make('Total Visitors', '0')
                ->icon(Heroicon::OutlinedUsers)
                ->description('Unique visitors'),
            Stat::make('Page Views', '0')
                ->icon(Heroicon::OutlinedEye)
                ->description('Pages opened'),
            Stat::make('Avg. Session', '0s')
                ->icon(Heroicon::OutlinedClock)
                ->description('Time per visit'),
            Stat::make('Bounce Rate', '0%')
                ->icon(Heroicon::OutlinedCursorArrowRays)
                ->description('Not engaged'),
        ]);
    }
}
