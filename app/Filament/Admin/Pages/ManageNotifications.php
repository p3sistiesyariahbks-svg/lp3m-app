<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Enums\RoleType;
use App\Filament\Admin\Clusters\Settings\SettingsCluster;
use App\Settings\NotificationSettings;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;

final class ManageNotifications extends SettingsPage
{
    protected static ?string $cluster = SettingsCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBell;

    protected static ?string $navigationLabel = 'Notifications';

    protected static string $settings = NotificationSettings::class;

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
                    Section::make('Enable Notifications')
                        ->schema([
                            Group::make([
                                Text::make('Registration'),
                                Group::make([
                                    Flex::make([
                                        Group::make([
                                            Text::make('Period Published')
                                                ->weight(FontWeight::Medium)
                                                ->color('neutral'),
                                            Text::make('Notify students when a period is published'),
                                        ])
                                            ->gap(false),
                                        Toggle::make('period_published')
                                            ->required()
                                            ->label('Period Published')
                                            ->hiddenLabel()
                                            ->grow(false),
                                    ]),
                                    Flex::make([
                                        Group::make([
                                            Text::make('Registration Submitted')
                                                ->weight(FontWeight::Medium)
                                                ->color('neutral'),
                                            Text::make('Notify admins when a registration is submitted'),
                                        ])
                                            ->gap(false),
                                        Toggle::make('registration_submitted')
                                            ->required()
                                            ->label('Registration Submitted')
                                            ->hiddenLabel()
                                            ->grow(false),
                                    ]),
                                    Flex::make([
                                        Group::make([
                                            Text::make('Registration Reviewed')
                                                ->weight(FontWeight::Medium)
                                                ->color('neutral'),
                                            Text::make('Notify students when their registration is reviewed'),
                                        ])
                                            ->gap(false),
                                        Toggle::make('registration_reviewed')
                                            ->required()
                                            ->label('Registration Reviewed')
                                            ->hiddenLabel()
                                            ->grow(false),
                                    ]),
                                ])
                                    ->dense(false),
                            ])
                                ->dense(true),
                            Group::make([
                                Text::make('Program'),
                                Group::make([
                                    Flex::make([
                                        Group::make([
                                            Text::make('Program Submitted')
                                                ->weight(FontWeight::Medium)
                                                ->color('neutral'),
                                            Text::make('Notify admins and supervisors when a program is submitted'),
                                        ])
                                            ->gap(false),
                                        Toggle::make('program_submitted')
                                            ->required()
                                            ->label('Program Submitted')
                                            ->hiddenLabel()
                                            ->grow(false),
                                    ]),
                                    Flex::make([
                                        Group::make([
                                            Text::make('Program Reviewed')
                                                ->weight(FontWeight::Medium)
                                                ->color('neutral'),
                                            Text::make('Notify students when their program is reviewed'),
                                        ])
                                            ->gap(false),
                                        Toggle::make('program_reviewed')
                                            ->required()
                                            ->label('Program Reviewed')
                                            ->hiddenLabel()
                                            ->grow(false),
                                    ]),
                                ])
                                    ->dense(false),
                            ])
                                ->dense(true),
                            Group::make([
                                Text::make('Content'),
                                Group::make([
                                    Flex::make([
                                        Group::make([
                                            Text::make('Announcement Published')
                                                ->weight(FontWeight::Medium)
                                                ->color('neutral'),
                                            Text::make('Notify students when an announcement is published'),
                                        ])
                                            ->gap(false),
                                        Toggle::make('announcement_published')
                                            ->required()
                                            ->label('Announcement Published')
                                            ->hiddenLabel()
                                            ->grow(false),
                                    ]),
                                    Flex::make([
                                        Group::make([
                                            Text::make('News Published')
                                                ->weight(FontWeight::Medium)
                                                ->color('neutral'),
                                            Text::make('Notify admins when news is published'),
                                        ])
                                            ->gap(false),
                                        Toggle::make('news_published')
                                            ->required()
                                            ->label('News Published')
                                            ->hiddenLabel()
                                            ->grow(false),
                                    ]),
                                    Flex::make([
                                        Group::make([
                                            Text::make('Document Published')
                                                ->weight(FontWeight::Medium)
                                                ->color('neutral'),
                                            Text::make('Notify admins when a document is published'),
                                        ])
                                            ->gap(false),
                                        Toggle::make('document_published')
                                            ->required()
                                            ->label('Document Published')
                                            ->hiddenLabel()
                                            ->grow(false),
                                    ]),
                                    Flex::make([
                                        Group::make([
                                            Text::make('Gallery Published')
                                                ->weight(FontWeight::Medium)
                                                ->color('neutral'),
                                            Text::make('Notify admins when a gallery is published'),
                                        ])
                                            ->gap(false),
                                        Toggle::make('gallery_published')
                                            ->required()
                                            ->label('Gallery Published')
                                            ->hiddenLabel()
                                            ->grow(false),
                                    ]),
                                    Flex::make([
                                        Group::make([
                                            Text::make('Page Published')
                                                ->weight(FontWeight::Medium)
                                                ->color('neutral'),
                                            Text::make('Notify admins when a page is published'),
                                        ])
                                            ->gap(false),
                                        Toggle::make('page_published')
                                            ->required()
                                            ->label('Page Published')
                                            ->hiddenLabel()
                                            ->grow(false),
                                    ]),
                                    Flex::make([
                                        Group::make([
                                            Text::make('Partner Published')
                                                ->weight(FontWeight::Medium)
                                                ->color('neutral'),
                                            Text::make('Notify admins when a partner is published'),
                                        ])
                                            ->gap(false),
                                        Toggle::make('partner_published')
                                            ->required()
                                            ->label('Partner Published')
                                            ->hiddenLabel()
                                            ->grow(false),
                                    ]),
                                ])
                                    ->dense(false),
                            ])
                                ->dense(true),
                        ]),
                    Section::make('In-App Notifications')
                        ->schema([
                            Grid::make()
                                ->schema([
                                    TextInput::make('retention_days')
                                        ->required()
                                        ->numeric()
                                        ->integer()
                                        ->minValue(0)
                                        ->maxValue(3650)
                                        ->validationAttribute('notification retention')
                                        ->label('Notification Retention (Days)')
                                        ->helperText('Set to 0 to keep notifications indefinitely'),
                                ]),
                        ]),
                ]),
            ]);
    }
}
