<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\GalleryPhotos\Schemas;

use App\Enums\StatusType;
use App\Enums\TaxonomyType;
use App\Models\Taxonomy;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Kisame76\FilamentAdvancedRichEditor\Forms\Components\AdvancedRichEditor;

final class GalleryPhotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Grid::make(3)
                    ->schema([
                        Group::make([
                            Section::make('Photo Content')
                                ->schema([
                                    TextInput::make('title')
                                        ->required()
                                        ->string()
                                        ->minLength(3)
                                        ->maxLength(100)
                                        ->label('Title')
                                        ->autofocus()
                                        ->live(true)
                                        ->afterStateUpdated(function (Get $get, Set $set, string $operation): void {
                                            if ($operation === 'create') {
                                                $slug = Str::slug($get('title'));
                                                $set('slug', $slug);
                                            }
                                        }),
                                    Repeater::make('images')
                                        ->relationship('photos')
                                        ->orderColumn('sort_order')
                                        ->schema([
                                            SpatieMediaLibraryFileUpload::make('src')
                                                ->nullable()
                                                ->image()
                                                ->maxSize(1024)
                                                ->acceptedFileTypes(['image/jpeg', 'image/png'])
                                                ->optimize('webp', 75)
                                                ->hiddenLabel()
                                                ->imageEditor()
                                                ->collection('images')
                                                ->multiple(false)
                                                ->disk('public')
                                                ->visibility('public')
                                                ->downloadable(),
                                            TextInput::make('alt')
                                                ->nullable()
                                                ->string()
                                                ->minLength(3)
                                                ->maxLength(100)
                                                ->label('Image Alt Text')
                                                ->live(onBlur: true),
                                        ])
                                        ->label('Images')
                                        ->defaultItems(1)
                                        ->addActionLabel('Add image')
                                        ->addActionAlignment(Alignment::Center)
                                        ->deleteAction(
                                            fn (Action $action) => $action->requiresConfirmation(),
                                        )
                                        ->reorderableWithButtons()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => $state['alt'])
                                        ->minItems(1)
                                        ->maxItems(10)
                                        ->maxItemsForProcessing(50),
                                    AdvancedRichEditor::make('content')
                                        ->nullable()
                                        ->maxLength(65535)
                                        ->label('Content')
                                        ->toolbarAlignment(Alignment::Left)
                                        ->spatieMediaLibrary()
                                        ->mediaLibrary(false)
                                        ->headingLevels([1, 2, 3, 4, 5, 6])
                                        ->fileAttachmentsMaxSize(2048)
                                        ->resizableImages()
                                        ->helperText('Use the toolbar to format text, add headings, lists, links, and images.'),
                                ]),
                            Section::make('Advanced Settings')
                                ->schema([
                                    TextInput::make('slug')
                                        ->required()
                                        ->alphaDash()
                                        ->minLength(3)
                                        ->maxLength(100)
                                        ->validationAttribute('url slug')
                                        ->label('URL Slug')
                                        ->prefix('/gallery/photos/')
                                        ->helperText('Use only lowercase letters, numbers, and hyphens.'),
                                    Group::make([
                                        Text::make('SEO Settings'),
                                        Group::make([
                                            TextInput::make('seo_title')
                                                ->dehydrated(false)
                                                ->nullable()
                                                ->string()
                                                ->minLength(3)
                                                ->maxLength(100)
                                                ->label('SEO Title')
                                                ->helperText('Leave empty to use photo title.'),
                                            Textarea::make('meta_description')
                                                ->dehydrated(false)
                                                ->nullable()
                                                ->string()
                                                ->minLength(3)
                                                ->maxLength(255)
                                                ->label('Meta Description')
                                                ->autosize()
                                                ->helperText('Recommended: 150-160 characters.'),
                                        ])
                                            ->dense(false),
                                    ])
                                        ->dense(),
                                ])
                                ->collapsed(),
                        ])
                            ->columnSpan(2),
                        Group::make([
                            Section::make('Publishing')
                                ->schema([
                                    Select::make('status')
                                        ->required()
                                        ->string()
                                        ->enum(StatusType::class)
                                        ->options(StatusType::class)
                                        ->native(false)
                                        ->default(StatusType::Draft)
                                        ->label('Status')
                                        ->selectablePlaceholder(false)
                                        ->live(),
                                    FusedGroup::make([
                                        DatePicker::make('published_date')
                                            ->requiredIf('status', StatusType::Scheduled)
                                            ->afterOrEqual('today')
                                            ->hiddenLabel()
                                            ->native(false)
                                            ->default(now()->addDay())
                                            ->minDate(now())
                                            ->dehydrated(false),
                                        TimePicker::make('published_time')
                                            ->requiredIf('status', StatusType::Scheduled)
                                            ->hiddenLabel()
                                            ->seconds(false)
                                            ->default('09:00')
                                            ->dehydrated(false),
                                    ])
                                        ->label('Publish Date & Time')
                                        ->columns(2)
                                        ->helperText('The news will be published automatically at this date and time')
                                        ->visible(fn (Get $get): bool => $get('status') === StatusType::Scheduled),
                                ]),
                            Section::make('Categories')
                                ->schema([
                                    Select::make('categories')
                                        ->required()
                                        ->label('Name')
                                        ->relationship(
                                            'categories',
                                            'name',
                                            modifyQueryUsing: fn (Builder $query): Builder => $query->orderBy('lft'),
                                        )
                                        ->getOptionLabelFromRecordUsing(fn (Taxonomy $record): string => str_repeat('—', $record->depth)." {$record->name}")
                                        ->createOptionModalHeading('Category')
                                        ->createOptionForm([
                                            TextInput::make('name')
                                                ->required()
                                                ->string()
                                                ->minLength(3)
                                                ->maxLength(100)
                                                ->label('Name'),
                                            Select::make('parent_id')
                                                ->label('Parent Category')
                                                ->relationship(
                                                    'parent',
                                                    'name',
                                                    modifyQueryUsing: fn (Builder $query): Builder => $query->where('type', TaxonomyType::Gallery)
                                                        ->orderBy('lft'),
                                                )
                                                ->getOptionLabelFromRecordUsing(fn (Taxonomy $record): string => str_repeat('—', $record->depth)." {$record->name}")
                                                ->native(false)
                                                ->preload(),
                                            Textarea::make('description')
                                                ->string()
                                                ->minLength(3)
                                                ->maxLength(1024)
                                                ->label('Description')
                                                ->autosize(),
                                        ])
                                        ->createOptionUsing(function (array $data): string {
                                            return Taxonomy::create([
                                                'name' => $data['name'],
                                                'parent_id' => $data['parent_id'],
                                                'description' => $data['description'],
                                                'type' => TaxonomyType::Gallery,
                                            ])->getKey();
                                        })
                                        ->multiple()
                                        ->native(false)
                                        ->preload(),
                                ]),
                        ]),
                    ]),
            ]);
    }
}
