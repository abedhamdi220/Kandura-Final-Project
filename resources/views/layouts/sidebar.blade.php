{{-- @extends('layouts.app') --}}
{{-- @section('sidebar') --}}
<div class="sidebar-wrapper sidebar-theme">

    <nav id="sidebar">

        <div class="navbar-nav theme-brand flex-row text-center">
            <div class="nav-logo">
                <div class="nav-item theme-logo">
                    <a href="{{ route('dashboard.analytics') }}">
                        {{-- تم تحديث مسار الشعار الجديد --}}
                        {{-- بما أن الشعار الجديد له خلفية ملونة خاصة به، يمكن استخدامه للوضع الداكن والفاتح معاً --}}
                        <img src="{{ Vite::asset('resources/images/Gemini_Generated_Image_rfuyndrfuyndrfuy.ico') }}" class="logo-light navbar-logo-g" alt="logo">
                        <img src="{{ Vite::asset('resources/images/Gemini_Generated_Image_rfuyndrfuyndrfuy.ico') }}" class="logo-dark navbar-logo-g" alt="logo">
                    </a>
                </div>
                <div class="nav-item theme-text">
                    <a href="{{ route('dashboard.analytics') }}" class="nav-link"> {{ __('menu.kandura') }} </a>
                </div>
            </div>
            <div class="nav-item sidebar-toggle">
                <div class="btn-toggle sidebarCollapse">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevrons-left">
                        <polyline points="11 17 6 12 11 7"></polyline>
                        <polyline points="18 17 13 12 18 7"></polyline>
                    </svg>
                </div>
            </div>
        </div>

        <div class="shadow-bottom"></div>
        <ul class="list-unstyled menu-categories" id="accordionExample">

            {{-- ================= DASHBOARD ================= --}}
            {{-- Check if user can view ANY dashboard page --}}
            @canany(['dashboard.view_analytics', 'dashboard.view_sales'])
            <li class="menu {{ Request::routeIs('dashboard.*') || ($catName ?? '') === 'dashboard' ? 'active' : '' }}">
                <a href="#dashboard" data-bs-toggle="dropdown" aria-expanded="{{ Request::routeIs('dashboard.*') || ($catName ?? '') === 'dashboard' ? 'true' : 'false' }}" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span> {{ __('menu.dashboard') }}</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>
                <ul class="collapse submenu list-unstyled" id="dashboard" data-bs-parent="#accordionExample">
                    @can('dashboard.view_analytics')
                    <li class="{{ Request::routeIs('dashboard.analytics') ? 'active' : '' }}">
                        <a href="{{ route('dashboard.analytics') }}"> {{ __('menu.analytics') }} </a>
                    </li>
                    @endcan
                    @can('dashboard.view_sales')
                    <li class="{{ Request::routeIs('dashboard.sales') ? 'active' : '' }}">
                        <a href="{{ route('dashboard.sales') }}"> {{ __('menu.sales') }}</a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            {{-- ================= COMMERCE SECTION ================= --}}
            @canany(['orders.view', 'invoices.view', 'coupons.view', 'designs.view', 'design-options.view'])
            <li class="menu menu-heading">
                <div class="heading">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    <span>{{ __('menu.commerce') ?? 'التجارة والمبيعات' }}</span>
                </div>
            </li>
            @endcanany

            {{-- Sales & Orders Group --}}
            @canany(['orders.view', 'invoices.view', 'coupons.view'])
            <li class="menu {{ Request::routeIs('admin.orders.*') || Request::routeIs('admin.invoices.*') || Request::routeIs('admin.coupons.*') ? 'active' : '' }}">
                <a href="#salesGroup" data-bs-toggle="dropdown" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-bag">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                        <span>{{ __('menu.sales_finance') ?? 'المبيعات والمالية' }}</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>
                <ul class="dropdown-menu submenu list-unstyled" id="salesGroup" data-bs-parent="#accordionExample">
                    {{-- Orders --}}
                    @can('orders.view')
                    <li class="{{ Request::routeIs('admin.orders.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.orders.index') }}"> {{ __('menu.orders') }} </a>
                    </li>
                    @endcan
                    
                    {{-- Invoices --}}
                    @can('invoices.view')
                    <li class="{{ Request::routeIs('admin.invoices.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.invoices.index') }}"> {{ __('menu.invoices') ?? 'الفواتير' }} </a>
                    </li>
                    @endcan

                    {{-- Coupons --}}
                    @can('coupons.view')
                    <li class="{{ Request::routeIs('admin.coupons.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.coupons.index') }}"> {{ __('menu.coupons') ?? 'الكوبونات' }} </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            {{-- Products & Designs Group --}}
            @canany(['designs.view', 'design-options.view'])
            <li class="menu {{ Request::routeIs('admin.designs.*') || Request::routeIs('admin.design-options.*') ? 'active' : '' }}">
                <a href="#catalogGroup" data-bs-toggle="dropdown" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-pen-tool">
                            <path d="M12 19l7-7 3 3-7 7-3-3z"></path>
                            <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path>
                            <path d="M2 2l7.586 7.586"></path>
                            <circle cx="11" cy="11" r="2"></circle>
                        </svg>
                        <span>{{ __('menu.design_studio') ?? 'استوديو التصميم' }}</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>
                <ul class="dropdown-menu submenu list-unstyled" id="catalogGroup" data-bs-parent="#accordionExample">
                    @can('designs.view')
                    <li class="{{ Request::routeIs('admin.designs.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.designs.index') }}"> {{ __('menu.designs_list') ?? 'قائمة التصاميم' }} </a>
                    </li>
                    @endcan
                    @can('design-options.view')
                    <li class="{{ Request::routeIs('admin.design-options.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.design-options.index') }}"> {{ __('menu.options') ?? 'خيارات التصميم' }} </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            {{-- ================= USER MANAGEMENT ================= --}}
            @canany(['customers.view', 'admins.view', 'addresses.view', 'wallets.view'])
            <li class="menu menu-heading">
                <div class="heading">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    <span>{{ __('menu.crm_users') ?? 'العلاقات والعملاء' }}</span>
                </div>
            </li>
            @endcanany

            {{-- Admins - Usually restricted to Super Admin or high privilege --}}
            @can('admins.view')
            <li class="menu {{ Request::routeIs('admin.admins.*') ? 'active' : '' }}">
                <a href="{{ route('admin.admins.index') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shield">
                            <path d="M12 2l7 4v6c0 5-3.8 9.7-7 10-3.2-.3-7-5-7-10V6l7-4z"></path>
                        </svg>
                        <span>{{ __('menu.admins') }}</span>
                    </div>
                </a>
            </li>
            @endcan

            @can('customers.view')
            <li class="menu {{ Request::routeIs('admin.customers.*') ? 'active' : '' }}">
                <a href="{{ route('admin.customers.index') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>{{ __('menu.customers') }}</span>
                    </div>
                </a>
            </li>
            @endcan

            @can('addresses.view')
            <li class="menu {{ Request::routeIs('admin.addresses.*') ? 'active' : '' }}">
                <a href="{{ route('admin.addresses.index') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-map-pin">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <span>{{ __('menu.addresses') }}</span>
                    </div>
                </a>
            </li>
            @endcan

            @can('wallets.view')
            <li class="menu {{ Request::routeIs('admin.wallet.*') ? 'active' : '' }}">
                <a href="{{ route('admin.wallet.index') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-credit-card">
                            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                            <line x1="1" y1="10" x2="23" y2="10"></line>
                        </svg>
                        <span>{{ __('menu.Wallets') }}</span>
                    </div>
                </a>
            </li>
            @endcan

            {{-- ================= SETTINGS ================= --}}
            <li class="menu menu-heading">
                <div class="heading">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    <span>{{ __('menu.configuration') ?? 'الإعدادات' }}</span>
                </div>
            </li>

            {{-- Account Settings (Common for everyone) --}}
            <li class="menu {{ ($catName ?? '') === 'user' ? 'active' : '' }}">
                <a href="#users" data-bs-toggle="dropdown" aria-expanded="{{ ($catName ?? '') === 'user' ? 'true' : 'false' }}" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-settings">
                           <circle cx="12" cy="12" r="3"></circle>
                           <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                        </svg>
                        <span>{{ __('menu.account_settings') }}</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>

                <ul class="dropdown-menu submenu list-unstyled" id="users" data-bs-parent="#accordionExample">
                    <li class="{{ Route::currentRouteName() == 'user.profile' ? 'active' : '' }}">
                        <a href="{{ route('user.profile') }}"> {{ __('menu.profile') }}</a>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'user.accountSetting' ? 'active' : '' }}">
                        <a href="{{ route('user.accountSetting') }}"> {{ __('menu.edit_account') ?? 'تعديل الحساب' }} </a>
                    </li>
                </ul>
            </li>

        </ul>

    </nav>

</div>