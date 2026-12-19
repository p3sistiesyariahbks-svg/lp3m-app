<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\BackupStatus;
use App\Models\Backup;
use Illuminate\Support\Facades\Storage;
use Spatie\Backup\Events\CleanupWasSuccessful;

final class PruneBackups
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CleanupWasSuccessful $event): void
    {
        Backup::query()
            ->where('disk', $event->diskName)
            ->where('status', BackupStatus::Completed)
            ->get()
            ->reject(fn (Backup $backup): bool => Storage::disk($backup->disk)->exists($backup->path))
            ->each
            ->delete();
    }
}
