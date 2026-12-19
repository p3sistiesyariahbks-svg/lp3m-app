<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Supervisions\Pages;

use App\Enums\ProgramStatus;
use App\Filament\Workspace\Resources\Supervisions\SupervisionResource;
use App\Models\ProgramMember;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Table;
use Illuminate\Database\Query\Builder as QueryBuilder;

final class ManageSupervisionGrades extends ManageRelatedRecords
{
    protected static string $resource = SupervisionResource::class;

    protected static string $relationship = 'members';

    protected static ?string $title = 'Grade Program';

    protected static ?string $breadcrumb = 'Grade';

    public static function canAccess(array $parameters = []): bool
    {
        return $parameters['record']->status === ProgramStatus::Approved
            && $parameters['record']->has_grades;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->description(fn (ProgramMember $record): string => $record->identity_number)
                    ->words(10)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('member_role')
                    ->label('Role')
                    ->searchable()
                    ->sortable(),
                TextInputColumn::make('activeness_score')
                    ->rules([
                        'nullable',
                        'integer',
                        'min:0',
                        'max:100',
                    ])
                    ->type('number')
                    ->inputMode('decimal')
                    ->step('1')
                    ->label('Activeness'),
                TextInputColumn::make('discipline_score')
                    ->rules([
                        'nullable',
                        'integer',
                        'min:0',
                        'max:100',
                    ])
                    ->type('number')
                    ->inputMode('decimal')
                    ->step('1')
                    ->label('Discipline'),
                TextInputColumn::make('ethics_score')
                    ->rules([
                        'nullable',
                        'integer',
                        'min:0',
                        'max:100',
                    ])
                    ->type('number')
                    ->inputMode('decimal')
                    ->step('1')
                    ->label('Ethics'),
                TextColumn::make('total_score')
                    ->label('Total')
                    ->numeric()
                    ->default(0)
                    ->alignEnd()
                    ->summarize(
                        Summarizer::make()
                            ->hiddenLabel()
                            ->using(fn (QueryBuilder $query): int => $query->sum('activeness_score') +
                                $query->sum('discipline_score') + $query->sum('ethics_score')
                            )
                    ),
                TextColumn::make('average_score')
                    ->label('Average')
                    ->numeric(decimalPlaces: 2)
                    ->default(0.0)
                    ->alignEnd()
                    ->summarize(
                        Summarizer::make()
                            ->hiddenLabel()
                            ->numeric(decimalPlaces: 2)
                            ->using(fn (QueryBuilder $query): float => ($query->avg('activeness_score') +
                                    $query->avg('discipline_score') + $query->avg('ethics_score')) / 3
                            )
                    ),
                TextColumn::make('grade')
                    ->label('Predicate')
                    ->badge(),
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
            ->paginated(false)
            ->recordUrl(null)
            ->recordAction(null)
            ->reorderableColumns(false)
            ->defaultSort('sort_order', direction: 'asc')
            ->identifier('members')
            ->queryStringIdentifier('members');
    }
}
