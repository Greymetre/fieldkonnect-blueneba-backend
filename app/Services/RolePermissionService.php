<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionService
{
    public static function make(): self
    {
        return new self();
    }

    /**
     * Save a role's permissions. When $grantable is given (non-superadmin
     * editor), only those ids can be added/removed; the rest stay as they are.
     */
    public function setRolePermissions(Role $role, array $permissionIds, ?array $grantable = null): void
    {
        $permissionIds = array_map('intval', $permissionIds);

        if ($grantable !== null) {
            $current = $role->permissions()->pluck('id')->all();
            $grantable = array_map('intval', $grantable);
            $permissionIds = array_merge(
                array_intersect($permissionIds, $grantable),
                array_diff($current, $grantable)
            );
        }

        $valid = DB::table('permissions')
            ->whereIn('id', array_unique($permissionIds))
            ->pluck('id')->all();

        DB::transaction(function () use ($role, $valid) {
            $role->permissions()->sync($valid);
            $this->syncUsersOfRoles([$role->id]);
        });

        $this->forgetCache();
    }

    /**
     * Make each user's direct permissions equal the union of their roles'
     * permissions (same rule UsersController applies when a user is saved).
     */
    public function syncUsersOfRoles(array $roleIds): void
    {
        $type = User::class;

        DB::table('model_has_roles')
            ->whereIn('role_id', $roleIds)
            ->where('model_type', $type)
            ->distinct()
            ->orderBy('model_id')
            ->pluck('model_id')
            ->chunk(500)
            ->each(function ($userIds) use ($type) {
                $userIds = $userIds->all();

                DB::table('model_has_permissions')
                    ->where('model_type', $type)
                    ->whereIn('model_id', $userIds)
                    ->delete();

                DB::table('model_has_permissions')->insertUsing(
                    ['permission_id', 'model_type', 'model_id'],
                    DB::table('model_has_roles as mhr')
                        ->join('role_has_permissions as rhp', 'rhp.role_id', '=', 'mhr.role_id')
                        ->where('mhr.model_type', $type)
                        ->whereIn('mhr.model_id', $userIds)
                        ->select('rhp.permission_id', 'mhr.model_type', 'mhr.model_id')
                        ->distinct()
                );
            });
    }

    public function forgetCache(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
