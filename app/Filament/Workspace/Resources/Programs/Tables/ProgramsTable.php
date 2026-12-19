<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Programs\Tables;

use App\Enums\ProgramStatus;
use App\Models\Program;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

final class ProgramsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    TextColumn::make('theme')
                        ->label('Theme')
                        ->description(
                            fn (Program $record): ?string => $record->location_name
                        )
                        ->words(10)
                        ->size(TextSize::Large)
                        ->weight(FontWeight::Bold)
                        ->searchable()
                        ->sortable(),
                    TextColumn::make('status')
                        ->label('Status')
                        ->badge()
                        ->sortable()
                        ->grow(false)
                        ->alignEnd(),
                ]),
                Panel::make([
                    Stack::make([
                        Split::make([
                            TextColumn::make('academic_year_label')
                                ->label('Academic Year')
                                ->color('gray')
                                ->state('Academic Year')
                                ->grow(false),
                            TextColumn::make('academic_year')
                                ->label('Academic Year')
                                ->words(10)
                                ->searchable()
                                ->sortable()
                                ->alignEnd(),
                        ]),
                        Split::make([
                            TextColumn::make('semester_label')
                                ->label('Semester')
                                ->color('gray')
                                ->state('Semester')
                                ->grow(false),
                            TextColumn::make('semester')
                                ->label('Semester')
                                ->sortable()
                                ->alignEnd(),
                        ]),
                        Split::make([
                            TextColumn::make('program_type_label')
                                ->label('Program Type')
                                ->color('gray')
                                ->state('Program Type')
                                ->grow(false),
                            TextColumn::make('program_type')
                                ->label('Program Type')
                                ->badge()
                                ->searchable()
                                ->sortable()
                                ->alignEnd(),
                        ]),
                        Split::make([
                            TextColumn::make('submitted_at_label')
                                ->label('Submitted At')
                                ->color('gray')
                                ->state('Submitted At')
                                ->grow(false),
                            TextColumn::make('submitted_at')
                                ->label('Submitted At')
                                ->dateTime()
                                ->since()
                                ->isoDateTimeTooltip()
                                ->placeholder('Not submitted')
                                ->sortable()
                                ->alignEnd(),
                        ]),
                        Split::make([
                            TextColumn::make('last_activity_label')
                                ->label('Last Activity')
                                ->color('gray')
                                ->state('Last Activity')
                                ->grow(false),
                            TextColumn::make('updated_at')
                                ->label('Last Activity')
                                ->dateTime()
                                ->since()
                                ->isoDateTimeTooltip()
                                ->sortable()
                                ->alignEnd(),
                        ]),
                        Split::make([
                            TextColumn::make('activity_log_label')
                                ->label('Activity Log')
                                ->color('gray')
                                ->state('Activity Log'),
                            TextColumn::make('activity_log')
                                ->label('Activity Log')
                                ->color('primary')
                                ->state('View Log')
                                ->weight(FontWeight::SemiBold)
                                ->grow(false)
                                ->action(
                                    Action::make('activityLog')
                                        ->label('Activity Log')
                                        ->modalHeading('Activity Log')
                                        ->modalWidth(Width::TwoExtraLarge)
                                        ->modalSubmitAction(false)
                                        ->modalCancelAction(false)
                                        ->schema([
                                            RepeatableEntry::make('activities')
                                                ->hiddenLabel()
                                                ->state(fn (Program $record): Collection => $record->activitiesAsSubject()
                                                    ->with('causer')
                                                    ->latest()
                                                    ->get()
                                                )
                                                ->lazyLoadedState()
                                                ->table([
                                                    TableColumn::make('Date')
                                                        ->wrapHeader()
                                                        ->alignment(Alignment::Start),
                                                    TableColumn::make('User')
                                                        ->wrapHeader()
                                                        ->alignment(Alignment::Start),
                                                    TableColumn::make('Description')
                                                        ->wrapHeader()
                                                        ->alignment(Alignment::Start),
                                                ])
                                                ->schema([
                                                    TextEntry::make('created_at')
                                                        ->label('Date')
                                                        ->dateTime()
                                                        ->since()
                                                        ->isoDateTimeTooltip(),
                                                    TextEntry::make('causer.name')
                                                        ->label('User')
                                                        ->placeholder('System'),
                                                    TextEntry::make('description')
                                                        ->label('Description'),
                                                ])
                                                ->placeholder('No activity yet')
                                                ->maxItemsForProcessing(50),
                                        ]),
                                ),
                        ]),
                    ])
                        ->space(1),
                ])
                    ->collapsible(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->disabled(fn (Program $record): bool => $record->status === ProgramStatus::Draft)
                        ->authorizationTooltip()
                        ->authorizationMessage('Available after submission'),
                    EditAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->disabled(fn (Program $record): bool => $record->status === ProgramStatus::Approved)
                        ->authorizationTooltip()
                        ->authorizationMessage('Approved programs cannot be edited'),
                    DeleteAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->successNotification(
                            Notification::make()
                                ->title('Program deleted')
                                ->success()
                                ->body('The program has been deleted successfully.'),
                        )
                        ->disabled(fn (Program $record): bool => $record->status !== ProgramStatus::Draft)
                        ->authorizationTooltip()
                        ->authorizationMessage('Only draft programs can be deleted'),
                ])
                    ->buttonGroup(),
            ])
            ->toolbarActions([
                //
            ])
            ->emptyStateIcon(Heroicon::OutlinedBriefcase)
            ->emptyStateHeading('No programs yet')
            ->emptyStateDescription('Once you create your first program, it will appear here.')
            ->recordUrl(null)
            ->recordAction(null)
            ->reorderableColumns(false)
            ->defaultSort('created_at', direction: 'desc')
            ->identifier('programs')
            ->queryStringIdentifier('programs');
    }
}
