<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Registrations\Schemas;

use App\Enums\DegreeLevel;
use App\Enums\LivingWith;
use App\Models\Registration;
use Carbon\CarbonInterface;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Hugomyb\FilamentMediaAction\Actions\MediaAction;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;

final class RegistrationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Overview')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('period.name')
                                    ->label('Period')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('period.program_type')
                                    ->label('Program Type')
                                    ->badge()
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('period.registration_opens_at')
                                    ->label('Registration Date')
                                    ->formatStateUsing(fn (CarbonInterface $state, Registration $record): string => "{$state->toDateString()} – {$record->period->registration_closes_at->toDateString()}"
                                    )
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('period.program_starts_at')
                                    ->label('Program Date')
                                    ->formatStateUsing(fn (CarbonInterface $state, Registration $record): string => "{$state->toDateString()} – {$record->period->program_ends_at->toDateString()}"
                                    )
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('period.academic_year')
                                    ->label('Academic Year')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('period.semester')
                                    ->label('Semester')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('period.fee')
                                    ->label('Fee')
                                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                                    ->default(0)
                                    ->columnSpan(1),
                                TextEntry::make('user.name')
                                    ->label('User')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('created_at')
                                    ->label('Registered At')
                                    ->dateTime()
                                    ->since()
                                    ->isoDateTimeTooltip()
                                    ->columnSpan(1),
                                TextEntry::make('submitted_at')
                                    ->label('Submitted At')
                                    ->dateTime()
                                    ->since()
                                    ->isoDateTimeTooltip()
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('reviewer.name')
                                    ->label('Reviewed By')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('reviewed_at')
                                    ->label('Reviewed At')
                                    ->dateTime()
                                    ->since()
                                    ->isoDateTimeTooltip()
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge()
                                    ->columnSpan(1),
                                TextEntry::make('note')
                                    ->label('Note')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(1),
                Section::make('Personal Information')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('studentProfile.nik')
                                    ->label('NIK')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('studentProfile.nim')
                                    ->label('NIM')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('studentProfile.studyProgram.degree')
                                    ->label('Study Program')
                                    ->formatStateUsing(fn (DegreeLevel $state, Registration $record): string => "{$state->getLabel()} - {$record->studentProfile->studyProgram->name}",
                                    )
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('studentProfile.name')
                                    ->label('Full Name')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('studentProfile.gender')
                                    ->label('Gender')
                                    ->badge()
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('studentProfile.birth_place')
                                    ->label('Place of Birth')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('studentProfile.birth_date')
                                    ->label('Date of Birth')
                                    ->date()
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('studentProfile.religion')
                                    ->label('Religion')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('studentProfile.address')
                                    ->label('Residential Address')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('studentProfile.living_with')
                                    ->label('Living With')
                                    ->formatStateUsing(fn (LivingWith $state, Registration $record): string => $state === LivingWith::Other
                                        ? $record->studentProfile->living_with_other
                                        : $state->getLabel()
                                    )
                                    ->placeholder('-')
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(1)
                    ->collapsible(),
                Section::make('Parent Information')
                    ->schema([
                        Group::make([
                            Text::make('Father'),
                            Group::make([
                                Grid::make(4)
                                    ->schema([
                                        TextEntry::make('father.name')
                                            ->label('Name')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('father.birth_place')
                                            ->label('Place of Birth')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('father.birth_date')
                                            ->label('Date of Birth')
                                            ->date()
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('father.education')
                                            ->label('Education')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('father.occupation')
                                            ->label('Occupation')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('father.address')
                                            ->label('Full Address')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                    ]),
                            ])
                                ->dense(false),
                        ])
                            ->dense(),
                        Group::make([
                            Text::make('Mother'),
                            Group::make([
                                Grid::make(4)
                                    ->schema([
                                        TextEntry::make('mother.name')
                                            ->label('Name')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('mother.birth_place')
                                            ->label('Place of Birth')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('mother.birth_date')
                                            ->label('Date of Birth')
                                            ->date()
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('mother.education')
                                            ->label('Education')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('mother.occupation')
                                            ->label('Occupation')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('mother.address')
                                            ->label('Full Address')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                    ]),
                            ])
                                ->dense(false),
                        ])
                            ->dense(),
                    ])
                    ->columns(1)
                    ->collapsible(),
                Section::make('Contact Information')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('user.email')
                                    ->label('Email Address')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('user.phone_number')
                                    ->label('Phone Number')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(1)
                    ->collapsible(),
                Section::make('Documents')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                Actions::make([
                                    MediaAction::make('computer_certificate')
                                        ->label('View Computer Certificate')
                                        ->link()
                                        ->icon(Heroicon::OutlinedDocumentText)
                                        ->modalHeading('Computer Certificate')
                                        ->modalWidth(Width::TwoExtraLarge)
                                        ->modalContent(fn (MediaAction $action): View|Htmlable => $action->getContentView())
                                        ->media(fn (Registration $record): ?string => $record->getFirstMedia('computer-certificate')
                                            ?->getTemporaryUrl(now()->addMinutes(5)),
                                        )
                                        ->disabled(fn (Registration $record): bool => ! $record->hasMedia('computer-certificate')),
                                ])
                                    ->label('Computer Certificate')
                                    ->columnSpan(1),
                                Actions::make([
                                    MediaAction::make('skpi_certificate')
                                        ->label('View SKPI Certificate')
                                        ->link()
                                        ->icon(Heroicon::OutlinedDocumentText)
                                        ->modalHeading('SKPI Certificate')
                                        ->modalWidth(Width::TwoExtraLarge)
                                        ->modalContent(fn (MediaAction $action): View|Htmlable => $action->getContentView())
                                        ->media(fn (Registration $record): ?string => $record->getFirstMedia('skpi-certificate')
                                            ?->getTemporaryUrl(now()->addMinutes(5)),
                                        )
                                        ->disabled(fn (Registration $record): bool => ! $record->hasMedia('skpi-certificate')),
                                ])
                                    ->label('SKPI Certificate')
                                    ->columnSpan(1),
                                Actions::make([
                                    MediaAction::make('parental_consent_letter')
                                        ->label('View Parental Consent Letter')
                                        ->link()
                                        ->icon(Heroicon::OutlinedDocumentText)
                                        ->modalHeading('Parental Consent Letter')
                                        ->modalWidth(Width::TwoExtraLarge)
                                        ->modalContent(fn (MediaAction $action): View|Htmlable => $action->getContentView())
                                        ->media(fn (Registration $record): ?string => $record->getFirstMedia('parental-consent-letter')
                                            ?->getTemporaryUrl(now()->addMinutes(5)),
                                        )
                                        ->disabled(fn (Registration $record): bool => ! $record->hasMedia('parental-consent-letter')),
                                ])
                                    ->label('Parental Consent Letter')
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(1)
                    ->collapsible(),
                Section::make('Payment')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                Actions::make([
                                    MediaAction::make('id_card')
                                        ->label('View ID Card')
                                        ->link()
                                        ->icon(Heroicon::OutlinedDocumentText)
                                        ->modalHeading('ID Card')
                                        ->modalWidth(Width::TwoExtraLarge)
                                        ->modalContent(fn (MediaAction $action): View|Htmlable => $action->getContentView())
                                        ->media(fn (Registration $record): ?string => $record->getFirstMedia('id-card')
                                            ?->getTemporaryUrl(now()->addMinutes(5)),
                                        )
                                        ->disabled(fn (Registration $record): bool => ! $record->hasMedia('id-card')),
                                ])
                                    ->label('ID Card')
                                    ->columnSpan(1),
                                Actions::make([
                                    MediaAction::make('receipt')
                                        ->label('View Receipt')
                                        ->link()
                                        ->icon(Heroicon::OutlinedDocumentText)
                                        ->modalHeading('Receipt')
                                        ->modalWidth(Width::TwoExtraLarge)
                                        ->modalContent(fn (MediaAction $action): View|Htmlable => $action->getContentView())
                                        ->media(fn (Registration $record): ?string => $record->getFirstMedia('receipt')
                                            ?->getTemporaryUrl(now()->addMinutes(5)),
                                        )
                                        ->disabled(fn (Registration $record): bool => ! $record->hasMedia('receipt')),
                                ])
                                    ->label('Receipt')
                                    ->columnSpan(1),
                                TextEntry::make('period.fee')
                                    ->label('Bill')
                                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('amount')
                                    ->label('Paid')
                                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                                    ->placeholder('-')
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(1)
                    ->collapsible(),
                Section::make('Location Information')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('placement.location.name')
                                    ->label('Name')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('placement.location.level')
                                    ->label('Level')
                                    ->badge()
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('placement.location.address')
                                    ->label('Address')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('placement.supervisor.name')
                                    ->label('Supervisor')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(1)
                    ->collapsible(),
            ]);
    }
}
