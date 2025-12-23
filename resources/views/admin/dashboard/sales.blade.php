@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{asset('plugins/src/apex/apexcharts.css')}}">
@vite(['resources/scss/light/assets/components/list-group.scss'])
@vite(['resources/scss/dark/assets/components/list-group.scss'])
@vite(['resources/scss/light/assets/dashboard/dash_2.scss'])
@vite(['resources/scss/dark/assets/dashboard/dash_2.scss'])
@endsection


@section('content')
<div class="row layout-top-spacing">
    
    {{-- Revenue Chart Widget --}}
    <div class="col-xl-8 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-chart-one">
            <div class="widget-heading">
                <h5 class="">{{ __('menu.revenue') }}</h5>
                <div class="task-action">
                    <div class="dropdown">
                        <a class="dropdown-toggle" href="#" role="button" id="renvenue" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                        </a>
                        <div class="dropdown-menu left" aria-labelledby="renvenue" style="will-change: transform;">
                            <a class="dropdown-item" href="javascript:void(0);">{{ __('menu.weekly') }}</a>
                            <a class="dropdown-item" href="javascript:void(0);">{{ __('menu.monthly') }}</a>
                            <a class="dropdown-item" href="javascript:void(0);">{{ __('menu.yearly') }}</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="widget-content">
                <div id="revenueMonthly"></div>
            </div>
        </div>
    </div>

    {{-- Sales by Category --}}
    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-chart-two">
            <div class="widget-heading">
                <h5 class="">{{ __('menu.sales_overview') }}</h5>
            </div>
            <div class="widget-content">
                <div id="chart-2" class=""></div>
            </div>
        </div>
    </div>

    {{-- Daily Sales --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
        <div class="widget-two">
            <div class="widget-content">
                <div class="w-numeric-value">
                    <div class="w-content">
                        <span class="w-value">{{ __('menu.daily_sales') }}</span>
                        <span class="w-numeric-title">{{ __('menu.check_reports') }}</span>
                    </div>
                    <div class="w-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    </div>
                </div>
                <div class="w-chart">
                    <div id="daily-sales"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary Widget --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
        <div class="widget widget-three">
            <div class="widget-heading">
                <h5 class="">{{ __('menu.summary') }}</h5>
            </div>
            <div class="widget-content">
                <div class="order-summary">
                    <div class="summary-list">
                        <div class="w-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-bag"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                        </div>
                        <div class="w-summary-details">
                            <div class="w-summary-info">
                                <h6>{{ __('menu.income') }}</h6>
                                <p class="summary-count">{{ __('menu.AED') }} {{ number_format($totalRevenue, 2) }}</p>
                            </div>
                            <div class="w-summary-stats">
                                <div class="progress"><div class="progress-bar bg-gradient-secondary" role="progressbar" style="width: 100%"></div></div>
                            </div>
                        </div>
                    </div>

                    <div class="summary-list">
                        <div class="w-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-tag"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7" y2="7"></line></svg>
                        </div>
                        <div class="w-summary-details">
                            <div class="w-summary-info">
                                <h6>{{ __('menu.net_profit') }}</h6>
                                <p class="summary-count">{{ __('menu.AED') }} {{ number_format($netProfit, 2) }}</p>
                            </div>
                            <div class="w-summary-stats">
                                <div class="progress"><div class="progress-bar bg-gradient-success" role="progressbar" style="width: 65%"></div></div>
                            </div>
                        </div>
                    </div>

                    <div class="summary-list">
                        <div class="w-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-credit-card"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                        </div>
                        <div class="w-summary-details">
                            <div class="w-summary-info">
                                <h6>{{ __('menu.tax_shipping') }}</h6>
                                <p class="summary-count">{{ __('menu.AED') }} {{ number_format($totalExpenses, 2) }}</p>
                            </div>
                            <div class="w-summary-stats">
                                <div class="progress"><div class="progress-bar bg-gradient-warning" role="progressbar" style="width: 80%"></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Orders Widget --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget-one widget">
            <div class="widget-content">
                <div class="w-numeric-value">
                    <div class="w-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-cart"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    </div>
                    <div class="w-content">
                        <span class="w-value">{{ $totalOrders }}</span>
                        <span class="w-numeric-title">{{ __('menu.total_orders') }}</span>
                    </div>
                </div>
                <div class="w-chart">
                    <div id="total-orders"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-activity-four">
            <div class="widget-heading">
                <h5 class="">{{ __('menu.recent_activities') }}</h5>
            </div>
            <div class="widget-content">
                <div class="mt-container-ra mx-auto">
                    <div class="timeline-line">
                        <div class="item-timeline timeline-primary">
                            <div class="t-dot"></div>
                            <div class="t-text">
                                <p><span>System</span> {{ __('menu.system_status_check') }}</p>
                                <span class="badge">{{ __('menu.running') }}</span>
                                <p class="t-time">Just Now</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- System Info --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-table-one">
            <div class="widget-heading">
                <h5 class="">{{ __('menu.system_info') }}</h5>
            </div>
            <div class="widget-content">
                <div class="transactions-list">
                    <div class="t-item">
                        <div class="t-company-name">
                            <div class="t-icon">
                                <div class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-server"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect><rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect><line x1="6" y1="6" x2="6" y2="6"></line><line x1="6" y1="18" x2="6" y2="18"></line></svg>
                                </div>
                            </div>
                            <div class="t-name">
                                <h4>{{ __('menu.server_status') }}</h4>
                                <p class="meta-date">{{ __('menu.online') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Orders Value --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-wallet-one">
            <div class="wallet-info text-center mb-3">
                <p class="wallet-title mb-3">{{ __('menu.total_orders_value') }}</p>
                <p class="total-amount mb-3">{{ __('menu.AED') }} {{ number_format($totalRevenue, 2) }}</p>
            </div>
        </div>
    </div>
    
    {{-- Recent Orders Table --}}
    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-table-two">
            <div class="widget-heading">
                <h5 class="">{{ __('menu.recent_orders') }}</h5>
            </div>
            <div class="widget-content">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><div class="th-content">{{ __('menu.customer') }}</div></th>
                                <th><div class="th-content">{{ __('menu.order_id') }}</div></th>
                                <th><div class="th-content th-heading">{{ __('menu.price') }}</div></th>
                                <th><div class="th-content">{{ __('menu.status') }}</div></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td>
                                    <div class="td-content customer-name">
                                        <img src="{{ Vite::asset('resources/images/profile-1.jpeg') }}" alt="avatar">
                                        <span>{{ $order->customer->name ?? __('menu.guest') }}</span>
                                    </div>
                                </td>
                                <td><div class="td-content product-invoice">#{{ $order->id }}</div></td>
                                <td><div class="td-content pricing"><span class="">{{ __('menu.AED') }} {{ number_format($order->grand_total, 2) }}</span></div></td>
                                <td>
                                    <div class="td-content">
                                        <span class="badge badge-{{ $order->status == 'completed' || $order->status == 'paid' ? 'success' : ($order->status == 'pending' ? 'warning' : 'primary') }}">
                                            {{ __('menu.' . $order->status) }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">{{ __('menu.no_recent_orders') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Top Selling Products --}}
    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-table-three">
            <div class="widget-heading">
                <h5 class="">{{ __('menu.top_selling_designs') }}</h5>
            </div>
            <div class="widget-content">
                <div class="table-responsive">
                    <table class="table table-scroll">
                        <thead>
                            <tr>
                                <th><div class="th-content">{{ __('menu.designs') }}</div></th>
                                <th><div class="th-content th-heading">{{ __('menu.price') }}</div></th>
                                <th><div class="th-content">{{ __('menu.sold') }}</div></th>
                                <th><div class="th-content">{{ __('menu.Action') }}</div></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topDesigns as $item)
                            <tr>
                                <td>
                                    <div class="td-content product-name">
                                        <img src="{{ $item->design->media->first()?->url ?? Vite::asset('resources/images/product-camera.jpg') }}" alt="product">
                                        <div class="align-self-center">
                                            <p class="prd-name">{{ $item->design->name ?? 'Unknown' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td><div class="td-content"><span class="pricing">{{ __('menu.AED') }} {{ number_format($item->design->total_price ?? 0, 2) }}</span></div></td>
                                <td><div class="td-content">{{ $item->total_sold }}</div></td>
                                <td>
                                    <div class="td-content">
                                        <a href="javascript:void(0);" class="text-primary">{{ __('menu.view') }}</a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">{{ __('menu.no_sales_data') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="{{asset('plugins/src/apex/apexcharts.min.js')}}"></script>
@vite(['resources/js/dashboard/dash_2.js'])
@endsection