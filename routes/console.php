<?php

declare(strict_types=1);

use App\Enums\BackupFrequency;
use App\Enums\BackupType;
use App\Enums\StatusType;
use App\Models\Announcement;
use App\Models\Document;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Period;
use App\Settings\BackupSettings;
use App\Settings\NotificationSettings;
use Carbon\CarbonInterface;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;

Schedule::command('auth:clear-resets')->everyFifteenMinutes();
Schedule::command('ban:delete-expired')->everyFifteenMinutes();
Schedule::command('seo:sitemap')->daily();
Schedule::command('queue:work', ['--stop-when-empty', '--tries=1', '--timeout=3540'])
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();

Schedule::call(function (): void {
    foreach ([
        Announcement::class,
        Document::class,
        Gallery::class,
        News::class,
        Page::class,
        Partner::class,
        Period::class,
    ] as $model) {
        $model::query()
            ->where('status', StatusType::Scheduled)
            ->where('published_at', '<=', now())
            ->lazyById()
            ->each->update(['status' => StatusType::Published]);
    }
})
    ->name('publish-scheduled-records')
    ->everyMinute();

if (Schema::hasTable('settings')) {
    Schedule::call(function (): void {
        DatabaseNotification::query()
            ->where('created_at', '<=', now()->subDays(app(NotificationSettings::class)->retention_days))
            ->delete();
    })
        ->name('delete-old-notifications')
        ->daily()
        ->when(fn (): bool => app(NotificationSettings::class)->retention_days > 0);

    Schedule::command('backup:clean')
        ->daysOfMonth(app(BackupSettings::class)->frequency === BackupFrequency::Monthly ? 1 : '*')
        ->dailyAt(app(BackupSettings::class)->time_of_day->value)
        ->days(app(BackupSettings::class)->frequency === BackupFrequency::Weekly ? CarbonInterface::SUNDAY : '*');
    Schedule::command('backup:run', match (app(BackupSettings::class)->backup_type) {
        BackupType::DatabaseOnly => ['--only-db'],
        BackupType::FilesOnly => ['--only-files'],
        BackupType::Full => [],
    })
        ->daysOfMonth(app(BackupSettings::class)->frequency === BackupFrequency::Monthly ? 1 : '*')
        ->dailyAt(app(BackupSettings::class)->time_of_day->value)
        ->days(app(BackupSettings::class)->frequency === BackupFrequency::Weekly ? CarbonInterface::SUNDAY : '*');
}
