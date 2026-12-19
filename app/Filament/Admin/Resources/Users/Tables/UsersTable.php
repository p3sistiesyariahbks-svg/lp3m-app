<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Users\Tables;

use App\Enums\RoleType;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

final class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('avatar')
                    ->label('Avatar')
                    ->alt(fn (User $record): string => $record->name)
                    ->imageHeight(40)
                    ->circular()
                    ->collection('avatars')
                    ->defaultImageUrl(fn (User $record): string => filament()->getUserAvatarUrl($record)),
                TextColumn::make('name')
                    ->label('Name')
                    ->words(10)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email Address')
                    ->words(10)
                    ->copyable()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('phone_number')
                    ->label('Phone Number')
                    ->placeholder('Not Provided')
                    ->words(10)
                    ->copyable()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('roles.name')
                    ->label('Roles')
                    ->formatStateUsing(fn (string $state): string => RoleType::from($state)->getLabel())
                    ->badge()
                    ->separator(',')
                    ->limitList(2)
                    ->sortable(),
                IconColumn::make('email_verified_at')
                    ->label('Is Verified')
                    ->state(fn (User $record): bool => filled($record->email_verified_at))
                    ->boolean()
                    ->sortable()
                    ->alignCenter(),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->since()
                    ->isoDateTimeTooltip()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->since()
                    ->isoDateTimeTooltip()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('email_verified_at')
                    ->label('Is Verified')
                    ->nullable()
                    ->native(false),
                TernaryFilter::make('banned_at')
                    ->label('Is Banned')
                    ->nullable()
                    ->native(false),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('impersonate')
                        ->icon(Heroicon::FingerPrint)
                        ->color('gray')
                        ->hiddenLabel()
                        ->url(fn (User $record): string => route('impersonate', $record->id))
                        ->disabled(fn (User $record): bool => ! auth()->user()->canImpersonate() || ! $record->canBeImpersonated()),
                    Action::make('ban')
                        ->icon(Heroicon::NoSymbol)
                        ->color('gray')
                        ->hiddenLabel()
                        ->requiresConfirmation()
                        ->modalIcon(Heroicon::OutlinedNoSymbol)
                        ->modalHeading(fn (Action $action): string => "Ban {$action->getRecordTitle()}")
                        ->action(fn (User $record) => $record->ban())
                        ->successNotification(
                            Notification::make()
                                ->title('User banned')
                                ->success()
                                ->body('The user has been banned successfully.'),
                        )
                        ->visible(fn (User $record): bool => $record->isNotBanned())
                        ->disabled(fn (User $record): bool => $record->hasRole(RoleType::SuperAdmin)),
                    Action::make('unban')
                        ->icon(Heroicon::CheckCircle)
                        ->color('gray')
                        ->hiddenLabel()
                        ->requiresConfirmation()
                        ->modalIcon(Heroicon::OutlinedCheckCircle)
                        ->modalHeading(fn (Action $action): string => "Unban {$action->getRecordTitle()}")
                        ->action(fn (User $record) => $record->unban())
                        ->successNotification(
                            Notification::make()
                                ->title('User unbanned')
                                ->success()
                                ->body('The user has been unbanned successfully.'),
                        )
                        ->visible(fn (User $record): bool => $record->isBanned())
                        ->disabled(fn (User $record): bool => $record->hasRole(RoleType::SuperAdmin)),
                    EditAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->disabled(fn (User $record): bool => $record->hasRole(RoleType::SuperAdmin))
                        ->authorizationTooltip()
                        ->authorizationMessage('The super admin cannot be edited'),
                    DeleteAction::make()
                        ->color('gray')
                        ->hiddenLabel()
                        ->successNotification(
                            Notification::make()
                                ->title('User deleted')
                                ->success()
                                ->body('The user has been deleted successfully.'),
                        )
                        ->disabled(fn (User $record): bool => $record->hasRole(RoleType::SuperAdmin))
                        ->authorizationTooltip()
                        ->authorizationMessage('The super admin cannot be deleted'),
                ])
                    ->buttonGroup(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('ban')
                        ->icon(Heroicon::NoSymbol)
                        ->color('primary')
                        ->label('Ban selected')
                        ->requiresConfirmation()
                        ->modalIcon(Heroicon::OutlinedNoSymbol)
                        ->modalHeading(fn (BulkAction $action): string => "Ban selected {$action->getTitleCasePluralModelLabel()}")
                        ->action(fn (Collection $records) => $records->each->ban())
                        ->successNotification(
                            Notification::make()
                                ->title('Users banned')
                                ->success()
                                ->body('The selected users have been banned successfully.'),
                        ),
                    BulkAction::make('unban')
                        ->icon(Heroicon::CheckCircle)
                        ->color('primary')
                        ->label('Unban selected')
                        ->requiresConfirmation()
                        ->modalIcon(Heroicon::OutlinedCheckCircle)
                        ->modalHeading(fn (BulkAction $action): string => "Unban selected {$action->getTitleCasePluralModelLabel()}")
                        ->action(fn (Collection $records) => $records->each->unban())
                        ->successNotification(
                            Notification::make()
                                ->title('Users unbanned')
                                ->success()
                                ->body('The selected users have been unbanned successfully.'),
                        ),
                    DeleteBulkAction::make()
                        ->label('Delete Selected')
                        ->successNotification(
                            Notification::make()
                                ->title('Users deleted')
                                ->success()
                                ->body('The selected users have been deleted successfully.'),
                        ),
                ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedUserCircle)
            ->emptyStateHeading('No users yet')
            ->emptyStateDescription('Once you add your first user, it will appear here.')
            ->checkIfRecordIsSelectableUsing(
                fn (User $record): bool => ! $record->hasRole(RoleType::SuperAdmin),
            )
            ->defaultSort('created_at', direction: 'desc')
            ->identifier('users')
            ->queryStringIdentifier('users');
    }
}
