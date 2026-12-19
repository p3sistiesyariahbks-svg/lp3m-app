<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Backups\Pages;

use App\Enums\BackupStatus;
use App\Enums\BackupType;
use App\Filament\Admin\Resources\Backups\BackupResource;
use App\Filament\Admin\Resources\Backups\Widgets\BackupStatsOverview;
use App\Models\Backup;
use App\Settings\BackupSettings;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;
use Illuminate\Support\Facades\Artisan;

final class ListBackups extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = BackupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create')
                ->label('Create Backup')
                ->disabled(fn (): bool => Backup::query()
                    ->where('status', BackupStatus::Running)
                    ->exists()
                )
                ->modalHeading('Create Backup')
                ->modalDescription('The backup runs in the background.')
                ->modalWidth(Width::Medium)
                ->modalSubmitActionLabel('Create')
                ->modalCancelActionLabel('Cancel')
                ->schema([
                    Select::make('backup_type')
                        ->required()
                        ->string()
                        ->enum(BackupType::class)
                        ->options(BackupType::class)
                        ->default(app(BackupSettings::class)->backup_type)
                        ->native(false)
                        ->validationAttribute('backup type')
                        ->label('Backup Type')
                        ->selectablePlaceholder(false)
                        ->helperText('Defaults to the scheduled backup type'),
                ])
                ->action(function (array $data, Action $action): void {
                    Artisan::queue('backup:run', match ($data['backup_type']) {
                        BackupType::DatabaseOnly => ['--only-db' => true],
                        BackupType::FilesOnly => ['--only-files' => true],
                        BackupType::Full => [],
                    });

                    $action->success();
                })
                ->successNotification(
                    Notification::make()
                        ->title('Backup started')
                        ->success()
                        ->body('The backup is running in the background.'),
                ),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            BackupStatsOverview::class,
        ];
    }
}
