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
                <h5 class="">Revenue</h5>
                <div class="task-action">
                    <div class="dropdown">
                        <a class="dropdown-toggle" href="#" role="button" id="renvenue" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                        </a>
                        <div class="dropdown-menu left" aria-labelledby="renvenue" style="will-change: transform;">
                            <a class="dropdown-item" href="javascript:void(0);">Weekly</a>
                            <a class="dropdown-item" href="javascript:void(0);">Monthly</a>
                            <a class="dropdown-item" href="javascript:void(0);">Yearly</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="widget-content">
                {{-- Placeholder for chart - requires JS data injection --}}
                <div id="revenueMonthly"></div>
            </div>
        </div>
    </div>

    {{-- Sales by Category (Can be Sizes or Types) --}}
    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-chart-two">
            <div class="widget-heading">
                <h5 class="">Sales Overview</h5>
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
                        <span class="w-value">Daily sales</span>
                        <span class="w-numeric-title">Check reports for details.</span>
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

    {{-- Summary Widget (Income, Profit, Expenses) --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
        <div class="widget widget-three">
            <div class="widget-heading">
                <h5 class="">Summary</h5>
            </div>
            <div class="widget-content">

                <div class="order-summary">

                    <div class="summary-list">
                        <div class="w-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-bag"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                        </div>
                        <div class="w-summary-details">
                            <div class="w-summary-info">
                                <h6>Income</h6>
                                <p class="summary-count">${{ number_format($totalRevenue, 2) }}</p>
                            </div>
                            <div class="w-summary-stats">
                                <div class="progress">
                                    <div class="progress-bar bg-gradient-secondary" role="progressbar" style="width: 100%" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="summary-list">
                        <div class="w-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-tag"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7" y2="7"></line></svg>
                        </div>
                        <div class="w-summary-details">
                            <div class="w-summary-info">
                                <h6>Net Profit (Est.)</h6>
                                <p class="summary-count">${{ number_format($netProfit, 2) }}</p>
                            </div>
                            <div class="w-summary-stats">
                                <div class="progress">
                                    <div class="progress-bar bg-gradient-success" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="summary-list">
                        <div class="w-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-credit-card"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                        </div>
                        <div class="w-summary-details">
                            <div class="w-summary-info">
                                <h6>Tax & Shipping</h6>
                                <p class="summary-count">${{ number_format($totalExpenses, 2) }}</p>
                            </div>
                            <div class="w-summary-stats">
                                <div class="progress">
                                    <div class="progress-bar bg-gradient-warning" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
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
                        <span class="w-numeric-title">Total Orders</span>
                    </div>
                </div>
                <div class="w-chart">
                    <div id="total-orders"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Activities (Placeholder) --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-activity-four">
            <div class="widget-heading">
                <h5 class="">Recent Activities</h5>
            </div>
            <div class="widget-content">
                <div class="mt-container-ra mx-auto">
                    <div class="timeline-line">
                        {{-- Static placeholders for activities as no general activity model was provided --}}
                        <div class="item-timeline timeline-primary">
                            <div class="t-dot"></div>
                            <div class="t-text">
                                <p><span>System</span> Status Check</p>
                                <span class="badge">Running</span>
                                <p class="t-time">Just Now</p>
                            </div>
                        </div>
                        {{-- Add more dynamic activities here if Activity Log model exists --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Transactions (Optional - can be Wallet transactions) --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-table-one">
            <div class="widget-heading">
                <h5 class="">System Info</h5>
            </div>
            <div class="widget-content">
                <div class="transactions-list">
                    {{-- Placeholder content --}}
                    <div class="t-item">
                        <div class="t-company-name">
                            <div class="t-icon">
                                <div class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-server"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect><rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect><line x1="6" y1="6" x2="6" y2="6"></line><line x1="6" y1="18" x2="6" y2="18"></line></svg>
                                </div>
                            </div>
                            <div class="t-name">
                                <h4>Server Status</h4>
                                <p class="meta-date">Online</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Wallet Balance (Optional) --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-wallet-one">
            <div class="wallet-info text-center mb-3">
                <p class="wallet-title mb-3">Total Orders Value</p>
                <p class="total-amount mb-3">${{ number_format($totalRevenue, 2) }}</p>
            </div>
        </div>
    </div>
    
    {{-- Recent Orders Table (Dynamic) --}}
    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-table-two">
            <div class="widget-heading">
                <h5 class="">Recent Orders</h5>
            </div>
            <div class="widget-content">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><div class="th-content">Customer</div></th>
                                <th><div class="th-content">Order ID</div></th>
                                <th><div class="th-content th-heading">Price</div></th>
                                <th><div class="th-content">Status</div></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td>
                                    <div class="td-content customer-name">
                                        {{-- Fallback image logic --}}
                                        <img src="{{ Vite::asset('resources/images/profile-1.jpeg') }}" alt="avatar">
                                        <span>{{ $order->customer->name ?? 'Guest' }}</span>
                                    </div>
                                </td>
                                <td><div class="td-content product-invoice">#{{ $order->id }}</div></td>
                                <td><div class="td-content pricing"><span class="">${{ number_format($order->grand_total, 2) }}</span></div></td>
                                <td>
                                    <div class="td-content">
                                        <span class="badge badge-{{ $order->status == 'completed' || $order->status == 'paid' ? 'success' : ($order->status == 'pending' ? 'warning' : 'primary') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No recent orders found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Top Selling Products (Dynamic) --}}
    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-table-three">
            <div class="widget-heading">
                <h5 class="">Top Selling Designs</h5>
            </div>
            <div class="widget-content">
                <div class="table-responsive">
                    <table class="table table-scroll">
                        <thead>
                            <tr>
                                <th><div class="th-content">Design</div></th>
                                <th><div class="th-content th-heading">Price</div></th>
                                <th><div class="th-content">Sold</div></th>
                                <th><div class="th-content">Action</div></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topDesigns as $item)
                            <tr>
                                <td>
                                    <div class="td-content product-name">
                                        {{-- Check for media or use placeholder --}}
                                        <img src="{{ $item->design->media->first()?->url ?? Vite::asset('resources/images/product-camera.jpg') }}" alt="product">
                                        <div class="align-self-center">
                                            <p class="prd-name">{{ $item->design->name ?? 'Unknown Design' }}</p>
                                            <p class="prd-category text-primary">Size: {{ $item->design->size_id ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td><div class="td-content"><span class="pricing">${{ number_format($item->design->total_price ?? 0, 2) }}</span></div></td>
                                <td><div class="td-content">{{ $item->total_sold }}</div></td>
                                <td>
                                    <div class="td-content">
                                        <a href="javascript:void(0);" class="text-primary">View</a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No sales data yet.</td>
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