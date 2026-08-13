<?php

namespace App\Policies;

use App\Enums\PermissionEnum;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Validation\ValidationException;

class RolePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(PermissionEnum::VIEW_ROLES);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Role $role): bool
    {
        return $user->hasPermission(PermissionEnum::VIEW_ROLES);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission(PermissionEnum::CREATE_ROLE);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Role $role): bool
    {
        if($role->is_system) {
            throw ValidationException::withMessages(["The system role can't be update"]);
        }

        return $user->hasPermission(PermissionEnum::UPDATE_ROLE);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Role $role): bool
    {
        if($role->is_system) {
            throw ValidationException::withMessages(["The system role can't be deleted"]);
        }

        return $user->hasPermission(PermissionEnum::DELETE_ROLES);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Role $role): bool
    {
        return $user->hasPermission(PermissionEnum::DELETE_ROLES);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Role $role): bool
    {
        if($role->is_system) {
            throw ValidationException::withMessages(["The system role can't be deleted"]);
        }

        return $user->hasPermission(PermissionEnum::DELETE_ROLES);
    }
}
