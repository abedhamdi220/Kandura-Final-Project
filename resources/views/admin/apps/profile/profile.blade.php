@extends('layouts.app')

@section('styles')
{{-- Style Here --}}
@vite(['resources/scss/light/assets/components/list-group.scss'])
@vite(['resources/scss/light/assets/users/user-profile.scss'])
@vite(['resources/scss/dark/assets/components/list-group.scss'])
@vite(['resources/scss/dark/assets/users/user-profile.scss'])
@endsection

@section('content')
<div class="row layout-spacing ">

    <!-- Content -->
    <div class="col-xl-5 col-lg-12 col-md-12 col-sm-12 layout-top-spacing mx-auto">
        <div class="user-profile">
            <div class="widget-content widget-content-area">
                <div class="d-flex justify-content-between">
                    <h3 class="">{{ __('menu.profile') }}</h3>
                    {{-- زر التعديل فقط لل Super Admin --}}

                    <a href="{{ route('user.accountSetting') }}" class="mt-2 edit-profile">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-3">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                        </svg>
                    </a>

                </div>
                <div class="text-center user-info">
                    {{-- استخدام Accessor موحد --}}
                    <img src="{{ $profile->avatar_url }}" alt="avatar" style="width: 90px; height: 90px; object-fit: cover; border-radius: 50%;">

                    <p class="">{{ $profile->name }}</p>
                    {{-- تمت إزالة Job Title --}}
                </div>

                <div class="user-info-list">
                    <div class="">
                        <ul class="contacts-block list-unstyled">
                            {{-- تمت إزالة Job Title من القائمة --}}

                            <li class="contacts-block__item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar me-3">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>{{ $profile->created_at->format('M d, Y') }}
                            </li>

                            {{-- عرض الدولة فقط بناء على العلاقة --}}
                            @if($profile->country)
                            <li class="contacts-block__item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-map-pin me-3">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                {{ $profile->country->name }}
                            </li>
                            @endif

                            <li class="contacts-block__item">
                                <a href="mailto:{{ $admin->email }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail me-3">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                        <polyline points="22,6 12,13 2,6"></polyline>
                                    </svg>{{ $admin->email }}
                                </a>
                            </li>

                            {{-- تم إزالة روابط السوشال ميديا --}}

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- تم إزالة قسم ال Bio --}}

</div>
@endsection

@section('scripts')
{{-- Scripts Here --}}
@endsection
