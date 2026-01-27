@extends('layouts.app')

@section('styles')
    <!-- في حالة كنت تستخدم Vite -->
    @vite(['resources/scss/light/assets/authentication/auth-cover.scss'])
    @vite(['resources/scss/dark/assets/authentication/auth-cover.scss'])
    @vite(['resources/scss/auth.scss'])

    <style>
        :root {
            --kandura-navy: #1b2e4b;
            --kandura-gold: #c5a47e; /* لون ذهبي مقترح متناسق مع الكحلي */
            --kandura-bg: #f4f7fa;
        }

        body {
            background-color: var(--kandura-bg);
            overflow-x: hidden;
            font-family: 'Tajawal', 'Inter', sans-serif; /* يفضل استخدام خط يدعم العربية والإنجليزية */
        }

        .auth-wrapper {
            min-height: 100vh;
            width: 100%;
        }

        /* الجانب الأيسر - الصورة */
        .auth-cover-side {
            background-image: url('{{ asset("assets/img/kandura-pattern-bg.jpg") }}'); /* ضع هنا مسار صورة خلفية زخرفية أو صورة كندورة */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 40px;
        }

        /* طبقة شفافة فوق الصورة لزيادة وضوح النص */
        .auth-cover-side::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(27, 46, 75, 0.9), rgba(27, 46, 75, 0.7));
            z-index: 1;
        }

        .auth-cover-content {
            position: relative;
            z-index: 2;
            color: white;
        }

        /* الجانب الأيمن - النموذج */
        .auth-form-side {
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .login-card-width {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        /* الشعار */
        .brand-logo-container {
            width: 100px;
            height: 100px;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 2px solid var(--kandura-gold);
        }

        .brand-logo-img {
            width: 80%;
            height: auto;
            object-fit: contain;
        }

        /* الحقول والأزرار */
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
            color: var(--kandura-navy);
            transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
        }

        .form-control {
            border: 1px solid #e0e6ed;
            border-radius: 8px;
            padding-left: 15px; /* Adjust for RTL if needed */
        }
        
        .form-control:focus {
            border-color: var(--kandura-navy);
            box-shadow: 0 0 0 4px rgba(27, 46, 75, 0.1);
        }

        .btn-kandura {
            background-color: var(--kandura-navy);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .btn-kandura:hover {
            background-color: #142238;
            transform: translateY(-2px);
            color: var(--kandura-gold);
        }

        .auth-title {
            color: var(--kandura-navy);
            font-weight: 700;
            margin-bottom: 5px;
        }

        .auth-subtitle {
            color: #888ea8;
            font-size: 14px;
            margin-bottom: 30px;
        }
        
        /* Language Switcher */
        .lang-switcher {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 10;
        }
        
        [dir="rtl"] .lang-switcher {
            right: auto;
            left: 20px;
        }
    </style>
@endsection

@section('content')

<div class="container-fluid p-0">
    <div class="row g-0 auth-wrapper">
        
        <!-- القسم الجانبي (الصورة والهوية) - يظهر فقط في الشاشات المتوسطة والكبيرة -->
        <div class="col-lg-6 d-none d-lg-block auth-cover-side">
            <div class="auth-cover-content h-100 d-flex flex-column justify-content-between text-center text-lg-start">
                <div>
                    <!-- يمكن وضع شعار أبيض صغير هنا -->
                    <h4 class="fw-bold text-uppercase" style="letter-spacing: 2px; color: var(--kandura-gold);">Kandura System</h4>
                </div>
                
                <div class="pe-lg-5">
                    <h1 class="display-5 fw-bold mb-4">
                        {{ __('Heritage authenticity..') }} <br>
                        <span style="color: var(--kandura-gold);">{{ __('with a modern touch') }}</span>
                    </h1>
                    <p class="lead text-white-50">
                        {{ __('Manage your Emirati wear business with an integrated system combining elegant design with powerful performance.') }}
                    </p>
                </div>

                <div class="fs-6 text-white-50">
                    &copy; {{ date('Y') }} Kandura. {{ __('All rights reserved.') }}
                </div>
            </div>
        </div>

        <!-- قسم نموذج الدخول -->
        <div class="col-lg-6 col-12 auth-form-side">
            
            <!-- مبدل اللغة -->
            <div class="lang-switcher">
                @if(app()->getLocale() == 'en')
                    <a href="{{ route('language', 'ar') }}" class="btn btn-sm btn-outline-secondary fw-bold">العربية</a>
                @else
                    <a href="{{ route('language', 'en') }}" class="btn btn-sm btn-outline-secondary fw-bold">English</a>
                @endif
            </div>

            <div class="login-card-width">
                
                <div class="text-center">
                    <!-- مكان الشعار (استبدل المسار بالشعار الخاص بك) -->
                    <div class="brand-logo-container">
                        <!-- يمكنك استخدام الصورة المرفقة كشعار هنا -->
                        <img src="{{ asset('assets/img/logo-placeholder.png') }}" alt="Logo" class="brand-logo-img">
                        <!-- أو استخدام الحرف كما في السابق -->
                        <!-- <span style="font-size: 2.5rem; font-weight: bold; color: var(--kandura-navy);">K</span> -->
                    </div>
                    
                    <h2 class="auth-title">{{ __('Welcome Back') }}</h2>
                    <p class="auth-subtitle">{{ __('Log in to your admin dashboard to continue.') }}</p>
                </div>

                <form method="POST" action="{{ route('boxedSignIn') }}">
                    @csrf

                    <!-- البريد الإلكتروني -->
                    <div class="mb-4">
                        <label class="form-label text-secondary small fw-bold">{{ __('Email Address') }}</label>
                        <input name="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="name@company.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- كلمة المرور -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label text-secondary small fw-bold">{{ __('Password') }}</label>
                            <a href="#" class="text-decoration-none small text-muted hover-primary">{{ __('Forgot Password?') }}</a>
                        </div>
                        <input name="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" required placeholder="••••••••">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <input type="hidden" name="device_name" value="{{ $device_name ?? request()->header('User-Agent') ?? 'web' }}">

                    <!-- تذكرني -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label text-muted" for="remember">
                                {{ __('Remember me') }}
                            </label>
                        </div>
                    </div>

                    <!-- زر الدخول -->
                    <button type="submit" class="btn btn-kandura w-100 shadow-lg">
                        {{ __('Sign In') }}
                    </button>
                    
                    <!-- رسالة تذييل للموبايل فقط -->
                    <div class="d-block d-lg-none text-center mt-4">
                         <p class="text-muted small mb-0">© {{ date('Y') }} Kandura System</p>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

@endsection

@section('scripts')
<script src="resources/js/auth.js"></script>
@endsection