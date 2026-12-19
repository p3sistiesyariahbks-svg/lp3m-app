<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;

final class TopReferrersTable extends TableWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Top Referrers';

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): array => rescue(function (): array {
                return Analytics::fetchTopReferrers(
                    Period::days($this->pageFilters['period']),
                    5,
                )->all();
            }, []))
            ->columns([
                TextColumn::make('pageReferrer')
                    ->label('Source')
                    ->words(10)
                    ->grow(),
                TextColumn::make('screenPageViews')
                    ->label('Visits')
                    ->numeric()
                    ->alignEnd(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                //
            ])
            ->emptyStateIcon(Heroicon::OutlinedTableCells)
            ->emptyStateHeading('No referrers yet')
            ->emptyStateDescription('Once visitors arrive from other sites, they will appear here.')
            ->paginated(false)
            ->recordUrl(null)
            ->recordAction(null)
            ->reorderableColumns(false)
            ->identifier('top-referrers')
            ->queryStringIdentifier('top-referrers');
    }
}
