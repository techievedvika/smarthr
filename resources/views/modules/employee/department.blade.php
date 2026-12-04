@extends('modules/common/template')

@section('title')
    <title>Departments</title>
@endsection

@section('content')
<div class="content">
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Departments</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="ti ti-smart-home"></i></a></li>
                    <li class="breadcrumb-item">Employees</li>
                    <li class="breadcrumb-item active">Departments</li>
                </ol>
            </nav>
        </div>

        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">
                <button class="btn btn-white dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="ti ti-file-export me-1"></i> Export
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportDepartment('csv')">CSV</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportDepartment('excel')">Excel</a></li>
                </ul>
            </div>

            @if(hasPermission('departments.manage'))
                <div class="mb-2">
                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#add_department" class="btn btn-primary d-flex align-items-center">
                        <i class="ti ti-circle-plus me-2"></i> Add Department
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible border border-success fade show">
            <i class="ti ti-checks-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible border border-danger fade show">
            <i class="ti ti-alert-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible border border-danger fade show">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Department List --}}
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
            <h5>Department List</h5>
            <div class="text-muted small">Total Departments: {{ $totalDepartments }}</div>
        </div>

        <div class="card-body">
            <div class="custom-datatable-filter table-responsive">
                <table class="table datatable mb-0" id="departmentTable"
                    data-server-side="true"
                    data-url="{{ route('departments.data') }}">
                    <thead class="thead-light">
                        <tr>
                            <th data-field="row_number" class="no-sort" width="60">#</th>
                            <th data-field="department_name">Department</th>
                            <th data-field="employee_count">No. of Employees</th>
                            <th data-field="status" data-html="true" class="no-sort">Status</th>
                            @if(hasPermission('departments.manage'))
                                <th data-field="action" data-html="true" class="no-sort" width="100">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

            </div>
        </div>
    </div>
</div>

@if(hasPermission('departments.manage'))
    {{-- Add Department Modal --}}
    <div class="modal fade department-modal" id="add_department" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Department</h4>
                    <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <form action="{{ route('departments.store') }}" method="POST">
                    @csrf
                    <div class="modal-body pb-0">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Department Name <span class="text-danger">*</span></label>
                                    <input type="text" name="department_name" class="form-control" placeholder="Enter department name" maxlength="150" value="{{ old('department_name') }}" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="status_id" class="form-select" required>
                                        <option value="1" {{ old('status_id', '1') == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="2" {{ old('status_id') == '2' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Add Department</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Department Modal --}}
    <div class="modal fade department-modal" id="edit_department" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Department</h4>
                    <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <form id="editDepartmentForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body pb-0">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Department Name <span class="text-danger">*</span></label>
                                    <input type="text" name="department_name" id="edit_department_name" class="form-control" maxlength="150" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="status_id" id="edit_department_status" class="form-select" required>
                                        <option value="1">Active</option>
                                        <option value="2">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Save Changes</button>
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
    $(document).ready(function () {
        $(document).on('click', '.edit-department', function () {
            let id = $(this).data('id');
            let name = $(this).data('name');
            let status = $(this).data('status');

            $('#edit_department_name').val(name);
            $('#edit_department_status').val(status);
            $('#editDepartmentForm').attr('action', "{{ url('/modules/departments/update') }}/" + id);
        });

        $(document).on('submit', '.delete-department-form', function (e) {
            e.preventDefault();
            let form = this;

            Swal.fire({
                title: 'Are you sure?',
                text: 'You want to delete this department?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });

 
    function exportDepartment(type) {
        const originalTable = document.getElementById('departmentTable');
        const wrapper = originalTable.closest('.table-responsive');
        const table = wrapper.querySelector('.gridjs-table') || originalTable;
        const hasActions = @json(hasPermission('departments.manage'));

        const rows = [];

        table.querySelectorAll('tr').forEach(function (row) {
            if (row.querySelector('td[colspan]')) return;

            const cells = [];

            row.querySelectorAll('th, td').forEach(function (cell, index) {
                if (hasActions && index === row.querySelectorAll('th, td').length - 1) return;
                cells.push(cell.innerText.trim().replace(/\s+/g, ' '));
            });

            rows.push(cells);
        });

        if (rows.length <= 1) {
            Swal.fire('No Records', 'There are no departments available on this page to export.', 'info');
            return;
        }

        const content = '\uFEFF' + rows.map(function (row) {
            return row.map(function (cell) {
                return '"' + cell.replace(/"/g, '""') + '"';
            }).join(',');
        }).join('\r\n');

        const fileType = type === 'excel' ? 'application/vnd.ms-excel' : 'text/csv;charset=utf-8;';
        const fileName = type === 'excel' ? 'departments.xls' : 'departments.csv';
        const blob = new Blob([content], { type: fileType });
        const link = document.createElement('a');

        link.href = URL.createObjectURL(blob);
        link.download = fileName;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(link.href);
    }

</script>
@endsection