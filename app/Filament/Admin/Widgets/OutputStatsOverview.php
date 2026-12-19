<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Enums\ExpectedOutputType;
use App\Models\ProgramOutput;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

final class OutputStatsOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Outputs';

    protected ?string $description = 'Total outputs by type for the selected period.';

    protected function getStats(): array
    {
        return [
            Stat::make(
                'Journal',
                ProgramOutput::query()
                    ->whereHas('program', fn (Builder $query): Builder => $query->recap($this->pageFilters))
                    ->where('output_type', ExpectedOutputType::Journal)
                    ->count()
            )
                ->icon(Heroicon::OutlinedNewspaper)
                ->description('Journal articles'),
            Stat::make(
                'Book',
                ProgramOutput::query()
                    ->whereHas('program', fn (Builder $query): Builder => $query->recap($this->pageFilters))
                    ->where('output_type', ExpectedOutputType::Book)
                    ->count()
            )
                ->icon(Heroicon::OutlinedBookOpen)
                ->description('Published books'),
            Stat::make(
                'Intellectual Property',
                ProgramOutput::query()
                    ->whereHas('program', fn (Builder $query): Builder => $query->recap($this->pageFilters))
                    ->where('output_type', ExpectedOutputType::IntellectualProperty)
                    ->count()
            )
                ->icon(Heroicon::OutlinedShieldCheck)
                ->description('Registered IP'),
        ];
    }
}
