<?php

namespace App\Filament\Admin\Resources\Registrations\Actions;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Enums\Width;

class ReviewRegistrationAction
{
    public static function make(): Action
    {
        return Action::make('review')
            ->label('Review Registration')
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
                    ->label('Decision')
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
                    ->validationAttribute('decision')
                    ->inline()
                    ->grouped()
                    ->fullWidth()
                    ->live()
                    ->afterStateUpdated(function (?RegistrationStatus $state, Set $set): void {
                        if ($state === RegistrationStatus::Approved) {
                            $set('note', null);
                        }
                    }),
                Textarea::make('note')
                    ->label('Reason')
                    ->requiredIf('status', [
                        RegistrationStatus::Revision->value,
                        RegistrationStatus::Rejected->value,
                    ])
                    ->string()
                    ->minLength(3)
                    ->maxLength(1024)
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
            ->disabled(fn (Registration $record): bool => $record->status === RegistrationStatus::Draft)
            ->successNotificationTitle('Registration reviewed');
    }
}
