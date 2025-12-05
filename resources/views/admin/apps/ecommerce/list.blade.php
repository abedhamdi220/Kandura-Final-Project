@extends('layouts.app')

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
@endsection
