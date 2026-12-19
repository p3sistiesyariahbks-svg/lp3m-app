<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Supervisions\Actions;

use App\Enums\ProgramStatus;
use App\Filament\Workspace\Resources\Supervisions\SupervisionResource;
use App\Models\Program;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Enums\Width;

final class ReviewProgramAction
{
    public static function make(): Action
    {
        return Action::make('review')
            ->label('Review Program')
            ->disabled(fn (Program $record): bool => $record->status === ProgramStatus::Draft)
            ->modalHeading('Review Program')
            ->modalDescription(fn (Program $record): string => "{$record->user->name} · {$record->theme}")
            ->modalWidth(Width::Medium)
            ->modalSubmitActionLabel('Submit')
            ->modalCancelActionLabel('Cancel')
            ->fillForm(fn (Program $record): array => [
                'status' => $record->status,
                'note' => $record->note,
            ])
            ->schema([
                ToggleButtons::make('status')
                    ->enum(ProgramStatus::class)
                    ->options(fn (): array => [
                        ProgramStatus::Approved->value => 'Approve',
                        ProgramStatus::Revision->value => 'Revision',
                        ProgramStatus::Rejected->value => 'Reject',
                    ])
                    ->colors([
                        ProgramStatus::Approved->value => 'success',
                        ProgramStatus::Revision->value => 'warning',
                        ProgramStatus::Rejected->value => 'danger',
                    ])
                    ->inline()
                    ->grouped()
                    ->fullWidth()
                    ->validationAttribute('decision')
                    ->label('Decision')
                    ->live()
                    ->afterStateUpdated(function (?ProgramStatus $state, Set $set): void {
                        if ($state === ProgramStatus::Approved) {
                            $set('note', null);
                        }
                    }),
                Textarea::make('note')
                    ->requiredIf('status', [
                        ProgramStatus::Revision,
                        ProgramStatus::Rejected,
                    ])
                    ->string()
                    ->minLength(3)
                    ->maxLength(1024)
                    ->label('Reason')
                    ->autosize(),
            ])
            ->action(function (Program $record, array $data, Action $action): void {
                $record->update([
                    'status' => $data['status'],
                    'note' => $data['note'],
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                ]);

                if ($record->status === ProgramStatus::Approved && $record->has_grades) {
                    $action->successRedirectUrl(
                        SupervisionResource::getUrl('grades', ['record' => $record])
                    );
                }

                $action->success();
            })
            ->successNotification(
                Notification::make()
                    ->title('Program reviewed')
                    ->success()
                    ->body('The program has been reviewed successfully.'),
            );
    }
}
