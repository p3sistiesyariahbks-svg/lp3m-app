<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\RoleType;
use App\Enums\StatusType;
use App\Models\Period;
use App\Models\User;
use App\Notifications\PeriodPublished;
use Illuminate\Support\Facades\Notification;

final class PeriodObserver
{
    /**
     * Handle the Period "created" event.
     */
    public function created(Period $period): void
    {
        if ($period->status === StatusType::Published) {
            $users = User::query()
                ->role([
                    RoleType::User,
                ])
                ->get();

            Notification::send($users, new PeriodPublished($period));
        }
    }

    /**
     * Handle the Period "updated" event.
     */
    public function updated(Period $period): void
    {
        if ($period->wasChanged('status') && $period->status === StatusType::Published) {
            $users = User::query()
                ->role([
                    RoleType::User,
                ])
                ->get();

            Notification::send($users, new PeriodPublished($period));
        }
    }
}
