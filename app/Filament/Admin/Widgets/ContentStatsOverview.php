<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Enums\StatusType;
use App\Models\Announcement;
use App\Models\Document;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Page;
use App\Models\Partner;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Flowframe\Trend\Trend;

final class ContentStatsOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Content';

    protected ?string $description = 'Published content on the portal.';

    protected function getStats(): array
    {
        return [
            Stat::make(
                'News',
                News::query()
                    ->where('status', StatusType::Published)
                    ->count()
            )
                ->icon(Heroicon::OutlinedNewspaper)
                ->description('Published')
                ->chart(
                    Trend::query(
                        News::query()
                            ->where('status', StatusType::Published)
                    )
                        ->dateColumn('published_at')
                        ->between(
                            start: now()->startOfYear(),
                            end: now()->endOfYear(),
                        )
                        ->perMonth()
                        ->count()
                        ->pluck('aggregate')
                ),
            Stat::make(
                'Pages',
                Page::query()
                    ->where('status', StatusType::Published)
                    ->count()
            )
                ->icon(Heroicon::OutlinedDocument)
                ->description('Published')
                ->chart(
                    Trend::query(
                        Page::query()
                            ->where('status', StatusType::Published)
                    )
                        ->dateColumn('published_at')
                        ->between(
                            start: now()->startOfYear(),
                            end: now()->endOfYear(),
                        )
                        ->perMonth()
                        ->count()
                        ->pluck('aggregate')
                ),
            Stat::make(
                'Announcements',
                Announcement::query()
                    ->where('status', StatusType::Published)
                    ->count()
            )
                ->icon(Heroicon::OutlinedInformationCircle)
                ->description('Published')
                ->chart(
                    Trend::query(
                        Announcement::query()
                            ->where('status', StatusType::Published)
                    )
                        ->dateColumn('published_at')
                        ->between(
                            start: now()->startOfYear(),
                            end: now()->endOfYear(),
                        )
                        ->perMonth()
                        ->count()
                        ->pluck('aggregate')
                ),
            Stat::make(
                'Documents',
                Document::query()
                    ->where('status', StatusType::Published)
                    ->count()
            )
                ->icon(Heroicon::OutlinedRectangleStack)
                ->description('Published')
                ->chart(
                    Trend::query(
                        Document::query()
                            ->where('status', StatusType::Published)
                    )
                        ->dateColumn('published_at')
                        ->between(
                            start: now()->startOfYear(),
                            end: now()->endOfYear(),
                        )
                        ->perMonth()
                        ->count()
                        ->pluck('aggregate')
                ),
            Stat::make(
                'Gallery',
                Gallery::query()
                    ->where('status', StatusType::Published)
                    ->count()
            )
                ->icon(Heroicon::OutlinedFilm)
                ->description('Published')
                ->chart(
                    Trend::query(
                        Gallery::query()
                            ->where('status', StatusType::Published)
                    )
                        ->dateColumn('published_at')
                        ->between(
                            start: now()->startOfYear(),
                            end: now()->endOfYear(),
                        )
                        ->perMonth()
                        ->count()
                        ->pluck('aggregate')
                ),
            Stat::make(
                'Partners',
                Partner::query()
                    ->where('status', StatusType::Published)
                    ->count()
            )
                ->icon(Heroicon::OutlinedLink)
                ->description('Published')
                ->chart(
                    Trend::query(
                        Partner::query()
                            ->where('status', StatusType::Published)
                    )
                        ->dateColumn('published_at')
                        ->between(
                            start: now()->startOfYear(),
                            end: now()->endOfYear(),
                        )
                        ->perMonth()
                        ->count()
                        ->pluck('aggregate')
                ),
        ];
    }
}
