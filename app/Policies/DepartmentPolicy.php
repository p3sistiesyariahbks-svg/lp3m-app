<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleType;
use App\Models\Department;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

final class DepartmentPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function view(AuthUser $authUser, Department $department): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function update(AuthUser $authUser, Department $department): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function delete(AuthUser $authUser, Department $department): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function restore(AuthUser $authUser, Department $department): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function forceDelete(AuthUser $authUser, Department $department): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function replicate(AuthUser $authUser, Department $department): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }
}
