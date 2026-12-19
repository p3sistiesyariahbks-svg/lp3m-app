<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\DocumentCategories\Tables;

use App\Models\Taxonomy;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Kisame76\FilamentTreeTable\ExpandableRows;

final class DocumentCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return ExpandableRows::make()
            ->parentKey('parent_id')
            ->childrenRelationship('children')
            ->defaultSort('lft', direction: 'asc')
            ->applyTo(
                $table
                    ->columns([
                        TextColumn::make('name')
                            ->label('Name')
                            ->description(fn (Taxonomy $record): string => $record->slug)
                            ->words(10)
                            ->searchable()
                            ->sortable()
                            ->grow(),
                        TextColumn::make('documents_count')
                            ->label('Documents')
                            ->counts('documents')
                            ->numeric()
                            ->default(0)
                            ->sortable()
                            ->alignEnd(),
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
                                        ->title('Category deleted')
                                        ->success()
                                        ->body('The category has been deleted successfully.'),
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
                                        ->title('Categories deleted')
                                        ->success()
                                        ->body('The selected categories have been deleted successfully.'),
                                ),
                        ]),
                    ])
                    ->emptyStateIcon(Heroicon::OutlinedTag)
                    ->emptyStateHeading('No categories yet')
                    ->emptyStateDescription('Once you add your first category, it will appear here.')
            )
            ->identifier('document-categories')
            ->queryStringIdentifier('document-categories');
    }
}
