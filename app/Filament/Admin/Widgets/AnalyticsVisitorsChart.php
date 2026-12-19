<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;

final class AnalyticsVisitorsChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Traffic Overview';

    protected ?string $maxHeight = '300px';

    protected int|string|array $columnSpan = 'full';

    protected ?string $emptyStateHeading = 'No visitors yet';

    protected ?string $emptyStateDescription = 'Once visitors view your site, they will appear here.';

    protected string|BackedEnum|null $emptyStateIcon = Heroicon::OutlinedChartBar;

    protected function getData(): array
    {
        return rescue(function (): array {
            $analytics = Analytics::fetchTotalVisitorsAndPageViews(
                Period::days($this->pageFilters['period']),
                $this->pageFilters['period'] + 1,
            )
                ->reverse();

            return [
                'datasets' => [
                    [
                        'label' => 'Visitors',
                        'data' => $analytics->pluck('activeUsers')->values(),
                    ],
                    [
                        'label' => 'Page Views',
                        'data' => $analytics->pluck('screenPageViews')->values(),
                    ],
                ],
                'labels' => $analytics->map(fn (array $row): string => $row['date']->format('M j'))->values(),
            ];
        }, []);
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
