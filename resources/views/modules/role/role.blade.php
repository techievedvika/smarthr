
@extends('modules.common.template')

@section('title')
    <title>Role Management</title>
@endsection

@section('content')
<div class="content">
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="mb-1">Role Management</h4>
            <p class="text-muted mb-0">Manage system and company roles</p>
        </div>
        <button type="button" class="btn btn-primary" id="addRoleBtn">
            <i class="ti ti-plus me-1"></i> Add Role
        </button>
    </div>

    {{-- <div class="row mb-3">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Roles</p>
                    <h3 id="totalRoles">{{$roleStats['total'] ?? 0}}</h3>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">System Roles</p>
                    <h3 id="systemRoles">{{$roleStats['system'] ?? 0}}</h3>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Custom Roles</p>
                    <h3 id="customRoles">{{$roleStats['custom'] ?? 0}}</h3>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Active Roles</p>
                    <h3 id="activeRoles">{{$roleStats['active'] ?? 0}}</h3>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="mb-0">Roles List</h5>
            <div class="d-flex gap-2">
                <select class="form-select form-select-sm" id="roleTypeFilter" style="width:150px;">
                    <option value="">All Roles</option>
                    <option value="system">System Roles</option>
                    <option value="custom">Custom Roles</option>
                </select>
                <select class="form-select form-select-sm" id="roleStatusFilter" style="width:140px;">
                    <option value="">All Status</option>
                    <option value="1">Active</option>
                    <option value="2">Inactive</option>
                </select>
            </div>
        </div>

        <div class="card-body">
            <div class="custom-datatable-filter table-responsive">
                <table class="table datatable"
                    id="rolesTable"
                    data-server-side="true"
                    data-url="{{ route('get_role_data') }}"
                    data-role-type-filter="#roleTypeFilter"
                    data-role-status-filter="#roleStatusFilter">
                    <thead>
                        <tr>
                            <th data-field="serial">#</th>
                            <th data-field="role_name">Role Name</th>
                            <th data-field="role_type" data-html="true">Role Type</th>
                            <th data-field="total_users">Users</th>
                            <th data-field="status" data-html="true">Status</th>
                            <th data-field="created_at">Created Date</th>
                            <th data-field="action" data-html="true" class="no-sort text-end">Action</th>
                        </tr>
                    </thead>
                        <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add / Edit Role Modal -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="roleForm">
                @csrf
                <input type="hidden" name="id" id="roleId">
                <div class="modal-header">
                    <h5 class="modal-title" id="roleModalTitle">Add New Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Role Name <span class="text-danger">*</span></label>
                        <input type="text" name="role_name" id="roleName" class="form-control" placeholder="Enter role name" maxlength="50" required>
                        <div class="invalid-feedback" id="roleNameError"></div>
                    </div>
                    <div class="alert alert-light border mb-0">
                        <i class="ti ti-info-circle me-1"></i>
                        Custom roles can be assigned permissions after creation.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveRoleBtn">
                        <i class="ti ti-device-floppy me-1"></i> Save Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ url('/') }}/assets/customjs/sweetalert2.all.min.js"></script>
<script>
$(document).ready(function () {
    const roleModal = new bootstrap.Modal(document.getElementById('roleModal'));

    function resetForm() {
        $('#roleForm')[0].reset();
        $('#roleId').val('');
        $('#roleName').removeClass('is-invalid');
        $('#roleNameError').text('');
        $('#roleModalTitle').text('Add New Role');
        $('#saveRoleBtn').prop('disabled', false).html('<i class="ti ti-device-floppy me-1"></i> Save Role');
    }

    // Add Role
    $('#addRoleBtn').on('click', function () {
        resetForm();
        roleModal.show();
    });

    // Edit Role
    $(document).on('click', '.editRole', function () {
        let id = $(this).data('id');

        $.ajax({
            url: "{{ route('get_role_data') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                edit_role: 1
            },
            success: function (response) {
                let role = response.role;
                if (!role) return;

                resetForm();
                $('#roleId').val(role.id);
                $('#roleName').val(role.role_name);
                $('#roleModalTitle').text('Edit Role');
                roleModal.show();
            },
            error: function (xhr) {
                Swal.fire('Error', xhr.responseJSON?.message || 'Unable to fetch role details.', 'error');
            }
        });
    });

    // Save / Update Role
    $('#roleForm').on('submit', function (e) {
        e.preventDefault();

        let id = $('#roleId').val();
        let url = id ? "{{ route('role_update') }}" : "{{ route('role_store') }}";

        $('#roleName').removeClass('is-invalid');
        $('#roleNameError').text('');
        $('#saveRoleBtn').prop('disabled', true).html('Saving...');

        $.ajax({
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            success: function (response) {
                roleModal.hide();
                Swal.fire('Success', response.message, 'success');
                reloadServerSideTable('rolesTable');
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors?.role_name) {
                    $('#roleName').addClass('is-invalid');
                    $('#roleNameError').text(xhr.responseJSON.errors.role_name[0]);
                } else {
                    Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong.', 'error');
                }
            },
            complete: function () {
                $('#saveRoleBtn').prop('disabled', false).html('<i class="ti ti-device-floppy me-1"></i> Save Role');
            }
        });
    });

    // Activate / Deactivate Role
    $(document).on('click', '.toggleRole', function () {
        let id = $(this).data('id');
        let status = Number($(this).data('status'));
        let message = status === 2 ? 'deactivate' : 'activate';

        Swal.fire({
            title: 'Are you sure?',
            text: `Do you want to ${message} this role?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, continue',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            $.ajax({
                url: "{{ route('role_status') }}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    status_id: status
                },
                success: function (response) {
                    Swal.fire('Success', response.message, 'success');
                    reloadServerSideTable('rolesTable');
                },
                error: function (xhr) {
                    Swal.fire('Error', xhr.responseJSON?.message || 'Unable to update role.', 'error');
                }
            });
        });
    });
});
</script>
@endsection
