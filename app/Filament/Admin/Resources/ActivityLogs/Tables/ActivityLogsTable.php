<?php

namespace App\Filament\Admin\Resources\ActivityLogs\Tables;

use App\Models\ActivityLog;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Spatie\Activitylog\Enums\ActivityEvent;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    TextColumn::make('description')
                        ->label('Description')
                        ->description(
                            fn (ActivityLog $record): ?string => $record->causer?->name
                        )
                        ->words(10)
                        ->searchable()
                        ->sortable(),
                    TextColumn::make('created_at')
                        ->label('Time')
                        ->dateTime()
                        ->since()
                        ->isoDateTimeTooltip()
                        ->grow(false)
                        ->sortable(),
                    TextColumn::make('event')
                        ->badge()
                        ->formatStateUsing(fn (ActivityEvent $state): string => match ($state) {
                            ActivityEvent::Created => 'Created',
                            ActivityEvent::Updated => 'Updated',
                            ActivityEvent::Deleted => 'Deleted',
                            ActivityEvent::Restored => 'Restored',
                        })
                        ->color(fn (ActivityEvent $state): string => match ($state) {
                            ActivityEvent::Created => 'success',
                            ActivityEvent::Updated => 'warning',
                            ActivityEvent::Deleted => 'danger',
                            ActivityEvent::Restored => 'info',
                        })
                        ->grow(false)
                        ->sortable(),
                ]),
                Panel::make([
                    TextColumn::make('attribute_diff')
                        ->markdown()
                        ->listWithLineBreaks()
                        ->limitList(5)
                        ->expandableLimitedList()
                        ->placeholder('No changes'),
                ])
                    ->collapsible(),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->options(ActivityEvent::class)
                    ->native(false),
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                //
            ])
            ->groups([
                Group::make('created_at')
                    ->label('Created')
                    ->date()
                    ->collapsible(),
            ])
            ->defaultGroup('created_at', direction: 'desc')
            ->groupingSettingsHidden()
            ->recordUrl(null)
            ->reorderableColumns(false)
            ->queryStringIdentifier('activity-logs');
    }
}
