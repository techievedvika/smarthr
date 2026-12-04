
@extends('modules.common.template')

@section('title')
    <title>Role Management Authority</title>
@endsection

@section('style')
<style>
    .authority-card{border:1px solid #e4e8ec;border-radius:8px;padding:20px;margin-bottom:20px}
    .authority-item{border:1px solid #e4e8ec;border-radius:8px;padding:14px 16px;margin-bottom:12px}
    .authority-item .form-check{margin:0}
    .authority-item label{font-size:14px;font-weight:500}
    .authority-description{font-size:12px;color:#6c757d;margin:4px 0 0 28px}
    .authority-empty{text-align:center;padding:35px 15px;color:#6c757d}
</style>
@endsection

@section('content')
<div class="content">
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3 class="page-title">Role Management Authority</h3>
            <p class="text-muted mb-0">Configure which roles can manage other roles.</p>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-1">Role Authority Settings</h5>
            <p class="text-muted mb-0" style="font-size:12px;">Set role creation, editing, deletion and assignment authority.</p>
        </div>

        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Manager Role <span class="text-danger">*</span></label>
                    <select id="manager_role_id" class="form-select">
                        <option value="">Select Manager Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->role_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Target Role <span class="text-danger">*</span></label>
                    <select id="managed_role_id" class="form-select">
                        <option value="">Select Target Role</option>
                        <option value="0">Create New Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->role_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="authoritySection" style="display:none;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h6 class="mb-1" id="authorityTitle">Authority Permissions</h6>
                        <small class="text-muted">Select the actions this manager role is allowed to perform.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" id="selectAllAuthority" class="btn btn-light btn-sm">Select All</button>
                        <button type="button" id="clearAllAuthority" class="btn btn-light btn-sm">Clear All</button>
                    </div>
                </div>

                <div class="authority-card">
                    <div class="authority-item">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input authority-checkbox" id="can_create">
                            <label class="form-check-label" for="can_create">Can Create Roles</label>
                        </div>
                        <p class="authority-description">Allows the manager role to create new company roles.</p>
                    </div>

                    <div class="authority-item">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input authority-checkbox" id="can_edit">
                            <label class="form-check-label" for="can_edit">Can Edit Roles</label>
                        </div>
                        <p class="authority-description">Allows editing the selected target role.</p>
                    </div>

                    <div class="authority-item">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input authority-checkbox" id="can_delete">
                            <label class="form-check-label" for="can_delete">Can Delete / Deactivate Roles</label>
                        </div>
                        <p class="authority-description">Allows changing the status of the selected target role.</p>
                    </div>

                    <div class="authority-item">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input authority-checkbox" id="can_assign_permissions">
                            <label class="form-check-label" for="can_assign_permissions">Can Assign Permissions</label>
                        </div>
                        <p class="authority-description">Allows assigning permissions to the selected target role.</p>
                    </div>

                    <div class="authority-item">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input authority-checkbox" id="can_assign_users">
                            <label class="form-check-label" for="can_assign_users">Can Assign Users</label>
                        </div>
                        <p class="authority-description">Allows assigning employees/users to the selected target role.</p>
                    </div>
                </div>

                <div class="d-flex justify-content-end border-top pt-3">
                    <button type="button" id="saveRoleManagement" class="btn btn-primary">
                        <i class="ti ti-device-floppy me-1"></i> Save Authority
                    </button>
                </div>
            </div>

            <div id="emptyAuthorityMessage" class="authority-empty">
                <i class="ti ti-shield-lock" style="font-size:42px;"></i>
                <h6 class="mt-3 mb-1">Select Roles</h6>
                <p class="mb-0">Select a manager role and target role to configure authority.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ url('/') }}/assets/customjs/sweetalert2.all.min.js"></script>
<script>
$(document).ready(function () {
    const getUrl = @json(route('get_role_management_data'));
    const saveUrl = @json(route('save_role_management'));
    const csrfToken = @json(csrf_token());

    const fields = [
        'can_create',
        'can_edit',
        'can_delete',
        'can_assign_permissions',
        'can_assign_users'
    ];

    function resetAuthority() {
        $('.authority-checkbox').prop('checked', false);
    }

    function loadAuthority() {
        const managerRoleId = $('#manager_role_id').val();
        const managedRoleId = $('#managed_role_id').val();

        resetAuthority();

        if (!managerRoleId || managedRoleId === '') {
            $('#authoritySection').hide();
            $('#emptyAuthorityMessage').show();
            return;
        }

        if (managerRoleId === managedRoleId && managedRoleId !== '0') {
            $('#authoritySection').hide();
            $('#emptyAuthorityMessage').show();
            Swal.fire('Warning', 'A role cannot manage itself.', 'warning');
            return;
        }

        $.ajax({
            url: getUrl,
            type: 'POST',
            data: {
                _token: csrfToken,
                manager_role_id: managerRoleId,
                managed_role_id: managedRoleId
            },
            success: function (response) {
                const authority = response.authority || {};

                fields.forEach(function (field) {
                    $('#' + field).prop('checked', Number(authority[field]) === 1);
                });

                const managerName = $('#manager_role_id option:selected').text();
                const targetName = $('#managed_role_id option:selected').text();

                $('#authorityTitle').text(managerName + ' → ' + targetName);
                $('#emptyAuthorityMessage').hide();
                $('#authoritySection').show();
            },
            error: function (xhr) {
                Swal.fire('Error', xhr.responseJSON?.message || 'Unable to load authority.', 'error');
            }
        });
    }

    $('#manager_role_id, #managed_role_id').on('change', loadAuthority);

    $('#selectAllAuthority').on('click', function () {
        $('.authority-checkbox').prop('checked', true);
    });

    $('#clearAllAuthority').on('click', function () {
        resetAuthority();
    });

    $('#saveRoleManagement').on('click', function () {
        const managerRoleId = $('#manager_role_id').val();
        const managedRoleId = $('#managed_role_id').val();

        if (!managerRoleId || managedRoleId === '') {
            Swal.fire('Warning', 'Please select both manager and target roles.', 'warning');
            return;
        }

        if (managerRoleId === managedRoleId && managedRoleId !== '0') {
            Swal.fire('Warning', 'A role cannot manage itself.', 'warning');
            return;
        }

        const data = {
            _token: csrfToken,
            manager_role_id: managerRoleId,
            managed_role_id: managedRoleId
        };

        fields.forEach(function (field) {
            data[field] = $('#' + field).is(':checked') ? 1 : 0;
        });

        const button = $(this);
        button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        $.ajax({
            url: saveUrl,
            type: 'POST',
            data: data,
            success: function (response) {
                Swal.fire('Success', response.message, 'success');
            },
            error: function (xhr) {
                Swal.fire('Error', xhr.responseJSON?.message || 'Unable to save authority.', 'error');
            },
            complete: function () {
                button.prop('disabled', false).html('<i class="ti ti-device-floppy me-1"></i> Save Authority');
            }
        });
    });
});
</script>
@endsection
