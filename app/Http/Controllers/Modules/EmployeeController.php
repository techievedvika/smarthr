<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Services\PermissionService;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    private function authorizeAccountRole(int $roleId): void
    {
        abort_unless( canRole('can_assign_users', $roleId),   403,
            'You are not authorized to assign or manage this account role.'
        );
    }

    private function getEmployeeStats(int $companyId): array
    {
        $base = DB::table('employees')
            ->where('company_id', $companyId)
            ->where('status_id', '!=', 3);

        $monthStart = now()->startOfMonth();
        $nextMonth = $monthStart->copy()->addMonth();

        return [
            'total' => (clone $base)->count(),
            'active' => (clone $base)->where('status_id', 1)->count(),
            'inactive' => (clone $base)->where('status_id', 2)->count(),
            'new_joiners' => (clone $base)
                ->where('joining_date', '>=', $monthStart->toDateString())
                ->where('joining_date', '<', $nextMonth->toDateString())
                ->count()
        ];
    }


    //Department Start

    public function department()
    {
        $companyId = (int) session('admin')->company_id;

        $totalDepartments = DB::table('departments')
            ->where('company_id', $companyId)
            ->where('status_id', '!=', 3)
            ->count();

        return view('modules.employee.department', compact('totalDepartments'));
    }


    public function get_department_data(Request $request)
    {
        $companyId = (int) session('admin')->company_id;
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        $length = ($length < 1 || $length > 100) ? 10 : $length;

        $searchInput = $request->input('search', '');
        $search = trim(is_array($searchInput) ? (string) ($searchInput['value'] ?? '') : (string) $searchInput);

        $statusId = $request->input('status_id');

        $query = DB::table('departments as d')
            ->where('d.company_id', $companyId)
            ->where('d.status_id', '!=', 3)
            ->select('d.id', 'd.department_name', 'd.status_id', 'd.created_at')
            ->selectSub(function ($subQuery) {
                $subQuery->from('employees')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('employees.department_id', 'd.id')
                    ->whereColumn('employees.company_id', 'd.company_id')
                    ->where('employees.status_id', '!=', 3);
            }, 'employee_count');

        $totalRecords = DB::table('departments')
            ->where('company_id', $companyId)
            ->where('status_id', '!=', 3)
            ->count();

        if ($statusId !== null && $statusId !== '' && in_array((int) $statusId, [1, 2], true)) {
            $query->where('d.status_id', (int) $statusId);
        }

        if ($search !== '') {
            $query->where('d.department_name', 'like', "%{$search}%");
        }

        $filteredRecords = (clone $query)->count('d.id');

        $columns = [
            1 => 'd.department_name',
            2 => 'employee_count',
            3 => 'd.status_id'
        ];

        $orderColumn = $request->input('order_column', -1);
        $orderColumn = is_numeric($orderColumn) ? (int) $orderColumn : -1;
        $orderDirection = strtolower($request->input('order_dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        if (isset($columns[$orderColumn])) {
            $query->orderBy($columns[$orderColumn], $orderDirection);
        } else {
            $query->orderBy('d.department_name', 'asc');
        }

        $departments = $query
            ->offset($start)
            ->limit($length)
            ->get();

        $data = $departments->map(function ($department, $index) {
            $statusHtml = (int) $department->status_id === 1
                ? '<span class="badge badge-success d-inline-flex align-items-center badge-xs"><i class="ti ti-point-filled me-1"></i>Active</span>'
                : '<span class="badge badge-danger d-inline-flex align-items-center badge-xs"><i class="ti ti-point-filled me-1"></i>Inactive</span>';

            $actionHtml = '';

            if (hasPermission('departments.manage')) {
                $actionHtml = '<div class="action-icon d-inline-flex">
                    <a href="javascript:void(0);" class="me-2 edit-department"
                        data-id="' . (int) $department->id . '"
                        data-name="' . e($department->department_name) . '"
                        data-status="' . (int) $department->status_id . '"
                        data-bs-toggle="modal"
                        data-bs-target="#edit_department"
                        title="Edit">
                        <i class="ti ti-edit"></i>
                    </a>
                    <form action="' . route('departments.delete', ['id' => $department->id]) . '" method="POST" class="delete-department-form">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-link text-danger p-0" title="Delete">
                            <i class="ti ti-trash"></i>
                        </button>
                    </form>
                </div>';
            }

            return [
                'row_number' => $index + 1,
                'department_name' => $department->department_name,
                'employee_count' => (int) $department->employee_count,
                'status' => $statusHtml,
                'action' => $actionHtml
            ];
        });

        // Correct row numbering for pages after the first page
        $data = $data->map(function ($row, $index) use ($start) {
            $row['row_number'] = $start + $index + 1;
            return $row;
        });

        return response()->json([
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data
        ]);
    }

        
    public function department_store(Request $request)
    {
        $companyId = (int) session('admin')->company_id;
        $adminId = (int) session('admin')->id;

        $request->merge([
            'department_name' => trim((string) $request->department_name)
        ]);

        $data = $request->validate([
            'department_name' => [
                'required', 'string', 'max:150',
                Rule::unique('departments', 'department_name')
                    ->where(fn($q) => $q->where('company_id', $companyId)
                        ->whereIn('status_id', [1, 2]))
            ],
            'status_id' => 'required|in:1,2'
        ]);

        DB::table('departments')->insert([
            'company_id' => $companyId,
            'department_name' => $data['department_name'],
            'status_id' => $data['status_id'],
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Department added successfully!'
        ], 201);
    }

    public function department_update(Request $request, $id)
    {
        $companyId = (int) session('admin')->company_id;
        $adminId = (int) session('admin')->id;

        $department = DB::table('departments')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->where('status_id', '!=', 3)->first();

        abort_unless($department, 404, 'Department not found.');

        $request->merge([
            'department_name' => trim((string) $request->department_name)
        ]);

        $data = $request->validate([
            'department_name' => [
                'required', 'string', 'max:150',
                Rule::unique('departments', 'department_name')
                    ->ignore($department->id)
                    ->where(fn($q) => $q->where('company_id', $companyId)
                        ->whereIn('status_id', [1, 2]))
            ],
            'status_id' => 'required|in:1,2'
        ]);

        DB::table('departments')
            ->where('id', $department->id)
            ->where('company_id', $companyId)
            ->where('status_id', '!=', 3)
            ->update([
                'department_name' => $data['department_name'],
                'status_id' => $data['status_id'],
                'updated_by' => $adminId,
                'updated_at' => now()
            ]);

        return response()->json([
            'status' => true,
            'message' => 'Department updated successfully!'
        ]);
    }

    public function department_delete($id)
    {
        $companyId = (int) session('admin')->company_id;
        $adminId = (int) session('admin')->id;

        return DB::transaction(function () use ($id, $companyId, $adminId) {
            $department = DB::table('departments')
                ->where('id', $id)
                ->where('company_id', $companyId)
                ->where('status_id', '!=', 3)
                ->lockForUpdate()->first();

            abort_unless($department, 404, 'Department not found.');

            $hasEmployees = DB::table('employees')
                ->where('company_id', $companyId)
                ->where('department_id', $id)
                ->where('status_id', '!=', 3)->exists();

            if ($hasEmployees) {
                return response()->json([
                    'status' => false,
                    'message' => 'This department has employees. Reassign them before deleting.'
                ], 422);
            }

            $hasDesignations = DB::table('designations')
                ->where('company_id', $companyId)
                ->where('department_id', $id)
                ->where('status_id', '!=', 3)->exists();

            if ($hasDesignations) {
                return response()->json([
                    'status' => false,
                    'message' => 'This department has designations. Reassign or delete them first.'
                ], 422);
            }

            DB::table('departments')
                ->where('id', $id)
                ->where('company_id', $companyId)
                ->update([
                    'status_id' => 3,
                    'updated_by' => $adminId,
                    'updated_at' => now()
                ]);

            return response()->json([
                'status' => true,
                'message' => 'Department deleted successfully!'
            ]);
        });
    }
    //Department End

    //Designation Start
    public function designation()
    {
        $companyId = (int) session('admin')->company_id;

        $totalDesignations = DB::table('designations')
            ->where('company_id', $companyId)
            ->where('status_id', '!=', 3)
            ->count();

        $departments = DB::table('departments')
            ->where('company_id', $companyId)
            ->where('status_id', 1)
            ->orderBy('department_name')
            ->get(['id', 'department_name']);

        return view('modules.employee.designation', compact('totalDesignations', 'departments'));
    }

    public function get_designation_data(Request $request)
    {
        $companyId = (int) session('admin')->company_id;
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        $length = ($length < 1 || $length > 100) ? 10 : $length;

        $searchInput = $request->input('search', '');
        $search = trim(is_array($searchInput) ? (string) ($searchInput['value'] ?? '') : (string) $searchInput);
        $statusId = $request->input('status_id');

        $query = DB::table('designations as d')
            ->leftJoin('departments as dep', function ($join) {
                $join->on('dep.id', '=', 'd.department_id')
                    ->on('dep.company_id', '=', 'd.company_id');
            })
            ->where('d.company_id', $companyId)
            ->where('d.status_id', '!=', 3)
            ->select('d.id', 'd.department_id', 'd.designation_name', 'd.status_id', 'dep.department_name')
            ->selectSub(function ($subQuery) {
                $subQuery->from('employees')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('employees.designation_id', 'd.id')
                    ->whereColumn('employees.company_id', 'd.company_id')
                    ->where('employees.status_id', '!=', 3);
            }, 'employee_count');

        $totalRecords = DB::table('designations')
            ->where('company_id', $companyId)
            ->where('status_id', '!=', 3)
            ->count();

        if ($statusId !== null && $statusId !== '' && in_array((int) $statusId, [1, 2], true)) {
            $query->where('d.status_id', (int) $statusId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('d.designation_name', 'like', "%{$search}%")
                    ->orWhere('dep.department_name', 'like', "%{$search}%");
            });
        }

        $filteredRecords = (clone $query)->count('d.id');

        $columns = [
            1 => 'd.designation_name',
            2 => 'dep.department_name',
            3 => 'employee_count',
            4 => 'd.status_id'
        ];

        $orderColumn = $request->input('order_column', -1);
        $orderColumn = is_numeric($orderColumn) ? (int) $orderColumn : -1;
        $orderDirection = strtolower($request->input('order_dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        if (isset($columns[$orderColumn])) {
            $query->orderBy($columns[$orderColumn], $orderDirection);
        } else {
            $query->orderBy('d.designation_name', 'asc');
        }

        $designations = $query->offset($start)->limit($length)->get();

        $data = $designations->map(function ($designation, $index) use ($start) {
            $statusHtml = (int) $designation->status_id === 1
                ? '<span class="badge badge-success d-inline-flex align-items-center badge-xs"><i class="ti ti-point-filled me-1"></i>Active</span>'
                : '<span class="badge badge-danger d-inline-flex align-items-center badge-xs"><i class="ti ti-point-filled me-1"></i>Inactive</span>';

            $actionHtml = '';

            if (hasPermission('designations.manage')) {
                $actionHtml = '<div class="action-icon d-inline-flex">
                    <a href="javascript:void(0);" class="me-2 edit-designation"
                        data-id="' . (int) $designation->id . '"
                        data-name="' . e($designation->designation_name) . '"
                        data-department="' . (int) $designation->department_id . '"
                        data-status="' . (int) $designation->status_id . '"
                        data-bs-toggle="modal"
                        data-bs-target="#edit_designation"
                        title="Edit">
                        <i class="ti ti-edit"></i>
                    </a>
                    <form action="' . route('designations.delete', ['id' => $designation->id]) . '" method="POST" class="delete-designation-form">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-link text-danger p-0" title="Delete">
                            <i class="ti ti-trash"></i>
                        </button>
                    </form>
                </div>';
            }

            return [
                'row_number' => $start + $index + 1,
                'designation_name' => $designation->designation_name,
                'department_name' => $designation->department_name ?? 'N/A',
                'employee_count' => (int) $designation->employee_count,
                'status' => $statusHtml,
                'action' => $actionHtml
            ];
        });

        return response()->json([
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data
        ]);
    }

   public function designation_store(Request $request)
    {
        $companyId = (int) session('admin')->company_id;
        $adminId = (int) session('admin')->id;

        $request->merge([
            'designation_name' => trim((string) $request->designation_name)
        ]);

        $data = $request->validate([
            'designation_name' => [
                'required', 'string', 'max:150',
                Rule::unique('designations', 'designation_name')
                    ->where(fn($q) => $q->where('company_id', $companyId)
                        ->where('department_id', $request->department_id)
                        ->whereIn('status_id', [1, 2]))
            ],
            'department_id' => [
                'required', 'integer',
                Rule::exists('departments', 'id')
                    ->where(fn($q) => $q->where('company_id', $companyId)
                        ->where('status_id', 1))
            ],
            'status_id' => 'required|in:1,2'
        ]);

        DB::table('designations')->insert([
            'company_id' => $companyId,
            'department_id' => $data['department_id'],
            'designation_name' => $data['designation_name'],
            'status_id' => $data['status_id'],
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Designation added successfully!'
        ], 201);
    }

    public function designation_update(Request $request, $id)
    {
        $companyId = (int) session('admin')->company_id;
        $adminId = (int) session('admin')->id;

        $designation = DB::table('designations')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->where('status_id', '!=', 3)->first();

        abort_unless($designation, 404, 'Designation not found.');

        $request->merge([
            'designation_name' => trim((string) $request->designation_name)
        ]);

        $data = $request->validate([
            'designation_name' => [
                'required', 'string', 'max:150',
                Rule::unique('designations', 'designation_name')
                    ->ignore($designation->id)
                    ->where(fn($q) => $q->where('company_id', $companyId)
                        ->where('department_id', $request->department_id)
                        ->whereIn('status_id', [1, 2]))
            ],
            'department_id' => [
                'required', 'integer',
                Rule::exists('departments', 'id')
                    ->where(fn($q) => $q->where('company_id', $companyId)
                        ->where('status_id', 1))
            ],
            'status_id' => 'required|in:1,2'
        ]);

        if ((int) $designation->department_id !== (int) $data['department_id']) {
            $hasEmployees = DB::table('employees')
                ->where('company_id', $companyId)
                ->where('designation_id', $id)
                ->where('status_id', '!=', 3)->exists();

            if ($hasEmployees) {
                throw ValidationException::withMessages([
                    'department_id' => 'Reassign the linked employees before changing the department.'
                ]);
            }
        }

        DB::table('designations')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->where('status_id', '!=', 3)
            ->update([
                'department_id' => $data['department_id'],
                'designation_name' => $data['designation_name'],
                'status_id' => $data['status_id'],
                'updated_by' => $adminId,
                'updated_at' => now()
            ]);

        return response()->json([
            'status' => true,
            'message' => 'Designation updated successfully!'
        ]);
    }

    public function designation_delete($id)
    {
        $companyId = (int) session('admin')->company_id;
        $adminId = (int) session('admin')->id;

        return DB::transaction(function () use ($id, $companyId, $adminId) {
            $designation = DB::table('designations')
                ->where('id', $id)
                ->where('company_id', $companyId)
                ->where('status_id', '!=', 3)
                ->lockForUpdate()->first();

            abort_unless($designation, 404, 'Designation not found.');

            $hasEmployees = DB::table('employees')
                ->where('company_id', $companyId)
                ->where('designation_id', $id)
                ->where('status_id', '!=', 3)->exists();

            if ($hasEmployees) {
                return response()->json([
                    'status' => false,
                    'message' => 'This designation has employees. Reassign them before deleting.'
                ], 422);
            }

            DB::table('designations')
                ->where('id', $id)
                ->where('company_id', $companyId)
                ->update([
                    'status_id' => 3,
                    'updated_by' => $adminId,
                    'updated_at' => now()
                ]);

            return response()->json([
                'status' => true,
                'message' => 'Designation deleted successfully!'
            ]);
        });
    }
    //Designation End


    //Employee Start
    
    private function employeeValidationRules(Request $request, $companyId, $employeeId = null)
    {
        $employee = null;

        $employeeCodeRule = Rule::unique('employees', 'employee_code')
            ->where(fn($query) => $query->where('company_id', $companyId));

        $emailRule = Rule::unique('users', 'email');

        if ($employeeId) {
            $employeeCodeRule->ignore($employeeId);

            $employee = DB::table('employees')
                ->where('id', $employeeId)
                ->where('company_id', $companyId)
                ->first();

            if ($employee && $employee->user_id) {
                $emailRule->ignore($employee->user_id);
            }
        }

        $rules = [
            'employee_code' => ['required', 'string', 'max:50', $employeeCodeRule],
            'first_name' => 'required|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'email' => ['nullable', 'email', 'max:255', $emailRule],
            'role_id' => [
                'nullable',
                'integer',
                Rule::exists('roles', 'id')->where(fn($query) =>
                    $query->whereIn('company_id', [0, $companyId])
                        ->where('status_id', 1)
                        ->where('is_platform', 0)
                        ->where('is_company_owner', 0)
                )
            ],
            'phone' => ['nullable', 'regex:/^[6-9][0-9]{9}$/'],
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date|before:today|before:joining_date',
            'joining_date' => 'required|date',
            'department_id' => ['nullable', 'integer', Rule::exists('departments', 'id')->where(fn($query) => $query->where('company_id', $companyId)->where('status_id', 1))],
            'designation_id' => ['nullable', 'integer', Rule::exists('designations', 'id')->where(fn($query) => $query->where('company_id', $companyId)->where('status_id', 1)->where(fn($subQuery) => $request->filled('department_id') ? $subQuery->where('department_id', $request->department_id) : $subQuery->whereNull('department_id')))],
            'reporting_manager_id' => ['nullable', 'integer', Rule::exists('employees', 'id')->where(fn($query) => $query->where('company_id', $companyId)->where('status_id', 1)->when($employeeId, fn($query) => $query->where('id', '!=', $employeeId)))],
            'employment_type' => 'nullable|in:full_time,part_time,contract,intern',
            'employment_status' => 'required|in:active,inactive,terminated',
            'work_location' => 'nullable|string|max:150',
            'address' => 'nullable|string|max:1000',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => ['nullable', 'string', 'max:20', 'regex:/^[A-Za-z0-9 -]+$/'],
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => ['nullable', 'regex:/^[6-9][0-9]{9}$/'],
            'status_id' => 'required|in:1,2',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        return $rules;
    }

    private function employeeValidationMessages()
    {
        return [
            'employee_code.unique' => 'This employee ID already exists in your company.',
            'email.unique' => 'This email is already assigned to another employee in your company.',
            'role_id.exists' => 'Please select a valid account role.',
            'phone.regex' => 'Phone number must be exactly 10 digits and start with 6, 7, 8 or 9.',
            'emergency_contact_phone.regex' => 'Emergency contact number must be exactly 10 digits and start with 6, 7, 8 or 9.',
            'designation_id.exists' => 'Please select a valid designation for the selected department.',
            'date_of_birth.before' => 'Date of birth must be before today and before the joining date.',
        ];
    }

    public function employees()
    {
        // prints(session('admin'));
        $companyId = (int) session('admin')->company_id;
        $employeeStats = $this->getEmployeeStats($companyId);

        $departments = DB::table('departments')
            ->where('company_id', $companyId)
            ->where('status_id', 1)
            ->orderBy('department_name')
            ->get(['id', 'department_name']);

        $designations = DB::table('designations')
            ->where('company_id', $companyId)
            ->where('status_id', 1)
            ->orderBy('designation_name')
            ->get(['id', 'department_id', 'designation_name']);

        $managers = DB::table('employees')
            ->where('company_id', $companyId)
            ->where('status_id', 1)
            ->orderBy('first_name')
            ->get(['id', 'employee_code', 'first_name', 'last_name']);

        $service = app(PermissionService::class);

        $roles = $service->companyRoles($companyId)
            ->where('status_id', 1)
            ->orderBy('role_name')->get(['id', 'role_name'])
            ->filter(fn($role) => $service->canManage(
                session('admin'), 'can_assign_users', (int) $role->id
            ))->values();


        return view('modules.employee.employee', compact('departments', 'designations', 'managers', 'employeeStats','roles'));
    }

   
    public function employee_store(Request $request)
    {
        $companyId = (int) session('admin')->company_id;
        $adminId = (int) session('admin')->id;

        $request->merge([
            'employee_code' => trim((string) $request->employee_code),
            'first_name' => trim((string) $request->first_name),
            'last_name' => $request->filled('last_name') ? trim($request->last_name) : null,
            'email' => $request->filled('email') ? strtolower(trim($request->email)) : null,
            'phone' => $request->filled('phone') ? preg_replace('/\s+/', '', $request->phone) : null,
            'emergency_contact_phone' => $request->filled('emergency_contact_phone') ? preg_replace('/\s+/', '', $request->emergency_contact_phone) : null,
        ]);

        $data = $request->validate(
            $this->employeeValidationRules($request, $companyId),
            $this->employeeValidationMessages()
        );

        if (!empty($data['role_id'])) {
            $this->authorizeAccountRole((int) $data['role_id']);
        }

        if (!empty($data['email']) && empty($data['role_id'])) {
            throw ValidationException::withMessages([
                'role_id' => 'Please select an account role.'
            ]);
        }

        if (empty($data['email']) && !empty($data['role_id'])) {
            throw ValidationException::withMessages([
                'email' => 'Please enter an email address.'
            ]);
        }

        $profileImage = null;

        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            // $imageName = uniqid('emp_', true) . '.' . $image->getClientOriginalExtension();
            $imageName = Str::uuid() . '.' . $image->extension();
            $image->move(public_path('backend_assets/document/profile'), $imageName);
            $profileImage = 'backend_assets/document/profile/' . $imageName;
        }

        try {
            $result = DB::transaction(function () use ($data, $companyId, $adminId, $profileImage) {
                $userId = null;
                $plainToken = null;

                if (!empty($data['email'])) {
                    $userId = DB::table('users')->insertGetId([
                        'company_id' => $companyId,
                        'name' => trim($data['first_name'] . ' ' . ($data['last_name'] ?? '')),
                        'email' => $data['email'],
                        'phone' => $data['phone'] ?? null,
                        'password' => encryptPassword(Str::random(64)),
                        'role_id' => $data['role_id'],
                        'status_id' => 4,
                        'email_verified_at' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $plainToken = Str::random(64);

                    DB::table('password_reset_tokens')->insert([
                        'user_id' => $userId,
                        'token_hash' => hash('sha256', $plainToken),
                        'expires_at' => now()->addHours(24),
                        'used_at' => null,
                        'created_at' => now(),
                    ]);
                }

                DB::table('employees')->insert([
                    'company_id' => $companyId,
                    'user_id' => $userId,
                    'employee_code' => $data['employee_code'],
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'] ?? null,
                    'gender' => $data['gender'] ?? null,
                    'date_of_birth' => $data['date_of_birth'] ?? null,
                    'profile_image' => $profileImage,
                    'department_id' => $data['department_id'] ?? null,
                    'designation_id' => $data['designation_id'] ?? null,
                    'reporting_manager_id' => $data['reporting_manager_id'] ?? null,
                    'joining_date' => $data['joining_date'],
                    'employment_type' => $data['employment_type'] ?? null,
                    'employment_status' => $data['employment_status'],
                    'work_location' => $data['work_location'] ?? null,
                    'address' => $data['address'] ?? null,
                    'city' => $data['city'] ?? null,
                    'state' => $data['state'] ?? null,
                    'country' => $data['country'] ?? null,
                    'postal_code' => $data['postal_code'] ?? null,
                    'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
                    'emergency_contact_phone' => $data['emergency_contact_phone'] ?? null,
                    'status_id' => $data['status_id'],
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return [
                    'user_id' => $userId,
                    'token' => $plainToken,
                ];
            });

        } catch (\Throwable $e) {
                report($e);

                return response()->json([
                    'status' => false,
                    'message' => 'Unable to add employee. Please try again.'
                ], 500);
        }

        // Send account setup invitation after successful database transaction
        if (!empty($result['user_id'])) {
            try {
                $employeeName = trim($data['first_name'] . ' ' . ($data['last_name'] ?? ''));
                $setupLink = url('/setup-password/' . $result['token']);

                $message = '
                    <div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;color:#333;">
                        <h2>Welcome to Hrorbit!</h2>
                        <p>Hello ' . e($employeeName) . ',</p>
                        <p>Your employee login account has been created successfully.</p>
                        <p>Please click the button below to create your password and activate your account.</p>
                        <p style="margin:25px 0;">
                            <a href="' . e($setupLink) . '" style="background:#f0592f;color:#fff;padding:12px 24px;text-decoration:none;border-radius:5px;display:inline-block;">Set Up Password</a>
                        </p>
                        <p>This link expires in 24 hours and can only be used once.</p>
                        <p>If you were not expecting this invitation, please ignore this email.</p>
                        <p>Regards,<br>Hrorbit Team</p>
                    </div>
                ';

                $sent  = send_mail($data['email'], [], 'Set Up Your Hrorbit Account', $message, null, null, 'Hrorbit Account Setup');
                if (!$sent) {
                    return response()->json([
                        'status' => true,
                        'type' => 'warning',
                        'message' => 'Employee created successfully, but the account invitation email could not be sent.'
                    ], 201);
                }

            } catch (\Throwable $e) {
                report($e);
                return response()->json([
                    'status' => true,
                    'type' => 'warning',
                    'message' => 'Employee created successfully, but the account invitation email could not be sent.'
                ], 201);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Employee added successfully!'
        ], 201);
    }


   
    public function get_employee_data(Request $request)
    {
        $companyId = (int) session('admin')->company_id;
        $draw = max(1, (int) $request->input('draw', 1));
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        $length = ($length < 1 || $length > 100) ? 10 : $length;

        $searchInput = $request->input('search', '');
        $search = trim(is_array($searchInput) ? (string) ($searchInput['value'] ?? '') : (string) $searchInput);

        $departmentId = $request->input('department_id');
        $statusId = $request->input('status_id');

        $query = DB::table('employees as e')
            ->leftJoin('users as u', function ($join) {
                $join->on('u.id', '=', 'e.user_id')
                    ->on('u.company_id', '=', 'e.company_id');
            })
            ->leftJoin('departments as dep', function ($join) {
                $join->on('dep.id', '=', 'e.department_id')
                    ->on('dep.company_id', '=', 'e.company_id');
            })
            ->leftJoin('designations as des', function ($join) {
                $join->on('des.id', '=', 'e.designation_id')
                    ->on('des.company_id', '=', 'e.company_id');
            })
            ->where('e.company_id', $companyId)
            ->where('e.status_id', '!=', 3);

        $totalRecords = DB::table('employees')
            ->where('company_id', $companyId)
            ->where('status_id', '!=', 3)
            ->count();

        if (is_numeric($departmentId) && (int) $departmentId > 0) {
            $query->where('e.department_id', (int) $departmentId);
        }

        if ($statusId !== null && $statusId !== '' && in_array((int) $statusId, [1, 2], true)) {
            $query->where('e.status_id', (int) $statusId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('e.employee_code', 'like', "%{$search}%")
                    ->orWhere('e.first_name', 'like', "%{$search}%")
                    ->orWhere('e.last_name', 'like', "%{$search}%")
                    ->orWhere('u.email', 'like', "%{$search}%")
                    ->orWhere('u.phone', 'like', "%{$search}%")
                    ->orWhere('dep.department_name', 'like', "%{$search}%")
                    ->orWhere('des.designation_name', 'like', "%{$search}%");
            });
        }

        $filteredRecords = (clone $query)->count('e.id');

        $columns = [
            0 => 'e.employee_code',
            1 => 'e.first_name',
            2 => 'u.email',
            3 => 'u.phone',
            4 => 'dep.department_name',
            5 => 'des.designation_name',
            6 => 'e.joining_date',
            7 => 'e.status_id'
        ];

        $orderColumn = $request->input('order_column', -1);
        $orderColumn = is_numeric($orderColumn) ? (int) $orderColumn : -1;
        $orderDirection = strtolower($request->input('order_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        if (isset($columns[$orderColumn])) {
            $query->orderBy($columns[$orderColumn], $orderDirection);
        } else {
            $query->orderByDesc('e.id');
        }

        $employees = $query
            ->select('e.*', 'dep.department_name', 'des.designation_name', 'u.role_id as account_role_id' ,'u.email','u.phone')
            ->offset($start)
            ->limit($length)
            ->get();

        $canEdit = hasPermission('employees.edit');
        $canDelete = hasPermission('employees.delete');

        $data = $employees->map(function ($employee) use ($canEdit, $canDelete) {
            $canManageAccount = ($canEdit || $canDelete) && (empty($employee->user_id) ||  canRole('can_assign_users', (int) $employee->account_role_id));
           
            $employeeName = trim($employee->first_name . ' ' . $employee->last_name);
            $joiningDate = $employee->joining_date
                ? \Carbon\Carbon::parse($employee->joining_date)->format('d M Y')
                : '—';

            $statusHtml = (int) $employee->status_id === 1
                ? '<span class="badge badge-soft-success">Active</span>'
                : '<span class="badge badge-soft-danger">Inactive</span>';

            $email = $employee->email ?: '—';
            $phone = $employee->phone ?: '—';

            $actionHtml = '<div class="action-icon d-inline-flex">';

            if ($canEdit && $canManageAccount) {
                $actionHtml .= '<a href="javascript:void(0);" class="me-2 edit-employee"
                    data-id="' . (int) $employee->id . '"
                    data-code="' . e($employee->employee_code ?? '') . '"
                    data-first-name="' . e($employee->first_name ?? '') . '"
                    data-last-name="' . e($employee->last_name ?? '') . '"
                    data-email="' . e($employee->email ?? '') . '"
                    data-phone="' . e($employee->phone ?? '') . '"
                    data-gender="' . e($employee->gender ?? '') . '"
                    data-dob="' . e($employee->date_of_birth ?? '') . '"
                    data-profile_image="' . e(asset($employee->profile_image ?: 'backend_assets/img/profiles/user.jpg')) . '"
                    data-department="' . e($employee->department_id ?? '') . '"
                    data-designation="' . e($employee->designation_id ?? '') . '"
                    data-manager="' . e($employee->reporting_manager_id ?? '') . '"
                    data-joining-date="' . e($employee->joining_date ?? '') . '"
                    data-employment-type="' . e($employee->employment_type ?? '') . '"
                    data-employment-status="' . e($employee->employment_status ?? '') . '"
                    data-work-location="' . e($employee->work_location ?? '') . '"
                    data-address="' . e($employee->address ?? '') . '"
                    data-city="' . e($employee->city ?? '') . '"
                    data-state="' . e($employee->state ?? '') . '"
                    data-country="' . e($employee->country ?? '') . '"
                    data-postal-code="' . e($employee->postal_code ?? '') . '"
                    data-emergency-name="' . e($employee->emergency_contact_name ?? '') . '"
                    data-emergency-phone="' . e($employee->emergency_contact_phone ?? '') . '"
                    data-status="' . (int) $employee->status_id . '"
                    data-role_id="' . e($employee->account_role_id ?? '') . '"
                    title="Edit">
                    <i class="ti ti-edit"></i>
                </a>';
            }

            if ($canDelete && $canManageAccount) {
                $actionHtml .= '<form action="' . route('employees.delete', ['id' => $employee->id]) . '" method="POST" class="delete-employee-form d-inline">
                    ' . csrf_field() . '
                    ' . method_field('DELETE') . '
                    <button type="submit" class="btn btn-link p-0 text-danger" title="Delete">
                        <i class="ti ti-trash"></i>
                    </button>
                </form>';
            }

            $actionHtml .= '</div>';

            return [
                'id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'employee_name' => $employeeName,
                'email' => $email,
                'phone' => $phone,
                'department_name' => $employee->department_name ?? '—',
                'designation_name' => $employee->designation_name ?? '—',
                'joining_date' => $joiningDate,
                'status' => $statusHtml,
                'action' => $actionHtml
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
            'stats' => $this->getEmployeeStats($companyId)
        ]);
    }

    public function employee_update(Request $request, $id)
    {
        $companyId = (int) session('admin')->company_id;
        $adminId = (int) session('admin')->id;

        $employee = DB::table('employees')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->where('status_id', '!=', 3)
            ->first();

        if (!$employee) {
            abort(404, 'Employee not found.');
        }

        $request->merge([
            'employee_code' => trim((string) $request->employee_code),
            'first_name' => trim((string) $request->first_name),
            'last_name' => $request->filled('last_name') ? trim($request->last_name) : null,
            'email' => $request->filled('email') ? strtolower(trim($request->email)) : null,
            'phone' => $request->filled('phone') ? preg_replace('/\s+/', '', $request->phone) : null,
            'emergency_contact_phone' => $request->filled('emergency_contact_phone') ? preg_replace('/\s+/', '', $request->emergency_contact_phone) : null,
        ]);

        $data = $request->validate(
            $this->employeeValidationRules($request, $companyId, $id),
            $this->employeeValidationMessages()
        );

        if ($employee->user_id) {
            $account = DB::table('users')
                ->where('id', $employee->user_id)
                ->where('company_id', $companyId)->first();

            abort_unless($account, 404);

            $this->authorizeAccountRole((int) $account->role_id);

            if (empty($data['email']) || empty($data['role_id'])) {
                throw ValidationException::withMessages([
                    'role_id' => 'Email and account role are required for an existing account.'
                ]);
            }
        }

        if (!empty($data['role_id'])) {
            $this->authorizeAccountRole((int) $data['role_id']);
        }

        if (!$employee->user_id && !empty($data['email'])) {
            throw ValidationException::withMessages([
                'email' => 'Account creation for an existing employee is not yet available.'
            ]);
        }

        $profileImage = $employee->profile_image;

        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            // $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $imageName = Str::uuid() . '.' . $image->extension();
            $image->move(public_path('backend_assets/document/profile'), $imageName);
            $profileImage = 'backend_assets/document/profile/' . $imageName;
        }

        DB::transaction(function () use ($data, $employee, $companyId, $adminId, $profileImage, $id) {

            if ($employee->user_id) {

                DB::table('users')
                    ->where('id', $employee->user_id)
                    ->where('company_id', $companyId)
                    ->update([
                        'name' => trim($data['first_name'] . ' ' . ($data['last_name'] ?? '')),
                        'email' => $data['email'],
                        'phone' => $data['phone'] ?? null,
                        'role_id' => $data['role_id'] ?? null,
                        'updated_at' => now(),
                    ]);
            }

            DB::table('employees')
                ->where('id', $id)
                ->where('company_id', $companyId)
                ->update([
                    'employee_code' => $data['employee_code'],
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'] ?? null,
                    'gender' => $data['gender'] ?? null,
                    'date_of_birth' => $data['date_of_birth'] ?? null,
                    'profile_image' => $profileImage,
                    'department_id' => $data['department_id'] ?? null,
                    'designation_id' => $data['designation_id'] ?? null,
                    'reporting_manager_id' => $data['reporting_manager_id'] ?? null,
                    'joining_date' => $data['joining_date'],
                    'employment_type' => $data['employment_type'] ?? null,
                    'employment_status' => $data['employment_status'],
                    'work_location' => $data['work_location'] ?? null,
                    'address' => $data['address'] ?? null,
                    'city' => $data['city'] ?? null,
                    'state' => $data['state'] ?? null,
                    'country' => $data['country'] ?? null,
                    'postal_code' => $data['postal_code'] ?? null,
                    'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
                    'emergency_contact_phone' => $data['emergency_contact_phone'] ?? null,
                    'status_id' => $data['status_id'],
                    'updated_by' => $adminId,
                    'updated_at' => now(),
                ]);
        });

        return response()->json([
            'status' => true,
            'message' => 'Employee updated successfully!'
        ]);
    }

    public function employee_delete($id)
    {
        $companyId = (int) session('admin')->company_id;
        $adminId = (int) session('admin')->id;

        $employee = DB::table('employees')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->where('status_id', '!=', 3)
            ->first();

        if (!$employee) {
            abort(404, 'Employee not found.');
        }

        if ($employee->user_id) {
            $account = DB::table('users')
                ->where('id', $employee->user_id)
                ->where('company_id', $companyId)->first();

            abort_unless($account, 404);

            $this->authorizeAccountRole((int) $account->role_id);
        }

        $reportingCount = DB::table('employees')
            ->where('company_id', $companyId)
            ->where('reporting_manager_id', $id)
            ->where('status_id', '!=', 3)
            ->count();

        if ($reportingCount > 0) {
            return response()->json([
                'status' => false,
                'message' => 'This employee is assigned as a reporting manager. Reassign those employees before deleting.'
            ], 422);
        }

        DB::table('employees')
            ->where('id', $id)
            ->where('company_id', $companyId)
            ->update([
                'status_id' => 3,
                'updated_by' => $adminId,
                'updated_at' => now(),
            ]);

        return response()->json([
            'status' => true,
            'message' => 'Employee deleted successfully!'
        ]);
    }

     //Employee End

    
}