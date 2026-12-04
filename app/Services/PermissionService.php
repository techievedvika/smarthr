<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PermissionService
{
    public function accountRole(object $user): ?object
    {
        if ((int) $user->status_id !== 1 || !$user->email_verified_at) {
            return null;
        }

        $query = DB::table('roles')
            ->where('id', $user->role_id)
            ->where('status_id', 1);

        if ($user->company_id === null) {
            return $query->where('company_id', 0)
                ->where('is_platform', 1)->first();
        }

        $company = DB::table('companies')
            ->where('id', $user->company_id)
            ->where('status_id', 1)
            ->whereNotNull('email_verified_at')->exists();

        if (!$company) {
            return null;
        }

        $inactiveEmployee = DB::table('employees')
            ->where('company_id', $user->company_id)
            ->where('user_id', $user->id)
            ->where(function ($q) {
                $q->where('status_id', '!=', 1)
                    ->orWhere('employment_status', '!=', 'active');
            })->exists();

        if ($inactiveEmployee) {
            return null;
        }

        return $query->whereIn('company_id', [0, $user->company_id])
            ->where('is_platform', 0)->first();
    }

    public function permissionIds(?int $companyId, object $role): array
    {
        $query = DB::table('role_permissions as rp')
            ->join('permissions as p', 'p.id', '=', 'rp.permission_id')
            ->where('rp.role_id', $role->id);

        if ($companyId === null) {
            $query->where('rp.company_id', 0)
                ->where('p.module_name', 'platform');
        } else {
            $query->where('p.module_name', '!=', 'platform');

            $customized = DB::table('company_role_permission_sets')
                ->where('company_id', $companyId)
                ->where('role_id', $role->id)->exists();

            if ($role->is_company_owner) {
                $query->where('rp.company_id', 0);
            } elseif ($customized || (int) $role->company_id !== 0) {
                $query->where('rp.company_id', $companyId);
            } else {
                $query->whereIn('rp.company_id', [0, $companyId]);
            }

            if (!$role->is_company_owner) {
                $query->where('p.permission_name', '!=', 'company.roles.manage');
            }
        }

        return $query->distinct()->pluck('p.id')
            ->map(fn($id) => (int) $id)->toArray();
    }

    public function permissions(?int $companyId, object $role): array
    {
        return DB::table('permissions')
            ->whereIn('id', $this->permissionIds($companyId, $role))
            ->pluck('permission_name')->toArray();
    }

    public function companyRoles(int $companyId)
    {
        return DB::table('roles')
            ->whereIn('company_id', [0, $companyId])
            ->where('is_platform', 0)
            ->where('is_company_owner', 0);
    }

    public function canManage(object $admin, string $action, int $roleId = 0): bool
    {
        if (empty($admin->company_id)) {
            return false;
        }

        $actions = [
            'can_create' => 'company.roles.create',
            'can_edit' => 'company.roles.edit',
            'can_delete' => 'company.roles.delete',
            'can_assign_permissions' => 'company.roles.permissions',
            'can_assign_users' => 'company.roles.assign_users',
        ];

        if (!isset($actions[$action]) || !hasPermission($actions[$action])) {
            return false;
        }

        $companyId = (int) $admin->company_id;

        if ($action === 'can_create') {
            if ($admin->is_company_owner) {
                return true;
            }

            return DB::table('role_management')
                ->where('company_id', $companyId)
                ->where('manager_role_id', $admin->role_id)
                ->where('managed_role_id', 0)
                ->where('can_create', 1)->exists();
        }

        $target = $this->companyRoles($companyId)
            ->where('id', $roleId)->first();

        if (!$target || (int) $admin->role_id === $roleId) {
            return false;
        }

        if (in_array($action, ['can_edit', 'can_delete'], true)
            && (int) $target->is_system === 1) {
            return false;
        }

        if (in_array($action, ['can_assign_users', 'can_assign_permissions'], true)
            && (int) $target->status_id !== 1) {
            return false;
        }

        if ($admin->is_company_owner) {
            return true;
        }

        // Prevent management of roles with greater permissions.
        $targetPermissions = $this->permissions($companyId, $target);

        if (array_diff($targetPermissions, session('permissions', []))) {
            return false;
        }

        // Only the company owner manages roles that can delegate authority.
        $hasAuthority = DB::table('role_management')
            ->where('company_id', $companyId)
            ->where('manager_role_id', $roleId)
            ->where(function ($q) {
                $q->where('can_create', 1)->orWhere('can_edit', 1)
                    ->orWhere('can_delete', 1)
                    ->orWhere('can_assign_permissions', 1)
                    ->orWhere('can_assign_users', 1);
            })->exists();

        if ($hasAuthority) {
            return false;
        }

        return DB::table('role_management')
            ->where('company_id', $companyId)
            ->where('manager_role_id', $admin->role_id)
            ->where(function ($q) use ($target, $roleId) {
                $q->where('managed_role_id', $roleId);

                if (!(int) $target->is_system) {
                    $q->orWhere('managed_role_id', 0);
                }
            })
            ->where($action, 1)->exists();
    }
}