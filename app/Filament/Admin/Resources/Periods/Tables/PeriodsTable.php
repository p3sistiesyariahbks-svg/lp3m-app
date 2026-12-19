<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Periods\Tables;

use App\Models\Period;
use Carbon\CarbonInterface;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

final class PeriodsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->words(10)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('program_type')
                    ->label('Program Type')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('academic_year')
                    ->label('Academic Year')
                    ->description(fn (Period $record): string => $record->semester->getLabel())
                    ->words(10)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('placements_count')
                    ->label('Locations')
                    ->counts('placements')
                    ->numeric()
                    ->sortable()
                    ->alignEnd(),
                TextColumn::make('program_starts_at')
                    ->label('Program Date')
                    ->formatStateUsing(fn (CarbonInterface $state, Period $record): string => "{$state->toDateString()} – {$record->program_ends_at->toDateString()}"
                    )
                    ->sortable(),
                TextColumn::make('registration_opens_at')
                    ->label('Registration Date')
                    ->formatStateUsing(fn (CarbonInterface $state, Period $record): string => "{$state->toDateString()} – {$record->registration_closes_at->toDateString()}"
                    )
                    ->sortable(),
                TextColumn::make('fee')
                    ->label('Fee')
                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                    ->default(0)
                    ->sortable()
                    ->alignEnd(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('published_at')
                    ->label('Published At')
                    ->dateTime()
                    ->since()
                    ->isoDateTimeTooltip()
                    ->placeholder('Unpublished')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('creator.name')
                    ->label('Creator')
                    ->words(10)
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('editor.name')
                    ->label('Editor')
                    ->words(10)
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->since()
                    ->isoDateTimeTooltip()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->since()
                    ->isoDateTimeTooltip()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make()
                        ->color('gray')
                        ->hiddenLabel(),
                    DeleteAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->successNotification(
                            Notification::make()
                                ->title('Period deleted')
                                ->success()
                                ->body('The period has been deleted successfully.'),
                        ),
                ])
                    ->buttonGroup(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Delete Selected')
                        ->successNotification(
                            Notification::make()
                                ->title('Periods deleted')
                                ->success()
                                ->body('The selected periods have been deleted successfully.'),
                        ),
                ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedCalendar)
            ->emptyStateHeading('No periods yet')
            ->emptyStateDescription('Once you create your first period, it will appear here.')
            ->defaultSort('created_at', direction: 'desc')
            ->identifier('periods')
            ->queryStringIdentifier('periods');
    }
}
