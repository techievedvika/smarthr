@extends('modules/common/template')

@section('title')
    <title>Employee List</title>
@endsection

@section('content')
@php
    $oldFormType = old('_form_type');
    $isAddValidation = $oldFormType === 'add';
    $isEditValidation = $oldFormType === 'edit';
@endphp

<div class="content">
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Employees List</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="ti ti-smart-home"></i></a></li>
                    <li class="breadcrumb-item">Employees</li>
                    <li class="breadcrumb-item active">Employees List</li>
                </ol>
            </nav>
        </div>

        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">
                <button class="btn btn-white dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="ti ti-file-export me-1"></i> Export
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportEmployees('csv')">CSV</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportEmployees('excel')">Excel</a></li>
                </ul>
            </div>

            @if(hasPermission('employees.create'))
                <div class="mb-2">
                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#add_employee" class="btn btn-primary d-flex align-items-center">
                        <i class="ti ti-circle-plus me-2"></i> Add Employee
                    </a>
                </div>
            @endif

        </div>

    </div>


    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center">
                    <span class="avatar avatar-lg bg-dark rounded-circle"><i class="ti ti-users"></i></span>
                    <div class="ms-2">
                        <p class="fs-12 fw-medium mb-1">Total Employees</p>
                        <h4>{{ $employeeStats['total'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center">
                    <span class="avatar avatar-lg bg-success rounded-circle"><i class="ti ti-user-check"></i></span>

                    <div class="ms-2">
                        <p class="fs-12 fw-medium mb-1">Active</p>
                        <h4>{{ $employeeStats['active'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center">
                    <span class="avatar avatar-lg bg-danger rounded-circle"><i class="ti ti-user-pause"></i></span>
                    <div class="ms-2">
                        <p class="fs-12 fw-medium mb-1">Inactive</p>
                        <h4>{{ $employeeStats['inactive'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center">
                    <span class="avatar avatar-lg bg-info rounded-circle"><i class="ti ti-user-plus"></i></span>
                    <div class="ms-2">
                        <p class="fs-12 fw-medium mb-1">New Joiners This Month</p>
                        <h4>{{ $employeeStats['new_joiners'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
            <h5>Employee List</h5>
            <div class="d-flex align-items-center flex-wrap row-gap-2">
                <div class="me-2">
                    <input type="text" id="employeeSearch" class="form-control" placeholder="Search employee...">
                </div>

                <div class="me-2">

                    <select id="departmentFilter" class="form-select">
                        <option value="">All Departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->department_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>

                    <select id="statusFilter" class="form-select">
                        <option value="">All Status</option>
                        <option value="1">Active</option>
                        <option value="2">Inactive</option>

                    </select>

                </div>

            </div>

        </div>

        <div class="card-body">

           <div class="custom-datatable-filter table-responsive">
				<table class="table datatable" id="employeeTable"
					data-server-side="true"
					data-url="{{ route('employees.data') }}"
					data-search-input="#employeeSearch"
					data-department-filter="#departmentFilter"
					data-status-filter="#statusFilter">
					<thead>
						<tr>
							<th data-field="employee_code">Emp ID</th>
							<th data-field="employee_name">Name</th>
							<th data-field="email">Email</th>
							<th data-field="phone">Phone</th>
							<th data-field="department_name">Department</th>
							<th data-field="designation_name">Designation</th>
							<th data-field="joining_date">Joining Date</th>
							<th data-field="status" data-html="true" class="no-sort">Status</th>
							<th data-field="action" data-html="true" class="no-sort">Action</th>
						</tr>
					</thead>
					<tbody></tbody>
				</table>
			</div>

        </div>

    </div>

</div>



@if(hasPermission('employees.create'))

<div class="modal fade" id="add_employee" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add New Employee</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"><i class="ti ti-x"></i></button>
            </div>

            <form id="addEmployeeForm" action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_form_type" value="add">
                <div class="modal-body pb-0">
                    @if($isAddValidation && $errors->any())
                        <div class="alert alert-danger">
                            <strong>Please correct the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                                <div class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames overflow-hidden">
                                    <img src="{{ asset('backend_assets/img/profiles/user.jpg') }}" id="profileImagePreview" class="w-100 h-100 rounded-circle " style="object-fit: cover;">
                                </div>
                                <div class="profile-upload">
                                    <div class="mb-2">
                                        <h6 class="mb-1">Upload Profile Image</h6>
                                        <p class="fs-12 mb-0">JPG, JPEG or PNG. Image should be below 2 MB.</p>
                                    </div>
                                    <div class="profile-uploader d-flex align-items-center">
                                        <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                            Upload
                                            <input type="file" name="profile_image" id="profile_image" class="form-control image-sign" accept=".jpg,.jpeg,.png">
                                        </div>
                                        <button type="button" class="btn btn-light btn-sm" id="cancelProfileImage">Cancel</button>
                                    </div>
                                    <span class="text-danger fs-12" id="profileImageError"></span>
                                    @error('profile_image')
                                        <span class="text-danger fs-12">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employee ID <span class="text-danger">*</span></label>
                            <input type="text" name="employee_code" class="form-control" maxlength="50" value="{{ $isAddValidation ? old('employee_code') : '' }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Joining Date <span class="text-danger">*</span></label>
                            <input type="date" name="joining_date" class="form-control" value="{{ $isAddValidation ? old('joining_date') : '' }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" maxlength="100" value="{{ $isAddValidation ? old('first_name') : '' }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control" maxlength="100" value="{{ $isAddValidation ? old('last_name') : '' }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email  <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" maxlength="255" value="{{ $isAddValidation ? old('email') : '' }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" maxlength="10" value="{{ $isAddValidation ? old('phone') : '' }}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="alert alert-info d-flex align-items-start mb-0">
                                <i class="ti ti-info-circle fs-20 me-2 mt-1"></i>
                                <div>
                                    <h6 class="mb-1">Login Account Information</h6>
                                    <p class="mb-0 fs-13">
                                        A login account will be created automatically when an employee email address is provided.
                                        The system will generate a temporary password and send a secure password setup link to the employee's email.
                                        The employee can create their own password using that link.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="male" {{ $isAddValidation && old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ $isAddValidation && old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ $isAddValidation && old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>

                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="date_of_birth" class="form-control" value="{{ $isAddValidation ? old('date_of_birth') : '' }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department</label>
                            <select name="department_id" id="department_id" class="form-select">
                                <option value="">Select Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ $isAddValidation && old('department_id') == $department->id ? 'selected' : '' }}>{{ $department->department_name }}</option>
                                @endforeach
                            </select>

                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Designation</label>
                            <select name="designation_id" id="designation_id" class="form-select">
                                <option value="">Select Designation</option>
                                @foreach($designations as $designation)
                                    <option value="{{ $designation->id }}" {{ $isAddValidation && old('designation_id') == $designation->id ? 'selected' : '' }}>{{ $designation->designation_name }}</option>
                                @endforeach
                            </select>

                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Reporting Manager</label>
                            <select name="reporting_manager_id" class="form-select">
                                <option value="">Select Manager</option>
                                @foreach($managers as $manager)
                                    <option value="{{ $manager->id }}" {{ $isAddValidation && old('reporting_manager_id') == $manager->id ? 'selected' : '' }}>{{ $manager->first_name }} {{ $manager->last_name }} ({{ $manager->employee_code }})</option>
                                @endforeach
                            </select>

                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employment Type</label>
                            <select name="employment_type" class="form-select">
                                <option value="">Select Type</option>
                                <option value="full_time" {{ $isAddValidation && old('employment_type') === 'full_time' ? 'selected' : '' }}>Full Time</option>
                                <option value="part_time" {{ $isAddValidation && old('employment_type') === 'part_time' ? 'selected' : '' }}>Part Time</option>
                                <option value="contract" {{ $isAddValidation && old('employment_type') === 'contract' ? 'selected' : '' }}>Contract</option>
                                <option value="intern" {{ $isAddValidation && old('employment_type') === 'intern' ? 'selected' : '' }}>Intern</option>
                            </select>

                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employment Status</label>
                            <select name="employment_status" class="form-select">
                                <option value="active" {{ !$isAddValidation || old('employment_status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $isAddValidation && old('employment_status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="terminated" {{ $isAddValidation && old('employment_status') === 'terminated' ? 'selected' : '' }}>Terminated</option>
                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Work Location</label>

                            <input type="text" name="work_location" class="form-control" maxlength="150" value="{{ $isAddValidation ? old('work_location') : '' }}">

                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Account Status</label>
                            <select name="status_id" class="form-select" required>
                                <option value="1" {{ !$isAddValidation || old('status_id') == 1 ? 'selected' : '' }}>Active</option>
                                <option value="2" {{ $isAddValidation && old('status_id') == 2 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                       <div class="col-md-6 mb-3">
                            <label class="form-label">Account Role <span class="text-danger">*</span></label>
                            <select name="role_id" class="form-select">
                                <option value="">Select Account Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                        {{ $role->role_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="2">{{ $isAddValidation ? old('address') : '' }}</textarea>
                        </div>

                        <div class="col-md-4 mb-3"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="{{ $isAddValidation ? old('city') : '' }}"></div>

                        <div class="col-md-4 mb-3"><label class="form-label">State</label><input type="text" name="state" class="form-control" value="{{ $isAddValidation ? old('state') : '' }}"></div>

                        <div class="col-md-4 mb-3"><label class="form-label">Country</label><input type="text" name="country" class="form-control" value="{{ $isAddValidation ? old('country') : '' }}"></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Postal Code</label><input type="text" name="postal_code" class="form-control" value="{{ $isAddValidation ? old('postal_code') : '' }}"></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Emergency Contact Name</label><input type="text" name="emergency_contact_name" class="form-control" value="{{ $isAddValidation ? old('emergency_contact_name') : '' }}"></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Emergency Contact Phone</label><input type="text" name="emergency_contact_phone" class="form-control" value="{{ $isAddValidation ? old('emergency_contact_phone') : '' }}"></div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Save Employee</button>
                </div>

            </form>

        </div>

    </div>

</div>

@endif


@if(hasPermission('employees.edit'))

<div class="modal fade" id="edit_employee" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Employee</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"><i class="ti ti-x"></i></button>
            </div>

            <form id="editEmployeeForm" method="POST"  enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_type" value="edit">
                <input type="hidden" name="_employee_id" id="edit_employee_id" value="{{ $isEditValidation ? old('_employee_id') : '' }}">

                <div class="modal-body pb-0">
                    @if($isEditValidation && $errors->any())
                        <div class="alert alert-danger">
                            <strong>Please correct the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                                <div class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames overflow-hidden">
                                    <img src="" id="edit_profile_image" class="w-100 h-100 rounded-circle" style="object-fit: cover;">
                                </div>
                                <div class="profile-upload">
                                    <div class="mb-2">
                                        <h6 class="mb-1">Update Profile Image</h6>
                                        <p class="fs-12 mb-0">JPG, JPEG or PNG. Image should be below 2 MB.</p>
                                    </div>
                                    <div class="profile-uploader d-flex align-items-center">
                                        <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                            Upload
                                            <input type="file" name="profile_image" id="edit_profile_image_input" class="form-control image-sign" accept=".jpg,.jpeg,.png">
                                        </div>
                                        <button type="button" class="btn btn-light btn-sm" id="cancelEditProfileImage">Cancel</button>
                                    </div>
                                    <span class="text-danger fs-12" id="editProfileImageError"></span>
                                    @error('profile_image')
                                        <span class="text-danger fs-12">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3"><label class="form-label">Employee ID <span class="text-danger">*</span></label><input type="text" name="employee_code" id="edit_employee_code" class="form-control" required></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Joining Date <span class="text-danger">*</span></label><input type="date" name="joining_date" id="edit_joining_date" class="form-control" required></div>

                        <div class="col-md-6 mb-3"><label class="form-label">First Name <span class="text-danger">*</span></label><input type="text" name="first_name" id="edit_first_name" class="form-control" required></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Last Name</label><input type="text" name="last_name" id="edit_last_name" class="form-control"></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" id="edit_email" class="form-control"></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Phone</label><input type="text" name="phone" id="edit_phone" class="form-control"></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Gender</label><select name="gender" id="edit_gender" class="form-select"><option value="">Select Gender</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Date of Birth</label><input type="date" name="date_of_birth" id="edit_date_of_birth" class="form-control"></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Department</label><select name="department_id" id="edit_department_id" class="form-select"><option value="">Select Department</option>@foreach($departments as $department)<option value="{{ $department->id }}">{{ $department->department_name }}</option>@endforeach</select></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Designation</label><select name="designation_id" id="edit_designation_id" class="form-select"><option value="">Select Designation</option>@foreach($designations as $designation)<option value="{{ $designation->id }}" data-department="{{ $designation->department_id }}">{{ $designation->designation_name }}</option>@endforeach</select></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Reporting Manager</label><select name="reporting_manager_id" id="edit_reporting_manager_id" class="form-select"><option value="">Select Manager</option>@foreach($managers as $manager)<option value="{{ $manager->id }}">{{ $manager->first_name }} {{ $manager->last_name }} ({{ $manager->employee_code }})</option>@endforeach</select></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Employment Type</label><select name="employment_type" id="edit_employment_type" class="form-select"><option value="">Select Type</option><option value="full_time">Full Time</option><option value="part_time">Part Time</option><option value="contract">Contract</option><option value="intern">Intern</option></select></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Employment Status</label><select name="employment_status" id="edit_employment_status" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option><option value="terminated">Terminated</option></select></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Work Location</label><input type="text" name="work_location" id="edit_work_location" class="form-control"></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Account Status</label><select name="status_id" id="edit_status_id" class="form-select"><option value="1">Active</option><option value="2">Inactive</option></select></div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Account Role <span class="text-danger">*</span></label>
                             <select name="role_id" id="edit_role_id" class="form-select">
                                <option value="">Select Account Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ $isAddValidation && old('role_id') == $role->id ? 'selected' : '' }}>
                                        {{ $role->role_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12 mb-3"><label class="form-label">Address</label><textarea name="address" id="edit_address" class="form-control" rows="2"></textarea></div>

                        <div class="col-md-4 mb-3"><label class="form-label">City</label><input type="text" name="city" id="edit_city" class="form-control"></div>

                        <div class="col-md-4 mb-3"><label class="form-label">State</label><input type="text" name="state" id="edit_state" class="form-control"></div>

                        <div class="col-md-4 mb-3"><label class="form-label">Country</label><input type="text" name="country" id="edit_country" class="form-control"></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Postal Code</label><input type="text" name="postal_code" id="edit_postal_code" class="form-control"></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Emergency Contact Name</label><input type="text" name="emergency_contact_name" id="edit_emergency_contact_name" class="form-control"></div>

                        <div class="col-md-6 mb-3"><label class="form-label">Emergency Contact Phone</label><input type="text" name="emergency_contact_phone" id="edit_emergency_contact_phone" class="form-control"></div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Update Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endif

@endsection



@section('script')
<script src="{{ url('/') }}/assets/customjs/sweetalert2.all.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    window.fillEditForm = function (data) {
        const form = document.getElementById('editEmployeeForm');
        if (!form) return;

        form.action = "{{ url('/modules/employees/update') }}/" + data.id;
        document.getElementById('edit_employee_id').value = data.id || '';
        document.getElementById('edit_employee_code').value = data.code || '';
        document.getElementById('edit_first_name').value = data.firstName || '';
        document.getElementById('edit_last_name').value = data.lastName || '';
        document.getElementById('edit_email').value = data.email || '';
        document.getElementById('edit_phone').value = data.phone || '';
        document.getElementById('edit_gender').value = data.gender || '';
        document.getElementById('edit_date_of_birth').value = data.dob || '';  
        document.getElementById('edit_department_id').value = data.department || '';
        document.getElementById('edit_designation_id').value = data.designation || '';
        document.getElementById('edit_reporting_manager_id').value = data.manager || '';
        document.getElementById('edit_joining_date').value = data.joiningDate || '';
        document.getElementById('edit_employment_type').value = data.employmentType || '';
        document.getElementById('edit_employment_status').value = data.employmentStatus || 'active';
        document.getElementById('edit_work_location').value = data.workLocation || '';
        document.getElementById('edit_address').value = data.address || '';
        document.getElementById('edit_city').value = data.city || '';
        document.getElementById('edit_state').value = data.state || '';
        document.getElementById('edit_country').value = data.country || '';
        document.getElementById('edit_postal_code').value = data.postalCode || '';
        document.getElementById('edit_emergency_contact_name').value = data.emergencyName || '';
        document.getElementById('edit_emergency_contact_phone').value = data.emergencyPhone || '';
        document.getElementById('edit_status_id').value = data.status || '1';
        document.getElementById('edit_role_id').value = data.role_id || '';

        const profileImage = document.getElementById('edit_profile_image');
        if (profileImage) {
            profileImage.src = data.profile_image ? data.profile_image : '';
            profileImage.classList.toggle('d-none', !data.profile_image);
        }

        document.getElementById('edit_profile_image_input').value = '';

        bootstrap.Modal.getOrCreateInstance(document.getElementById('edit_employee')).show();
    };

    // Restore form values after validation failure
    const oldFormType = @json(old('_form_type'));
    const oldEmployeeId = @json(old('_employee_id'));

    if (oldFormType === 'edit' && oldEmployeeId) {
        const oldValues = @json(old());
        const editForm = document.getElementById('editEmployeeForm');

        editForm.action = "{{ url('/modules/employees/update') }}/" + oldEmployeeId;
        document.getElementById('edit_employee_id').value = oldEmployeeId;

        const fields = {
            employee_code: 'edit_employee_code',
            first_name: 'edit_first_name',
            last_name: 'edit_last_name',
            email: 'edit_email',
            phone: 'edit_phone',
            gender: 'edit_gender',
            date_of_birth: 'edit_date_of_birth',
            department_id: 'edit_department_id',
            designation_id: 'edit_designation_id',
            reporting_manager_id: 'edit_reporting_manager_id',
            joining_date: 'edit_joining_date',
            employment_type: 'edit_employment_type',
            employment_status: 'edit_employment_status',
            work_location: 'edit_work_location',
            address: 'edit_address',
            city: 'edit_city',
            state: 'edit_state',
            country: 'edit_country',
            postal_code: 'edit_postal_code',
            emergency_contact_name: 'edit_emergency_contact_name',
            emergency_contact_phone: 'edit_emergency_contact_phone',
            status_id: 'edit_status_id'
        };

        Object.keys(fields).forEach(function (field) {
            const element = document.getElementById(fields[field]);
            if (element && oldValues[field] !== undefined) {
                element.value = oldValues[field] ?? '';
            }
        });

        bootstrap.Modal.getOrCreateInstance(document.getElementById('edit_employee')).show();
    }

    if (oldFormType === 'add') {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('add_employee')).show();
    }

    // Edit employee - works with dynamically generated AJAX rows
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.edit-employee');
        if (!button) return;

        event.preventDefault();
        window.fillEditForm(button.dataset);
    });

    // Delete employee confirmation - works with dynamically generated AJAX rows
    $(document).on('submit', '.delete-employee-form', function (e) {
        e.preventDefault();

        const form = this;

        Swal.fire({
            title: 'Are you sure?',
            text: 'This employee will be marked as deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f0592f',
            confirmButtonText: 'Yes, delete'
        }).then(result => {
            if (!result.isConfirmed) return;

            HRO.submitForm(form, {
                table: 'employeeTable'
            });
        });
    });


});

// Export currently displayed page records
function exportEmployees(type) {
    const wrapper = document.querySelector('#employeeTable').closest('.custom-datatable-filter');
    const table = wrapper ? (wrapper.querySelector('.gridjs-table') || document.getElementById('employeeTable')) : document.getElementById('employeeTable');

    const headers = Array.from(table.querySelectorAll('thead th')).slice(0, 8);
    const rows = Array.from(table.querySelectorAll('tbody tr')).filter(row => !row.querySelector('td[colspan]'));

    if (!rows.length) {
        Swal.fire('No Records', 'There are no employees available on this page to export.', 'info');
        return;
    }

    const data = [headers.map(cell => cell.innerText.trim())];

    rows.forEach(row => {
        data.push(Array.from(row.querySelectorAll('td')).slice(0, 8).map(cell => cell.innerText.trim().replace(/\s+/g, ' ')));
    });

    if (type === 'csv') {
        const csv = '\uFEFF' + data.map(row => row.map(value => '"' + value.replace(/"/g, '""') + '"').join(',')).join('\r\n');
        downloadEmployeeFile(new Blob([csv], { type: 'text/csv;charset=utf-8;' }), 'employees.csv');
    } else {
        const html = '<html><head><meta charset="UTF-8"></head><body><table border="1">' +
            data.map((row, index) => '<tr>' + row.map(value => index === 0
                ? '<th>' + escapeExportHtml(value) + '</th>'
                : '<td>' + escapeExportHtml(value) + '</td>').join('') + '</tr>').join('') +
            '</table></body></html>';

        downloadEmployeeFile(new Blob(['\uFEFF', html], { type: 'application/vnd.ms-excel;charset=utf-8;' }), 'employees.xls');
    }
}

function escapeExportHtml(value) {
    return String(value).replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[char]));
}

function downloadEmployeeFile(blob, filename) {
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    setTimeout(() => URL.revokeObjectURL(url), 1000);
}




document.addEventListener('DOMContentLoaded', function () {
    function handleProfileImage(inputId, previewId, iconId, cancelId, errorId) {
        const imageInput = document.getElementById(inputId);
        const imagePreview = document.getElementById(previewId);
        const imageIcon = iconId ? document.getElementById(iconId) : null;
        const cancelButton = document.getElementById(cancelId);
        const imageError = document.getElementById(errorId);

        if (!imageInput || !imagePreview) return;

        imageInput.addEventListener('change', function () {
            const file = this.files[0];
            if (imageError) imageError.textContent = '';

            if (!file) return;

            if (!['image/jpeg', 'image/png'].includes(file.type)) {
                if (imageError) imageError.textContent = 'Only JPG, JPEG and PNG images are allowed.';
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                if (imageError) imageError.textContent = 'Image size must be below 2 MB.';
                this.value = '';
                return;
            }

            imagePreview.src = URL.createObjectURL(file);
            imagePreview.classList.remove('d-none');
            if (imageIcon) imageIcon.classList.add('d-none');
        });

        if (cancelButton) {
            cancelButton.addEventListener('click', function () {
                imageInput.value = '';
                imagePreview.src = '';
                imagePreview.classList.add('d-none');
                if (imageIcon) imageIcon.classList.remove('d-none');
                if (imageError) imageError.textContent = '';
            });
        }
    }

    handleProfileImage('profile_image', 'profileImagePreview', 'profileImageIcon', 'cancelProfileImage', 'profileImageError');
    handleProfileImage('edit_profile_image_input', 'edit_profile_image', null, 'cancelEditProfileImage', 'editProfileImageError');
});


function filterDesignations(departmentId, designationId, selectedDesignation = '') {
    const department = document.getElementById(departmentId);
    const designation = document.getElementById(designationId);
    const selectedDepartment = department.value;

    designation.innerHTML = '<option value="">Select Designation</option>';

    if (!selectedDepartment) {
        return;
    }

    Array.from(designation.dataset.options ? JSON.parse(designation.dataset.options) : []).forEach(item => {
        if (String(item.department_id) === String(selectedDepartment)) {
            const option = new Option(item.designation_name, item.id);
            designation.add(option);
        }
    });

    designation.value = selectedDesignation;
}

const designationData = [
    @foreach($designations as $designation)
        {
            id: "{{ $designation->id }}",
            department_id: "{{ $designation->department_id }}",
            designation_name: @json($designation->designation_name)
        },
    @endforeach
];

document.getElementById('designation_id').dataset.options = JSON.stringify(designationData);
document.getElementById('edit_designation_id').dataset.options = JSON.stringify(designationData);

$('#department_id').on('change', function () {
    filterDesignations('department_id', 'designation_id');
});

$('#edit_department_id').on('change', function () {
    filterDesignations('edit_department_id', 'edit_designation_id');
});


    $(document).on('submit', '#addEmployeeForm', function (e) {
        e.preventDefault();

        HRO.submitForm(this, {
            modal: '#add_employee',
            table: 'employeeTable',
            reset: true
        });
    });

$(document).on('submit', '#editEmployeeForm', function (e) {
    e.preventDefault();

    HRO.submitForm(this, {
        modal: '#edit_employee',
        table: 'employeeTable'
    });
});
</script>
@endsection
