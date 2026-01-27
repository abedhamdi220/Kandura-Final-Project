@extends('layouts.app')

@section('styles')
{{-- Style Here --}}
<link rel="stylesheet" href="{{asset('plugins/src/filepond/filepond.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/src/filepond/FilePondPluginImagePreview.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/src/notification/snackbar/snackbar.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/src/sweetalerts2/sweetalerts2.css')}}">

@vite(['resources/scss/light/plugins/filepond/custom-filepond.scss'])
@vite(['resources/scss/light/assets/components/tabs.scss'])
@vite(['resources/scss/light/assets/elements/alert.scss'])        
@vite(['resources/scss/light/plugins/sweetalerts2/custom-sweetalert.scss'])
@vite(['resources/scss/light/plugins/notification/snackbar/custom-snackbar.scss'])
@vite(['resources/scss/light/assets/forms/switches.scss'])
@vite(['resources/scss/light/assets/components/list-group.scss'])
@vite(['resources/scss/light/assets/users/account-setting.scss'])

@vite(['resources/scss/dark/plugins/filepond/custom-filepond.scss'])
@vite(['resources/scss/dark/assets/components/tabs.scss'])
@vite(['resources/scss/dark/assets/elements/alert.scss'])        
@vite(['resources/scss/dark/plugins/sweetalerts2/custom-sweetalert.scss'])
@vite(['resources/scss/dark/plugins/notification/snackbar/custom-snackbar.scss'])
@vite(['resources/scss/dark/assets/forms/switches.scss'])
@vite(['resources/scss/dark/assets/components/list-group.scss'])
@vite(['resources/scss/dark/assets/users/account-setting.scss'])
@endsection

@section('content')
<div class="account-settings-container layout-top-spacing">
    
    <div class="account-content">
        <div class="row mb-3">
            <div class="col-md-12">
                <h2>{{ __('Settings') }}</h2>
                
                @if(!$admin->is_super_admin)
                    <div class="alert alert-warning mt-2">
                        {{ __('Notice: Only Super Admins can make changes to the profile.') }}
                    </div>
                @endif

                <ul class="nav nav-pills" id="animateLine" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="animated-underline-home-tab" data-bs-toggle="tab" href="#animated-underline-home" role="tab" aria-controls="animated-underline-home" aria-selected="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg> 
                            {{ __('General') }}
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="animated-underline-security-tab" data-bs-toggle="tab" href="#animated-underline-security" role="tab" aria-controls="animated-underline-security" aria-selected="false" tabindex="-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-lock"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> 
                            {{ __('Security') }}
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="animated-underline-preferences-tab" data-bs-toggle="tab" href="#animated-underline-preferences" role="tab" aria-controls="animated-underline-preferences" aria-selected="false" tabindex="-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg> 
                            {{ __('Social') }}
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <div class="tab-content" id="animateLineContent-4">
            {{-- تبويب المعلومات العامة --}}
            <div class="tab-pane fade show active" id="animated-underline-home" role="tabpanel" aria-labelledby="animated-underline-home-tab">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                        <form class="section general-info" method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="info">
                                <h6 class="">{{ __('General Information') }}</h6>
                                <div class="row">
                                    <div class="col-lg-11 mx-auto">
                                        <div class="row">
                                            <div class="col-xl-2 col-lg-12 col-md-4">
                                                <div class="profile-image mt-4 pe-md-4">
                                                    <div class="img-uploader-content">
                                                        <input type="file" class="filepond" name="profile_image" accept="image/png, image/jpeg, image/gif" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-10 col-lg-12 col-md-8 mt-md-0 mt-4">
                                                <div class="form">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="fullName">{{ __('Full Name') }}</label>
                                                                <input type="text" class="form-control mb-3" name="name" id="fullName" placeholder="Full Name" 
                                                                    value="{{ old('name', is_array($admin->profile->name) ? $admin->profile->name['en'] ?? '' : $admin->profile->name) }}"
                                                                    @if(!$admin->is_super_admin) readonly @endif>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="job_title">{{ __('Job Title') }}</label>
                                                                <input type="text" class="form-control mb-3" name="job_title" id="job_title" placeholder="e.g. Administrator" 
                                                                    value="{{ old('job_title', $admin->profile->job_title) }}"
                                                                    @if(!$admin->is_super_admin) readonly @endif>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="country_id">{{ __('Country') }}</label>
                                                                <select class="form-control mb-3" name="country_id" id="country_id" @if(!$admin->is_super_admin) disabled @endif>
                                                                    <option value="">{{ __('Select Country') }}</option>
                                                                    @foreach($countries as $country)
                                                                        <option value="{{ $country->id }}" 
                                                                            {{ (old('country_id', $admin->profile->country_id) == $country->id) || ($admin->profile->country_id == null && $country->is_default) ? 'selected' : '' }}>
                                                                            {{ $country->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="address">{{ __('Address') }}</label>
                                                                <input type="text" class="form-control mb-3" name="address" id="address" placeholder="Street, Building, etc." 
                                                                    value="{{ old('address', $admin->profile->address) }}"
                                                                    @if(!$admin->is_super_admin) readonly @endif>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="email">{{ __('Email') }}</label>
                                                                <input type="email" class="form-control mb-3" name="email" id="email" value="{{ old('email', $admin->email) }}" readonly>
                                                                <small class="text-muted">Email cannot be changed.</small>
                                                            </div>
                                                        </div>                                    
                                                        
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="bio">{{ __('Bio') }}</label>
                                                                <textarea class="form-control mb-3" name="bio" id="bio" rows="3" placeholder="Brief description..." @if(!$admin->is_super_admin) readonly @endif>{{ old('bio', $admin->profile->bio) }}</textarea>
                                                            </div>
                                                        </div>

                                                        @if($admin->is_super_admin)
                                                        <div class="col-md-12 mt-1">
                                                            <div class="form-group text-end">
                                                                <button type="submit" class="btn btn-secondary">{{ __('Save Changes') }}</button>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- تبويب الأمان (باقي الكود كما هو) --}}
            <div class="tab-pane fade" id="animated-underline-security" role="tabpanel" aria-labelledby="animated-underline-security-tab">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                        <form class="section general-info" method="POST" action="{{ route('user.profile.update') }}"> 
                            @csrf
                            <input type="hidden" name="update_type" value="password">
                            
                            <div class="info">
                                <h6 class="">{{ __('Change Password') }}</h6>
                                <div class="row">
                                    <div class="col-md-11 mx-auto">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="form-group">
                                                    <label for="current_password">{{ __('Current Password') }}</label>
                                                    <input type="password" class="form-control" name="current_password" id="current_password" @if(!$admin->is_super_admin) readonly @endif>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-4">
                                                <div class="form-group">
                                                    <label for="password">{{ __('New Password') }}</label>
                                                    <input type="password" class="form-control" name="password" id="password" @if(!$admin->is_super_admin) readonly @endif>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-4">
                                                <div class="form-group">
                                                    <label for="password_confirmation">{{ __('Confirm Password') }}</label>
                                                    <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" @if(!$admin->is_super_admin) readonly @endif>
                                                </div>
                                            </div>
                                            
                                            @if($admin->is_super_admin)
                                            <div class="col-md-12 mt-4">
                                                <div class="form-group text-end">
                                                    <button type="submit" class="btn btn-danger">{{ __('Update Password') }}</button>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- تبويب التواصل الاجتماعي (باقي الكود كما هو) --}}
            <div class="tab-pane fade" id="animated-underline-preferences" role="tabpanel" aria-labelledby="animated-underline-preferences-tab">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                        <form class="section social" method="POST" action="{{ route('user.profile.update') }}">
                            @csrf
                            <input type="hidden" name="update_type" value="social">
                            
                            <div class="info">
                                <h5 class="">{{ __('Social Links') }}</h5>
                                <div class="row">
                                    <div class="col-md-11 mx-auto">
                                        <div class="row">
                                            <div class="col-md-6">        
                                                <div class="input-group social-linkedin mb-3">
                                                    <span class="input-group-text me-3" id="linkedin"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-linkedin"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg></span>
                                                    <input type="text" class="form-control" name="linkedin_url" placeholder="Linkedin URL" value="{{ old('linkedin_url', $admin->profile->linkedin_url) }}" @if(!$admin->is_super_admin) readonly @endif>
                                                </div>
                                            </div>

                                            <div class="col-md-6">        
                                                <div class="input-group social-tweet mb-3">
                                                    <span class="input-group-text me-3" id="tweet"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-twitter"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg></span>
                                                    <input type="text" class="form-control" name="twitter_url" placeholder="Twitter URL" value="{{ old('twitter_url', $admin->profile->twitter_url) }}" @if(!$admin->is_super_admin) readonly @endif>
                                                </div>
                                            </div>

                                            <div class="col-md-6">        
                                                <div class="input-group social-github mb-3">
                                                    <span class="input-group-text me-3" id="github"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-github"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path></svg></span>
                                                    <input type="text" class="form-control" name="github_url" placeholder="Github URL" value="{{ old('github_url', $admin->profile->github_url) }}" @if(!$admin->is_super_admin) readonly @endif>
                                                </div>
                                            </div>
                                            
                                            @if($admin->is_super_admin)
                                            <div class="col-md-12 mt-1">
                                                <div class="form-group text-end">
                                                    <button type="submit" class="btn btn-secondary">{{ __('Save Socials') }}</button>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    
</div>
@endsection

@section('scripts')
{{-- Scripts Here --}}
<script src="{{asset('plugins/src/filepond/filepond.min.js')}}"></script>
<script src="{{asset('plugins/src/filepond/FilePondPluginFileValidateType.min.js')}}"></script>
<script src="{{asset('plugins/src/filepond/FilePondPluginImageExifOrientation.min.js')}}"></script>
<script src="{{asset('plugins/src/filepond/FilePondPluginImagePreview.min.js')}}"></script>
<script src="{{asset('plugins/src/filepond/FilePondPluginImageCrop.min.js')}}"></script>
<script src="{{asset('plugins/src/filepond/FilePondPluginImageResize.min.js')}}"></script>
<script src="{{asset('plugins/src/filepond/FilePondPluginImageTransform.min.js')}}"></script>
<script src="{{asset('plugins/src/filepond/filepondPluginFileValidateSize.min.js')}}"></script>

<script src="{{asset('plugins/src/notification/snackbar/snackbar.min.js')}}"></script>
<script src="{{asset('plugins/src/sweetalerts2/sweetalerts2.min.js')}}"></script>

@vite(['resources/js/users/account-settings.js'])

<script type="module">
    // التعديل هنا: تحديد الصورة الحالية سواء كانت من الميديا أو العمود القديم
    @php
        $existingImage = $admin->profile->media ? $admin->profile->media->file_url : ($admin->profile->profile_image ? asset('storage/' . $admin->profile->profile_image) : null);
    @endphp

    @if($existingImage)
        userProfile.addFiles("{{ $existingImage }}");
    @endif
</script>
@endsection