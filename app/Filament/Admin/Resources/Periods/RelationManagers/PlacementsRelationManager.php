<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Periods\RelationManagers;

use App\Models\Placement;
use Devletes\FilamentProgressBar\Tables\Columns\ProgressBarColumn;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

final class PlacementsRelationManager extends RelationManager
{
    protected static string $relationship = 'placements';

    protected static ?string $title = 'Placements';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Select::make('location_id')
                    ->required()
                    ->label('Location')
                    ->relationship(
                        'location',
                        'name',
                        modifyQueryUsing: fn (Builder $query): Builder => $query->where('is_active', true),
                    )
                    ->native(false)
                    ->searchable()
                    ->preload(),
                Select::make('supervisor_id')
                    ->required()
                    ->label('Supervisor')
                    ->relationship('supervisor', 'name')
                    ->native(false)
                    ->preload(),
                Grid::make(2)
                    ->schema([
                        TextInput::make('quota')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(100)
                            ->label('Quota')
                            ->suffix('People')
                            ->helperText('Number of available slots (1-100).'),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('location.name')
                    ->label('Location')
                    ->description(fn (Placement $record): ?string => $record->location?->address)
                    ->words(10)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('location.level')
                    ->label('Level')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('supervisor.name')
                    ->label('Supervisor')
                    ->words(10)
                    ->searchable()
                    ->sortable(),
                ProgressBarColumn::make('filled')
                    ->label('Filled')
                    ->state(fn (Placement $record) => [
                        'current' => $record->filled,
                        'total' => $record->quota,
                    ])
                    ->showProgressValue()
                    ->hidePercentage()
                    ->height('12px')
                    ->textPosition('inside')
                    ->thresholdDirection('ascending')
                    ->warningThreshold(50)
                    ->dangerThreshold(100),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('New Placement')
                    ->successNotification(
                        Notification::make()
                            ->title('Placement created')
                            ->success()
                            ->body('The placement has been created successfully.'),
                    ),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->successNotification(
                            Notification::make()
                                ->title('Placement updated')
                                ->success()
                                ->body('The placement has been saved successfully.'),
                        ),
                    DeleteAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->successNotification(
                            Notification::make()
                                ->title('Placement deleted')
                                ->success()
                                ->body('The placement has been deleted successfully.'),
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
                                ->title('Placements deleted')
                                ->success()
                                ->body('The selected placements have been deleted successfully.'),
                        ),
                ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedMapPin)
            ->emptyStateHeading('No placements yet')
            ->emptyStateDescription('Once you add your first placement, it will appear here.')
            ->defaultSort('created_at', direction: 'desc')
            ->identifier('placements')
            ->queryStringIdentifier('placements');
    }
}
