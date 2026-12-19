<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\RoleType;
use App\Enums\StatusType;
use App\Models\Page;
use App\Models\User;
use App\Notifications\PagePublished;
use Illuminate\Support\Facades\Notification;

final class PageObserver
{
    /**
     * Handle the Page "created" event.
     */
    public function created(Page $page): void
    {
        if ($page->status === StatusType::Published) {
            $users = User::query()
                ->role([
                    RoleType::SuperAdmin,
                    RoleType::Admin,
                ])
                ->get();

            Notification::send($users, new PagePublished($page));
        }
    }

    /**
     * Handle the Page "updated" event.
     */
    public function updated(Page $page): void
    {
        if ($page->wasChanged('status') && $page->status === StatusType::Published) {
            $users = User::query()
                ->role([
                    RoleType::SuperAdmin,
                    RoleType::Admin,
                ])
                ->get();

            Notification::send($users, new PagePublished($page));
        }
    }
}
