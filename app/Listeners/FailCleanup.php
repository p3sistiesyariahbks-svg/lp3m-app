<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\RoleType;
use App\Models\User;
use App\Notifications\CleanupFailed;
use Illuminate\Support\Facades\Notification;
use Spatie\Backup\Events\CleanupHasFailed;

final class FailCleanup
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
    public function handle(CleanupHasFailed $event): void
    {
        $users = User::query()
            ->role([
                RoleType::SuperAdmin,
                RoleType::Admin,
            ])
            ->get();

        Notification::send($users, new CleanupFailed);
    }
}
