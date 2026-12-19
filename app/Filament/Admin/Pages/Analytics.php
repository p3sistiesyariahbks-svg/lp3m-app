<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Enums\RoleType;
use App\Filament\Admin\Widgets\AnalyticsStatsOverview;
use App\Filament\Admin\Widgets\AnalyticsVisitorsChart;
use App\Filament\Admin\Widgets\BrowsersChart;
use App\Filament\Admin\Widgets\DevicesChart;
use App\Filament\Admin\Widgets\MostVisitedPagesTable;
use App\Filament\Admin\Widgets\NewVsReturningChart;
use App\Filament\Admin\Widgets\TopCountriesTable;
use App\Filament\Admin\Widgets\TopReferrersTable;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

final class Analytics extends BaseDashboard
{
    use HasFiltersForm;

    protected static string $routePath = 'analytics';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $title = 'Analytics';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function getColumns(): int|array
    {
        return 3;
    }

    public function persistsFiltersInSession(): bool
    {
        return false;
    }

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->columns(4)
            ->components([
                Select::make('period')
                    ->required()
                    ->options([
                        7 => 'Last 7 days',
                        14 => 'Last 14 days',
                        30 => 'Last 30 days',
                        90 => 'Last 90 days',
                    ])
                    ->default(30)
                    ->native(false)
                    ->selectablePlaceholder(false)
                    ->validationAttribute('period')
                    ->label('Period')
                    ->hiddenLabel()
                    ->columnStart(4),
            ]);
    }

    public function getWidgets(): array
    {
        return [
            AnalyticsStatsOverview::class,
            AnalyticsVisitorsChart::class,
            MostVisitedPagesTable::class,
            TopReferrersTable::class,
            TopCountriesTable::class,
            DevicesChart::class,
            NewVsReturningChart::class,
            BrowsersChart::class,
        ];
    }
}
