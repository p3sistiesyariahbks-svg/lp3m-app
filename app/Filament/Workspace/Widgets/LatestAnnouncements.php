<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Widgets;

use App\Enums\StatusType;
use App\Models\Announcement;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

final class LatestAnnouncements extends TableWidget
{
    protected static ?string $heading = 'Latest Announcements';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Announcement::query()
                ->where('status', StatusType::Published)
                ->latest('published_at')
                ->limit(5)
            )
            ->columns([
                TextColumn::make('title')
                    ->label('Title')
                    ->words(10)
                    ->grow(),
                TextColumn::make('published_at')
                    ->label('Published At')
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
            ->emptyStateHeading('No announcements yet')
            ->emptyStateDescription('Once announcements are published, they will appear here.')
            ->paginated(false)
            ->recordUrl(fn (Announcement $record): string => $record->getUrlForSEO())
            ->openRecordUrlInNewTab()
            ->recordAction(null)
            ->reorderableColumns(false)
            ->identifier('latest-announcements')
            ->queryStringIdentifier('latest-announcements');
    }
}
