<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Enums\MemberType;
use App\Models\ProgramMember;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Summarizers\Count;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;

final class StudyProgramsTable extends TableWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Study Programs';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => ProgramMember::query()
                ->whereHas('program', fn (Builder $query): Builder => $query->recap($this->pageFilters))
            )
            ->columns([
                TextColumn::make('study_program_id')
                    ->label('Name')
                    ->grow(),
                TextColumn::make('lecturers')
                    ->label('Lecturers')
                    ->numeric()
                    ->alignEnd()
                    ->summarize(
                        Count::make()
                            ->hiddenLabel()
                            ->query(fn (QueryBuilder $query): QueryBuilder => $query->where('member_type', MemberType::Lecturer))
                    ),
                TextColumn::make('students')
                    ->label('Students')
                    ->numeric()
                    ->alignEnd()
                    ->summarize(
                        Count::make()
                            ->hiddenLabel()
                            ->query(fn (QueryBuilder $query): QueryBuilder => $query->where('member_type', MemberType::Student))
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
            ->emptyStateHeading('No members yet')
            ->emptyStateDescription('Once programs are approved, their members will appear here.')
            ->groups([
                Group::make('study_program_id')
                    ->label('Study Program')
                    ->getTitleFromRecordUsing(fn (ProgramMember $record): string => $record->studyProgram->name),
            ])
            ->defaultGroup('study_program_id', direction: 'asc')
            ->groupingSettingsHidden()
            ->groupsOnly()
            ->paginated(false)
            ->recordUrl(null)
            ->recordAction(null)
            ->reorderableColumns(false)
            ->identifier('study-programs')
            ->queryStringIdentifier('study-programs');
    }
}
