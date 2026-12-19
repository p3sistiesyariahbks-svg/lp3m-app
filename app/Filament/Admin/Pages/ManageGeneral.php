<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Enums\RoleType;
use App\Enums\SiteLanguage;
use App\Filament\Admin\Clusters\Settings\SettingsCluster;
use App\Settings\GeneralSettings;
use BackedEnum;
use EduardoRibeiroDev\FilamentLeaflet\Enums\GeoSearchProvider;
use EduardoRibeiroDev\FilamentLeaflet\Enums\TileLayer;
use EduardoRibeiroDev\FilamentLeaflet\Fields\GeoSearchInput;
use EduardoRibeiroDev\FilamentLeaflet\Fields\MapPicker;
use EduardoRibeiroDev\FilamentLeaflet\ValueObjects\GeoSearchResult;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Arr;
use Kisame76\FilamentAdvancedRichEditor\Forms\Components\AdvancedRichEditor;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Teknyo\LocaleHelper\Facades\LocaleHelper;

final class ManageGeneral extends SettingsPage
{
    protected static ?string $cluster = SettingsCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'General';

    protected static string $settings = GeneralSettings::class;

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Group::make([
                    Section::make('Site Details')
                        ->schema([
                            TextInput::make('site_name')
                                ->required()
                                ->string()
                                ->minLength(3)
                                ->maxLength(100)
                                ->label('Site Name')
                                ->helperText('Displayed in browser title and emails'),
                            Grid::make()
                                ->schema([
                                    TextInput::make('support_email')
                                        ->nullable()
                                        ->email()
                                        ->label('Support Email')
                                        ->placeholder('support@example.com'),
                                    TextInput::make('support_phone')
                                        ->nullable()
                                        ->tel()
                                        ->minLength(6)
                                        ->maxLength(20)
                                        ->label('Support Phone')
                                        ->placeholder('+12345678900000'),
                                ]),
                            AdvancedRichEditor::make('footer_page')
                                ->nullable()
                                ->minLength(0)
                                ->maxLength(65535)
                                ->label('Footer Page')
                                ->toolbarAlignment(Alignment::Left)
                                ->mediaLibrary(false)
                                ->headingLevels([1, 2, 3, 4, 5, 6])
                                ->fileAttachmentsMaxSize(2048)
                                ->resizableImages()
                                ->helperText('Use the toolbar to format text, add headings, lists, links, and images.'),
                        ]),
                    Section::make('Address')
                        ->schema([
                            GeoSearchInput::make('location_search')
                                ->label('Search Location')
                                ->provider(GeoSearchProvider::Nominatim)
                                ->limit(10)
                                ->withAddressDetails()
                                ->language('id')
                                ->cacheResults(0)
                                ->minSearchLength(3)
                                ->textMode(false)
                                ->dehydrated(false)
                                ->live()
                                ->afterStateUpdated(function (Set $set, GeoSearchResult $state): void {
                                    $set('coordinates', $state->coordinate);
                                    $set('latitude', $state->coordinate->lat);
                                    $set('longitude', $state->coordinate->lng);
                                    $set('company_office', $state->displayName);
                                }),
                            MapPicker::make('coordinates')
                                ->label('Map')
                                ->height(300)
                                ->zoom(13)
                                ->autoCenter()
                                ->tileLayersUrl(TileLayer::OpenStreetMap)
                                ->static(false)
                                ->followMarker()
                                ->dehydrated(false),
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('latitude')
                                        ->required()
                                        ->numeric()
                                        ->minValue(-90)
                                        ->maxValue(90)
                                        ->label('Latitude')
                                        ->readOnly(),
                                    TextInput::make('longitude')
                                        ->required()
                                        ->numeric()
                                        ->minValue(-180)
                                        ->maxValue(180)
                                        ->label('Longitude')
                                        ->readOnly(),
                                ]),
                            Textarea::make('company_office')
                                ->nullable()
                                ->string()
                                ->minLength(3)
                                ->maxLength(255)
                                ->label('Company Office')
                                ->autosize(),
                        ])
                        ->collapsed(),
                    Section::make('Visual Assets')
                        ->schema([
                            Grid::make()
                                ->schema([
                                    FileUpload::make('site_logo')
                                        ->nullable()
                                        ->image()
                                        ->maxSize(1024)
                                        ->acceptedFileTypes([
                                            'image/png',
                                            'image/jpeg',
                                        ])
                                        ->optimize('webp', 75)
                                        ->getUploadedFileNameForStorageUsing(
                                            fn (TemporaryUploadedFile $file): string => 'site-logo.'.$file->extension(),
                                        )
                                        ->label('Site Logo')
                                        ->imageEditor()
                                        ->disk('public')
                                        ->visibility('public')
                                        ->downloadable()
                                        ->helperText('Recommended size: 200x60px.'),
                                    FileUpload::make('favicon')
                                        ->nullable()
                                        ->image()
                                        ->maxSize(1024)
                                        ->acceptedFileTypes([
                                            'image/x-icon',
                                            'image/vnd.microsoft.icon',
                                        ])
                                        ->getUploadedFileNameForStorageUsing(
                                            fn (): string => 'favicon.ico',
                                        )
                                        ->label('Favicon')
                                        ->imageEditor()
                                        ->disk('public')
                                        ->visibility('public')
                                        ->downloadable()
                                        ->helperText('Accepted File Types: ico only.'),
                                ]),
                        ]),
                    Section::make('Localization')
                        ->schema([
                            Select::make('site_language')
                                ->required()
                                ->enum(SiteLanguage::class)
                                ->options(SiteLanguage::class)
                                ->native(false)
                                ->label('Site Language')
                                ->columnSpanFull(),
                            Grid::make()
                                ->schema([
                                    Select::make('timezone')
                                        ->required()
                                        ->options(fn (): array => Arr::map(
                                            LocaleHelper::getTimezones(),
                                            fn (array $item): string => "{$item['identifier']} ({$item['offset_label']})",
                                        ))
                                        ->optionsLimit(fn (): int => count(LocaleHelper::getTimezones()))
                                        ->native(false)
                                        ->searchable()
                                        ->preload()
                                        ->label('Timezone'),
                                    Select::make('date_format')
                                        ->required()
                                        ->options(fn (): array => Arr::map(
                                            LocaleHelper::getDateFormats(),
                                            fn (array $item): string => $item['example'],
                                        ))
                                        ->native(false)
                                        ->preload()
                                        ->label('Date Format'),
                                ]),
                        ]),
                ]),
            ]);
    }
}
