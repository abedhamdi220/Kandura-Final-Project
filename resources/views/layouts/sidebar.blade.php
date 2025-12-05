{{-- @extends('layouts.app') --}}

{{-- @section('sidebar') --}}
<div class="sidebar-wrapper sidebar-theme">

    <nav id="sidebar">

        <div class="navbar-nav theme-brand flex-row  text-center">
            <div class="nav-logo">
                <div class="nav-item theme-logo">
                    <a href="{{getRouterValue()}}dashboard/analytics">
                        <img src="{{Vite::asset('resources/images/logo.svg')}}" class="logo-light navbar-logo-g" alt="logo">
                        <img src="{{Vite::asset('resources/images/logo.svg')}}" class="logo-dark navbar-logo-g" alt="logo">
                    </a>
                </div>
                <div class="nav-item theme-text">
                    <a href="{{getRouterValue()}}dashboard/analytics" class="nav-link"> {{ __('menu.kandura') }} </a>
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
            <li class="menu {{ ($catName === 'dashboard') ? 'active' : '' }}">
                <a href="#dashboard" data-bs-toggle="collapse" aria-expanded="{{ ($catName === 'dashboard') ? 'true' : 'false' }}" class="dropdown-toggle">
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
                <ul class="collapse submenu list-unstyled {{ ($catName === 'dashboard') ? 'show' : '' }} " id="dashboard" data-bs-parent="#accordionExample">
                    <li class="{{ Request::routeIs('analytics') ? 'active' : '' }}">
                        <a href="{{getRouterValue()}}dashboard/analytics"> {{ __('menu.analytics') }} </a>
                    </li>
                    <li class="{{ Request::routeIs('sales') ? 'active' : '' }}">
                        <a href="{{getRouterValue()}}dashboard/sales"> {{ __('menu.sales') }}</a>
                    </li>
                </ul>
            </li>

            <li class="menu menu-heading">
                <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg><span>{{ __('menu.applications') }}</span></div>
            </li>


            <li class="menu {{ ($catName === 'designs') ? 'active' : '' }}">
                <a href="#designs" data-bs-toggle="collapse" aria-expanded="{{ ($catName === 'designs') ? 'true' : 'false' }}" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-image">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                        <span>{{ __('menu.designs') }}</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>


                <ul class="collapse submenu list-unstyled {{ ($catName === 'designs') ? 'show' : '' }}" id="designs" data-bs-parent="#accordionExample">
                    <li class="{{ Request::routeIs('admin.designs.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.designs.index') }}"> {{ __('menu.list') }} </a>
                    </li>

                </ul>
            </li>
            <li class="menu {{ ($catName === 'design-options') ? 'active' : '' }}">
                <a href="#designOptions" data-bs-toggle="collapse" aria-expanded="{{ ($catName === 'design-options') ? 'true' : 'false' }}" class="dropdown-toggle">
                    <div class="">

                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-sliders">
                            <line x1="4" y1="21" x2="4" y2="14"></line>
                            <line x1="4" y1="10" x2="4" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12" y2="3"></line>
                            <line x1="20" y1="21" x2="20" y2="16"></line>
                            <line x1="20" y1="12" x2="20" y2="3"></line>
                        </svg>
                        <span>{{ __('menu.design_options') }}</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>
                <ul class="collapse submenu list-unstyled {{ ($catName === 'design-options') ? 'show' : '' }}" id="designOptions" data-bs-parent="#accordionExample">
                    <li class="{{ Request::routeIs('admin.design-options.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.design-options.index') }}"> {{ __('menu.index') }} </a>
                    </li>
                    <li class="{{ Request::routeIs('admin.design-options.create') ? 'active' : '' }}">
                        <a href="{{ route('admin.design-options.create') }}"> {{ __('menu.create') }} </a>
                    </li>

                    @if(isset($currentDesignOptionId))
                    <li class="{{ Request::routeIs('admin.design-options.edit') ? 'active' : '' }}">
                        <a href="{{ route('admin.design-options.edit', $currentDesignOptionId) }}"> {{ __('menu.edit') }}</a>
                    </li>
                    @endif
                </ul>
            </li>
            {{-- Orders Menu --}}
            <li class="menu {{ ($catName === 'orders') ? 'active' : '' }}">
                <a href="#orders" data-bs-toggle="collapse" aria-expanded="{{ ($catName === 'orders') ? 'true' : 'false' }}" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-cart">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <span>{{ __('menu.orders') }}</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>
                <ul class="collapse submenu list-unstyled {{ ($catName === 'orders') ? 'show' : '' }}" id="orders" data-bs-parent="#accordionExample">
                    <li class="{{ Request::routeIs('admin.orders.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.orders.index') }}"> {{ __('menu.list') }} </a>
                    </li>
                </ul>
            </li>
            {{-- admins menu --}}
            <li class="menu {{ ($catName === 'admins') ? 'active' : '' }}">
                <a href="#admins" data-bs-toggle="collapse" aria-expanded="{{ ($catName === 'admins') ? 'true' : 'false' }}" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shield">
                            <path d="M12 2l7 4v6c0 5-3.8 9.7-7 10-3.2-.3-7-5-7-10V6l7-4z"></path>
                        </svg>
                        <span>{{ __('menu.admins') }}</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>

                <ul class="collapse submenu list-unstyled {{ ($catName === 'admins') ? 'show' : '' }}" id="admins" data-bs-parent="#accordionExample">
                    @role('super_admin')
                    <li class="{{ Request::routeIs('admin.admins.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.admins.index') }}"> {{ __('menu.index') }}</a>
                    </li>
                    <li class="{{ Request::routeIs('admin.admins.create') ? 'active' : '' }}">
                        <a href="{{ route('admin.admins.create') }}"> {{ __('menu.create') }}</a>
                    </li>

                    @if(isset($currentAdminId))
                    <li class="{{ Request::routeIs('admin.admins.edit') ? 'active' : '' }}">
                        <a href="{{ route('admin.admins.edit', $currentAdminId) }}"> {{ __('menu.edit') }}</a>
                    </li>
                    @endif
                    @endrole
                </ul>
            </li>
            <li class="menu {{ ($catName === 'addresses') ? 'active' : '' }}">
                <a href="#addresses" data-bs-toggle="collapse" aria-expanded="{{ ($catName === 'addresses') ? 'true' : 'false' }}" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-map-pin">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <span>{{ __('menu.addresses')}}</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>
                <ul class="collapse submenu list-unstyled {{ ($catName === 'addresses') ? 'show' : '' }}" id="addresses" data-bs-parent="#accordionExample">
                    <li class="{{ Request::routeIs('admin.addresses.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.addresses.index') }}"> {{ __('menu.index') }}</a>
                    </li>
                </ul>
            </li>
            @canany(['users.manage', 'users.manage-all'])
            <li class="menu {{ Request::routeIs('admin.customers.*') || Request::is('admin/customers*') ? 'active' : '' }}">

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
            @endcanany

            <li class="menu {{ isset($submenu) && $submenu === 'invoice' ? 'active' : '' }}">
                <a href="#invoice" data-bs-toggle="collapse" aria-expanded="{{ isset($submenu) && $submenu === 'invoice' ? 'true' : 'false' }}" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                        <span>{{ __('menu.invoice') }}</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>
                <ul class="collapse submenu list-unstyled {{ isset($submenu) && $submenu === 'invoice' ? 'show' : '' }}" id="invoice" data-bs-parent="#accordionExample">
                    <li class="{{ Request::routeIs('ilist') ? 'active' : '' }}">
                        <a href="{{getRouterValue()}}app/invoice/list"> {{ __('menu.list') }}</a>
                    </li>
                    <li class="{{ Request::routeIs('ipreview') ? 'active' : '' }}">
                        <a href="{{getRouterValue()}}app/invoice/preview"> {{ __('menu.preview') }}</a>
                    </li>
                    <li class="{{ Request::routeIs('icreate') ? 'active' : '' }}">
                        <a href="{{getRouterValue()}}app/invoice/create"> {{ __('menu.add_new') }}</a>
                    </li>
                    <li class="{{ Request::routeIs('iedit') ? 'active' : '' }}">
                        <a href="{{getRouterValue()}}app/invoice/edit"> {{ __('menu.edit') }}</a>
                    </li>
                </ul>
            </li>

            <li class="menu menu-heading">
                <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg><span>{{ __('menu.users') }}</span></div>
            </li>

            <li class="menu {{ ($catName === 'user') ? 'active' : '' }}">
                <a href="#users" data-bs-toggle="collapse" aria-expanded="{{ ($catName === 'user') ? 'true' : 'false' }}" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>{{ __('menu.users') }}</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>

                <ul class="collapse submenu list-unstyled {{ ($catName === 'user') ? 'show' : '' }}" id="users" data-bs-parent="#accordionExample">

                    <li class="{{ Route::currentRouteName() == 'user.profile' ? 'active' : '' }}">
                        <a href="{{ route('user.profile') }}"> {{ __('menu.profile') }}</a>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'user.accountSetting' ? 'active' : '' }}">
                        <a href="{{ route('user.accountSetting') }}"> {{ __('menu.account_settings') }} </a>
                    </li>

                </ul>
            </li>


            <li class="menu">
                <a target="_blank" href="https://designreset.com/cork/documentation/laravel/index.html" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-book">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                        <span>{{ __('menu.documentation') }}</span>
                    </div>
                </a>
            </li>

        </ul>

    </nav>

</div>
{{-- @endsection --}}
