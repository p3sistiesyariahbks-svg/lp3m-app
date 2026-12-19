<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\RoleType;
use App\Enums\StatusType;
use App\Models\Announcement;
use App\Models\User;
use App\Notifications\AnnouncementPublished;
use Illuminate\Support\Facades\Notification;

final class AnnouncementObserver
{
    /**
     * Handle the Announcement "created" event.
     */
    public function created(Announcement $announcement): void
    {
        if ($announcement->status === StatusType::Published) {
            $users = User::query()
                ->role([
                    RoleType::User,
                ])
                ->get();

            Notification::send($users, new AnnouncementPublished($announcement));
        }
    }

    /**
     * Handle the Announcement "updated" event.
     */
    public function updated(Announcement $announcement): void
    {
        if ($announcement->wasChanged('status') && $announcement->status === StatusType::Published) {
            $users = User::query()
                ->role([
                    RoleType::User,
                ])
                ->get();

            Notification::send($users, new AnnouncementPublished($announcement));
        }
    }
}
