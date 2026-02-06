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
            <div class="widget-content widget-content-area br-8">

                {{-- Unified Filter Form (Matched with Invoice List) --}}
                <form method="GET" action="{{ request()->url() }}" id="filterForm" class="mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2 filter-bar">

                        {{-- Search Input --}}
                        <div class="filter-item input-with-icon flex-grow-1" style="min-width: 220px;">
                            <span class="search-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            </span>
                            <input type="search" name="q" class="form-control filter-input" placeholder="{{ __('menu.Search Customers or Address...') }}" value="{{ request('q') }}">
                        </div>

                        {{-- City Filter --}}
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

                        {{-- Per Page (Optional - Added for consistency) --}}
                        <div class="filter-item">
                            <select name="perPage" class="form-select filter-select" onchange="this.form.submit()">
                                @foreach([10, 25, 50, 100] as $n)
                                    <option value="{{ $n }}" {{ request('perPage') == $n ? 'selected' : '' }}>{{ $n }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Buttons --}}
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
                                $profile = $customer?->profile;
                                $imgSrc = ($profile && $profile->avatar_url)
                                ? $profile->avatar_url
                                : "https://ui-avatars.com/api/?name=" . urlencode($profile->name ?? 'User');
                            @endphp
                            <tr class="fade-in" data-aos="fade-up">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="usr-img-frame me-2">
                                            <img src="{{ $imgSrc }}" width="40" height="40" class="rounded-circle" alt="avatar" style="object-fit: cover;">
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold">{{ $profile->name ?? 'N/A' }}</span>
                                            <small class="text-muted">ID: #{{ $customer->id ?? '0' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-light-info">{{ $address->city->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 250px;" title="{{ $address->street }}">
                                        {{ $address->street }}
                                    </div>
                                    @if($address->details)
                                    <small class="text-muted d-block">{{ $address->details }}</small>
                                    @endif
                                </td>
                                <td>{{ $customer->phone ?? 'N/A' }}</td>
                                <td class="text-center">
                                    @if($address->is_default)
                                    <span class="badge badge-light-success">{{ __('menu.Default') }}</span>
                                    @else
                                    <span class="badge badge-light-secondary">{{ __('menu.secondary') }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center p-5 text-muted">
                                    <i class="flaticon-search-1 d-block mb-2"></i>
                                    {{ __('menu.No addresses found.') }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2 px-3 pb-3">
                    <div class="small text-muted">
                        @if($addresses->total() > 0)
                           {{ __('menu.Showing') }} {{ $addresses->firstItem() }} {{ __('menu.to') }} {{ $addresses->lastItem() }} {{ __('menu.of') }} {{ $addresses->total() }}
                        @endif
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

    document.addEventListener('DOMContentLoaded', function() {
        AOS.init();

        // Auto-submit search with delay (Matches invoice behavior)
        const searchInput = document.querySelector('input[name="q"]');
        if (searchInput) {
            let timer;
            searchInput.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    document.getElementById('filterForm').submit();
                }, 700);
            });
        }
    });
</script>

@vite(['resources/js/pages/customer-list.js'])
@endsection
