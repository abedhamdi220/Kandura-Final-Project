@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{asset('plugins/src/table/datatable/datatables.css')}}">
@vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
@vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
@vite(['resources/scss/light/assets/apps/permissions.scss'])
@vite(['resources/scss/dark/assets/apps/permissions-dark.scss'])

{{-- استدعاء ملف الـ SCSS المشترك الجديد للصلاحيات --}}
@vite(['resources/scss/assets/custom/permissions-custom.scss'])
@endsection

@section('content')

<div class="container-xxl layout-spacing layout-top-spacing">
    
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="text-primary fw-bold mb-1">
                {{ __('menu.Edit Permissions') }}
            </h3>
            <p class="text-muted mb-0">
                إدارة الصلاحيات للمستخدم: <span class="fw-bold" style="color: var(--perm-text-main, #3b3f5c);">{{ $customer->profile?->name ?? $customer->phone }}</span>
            </p>
        </div>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary btn-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            {{ __('menu.Back To Index') }}
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4 shadow-sm border-0">{{ session('success') }}</div>
    @endif

    <div class="widget-content widget-content-area border-0 p-0 bg-transparent shadow-none">
        
        <form action="{{ route('admin.customers.update_permissions', $customer->id) }}" method="POST" id="permissionsForm">
            @csrf
            @method('PUT')

            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="search-container">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="search-icon feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input type="text" id="permissionSearch" class="search-input" placeholder="ابحث عن صلاحية (مثال: orders, view)...">
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <button type="button" class="btn btn-light-primary w-100 h-100" id="btnToggleAllGlobal">
                        <span id="globalToggleText">تحديد الكل</span>
                    </button>
                </div>
            </div>

            @php
                $groupedPermissions = $permissions->groupBy(function ($item) {
                    $parts = explode('.', $item->name);
                    return isset($parts[0]) ? ucfirst($parts[0]) : 'General';
                });
            @endphp

            <div class="row" id="permissionsGrid">
                @forelse($groupedPermissions as $groupName => $groupPermissions)
                    <div class="col-xl-4 col-lg-6 col-md-6 mb-4 permission-group-wrapper" data-group-name="{{ strtolower($groupName) }}">
                        <div class="permission-group-card">
                            
                            <div class="group-header">
                                <div class="d-flex align-items-center">
                                    <h5 class="group-title">
                                        {{ $groupName }}
                                        <span class="badge-count">{{ count($groupPermissions) }}</span>
                                    </h5>
                                </div>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input select-all-group" type="checkbox" id="selectAll_{{ $groupName }}" data-target-group="{{ $groupName }}">
                                    <label class="form-check-label small text-muted" for="selectAll_{{ $groupName }}">الكل</label>
                                </div>
                            </div>

                            <div class="group-body">
                                <div class="d-flex flex-column">
                                    @foreach($groupPermissions as $permission)
                                        @php
                                            $displayName = str_replace([$groupName . '.', '.', '-', '_'], ['', ' ', ' ', ' '], $permission->name);
                                            $displayName = ucfirst(trim($displayName));
                                        @endphp
                                        <div class="custom-switch permission-item" data-perm-name="{{ strtolower($permission->name) }} {{ strtolower($displayName) }}">
                                            <div class="form-check form-switch w-100 m-0">
                                                <input class="form-check-input permission-checkbox" 
                                                       type="checkbox"
                                                       name="permissions[]"
                                                       id="perm_{{ $permission->id }}"
                                                       value="{{ $permission->name }}"
                                                       data-group="{{ $groupName }}"
                                                       {{ in_array($permission->name, $customerPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label permission-label w-100" for="perm_{{ $permission->id }}">
                                                    {{ $displayName }}
                                                    <br>
                                                    <small class="text-muted" style="font-size: 0.75rem;">{{ $permission->name }}</small>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-warning text-center" role="alert">
                            {{ __('menu.No permissions found for the customer guard.') }}
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="fixed-bottom p-3 shadow-lg d-flex justify-content-end align-items-center permission-footer" style="z-index: 1030; left: 255px;"> 
                <div class="container-fluid d-flex justify-content-end gap-2">
                    <span class="text-muted align-self-center me-3 d-none d-md-block">تأكد من مراجعة الصلاحيات قبل الحفظ</span>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
                        {{ __('menu.Cancel') }}
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-save me-1"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                        {{ __('menu.Save Changes') }}
                    </button>
                </div>
            </div>
            
            <div style="height: 80px;"></div>

        </form>
    </div>
</div>

@endsection

@section('scripts')
<script src="{{asset('plugins/src/global/vendors.min.js')}}"></script>
@vite(['resources/js/custom.js'])
{{-- استدعاء ملف الـ JS المشترك الجديد --}}
@vite(['resources/js/apps/permissions-custom.js'])
@endsection