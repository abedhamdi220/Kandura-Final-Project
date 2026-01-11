@extends('layouts.app')

@section('styles')
@vite(['resources/scss/light/assets/apps/invoice-list.scss'])
@vite(['resources/scss/dark/assets/apps/invoice-list.scss'])

@vite(['resources/scss/light/assets/pages/customer-list.scss'])
@vite(['resources/scss/dark/assets/pages/customer-list.scss'])

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
@endsection

@section('content')
<div class="layout-px-spacing">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('menu.addresses') }}</h4>
    </div>

    <div class="row layout-top-spacing">
        <div class="col-12">
            <div class="widget-content widget-content-area br-6">

                {{-- Unified Filter Bar (Moved inside Widget) --}}
                <form method="GET" action="{{ request()->url() }}" class="mb-3">
                    <div class="filter-bar">
                        <div class="filter-item input-with-icon">
                            <span class="search-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </span>
                            <input type="text" name="q" class="form-control filter-input" placeholder="{{ __('menu.Search Customers or Address...') }}" value="{{ request('q') }}">
                        </div>

                        <div class="filter-item">
                            <select name="city" class="form-select filter-select" onchange="this.form.submit()">
                                <option value="">{{ __('menu.All Cities') }}</option>
                                @foreach($cities as $city)
                                <option value="{{ $city->id }}" {{ ($filters['city'] ?? '') == $city->id ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary filter-btn">{{ __('menu.Filter') }}</button>
                            <a href="{{ request()->url() }}" class="btn btn-outline-secondary filter-btn">{{ __('menu.Reset') }}</a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('menu.Customer') }}</th>
                                <th>{{ __('menu.City') }}</th>
                                <th>{{ __('menu.Street Address') }}</th>
                                <th>{{ __('menu.Phone') }}</th>
                                <th>{{ __('menu.Is_Default') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($addresses as $address)
                            @php
                            $customer = $address->customer;
                            $profile = $customer ? $customer->profile : null;
                            $name = $profile->name ?? ($customer->name ?? 'Unknown');
                            $imgSrc = ($profile && $profile->profile_image) ? asset('storage/' . $profile->profile_image) : Vite::asset('resources/images/profile-7.jpeg');
                            @endphp
                            <tr data-aos="fade-up" class="fade-in">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="usr-img-frame me-2">
                                            <img src="{{ $imgSrc }}" alt="avatar" class="img-fluid rounded-circle" onerror="this.src='{{ Vite::asset('resources/images/profile-7.jpeg') }}'">
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-dark">{{ $name }}</span>
                                            <span class="text-muted small">ID: #{{ $customer->id ?? '0' }}</span>
                                            <span class="text-muted small">{{ $address->details ?? 'Customer' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-light-info">{{ $address->city->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div style="max-width: 250px;" class="text-truncate text-dark" title="{{ $address->street }}">
                                        {{ $address->street ?? 'No Street Info' }}
                                    </div>
                                    <small class="text-muted d-block">{{ $address->details }}</small>
                                </td>
                                <td><span class="text-muted">{{ $customer->phone ?? 'N/A' }}</span></td>
                                <td>
                                    @if($address->is_default)
                                    <span class="badge badge-light-success">
                                        <i class="ph ph-check-circle me-1"></i> {{ __('menu.Default') }}
                                    </span>
                                    @else
                                    <span class="badge badge-light-secondary text-muted">
                                        {{ __('menu.secondary') }}
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <span class="text-muted">{{ __('menu.No addresses found.') }}</span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2 px-3 pb-3">
                    <div class="small text-muted">
                        {{ __('menu.showing details') }}
                    </div>
                    <div>
                        {{ $addresses->appends(request()->query())->links('pagination::bootstrap-5') }}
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