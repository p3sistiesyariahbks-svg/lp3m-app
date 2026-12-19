<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Menus\Tables;

use Datlechin\FilamentMenuBuilder\Resources\MenuResource as BaseMenuResource;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

final class MenusTable
{
    public static function configure(Table $table): Table
    {
        return BaseMenuResource::table($table)
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->words(10)
                    ->searchable()
                    ->sortable()
                    ->grow(),
                TextColumn::make('menu_items_count')
                    ->label('Items')
                    ->numeric()
                    ->default(0)
                    ->sortable()
                    ->alignEnd(),
                IconColumn::make('is_visible')
                    ->label('Visibility')
                    ->boolean()
                    ->sortable()
                    ->alignCenter(),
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
                                ->title('Menu deleted')
                                ->success()
                                ->body('The menu has been deleted successfully.'),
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
                                ->title('Menus deleted')
                                ->success()
                                ->body('The selected menus have been deleted successfully.'),
                        ),
                ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedBars3)
            ->emptyStateHeading('No menus yet')
            ->emptyStateDescription('Once you create your first menu, it will appear here.')
            ->defaultSort('created_at', direction: 'desc')
            ->identifier('menus')
            ->queryStringIdentifier('menus');
    }
}
