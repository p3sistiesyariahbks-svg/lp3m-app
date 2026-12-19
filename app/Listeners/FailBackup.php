<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\BackupStatus;
use App\Enums\RoleType;
use App\Models\Backup;
use App\Models\User;
use App\Notifications\BackupFailed;
use Illuminate\Support\Facades\Notification;
use Spatie\Backup\Events\BackupHasFailed;

final class FailBackup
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
    public function handle(BackupHasFailed $event): void
    {
        Backup::query()
            ->where('status', BackupStatus::Running)
            ->update(['status' => BackupStatus::Failed]);

        $users = User::query()
            ->role([
                RoleType::SuperAdmin,
                RoleType::Admin,
            ])
            ->get();

        Notification::send($users, new BackupFailed);
    }
}
