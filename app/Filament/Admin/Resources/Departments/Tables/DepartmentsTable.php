<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Departments\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

final class DepartmentsTable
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
                TextColumn::make('code')
                    ->label('Code')
                    ->words(10)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('study_programs_count')
                    ->label('Study Programs')
                    ->counts('studyPrograms')
                    ->numeric()
                    ->default(0)
                    ->sortable()
                    ->alignEnd(),
                ToggleColumn::make('is_active')
                    ->label('Visibility')
                    ->sortable()
                    ->alignCenter(),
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
                                ->title('Department deleted')
                                ->success()
                                ->body('The department has been deleted successfully.'),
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
                                ->title('Departments deleted')
                                ->success()
                                ->body('The selected departments have been deleted successfully.'),
                        ),
                ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedBuildingLibrary)
            ->emptyStateHeading('No departments yet')
            ->emptyStateDescription('Once you add your first department, it will appear here.')
            ->defaultSort('created_at', direction: 'desc')
            ->identifier('departments')
            ->queryStringIdentifier('departments');
    }
}
