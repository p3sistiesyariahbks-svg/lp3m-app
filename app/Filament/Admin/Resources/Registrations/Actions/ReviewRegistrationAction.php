<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Registrations\Actions;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Enums\Width;

final class ReviewRegistrationAction
{
    public static function make(): Action
    {
        return Action::make('review')
            ->label('Review Registration')
            ->disabled(fn (Registration $record): bool => $record->status === RegistrationStatus::Draft)
            ->modalHeading('Review Registration')
            ->modalDescription(fn (Registration $record): string => "{$record->user->name} · {$record->period->name}")
            ->modalWidth(Width::Medium)
            ->modalSubmitActionLabel('Submit')
            ->modalCancelActionLabel('Cancel')
            ->fillForm(fn (Registration $record): array => [
                'status' => $record->status,
                'note' => $record->note,
            ])
            ->schema([
                ToggleButtons::make('status')
                    ->enum(RegistrationStatus::class)
                    ->options(fn (): array => [
                        RegistrationStatus::Approved->value => 'Approve',
                        RegistrationStatus::Revision->value => 'Revision',
                        RegistrationStatus::Rejected->value => 'Reject',
                    ])
                    ->colors([
                        RegistrationStatus::Approved->value => 'success',
                        RegistrationStatus::Revision->value => 'warning',
                        RegistrationStatus::Rejected->value => 'danger',
                    ])
                    ->inline()
                    ->grouped()
                    ->fullWidth()
                    ->validationAttribute('decision')
                    ->label('Decision')
                    ->live()
                    ->afterStateUpdated(function (?RegistrationStatus $state, Set $set): void {
                        if ($state === RegistrationStatus::Approved) {
                            $set('note', null);
                        }
                    }),
                Textarea::make('note')
                    ->requiredIf('status', [
                        RegistrationStatus::Revision,
                        RegistrationStatus::Rejected,
                    ])
                    ->string()
                    ->minLength(3)
                    ->maxLength(1024)
                    ->label('Reason')
                    ->autosize(),
            ])
            ->action(function (Registration $record, array $data, Action $action): void {
                $record->update([
                    'status' => $data['status'],
                    'note' => $data['note'],
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                ]);

                $action->success();
            })
            ->successNotification(
                Notification::make()
                    ->title('Registration reviewed')
                    ->success()
                    ->body('The registration has been reviewed successfully.'),
            );
    }
}
