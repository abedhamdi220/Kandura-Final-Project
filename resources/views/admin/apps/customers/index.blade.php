@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('plugins/src/table/datatable/datatables.css') }}">
@vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
@vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
@vite(['resources/scss/light/assets/apps/invoice-list.scss'])
@vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
@vite(['resources/scss/light/assets/pages/customer-list.scss'])
@vite(['resources/scss/dark/assets/pages/customer-list.scss'])
@endsection

@section('content')
<div class="layout-px-spacing">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('menu.Customer Management') }}</h4>
    </div>

    <div class="row layout-top-spacing">
        <div class="col-12">
            <div class="widget-content widget-content-area br-6">

                <form method="GET" id="filterForm" class="mb-3">
                    <div class="filter-bar d-flex flex-wrap gap-2 align-items-center">
                        {{-- Search Input --}}
                        <div class="filter-item input-with-icon flex-grow-1" style="min-width: 200px;">
                            <span class="search-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </span>
                            <input type="search" name="q" class="form-control filter-input" value="{{ request('q') }}" placeholder="{{ __('menu.Search') }} (ID, Name, Phone...)">
                        </div>

                         {{-- Role Filter --}}
                        <div class="filter-item" style="min-width: 150px;">
                            <select name="role" class="form-select filter-select">
                                <option value="">{{ __('menu.All Roles') }}</option>
                                @foreach($roles as $roleName)
                                    <option value="{{ $roleName }}" {{ request('role') == $roleName ? 'selected' : '' }}>
                                        {{ ucwords(str_replace('_', ' ', $roleName)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Permission Filter --}}
                        <div class="filter-item" style="min-width: 150px;">
                            <select name="permission" class="form-select filter-select">
                                <option value="">{{ __('menu.All Permissions') }}</option>
                                @foreach($permissions as $permName)
                                    <option value="{{ $permName }}" {{ request('permission') == $permName ? 'selected' : '' }}>
                                        {{ ucwords(str_replace(['_', '.'], ' ', $permName)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-item" style="flex:0 0 100px;">
                            <select name="perPage" id="perPageSelect" class="form-select filter-select">
                                @foreach([7, 10, 20, 50, 100] as $n)
                                <option value="{{ $n }}" {{ (int)request('perPage', 10) === $n ? 'selected' : '' }}>
                                    {{ $n }} {{ __('menu.results') }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div style="display:flex;gap:.5rem;">
                            <button class="btn btn-outline-primary filter-btn" type="submit">{{ __('menu.Filter') }}</button>
                            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary filter-btn" title="{{ __('menu.Reset') }}">
                                {{ __('menu.Reset') }}
                            </a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('menu.Record no.') }}</th>
                                <th>{{ __('menu.Customer Id') }}</th>
                                <th>{{ __('menu.Name') }}</th>
                                <th>{{ __('menu.Roles') }}</th>
                                <th>{{ __('menu.Permissions Count') }}</th>
                                <th>{{ __('menu.Date') }}</th>
                                <th class="text-center">{{ __('menu.Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                            <tr data-aos="fade-up" class="fade-in">
                                <td>{{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}</td>
                                <td>
                                    <span class="fw-bold text-primary">#{{ $customer->id }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="usr-img-frame me-2 rounded-circle">
                                            @php
                                            $avatarUrl = $customer->profile->avatarUrl ?? Vite::asset('resources/images/profile-12.jpeg');
                                            @endphp
                                            <img alt="avatar" class="img-fluid rounded-circle" src="{{ $avatarUrl }}">
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-dark">{{ $customer->profile?->name ?? __('menu.Unknown') }}</span>
                                            <small class="text-muted">{{ $customer->phone ?? $customer->email ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>

                                {{-- Roles Column --}}
                                <td>
                                    @if($customer->roles->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($customer->roles as $role)
                                        <span class="badge badge-light-primary mb-1">
                                            {{ ucwords(str_replace('_', ' ', $role->name)) }}
                                        </span>
                                        @endforeach
                                    </div>
                                    @else
                                    <span class="text-muted small">-</span>
                                    @endif
                                </td>

                                {{-- Permissions Count Column --}}
                                <td>
                                    @php
                                    $totalPerms = $customer->getAllPermissions()->count();
                                    $directPerms = $customer->permissions->count();
                                    @endphp

                                    @if($totalPerms > 0)
                                    <div class="d-flex flex-column">
                                        <span class="badge badge-light-success mb-1">
                                            {{ $totalPerms }} {{ __('menu.Total') }}
                                        </span>
                                        @if($directPerms > 0)
                                        <small class="text-muted" style="font-size: 10px;">
                                            ({{ $directPerms }} {{ __('menu.Direct') }})
                                        </small>
                                        @endif
                                    </div>
                                    @else
                                    <span class="badge badge-light-secondary">{{ __('menu.0 Permissions') }}</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="text-muted">{{ optional($customer->created_at)->format('d M, Y') }}</span>
                                </td>

                                <td class="text-center">
                                    <div class="dropdown">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{ $customer->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                                                <circle cx="12" cy="12" r="1"></circle>
                                                <circle cx="19" cy="12" r="1"></circle>
                                                <circle cx="5" cy="12" r="1"></circle>
                                            </svg>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{ $customer->id }}">
                                            <a class="dropdown-item" href="{{ route('admin.customers.edit_permissions', $customer->id) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shield me-2">
                                                    <path d="M12 2l6 3v5c0 5-3.58 9.74-6 12-2.42-2.26-6-7-6-12V5l6-3z"></path>
                                                </svg>
                                                {{ __('menu.Permissions') }}
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="feather feather-inbox text-muted mb-2">
                                            <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                                            <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                                        </svg>
                                        <span class="text-muted">{{ __('menu.No data available in table') }}</span>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                    <div class="small text-muted">
                        @if($customers->total() > 0)
                        @php
                        $from = ($customers->currentPage() - 1) * $customers->perPage() + 1;
                        $to = min($customers->currentPage() * $customers->perPage(), $customers->total());
                        @endphp
                        {{ __('menu.Showing') }} <strong>{{ $from }}</strong> {{ __('menu.to') }} <strong>{{ $to }}</strong> {{ __('menu.of') }} <strong>{{ $customers->total() }}</strong>
                        @endif
                    </div>

                    <div>
                        {{ $customers->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script type="module" src="{{ asset('plugins/src/global/vendors.min.js') }}"></script>
<script type="module" src="{{ asset('plugins/src/table/datatable/datatables.js') }}"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    window.laravelData = {
        success: @json(session('success'))
        , error: @json(session('error'))
    };

</script>

@vite(['resources/js/pages/customer-list.js'])
@endsection
