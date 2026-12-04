@extends('modules.common.template')

@section('title')
    <title>Dashboard | HRorbit</title>
@endsection

@section('content')
<div class="content">
    <div class="page-header mb-3">
        <h4>Dashboard</h4>
        <p class="text-muted">Welcome to HRorbit</p>
    </div>

    <div class="card border-0">
        <div class="card-body d-flex align-items-center">
            <span class="avatar avatar-xl flex-shrink-0">
                <img src="{{ $admin->profile_image }}" class="rounded-circle" alt="Profile">
            </span>
            <div class="ms-3">
                <h3 class="mb-2">Welcome Back, {{ $admin->name }}</h3>
                <p class="mb-0">{{ $admin->role_name }}</p>
            </div>
        </div>
    </div>

    <div class="row">
        @foreach($stats as $key => $value)
            <div class="col-xl-3 col-md-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <span class="avatar rounded-circle bg-primary mb-2">
                            <i class="ti ti-chart-bar fs-16"></i>
                        </span>
                        <h6 class="fs-13 fw-medium text-default mb-1">
                            {{ ucfirst($key) }}
                        </h6>
                        <h3>{{ $value }}</h3>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection