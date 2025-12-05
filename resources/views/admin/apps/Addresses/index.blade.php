@extends('layouts.app')

@section('styles')
@vite(['resources/scss/light/assets/components/modal.scss'])
@vite(['resources/scss/light/assets/apps/contacts.scss'])
@vite(['resources/scss/dark/assets/components/modal.scss'])
@vite(['resources/scss/dark/assets/apps/contacts.scss'])
@endsection

@section('content')
<div class="row layout-spacing layout-top-spacing" id="cancel-row">
    <div class="col-lg-12">
        <div class="widget-content searchable-container list">
            <div class="row">
                <div class="col-xl-4 col-lg-5 col-md-5 col-sm-7 filtered-list-search layout-spacing align-self-center">
                    <form class="form-inline my-2 my-lg-0" method="GET" action="{{ request()->url() }}">
                        <div class="d-flex gap-2">
                            <div class="w-100 relative">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search" style="position: absolute; left: 12px; top: 11px;">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                                <input type="text" name="q" value="{{ old('q', $filters['q'] ?? '') }}" class="form-control product-search ps-5" id="input-search" placeholder="Search Customers or Address...">
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-xl-8 col-lg-7 col-md-7 col-sm-5 text-sm-right text-center layout-spacing align-self-center">
                    <div class="d-flex justify-content-sm-end justify-content-center align-items-center gap-2">
                        <form method="GET" action="{{ request()->url() }}" class="d-none d-sm-block">
                            @if(isset($filters['q'])) <input type="hidden" name="q" value="{{ $filters['q'] }}"> @endif

                            <select name="city" class="form-select" onchange="this.form.submit()" style="max-width: 150px;">
                                <option value="">{{ __('menu.All Cities"') }}</option>
                                @foreach($cities as $city)
                                <option value="{{ $city->id }}" @if(($filters['city'] ?? '' )==$city->id) selected @endif>
                                    {{ $city->name }}
                                </option>
                                @endforeach
                            </select>
                        </form>
                        <div class="switch align-self-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-list view-list active-view">
                                <line x1="8" y1="6" x2="21" y2="6"></line>
                                <line x1="8" y1="12" x2="21" y2="12"></line>
                                <line x1="8" y1="18" x2="21" y2="18"></line>
                                <line x1="3" y1="6" x2="3" y2="6"></line>
                                <line x1="3" y1="12" x2="3" y2="12"></line>
                                <line x1="3" y1="18" x2="3" y2="18"></line>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-grid view-grid">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="searchable-items list">
                <div class="items items-header-section">
                    <div class="item-content">
                        <div class="d-inline-flex">
                            <div class="n-chk align-self-center text-center">
                                <div class="form-check form-check-primary me-0 mb-0">
                                    <input class="form-check-input inbox-chkbox" id="contact-check-all" type="checkbox">
                                </div>
                            </div>
                            <h4>{{ __('menu.Customer Name') }}</h4>
                        </div>
                        <div class="user-email">
                            <h4>{{ __('menu.Street Address') }}</h4>
                        </div>
                        <div class="user-location">
                            <h4 style="margin-left: 0;">{{ __('menu.City') }}</h4>
                        </div>
                        <div class="user-phone">
                            <h4 style="margin-left: 3px;">{{ __('menu.Phone') }}</h4>
                        </div>
                        <div class="action-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2  delete-multiple">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                <line x1="14" y1="11" x2="14" y2="17"></line>
                            </svg>
                        </div>
                    </div>
                </div>
                @forelse($addresses as $address)
                @php
                $customer = $address->customer;
                $profile = $customer ? $customer->profile : null;

                $name = $profile->name ?? ($customer->name ?? 'Unknown');
                $phone = $customer->phone ?? 'N/A';
                $city = $address->city->name ?? 'N/A';
                $street = $address->street ?? 'No Street Info';
                $details = $address->details ?? 'Customer';
                $imgSrc = Vite::asset('resources/images/profile-7.jpeg');
                if ($profile && $profile->profile_image) {
                $imgSrc = asset('storage/' . $profile->profile_image);
                }
                @endphp

                <div class="items">
                    <div class="item-content">
                        <div class="user-profile">
                            <div class="n-chk align-self-center text-center">
                                <div class="form-check form-check-primary me-0 mb-0">
                                    <input class="form-check-input inbox-chkbox contact-chkbox" type="checkbox" value="{{ $address->id }}">
                                </div>
                            </div>

                            {{-- صورة العميل --}}
                            <img src="{{ $imgSrc }}" alt="avatar" onerror="this.src='{{ Vite::asset('resources/images/profile-7.jpeg') }}'">

                            <div class="user-meta-info">
                                <p class="user-name" data-name="{{ $name }}">{{ $name }}</p>
                                <p class="user-work" data-occupation="{{ $details }}">{{ Str::limit($details, 20) }}</p>
                            </div>
                        </div>

                        <div class="user-email">
                            <p class="info-title">{{ __('menu.Street') }}</p>
                            <p class="usr-email-addr" data-email="{{ $street }}">{{ $street }}</p>
                        </div>

                        <div class="user-location">
                            <p class="info-title">{{ __('menu.City') }}</p>
                            <p class="usr-location" data-location="{{ $city }}">{{ $city }}</p>
                        </div>

                        <div class="user-phone">
                            <p class="info-title"> {{ __('menu.Phone') }}</p>
                            <p class="usr-ph-no" data-phone="{{ $phone }}">{{ $phone }}</p>
                        </div>

                        <div class="action-btn">
                            <a href="javascript:void(0);" class="text-info me-1 edit-address-btn" data-id="{{ $address->id }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2 edit">
                                    <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                </svg>
                            </a>

                            <a href="javascript:void(0);" class="text-danger delete-address-btn" data-id="{{ $address->id }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user-minus delete">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="8.5" cy="7" r="4"></circle>
                                    <line x1="23" y1="11" x2="17" y2="11"></line>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="items">
                    <div class="item-content w-100 justify-content-center">
                        <p>{{ __('menu.No addresses found.') }}</p>
                    </div>
                </div>
                @endforelse

            </div>
            <div class="mt-4">
                {{ $addresses->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{asset('plugins/src/global/vendors.min.js')}}"></script>
<script src="{{asset('plugins/src/jquery-ui/jquery-ui.min.js')}}"></script>
@vite(['resources/js/apps/contact.js'])

<script>
    document.querySelector('select[name="city"]').addEventListener('change', function() {
        this.form.submit();
    });

</script>
@endsection
