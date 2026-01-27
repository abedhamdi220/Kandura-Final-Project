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
    <div class="col-xl-5 col-lg-12 col-md-12 col-sm-12 layout-top-spacing">
        <div class="user-profile">
            <div class="widget-content widget-content-area">
                <div class="d-flex justify-content-between">
                    <h3 class="">{{ __('Profile') }}</h3>
                    {{-- زر التعديل فقط لل Super Admin --}}
                    
                    <a href="{{ route('user.accountSetting') }}" class="mt-2 edit-profile">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-3">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                        </svg>
                    </a>
                    
                </div>
                <div class="text-center user-info">
                    {{-- التعديل هنا: الاعتماد على العلاقة media أو العمود القديم كخيار بديل --}}
                    @php
                        $avatarUrl = $profile->media ? $profile->media->file_url : ($profile->profile_image ? asset('storage/' . $profile->profile_image) : null);
                    @endphp

                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="avatar" style="width: 90px; height: 90px; object-fit: cover; border-radius: 50%;">
                    @else
                        {{-- صورة افتراضية --}}
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($profile->name) }}&background=random" alt="avatar" style="width: 90px; height: 90px; border-radius: 50%;">
                    @endif

                    <p class="">{{ $profile->name }}</p>
                    @if($profile->job_title)
                        <span class="badge badge-primary">{{ $profile->job_title }}</span>
                    @endif
                </div>
                
                <div class="user-info-list">
                    <div class="">
                        <ul class="contacts-block list-unstyled">
                            @if($profile->job_title)
                            <li class="contacts-block__item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-coffee me-3">
                                    <path d="M18 8h1a4 4 0 0 1 0 8h-1"></path>
                                    <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"></path>
                                    <line x1="6" y1="1" x2="6" y2="4"></line>
                                    <line x1="10" y1="1" x2="10" y2="4"></line>
                                    <line x1="14" y1="1" x2="14" y2="4"></line>
                                </svg> {{ $profile->job_title }}
                            </li>
                            @endif

                            <li class="contacts-block__item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar me-3">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>{{ $profile->created_at->format('M d, Y') }}
                            </li>

                            {{-- عرض العنوان والدولة باستخدام العلاقة --}}
                            @if($profile->address || $profile->country)
                            <li class="contacts-block__item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-map-pin me-3">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                {{ $profile->address }}
                                {{ $profile->address && $profile->country ? ', ' : '' }}
                                {{ $profile->country ? $profile->country->name : '' }}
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

                        </ul>

                        <ul class="list-inline mt-4">
                            @if($profile->twitter_url)
                            <li class="list-inline-item mb-0">
                                <a class="btn btn-info btn-icon btn-rounded" href="{{ $profile->twitter_url }}" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-twitter">
                                        <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                                    </svg>
                                </a>
                            </li>
                            @endif
                            
                            @if($profile->github_url)
                            <li class="list-inline-item mb-0">
                                <a class="btn btn-dark btn-icon btn-rounded" href="{{ $profile->github_url }}" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-github">
                                        <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path>
                                    </svg>
                                </a>
                            </li>
                            @endif

                            @if($profile->linkedin_url)
                            <li class="list-inline-item mb-0">
                                <a class="btn btn-primary btn-icon btn-rounded" href="{{ $profile->linkedin_url }}" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-linkedin"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-7 col-lg-12 col-md-12 col-sm-12 layout-top-spacing">
        @if($profile->bio)
        <div class="usr-tasks ">
            <div class="widget-content widget-content-area">
                <h3 class="">{{ __('About') }}</h3>
                <p>{{ $profile->bio }}</p>
            </div>
        </div>
        @else
        <div class="usr-tasks ">
            <div class="widget-content widget-content-area text-center">
                <h5 class="text-muted">{{ __('No additional information provided.') }}</h5>
            </div>
        </div>
        @endif
    </div>

</div>
@endsection

@section('scripts')
{{-- Scripts Here --}}
@endsection