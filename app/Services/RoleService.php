<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Collection;

class RoleService
{
    /**
     * Role hierarchy for user creation permissions.
     */
    protected array $roleHierarchy = [
        User::ROLE_SUPER_ADMIN => [
            User::ROLE_SUPER_ADMIN,
            User::ROLE_PARTNER,
            User::ROLE_ADMIN_STATE,
            User::ROLE_ADMIN_DISTRICT,
            User::ROLE_DOCUMENT_PROCESSOR,
            User::ROLE_BILLING_MANAGER,
            User::ROLE_ACCESSORIES_MANAGER,
            User::ROLE_CUSTOMER,
        ],
        User::ROLE_PARTNER => [
            User::ROLE_ADMIN_STATE,
            User::ROLE_ADMIN_DISTRICT,
            User::ROLE_DOCUMENT_PROCESSOR,
            User::ROLE_BILLING_MANAGER,
            User::ROLE_ACCESSORIES_MANAGER,
        ],
        User::ROLE_ADMIN_STATE => [
            User::ROLE_ADMIN_DISTRICT,
            User::ROLE_DOCUMENT_PROCESSOR,
            User::ROLE_BILLING_MANAGER,
            User::ROLE_ACCESSORIES_MANAGER,
            User::ROLE_SECTION_FITNESS,
            User::ROLE_SECTION_GPS,
            User::ROLE_SECTION_SPEED_CAM,
            User::ROLE_SECTION_REFLECTIVE_TAPE,
            User::ROLE_SECTION_FIRE_CYLINDER,
            User::ROLE_SECTION_FIRST_AID,
            User::ROLE_CUSTOMER,
        ],
        User::ROLE_ADMIN_DISTRICT => [
            User::ROLE_DOCUMENT_PROCESSOR,
            User::ROLE_BILLING_MANAGER,
            User::ROLE_ACCESSORIES_MANAGER,
            User::ROLE_SECTION_FITNESS,
            User::ROLE_SECTION_GPS,
            User::ROLE_SECTION_SPEED_CAM,
            User::ROLE_SECTION_REFLECTIVE_TAPE,
            User::ROLE_SECTION_FIRE_CYLINDER,
            User::ROLE_SECTION_FIRST_AID,
            User::ROLE_CUSTOMER,
        ],
    ];

    /**
     * Get allowed roles that a user can assign when creating new users.
     */
    public function getAllowedRolesForCreator(User $creator): array
    {
        return $this->roleHierarchy[$creator->role] ?? [];
    }

    /**
     * Check if a creator can assign a specific role.
     */
    public function canAssignRole(User $creator, string $role): bool
    {
        $allowedRoles = $this->getAllowedRolesForCreator($creator);
        return in_array($role, $allowedRoles);
    }

    /**
     * Get all permissions for a role.
     */
    public function getPermissionsForRole(Role $role): Collection
    {
        return $role->permissions;
    }

    /**
     * Get all permissions for a role by name.
     */
    public function getPermissionsForRoleName(string $roleName): Collection
    {
        $role = Role::where('name', $roleName)->first();
        return $role ? $role->permissions : collect();
    }

    /**
     * Check if a user has a specific permission.
     */
    public function userHasPermission(User $user, string $permission): bool
    {
        return $user->hasPermission($permission);
    }

    /**
     * Check if a user has a specific role.
     */
    public function userHasRole(User $user, string $role): bool
    {
        return $user->hasRole($role);
    }

    /**
     * Check if a user has any of the given roles.
     */
    public function userHasAnyRole(User $user, array $roles): bool
    {
        return $user->hasAnyRole($roles);
    }

    /**
     * Check if a user has any of the given permissions.
     */
    public function userHasAnyPermission(User $user, array $permissions): bool
    {
        return $user->hasAnyPermission($permissions);
    }

    /**
     * Get all roles.
     */
    public function getAllRoles(): Collection
    {
        return Role::all();
    }

    /**
     * Get role by name.
     */
    public function getRoleByName(string $name): ?Role
    {
        return Role::where('name', $name)->first();
    }

    /**
     * Get all permissions.
     */
    public function getAllPermissions(): Collection
    {
        return Permission::all();
    }

    /**
     * Get permissions grouped by their group field.
     */
    public function getPermissionsGrouped(): Collection
    {
        return Permission::all()->groupBy('group');
    }

    /**
     * Get role display names for dropdown.
     */
    public function getRoleOptions(): array
    {
        return Role::pluck('display_name', 'name')->toArray();
    }

    /**
     * Get allowed role options for a creator.
     */
    public function getAllowedRoleOptions(User $creator): array
    {
        $allowedRoles = $this->getAllowedRolesForCreator($creator);
        
        return Role::whereIn('name', $allowedRoles)
            ->pluck('display_name', 'name')
            ->toArray();
    }
}
