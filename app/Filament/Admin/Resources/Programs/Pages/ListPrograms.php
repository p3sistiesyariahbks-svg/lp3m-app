<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Programs\Pages;

use App\Enums\ProgramStatus;
use App\Filament\Admin\Resources\Programs\ProgramResource;
use App\Models\Program;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

final class ListPrograms extends ListRecords
{
    protected static string $resource = ProgramResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All')
                ->badge(
                    fn (): int => Program::query()
                        ->count()
                )
                ->lazyLoadedBadge(),
            'draft' => Tab::make('Draft')
                ->badge(
                    fn (): int => Program::query()
                        ->where('status', ProgramStatus::Draft)
                        ->count()
                )
                ->lazyLoadedBadge()
                ->modifyQueryUsing(
                    fn (Builder $query): Builder => $query->where('status', ProgramStatus::Draft)
                ),
            'submitted' => Tab::make('Submitted')
                ->badge(
                    fn (): int => Program::query()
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
