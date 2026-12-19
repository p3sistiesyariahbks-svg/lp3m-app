<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Backups;

use App\Enums\BackupStatus;
use App\Filament\Admin\Resources\Backups\Pages\ListBackups;
use App\Filament\Admin\Resources\Backups\Tables\BackupsTable;
use App\Filament\Admin\Resources\Backups\Widgets\BackupStatsOverview;
use App\Models\Backup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

final class BackupResource extends Resource
{
    protected static ?string $model = Backup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static ?string $recordTitleAttribute = 'path';

    public static function table(Table $table): Table
    {
        return BackupsTable::configure($table);
    }

    public static function canDelete(Model $record): bool
    {
        return $record->status !== BackupStatus::Running;
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getWidgets(): array
    {
        return [
            BackupStatsOverview::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBackups::route('/'),
        ];
    }
}
