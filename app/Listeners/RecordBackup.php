<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\BackupStatus;
use App\Enums\RoleType;
use App\Models\Backup;
use App\Models\User;
use App\Notifications\BackupCompleted;
use Illuminate\Support\Facades\Notification;
use Spatie\Backup\BackupDestination\BackupDestination;
use Spatie\Backup\Events\BackupWasSuccessful;

final class RecordBackup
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
    public function handle(BackupWasSuccessful $event): void
    {
        Backup::query()
            ->updateOrCreate(
                ['status' => BackupStatus::Running],
                [
                    'disk' => $event->diskName,
                    'path' => BackupDestination::create($event->diskName, $event->backupName)
                        ->newestBackup()
                        ->path(),
                    'size' => BackupDestination::create($event->diskName, $event->backupName)
                        ->newestBackup()
                        ->sizeInBytes(),
                    'status' => BackupStatus::Completed,
                ],
            );

        $users = User::query()
            ->role([
                RoleType::SuperAdmin,
                RoleType::Admin,
            ])
            ->get();

        Notification::send($users, new BackupCompleted);
    }
}
