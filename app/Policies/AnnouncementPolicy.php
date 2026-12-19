<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleType;
use App\Models\Announcement;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

final class AnnouncementPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Operator,
        ]);
    }

    public function view(AuthUser $authUser, Announcement $announcement): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Operator,
        ]);
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Operator,
        ]);
    }

    public function update(AuthUser $authUser, Announcement $announcement): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Operator,
        ]);
    }

    public function delete(AuthUser $authUser, Announcement $announcement): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Operator,
        ]);
    }

    public function restore(AuthUser $authUser, Announcement $announcement): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Operator,
        ]);
    }

    public function forceDelete(AuthUser $authUser, Announcement $announcement): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Operator,
        ]);
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Operator,
        ]);
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Operator,
        ]);
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Operator,
        ]);
    }

    public function replicate(AuthUser $authUser, Announcement $announcement): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Operator,
        ]);
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Operator,
        ]);
    }
}
