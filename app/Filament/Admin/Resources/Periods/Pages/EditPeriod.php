<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Periods\Pages;

use App\Enums\StatusType;
use App\Filament\Admin\Resources\Periods\PeriodResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

final class EditPeriod extends EditRecord
{
    protected static string $resource = PeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Delete')
                ->successNotification(
                    Notification::make()
                        ->title('Period deleted')
                        ->success()
                        ->body('The period has been deleted successfully.'),
                ),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['published_date'] = $this->record->published_at?->toDateString();
        $data['published_time'] = $this->record->published_at?->format('H:i');

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($data['status'] === StatusType::Scheduled) {
            $data['published_at'] = "{$this->data['published_date']} {$this->data['published_time']}";
        }

        return $data;
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Period updated')
            ->success()
            ->body('The period has been saved successfully.');
    }
}
