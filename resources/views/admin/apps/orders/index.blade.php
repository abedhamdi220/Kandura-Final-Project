@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('plugins/src/table/datatable/datatables.css') }}">
@vite(['resources/scss/light/assets/apps/invoice-list.scss'])
@vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
@vite(['resources/scss/light/assets/pages/customer-list.scss'])
@vite(['resources/scss/dark/assets/pages/customer-list.scss'])
<style>

</style>
@endsection

@section('content')
<div class="layout-px-spacing">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('menu.Orders Management') }}</h4>
    </div>

    <div class="row layout-top-spacing">
        <div class="col-12">
            <div class="widget-content widget-content-area br-6">

                {{-- Unified Filter Bar --}}
                <form action="{{ route('admin.orders.index') }}" method="GET" id="filterForm" class="mb-3">
                    <div class="filter-bar">
                        <div class="filter-item input-with-icon">
                            <span class="search-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </span>
                            <input type="text" name="search" class="form-control filter-input" placeholder="{{ __('menu.Search Order, Name, Phone...') }}" value="{{ request('search') }}">
                        </div>

                        <div class="filter-item">
                            <select name="status" class="form-select filter-select" onchange="this.form.submit()">
                                <option value="">{{ __('menu.All Statuses') }}</option>
                                @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary filter-btn">{{ __('menu.Filter') }}</button>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary filter-btn">{{ __('menu.Reset') }}</a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('menu.Order Number') }}</th>
                                <th>{{ __('menu.Order ID') }}</th>
                                <th>{{ __('menu.Customer') }}</th>
                                <th>{{ __('menu.Items') }}</th>
                                <th>{{ __('menu.Total') }}</th>
                                <th>{{ __('menu.Status') }}</th>
                                <th>{{ __('menu.Date') }}</th>
                                <th class="text-center">{{ __('menu.Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr data-aos="fade-up" class="fade-in">
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="fw-bold text-primary">#{{ $order->id }}</a>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="fw-bold text-primary">{{ $order->formatted_order_number }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold">{{ $order->customer->profile->name ?? __('menu.Unknown') }}</span>
                                            <span class="text-muted small">{{ $order->customer->phone }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge badge-light-secondary">{{ $order->items_count }}</span></td>
                                <td><span class="fw-bold">{{ number_format($order->grand_total, 2) }}</span></td>
                                <td>
                                    @php
                                    $badgeClass = match($order->status) {
                                    'pending' => 'badge-light-warning',
                                    'processing' => 'badge-light-info',
                                    'shipped' => 'badge-light-primary',
                                    'completed' => 'badge-light-success',
                                    'cancelled' => 'badge-light-danger',
                                    'refunded' => 'badge-light-purple',
                                    default => 'badge-light-secondary'
                                    };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $order->status }}</span>
                                </td>
                                <td>{{ $order->created_at->format('Y/m/d H:i') }}</td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{$order->id}}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal text-muted">
                                                <circle cx="12" cy="12" r="1"></circle>
                                                <circle cx="19" cy="12" r="1"></circle>
                                                <circle cx="5" cy="12" r="1"></circle>
                                            </svg>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{$order->id}}">
                                            <a class="dropdown-item" href="{{ route('admin.orders.show', $order->id) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye me-2">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                </svg>
                                                {{ __('menu.View Details') }}
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2 px-3 pb-3">
                    <div class="small text-muted">
                        {{ __('menu.Showing results') }}
                    </div>
                    <div>
                        {{ $orders->appends(request()->query())->links('pagination::bootstrap-5') }}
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