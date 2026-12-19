<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\ActivityLogs\Tables;

use App\Models\ActivityLog;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Spatie\Activitylog\Enums\ActivityEvent;

final class ActivityLogsTable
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
                        ->sortable()
                        ->grow(false),
                    TextColumn::make('event')
                        ->label('Event')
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
                        ->sortable()
                        ->grow(false),
                ]),
                Panel::make([
                    TextColumn::make('attribute_diff')
                        ->label('Attribute Diff')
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
                    ->label('Event')
                    ->options(ActivityEvent::class)
                    ->native(false),
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                //
            ])
            ->emptyStateIcon(Heroicon::OutlinedClock)
            ->emptyStateHeading('No activity yet')
            ->emptyStateDescription('Once content changes, it will appear here.')
            ->groups([
                Group::make('created_at')
                    ->label('Created At')
                    ->date()
                    ->collapsible(),
            ])
            ->defaultGroup('created_at', direction: 'desc')
            ->groupingSettingsHidden()
            ->recordUrl(null)
            ->recordAction(null)
            ->reorderableColumns(false)
            ->defaultSort('created_at', direction: 'desc')
            ->identifier('activity-logs')
            ->queryStringIdentifier('activity-logs');
    }
}
