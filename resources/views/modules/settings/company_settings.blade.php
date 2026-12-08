@extends('modules.common.template')

@section('title')
    <title>Company Settings | HRorbit</title>
@endsection

@section('content')
<div class="content">
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
            <h4 class="mb-1">Company Settings</h4>
            <p class="text-muted mb-0">Manage your company information and preferences</p>
        </div>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                </li>
                <li class="breadcrumb-item">Settings</li>
                <li class="breadcrumb-item active">Company Settings</li>
            </ol>
        </nav>
    </div>

    <form id="companySettingsForm" action="{{ route('company.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Company Profile --}}
        <div class="card">
            <div class="card-header">
                <h5><i class="ti ti-building me-2"></i>Company Profile</h5>
                <p class="text-muted fs-13 mb-0 mt-1">Basic information about your organization</p>
            </div>

            <div class="card-body">
                <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light rounded p-3 mb-4">
                    <div class="avatar avatar-xxl rounded border border-dashed me-3 flex-shrink-0 overflow-hidden">
                        <img id="companyLogoPreview"
                            src="{{ $logoUrl ?? '' }}"
                            class="w-100 h-100 {{ !$logoUrl ? 'd-none' : '' }}"
                            style="object-fit:contain;" alt="Company Logo">

                        <i id="companyLogoIcon"
                            class="ti ti-building fs-36 {{ $logoUrl ? 'd-none' : '' }}"></i>
                    </div>

                    <div class="profile-upload">
                        <h6 class="mb-1">Company Logo</h6>
                        <p class="fs-12 text-muted mb-2">
                            JPG, JPEG, PNG or WEBP. Maximum size 2 MB.
                        </p>

                        <div class="mb-2">
                            <input type="file" name="logo" id="companyLogo"
                                class="form-control form-control-sm"
                                accept=".jpg,.jpeg,.png,.webp">
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                name="remove_logo" id="removeLogo" value="1">
                            <label class="form-check-label fs-12" for="removeLogo">
                                Remove existing logo
                            </label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Company Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="company_name" class="form-control"
                            value="{{ $company->company_name }}" maxlength="150" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Company Code</label>
                        <input type="text" class="form-control bg-light"
                            value="{{ $company->company_code ?? 'Not assigned' }}" readonly>
                        <small class="text-muted">Unique organization identifier</small>
                    </div>

                    @foreach([
                        'industry' => ['Industry', 'Enter industry'],
                        'registration_number' => ['Registration Number', 'Enter registration number'],
                        'tax_number' => ['Tax / GST / VAT Number', 'Enter tax number']
                    ] as $field => $details)
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ $details[0] }}</label>
                            <input type="text" name="{{ $field }}"
                                class="form-control"
                                value="{{ $settings->$field }}"
                                placeholder="{{ $details[1] }}"
                                maxlength="{{ $field === 'industry' ? 150 : 100 }}">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Contact Information --}}
        <div class="card">
            <div class="card-header">
                <h5><i class="ti ti-address-book me-2"></i>Contact Information</h5>
                <p class="text-muted fs-13 mb-0 mt-1">Official company contact details</p>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Company Email</label>
                        <input type="email" name="contact_email" class="form-control"
                            value="{{ $settings->contact_email }}"
                            placeholder="info@example.com" maxlength="255">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Company Phone</label>
                        <input type="tel" name="contact_phone" class="form-control"
                            value="{{ $settings->contact_phone }}"
                            placeholder="Enter phone number" maxlength="30">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Website</label>
                        <input type="url" name="website" class="form-control"
                            value="{{ $settings->website }}"
                            placeholder="https://example.com" maxlength="255">
                    </div>

                    <div class="col-md-12">
                        <small class="text-muted">
                            These contact details are independent of your login credentials.
                        </small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Registered Address --}}
        <div class="card">
            <div class="card-header">
                <h5><i class="ti ti-map-pin me-2"></i>Registered Address</h5>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3"
                            maxlength="1000"
                            placeholder="Enter company address">{{ $settings->address }}</textarea>
                    </div>

                    @foreach([
                        'city' => 'City',
                        'state' => 'State / Province',
                        'country' => 'Country',
                        'postal_code' => 'Postal Code'
                    ] as $field => $label)
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ $label }}</label>
                            <input type="text" name="{{ $field }}"
                                class="form-control" value="{{ $settings->$field }}"
                                placeholder="Enter {{ strtolower($label) }}"
                                maxlength="{{ $field === 'postal_code' ? 20 : 100 }}">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Regional Settings --}}
        <div class="card">
            <div class="card-header">
                <h5><i class="ti ti-world me-2"></i>Regional Settings</h5>
                <p class="text-muted fs-13 mb-0 mt-1">
                    Configure preferences for attendance, payroll and reports
                </p>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Timezone <span class="text-danger">*</span>
                        </label>
                        <select name="timezone" class="form-select" required>
                            @foreach($timezones as $timezone)
                                <option value="{{ $timezone }}"
                                    @selected($settings->timezone === $timezone)>
                                    {{ str_replace('_', ' ', $timezone) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Currency <span class="text-danger">*</span>
                        </label>
                        <select name="currency" class="form-select" required>
                            @foreach($currencies as $code => $currency)
                                <option value="{{ $code }}"
                                    @selected($settings->currency === $code)>
                                    {{ $code }} - {{ $currency }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Date Format <span class="text-danger">*</span>
                        </label>
                        <select name="date_format" class="form-select" required>
                            @foreach($dateFormats as $format => $label)
                                <option value="{{ $format }}"
                                    @selected($settings->date_format === $format)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex align-items-center justify-content-end gap-2">
                <a href="{{ route('dashboard') }}" class="btn btn-light">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy me-1"></i>Save Changes
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('script')
<script>
$(function () {
    let savedLogo = {{ \Illuminate\Support\Js::from($logoUrl) }};
    let previewUrl = null;

    function renderLogo(url) {
        $('#companyLogoPreview')
            .attr('src', url || '')
            .toggleClass('d-none', !url);

        $('#companyLogoIcon').toggleClass('d-none', !!url);
    }

    function clearPreview() {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
    }

    $('#companyLogo').on('change', function () {
        clearPreview();

        const file = this.files[0];

        if (!file) {
            renderLogo($('#removeLogo').is(':checked') ? null : savedLogo);
            return;
        }

        const allowedTypes = [
            'image/jpeg', 'image/png', 'image/webp'
        ];

        if (!allowedTypes.includes(file.type) || file.size > 2 * 1024 * 1024) {
            HRO.toast('Please select a valid image below 2 MB.', 'warning');
            this.value = '';
            renderLogo($('#removeLogo').is(':checked') ? null : savedLogo);
            return;
        }

        $('#removeLogo').prop('checked', false);

        previewUrl = URL.createObjectURL(file);
        renderLogo(previewUrl);
    });

    $('#removeLogo').on('change', function () {
        if (this.checked) {
            clearPreview();
            $('#companyLogo').val('');
            renderLogo(null);
        } else {
            renderLogo(savedLogo);
        }
    });

    $('#companySettingsForm').on('submit', function (e) {
        e.preventDefault();

        HRO.submitForm(this, {
            loadingText: 'Saving Settings...',
            success: function (response) {
                clearPreview();

                savedLogo = response.logo_url;
                renderLogo(savedLogo);

                $('#companyLogo').val('');
                $('#removeLogo').prop('checked', false);
            }
        });
    });
});
</script>
@endsection