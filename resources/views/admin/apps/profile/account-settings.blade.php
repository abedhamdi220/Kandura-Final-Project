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
                <h2>{{ __('menu.settings') }}</h2>

                @if(!$admin->is_super_admin)
                    <div class="alert alert-warning mt-2">
                        {{ __('menu.Notice: Only Super Admins can make changes to the profile.') }}
                    </div>
                @endif

                <ul class="nav nav-pills" id="animateLine" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="animated-underline-home-tab" data-bs-toggle="tab" href="#animated-underline-home" role="tab" aria-controls="animated-underline-home" aria-selected="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                            {{ __('menu.General') }}
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="animated-underline-security-tab" data-bs-toggle="tab" href="#animated-underline-security" role="tab" aria-controls="animated-underline-security" aria-selected="false" tabindex="-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-lock"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            {{ __('menu.Security') }}
                        </button>
                    </li>
                    {{-- تم إزالة تبويب التواصل الاجتماعي --}}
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
                                <h6 class="">{{ __('menu.General Information') }}</h6>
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
                                                                <label for="fullName">{{ __('menu.Full Name') }}</label>
                                                                <input type="text" class="form-control mb-3" name="name" id="fullName" placeholder="Full Name"
                                                                    value="{{ old('name', is_array($admin->profile->name) ? $admin->profile->name['en'] ?? '' : $admin->profile->name) }}"
                                                                    @if(!$admin->is_super_admin) readonly @endif>
                                                            </div>
                                                        </div>

                                                        {{-- تم إزالة حقل Job Title --}}

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="country_id">{{ __('menu.Country') }}</label>
                                                                <select class="form-control mb-3" name="country_id" id="country_id" @if(!$admin->is_super_admin) disabled @endif>
                                                                    <option value="">{{ __('menu.Select Country') }}</option>
                                                                    @foreach($countries as $country)
                                                                        <option value="{{ $country->id }}"
                                                                            {{ (old('country_id', $admin->profile->country_id) == $country->id) || ($admin->profile->country_id == null && $country->is_default) ? 'selected' : '' }}>
                                                                            {{ $country->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        {{-- تم إزالة حقل Address (النصي) --}}

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="email">{{ __('menu.Email') }}</label>
                                                                <input type="email" class="form-control mb-3" name="email" id="email" value="{{ old('email', $admin->email) }}" readonly>
                                                                <small class="text-muted">Email cannot be changed.</small>
                                                            </div>
                                                        </div>

                                                        {{-- تم إزالة حقل Bio --}}

                                                        @if($admin->is_super_admin)
                                                        <div class="col-md-12 mt-1">
                                                            <div class="form-group text-end">
                                                                <button type="submit" class="btn btn-secondary">{{ __('menu.Save Changes') }}</button>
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
                                <h6 class="">{{ __('menu.Change Password') }}</h6>
                                <div class="row">
                                    <div class="col-md-11 mx-auto">
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <div class="form-group">
                                                    <label for="current_password">{{ __('menu.Current Password') }}</label>
                                                    <input type="password" class="form-control" name="current_password" id="current_password" @if(!$admin->is_super_admin) readonly @endif>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-4">
                                                <div class="form-group">
                                                    <label for="password">{{ __('menu.New Password') }}</label>
                                                    <input type="password" class="form-control" name="password" id="password" @if(!$admin->is_super_admin) readonly @endif>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-4">
                                                <div class="form-group">
                                                    <label for="password_confirmation">{{ __('menu.Confirm Password') }}</label>
                                                    <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" @if(!$admin->is_super_admin) readonly @endif>
                                                </div>
                                            </div>

                                            @if($admin->is_super_admin)
                                            <div class="col-md-12 mt-4">
                                                <div class="form-group text-end">
                                                    <button type="submit" class="btn btn-danger">{{ __('menu.Update Password') }}</button>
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

            {{-- تم إزالة محتوى تبويب التواصل الاجتماعي بالكامل --}}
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
    // جلب الرابط من Accessor الموحد
    const existingImage = "{{ $admin->profile->avatar_url }}";

    // نعرض الصورة في FilePond فقط إذا لم تكن هي الصورة الافتراضية (UI Avatars)
    if(existingImage && !existingImage.includes('ui-avatars.com')) {
        userProfile.addFiles(existingImage);
    }
</script>
@endsection
