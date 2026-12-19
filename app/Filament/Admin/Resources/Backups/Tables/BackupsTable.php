<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Backups\Tables;

use App\Enums\BackupStatus;
use App\Models\Backup;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class BackupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('path')
                    ->label('File Path')
                    ->words(10)
                    ->placeholder('No archive')
                    ->searchable()
                    ->sortable()
                    ->grow(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('size')
                    ->label('Size')
                    ->formatStateUsing(fn (int $state): string => Number::fileSize($state))
                    ->default(0)
                    ->sortable()
                    ->alignEnd(),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->since()
                    ->isoDateTimeTooltip()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('download')
                        ->icon(Heroicon::ArrowDownTray)
                        ->color('gray')
                        ->hiddenLabel()
                        ->action(fn (Backup $record): StreamedResponse => Storage::disk($record->disk)->download($record->path))
                        ->disabled(fn (Backup $record): bool => $record->status !== BackupStatus::Completed),
                    DeleteAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->successNotification(
                            Notification::make()
                                ->title('Backup deleted')
                                ->success()
                                ->body('The backup has been deleted successfully.'),
                        )
                        ->disabled(fn (Backup $record): bool => $record->status === BackupStatus::Running)
                        ->authorizationTooltip()
                        ->authorizationMessage('Running backups cannot be deleted'),
                ])
                    ->buttonGroup(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Delete Selected')
                        ->successNotification(
                            Notification::make()
                                ->title('Backups deleted')
                                ->success()
                                ->body('The selected backups have been deleted successfully.'),
                        ),
                ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedArchiveBox)
            ->emptyStateHeading('No backups yet')
            ->emptyStateDescription('Once you create your first backup, it will appear here.')
            ->poll('5s')
            ->recordUrl(null)
            ->recordAction(null)
            ->reorderableColumns(false)
            ->defaultSort('created_at', direction: 'desc')
            ->identifier('backups')
            ->queryStringIdentifier('backups');
    }
}
