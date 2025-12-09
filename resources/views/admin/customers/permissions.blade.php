@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{asset('plugins/src/table/datatable/datatables.css')}}">
@vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
@vite(['resources/scss/light/assets/apps/invoice-list.scss'])

@vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
@vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
<style>
    /* Custom enhancements for clarity and aesthetics */
    .permission-card {
        border: 1px solid #e0e6ed;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    .permission-card-header {
        padding: 15px 20px;
        background-color: #f8f8f8; /* Light background for header */
        border-bottom: 1px solid #e0e6ed;
        border-radius: 8px 8px 0 0;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .permission-card-body {
        padding: 20px;
    }
    .permission-group-title {
        font-weight: 600;
        color: #1e40af; /* A primary color */
    }
    .form-check-label {
        cursor: pointer;
        user-select: none;
    }
</style>


@endsection

@section('content')

<div class="container-xxl">
<div class="row">
<div class="col-12">
<div class="widget-content widget-content-area br-8 p-4">
<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
<h4 class="text-primary">
{{ __('menu.Edit Permissions') }} - <span class="text-dark">{{ $customer->profile?->name ?? $customer->phone }}</span>
</h4>
<a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
{{ __('menu.Back To Index') }}
</a>
</div>

            @if(session('success'))
                <div class="alert alert-success mt-3">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.customers.update_permissions', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

                @php
                    $groupedPermissions = $permissions->groupBy(function ($item) {
                        $parts = explode('_', $item->name);
                        return isset($parts[1]) ? ucfirst($parts[0]) : 'General';
                    });
                @endphp

                <div id="permissionsAccordion">
                    @forelse($groupedPermissions as $groupName => $groupPermissions)
                    <div class="permission-card" data-group="{{ $groupName }}">
                        <div class="permission-card-header" data-bs-toggle="collapse" data-bs-target="#collapse{{ $groupName }}" aria-expanded="true" aria-controls="collapse{{ $groupName }}">
                            <h5 class="mb-0 permission-group-title">{{ $groupName }} Permissions</h5>
                            <div class="form-check me-3">
                                <input class="form-check-input select-all-checkbox" type="checkbox" id="selectAll_{{ $groupName }}">
                                <label class="form-check-label" for="selectAll_{{ $groupName }}">
                                    {{ __('menu.Select All') }}
                                </label>
                            </div>
                        </div>

                        <div id="collapse{{ $groupName }}" class="collapse show" data-bs-parent="#permissionsAccordion">
                            <div class="permission-card-body">
                                <div class="row">
                                    @foreach($groupPermissions as $permission)
                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input permission-checkbox" type="checkbox"
                                                       name="permissions[]"
                                                       id="perm_{{ $permission->id }}"
                                                       value="{{ $permission->name }}"
                                                       data-group="{{ $groupName }}"
                                                       {{ in_array($permission->name, $customerPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="perm_{{ $permission->id }}">
                                                    {{ str_replace($groupName . '_', '', $permission->name) }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                        <div class="alert alert-info">{{ __('menu.No permissions found for the customer guard.') }}</div>
                    @endforelse
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-save me-1"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                        {{ __('menu.Save Changes') }}
                    </button>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">{{ __('menu.Cancel') }}</a>
                </div>
            </form>

        </div>
    </div>
</div>


</div>
@endsection

@section('scripts')

<script src="{{asset('plugins/src/global/vendors.min.js')}}"></script>
@vite(['resources/js/custom.js'])
<script src="{{asset('plugins/src/table/datatable/datatables.js')}}"></script>
<script src="{{asset('plugins/src/table/datatable/button-ext/dataTables.buttons.min.js')}}"></script>
@vite(['resources/js/apps/invoice-list.js'])

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.getElementById('permissionsAccordion').addEventListener('change', function(e) {
        const target = e.target;

        if (target.classList.contains('select-all-checkbox')) {
            const group = target.dataset.group;
            const checkboxes = document.querySelectorAll(`.permission-checkbox[data-group="${group}"]`);
            checkboxes.forEach(cb => cb.checked = target.checked);
            target.indeterminate = false;
        }

        // Individual permission toggled
        if (target.classList.contains('permission-checkbox')) {
            const group = target.dataset.group;
            const selectAll = document.getElementById(`selectAll_${group}`);
            const checkboxes = Array.from(document.querySelectorAll(`.permission-checkbox[data-group="${group}"]`));
            const checkedCount = checkboxes.filter(cb => cb.checked).length;
            if (selectAll) {
                selectAll.checked = (checkedCount === checkboxes.length);
                selectAll.indeterminate = (checkedCount > 0 && checkedCount < checkboxes.length);
            }
        }
    });

    // Initial sync
    document.querySelectorAll('.permission-card').forEach(function(card) {
        const group = card.getAttribute('data-group');
        const selectAll = document.getElementById(`selectAll_${group}`);
        const boxes = document.querySelectorAll(`.permission-checkbox[data-group="${group}"]`);
        if (boxes.length && selectAll) {
            const allChecked = Array.from(boxes).every(b => b.checked);
            const anyChecked = Array.from(boxes).some(b => b.checked);
            selectAll.checked = allChecked;
            selectAll.indeterminate = !allChecked && anyChecked;
        }
    });
});
</script>


@endsection