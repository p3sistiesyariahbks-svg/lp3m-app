<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\RoleType;
use App\Enums\StatusType;
use App\Models\Partner;
use App\Models\User;
use App\Notifications\PartnerPublished;
use Illuminate\Support\Facades\Notification;

final class PartnerObserver
{
    /**
     * Handle the Partner "created" event.
     */
    public function created(Partner $partner): void
    {
        if ($partner->status === StatusType::Published) {
            $users = User::query()
                ->role([
                    RoleType::SuperAdmin,
                    RoleType::Admin,
                ])
                ->get();

            Notification::send($users, new PartnerPublished($partner));
        }
    }

    /**
     * Handle the Partner "updated" event.
     */
    public function updated(Partner $partner): void
    {
        if ($partner->wasChanged('status') && $partner->status === StatusType::Published) {
            $users = User::query()
                ->role([
                    RoleType::SuperAdmin,
                    RoleType::Admin,
                ])
                ->get();

            Notification::send($users, new PartnerPublished($partner));
        }
    }
}
