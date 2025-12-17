@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('plugins/src/table/datatable/datatables.css') }}">
@vite(['resources/scss/light/assets/apps/invoice-list.scss'])
@vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<style>
    /* توحيد الستايل مع صفحة المشرفين */
    .filter-bar {
        display: flex;
        gap: .75rem;
        align-items: center;
        flex-wrap: wrap;
        padding: .6rem;
        border-radius: .6rem;
        background: linear-gradient(180deg, #ffffff, #fbfbff);
        box-shadow: 0 8px 30px rgba(12,38,63,0.04);
        margin-bottom: 1rem;
    }
    .filter-item { flex: 1 1 200px; min-width: 160px; }
    .input-with-icon { position: relative; }
    .input-with-icon .search-icon {
        position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
        pointer-events: none; font-size: 14px; color: rgba(2,6,23,0.35);
    }
    .form-control, .form-select {
        border-radius: .45rem; height: 44px; border: 1px solid rgba(15, 23, 42, 0.06);
    }
    .input-with-icon .form-control { padding-left: 36px; }
    
    /* توحيد الشارات (Badges) */
    .badge { border-radius: .5rem; padding: .3rem .5rem; font-size: .8125rem; }
    .badge-light-warning { background: #fff7ec; color: #e2a03f; border: 1px solid rgba(226,160,63,0.08); }
    .badge-light-info { background: #f2f8ff; color: #2196f3; border: 1px solid rgba(33,150,243,0.08); }
    .badge-light-primary { background: #eef2ff; color: #4361ee; border: 1px solid rgba(67,97,238,0.08); }
    .badge-light-success { background: #ecfbf3; color: #00ab55; border: 1px solid rgba(0,171,85,0.08); }
    .badge-light-danger { background: #fff5f5; color: #e7515a; border: 1px solid rgba(231,81,90,0.08); }
    .badge-light-secondary { background: #f1f2f3; color: #888ea8; border: 1px solid rgba(136,142,168,0.08); }
    .badge-light-purple { background: #f6f2ff; color: #805dca; border: 1px solid rgba(128,93,202,0.08); }

    /* تأثيرات الجدول */
    .table-hover tbody tr {
        transition: transform .12s ease, box-shadow .12s ease, background-color .12s ease;
    }
    .table-hover tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        background-color: #fbfbff;
        z-index: 5;
    }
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
                
                {{-- شريط الفلترة الموحد --}}
                <form action="{{ route('admin.orders.index') }}" method="GET" id="filterForm">
                    <div class="filter-bar">
                        <div class="filter-item input-with-icon">
                            <span class="search-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            </span>
                            <input type="text" name="search" class="form-control" placeholder="{{ __('menu.Search Order, Name, Phone...') }}" value="{{ request('search') }}">
                        </div>

                        <div class="filter-item">
                            <select name="status" class="form-select" onchange="this.form.submit()">
                                <option value="">{{ __('menu.All Statuses') }}</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary">{{ __('menu.Filter') }}</button>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">{{ __('menu.Reset') }}</a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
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
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-dark">{{ $order->customer->profile->name ?? __('menu.Unknown') }}</span>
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
                                    <span class="badge {{ $badgeClass }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td>{{ $order->created_at->format('Y/m/d H:i') }}</td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{$order->id}}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal text-muted"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{$order->id}}">
                                            <a class="dropdown-item" href="{{ route('admin.orders.show', $order->id) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye me-2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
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

                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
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
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.AOS) AOS.init({ duration: 600, easing: 'ease-out-cubic', once: true, offset: 50 });
        
        document.querySelectorAll('.fade-in').forEach((el, idx) => {
            setTimeout(() => el.classList.add('show'), 80 * (idx + 1));
        });
    });
</script>
@endsection




{{-- @extends('layouts.app')


@section('styles')
<link rel="stylesheet" href="{{asset('plugins/src/table/datatable/datatables.css')}}">
@vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
@vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
<style>
    .badge-pending {
        background-color: #e2a03f;
        color: #fff;
    }

    .badge-processing {
        background-color: #2196f3;
        color: #fff;
    }

    .badge-shipped {
        background-color: #4361ee;
        color: #fff;
    }

    .badge-completed {
        background-color: #00ab55;
        color: #fff;
    }

    .badge-cancelled {
        background-color: #e7515a;
        color: #fff;
    }

    .badge-refunded {
        background-color: #805dca;
        color: #fff;
    }

</style>
@endsection

@section('content')
<div class="row layout-top-spacing">
    <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-8">
            <div class="widget-content widget-content-area br-8 mb-4">
                <form action="{{ route('admin.orders.index') }}" method="GET">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>{{ __('menu.Search') }}</label>
                            <input type="text" name="search" class="form-control" placeholder="رقم الطلب، اسم العميل، الهاتف..." value="{{ request('search') }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>{{ __('menu.Status') }}</label>
                            <select name="status" class="form-select">
                                <option value="">{{ __('menu.All') }}</option>
                              @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">{{ __('menu.Filter') }}</button>
                        </div>

                        <div class="col-md-2 mb-3 d-flex align-items-end">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary w-100">{{ __('menu.Cancel') }}</a>
                        </div>
                    </div>
                </form>
            </div>
            <table id="order-list" class="table dt-table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>{{ __('menu.Order ID') }}</th>
                        <th>{{ __('menu.Customer') }}</th>
                        <th>{{ __('menu.Items') }}</th>
                        <th>{{ __('menu.Total') }}</th>
                        <th>{{ __('menu.Status') }}</th>
                        <th>{{ __('menu.Date') }}</th>
                        <th class="no-content text-center">{{ __('menu.Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order->id) }}" class="fw-bold">#{{ $order->id }}</a></td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-bold">{{ $order->customer->profile->name ?? __('menu.Unknown') }}</span>
                                <span class="text-muted small">{{ $order->customer->phone }}</span>
                            </div>
                        </td>
                        <td>{{ $order->items_count }}</td>
                        <td>{{ number_format($order->grand_total, 2) }}</td>
                        <td>
                            @php
                            $badgeClass = match($order->status) {
                            'pending' => 'badge-pending',
                            'processing' => 'badge-processing',
                            'shipped' => 'badge-shipped',
                            'completed' => 'badge-completed',
                            'cancelled' => 'badge-cancelled',
                            'refunded' => 'badge-refunded',
                            default => 'badge-secondary'
                            };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td>{{ $order->created_at->format('Y/m/d H:i') }}</td>
                        <td class="text-center">
                            <div class="dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{$order->id}}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                                        <circle cx="12" cy="12" r="1"></circle>
                                        <circle cx="19" cy="12" r="1"></circle>
                                        <circle cx="5" cy="12" r="1"></circle>
                                    </svg>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{$order->id}}">
                                    <a class="dropdown-item" href="{{ route('admin.orders.show', $order->id) }}">{{ __('menu.View Details') }}</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script type="module" src="{{asset('plugins/src/global/vendors.min.js')}}"></script>
<script type="module" src="{{asset('plugins/src/table/datatable/datatables.js')}}"></script>
<script type="module">
    let orderList = $('#order-list').DataTable({
        "dom": "<'table-responsive'tr>", 
        "paging": false,      
        "searching": false, 
        "info": false,        
        "stripeClasses": [],
        "order": [],      
    });
</script>
</table>

<div class="mt-4">
    {{ $orders->appends(request()->query())->links('pagination::bootstrap-5') }}
</div>
@endsection --}}
