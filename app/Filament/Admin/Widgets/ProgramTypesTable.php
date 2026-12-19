<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Enums\RegionLevel;
use App\Models\Program;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Summarizers\Count;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;

final class ProgramTypesTable extends TableWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Program Types';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Program::query()
                ->recap($this->pageFilters)
            )
            ->columns([
                TextColumn::make('program_type')
                    ->label('Type')
                    ->grow(),
                TextColumn::make('regional')
                    ->label('Regional')
                    ->numeric()
                    ->alignEnd()
                    ->summarize(
                        Count::make()
                            ->hiddenLabel()
                            ->query(fn (QueryBuilder $query): QueryBuilder => $query->where('location_level', RegionLevel::Regional))
                    ),
                TextColumn::make('national')
                    ->label('National')
                    ->numeric()
                    ->alignEnd()
                    ->summarize(
                        Count::make()
                            ->hiddenLabel()
                            ->query(fn (QueryBuilder $query): QueryBuilder => $query->where('location_level', RegionLevel::National))
                    ),
                TextColumn::make('international')
                    ->label('International')
                    ->numeric()
                    ->alignEnd()
                    ->summarize(
                        Count::make()
                            ->hiddenLabel()
                            ->query(fn (QueryBuilder $query): QueryBuilder => $query->where('location_level', RegionLevel::International))
                    ),
                TextColumn::make('id')
                    ->label('Total')
                    ->numeric()
                    ->alignEnd()
                    ->summarize(
                        Count::make()
                            ->hiddenLabel()
                    ),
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
            ->emptyStateHeading('No programs yet')
            ->emptyStateDescription('Once programs are approved, they will appear here.')
            ->groups([
                Group::make('program_type')
                    ->label('Program Type'),
            ])
            ->defaultGroup('program_type', direction: 'asc')
            ->groupingSettingsHidden()
            ->groupsOnly()
            ->paginated(false)
            ->recordUrl(null)
            ->recordAction(null)
            ->reorderableColumns(false)
            ->identifier('program-types')
            ->queryStringIdentifier('program-types');
    }
}
