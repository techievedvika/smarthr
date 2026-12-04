<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller{

    public function role()
    {
        $companyId = (int) session('admin')->company_id;

        $baseQuery = DB::table('roles')->where(function ($q) use ($companyId) {
            $q->where('company_id', 0)->orWhere('company_id', $companyId);
        });

        $roleStats = [
            'total' => (clone $baseQuery)->count(),
            'system' => (clone $baseQuery)->where('is_system', 1)->count(),
            'custom' => (clone $baseQuery)->where('is_system', 0)->count(),
            'active' => (clone $baseQuery)->where('status_id', 1)->count()
        ];

        return view('modules.role.role', compact('roleStats'));
    }

    

    public function get_role_data(Request $request)
    {
        $companyId = (int) session('admin')->company_id;

        if ($request->boolean('edit_role')) {
            $role = DB::table('roles')
                ->where('id', $request->id)
                ->where('company_id', $companyId)
                ->where('is_system', 0)
                ->first();

            if (!$role) {
                return response()->json(['message' => 'Role not found.'], 404);
            }

            return response()->json(['role' => $role]);
        }

        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        $length = ($length < 1 || $length > 100) ? 10 : $length;

        $search = trim((string) $request->input('search', ''));
        $roleType = $request->input('role_type');
        $statusId = $request->input('status_id');
        

        $baseQuery = DB::table('roles as r')->where(function ($q) use ($companyId) {
            $q->where('r.company_id', 0)->orWhere('r.company_id', $companyId);
        });

        $totalRecords = (clone $baseQuery)->count('r.id');

        $query = (clone $baseQuery)
                ->leftJoin('users as u', function ($join) use ($companyId) {
                    $join->on('u.role_id', '=', 'r.id')
                        ->where('u.company_id', '=', $companyId);
                });

        if ($roleType === 'system') {
            $query->where('r.is_system', 1);
        } elseif ($roleType === 'custom') {
            $query->where('r.is_system', 0);
        }

        if (in_array((int) $statusId, [1, 2], true) && $statusId !== null && $statusId !== '') {
            $query->where('r.status_id', (int) $statusId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('r.role_name', 'like', "%{$search}%")
                    ->orWhere('r.role_key', 'like', "%{$search}%");
            });
        }

        $filteredRecords = (clone $query)->distinct()->count('r.id');

        $columns = [
            0 => 'r.id',
            1 => 'r.role_name',
            2 => 'r.is_system',
            4 => 'r.status_id',
            5 => 'r.created_at'
        ];

        $orderColumn = (int) $request->input('order.0.column', 0);
        $orderDirection = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        if (isset($columns[$orderColumn])) {
            $query->orderBy($columns[$orderColumn], $orderDirection);
        } else {
            $query->orderBy('r.is_system', 'desc')->orderBy('r.role_name');
        }

        $roles = $query->select(
            'r.id',
            'r.company_id',
            'r.role_name',
            'r.role_key',
            'r.is_system',
            'r.status_id',
            'r.created_at',
            DB::raw('COUNT(DISTINCT u.id) as total_users')
        )
        ->groupBy(
            'r.id',
            'r.company_id',
            'r.role_name',
            'r.role_key',
            'r.is_system',
            'r.status_id',
            'r.created_at'
        )
        ->offset($start)
        ->limit($length)
        ->get();

        $data = $roles->values()->map(function ($role, $index) use ($start) {
            $isSystem = (int) $role->is_system === 1;
            $isActive = (int) $role->status_id === 1;

            $roleTypeHtml = $isSystem
                ? '<span class="badge bg-info-transparent text-info">System</span>'
                : '<span class="badge bg-primary-transparent text-primary">Custom</span>';

            $statusHtml = $isActive
                ? '<span class="badge bg-success-transparent text-success">Active</span>'
                : '<span class="badge bg-danger-transparent text-danger">Inactive</span>';

            if ($isSystem) {
                $actionHtml = '<span class="text-muted d-flex  justify-content-end">Protected</span>';
            } else {
                $actionHtml = '<div class="d-flex justify-content-end gap-2 action-icon">
                    <a href="javascript:void(0)" class="editRole" data-id="' . (int) $role->id . '" title="Edit">
                        <i class="ti ti-edit"></i>
                    </a>
                    <a href="javascript:void(0)" class="toggleRole ' . ($isActive ? 'btn-light-danger' : 'btn-light-success') . '" data-id="' . (int) $role->id . '" data-status="' . ($isActive ? 2 : 1) . '" title="' . ($isActive ? 'Deactivate' : 'Activate') . '">
                        <i class="ti ' . ($isActive ? 'ti-ban' : 'ti-check') . '"></i>
                    </a>
                </div>';
            }

            return [
                'serial' => $start + $index + 1,
                'role_name' => $role->role_name,
                'role_type' => $roleTypeHtml,
                'total_users' => (int) $role->total_users,
                'status' => $statusHtml,
                'created_at' => $role->created_at ? \Carbon\Carbon::parse($role->created_at)->format('d M Y') : '-',
                'action' => $actionHtml
            ];
        });

        $baseStats = DB::table('roles')->where(function ($q) use ($companyId) {
            $q->where('company_id', 0)->orWhere('company_id', $companyId);
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
            'stats' => [
                'total' => (clone $baseStats)->count(),
                'system' => (clone $baseStats)->where('is_system', 1)->count(),
                'custom' => (clone $baseStats)->where('is_system', 0)->count(),
                'active' => (clone $baseStats)->where('status_id', 1)->count()
            ]
        ]);
    }

    public function role_store(Request $request)
    {
        $request->validate([
            'role_name' => 'required|string|max:50'
        ]);

        $admin = session('admin');
        $companyId = $admin->company_id;
        $roleName = trim($request->role_name);

        $exists = DB::table('roles')
            ->where('company_id', $companyId)
            ->whereRaw('LOWER(role_name) = ?', [strtolower($roleName)])
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Role name already exists.'
            ], 422);
        }

        DB::table('roles')->insert([
            'company_id' => $companyId,
            'role_name' => $roleName,
            'role_key' => null,
            'is_system' => 0,
            'status_id' => 1,
            'created_by' => $admin->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Role created successfully.'
        ]);
    }

    public function role_update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'role_name' => 'required|string|max:50'
        ]);

        $admin = session('admin');
        $companyId = $admin->company_id;
        $roleName = trim($request->role_name);

        $role = DB::table('roles')
            ->where('id', $request->id)
            ->where('company_id', $companyId)
            ->where('is_system', 0)
            ->first();

        if (!$role) {
            return response()->json([
                'status' => false,
                'message' => 'Role not found or cannot be modified.'
            ], 404);
        }

        $exists = DB::table('roles')
            ->where('company_id', $companyId)
            ->where('id', '!=', $role->id)
            ->whereRaw('LOWER(role_name) = ?', [strtolower($roleName)])
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Role name already exists.'
            ], 422);
        }

        DB::table('roles')
            ->where('id', $role->id)
            ->update([
                'role_name' => $roleName,
                'updated_by' => $admin->id,
                'updated_at' => now()
            ]);

        return response()->json([
            'status' => true,
            'message' => 'Role updated successfully.'
        ]);
    }

    public function role_status(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'status_id' => 'required|in:1,2'
        ]);

        $admin = session('admin');

        $updated = DB::table('roles')
            ->where('id', $request->id)
            ->where('company_id', $admin->company_id)
            ->where('is_system', 0)
            ->update([
                'status_id' => $request->status_id,
                'updated_by' => $admin->id,
                'updated_at' => now()
            ]);

        if (!$updated) {
            return response()->json([
                'status' => false,
                'message' => 'Role not found or cannot be modified.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Role status updated successfully.'
        ]);
    }

    public function role_permissions()
    {
        $companyId = (int) session('admin')->company_id;

        $roles = DB::table('roles')
            ->where(function ($q) use ($companyId) {
                $q->where('company_id', 0)->orWhere('company_id', $companyId);
            })
            ->where('status_id', 1)
            ->whereNotIn('id', [1,2])
            ->orderBy('is_system', 'desc')
            ->orderBy('role_name')
            ->get();

        $permissions = DB::table('permissions')
            ->orderBy('module_name')
            ->orderBy('id')
            ->get()
            ->groupBy('module_name');

        return view('modules.role.role_permission', compact('roles', 'permissions'));
    }

    
    public function get_permission_data(Request $request)
    {
        $companyId = (int) session('admin')->company_id;
        $roleId = (int) $request->input('role_id');

        if (!$roleId) {
            return response()->json(['status' => false, 'message' => 'Please select a role.'], 422);
        }

        $role = DB::table('roles')
            ->where('id', $roleId)
            ->where(function ($q) use ($companyId) {
                $q->where('company_id', 0)->orWhere('company_id', $companyId);
            })
            ->first();

        if (!$role) {
            return response()->json(['status' => false, 'message' => 'Role not found.'], 404);
        }

        $permissionIds = DB::table('role_permissions')
            ->where('company_id', $companyId)
            ->where('role_id', $roleId)
            ->pluck('permission_id')
            ->map(fn($id) => (int) $id)
            ->toArray();

        return response()->json([
            'status' => true,
            'permission_ids' => $permissionIds
        ]);
    }


    public function insert_role_permission(Request $request)
    {
        $request->validate([
            'role_id' => 'required|integer',
            'permission_ids' => 'nullable|array',
            'permission_ids.*' => 'integer|distinct'
        ]);

        $admin = session('admin');
        $companyId = (int) $admin->company_id;
        $roleId = (int) $request->role_id;
        $permissionIds = array_unique(array_map('intval', $request->input('permission_ids', [])));

        $role = DB::table('roles')
            ->where('id', $roleId)
            ->where(function ($q) use ($companyId) {
                $q->where('company_id', 0)->orWhere('company_id', $companyId);
            })
            ->first();

        if (!$role) {
            return response()->json([
                'status' => false,
                'message' => 'Role not found.'
            ], 404);
        }

        $validPermissions = DB::table('permissions')
            ->whereIn('id', $permissionIds)
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->toArray();

        if (count($validPermissions) !== count($permissionIds)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid permission selection.'
            ], 422);
        }

        DB::transaction(function () use ($companyId, $roleId, $permissionIds) {
            DB::table('role_permissions')
                ->where('company_id', $companyId)
                ->where('role_id', $roleId)
                ->delete();

            if (!empty($permissionIds)) {
                $now = now();

                $insertData = array_map(function ($permissionId) use ($companyId, $roleId, $now) {
                    return [
                        'company_id' => $companyId,
                        'role_id' => $roleId,
                        'permission_id' => $permissionId,
                        'created_at' => $now,
                        'updated_at' => $now
                    ];
                }, $permissionIds);

                DB::table('role_permissions')->insert($insertData);
            }
        });

        return response()->json([
            'status' => true,
            'message' => 'Role permissions updated successfully.'
        ]);
    }


    public function role_management()
    {
        $companyId = (int) session('admin')->company_id;

        $roles = DB::table('roles')
            ->where(function ($q) use ($companyId) {
                $q->where('company_id', 0)->orWhere('company_id', $companyId);
            })
            ->where('status_id', 1)
            ->whereNotIn('id', [1,2])
            ->orderBy('role_name')
            ->get();

        return view('modules.role.role_management', compact('roles'));
    }

    public function get_role_management_data(Request $request)
    {
        $companyId = (int) session('admin')->company_id;

        $request->validate([
            'manager_role_id' => 'required|integer|min:1',
            'managed_role_id' => 'required|integer|min:0'
        ]);

        $managerRoleId = (int) $request->manager_role_id;
        $managedRoleId = (int) $request->managed_role_id;

        if ($managerRoleId === $managedRoleId && $managedRoleId !== 0) {
            return response()->json(['message' => 'A role cannot manage itself.'], 422);
        }

        $roleIds = DB::table('roles')
            ->where(function ($q) use ($companyId) {
                $q->where('company_id', 0)->orWhere('company_id', $companyId);
            })
            ->where('status_id', 1)
            ->whereIn('id', [$managerRoleId, $managedRoleId])
            ->pluck('id')
            ->toArray();

        if (!in_array($managerRoleId, $roleIds) || ($managedRoleId !== 0 && !in_array($managedRoleId, $roleIds))) {
            return response()->json(['message' => 'Selected role not found.'], 404);
        }

        $authority = DB::table('role_management')
            ->where('company_id', $companyId)
            ->where('manager_role_id', $managerRoleId)
            ->where('managed_role_id', $managedRoleId)
            ->first();

        return response()->json([
            'status' => true,
            'authority' => $authority ?: []
        ]);
    }

    public function save_role_management(Request $request)
    {
        $companyId = (int) session('admin')->company_id;

        $request->validate([
            'manager_role_id' => 'required|integer',
            'managed_role_id' => 'required|integer|min:0',
            'can_create' => 'nullable|boolean',
            'can_edit' => 'nullable|boolean',
            'can_delete' => 'nullable|boolean',
            'can_assign_permissions' => 'nullable|boolean',
            'can_assign_users' => 'nullable|boolean'
        ]);

        $managerRole = DB::table('roles')
            ->where('id', $request->manager_role_id)
            ->where(function ($q) use ($companyId) {
                $q->where('company_id', 0)->orWhere('company_id', $companyId);
            })
            ->where('status_id', 1)
            ->first();

        if (!$managerRole) {
            return response()->json(['status' => false, 'message' => 'Manager role not found.'], 404);
        }

        if ($request->managed_role_id != 0) {
            $targetRole = DB::table('roles')
                ->where('id', $request->managed_role_id)
                ->where(function ($q) use ($companyId) {
                    $q->where('company_id', 0)->orWhere('company_id', $companyId);
                })
                ->where('status_id', 1)
                ->first();

            if (!$targetRole) {
                return response()->json(['status' => false, 'message' => 'Target role not found.'], 404);
            }

            if ($managerRole->id == $targetRole->id) {
                return response()->json(['status' => false, 'message' => 'A role cannot manage itself.'], 422);
            }
        }

        DB::table('role_management')->updateOrInsert(
            [
                'company_id' => $companyId,
                'manager_role_id' => $managerRole->id,
                'managed_role_id' => $request->managed_role_id
            ],
            [
                'can_create' => $request->boolean('can_create'),
                'can_edit' => $request->boolean('can_edit'),
                'can_delete' => $request->boolean('can_delete'),
                'can_assign_permissions' => $request->boolean('can_assign_permissions'),
                'can_assign_users' => $request->boolean('can_assign_users'),
                'updated_at' => now(),
                'created_at' => now()
            ]
        );

        return response()->json(['status' => true, 'message' => 'Role management authority saved successfully.']);
    }


}