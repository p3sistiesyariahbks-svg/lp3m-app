<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Pages;

use App\Filament\Workspace\Widgets\LatestAnnouncements;
use App\Filament\Workspace\Widgets\ProgramStatsOverview;
use App\Filament\Workspace\Widgets\WelcomeWidget;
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
            ProgramStatsOverview::class,
            LatestAnnouncements::class,
        ];
    }
}
