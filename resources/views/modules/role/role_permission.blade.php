
@extends('modules.common.template')

@section('title')
    <title>Role Permissions</title>
@endsection

@section('style')
<style>
    .role-module{border:1px solid #e4e8ec;border-radius:8px;margin-bottom:16px;overflow:hidden}
    .module-header{background:#f8f9fa;padding:12px 16px;display:flex;justify-content:space-between;align-items:center;gap:12px}
    .module-title{font-size:14px;font-weight:600;margin:0}
    .module-body{padding:16px;background:#fff;display:flex;flex-wrap:wrap;gap:14px 24px}
    .permission-item{width:calc(33.333% - 16px);min-width:180px;margin:0}
    .permission-item .form-check-label{font-size:13px;color:#495057}
    .module-checkbox{width:16px;height:16px;cursor:pointer}
    .permission-checkbox{cursor:pointer}
    .module-actions{display:flex;align-items:center;gap:12px}
    .module-edit{font-size:12px;padding:4px 12px}
    .permission-toolbar{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px}
    .permission-empty{text-align:center;padding:55px 15px;color:#6c757d}
    @media(max-width:767px){.permission-item{width:100%}}
</style>
@endsection

@section('content')
<div class="content">
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3 class="page-title">Role Permissions</h3>
            <p class="text-muted mb-0">Manage module and feature access for your company roles.</p>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="mb-1">Role Access Settings</h5>
                <p class="text-muted mb-0" style="font-size:12px;">Assign module and feature permissions role-wise.</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" id="showAllBtn" class="btn btn-light btn-sm">
                    <i class="ti ti-arrows-maximize me-1"></i> Show All
                </button>
                <button type="button" id="collapseAllBtn" class="btn btn-light btn-sm">
                    <i class="ti ti-arrows-minimize me-1"></i> Collapse All
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Select Role <span class="text-danger">*</span></label>
                    <select id="role_id" class="form-select">
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->role_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="permissionSection"  style="display:none;" >
                <div class="permission-toolbar mb-3">
                    <div>
                        <h6 class="mb-1" id="selectedRoleName"></h6>
                        <small class="text-muted">Choose the permissions this role can access.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" id="selectAllGlobal" class="btn btn-light btn-sm">
                            Select All
                        </button>
                        <button type="button" id="deselectAllGlobal" class="btn btn-light btn-sm">
                            Deselect All
                        </button>
                    </div>
                </div>

                <div id="accessContainer">
                    @foreach($permissions as $module => $modulePermissions)
                        @php $moduleIndex = $loop->index; @endphp
                        <div class="role-module">
                            <div class="module-header">
                                <div class="d-flex align-items-center gap-3">
                                    <h6 class="module-title">{{ ucwords(str_replace(['_', '-'], ' ', $module)) }}</h6>
                                </div>
                                <div class="module-actions">
                                    <div class="form-check mb-0">
                                        <input type="checkbox" class="form-check-input module-checkbox" data-module="{{ $moduleIndex }}">
                                        <label class="form-check-label small">Select All</label>
                                    </div>
                                    <button type="button" class="btn btn-light module-edit">
                                        <i class="ti ti-chevron-down"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="module-body" style="display:none;">
                                @foreach($modulePermissions as $permission)
                                    <div class="form-check permission-item">
                                        <input type="checkbox"
                                            class="form-check-input permission-checkbox"
                                            id="permission_{{ $permission->id }}"
                                            value="{{ $permission->id }}"
                                            data-module="{{ $moduleIndex }}">
                                        <label class="form-check-label" for="permission_{{ $permission->id }}">
                                            {{ $permission->display_name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-end border-top pt-3 mt-4">
                    <button type="button" id="savePermissions" class="btn btn-primary">
                        <i class="ti ti-device-floppy me-1"></i> Save Permissions
                    </button>
                </div>
            </div>

            <div id="emptyPermissionMessage" class="permission-empty">
                <i class="ti ti-shield-lock" style="font-size:45px;"></i>
                <h6 class="mt-3 mb-1">Select a Role</h6>
                <p class="mb-0">Choose a role to view and manage its permissions.</p>
            </div>

        </div>
    </div>
</div>
@endsection


@section('script')
<script src="{{ url('/') }}/assets/customjs/sweetalert2.all.min.js"></script>
<script>
$(document).ready(function () {

    const permissionUrl = @json(route('get_permission_data'));
    const saveUrl = @json(route('insert_role_permission'));
    const csrfToken = @json(csrf_token());

    function updateModuleCheckboxes() {
        $('.module-checkbox').each(function () {
            const module = $(this).data('module');
            const checkboxes = $('.permission-checkbox[data-module="' + module + '"]');
            const checkedCount = checkboxes.filter(':checked').length;

            $(this).prop('checked', checkboxes.length > 0 && checkedCount === checkboxes.length);
            $(this).prop('indeterminate', checkedCount > 0 && checkedCount < checkboxes.length);
        });
    }

    function expandCheckedModules() {
        $('.role-module').each(function () {
            const checked = $(this).find('.permission-checkbox:checked').length > 0;

            $(this).find('.module-body').toggle(checked);
            $(this).find('.module-edit i')
                .toggleClass('ti-chevron-up', checked)
                .toggleClass('ti-chevron-down', !checked);
        });
    }

    // Load role permissions
    $('#role_id').on('change', function () {
        const roleId = $(this).val();
        const roleName = $('#role_id option:selected').text();

        $('.permission-checkbox, .module-checkbox').prop('checked', false).prop('indeterminate', false);
        $('.module-body').hide();
        $('.module-edit i').removeClass('ti-chevron-up').addClass('ti-chevron-down');

        if (!roleId) {
            $('#permissionSection').hide();
            $('#emptyPermissionMessage').show();
            return;
        }

        $.ajax({
            url: permissionUrl,
            type: 'POST',
            data: {
                _token: csrfToken,
                role_id: roleId
            },
            success: function (response) {
                const permissionIds = (response.permission_ids || []).map(Number);

                $('.permission-checkbox').each(function () {
                    $(this).prop('checked', permissionIds.includes(Number($(this).val())));
                });
                updateModuleCheckboxes();
                expandCheckedModules();

                $('#selectedRoleName').text(roleName + ' Permissions');
                $('#emptyPermissionMessage').hide();
                $('#permissionSection').show();
            },
            error: function (xhr) {
                Swal.fire('Error', xhr.responseJSON?.message || 'Unable to load permissions.', 'error');
            }
        });
    });

    // Expand / Collapse individual module
    $(document).on('click', '.module-edit', function () {
        const body = $(this).closest('.role-module').find('.module-body');
        body.stop(true, true).slideToggle();

        $(this).find('i').toggleClass('ti-chevron-down ti-chevron-up');
    });

    // Show all modules
    $('#showAllBtn').on('click', function () {
        $('.module-body').stop(true, true).slideDown();
        $('.module-edit i').removeClass('ti-chevron-down').addClass('ti-chevron-up');
    });

    // Collapse all modules
    $('#collapseAllBtn').on('click', function () {
        $('.module-body').stop(true, true).slideUp();
        $('.module-edit i').removeClass('ti-chevron-up').addClass('ti-chevron-down');
    });

    // Select all permissions
    $('#selectAllGlobal').on('click', function () {
        $('.permission-checkbox').prop('checked', true);
        $('.module-body').stop(true, true).slideDown();
        $('.module-edit i').removeClass('ti-chevron-down').addClass('ti-chevron-up');
        updateModuleCheckboxes();
    });

    // Deselect all permissions
    $('#deselectAllGlobal').on('click', function () {
        $('.permission-checkbox').prop('checked', false);
        updateModuleCheckboxes();
    });

    // Select / Deselect module permissions
    $(document).on('change', '.module-checkbox', function () {
        const module = $(this).data('module');
        const checked = $(this).is(':checked');
        const checkboxes = $('.permission-checkbox[data-module="' + module + '"]');

        checkboxes.prop('checked', checked);

        const moduleBody = $(this).closest('.role-module').find('.module-body');
        if (checked) {
            moduleBody.stop(true, true).slideDown();
            $(this).closest('.role-module').find('.module-edit i')
                .removeClass('ti-chevron-down').addClass('ti-chevron-up');
        }

        updateModuleCheckboxes();
    });

    // Expand module when an individual permission is checked
    $(document).on('change', '.permission-checkbox', function () {
        const moduleBody = $(this).closest('.role-module').find('.module-body');

        if ($(this).is(':checked')) {
            moduleBody.stop(true, true).slideDown();
            $(this).closest('.role-module').find('.module-edit i')
                .removeClass('ti-chevron-down').addClass('ti-chevron-up');
        }

        updateModuleCheckboxes();
    });

    // Save permissions
    $('#savePermissions').on('click', function () {
        const roleId = $('#role_id').val();

        if (!roleId) {
            Swal.fire('Warning', 'Please select a role.', 'warning');
            return;
        }

        const permissionIds = [];

        $('.permission-checkbox:checked').each(function () {
            permissionIds.push($(this).val());
        });

        const button = $(this);
        button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        $.ajax({
            url: saveUrl,
            type: 'POST',
            data: {
                _token: csrfToken,
                role_id: roleId,
                permission_ids: permissionIds
            },
            success: function (response) {
                Swal.fire('Success', response.message, 'success');
            },
            error: function (xhr) {
                Swal.fire('Error', xhr.responseJSON?.message || 'Unable to save permissions.', 'error');
            },
            complete: function () {
                button.prop('disabled', false).html('<i class="ti ti-device-floppy me-1"></i> Save Permissions');
            }
        });
    });
});
</script>
@endsection

