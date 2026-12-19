<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Placements\Actions;

use App\Filament\Workspace\Resources\Registrations\RegistrationResource;
use App\Models\Placement;
use App\Models\Registration;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

final class RegisterPlacementAction
{
    public static function make(): Action
    {
        return Action::make('register')
            ->label('Register')
            ->icon(Heroicon::PencilSquare)
            ->requiresConfirmation()
            ->modalHeading('Confirm Registration')
            ->modalDescription(fn (Placement $record): string => "Are you sure you want to register for {$record->location->name}?")
            ->modalSubmitActionLabel('Confirm')
            ->modalCancelActionLabel('Cancel')
            ->disabled(fn (Placement $record): bool => $record->is_unavailable)
            ->databaseTransaction()
            ->action(function (Placement $record, Action $action): void {
                $placement = Placement::query()
                    ->lockForUpdate()
                    ->find($record->getKey());

                if ($placement->filled >= $placement->quota) {
                    $action->failure();

                    return;
                }

                $registration = Registration::query()
                    ->createOrFirst([
                        'user_id' => auth()->id(),
                        'period_id' => $placement->period_id,
                    ], [
                        'placement_id' => $placement->getKey(),
                    ]);

                if ($registration->wasRecentlyCreated) {
                    $placement->increment('filled');
                }

                $action->success();
            })
            ->successNotification(
                Notification::make()
                    ->title('Registration created')
                    ->success()
                    ->body('The registration has been created successfully.'),
            )
            ->failureNotification(
                Notification::make()
                    ->title('This placement is already full')
                    ->danger()
                    ->body('Please choose another placement.'),
            )
            ->successRedirectUrl(fn (): string => RegistrationResource::getUrl('index'));
    }
}
