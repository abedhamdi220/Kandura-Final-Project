@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('plugins/src/table/datatable/datatables.css') }}">
@vite(['resources/scss/light/assets/apps/invoice-list.scss'])
@vite(['resources/scss/dark/assets/apps/invoice-list.scss'])

{{-- إضافة ملفات الـ Customer List لتوحيد التصميم --}}
@vite(['resources/scss/light/assets/pages/customer-list.scss'])
@vite(['resources/scss/dark/assets/pages/customer-list.scss'])

<style>

</style>
@endsection

@section('content')
<!-- add the admins-page class here so CSS is scoped -->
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
                
                {{-- Unified Filter Bar --}}
                <form method="GET" id="filterForm" class="mb-3">
                  <div class="filter-bar">
                    <div class="filter-item input-with-icon">
                      <span class="search-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                      </span>
                      <input type="search" name="q" class="form-control filter-input" value="{{ request('q') }}" placeholder="{{ __('menu.Search') }}">
                    </div>

                    <div class="filter-item" style="flex: 0 0 120px;">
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
                      <a href="{{ route('admin.admins.index') }}" class="btn btn-outline-secondary filter-btn" title="{{ __('Reset') }}">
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
                                <th>{{ __('menu.Admin Id') }}</th>
                                <th>{{ __('menu.Name') }}</th>
                                <th>{{ __('menu.Email') }}</th>
                                <th>{{ __('menu.Status') }}</th>
                                <th>{{ __('menu.Roles') }}</th>
                                <th>{{ __('menu.Date') }}</th>
                                <th class="action-column">{{ __('menu.Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($admins as $admin)
                            <tr data-aos="fade-up" class="fade-in">
                                <td>{{ $loop->iteration + ($admins->currentPage() - 1) * $admins->perPage() }}</td>
                                <td>{{ $admin->id }}</td>
                                <td class="d-flex align-items-center gap-2">
                                    <div class="usr-img-frame me-2 rounded-circle">
                                        @php
                                            $avatarUrl = optional(optional($admin->media)->first())->getUrl() ?? Vite::asset('resources/images/profile-12.jpeg');
                                        @endphp
                                        <img alt="avatar" class="img-fluid rounded-circle" src="{{ $avatarUrl }}" style="width:36px;height:36px;">
                                    </div>
                                    <div>{{ optional($admin->profile)->name ?? $admin->email ?? 'N/A' }}</div>
                                </td>
                                <td>{{ $admin->email ?? '-' }}</td>
                                <td>
                                    @if(optional($admin->profile)->is_active ?? true)
                                        <span class="badge badge-light-success">{{ __('menu.active') }}</span>
                                    @else
                                        <span class="badge badge-light-warning">{{ __('menu.inactive') }}</span>
                                    @endif
                                </td>
                                <td><span class="badge badge-light-info">{{ $admin->getRoleNames()->count() }}</span></td>
                                <td>{{ optional($admin->created_at)->format('d M') }}</td>

                                {{-- Action dropdown --}}
                                <td class="action-column">
                                    <div class="dropdown">
                                        {{-- تم إضافة data-bs-boundary="viewport" --}}
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="actionsDropdown{{ $admin->id }}" data-bs-toggle="dropdown" aria-expanded="false" title="{{ __('menu.Actions') }}" data-bs-boundary="viewport">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                                                <circle cx="12" cy="12" r="1"></circle>
                                                <circle cx="19" cy="12" r="1"></circle>
                                                <circle cx="5" cy="12" r="1"></circle>
                                            </svg>
                                        </button>

                                        <ul class="dropdown-menu" aria-labelledby="actionsDropdown{{ $admin->id }}">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.admins.edit', $admin->id) }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit">
                                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                    </svg>
                                                    {{ __('menu.edit') }}
                                                </a>
                                            </li>

                                            <li>
                                                <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST" class="delete-admin m-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash">
                                                            <polyline points="3 6 5 6 21 6"></polyline>
                                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                        </svg>
                                                        {{ __('menu.Delete') }}
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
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

                {{-- Unified Pagination Info --}}
                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2 px-3 pb-3">
                  <div class="small text-muted">
                    @if($admins->total() > 0)
                        @php
                        $from = ($admins->currentPage() - 1) * $admins->perPage() + 1;
                        $to = min($admins->currentPage() * $admins->perPage(), $admins->total());
                        @endphp
                        {{ __('menu.Showing') }} <strong>{{ $from }}</strong> {{ __('to') }} <strong>{{ $to }}</strong> {{ __('of') }} <strong>{{ $admins->total() }}</strong>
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