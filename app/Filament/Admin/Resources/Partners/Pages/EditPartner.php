<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Partners\Pages;

use App\Enums\StatusType;
use App\Filament\Admin\Resources\Partners\PartnerResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

final class EditPartner extends EditRecord
{
    protected static string $resource = PartnerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Delete')
                ->successNotification(
                    Notification::make()
                        ->title('Partner deleted')
                        ->success()
                        ->body('The partner has been deleted successfully.'),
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
            ->title('Partner updated')
            ->success()
            ->body('The partner has been saved successfully.');
    }
}
