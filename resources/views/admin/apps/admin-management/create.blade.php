@extends('layouts.app')

@section('content')
<div class="layout-px-spacing">
    <div class="row layout-top-spacing">
        <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <h3>{{ __('menu.add_new_admin') }}</h3>
                <form action="{{ route('admin.admins.store') }}" method="POST">
                    @csrf
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label>{{ __('menu.Name') }}</label>
                            <input type="text" name="name" class="form-control" placeholder="Full Name" value="{{ old({{ __('menu.Name') }}) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>{{ __('menu.Email') }}</label>
                            <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old({{ __('menu.Email') }}) }}" required>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label>{{ __('menu.password') }}</label>
                            <input type="password" name="password" class="form-control" required>
                            @error('password')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label>{{ __('menu.confirm_password') }}</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">{{ __('menu.create_admin') }}</button>
                    <a href="{{ route('admin.admins.index') }}" class="btn btn-dark mt-3">{{ __('menu.Cancel') }}</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
