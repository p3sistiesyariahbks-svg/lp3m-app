<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Str;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;

final class NewVsReturningChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'New vs Returning';

    protected ?string $maxHeight = '200px';

    protected ?string $emptyStateHeading = 'No visitors yet';

    protected ?string $emptyStateDescription = 'Once visitors view your site, they will appear here.';

    protected string|BackedEnum|null $emptyStateIcon = Heroicon::OutlinedChartBar;

    protected function getData(): array
    {
        return rescue(function (): array {
            $analytics = Analytics::fetchUserTypes(
                Period::days($this->pageFilters['period']),
            );

            return [
                'datasets' => [
                    [
                        'label' => 'Visitors',
                        'data' => $analytics->pluck('activeUsers')->values(),
                    ],
                ],
                'labels' => $analytics->map(fn (array $row): string => Str::ucfirst($row['newVsReturning']))->values(),
            ];
        }, []);
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => [
                    'display' => false,
                ],
                'y' => [
                    'display' => false,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
