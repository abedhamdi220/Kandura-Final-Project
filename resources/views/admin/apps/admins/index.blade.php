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
<div class="layout-px-spacing admins-page">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('menu.Admin Management') }}</h4>
        <div class="d-flex gap-2">
            @can('create', App\Models\Admin::class)
            <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">{{ __('menu.add_new_admin') }}</a>
            @endcan
        </div>
    </div>

    <div class="row layout-top-spacing">
        <div class="col-12">
            <div class="widget-content widget-content-area br-6">

                <form method="GET" id="filterForm" class="mb-3">
                  <div class="filter-bar d-flex flex-wrap gap-2 align-items-center">
                    {{-- Search Input --}}
                    <div class="filter-item input-with-icon flex-grow-1" style="min-width: 200px;">
                      <span class="search-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                      </span>
                      <input type="search" name="q" class="form-control filter-input" value="{{ request('q') }}" placeholder="{{ __('menu.Search') }}">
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

                    {{-- Per Page --}}
                    <div class="filter-item" style="flex: 0 0 100px;">
                      <select name="perPage" id="perPageSelect" class="form-select filter-select">
                        @foreach([7, 20, 50, 100] as $n)
                          <option value="{{ $n }}" {{ (int)request('perPage', 7) === $n ? 'selected' : '' }}>
                            {{ $n }} {{ __('menu.results') }}
                          </option>
                        @endforeach
                      </select>
                    </div>

                    <div class="d-flex gap-2 align-items-center">
                      <button class="btn btn-outline-primary filter-btn" type="submit">{{ __('menu.Filter') }}</button>
                      <a href="{{ route('admin.admins.index') }}" class="btn btn-outline-secondary filter-btn" title="{{ __('menu.Reset') }}">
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
                                <th>{{ __('menu.Name') }}</th>
                                <th>{{ __('menu.Status') }}</th>
                                <th>{{ __('menu.Roles') }}</th> <!-- عمود الأدوار -->
                                <th>{{ __('menu.Permissions Count') }}</th> <!-- عمود عدد الصلاحيات -->
                                <th>{{ __('menu.Date') }}</th>
                                <th class="text-center">{{ __('menu.Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($admins as $admin)
                            <tr data-aos="fade-up" class="fade-in">
                                <td>{{ $loop->iteration + ($admins->currentPage() - 1) * $admins->perPage() }}</td>
                                <td class="d-flex align-items-center gap-2">
                                    <div class="usr-img-frame me-2 rounded-circle">
                                        @php
                                            $avatarUrl = $admin->profile->avatarUrl ?? Vite::asset('resources/images/profile-12.jpeg');
                                        @endphp
                                        <img alt="avatar" class="img-fluid rounded-circle" src="{{ $avatarUrl }}" style="width:36px;height:36px;">
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold">{{ optional($admin->profile)->name ?? $admin->email ?? 'N/A' }}</span>
                                        <small class="text-muted">ID: {{ $admin->id }}</small>
                                    </div>
                                </td>
                                <td>
                                    @if(optional($admin->profile)->is_active ?? true)
                                        <span class="badge badge-light-success">{{ __('menu.active') }}</span>
                                    @else
                                        <span class="badge badge-light-warning">{{ __('menu.inactive') }}</span>
                                    @endif
                                </td>

                                {{-- Roles Column --}}
                                <td>
                                    @if($admin->roles->isNotEmpty())
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($admin->roles as $role)
                                                <span class="badge badge-light-danger mb-1">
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
                                        // حساب إجمالي الصلاحيات (الدور + المباشرة)
                                        $totalPerms = $admin->getAllPermissions()->count();
                                        $directPerms = $admin->permissions->count();
                                    @endphp

                                    @if($totalPerms > 0)
                                        <div class="d-flex flex-column">
                                            <span class="badge badge-light-info mb-1">
                                                {{ $totalPerms }} {{ __('menu.Total') }}
                                            </span>
                                            @if($directPerms > 0)
                                                <small class="text-muted" style="font-size: 10px;">
                                                    ({{ $directPerms }} {{ __('menu.Direct') }})
                                                </small>
                                            @endif
                                        </div>
                                    @else
                                        <span class="badge badge-light-secondary">{{ __('menu.No Access') }}</span>
                                    @endif
                                </td>

                                <td>{{ optional($admin->created_at)->format('d M') }}</td>

                                <td class="text-center">
                                    <div class="dropdown">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{ $admin->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                        </a>

                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{ $admin->id }}">
                                            <a class="dropdown-item" href="{{ route('admin.admins.permissions.edit', $admin->id) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-lock me-2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                                {{ __('menu.Permissions') }}
                                            </a>

                                            <a class="dropdown-item" href="{{ route('admin.admins.edit', $admin->id) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit me-2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                                {{ __('menu.edit') }}
                                            </a>

                                            <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST" class="delete-admin m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash me-2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                                    {{ __('menu.Delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">{{ __('menu.No data available in table') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2 px-3 pb-3">
                  <div class="small text-muted">
                    @if($admins->total() > 0)
                        @php
                        $from = ($admins->currentPage() - 1) * $admins->perPage() + 1;
                        $to = min($admins->currentPage() * $admins->perPage(), $admins->total());
                        @endphp
                        {{ __('menu.Showing') }} <strong>{{ $from }}</strong> {{ __('menu.to') }} <strong>{{ $to }}</strong> {{ __('menu.of') }} <strong>{{ $admins->total() }}</strong>
                    @endif
                  </div>

                  <div>
                    {{ $admins->withQueryString()->links('pagination::bootstrap-5') }}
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
        success: @json(session('success')),
        error: @json(session('error'))
    };
</script>
@vite(['resources/js/pages/customer-list.js'])
@endsection
