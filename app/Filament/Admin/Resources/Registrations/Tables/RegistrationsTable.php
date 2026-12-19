<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Registrations\Tables;

use AmjadIqbal\FilamentRecordPdf\Actions\DownloadPdfAction;
use App\Enums\RegistrationStatus;
use App\Filament\Admin\Resources\Registrations\Actions\ReviewRegistrationAction;
use App\Models\Registration;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

final class RegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    TextColumn::make('user.name')
                        ->label('User')
                        ->description(
                            fn (Registration $record): ?string => $record->user?->email
                        )
                        ->words(10)
                        ->searchable()
                        ->sortable(),
                    TextColumn::make('placement.location.name')
                        ->label('Location')
                        ->placeholder('Unassigned')
                        ->description(
                            fn (Registration $record): ?string => $record->placement?->location?->address
                        )
                        ->words(10)
                        ->searchable()
                        ->sortable(),
                    TextColumn::make('status')
                        ->label('Status')
                        ->badge()
                        ->sortable()
                        ->alignEnd(),
                ]),
                Panel::make([
                    Stack::make([
                        Split::make([
                            TextColumn::make('period_label')
                                ->label('Period')
                                ->color('gray')
                                ->state('Period')
                                ->grow(false),
                            TextColumn::make('period.name')
                                ->label('Period')
                                ->words(10)
                                ->searchable()
                                ->sortable()
                                ->wrap()
                                ->alignEnd(),
                        ]),
                        Split::make([
                            TextColumn::make('academic_year_label')
                                ->label('Academic Year')
                                ->color('gray')
                                ->state('Academic Year')
                                ->grow(false),
                            TextColumn::make('period.academic_year')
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
                            TextColumn::make('period.semester')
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
                            TextColumn::make('period.program_type')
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
                                                ->state(fn (Registration $record): Collection => $record->activitiesAsSubject()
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
                    DownloadPdfAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->icon(Heroicon::ArrowDownTray)
                        ->disabled(fn (Registration $record): bool => $record->status !== RegistrationStatus::Approved)
                        ->pdfView('pdf.registration-proof')
                        ->pdfData(fn (Registration $record) => [])
                        ->pdfFilename(fn (Registration $record) => "Registration {$record->getKey()}")
                        ->pdfFormat('a4')
                        ->pdfDriver('dompdf')
                        ->pdfAbility(['downloadPdf']),
                    ViewAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->disabled(fn (Registration $record): bool => $record->status === RegistrationStatus::Draft)
                        ->authorizationTooltip()
                        ->authorizationMessage('Available after submission'),
                    ReviewRegistrationAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->icon(Heroicon::CheckCircle)
                        ->disabled(fn (Registration $record): bool => $record->status === RegistrationStatus::Draft),
                ])
                    ->buttonGroup(),
            ])
            ->toolbarActions([
                //
            ])
            ->emptyStateIcon(Heroicon::OutlinedClipboardDocumentList)
            ->emptyStateHeading('No registrations yet')
            ->emptyStateDescription('Once users submit a registration, it will appear here.')
            ->groups([
                Group::make('period.academic_year')
                    ->label('Academic Year')
                    ->collapsible(),
            ])
            ->defaultGroup('period.academic_year', direction: 'desc')
            ->groupingSettingsHidden()
            ->recordUrl(null)
            ->recordAction(null)
            ->reorderableColumns(false)
            ->defaultSort('created_at', direction: 'desc')
            ->identifier('registrations')
            ->queryStringIdentifier('registrations');
    }
}
