<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;

class BrowsersChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Browsers';

    protected ?string $maxHeight = '200px';

    protected function getData(): array
    {
        return rescue(function (): array {
            $analytics = Analytics::fetchTopBrowsers(
                Period::days($this->pageFilters['period']),
                5,
            );

            return [
                'datasets' => [
                    [
                        'label' => 'Page Views',
                        'data' => $analytics->pluck('screenPageViews')->values(),
                    ],
                ],
                'labels' => $analytics->pluck('browser')->values(),
            ];
        }, []);
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
