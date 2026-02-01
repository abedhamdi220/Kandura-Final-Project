@extends('layouts.app')

@section('styles')
    @vite(['resources/scss/auth.scss'])

    <style>

    </style>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')

<!-- الحاوية الرئيسية للبطاقة -->
<div class="login-card-wrapper">

    <!-- القسم الأيمن: النموذج -->
    <div class="card-form-side">

        <!-- مبدل اللغة -->
        <div class="floating-lang">
            @if(app()->getLocale() == 'en')
                <a href="{{ route('language', 'ar') }}" class="lang-link">العربية <i class="fa-solid fa-globe"></i></a>
            @else
                <a href="{{ route('language', 'en') }}" class="lang-link">English <i class="fa-solid fa-globe"></i></a>
            @endif
        </div>

        <div class="brand-header">
            <!-- الشعار الملون هنا -->
            <!-- <img src="{{ asset('assets/img/logo-dark.png') }}" height="60" class="mb-3"> -->
            <h1 class="brand-title">{{ __('messages.welcome_back') }}</h1>
            <p class="brand-subtitle">{{ __('messages.login_subtitle') ?? 'لوحة الإدارة المركزية لنظام كندورة' }}</p>
        </div>

        <form method="POST" action="{{ route('boxedSignIn') }}">
            @csrf
            <input type="hidden" name="device_name" value="{{ $device_name ?? request()->header('User-Agent') ?? 'web' }}">

            <!-- البريد الإلكتروني -->
            <div class="modern-input-group">
                <input type="email" name="email" class="modern-input" placeholder="{{ __('messages.email_address') }}" value="{{ old('email') }}" required autofocus>
                <i class="fa-regular fa-envelope input-icon"></i>
                @error('email')
                    <div class="text-danger small mt-1 ps-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- كلمة المرور -->
            <div class="modern-input-group">
                <input type="password" name="password" class="modern-input" placeholder="{{ __('messages.password') }}" required>
                <i class="fa-regular fa-lock-keyhole input-icon"></i> <!-- أو fa-lock -->
                @error('password')
                    <div class="text-danger small mt-1 ps-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- خيارات إضافية -->
            <div class="extra-options">
                <div class="form-check custom-checkbox">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label text-muted" for="remember">
                        {{ __('messages.remember_me') }}
                    </label>
                </div>
                <a href="#" class="forgot-link">{{ __('messages.forgot_password') }}</a>
            </div>

            <!-- زر الدخول -->
            <button type="submit" class="btn-luxury">
                {{ __('messages.sign_in') }} <i class="fa-solid fa-arrow-left ms-2 rtl-flip"></i>
            </button>

            <div class="text-center mt-4">
                <span class="text-muted small" style="font-size: 12px;">© {{ date('Y') }} {{ __("messages.kandura_system") }}</span>
            </div>
        </form>
    </div>

    <!-- القسم الأيسر: الصورة الفنية -->
    <div class="card-visual-side">
        <!-- الصورة التي أرفقتها توضع هنا -->
        <img src="{{ asset('assets/img/Gemini_Generated_Image_dyklfbdyklfbdykl.png') }}" alt="Kandura Identity" class="visual-image">

        <div class="visual-overlay">
            <div class="quote-box">
                <h2 class="fw-bold text-white mb-2" style="font-size: 1.8rem;">{{ __("messages.heritage_authenticity") }}.<br><span style="color: var(--royal-gold);">{{ __("messages.modern_touch") }}.</span></h2>
                <p class="text-white-50 mb-0">{{ __("messages.auth_description") }}</p>
            </div>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script src="resources/js/auth.js"></script>
@endsection
