@extends('layouts.app')

@section('styles')
    @vite(['resources/scss/light/assets/apps/permissions.scss'])
    @vite(['resources/scss/dark/assets/apps/permissions-dark.scss'])

    @vite(['resources/scss/assets/custom/permissions-custom.scss'])

@endsection

@section('content')
<div class="container-xxl layout-spacing layout-top-spacing">


    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-primary">{{ __('menu.Admin Permissions') }}</h3>
            <p class="text-muted mb-0">
                {{ __('menu.Editing') }}: <span class="fw-bold text-dark">{{ $admin->name }}</span>
                <span class="badge badge-light-danger ms-2">{{ __('menu.admin') }}</span>
            </p>
        </div>
        <a href="{{ route('admin.admins.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i data-feather="arrow-left" class="me-1"></i> {{ __('menu.Back') }}
        </a>
    </div>

    <!-- Admin Form -->
    <form action="{{ route('admin.admins.permissions.update', $admin->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- 1. Admin Roles Section --}}
        @if($roles->isNotEmpty())
        <div class="card shadow-sm border-0 mb-4 rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold d-flex align-items-center">
                    <i data-feather="shield" class="text-danger me-2"></i> {{ __('menu.Admin Roles') }}
                </h5>
            </div>
            <div class="card-body bg-light-subtle">
                <div class="row g-3">
                    @foreach($roles as $role)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <label class="cursor-pointer w-100 h-100 position-relative">
                                <input class="form-check-input role-checkbox d-none"
                                       type="checkbox"
                                       name="roles[]"
                                       value="{{ $role->name }}"
                                       data-role-permissions='{{ json_encode($role->permissions->pluck("name")) }}'
                                       {{ in_array($role->name, $currentRoles) ? 'checked' : '' }}>
                                <div class="role-card p-3 border rounded-3 bg-white h-100 d-flex align-items-center shadow-sm">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="role-icon"><i data-feather="check-circle" class="text-muted"></i></div>
                                        <div>
                                            <span class="fw-bold d-block role-name text-dark">{{ ucwords(str_replace('_', ' ', $role->name)) }}</span>
                                            <span class="text-muted small">{{ $role->permissions->count() }} Perms</span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- 2. Controls Toolbar with Counter --}}
        <div class="sticky-controls p-3 mb-4 d-flex flex-wrap gap-3 justify-content-between align-items-center z-3">
            <div class="d-flex align-items-center gap-3 flex-grow-1">
                <div class="position-relative" style="min-width: 250px;">
                    <input type="text" id="permissionSearch" class="form-control ps-5" placeholder="{{ __('menu.Search permissions...') }}">
                    <i data-feather="search" class="position-absolute top-50 translate-middle-y ms-3 text-muted" style="left:0"></i>
                </div>

                {{-- العداد الجديد --}}
                <div class="badge bg-primary fs-6 py-2 px-3 shadow-sm d-flex align-items-center gap-2">
                    <span>{{ __('menu.Total Active') }}:</span>
                    <span id="totalActivePermissions" class="fw-bold bg-white text-primary px-2 rounded">0</span>
                </div>
            </div>

            <button type="button" class="btn btn-sm btn-light-primary" id="btnToggleAllGlobal"
                    data-text-select="{{ __('menu.Select All') }}" data-text-deselect="{{ __('menu.Deselect All') }}">
                {{ __('menu.Select All') }}
            </button>
        </div>

        {{-- 3. Permissions Grid --}}
        @php
            $grouped = $permissions->groupBy(function($p){ return explode('.', $p->name)[0] ?? 'General'; });
        @endphp

        <div class="row" id="permissionsGrid">
            @foreach($grouped as $groupName => $perms)
                <div class="col-xl-4 col-lg-6 mb-4 permission-group-wrapper">
                    <div class="permission-group-card">
                        <div class="group-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold">{{ ucfirst($groupName) }}</h6>
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input select-all-group" type="checkbox" data-group="{{ $groupName }}">
                            </div>
                        </div>
                        <div class="p-3">
                            @foreach($perms as $perm)
                                <div class="permission-item" data-perm-name="{{ $perm->name }}">
                                    <div class="d-flex align-items-center flex-grow-1">
                                        <div class="state-icon-wrapper"></div> <!-- JS fills this -->
                                        <div>
                                            <span class="d-block perm-text fw-bold text-dark">{{ ucwords(str_replace(['.','_'], ' ', $perm->name)) }}</span>
                                            <span class="small text-muted">{{ $perm->name }}</span>
                                        </div>
                                    </div>
                                    <input class="form-check-input permission-checkbox d-none"
                                           type="checkbox"
                                           name="permissions[]"
                                           value="{{ $perm->name }}"
                                           data-group="{{ $groupName }}"
                                           {{ in_array($perm->name, $currentPermissions) ? 'checked' : '' }}>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Footer --}}
        <div class="fixed-bottom p-3 permission-footer d-flex justify-content-end gap-2 container-fluid">
            <a href="{{ route('admin.admins.index') }}" class="btn btn-light">{{ __('menu.Cancel') }}</a>
            <button type="submit" class="btn btn-primary px-5 rounded-pill">{{ __('menu.Save Admin Permissions') }}</button>
        </div>
        <div style="height: 80px;"></div>
    </form>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/permissions-custom.js') }}"></script>
@endsection
