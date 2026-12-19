<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\RoleType;
use App\Models\Registration;
use App\Models\User;
use App\Notifications\RegistrationReviewed;
use App\Notifications\RegistrationSubmitted;
use Illuminate\Support\Facades\Notification;

final class RegistrationObserver
{
    /**
     * Handle the Registration "updated" event.
     */
    public function updated(Registration $registration): void
    {
        if ($registration->wasChanged('submitted_at')) {
            $users = User::query()
                ->role([
                    RoleType::SuperAdmin,
                    RoleType::Admin,
                ])
                ->get();

            Notification::send($users, new RegistrationSubmitted($registration));
        }

        if ($registration->wasChanged('reviewed_at')) {
            Notification::send($registration->user, new RegistrationReviewed($registration));
        }
    }
}
