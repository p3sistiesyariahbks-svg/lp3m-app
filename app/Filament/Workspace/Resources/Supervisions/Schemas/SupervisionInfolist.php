<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Supervisions\Schemas;

use AhmedAbdelrhman\FilamentMediaGallery\Infolists\Components\MediaGalleryEntry;
use App\Enums\DegreeLevel;
use App\Enums\ExpectedOutputType;
use App\Enums\FundingSource;
use App\Enums\ProgramType;
use App\Models\Program;
use App\Models\ProgramMember;
use App\Models\ProgramOutput;
use App\Models\ProgramReport;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Hugomyb\FilamentMediaAction\Actions\MediaAction;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;

final class SupervisionInfolist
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
                                TextEntry::make('program_type')
                                    ->label('Program Type')
                                    ->badge()
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('registration.period.name')
                                    ->label('Registration')
                                    ->placeholder('-')
                                    ->visible(fn (Program $record): bool => $record->program_type === ProgramType::KKN
                                        || $record->program_type === ProgramType::Internship
                                        || $record->program_type === ProgramType::K2P
                                    )
                                    ->columnSpan(1),
                                TextEntry::make('recognition_category')
                                    ->label('Category')
                                    ->placeholder('-')
                                    ->visible(fn (Program $record): bool => $record->program_type === ProgramType::Recognition)
                                    ->columnSpan(1),
                                TextEntry::make('mbkm_program')
                                    ->label('MBKM Program')
                                    ->placeholder('-')
                                    ->visible(fn (Program $record): bool => $record->program_type === ProgramType::HumanitarianProject
                                        || $record->program_type === ProgramType::Entrepreneurship
                                        || $record->program_type === ProgramType::VillageDevelopment
                                        || $record->program_type === ProgramType::StateDefense
                                    )
                                    ->columnSpan(1),
                                TextEntry::make('user.name')
                                    ->label('User')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('created_at')
                                    ->label('Created At')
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
                Section::make('Activity Information')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('theme')
                                    ->label('Theme')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('funding_source')
                                    ->label('Funding Source')
                                    ->formatStateUsing(fn (FundingSource $state, Program $record): ?string => $state === FundingSource::Other
                                        ? $record->other_funding_source
                                        : $state->getLabel()
                                    )
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('remarks')
                                    ->label('Remarks')
                                    ->placeholder('-')
                                    ->visible(fn (Program $record): bool => $record->program_type === ProgramType::HumanitarianProject
                                        || $record->program_type === ProgramType::Entrepreneurship
                                        || $record->program_type === ProgramType::VillageDevelopment
                                        || $record->program_type === ProgramType::StateDefense
                                    )
                                    ->columnSpan(2),
                            ]),
                        Group::make([
                            Text::make('Period'),
                            Group::make([
                                Grid::make(4)
                                    ->schema([
                                        TextEntry::make('academic_year')
                                            ->label('Academic Year')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('semester')
                                            ->label('Semester')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('program_starts_at')
                                            ->label('Start Date')
                                            ->date()
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('program_ends_at')
                                            ->label('End Date')
                                            ->date()
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                    ]),
                            ])
                                ->dense(false),
                        ])
                            ->dense(),
                        Group::make([
                            Text::make('Location'),
                            Group::make([
                                Grid::make(4)
                                    ->schema([
                                        TextEntry::make('location_name')
                                            ->label('Name')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('location_level')
                                            ->label('Level')
                                            ->badge()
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
                Section::make('Letters')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                Actions::make([
                                    MediaAction::make('assignment_letter')
                                        ->label('View SK / Assignment Letter')
                                        ->link()
                                        ->icon(Heroicon::OutlinedDocumentText)
                                        ->modalHeading('SK / Assignment Letter')
                                        ->modalWidth(Width::TwoExtraLarge)
                                        ->modalContent(fn (MediaAction $action): View|Htmlable => $action->getContentView())
                                        ->media(fn (Program $record): ?string => $record->getFirstMedia('assignment-letter')
                                            ?->getTemporaryUrl(now()->addMinutes(5)),
                                        )
                                        ->disabled(fn (Program $record): bool => ! $record->hasMedia('assignment-letter')),
                                ])
                                    ->label('SK / Assignment Letter')
                                    ->columnSpan(1),
                                TextEntry::make('sk_number')
                                    ->label('SK Number')
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                TextEntry::make('sk_date')
                                    ->label('SK Date')
                                    ->date()
                                    ->placeholder('-')
                                    ->columnSpan(1),
                                Actions::make([
                                    MediaAction::make('reply_letter')
                                        ->label('View Reply Letter')
                                        ->link()
                                        ->icon(Heroicon::OutlinedDocumentText)
                                        ->modalHeading('Reply Letter')
                                        ->modalWidth(Width::TwoExtraLarge)
                                        ->modalContent(fn (MediaAction $action): View|Htmlable => $action->getContentView())
                                        ->media(fn (Program $record): ?string => $record->getFirstMedia('reply-letter')
                                            ?->getTemporaryUrl(now()->addMinutes(5)),
                                        )
                                        ->disabled(fn (Program $record): bool => ! $record->hasMedia('reply-letter')),
                                ])
                                    ->label('Reply Letter')
                                    ->visible(fn (Program $record): bool => $record->program_type === ProgramType::Research
                                        || $record->program_type === ProgramType::CommunityService
                                        || $record->program_type === ProgramType::KKN
                                        || $record->program_type === ProgramType::Internship
                                        || $record->program_type === ProgramType::K2P
                                    )
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(1)
                    ->collapsible()
                    ->visible(fn (Program $record): bool => $record->program_type === ProgramType::Research
                        || $record->program_type === ProgramType::CommunityService
                        || $record->program_type === ProgramType::KKN
                        || $record->program_type === ProgramType::Internship
                        || $record->program_type === ProgramType::K2P
                        || $record->program_type === ProgramType::HumanitarianProject
                        || $record->program_type === ProgramType::Entrepreneurship
                        || $record->program_type === ProgramType::VillageDevelopment
                        || $record->program_type === ProgramType::StateDefense
                    ),
                Section::make('Memberships')
                    ->schema([
                        TextEntry::make('membership_type')
                            ->label('Membership Type')
                            ->badge()
                            ->placeholder('-'),
                        RepeatableEntry::make('members')
                            ->label('Members')
                            ->table([
                                TableColumn::make('Member Type')
                                    ->wrapHeader()
                                    ->alignment(Alignment::Start),
                                TableColumn::make('Name')
                                    ->wrapHeader()
                                    ->alignment(Alignment::Start),
                                TableColumn::make('NIDN / NIM')
                                    ->wrapHeader()
                                    ->alignment(Alignment::Start),
                                TableColumn::make('Study Program')
                                    ->wrapHeader()
                                    ->alignment(Alignment::Start),
                                TableColumn::make('Role')
                                    ->wrapHeader()
                                    ->alignment(Alignment::Start),
                            ])
                            ->schema([
                                TextEntry::make('member_type')
                                    ->label('Member Type')
                                    ->placeholder('-'),
                                TextEntry::make('name')
                                    ->label('Name')
                                    ->placeholder('-'),
                                TextEntry::make('identity_number')
                                    ->label('NIDN / NIM')
                                    ->placeholder('-'),
                                TextEntry::make('studyProgram.degree')
                                    ->label('Study Program')
                                    ->formatStateUsing(fn (DegreeLevel $state, ProgramMember $record): string => "{$state->getLabel()} - {$record->studyProgram->name}",
                                    )
                                    ->placeholder('-'),
                                TextEntry::make('member_role')
                                    ->label('Role')
                                    ->placeholder('-'),
                            ])
                            ->placeholder('-'),
                    ])
                    ->columns(1)
                    ->collapsible(),
                Section::make('Report File')
                    ->schema([
                        RepeatableEntry::make('reports')
                            ->label('Report History')
                            ->table([
                                TableColumn::make('Version')
                                    ->wrapHeader()
                                    ->alignment(Alignment::Start),
                                TableColumn::make('File Name')
                                    ->wrapHeader()
                                    ->alignment(Alignment::Start),
                                TableColumn::make('Submitted At')
                                    ->wrapHeader()
                                    ->alignment(Alignment::Start),
                                TableColumn::make('Similarity (%)')
                                    ->wrapHeader()
                                    ->alignment(Alignment::Start),
                            ])
                            ->schema([
                                TextEntry::make('version')
                                    ->label('Version')
                                    ->prefix('v'),
                                Actions::make([
                                    MediaAction::make('file')
                                        ->label(fn (ProgramReport $record): ?string => $record->getFirstMedia('file')
                                            ?->file_name
                                        )
                                        ->link()
                                        ->icon(Heroicon::OutlinedDocumentText)
                                        ->modalHeading('Report File')
                                        ->modalWidth(Width::TwoExtraLarge)
                                        ->modalContent(fn (MediaAction $action): View|Htmlable => $action->getContentView())
                                        ->media(fn (ProgramReport $record): ?string => $record->getFirstMedia('file')
                                            ?->getTemporaryUrl(now()->addMinutes(5)),
                                        )
                                        ->disabled(fn (ProgramReport $record): bool => ! $record->hasMedia('file')),
                                ]),
                                TextEntry::make('created_at')
                                    ->label('Submitted At')
                                    ->dateTime()
                                    ->since()
                                    ->isoDateTimeTooltip()
                                    ->placeholder('-'),
                                TextEntry::make('similarity')
                                    ->label('Similarity (%)')
                                    ->suffix('%')
                                    ->placeholder('-'),
                            ])
                            ->placeholder('No report submitted yet'),
                    ])
                    ->columns(1)
                    ->collapsible(),
                Section::make('Expected Output')
                    ->schema([
                        RepeatableEntry::make('outputs')
                            ->hiddenLabel()
                            ->schema([
                                Grid::make(4)
                                    ->schema([
                                        TextEntry::make('output_type')
                                            ->label('Output Type')
                                            ->badge()
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                    ]),
                                Grid::make(4)
                                    ->schema([
                                        TextEntry::make('journal_name')
                                            ->label('Journal Name')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('publication_media')
                                            ->label('Publication Media')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('article_link')
                                            ->label('Article Link')
                                            ->url(fn (?string $state): ?string => $state)
                                            ->openUrlInNewTab()
                                            ->color('primary')
                                            ->placeholder('-')
                                            ->columnSpan(2),
                                    ])
                                    ->visible(fn (ProgramOutput $record): bool => $record->output_type === ExpectedOutputType::Journal),
                                Grid::make(4)
                                    ->schema([
                                        TextEntry::make('book_title')
                                            ->label('Book Title')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('isbn')
                                            ->label('ISBN')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('publisher')
                                            ->label('Publisher')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                    ])
                                    ->visible(fn (ProgramOutput $record): bool => $record->output_type === ExpectedOutputType::Book),
                                Grid::make(4)
                                    ->schema([
                                        TextEntry::make('ip_name')
                                            ->label('IP Name')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('ip_type')
                                            ->label('IP Type')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('certificate_number')
                                            ->label('Certificate Number')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                        TextEntry::make('certificate_year')
                                            ->label('Certificate Year')
                                            ->placeholder('-')
                                            ->columnSpan(1),
                                    ])
                                    ->visible(fn (ProgramOutput $record): bool => $record->output_type === ExpectedOutputType::IntellectualProperty),
                            ])
                            ->placeholder('-'),
                    ])
                    ->columns(1)
                    ->collapsible()
                    ->visible(fn (Program $record): bool => $record->program_type === ProgramType::Research
                        || $record->program_type === ProgramType::CommunityService
                        || $record->program_type === ProgramType::KKN
                        || $record->program_type === ProgramType::Internship
                        || $record->program_type === ProgramType::K2P
                        || $record->program_type === ProgramType::ResearchPublication
                        || $record->program_type === ProgramType::CommunityServicePublication
                    ),
                Section::make('Documentation')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                MediaGalleryEntry::make('photo')
                                    ->label('Photo')
                                    ->collection('documentation')
                                    ->size(96)
                                    ->columnSpan(4),
                                TextEntry::make('video_link')
                                    ->label('Video Link')
                                    ->url(fn (?string $state): ?string => $state)
                                    ->openUrlInNewTab()
                                    ->color('primary')
                                    ->placeholder('-')
                                    ->columnSpan(2),
                                TextEntry::make('news_link')
                                    ->label('News Link')
                                    ->url(fn (?string $state): ?string => $state)
                                    ->openUrlInNewTab()
                                    ->color('primary')
                                    ->placeholder('-')
                                    ->columnSpan(2),
                            ]),
                    ])
                    ->columns(1)
                    ->collapsible()
                    ->visible(fn (Program $record): bool => $record->program_type === ProgramType::Research
                        || $record->program_type === ProgramType::CommunityService
                        || $record->program_type === ProgramType::KKN
                        || $record->program_type === ProgramType::Internship
                        || $record->program_type === ProgramType::K2P
                    ),
            ]);
    }
}
