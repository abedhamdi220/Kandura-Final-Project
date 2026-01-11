@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{asset('plugins/src/apex/apexcharts.css')}}">
@vite(['resources/scss/light/assets/dashboard/dash_1.scss'])
@vite(['resources/scss/dark/assets/dashboard/dash_1.scss'])
@endsection

@section('content')
<div class="row layout-top-spacing">

    {{-- Statistics Widget --}}
    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-six">
            <div class="widget-heading">
                <h6 class="">{{ __('menu.statistics') }}</h6>
                <div class="task-action">
                    <div class="dropdown">
                        <a class="dropdown-toggle" href="#" role="button" id="statistics" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                        </a>
                        <div class="dropdown-menu left" aria-labelledby="statistics" style="will-change: transform;">
                            <a class="dropdown-item" href="javascript:void(0);">{{ __('menu.view') }}</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-chart">
                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title">{{ __('menu.total_customers') }}</p>
                        <p class="w-stats">{{ number_format($totalCustomers) }}</p>
                    </div>
                    <div class="w-chart-render-one">
                        <div id="total-users"></div>
                    </div>
                </div>

                <div class="w-chart-section">
                    <div class="w-detail">
                        <p class="w-title">{{ __('menu.new_customers_7d') }}</p>
                        <p class="w-stats">{{ number_format($newCustomers) }}</p>
                    </div>
                    <div class="w-chart-render-one">
                        <div id="paid-visits"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Active Designs Widget --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-card-four">
            <div class="widget-content">
                <div class="w-header">
                    <div class="w-info">
                        <h6 class="value">{{ __('menu.active_designs') }}</h6>
                    </div>
                </div>

                <div class="w-content">
                    <div class="w-info">
                        <p class="value">{{ $activeDesignsCount }} <span>{{ __('menu.designs_unit') }}</span></p>
                    </div>
                </div>

                <div class="w-progress-stats">                              
                    <div class="progress">
                        <div class="progress-bar bg-gradient-secondary" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="">
                        <div class="w-icon">
                            <p>{{ __('menu.active') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Total User Balance Widget --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-card-five">
            <div class="widget-content">
                <div class="account-box">
                    <div class="info-box">
                        <div class="icon">
                            <span>
                                <img src="{{Vite::asset('resources/images/money-bag.png')}}" alt="money-bag">
                            </span>
                        </div>
                        <div class="balance-info">
                            <h6>{{ __('menu.total_users_balance') }}</h6>
                            <p>{{ __('menu.AED') }} {{ number_format($totalUserBalance, 2) }}</p>
                        </div>
                    </div>

                    <div class="card-bottom-section">
                        <div><span class="badge badge-light-success">{{ __('menu.wallet_funds') }}</span></div>
                        <a href="javascript:void(0);" class="">{{ __('menu.view_report') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Unique Visitors Chart --}}
    <div class="col-xl-9 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-chart-three">
            <div class="widget-heading">
                <div class="">
                    <h5 class="">{{ __('menu.unique_visitors') }}</h5>
                </div>
            </div>
            <div class="widget-content">
                <div id="uniqueVisits"></div>
            </div>
        </div>
    </div>

    {{-- Activity Log (Wallet Transactions) --}}
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-activity-five">
            <div class="widget-heading">
                <h5 class="">{{ __('menu.wallet_activity') }}</h5>
            </div>

            <div class="widget-content">
                <div class="w-shadow-top"></div>
                <div class="mt-container mx-auto">
                    <div class="timeline-line">
                        @forelse($transactions as $txn)
                        <div class="item-timeline timeline-new">
                            <div class="t-dot">
                                {{-- FIX: Use ->value for comparison --}}
                                <div class="t-{{ $txn->type->value == 'deposit' ? 'success' : ($txn->type->value == 'withdraw' ? 'danger' : 'secondary') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                </div>
                            </div>
                            <div class="t-content">
                                <div class="t-uppercontent">
                                    {{-- FIX: Use ->value for translation key concatenation --}}
                                    <h5>{{ __('menu.' . $txn->type->value) }} : <span>{{ __('menu.AED') }} {{ number_format($txn->amount, 2) }}</span></h5>
                                </div>
                                <p>{{ $txn->created_at->format('d M, H:i') }} - {{ $txn->wallet->customer->profile->name ?? __('menu.user') }}</p>
                            </div>
                        </div>
                        @empty
                        <div class="item-timeline timeline-new">
                            <p class="p-3">{{ __('menu.no_recent_transactions') }}</p>
                        </div>
                        @endforelse
                    </div>                                      
                </div>
                <div class="w-shadow-bottom"></div>
            </div>
        </div>
    </div>

    {{-- Visitors by Browser --}}
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget-four">
            <div class="widget-heading">
                <h5 class="">{{ __('menu.visitors_by_browser') }}</h5>
            </div>
            <div class="widget-content">
                <div class="vistorsBrowser">
                    <div class="browser-list">
                        <div class="w-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chrome"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="4"></circle><line x1="21.17" y1="8" x2="12" y2="8"></line><line x1="3.95" y1="6.06" x2="8.54" y2="14"></line><line x1="10.88" y1="21.94" x2="15.46" y2="14"></line></svg>
                        </div>
                        <div class="w-browser-details">
                            <div class="w-browser-info">
                                <h6>Chrome</h6>
                                <p class="browser-count">65%</p>
                            </div>
                            <div class="w-browser-stats">
                                <div class="progress">
                                    <div class="progress-bar bg-gradient-primary" role="progressbar" style="width: 65%" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{asset('plugins/src/apex/apexcharts.min.js')}}"></script>
@vite(['resources/js/dashboard/dash_1.js'])
<script type="module" src="{{ asset('assets/js/firebase-handler.js') }}"></script>
@endsection