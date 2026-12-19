<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Enums\BackupFrequency;
use App\Enums\BackupRetentionPeriod;
use App\Enums\BackupTimeOfDay;
use App\Enums\BackupType;
use App\Enums\RoleType;
use App\Filament\Admin\Clusters\Settings\SettingsCluster;
use App\Settings\BackupSettings;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

final class ManageBackup extends SettingsPage
{
    protected static ?string $cluster = SettingsCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedServer;

    protected static ?string $navigationLabel = 'Backup';

    protected static string $settings = BackupSettings::class;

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
                    Callout::make()
                        ->description('Scheduled backups require a cron job on your server. Add this entry to your crontab: * * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1')
                        ->info(),
                    Section::make('Scheduled Backups')
                        ->description('Automatically back up your site on a schedule.')
                        ->schema([
                            Grid::make()
                                ->schema([
                                    Select::make('frequency')
                                        ->required()
                                        ->string()
                                        ->enum(BackupFrequency::class)
                                        ->options(BackupFrequency::class)
                                        ->native(false)
                                        ->validationAttribute('frequency')
                                        ->label('Frequency')
                                        ->selectablePlaceholder(false)
                                        ->helperText('Weekly backups run on Sunday, monthly on the 1st'),
                                    Select::make('time_of_day')
                                        ->required()
                                        ->string()
                                        ->enum(BackupTimeOfDay::class)
                                        ->options(BackupTimeOfDay::class)
                                        ->native(false)
                                        ->validationAttribute('time of day')
                                        ->label('Time of Day')
                                        ->selectablePlaceholder(false)
                                        ->helperText('Uses the server time'),
                                    Select::make('backup_type')
                                        ->required()
                                        ->string()
                                        ->enum(BackupType::class)
                                        ->options(BackupType::class)
                                        ->native(false)
                                        ->validationAttribute('backup type')
                                        ->label('Backup Type')
                                        ->selectablePlaceholder(false)
                                        ->helperText('What to include in each backup'),
                                    TextInput::make('filename_prefix')
                                        ->nullable()
                                        ->string()
                                        ->alphaDash()
                                        ->minLength(3)
                                        ->maxLength(100)
                                        ->label('Filename Prefix')
                                        ->placeholder('my-backup-')
                                        ->helperText('Added before each backup file name'),
                                ]),
                        ]),
                    Section::make('Cleanup')
                        ->description('Remove old backups automatically.')
                        ->schema([
                            Grid::make()
                                ->schema([
                                    Select::make('retention_period')
                                        ->required()
                                        ->enum(BackupRetentionPeriod::class)
                                        ->options(BackupRetentionPeriod::class)
                                        ->native(false)
                                        ->validationAttribute('retention period')
                                        ->label('Retention Period')
                                        ->selectablePlaceholder(false)
                                        ->helperText('How long to keep old backups'),
                                    TextInput::make('maximum_storage')
                                        ->required()
                                        ->numeric()
                                        ->minValue(1)
                                        ->maxValue(100000)
                                        ->validationAttribute('maximum storage')
                                        ->label('Maximum Storage (MB)')
                                        ->helperText('Oldest backups are deleted above this size'),
                                ]),
                        ]),
                    Section::make('Security')
                        ->description('Protect backup archives with a password.')
                        ->schema([
                            TextInput::make('archive_password')
                                ->nullable()
                                ->string()
                                ->minLength(3)
                                ->maxLength(100)
                                ->password()
                                ->revealable()
                                ->validationAttribute('archive password')
                                ->label('Archive Password')
                                ->helperText('Leave empty to create unprotected archives, backups cannot be opened without this password'),
                        ]),
                    Section::make('Notifications')
                        ->description('Send an email about backup and cleanup results.')
                        ->schema([
                            TextInput::make('notification_email')
                                ->required()
                                ->email()
                                ->maxLength(100)
                                ->label('Recipient Email'),
                        ]),
                ]),
            ]);
    }
}
