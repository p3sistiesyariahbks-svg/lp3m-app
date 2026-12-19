<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Pages\Tables;

use App\Enums\StatusType;
use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

final class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('thumbnail')
                    ->label('Thumbnail')
                    ->alt(fn (Page $record): string => $record->title)
                    ->imageHeight(40)
                    ->square()
                    ->collection('thumbnails'),
                TextColumn::make('title')
                    ->label('Title')
                    ->description(fn (Page $record): string => $record->slug)
                    ->words(10)
                    ->searchable()
                    ->sortable(),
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
                TextColumn::make('views_count')
                    ->label('Hits')
                    ->counts('views')
                    ->numeric()
                    ->default(0)
                    ->sortable()
                    ->alignEnd(),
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
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(StatusType::class)
                    ->native(false),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('preview')
                        ->icon(Heroicon::GlobeAlt)
                        ->color('gray')
                        ->hiddenLabel()
                        ->url(fn (Page $record): string => $record->getUrlForSEO())
                        ->openUrlInNewTab()
                        ->disabled(fn (Page $record): bool => $record->status !== StatusType::Published),
                    EditAction::make()
                        ->color('gray')
                        ->hiddenLabel(),
                    DeleteAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->successNotification(
                            Notification::make()
                                ->title('Page deleted')
                                ->success()
                                ->body('The page has been deleted successfully.'),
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
                                ->title('Pages deleted')
                                ->success()
                                ->body('The selected pages have been deleted successfully.'),
                        ),
                ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedDocument)
            ->emptyStateHeading('No pages yet')
            ->emptyStateDescription('Once you create your first page, it will appear here.')
            ->defaultSort('created_at', direction: 'desc')
            ->identifier('pages')
            ->queryStringIdentifier('pages');
    }
}
