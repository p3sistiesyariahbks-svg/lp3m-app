<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Supervisions\Pages;

use App\Enums\ProgramStatus;
use App\Filament\Workspace\Resources\Supervisions\SupervisionResource;
use App\Models\Program;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

final class ListSupervisions extends ListRecords
{
    protected static string $resource = SupervisionResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All')
                ->badge(
                    fn (): int => Program::query()
                        ->whereRelation('registration.placement', 'supervisor_id', auth()->id())
                        ->whereNot('status', ProgramStatus::Draft)
                        ->count()
                )
                ->lazyLoadedBadge(),
            'submitted' => Tab::make('Submitted')
                ->badge(
                    fn (): int => Program::query()
                        ->whereRelation('registration.placement', 'supervisor_id', auth()->id())
                        ->where('status', ProgramStatus::Submitted)
                        ->count()
                )
                ->lazyLoadedBadge()
                ->modifyQueryUsing(
                    fn (Builder $query): Builder => $query->where('status', ProgramStatus::Submitted)
                ),
            'approved' => Tab::make('Approved')
                ->badge(
                    fn (): int => Program::query()
                        ->whereRelation('registration.placement', 'supervisor_id', auth()->id())
                        ->where('status', ProgramStatus::Approved)
                        ->count()
                )
                ->lazyLoadedBadge()
                ->modifyQueryUsing(
                    fn (Builder $query): Builder => $query->where('status', ProgramStatus::Approved)
                ),
            'revision' => Tab::make('Revision')
                ->badge(
                    fn (): int => Program::query()
                        ->whereRelation('registration.placement', 'supervisor_id', auth()->id())
                        ->where('status', ProgramStatus::Revision)
                        ->count()
                )
                ->lazyLoadedBadge()
                ->modifyQueryUsing(
                    fn (Builder $query): Builder => $query->where('status', ProgramStatus::Revision)
                ),
            'rejected' => Tab::make('Rejected')
                ->badge(
                    fn (): int => Program::query()
                        ->whereRelation('registration.placement', 'supervisor_id', auth()->id())
                        ->where('status', ProgramStatus::Rejected)
                        ->count()
                )
                ->lazyLoadedBadge()
                ->modifyQueryUsing(
                    fn (Builder $query): Builder => $query->where('status', ProgramStatus::Rejected)
                ),
        ];
    }
}
