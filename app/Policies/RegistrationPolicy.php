<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleType;
use App\Models\Registration;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

final class RegistrationPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
            RoleType::User,
        ]);
    }

    public function view(AuthUser $authUser, Registration $registration): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
            RoleType::User,
        ]);
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
            RoleType::User,
        ]);
    }

    public function update(AuthUser $authUser, Registration $registration): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
            RoleType::User,
        ]);
    }

    public function delete(AuthUser $authUser, Registration $registration): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
            RoleType::User,
        ]);
    }

    public function restore(AuthUser $authUser, Registration $registration): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
            RoleType::User,
        ]);
    }

    public function forceDelete(AuthUser $authUser, Registration $registration): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
            RoleType::User,
        ]);
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
            RoleType::User,
        ]);
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
            RoleType::User,
        ]);
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
            RoleType::User,
        ]);
    }

    public function replicate(AuthUser $authUser, Registration $registration): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
            RoleType::User,
        ]);
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
            RoleType::User,
        ]);
    }
}
