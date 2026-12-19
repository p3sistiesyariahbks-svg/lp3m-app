<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Enums\RoleType;
use App\Filament\Admin\Clusters\Settings\SettingsCluster;
use App\Settings\AnalyticsSettings;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

final class ManageAnalytics extends SettingsPage
{
    protected static ?string $cluster = SettingsCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Analytics';

    protected static string $settings = AnalyticsSettings::class;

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
                    Section::make('Tracking')
                        ->description('Sends portal visits to Google Analytics.')
                        ->schema([
                            TextInput::make('measurement_id')
                                ->nullable()
                                ->string()
                                ->maxLength(20)
                                ->label('Measurement ID')
                                ->placeholder('G-XXXXXXXXXX')
                                ->helperText(new HtmlString(Blade::render(<<<'BLADE'
                                    Get it from:
                                    <x-filament::link href="https://analytics.google.com" target="_blank">
                                        Google Analytics
                                    </x-filament::link> > Admin > Data streams > Your Stream
                                    BLADE))),
                        ]),
                    Section::make('Reporting')
                        ->description('Reads Google Analytics data for the admin dashboard.')
                        ->schema([
                            Grid::make()
                                ->schema([
                                    TextInput::make('property_id')
                                        ->nullable()
                                        ->string()
                                        ->maxLength(20)
                                        ->label('Property ID')
                                        ->placeholder('123456789')
                                        ->helperText(new HtmlString(Blade::render(<<<'BLADE'
                                            Get it from:
                                            <x-filament::link href="https://analytics.google.com" target="_blank">
                                                Google Analytics
                                            </x-filament::link> > Admin > Property ID
                                            BLADE)))
                                        ->columnSpanFull(),
                                    Textarea::make('service_account_credentials')
                                        ->nullable()
                                        ->json()
                                        ->label('Service Account Credentials')
                                        ->placeholder(<<<'JSON'
                                            {
                                              "type": "service_account",
                                              "project_id": "...",
                                              ...
                                            }
                                            JSON)
                                        ->rows(5)
                                        ->autosize()
                                        ->helperText('Paste the JSON key file of the Google Cloud service account')
                                        ->columnSpanFull(),
                                    TextInput::make('cache_duration')
                                        ->required()
                                        ->numeric()
                                        ->minValue(1)
                                        ->validationAttribute('cache duration')
                                        ->label('Cache Duration (minutes)')
                                        ->helperText('How long Google Analytics reports are kept before fetching them again'),
                                ]),
                        ]),
                ]),
            ]);
    }
}
