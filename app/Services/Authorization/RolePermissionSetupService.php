<?php

namespace App\Services\Authorization;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSetupService
{
    public function sync(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissionModels = [];

        foreach (PermissionCatalog::PERMISSIONS as $permission) {
            $permissionModels[$permission] = Permission::findOrCreate($permission, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (PermissionCatalog::ROLE_PERMISSIONS as $roleName => $permissionNames) {
            $permissions = array_map(
                fn (string $permission) => $permissionModels[$permission],
                $permissionNames,
            );

            Role::findOrCreate($roleName, 'web')->syncPermissions($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
