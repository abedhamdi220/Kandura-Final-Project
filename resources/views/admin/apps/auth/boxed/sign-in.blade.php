@extends('layouts.app')

@section('styles')
{{-- Style Here --}}
@vite(['resources/scss/light/assets/authentication/auth-cover.scss'])
@vite(['resources/scss/dark/assets/authentication/auth-cover.scss'])
@vite(['resources/scss/auth.scss'])

<style>


</style>
@endsection

@section('content')
<div class="auth-container d-flex">

    <div class="container mx-auto align-self-center">

        <div class="row">

            <!-- Left Side: Image & Branding -->
            <div class="col-6 d-lg-flex d-none h-100 my-auto top-0 start-0 text-center justify-content-center flex-column">
                <div class="auth-cover-bg-image"></div>
                <div class="auth-overlay"></div>

                <div class="auth-cover">
                    <div class="position-relative">
                        <!-- Logo or Symbol -->
                        <div class="mb-3">
                            <h1 class="text-white" style="font-size: 5rem; font-family: sans-serif;">K</h1>
                        </div>

                        <h2 class="mt-3 text-white font-weight-bolder px-2">{{ __('Heritage authenticity.. with a modern touch') }}</h2>

                        <div class="px-5 mt-4">
                            <p class="text-white opacity-75">
                                {{ __('An integrated management system combining elegant design with powerful performance.') }}
                                <br>
                                {{ __('Welcome to') }} <span class="kandura-title">{{ __('Kandura') }}</span> {{ __('Management Portal') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Login Form -->
            <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-8 col-12 d-flex flex-column align-self-center ms-lg-auto me-lg-0 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-body p-5">

                        <div class="row">
                            <div class="col-md-12 mb-4 text-center">
                                <span class="admin-badge">{{ __('Admin Portal') }}</span>
                                <h2 class="kandura-title mb-2">{{ __('Sign In') }}</h2>
                                <p class="text-muted small">{{ __('Control Panel & Management') }}</p>
                            </div>

                            <!-- Form Start -->
                            <div class="col-md-12">
                                <form method="POST" action="{{ route('boxedSignIn') }}">
                                    @csrf

                                    <!-- Email -->
                                    <div class="mb-3">
                                        <label class="form-label text-muted small fw-bold">{{ __('Email Address') }}</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail text-muted">
                                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                                    <polyline points="22,6 12,13 2,6"></polyline>
                                                </svg></span>
                                            <input name="email" type="email" class="form-control border-start-0 ps-1 @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="name@kandura.com">
                                        </div>
                                        @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Password -->
                                    <div class="mb-4">
                                        <label class="form-label text-muted small fw-bold">{{ __('Password') }}</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-lock text-muted">
                                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                                </svg></span>
                                            <input name="password" type="password" class="form-control border-start-0 ps-1 @error('password') is-invalid @enderror" required placeholder="********">
                                        </div>
                                        @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Device Name Hidden -->
                                    <input type="hidden" name="device_name" value="{{ $device_name ?? request()->header('User-Agent') ?? 'web' }}">

                                    <!-- Remember Me -->
                                    <div class="d-flex justify-content-between mb-4 align-items-center">
                                        <div class="form-check form-check-primary form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="form-check-default" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="form-check-default">
                                                {{ __('Remember me') }}
                                            </label>
                                        </div>
                                        <a href="#" class="text-muted small text-decoration-underline">{{ __('Forgot Password?') }}</a>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <button type="submit" class="btn btn-primary-kandura w-100 py-2 shadow">{{ __('Sign In') }}</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Footer -->
                            <div class="col-12 mt-2 text-center">
                                <p class="text-muted small mb-0">© {{ date('Y') }} {{ __('All rights reserved for Kandura') }}</p>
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
<script src="resources/js/auth.js"></script>
@endsection
