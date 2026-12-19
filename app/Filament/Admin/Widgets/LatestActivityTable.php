<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Models\ActivityLog;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Enums\ActivityEvent;

final class LatestActivityTable extends TableWidget
{
    protected static ?string $heading = 'Latest Activity';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => ActivityLog::query()
                ->with('causer')
                ->whereIn('log_name', [
                    'news',
                    'page',
                    'announcement',
                    'document',
                    'gallery',
                    'gallery_photo',
                    'partner',
                    'taxonomy',
                ])
                ->latest()
                ->limit(5)
            )
            ->columns([
                TextColumn::make('description')
                    ->label('Description')
                    ->description(
                        fn (ActivityLog $record): ?string => $record->causer?->name
                    )
                    ->words(10)
                    ->grow(),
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
                    }),
                TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime()
                    ->since()
                    ->isoDateTimeTooltip(),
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
            ->emptyStateHeading('No activity yet')
            ->emptyStateDescription('Once content changes, it will appear here.')
            ->paginated(false)
            ->recordUrl(null)
            ->recordAction(null)
            ->reorderableColumns(false)
            ->identifier('latest-activity')
            ->queryStringIdentifier('latest-activity');
    }
}
