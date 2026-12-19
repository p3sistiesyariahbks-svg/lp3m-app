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

final class MostVisitedPagesTable extends TableWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Most Visited Pages';

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): array => rescue(function (): array {
                return Analytics::fetchMostVisitedPages(
                    Period::days($this->pageFilters['period']),
                    5,
                )->all();
            }, []))
            ->columns([
                TextColumn::make('pageTitle')
                    ->label('Page')
                    ->words(10)
                    ->grow(),
                TextColumn::make('screenPageViews')
                    ->label('Views')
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
            ->emptyStateHeading('No page views yet')
            ->emptyStateDescription('Once visitors view your pages, they will appear here.')
            ->paginated(false)
            ->recordUrl(null)
            ->recordAction(null)
            ->reorderableColumns(false)
            ->identifier('most-visited-pages')
            ->queryStringIdentifier('most-visited-pages');
    }
}
