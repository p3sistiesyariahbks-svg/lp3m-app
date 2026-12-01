<?php

namespace App\Filament\Admin\Resources\Registrations\Pages;

use AmjadIqbal\FilamentRecordPdf\Actions\DownloadPdfAction;
use App\Enums\RegistrationStatus;
use App\Filament\Admin\Resources\Registrations\Actions\ReviewRegistrationAction;
use App\Filament\Admin\Resources\Registrations\RegistrationResource;
use App\Models\Registration;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewRegistration extends ViewRecord
{
    protected static string $resource = RegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DownloadPdfAction::make()
                ->label('Download')
                ->outlined()
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->disabled(fn (Registration $record): bool => $record->status !== RegistrationStatus::Approved)
                ->pdfView('pdf.registration-proof')
                ->pdfData(fn (Registration $record) => [])
                ->pdfFilename(fn (Registration $record) => "Registration {$record->getKey()}")
                ->pdfFormat('a4')
                ->pdfDriver('dompdf')
                ->pdfAbility(['downloadPdf']),
            ReviewRegistrationAction::make()
                ->label('Review Registration')
                ->disabled(fn (Registration $record): bool => $record->status === RegistrationStatus::Draft),
        ];
    }
}
