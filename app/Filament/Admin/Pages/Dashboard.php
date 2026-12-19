<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Filament\Admin\Widgets\AnalyticsVisitorsChart;
use App\Filament\Admin\Widgets\ContentStatsOverview;
use App\Filament\Admin\Widgets\LatestActivityTable;
use App\Filament\Admin\Widgets\WelcomeWidget;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

final class Dashboard extends BaseDashboard
{
    protected static string $routePath = '/';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?string $title = 'Dashboard';

    public function getColumns(): int|array
    {
        return 1;
    }

    public function persistsFiltersInSession(): bool
    {
        return false;
    }

    public function getWidgets(): array
    {
        return [
            WelcomeWidget::class,
            ContentStatsOverview::class,
            AnalyticsVisitorsChart::make([
                'pageFilters' => [
                    'period' => 30,
                ],
            ]),
            LatestActivityTable::class,
        ];
    }
}
