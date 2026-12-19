<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Programs\Schemas;

use App\Enums\ExpectedOutputType;
use App\Enums\FundingSource;
use App\Enums\IntellectualPropertyType;
use App\Enums\MbkmProgram;
use App\Enums\MemberRole;
use App\Enums\MembershipType;
use App\Enums\MemberType;
use App\Enums\ProgramType;
use App\Enums\PublicationMedia;
use App\Enums\RecognitionCategory;
use App\Enums\RegionLevel;
use App\Enums\RegistrationStatus;
use App\Enums\Semester;
use App\Models\Program;
use App\Models\ProgramReport;
use App\Models\Registration;
use App\Models\StudyProgram;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Hugomyb\FilamentMediaAction\Actions\MediaAction;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

final class ProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Callout::make('Note')
                    ->description(fn (?Program $record): ?string => $record?->note)
                    ->warning()
                    ->visible(fn (?Program $record): bool => $record?->note !== null),
                Section::make('Program')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                Select::make('program_type')
                                    ->required()
                                    ->string()
                                    ->enum(ProgramType::class)
                                    ->options(ProgramType::class)
                                    ->native(false)
                                    ->default(ProgramType::Research)
                                    ->validationAttribute('program type')
                                    ->label('Program Type')
                                    ->disabledOn('edit')
                                    ->live()
                                    ->afterStateUpdated(function (Set $set): void {
                                        $set('registration_id', null);
                                        $set('recognition_category', RecognitionCategory::Research);
                                        $set('mbkm_program', MbkmProgram::Flexible);
                                        $set('remarks', null);
                                    })
                                    ->columnSpan(1),
                                Select::make('registration_id')
                                    ->requiredIf('program_type', [
                                        ProgramType::KKN,
                                        ProgramType::Internship,
                                        ProgramType::K2P,
                                    ])
                                    ->validationAttribute('registration')
                                    ->label('Registration')
                                    ->relationship(
                                        name: 'registration',
                                        titleAttribute: 'id',
                                        modifyQueryUsing: fn (Builder $query, Get $get): Builder => $query->where('user_id', auth()->id())
                                            ->where('status', RegistrationStatus::Approved)
                                            ->whereRelation('period', 'program_type', $get('program_type')),
                                    )
                                    ->getOptionLabelFromRecordUsing(fn (Registration $record): string => $record->period->name)
                                    ->native(false)
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, Select $component): void {
                                        $registration = $component->getSelectedRecord();

                                        $set('location_name', $registration?->placement?->location->name);
                                        $set('location_level', $registration?->placement?->location->level);
                                        $set('academic_year', $registration?->period->academic_year);
                                        $set('semester', $registration?->period->semester);
                                        $set('program_starts_at', $registration?->period->program_starts_at);
                                        $set('program_ends_at', $registration?->period->program_ends_at);
                                    })
                                    ->visible(fn (Get $get): bool => $get('program_type') === ProgramType::KKN
                                        || $get('program_type') === ProgramType::Internship
                                        || $get('program_type') === ProgramType::K2P
                                    )
                                    ->columnSpan(1),
                                Select::make('recognition_category')
                                    ->requiredIf('program_type', ProgramType::Recognition)
                                    ->string()
                                    ->enum(RecognitionCategory::class)
                                    ->options(RecognitionCategory::class)
                                    ->native(false)
                                    ->default(RecognitionCategory::Research)
                                    ->validationAttribute('category')
                                    ->label('Category')
                                    ->visible(fn (Get $get): bool => $get('program_type') === ProgramType::Recognition)
                                    ->columnSpan(1),
                                Select::make('mbkm_program')
                                    ->requiredIf('program_type', [
                                        ProgramType::HumanitarianProject,
                                        ProgramType::Entrepreneurship,
                                        ProgramType::VillageDevelopment,
                                        ProgramType::StateDefense,
                                    ])
                                    ->string()
                                    ->enum(MbkmProgram::class)
                                    ->options(MbkmProgram::class)
                                    ->native(false)
                                    ->default(MbkmProgram::Flexible)
                                    ->validationAttribute('MBKM program')
                                    ->label('MBKM Program')
                                    ->visible(fn (Get $get): bool => $get('program_type') === ProgramType::HumanitarianProject
                                        || $get('program_type') === ProgramType::Entrepreneurship
                                        || $get('program_type') === ProgramType::VillageDevelopment
                                        || $get('program_type') === ProgramType::StateDefense
                                    )
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(1),
                Section::make('Activity Information')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextInput::make('theme')
                                    ->required()
                                    ->string()
                                    ->minLength(3)
                                    ->maxLength(255)
                                    ->validationAttribute('theme')
                                    ->label('Theme')
                                    ->columnSpan(2),
                            ]),
                        Grid::make(4)
                            ->schema([
                                Select::make('funding_source')
                                    ->required()
                                    ->string()
                                    ->enum(FundingSource::class)
                                    ->options(FundingSource::class)
                                    ->native(false)
                                    ->default(FundingSource::University)
                                    ->validationAttribute('funding source')
                                    ->label('Funding Source')
                                    ->live()
                                    ->afterStateUpdated(function (Set $set): void {
                                        $set('other_funding_source', null);
                                    })
                                    ->columnSpan(1),
                                TextInput::make('other_funding_source')
                                    ->requiredIf('funding_source', FundingSource::Other)
                                    ->string()
                                    ->minLength(3)
                                    ->maxLength(255)
                                    ->validationAttribute('please specify')
                                    ->label('Please Specify')
                                    ->visible(fn (Get $get): bool => $get('funding_source') === FundingSource::Other)
                                    ->columnSpan(1),
                            ]),
                        Grid::make(4)
                            ->schema([
                                Textarea::make('remarks')
                                    ->string()
                                    ->minLength(3)
                                    ->maxLength(1024)
                                    ->validationAttribute('remarks')
                                    ->label('Remarks')
                                    ->autosize()
                                    ->columnSpan(2),
                            ])
                            ->visible(fn (Get $get): bool => $get('program_type') === ProgramType::HumanitarianProject
                                || $get('program_type') === ProgramType::Entrepreneurship
                                || $get('program_type') === ProgramType::VillageDevelopment
                                || $get('program_type') === ProgramType::StateDefense
                            ),
                        Group::make([
                            Group::make([
                                Text::make('Location'),
                                Group::make([
                                    Grid::make(4)
                                        ->schema([
                                            TextInput::make('location_name')
                                                ->required()
                                                ->string()
                                                ->minLength(3)
                                                ->maxLength(255)
                                                ->validationAttribute('location name')
                                                ->label('Name')
                                                ->columnSpan(2),
                                        ]),
                                ])
                                    ->dense(false),
                            ])
                                ->dense(),
                            Grid::make(4)
                                ->schema([
                                    Radio::make('location_level')
                                        ->required()
                                        ->string()
                                        ->enum(RegionLevel::class)
                                        ->options(RegionLevel::class)
                                        ->default(RegionLevel::Regional)
                                        ->inline()
                                        ->validationAttribute('location level')
                                        ->label('Level')
                                        ->columnSpan(4),
                                ]),
                        ]),
                        Group::make([
                            Group::make([
                                Text::make('Period'),
                                Group::make([
                                    Grid::make(4)
                                        ->schema([
                                            TextInput::make('academic_year')
                                                ->required()
                                                ->string()
                                                ->regex('/^\d{4}\/\d{4}$/')
                                                ->maxLength(9)
                                                ->validationAttribute('academic year')
                                                ->label('Academic Year')
                                                ->placeholder('YYYY/YYYY')
                                                ->columnSpan(1),
                                            ToggleButtons::make('semester')
                                                ->required()
                                                ->enum(Semester::class)
                                                ->options(Semester::class)
                                                ->default(Semester::Odd)
                                                ->inline()
                                                ->grouped()
                                                ->fullWidth()
                                                ->validationAttribute('semester')
                                                ->label('Semester')
                                                ->columnSpan(1),
                                        ]),
                                ])
                                    ->dense(false),
                            ])
                                ->dense(),
                            Grid::make(4)
                                ->schema([
                                    DatePicker::make('program_starts_at')
                                        ->required()
                                        ->native(false)
                                        ->default(now()->addMonths(3))
                                        ->validationAttribute('start date')
                                        ->label('Start Date')
                                        ->columnSpan(1),
                                    DatePicker::make('program_ends_at')
                                        ->required()
                                        ->afterOrEqual('program_starts_at')
                                        ->native(false)
                                        ->default(now()->addMonths(6))
                                        ->validationAttribute('end date')
                                        ->label('End Date')
                                        ->columnSpan(1),
                                ]),
                        ]),
                    ])
                    ->columns(1),
                Section::make('Letters')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('assignment_letter')
                                    ->required()
                                    ->maxSize(10240)
                                    ->acceptedFileTypes([
                                        'application/pdf',
                                    ])
                                    ->validationAttribute('assignment letter')
                                    ->label('SK / Assignment Letter')
                                    ->collection('assignment-letter')
                                    ->multiple(false)
                                    ->disk('local')
                                    ->visibility('private')
                                    ->downloadable()
                                    ->columnSpan(2),
                            ]),
                        Grid::make(4)
                            ->schema([
                                TextInput::make('sk_number')
                                    ->required()
                                    ->string()
                                    ->maxLength(100)
                                    ->validationAttribute('SK number')
                                    ->label('SK Number')
                                    ->placeholder('XXX/SK/XXXX')
                                    ->columnSpan(1),
                                DatePicker::make('sk_date')
                                    ->required()
                                    ->native(false)
                                    ->validationAttribute('SK date')
                                    ->label('SK Date')
                                    ->columnSpan(1),
                            ]),
                        Grid::make(4)
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('reply_letter')
                                    ->nullable()
                                    ->maxSize(10240)
                                    ->acceptedFileTypes([
                                        'application/pdf',
                                    ])
                                    ->validationAttribute('reply letter')
                                    ->label('Reply Letter')
                                    ->collection('reply-letter')
                                    ->multiple(false)
                                    ->disk('local')
                                    ->visibility('private')
                                    ->downloadable()
                                    ->columnSpan(2),
                            ])
                            ->visible(fn (Get $get): bool => $get('program_type') === ProgramType::Research
                                || $get('program_type') === ProgramType::CommunityService
                                || $get('program_type') === ProgramType::KKN
                                || $get('program_type') === ProgramType::Internship
                                || $get('program_type') === ProgramType::K2P
                            ),
                    ])
                    ->columns(1)
                    ->visible(fn (Get $get): bool => $get('program_type') === ProgramType::Research
                        || $get('program_type') === ProgramType::CommunityService
                        || $get('program_type') === ProgramType::KKN
                        || $get('program_type') === ProgramType::Internship
                        || $get('program_type') === ProgramType::K2P
                        || $get('program_type') === ProgramType::HumanitarianProject
                        || $get('program_type') === ProgramType::Entrepreneurship
                        || $get('program_type') === ProgramType::VillageDevelopment
                        || $get('program_type') === ProgramType::StateDefense
                    ),
                Section::make('Memberships')
                    ->schema([
                        Radio::make('membership_type')
                            ->required()
                            ->string()
                            ->enum(MembershipType::class)
                            ->options(MembershipType::class)
                            ->default(MembershipType::Individual)
                            ->inline()
                            ->validationAttribute('membership type')
                            ->label('Membership Type')
                            ->live()
                            ->afterStateUpdated(function (Set $set, Get $get, ?MembershipType $state): void {
                                if ($state === MembershipType::Individual) {
                                    $members = Arr::take($get('members'), 1);
                                    $set('members', $members);
                                }
                            }),
                        Repeater::make('members')
                            ->relationship('members')
                            ->orderColumn('sort_order')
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
                            ->compact()
                            ->schema(
                                Schema::make()
                                    ->components([
                                        Select::make('member_type')
                                            ->required()
                                            ->string()
                                            ->enum(MemberType::class)
                                            ->options(MemberType::class)
                                            ->native(false)
                                            ->default(MemberType::Lecturer)
                                            ->validationAttribute('member type')
                                            ->label('Member Type'),
                                        TextInput::make('name')
                                            ->required()
                                            ->string()
                                            ->minLength(3)
                                            ->maxLength(255)
                                            ->validationAttribute('name')
                                            ->label('Name'),
                                        TextInput::make('identity_number')
                                            ->required()
                                            ->regex('/^\d+$/')
                                            ->maxLength(255)
                                            ->distinct()
                                            ->inputMode('numeric')
                                            ->validationAttribute('NIDN / NIM')
                                            ->label('NIDN / NIM'),
                                        Select::make('study_program_id')
                                            ->required()
                                            ->validationAttribute('study program')
                                            ->label('Study Program')
                                            ->relationship(
                                                name: 'studyProgram',
                                                titleAttribute: 'name',
                                                modifyQueryUsing: fn (Builder $query): Builder => $query->where('is_active', true)
                                                    ->orderBy('degree')
                                                    ->orderBy('name'),
                                            )
                                            ->getOptionLabelFromRecordUsing(fn (StudyProgram $record): string => "{$record->degree->getLabel()} - {$record->name}")
                                            ->native(false)
                                            ->searchable()
                                            ->preload(),
                                        Select::make('member_role')
                                            ->required()
                                            ->string()
                                            ->enum(MemberRole::class)
                                            ->options(MemberRole::class)
                                            ->native(false)
                                            ->default(MemberRole::Member)
                                            ->validationAttribute('role')
                                            ->label('Role'),
                                    ])
                                    ->lazyLoaded()
                            )
                            ->deleteAction(
                                fn (Action $action) => $action->requiresConfirmation(),
                            )
                            ->defaultItems(1)
                            ->cloneable(fn (Get $get): bool => $get('membership_type') !== MembershipType::Individual)
                            ->addable(fn (Get $get): bool => $get('membership_type') !== MembershipType::Individual)
                            ->addActionLabel('Add member')
                            ->addActionAlignment(Alignment::Center)
                            ->minItems(1)
                            ->maxItems(10)
                            ->maxItemsForProcessing(50),
                    ])
                    ->columns(1),
                Section::make('Report File')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('file')
                                    ->required(fn (string $operation): bool => $operation === 'create')
                                    ->maxSize(10240)
                                    ->acceptedFileTypes([
                                        'application/pdf',
                                    ])
                                    ->validationAttribute('file')
                                    ->label('File')
                                    ->collection('file')
                                    ->multiple(false)
                                    ->disk('local')
                                    ->visibility('private')
                                    ->preserveFilenames()
                                    ->downloadable()
                                    ->columnSpan(2),
                            ])
                            ->relationship('newReport', condition: fn (Get $get): mixed => $get('newReport.file')),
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
                            ->placeholder('No report submitted yet')
                            ->maxItemsForProcessing(50)
                            ->visibleOn('edit'),
                    ])
                    ->columns(1),
                Section::make('Expected Output')
                    ->schema([
                        Repeater::make('outputs')
                            ->relationship('outputs')
                            ->orderColumn('sort_order')
                            ->schema([
                                Grid::make(4)
                                    ->schema([
                                        Select::make('output_type')
                                            ->required()
                                            ->string()
                                            ->enum(ExpectedOutputType::class)
                                            ->options(ExpectedOutputType::class)
                                            ->native(false)
                                            ->default(ExpectedOutputType::Journal)
                                            ->validationAttribute('output type')
                                            ->label('Output Type')
                                            ->live()
                                            ->columnSpan(1),
                                    ]),
                                Grid::make(4)
                                    ->schema([
                                        TextInput::make('journal_name')
                                            ->required()
                                            ->string()
                                            ->minLength(3)
                                            ->maxLength(255)
                                            ->validationAttribute('journal name')
                                            ->label('Journal Name')
                                            ->columnSpan(1),
                                        Select::make('publication_media')
                                            ->required()
                                            ->string()
                                            ->enum(PublicationMedia::class)
                                            ->options(PublicationMedia::class)
                                            ->native(false)
                                            ->default(PublicationMedia::NationalUnaccreditedJournal)
                                            ->validationAttribute('publication media')
                                            ->label('Publication Media')
                                            ->columnSpan(1),
                                        TextInput::make('article_link')
                                            ->required()
                                            ->url()
                                            ->activeUrl()
                                            ->maxLength(255)
                                            ->validationAttribute('article link')
                                            ->label('Article Link')
                                            ->placeholder('https://example.com')
                                            ->columnSpan(1),
                                    ])
                                    ->visible(fn (Get $get): bool => $get('output_type') === ExpectedOutputType::Journal),
                                Grid::make(4)
                                    ->schema([
                                        TextInput::make('book_title')
                                            ->required()
                                            ->string()
                                            ->minLength(3)
                                            ->maxLength(255)
                                            ->validationAttribute('book title')
                                            ->label('Book Title')
                                            ->columnSpan(1),
                                        TextInput::make('isbn')
                                            ->required()
                                            ->regex('/^[0-9-]+$/')
                                            ->maxLength(17)
                                            ->validationAttribute('ISBN')
                                            ->label('ISBN')
                                            ->placeholder('978-623-00-0000-0')
                                            ->columnSpan(1),
                                        TextInput::make('publisher')
                                            ->required()
                                            ->string()
                                            ->minLength(3)
                                            ->maxLength(255)
                                            ->validationAttribute('publisher')
                                            ->label('Publisher')
                                            ->columnSpan(1),
                                    ])
                                    ->visible(fn (Get $get): bool => $get('output_type') === ExpectedOutputType::Book),
                                Grid::make(4)
                                    ->schema([
                                        TextInput::make('ip_name')
                                            ->required()
                                            ->string()
                                            ->minLength(3)
                                            ->maxLength(255)
                                            ->validationAttribute('IP name')
                                            ->label('IP Name')
                                            ->columnSpan(1),
                                        Select::make('ip_type')
                                            ->required()
                                            ->string()
                                            ->enum(IntellectualPropertyType::class)
                                            ->options(IntellectualPropertyType::class)
                                            ->native(false)
                                            ->default(IntellectualPropertyType::Copyright)
                                            ->validationAttribute('IP type')
                                            ->label('IP Type')
                                            ->columnSpan(1),
                                        TextInput::make('certificate_number')
                                            ->required()
                                            ->string()
                                            ->maxLength(255)
                                            ->validationAttribute('certificate number')
                                            ->label('Certificate Number')
                                            ->columnSpan(1),
                                        TextInput::make('certificate_year')
                                            ->required()
                                            ->numeric()
                                            ->integer()
                                            ->minValue(1900)
                                            ->maxValue(now()->year)
                                            ->inputMode('numeric')
                                            ->validationAttribute('certificate year')
                                            ->label('Certificate Year')
                                            ->columnSpan(1),
                                    ])
                                    ->visible(fn (Get $get): bool => $get('output_type') === ExpectedOutputType::IntellectualProperty),
                            ])
                            ->hiddenLabel()
                            ->defaultItems(1)
                            ->addActionLabel('Add output')
                            ->addActionAlignment(Alignment::Center)
                            ->deleteAction(
                                fn (Action $action) => $action->requiresConfirmation(),
                            )
                            ->cloneable()
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['output_type']?->getLabel())
                            ->minItems(1)
                            ->maxItems(10)
                            ->maxItemsForProcessing(50),
                    ])
                    ->columns(1)
                    ->visible(fn (Get $get): bool => $get('program_type') === ProgramType::Research
                        || $get('program_type') === ProgramType::CommunityService
                        || $get('program_type') === ProgramType::KKN
                        || $get('program_type') === ProgramType::Internship
                        || $get('program_type') === ProgramType::K2P
                        || $get('program_type') === ProgramType::ResearchPublication
                        || $get('program_type') === ProgramType::CommunityServicePublication
                    ),
                Section::make('Documentation')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('photo')
                                    ->required()
                                    ->image()
                                    ->maxSize(2048)
                                    ->acceptedFileTypes([
                                        'image/jpeg',
                                        'image/png',
                                    ])
                                    ->optimize('webp', 75)
                                    ->validationAttribute('photo')
                                    ->label('Photo')
                                    ->collection('documentation')
                                    ->multiple()
                                    ->maxFiles(10)
                                    ->panelLayout('grid')
                                    ->reorderable()
                                    ->appendFiles()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->downloadable()
                                    ->columnSpan(2),
                            ]),
                        Grid::make(4)
                            ->schema([
                                TextInput::make('video_link')
                                    ->nullable()
                                    ->url()
                                    ->activeUrl()
                                    ->maxLength(255)
                                    ->validationAttribute('video link')
                                    ->label('Video Link')
                                    ->placeholder('https://example.com')
                                    ->columnSpan(1),
                                TextInput::make('news_link')
                                    ->nullable()
                                    ->url()
                                    ->activeUrl()
                                    ->maxLength(255)
                                    ->validationAttribute('news link')
                                    ->label('News Link')
                                    ->placeholder('https://example.com')
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columns(1)
                    ->visible(fn (Get $get): bool => $get('program_type') === ProgramType::Research
                        || $get('program_type') === ProgramType::CommunityService
                        || $get('program_type') === ProgramType::KKN
                        || $get('program_type') === ProgramType::Internship
                        || $get('program_type') === ProgramType::K2P
                    ),
            ]);
    }
}
