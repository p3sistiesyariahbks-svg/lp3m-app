<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\RoleType;
use App\Models\Program;
use App\Models\User;
use App\Notifications\ProgramReviewed;
use App\Notifications\ProgramSubmitted;
use Illuminate\Support\Facades\Notification;

final class ProgramObserver
{
    /**
     * Handle the Program "created" event.
     */
    public function created(Program $program): void
    {
        $users = User::query()
            ->role([
                RoleType::SuperAdmin,
                RoleType::Admin,
            ])
            ->get();

        $supervisors = User::query()
            ->whereRelation(
                'supervisions.registrations.programs',
                'programs.id',
                $program->getKey(),
            )
            ->get();

        Notification::send($users, new ProgramSubmitted($program));
        Notification::send($supervisors, new ProgramSubmitted($program));
    }

    /**
     * Handle the Program "updated" event.
     */
    public function updated(Program $program): void
    {
        if ($program->wasChanged('submitted_at')) {
            $users = User::query()
                ->role([
                    RoleType::SuperAdmin,
                    RoleType::Admin,
                ])
                ->get();

            $supervisors = User::query()
                ->whereRelation(
                    'supervisions.registrations.programs',
                    'programs.id',
                    $program->getKey(),
                )
                ->get();

            Notification::send($users, new ProgramSubmitted($program));
            Notification::send($supervisors, new ProgramSubmitted($program));
        }

        if ($program->wasChanged('reviewed_at')) {
            Notification::send($program->user, new ProgramReviewed($program));
        }
    }
}
